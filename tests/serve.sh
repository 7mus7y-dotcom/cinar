#!/usr/bin/env bash
set -eu
cd "$(dirname "$0")/.."
modules=${MODULES:-"$PWD/node_modules"}
python3 -m http.server 9498 --bind 127.0.0.1 --directory "$modules/@wp-playground/wordpress-builds/src/wordpress" &
core=$!
trap 'kill "$core"' EXIT
"$modules/.bin/wp-playground-cli" server --port=9401 --workers=2 \
  --wp=http://127.0.0.1:9498/wp-6.5.zip --blueprint tests/blueprint.json \
  --mount "$PWD/wp-content/mu-plugins:/wordpress/wp-content/mu-plugins" \
  --auto-mount wp-content/themes/cinar-yesilkoy
