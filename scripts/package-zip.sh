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
# flat zip: same contents, no wrapping folder (REST API Extender extracts into
# themes/<slug>/ directly, so the zip root must be the theme files)
FLAT="$(mktemp -d)"
mkdir "$FLAT/realyhd"
cp -r style.css theme.json functions.php fonts.css fonts templates parts "$FLAT/realyhd/"
( cd "$FLAT/realyhd" && zip -qr "$OLDPWD/realyhd-${V}-flat.zip" . )
rm -rf "$FLAT"
echo "built realyhd-${V}.zip and realyhd-${V}-flat.zip"
