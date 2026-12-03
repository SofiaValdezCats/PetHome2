#!/usr/bin/env bash
set -euo pipefail

SOURCE_REPO="${1:-https://github.com/allanperezro123-beep/pethome-lina.git}"
NEW_REPO_NAME="${2:-}"
VISIBILITY="${3:-public}"

if ! command -v git >/dev/null || ! command -v gh >/dev/null; then
  echo "Necesitas tener instalados git y GitHub CLI (gh)."
  exit 1
fi

if ! gh auth status >/dev/null 2>&1; then
  gh auth login
fi

if [ -z "$NEW_REPO_NAME" ]; then
  read -rp "Nombre del nuevo repositorio en GitHub (ej. mi-pethome): " NEW_REPO_NAME
fi

if [ -z "$NEW_REPO_NAME" ]; then
  echo "Debes ingresar un nombre."
  exit 1
fi

git clone "$SOURCE_REPO" "$NEW_REPO_NAME"
cd "$NEW_REPO_NAME"

gh repo create "$NEW_REPO_NAME" "--$VISIBILITY"
GH_USER="$(gh api user --jq '.login')"
git remote set-url origin "https://github.com/${GH_USER}/${NEW_REPO_NAME}.git"
git push -u origin --all
git push origin --tags

echo "Listo: https://github.com/${GH_USER}/${NEW_REPO_NAME}"
git log -n 10 --oneline
