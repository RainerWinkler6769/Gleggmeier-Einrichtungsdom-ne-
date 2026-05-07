#!/usr/bin/env bash
set -euo pipefail

repo_root="$(cd "$(dirname "$0")/.." && pwd)"
cd "$repo_root"

git config core.hooksPath ".githooks"

echo "Git hooks path set to .githooks"
echo "Ensure .githooks/pre-commit is executable"
chmod +x .githooks/pre-commit

echo "Done. Use 'git status' and branch names like feature/<name> or bugfix/<name>."