#!/bin/sh
cd "$(git rev-parse --show-toplevel)" || exit 1
cp scripts/hooks/pre-push .git/hooks/pre-push
chmod +x .git/hooks/pre-push
echo "hook pre-push terpasang"
