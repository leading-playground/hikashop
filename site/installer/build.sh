#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")"
work=$(mktemp -d)
trap 'rm -rf "$work"' EXIT
export TZ=UTC
install -m 0644 files_orbitprints.xml script.php storefront.json user.css "$work/"
touch -t 202601010000 "$work/"*
(cd "$work" && zip -q -0 -X orbitprints-1.1.0.zip files_orbitprints.xml script.php storefront.json user.css)
mv "$work/orbitprints-1.1.0.zip" .
sha256sum orbitprints-1.1.0.zip
