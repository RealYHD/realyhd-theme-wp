#!/usr/bin/env bash
# Build the installable WordPress theme zip for a release.
# The zip root folder is the theme slug (realyhd), which is what WP's
# Upload Theme installer expects. Repo-only files are excluded.
set -euo pipefail
V="${1:?usage: package-zip.sh <version>}"
STAGE="$(mktemp -d)"
mkdir "$STAGE/realyhd"
cp -r style.css theme.json functions.php fonts.css fonts templates parts "$STAGE/realyhd/"
( cd "$STAGE" && zip -qr "realyhd-${V}.zip" realyhd )
mv "$STAGE/realyhd-${V}.zip" .
rm -rf "$STAGE"
echo "built realyhd-${V}.zip"
