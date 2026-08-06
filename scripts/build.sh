#!/usr/bin/env bash
set -eu

script_dir=$(CDPATH= cd -- "$(dirname -- "$0")" && pwd)
repo_dir=$(CDPATH= cd -- "$script_dir/.." && pwd)
dist_dir="$repo_dir/dist"
archive_name="cdnsun-cdn-opencart-3.ocmod.zip"
build_dir=$(mktemp -d)

cleanup() {
  rm -rf -- "$build_dir"
}

trap cleanup EXIT

mkdir -p "$dist_dir"
cp -R "$repo_dir/upload" "$build_dir/upload"
cp "$repo_dir/install.xml" "$repo_dir/README.md" "$repo_dir/LICENSE" "$repo_dir/CHANGELOG.md" "$build_dir/"

(
  cd "$build_dir"
  zip -qr "$archive_name" upload install.xml README.md LICENSE CHANGELOG.md
)

mv "$build_dir/$archive_name" "$dist_dir/$archive_name"

printf '%s\n' "$dist_dir/$archive_name"
