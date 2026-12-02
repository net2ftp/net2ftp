# Security policy

net2ftp handles passwords and keys for other people's servers, so security reports are taken seriously.

## Reporting a vulnerability

Please **do not open a public issue**. Use GitHub's private reporting instead: on this repository, open the
**Security** tab and click **Report a vulnerability**. Describe what you found, how to reproduce it and which
version you tested (shown in Admin → System, or in `src/bootstrap.php`).

You will get an answer within a few days. Once a fix is released, you are credited in the changelog unless you
prefer not to be.

## Supported versions

Only the latest release gets security fixes. Upgrading is copying the new files over the old ones and keeping
your `config.php` (see the upgrade notes in the README), or pulling the new Docker image.

## Scope

In scope: the net2ftp code in this repository and the Docker image built from it. Out of scope: the FTP, SFTP
and S3 servers users connect to, and denial of service through plain traffic volume (net2ftp has rate and
daily limits for that; see `rate_limits` and `daily_limits` in `config.sample.php`).
