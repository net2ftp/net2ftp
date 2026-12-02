# Changelog

All notable changes to net2ftp v2. Upgrade notes for older versions (2.2 to 2.7) are in the README, under *Installation*.

## Unreleased

- **Docker image** (`Dockerfile`, `compose.yaml` with MariaDB, `docker/`): settings through `N2F_*` environment variables, the tables are created at start, one volume for `storage/`. See *Docker* in the README.
- `LICENSE` (GPL-2.0), `SECURITY.md` and this changelog, for the public repository.

## 2.8.0 — 2026-12-02

No database changes and no new settings.
- **Open FTP links with net2ftp:** Chrome, Edge and Firefox no longer open `ftp://` links. A new button below the login form, *Open FTP links with net2ftp*, registers the site with the browser (`navigator.registerProtocolHandler`) for `ftp://`, `ftps://` and `sftp://` links. A clicked link arrives as `#open=<link>` after the `#`, so it never reaches the web server or its logs; the app turns it into a normal net2ftp link with the server, user name and folder filled in. A password in the link is never used or sent (the user is told to type it). A link to a file opens its folder with the file selected; for a public server without a user name, *Connect* is enough. Only shown in browsers that support it (computers; most phone browsers don't).
- **New guide** *How to open FTP links now that browsers dropped FTP* (`page.php?p=ftp-links`) in all 11 languages, on the Guides page and in the sitemap.
- **Caching:** scripts, styles and translations (`.js`, `.css`, `.json`) are now sent with `Cache-Control: no-cache` (`public/.htaccess`), so the browser checks them on every visit and an update reaches visitors at once; before, they were cached for 7 days. Images are still cached for 7 days.
- The cursor stays in the password field when a link fills in the login form.

## 2.7.1 — 2026-12-01

No database changes and no new settings. 2.7.1 makes the daily data limit (`daily_limits.ip_bytes` and `server_bytes`) hold for single large transfers too. Before, the limit was checked when a request started, so one download or copy could run far past it (on net2ftp.com: a single 48.7 GB download).
- **Downloads:** a file larger than what is left of today's limit is refused before anything is sent, with a message saying how much is left. When resuming, only the requested range counts.
- **Zip downloads:** the selection is listed first (as before), and its total has to fit too.
- **Copies on FTP and SFTP** (every byte passes through net2ftp): the job scans the selection first and copies nothing, not even the folders, until the total is known. If it doesn't fit, the job stops with the message (*Not started*). Copies of files only get the answer at once.
- **Transfers running at the same time:** a download, zip download or copy now reserves its size in today's consumption the moment it starts (before, bytes were written only when a request ended, so several downloads started together each saw the same unused limit). The next transfer is refused if it doesn't fit in what is left. When the transfer ends, the reservation is replaced by what was really sent (a cancelled download only counts its sent part); a copy job keeps its reservation across its steps and gives back the unused part when it ends or is cancelled.
- **FTPS:** some servers end the encrypted data connection without a proper TLS goodbye; PHP's warning *SSL_read on shutdown* made such copies fail although the file was complete. The warning is now ignored (a really incomplete file is still caught by the FTP reply and the size check).
- **Malformed requests** (a parameter sent as a list, e.g. `?action[]=session`) no longer cause *Array to string conversion* entries in the error log.
- **Admin page:** *Consumption* is split into *Consumption per IP address* and *Consumption per server*, sorted by data (or server time) with the highest on top.
- **Amazon S3 copies** are made inside S3 and no longer count toward the data limit. Moves were never counted: on FTP and SFTP they are renames on the server.
- **Command on SSH servers that refuse commands** (SFTP-only accounts, for example): phpseclib left the refused command channel open, so the command failed with *Please close the channel (1) before trying to open it again*. The channel is now closed after every command, also a refused or timed-out one (`src/Driver/ExecSftp.php`), and a refused command gets a clear message.
- **Path bar:** when the file list refreshed while a path was being typed in the bar above it, the browser threw *The node to be removed is no longer a child of this node*. A refresh of the same folder now leaves the field open; going elsewhere closes it quietly.

## 2.7.0 — 2026-11-26

Guides and questions and answers in all eleven languages, and an address per language for the login page (see *Upgrading from 2.6 to 2.7* in the README).
