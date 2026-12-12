#!/bin/sh
# Create .gz and .br siblings for static assets that are generated at image
# build time (Filament publishes its runtime assets during the build, so they
# cannot be compressed by the Node stage).
#
# Usage: precompress.sh <dir> [<dir> ...]
set -eu

case "$(printf '%s' "${ASSET_BROTLI:-true}" | tr '[:upper:]' '[:lower:]')" in
    false|0|no|off) brotli_enabled=false ;;
    *) brotli_enabled=true ;;
esac

find "$@" -type f \( -name '*.js' -o -name '*.css' -o -name '*.svg' \) | while IFS= read -r file; do
    gzip -9 -k "$file"
    if [ "$brotli_enabled" = true ]; then
        brotli -q 11 -k -f "$file"
    fi
done
