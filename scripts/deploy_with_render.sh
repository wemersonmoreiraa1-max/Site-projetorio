#!/usr/bin/env bash
set -euo pipefail

# deploy_with_render.sh
# Uso: ./deploy_with_render.sh <GIT_REMOTE_URL> [branch]
# - Faz push do código para o repositório remoto (usa push_repo.sh)
# - Mostra passo-a-passo para conectar e configurar o serviço no Render

REPO_URL=${1:-}
BRANCH=${2:-main}

if [ -z "$REPO_URL" ]; then
  echo "Uso: $0 <GIT_REMOTE_URL> [branch]"
  exit 1
fi

SCRIPT_DIR=$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)

echo "1) Fazendo push do repositório para: $REPO_URL (branch: $BRANCH)"
echo
cd "$SCRIPT_DIR/.." || exit 1
chmod +x scripts/push_repo.sh
./scripts/push_repo.sh "$REPO_URL" "$BRANCH"

echo
echo "=== Próximos passos: conectar no Render ==="
echo
cat <<'INSTR'
2) Acesse o painel do Render: https://dashboard.render.com

3) Create -> Web Service -> Connect a Repository
   - Conecte o provedor (GitHub/GitLab/Bitbucket) e autorize o acesso
   - Selecione o repositório que você acabou de enviar
   - Branch: main (ou a branch que escolheu)
   - Environment: Docker

4) Render detectará o `render.yaml` no repositório. Confirme que o serviço
   irá usar `Dockerfile.prod` (já configurado neste repositório).

5) Defina variáveis de ambiente (no painel do serviço -> Environment):
   - APP_KEY: (gere localmente com `php artisan key:generate --show` e cole)
   - APP_ENV=production
   - APP_DEBUG=false
   - DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
   - PORT=80

6) Clique em Deploy e acompanhe os logs até o serviço ficar saudável.

7) Após o deploy, rode as migrations via Console do Render (Service -> Shell):
   php artisan migrate --force

8) Teste a URL pública que o Render fornecer (ex.: https://your-service.onrender.com)

Observações:
- Se preferir usar a CLI do Render, instale `render` (https://render.com/docs/cli)
  e autentique com `render login`. A criação do serviço via CLI ainda pede
  parâmetros e é mais simples fazer pelo painel quando houver `render.yaml`.

INSTR

echo "Script concluído. Se quiser, posso gerar um workflow GitHub Actions para deploy automático." 
