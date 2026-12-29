#!/usr/bin/env bash
set -euo pipefail

repo_dir=$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")/.." && pwd -P)
preview_dir=~/cinar-preview.peraproperty.com
theme_source="$repo_dir/wp-content/themes/cinar-yesilkoy"
theme_target="$preview_dir/wp-content/themes/cinar-yesilkoy"

if [[ ! -f "$preview_dir/wp-load.php" || ! -f "$theme_source/style.css" ]]; then
    printf '%s\n' 'Çınar preview installation or source theme was not found.' >&2
    exit 1
fi

if [[ "$(realpath -m -- "$theme_target")" != "$theme_target" ]]; then
    printf '%s\n' 'The theme destination resolves outside its expected path.' >&2
    exit 1
fi

mkdir -p -- "$theme_target"
rsync -a --itemize-changes -- "$theme_source/" "$theme_target/"
printf 'Deployed Çınar theme from %s\n' "$(git -C "$repo_dir" rev-parse --short HEAD)"
