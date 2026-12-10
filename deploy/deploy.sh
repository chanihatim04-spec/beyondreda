#!/usr/bin/env bash
# Déploiement / mise à jour sur le VPS. À lancer depuis le dossier du projet :
#   bash deploy/deploy.sh
set -euo pipefail
cd "$(dirname "$0")/.."

COMPOSE="docker compose -f docker-compose.prod.yml"

[ -f .env ] || { echo "Fichier .env absent : cp .env.production.example .env puis remplissez-le."; exit 1; }

git pull --ff-only

# Génère APP_KEY au premier déploiement si vide
if grep -qE '^APP_KEY=\s*$' .env; then
  KEY="base64:$(openssl rand -base64 32)"
  sed -i "s|^APP_KEY=.*|APP_KEY=${KEY}|" .env
  echo "APP_KEY généré."
fi

$COMPOSE up -d --build --remove-orphans

# Caches Laravel (avec les variables d'env du conteneur)
$COMPOSE exec -T app php artisan optimize

docker image prune -f >/dev/null
$COMPOSE ps
echo "Déployé. Vérifiez : https://$(grep -E '^DOMAIN=' .env | cut -d= -f2)"
