#!/bin/sh
# Build the WordPress.org release: dist/shrikant-article-engagement/ and a zip.
# Leaves out what only the GitHub repo needs (hidden files, .github, bin/, dist/),
# which Plugin Check refuses in a release.   Usage: bin/build-zip.sh
set -e
cd "$(dirname "$0")/.."
SLUG=shrikant-article-engagement
VER=$(sed -n 's/^ \* Version: *//p' "$SLUG.php" | tr -d ' \r')
rm -rf dist && mkdir -p "dist/$SLUG"
rsync -a --exclude '.*' --exclude bin --exclude dist --exclude node_modules --exclude '*.zip' ./ "dist/$SLUG/"
( cd dist && zip -qr "$SLUG-$VER.zip" "$SLUG" )
echo "dist/$SLUG/ and dist/$SLUG-$VER.zip"
find "dist/$SLUG" -name '.*' | sed 's/^/HIDDEN FILE LEFT: /'
