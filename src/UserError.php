<?php
declare(strict_types=1);

namespace Net2ftp;

/**
 * An error whose message is safe and meaningful to show to the end user.
 * The message is an English template ("Could not download {path}.") translated into the user's language;
 * $detail (e.g. the remote server's own error text) is appended untranslated.
 */
class UserError extends \RuntimeException
{
    /** The same message in English, for the action log (administrators read one language). */
    public readonly string $english;

    public function __construct(string $message, private int $httpStatus = 400, array $params = [], string $detail = '')
    {
        $suffix = $detail !== '' ? ' (' . $detail . ')' : '';
        $english = $params ? (preg_replace_callback('/\{(\w+)\}/', static fn($m) => array_key_exists($m[1], $params) ? (string)$params[$m[1]] : $m[0], $message) ?? $message) : $message;
        $this->english = $english . $suffix;
        parent::__construct(I18n::t($message, $params) . $suffix);
    }

    public function httpStatus(): int
    {
        return $this->httpStatus;
    }
}
