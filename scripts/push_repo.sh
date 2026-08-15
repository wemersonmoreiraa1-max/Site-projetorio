#!/usr/bin/env bash
set -euo pipefail

# push_repo.sh
# Uso: ./push_repo.sh <GIT_REMOTE_URL>
# Exemplo: ./push_repo.sh git@github.com:username/repo.git

if [ "$#" -lt 1 ]; then
  echo "Usage: $0 <GIT_REMOTE_URL> [branch]"
  exit 1
fi

REMOTE_URL=$1
BRANCH=${2:-main}

echo "Inicializando repositório em $(pwd)"

if [ ! -d .git ]; then
  git init
  echo ".gitignore" >/dev/null 2>&1 || true
else
  echo "Já existe um repositório git aqui"
fi

git add .
git commit -m "Deploy: add Laravel skeleton for Render" || echo "Nada a commitar"

if git remote get-url origin >/dev/null 2>&1; then
  echo "Remote 'origin' já existe. Atualizando URL..."
  git remote set-url origin "$REMOTE_URL"
else
  git remote add origin "$REMOTE_URL"
fi

git branch -M "$BRANCH"

echo "Fazendo push para $REMOTE_URL (branch $BRANCH)"
git push -u origin "$BRANCH"

echo "Push concluído. Agora conecte o repositório no Render e realize o deploy conforme o README." 
