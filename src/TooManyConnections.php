<?php
declare(strict_types=1);

namespace Net2ftp;

/** The server refused a connection because this user already has too many open (see ConnGate). */
final class TooManyConnections extends UserError
{
    public function __construct(string $detail = '')
    {
        parent::__construct('The server refused another connection: too many connections for this user.', 503, [], $detail);
    }
}
