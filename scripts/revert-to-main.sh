#!/usr/bin/env bash
set -euo pipefail

repo_root="$(cd "$(dirname "$0")/.." && pwd)"
cd "$repo_root"

current_branch=$(git rev-parse --abbrev-ref HEAD)

echo "Aktueller Branch: $current_branch"
if [[ "$current_branch" == "main" ]]; then
  echo "Bereits auf main. Aktualisiere von remote..."
  git pull origin main
  exit 0
fi

git checkout main
git pull origin main

echo "Zurück auf main und aktueller Stand heruntergeladen."
