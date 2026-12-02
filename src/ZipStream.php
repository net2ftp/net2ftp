<?php
declare(strict_types=1);

namespace Net2ftp;

/**
 * Writes a zip file straight to an output callback, file by file, while the contents arrive: nothing is
 * stored on the web server, and the download starts at once whatever the size of the selection.
 *
 * Each file entry uses a data descriptor (general purpose flag bit 3): CRC-32 and sizes follow the data,
 * so they need not be known in advance. ZIP64 records are written when a file, an offset or the number of
 * entries needs them. Names are UTF-8 (flag bit 11). Files that are already compressed (images, video,
 * archives, office documents …) are stored; others are deflated when zlib is available.
 *
 * Usage: $z = new ZipStream($out); $z->addDir('a/'); $z->beginFile('a/b.txt', $mtime, $sizeHint);
 *        $z->write($chunk)…; $z->endFile(); … $z->finish();
 */
final class ZipStream
{
    /** Extensions of formats that are compressed already: deflating them again costs time and gains nothing. */
    private const STORED = ['zip', 'gz', 'tgz', 'bz2', 'xz', '7z', 'rar', 'zst', 'jar', 'apk', 'jpg', 'jpeg', 'png', 'gif',
        'webp', 'avif', 'heic', 'mp3', 'mp4', 'm4a', 'm4v', 'mov', 'mkv', 'webm', 'avi', 'ogg', 'opus', 'flac', 'aac',
        'pdf', 'docx', 'xlsx', 'pptx', 'odt', 'ods', 'odp', 'epub', 'woff', 'woff2'];
    private const U32 = 0xFFFFFFFF;

    /** @var callable(string):void */
    private $out;
    private int $offset = 0;
    /** @var array<int,array> central directory records */
    private array $entries = [];
    private ?array $cur = null;
    private $deflate = null;
    private $crc = null;

    /** @param callable(string):void $out receives the zip bytes in order */
    public function __construct(callable $out)
    {
        $this->out = $out;
    }

    /** Bytes written so far. */
    public function size(): int
    {
        return $this->offset;
    }

    public function inFile(): bool
    {
        return $this->cur !== null;
    }

    public function addDir(string $name, ?int $mtime = null): void
    {
        $name = rtrim($name, '/') . '/';
        [$time, $date] = self::dosTime($mtime);
        $header = pack('VvvvvvVVVvv', 0x04034b50, 20, 0x0800, 0, $time, $date, 0, 0, 0, strlen($name), 0) . $name;
        $this->entries[] = ['name' => $name, 'flags' => 0x0800, 'method' => 0, 'time' => $time, 'date' => $date,
            'crc' => 0, 'csize' => 0, 'size' => 0, 'offset' => $this->offset, 'attr' => 0x10 | (040755 << 16)];
        $this->emit($header);
    }

    /** @param int|null $sizeHint the size the listing gave: files of 4 GB or more get ZIP64 headers from the start */
    public function beginFile(string $name, ?int $mtime = null, ?int $sizeHint = null): void
    {
        if ($this->cur !== null) {
            $this->endFile();
        }
        $dot = strrpos($name, '.');
        $ext = $dot === false ? '' : strtolower(substr($name, $dot + 1));
        $method = function_exists('deflate_init') && !in_array($ext, self::STORED, true) ? 8 : 0;
        // ZIP64 sizes in the data descriptor need a ZIP64 extra field in the local header; a deflated file may
        // grow a little, so leave a margin
        $zip64 = ($sizeHint ?? 0) >= self::U32 - (64 << 20);
        [$time, $date] = self::dosTime($mtime);
        $flags = 0x0008 | 0x0800;
        $extra = $zip64 ? pack('vvPP', 0x0001, 16, 0, 0) : '';
        $header = pack('VvvvvvVVVvv', 0x04034b50, $zip64 ? 45 : 20, $flags, $method, $time, $date, 0, 0, 0, strlen($name), strlen($extra))
            . $name . $extra;
        $this->cur = ['name' => $name, 'flags' => $flags, 'method' => $method, 'time' => $time, 'date' => $date,
            'offset' => $this->offset, 'zip64' => $zip64, 'size' => 0, 'csize' => 0, 'attr' => 0100644 << 16];
        $this->crc = hash_init('crc32b');
        $this->deflate = $method === 8 ? deflate_init(ZLIB_ENCODING_RAW, ['level' => 6]) : null;
        $this->emit($header);
    }

    public function write(string $data): void
    {
        if ($data === '') {
            return;
        }
        $this->cur['size'] += strlen($data);
        hash_update($this->crc, $data);
        if ($this->deflate !== null) {
            $data = (string)deflate_add($this->deflate, $data, ZLIB_NO_FLUSH);
            if ($data === '') {
                return;
            }
        }
        $this->cur['csize'] += strlen($data);
        $this->emit($data);
    }

    public function endFile(): void
    {
        if ($this->cur === null) {
            return;
        }
        if ($this->deflate !== null) {
            $tail = (string)deflate_add($this->deflate, '', ZLIB_FINISH);
            $this->cur['csize'] += strlen($tail);
            $this->emit($tail);
            $this->deflate = null;
        }
        $this->cur['crc'] = (int)hexdec(hash_final($this->crc));
        $c = $this->cur;
        $this->emit($c['zip64']
            ? pack('VVPP', 0x08074b50, $c['crc'], $c['csize'], $c['size'])
            : pack('VVVV', 0x08074b50, $c['crc'], $c['csize'] & self::U32, $c['size'] & self::U32));
        if (!$c['zip64'] && ($c['size'] > self::U32 || $c['csize'] > self::U32)) {
            // the listing said it was smaller: a reader that trusts the central directory still gets it right
            $c['zip64'] = true;
        }
        $this->entries[] = $c;
        $this->cur = null;
    }

    /** Add a small file from memory (e.g. a list of errors). */
    public function addString(string $name, string $data, ?int $mtime = null): void
    {
        $this->beginFile($name, $mtime ?? time(), strlen($data));
        $this->write($data);
        $this->endFile();
    }

    /** Write the central directory. */
    public function finish(): void
    {
        $this->endFile();
        $cdStart = $this->offset;
        foreach ($this->entries as $e) {
            $big = [];
            if ($e['size'] >= self::U32) {
                $big[] = pack('P', $e['size']);
            }
            if ($e['csize'] >= self::U32) {
                $big[] = pack('P', $e['csize']);
            }
            if ($e['offset'] >= self::U32) {
                $big[] = pack('P', $e['offset']);
            }
            $extra = $big ? pack('vv', 0x0001, 8 * count($big)) . implode('', $big) : '';
            $version = $big || !empty($e['zip64']) ? 45 : 20;
            $this->emit(pack('VvvvvvvVVVvvvvvVV', 0x02014b50, (3 << 8) | $version, $version, $e['flags'], $e['method'], $e['time'], $e['date'],
                    $e['crc'], min($e['csize'], self::U32), min($e['size'], self::U32), strlen($e['name']), strlen($extra), 0, 0, 0,
                    $e['attr'], min($e['offset'], self::U32))
                . $e['name'] . $extra);
        }
        $cdSize = $this->offset - $cdStart;
        $n = count($this->entries);
        if ($n >= 0xFFFF || $cdStart >= self::U32 || $cdSize >= self::U32) {
            $z64 = $this->offset;
            $this->emit(pack('VPvvVVPPPP', 0x06064b50, 44, 45, 45, 0, 0, $n, $n, $cdSize, $cdStart));
            $this->emit(pack('VVPV', 0x07064b50, 0, $z64, 1));
        }
        $this->emit(pack('VvvvvVVv', 0x06054b50, 0, 0, min($n, 0xFFFF), min($n, 0xFFFF), min($cdSize, self::U32), min($cdStart, self::U32), 0));
    }

    private function emit(string $bytes): void
    {
        if ($bytes !== '') {
            ($this->out)($bytes);
            $this->offset += strlen($bytes);
        }
    }

    /** @return array{0:int,1:int} MS-DOS time and date (local time, 2-second resolution, from 1980) */
    private static function dosTime(?int $ts): array
    {
        $t = getdate(max($ts ?: time(), 315532800));
        return [($t['hours'] << 11) | ($t['minutes'] << 5) | intdiv($t['seconds'], 2),
            (($t['year'] - 1980) << 9) | ($t['mon'] << 5) | $t['mday']];
    }
}
