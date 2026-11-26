#!/usr/bin/env bash
# Render the PHP source locally; the generated site does not require PHP.
set -euo pipefail
cd "$(dirname "$0")/.."

render() {
  local language="$1" output="$2" base="$3" temporary
  temporary="$(mktemp)"
  if ! REQUEST_URI="/${language}/" HTTP_HOST=static-build STATIC_BASE="$base" php index.php > "$temporary"; then
    rm -f "$temporary"
    return 1
  fi
  if grep -q '\*LANG\*' "$temporary"; then
    echo "Missing translation in ${language}" >&2
    rm -f "$temporary"
    return 1
  fi
  mv "$temporary" "$output"
}

render en index.html ./
for language in en es fr it cn de; do
  mkdir -p "$language"
  render "$language" "$language/index.html" ../
done
