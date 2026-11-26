#!/usr/bin/env bash
# Deploy simples em servidor Linux (rode dentro da pasta do projeto).
# Pré-requisitos: PHP 8.3+, Composer, Node 20+, MySQL 8+, .env de produção já configurado.
set -euo pipefail

echo "→ Modo manutenção"
php artisan down --retry=15 || true

echo "→ Código"
git pull --ff-only

echo "→ Dependências PHP (sem pacotes de desenvolvimento)"
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction

echo "→ Assets"
npm ci
npm run build

echo "→ Banco de dados"
php artisan migrate --force

echo "→ Storage público"
php artisan storage:link || true

echo "→ Caches de produção"
php artisan optimize          # config, rotas, views e eventos em cache

echo "→ Fila (se houver workers)"
php artisan queue:restart || true

php artisan up
echo "✓ Deploy concluído"
