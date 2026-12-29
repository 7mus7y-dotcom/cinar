#!/usr/bin/env bash
set -euo pipefail

repo_dir=$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")/.." && pwd -P)
preview_dir=~/cinar-preview.peraproperty.com
source_dir="$repo_dir/wp-content"
mu="$preview_dir/wp-content/mu-plugins"
theme_target="$preview_dir/wp-content/themes/cinar-yesilkoy"
loader=pera-multilingual-cinar.php
flags=(-a --itemize-changes)
case "${1:-}" in
  --dry-run) flags+=(--dry-run) ;;
  "") ;;
  *) echo 'Usage: bash scripts/deploy-preview.sh [--dry-run]' >&2; exit 2 ;;
esac

for file in "$preview_dir/wp-load.php" "$source_dir/themes/cinar-yesilkoy/style.css" \
    "$source_dir/mu-plugins/$loader" "$source_dir"/mu-plugins/cinar-ml/{router.php,catalogue.php,editor.php,en.json}; do
    [[ -s "$file" ]] || { echo "Missing file: $file" >&2; exit 1; }
done
for target in "$theme_target" "$mu/$loader" "$mu/cinar-ml"; do
    [[ "$(realpath -m -- "$target")" == "$target" ]] || { echo "Unexpected destination: $target" >&2; exit 1; }
done
# Limit the copy to this project. The MU loader is installed last.
if [[ "${1:-}" != --dry-run ]]; then
    mkdir -p -- "$theme_target" "$mu"
fi
rsync "${flags[@]}" -- "$source_dir/themes/cinar-yesilkoy/" "$theme_target/"
rsync "${flags[@]}" -- "$source_dir/mu-plugins/cinar-ml" "$mu/"
rsync "${flags[@]}" -- "$source_dir/mu-plugins/$loader" "$mu/"
if [[ "${1:-}" == --dry-run ]]; then
    echo "Preview dry run complete."
else
    printf 'Deployed Çınar theme and languages from %s\n' "$(git -C "$repo_dir" rev-parse --short HEAD)"
fi
