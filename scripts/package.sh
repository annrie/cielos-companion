#!/bin/bash
# 配布用の zip を作る: packaged/cielos-companion-<版>.zip
set -euo pipefail

root="$(cd "$(dirname "$0")/.." && pwd)"
name=cielos-companion
version=$(sed -n 's/^ \* Version: *//p' "$root/$name.php")

# 版の書き忘れを防ぐ。4か所が同じでなければ止める
for found in \
  "$(sed -n "s/^const CIELOS_COMPANION_VERSION = '\(.*\)';/\1/p" "$root/$name.php")" \
  "$(sed -n 's/^Stable tag: *//p' "$root/readme.txt")" \
  "$(sed -n 's/^  "version": "\(.*\)",/\1/p' "$root/package.json")"; do
  if [ "$found" != "$version" ]; then
    echo "版がそろっていません: $version と $found" >&2
    exit 1
  fi
done

if [ ! -f "$root/build/manifest.json" ]; then
  echo "build/ がありません。先に pnpm build を実行してください" >&2
  exit 1
fi

out="$root/packaged/$name-$version.zip"
temp="$(mktemp -d)"
trap 'rm -rf "$temp"' EXIT
mkdir -p "$root/packaged" "$temp/$name"
cp -R "$root/$name.php" "$root/readme.txt" "$root/LICENSE" "$root/uninstall.php" "$root/includes" "$root/templates" "$root/assets" "$root/languages" "$root/build" "$temp/$name/"
find "$temp" -name .DS_Store -delete
rm -f "$out"
(cd "$temp" && zip -rq "$out" "$name")
echo "$out"
unzip -l "$out"
