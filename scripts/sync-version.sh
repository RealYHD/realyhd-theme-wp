#!/usr/bin/env bash
# Sync the theme's style.css Version header to a semantic-release version.
set -euo pipefail
V="${1:?usage: sync-version.sh <version>}"
sed -i "s/^Version: .*/Version: ${V}/" style.css
grep -q "^Version: ${V}$" style.css
echo "style.css Version synced to ${V}"
