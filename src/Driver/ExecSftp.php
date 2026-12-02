<?php
declare(strict_types=1);

namespace Net2ftp\Driver;

use phpseclib3\Net\SFTP;

/**
 * phpseclib's SFTP client, plus a way to close the command channel after exec().
 *
 * phpseclib leaves that channel open when the server refuses the command (SFTP-only accounts, ForceCommand
 * internal-sftp) or when the command times out. The next exec() on the same connection then fails with
 * "Please close the channel (1) before trying to open it again".
 */
final class ExecSftp extends SFTP
{
    public function closeExecChannel(): void
    {
        if (isset($this->channel_status[self::CHANNEL_EXEC])) {
            try {
                $this->close_channel(self::CHANNEL_EXEC);
            } catch (\Throwable) {
                unset($this->channel_status[self::CHANNEL_EXEC]);
            }
        }
    }
}
