#!/bin/sh
# Build the release package net2ftp_v<version>_public.zip (+ .sha256) in dist/, the same content as the zip
# on net2ftp.com's Download page: no config.php, tests, tools, vendor, storage contents or downloads.
#   sh .github/build-release.sh
set -eu
cd "$(dirname "$0")/.."
V=$(sed -n "s/^define('N2F_VERSION', '\([^']*\)');/\1/p" src/bootstrap.php)
[ -n "$V" ] || { echo "version not found in src/bootstrap.php" >&2; exit 1; }
OUT="$PWD/dist"; NAME="net2ftp_v${V}_public.zip"
rm -rf "$OUT" /tmp/n2f-release; mkdir -p "$OUT" /tmp/n2f-release/net2ftp-v2
git archive HEAD | tar -x -C /tmp/n2f-release/net2ftp-v2
cd /tmp/n2f-release/net2ftp-v2
rm -rf config.php .gitignore .gitattributes .dockerignore .github tests tools vendor
find storage -mindepth 1 ! -name .htaccess ! -path storage/tmp ! -path storage/tmp/.gitkeep -exec rm -rf {} + 2>/dev/null || true
find public/downloads -mindepth 1 ! -name README.txt -exec rm -rf {} + 2>/dev/null || true
cd /tmp/n2f-release
zip -qr -X "$OUT/$NAME" net2ftp-v2
cd "$OUT"
sha256sum "$NAME" > "$NAME.sha256"
echo "$OUT/$NAME ($(unzip -Z1 "$NAME" | grep -vc '/$') files)"
cat "$NAME.sha256"
