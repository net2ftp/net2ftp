<?php
/**
 * Admin → Consumption per IP address / per server, for one day, against the daily limits, with Block buttons.
 * Shared by usage-ip.php and usage-server.php ($usageKind). Highest consumption first: by data, then server time;
 * click "Server time" to sort by server time first.
 */

use Net2ftp\Usage;

$usageKind = ($usageKind ?? 'ip') === 'server' ? 'server' : 'ip';
$day = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['day'] ?? '') ? $_GET['day'] : date('Y-m-d');
$sort = ($_GET['sort'] ?? '') === 'time' ? 'time' : 'data';
$lim = Usage::limits();
$table = $usageKind === 'ip' ? 'n2f_usage_ip' : 'n2f_usage_server';
$rows = $q("SELECT * FROM $table WHERE day = ? ORDER BY " . ($sort === 'time' ? 'ms DESC, bytes DESC' : 'bytes DESC, ms DESC') . ' LIMIT 200', [$day]);
$tot = $q("SELECT COUNT(*) AS n, COALESCE(SUM(bytes), 0) AS bytes, COALESCE(SUM(ms), 0) AS ms FROM $table WHERE day = ?", [$day])[0];
$pct = static fn($v, $max) => $max > 0 ? min(100, (int)round($v / $max * 100)) : 0;
$meter = static function ($v, $max, string $text) use ($h, $pct): string {
    $p = $pct($v, $max);
    return $h($text) . ($max > 0 ? ' <span class="meter' . ($p >= 100 ? ' full' : ($p >= 80 ? ' high' : '')) . '" title="' . $p . '% of the daily limit"><i style="width:' . $p . '%"></i></span>' : '');
};
$sortTh = static fn(string $key, string $label): string => $sort === $key
    ? '<th aria-sort="descending">' . $h($label) . ' ▼</th>'
    : '<th><a href="' . $h($qs(['sort' => $key === 'data' ? '' : $key])) . '" title="Sort by ' . $h(strtolower($label)) . ', highest first">' . $h($label) . '</a></th>';
$maxBytes = $usageKind === 'ip' ? $lim['ip_bytes'] : $lim['server_bytes'];
$maxMs = ($usageKind === 'ip' ? $lim['ip_seconds'] : $lim['server_seconds']) * 1000;
?>
<form class="filters card" method="get">
  <input type="hidden" name="tab" value="<?= $h($section) ?>">
  <?php if ($sort === 'time'): ?><input type="hidden" name="sort" value="time"><?php endif ?>
  <label>Day <input class="input" type="date" name="day" value="<?= $h($day) ?>" max="<?= date('Y-m-d') ?>"></label>
  <button class="btn btn-primary">Show</button>
  <span class="muted small">Daily limits <?= $usageKind === 'ip' ? 'per IP address' : 'per server' ?>:
    <?= $h($maxBytes ? $human($maxBytes) : 'no data limit') ?> and <?= $h($maxMs ? $dur($maxMs) : 'no time limit') ?> (config.php → daily_limits)</span>
</form>

<section class="card"><h2 class="pad-h"><?= $usageKind === 'ip' ? 'IP addresses' : 'Servers' ?> <small class="muted"><?= number_format((int)$tot['n']) ?>
  · <?= $h($human($tot['bytes'])) ?> · <?= $h($dur($tot['ms'])) ?> server time<?= (int)$tot['n'] > count($rows) ? ' · showing the top ' . count($rows) : '' ?></small></h2>
  <div class="tbl-wrap"><table>
    <thead><tr><th><?= $usageKind === 'ip' ? 'IP' : 'Server' ?></th><th>Requests</th><th>Logins</th><?= $sortTh('data', 'Data') ?><?= $sortTh('time', 'Server time') ?><th>Errors</th><th>Refused</th><th></th></tr></thead><tbody>
    <?php foreach ($rows as $r):
        $key = $usageKind === 'ip' ? $r['ip'] : $r['server'];
        $shares = $usageKind === 'server' && $key === Usage::SHARES; ?>
      <tr><td<?= $usageKind === 'ip' ? ' class="mono"' : '' ?>><a href="?tab=investigate&amp;<?= $usageKind ?>=<?= $h(rawurlencode($key)) ?>&amp;from=<?= $h($day) ?>T00:00&amp;to=<?= $h($day) ?>T23:59"><?= $h($key) ?></a></td>
        <td><?= number_format((int)$r['requests']) ?></td><td><?= (int)$r['logins'] ?></td>
        <td><?= $meter($r['bytes'], $shares ? 0 : $maxBytes, $human($r['bytes'])) ?></td>
        <td><?= $meter($r['ms'], $shares ? 0 : $maxMs, $dur($r['ms'])) ?></td>
        <td><?= (int)$r['errors'] ?></td><td class="<?= $r['refused'] ? 'warn' : '' ?>"><?= (int)$r['refused'] ?></td>
        <td class="nowrap"><?= $shares ? '' : $form('block-add', ['kind' => $usageKind, 'value' => $key, 'hours' => 24, 'reason' => 'Excessive use on ' . $day], 'Block 24 h') ?></td></tr>
    <?php endforeach ?>
    <?php if (!$rows): ?><tr><td colspan="8" class="muted">No data for this day<?= $usageKind === 'ip' && $day < date('Y-m-d', time() - 30 * 86400) ? ' (per-IP data is kept 30 days)' : '' ?>.</td></tr><?php endif ?>
    </tbody></table></div></section>
