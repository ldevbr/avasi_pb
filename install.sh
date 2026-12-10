#!/usr/bin/env bash
#
# Sobe o projeto com Laravel Sail, do zero ou sobre um ambiente existente.
# Cada etapa pula o que já está feito, então pode rodar quantas vezes quiser
# (por exemplo, depois de um git pull).
#
# Uso: ./install.sh
#
# Requer apenas Docker com Compose v2. PHP, Composer e Node rodam nos containers.

set -euo pipefail

cd "$(dirname "$0")"

SAIL=vendor/bin/sail

# Não existe imagem laravelsail/php85-composer; a de PHP 8.4 com
# --ignore-platform-reqs basta para o primeiro composer install.
COMPOSER_IMAGE=laravelsail/php84-composer:latest

# O Sail define estas variáveis sozinho; exportá-las evita avisos quando o
# script chama o docker compose diretamente.
export WWWUSER="${WWWUSER:-$(id -u)}"
export WWWGROUP="${WWWGROUP:-$(id -g)}"

step() {
    printf '\n\033[1;34m==> %s\033[0m\n' "$1"
}

info() {
    printf '    %s\n' "$1"
}

fail() {
    printf '\n\033[1;31mErro: %s\033[0m\n' "$1" >&2
    exit 1
}

# Lê o valor de uma variável do .env, sem aspas.
env_value() {
    grep -E "^$1=" .env | tail -n 1 | cut -d= -f2- | sed -e 's/^"//' -e 's/"$//'
}

step "Verificando pré-requisitos"
command -v docker > /dev/null || fail "Docker não encontrado."
docker info > /dev/null 2>&1 || fail "O Docker não está rodando, ou seu usuário não tem acesso a ele."
docker compose version > /dev/null 2>&1 || fail "Docker Compose v2 não encontrado."
info "Docker ok."

step "Arquivo .env"
if [ -f .env ]; then
    info "Já existe; mantido como está."
else
    cp .env.example .env
    info "Criado a partir do .env.example."
fi

step "Dependências PHP (Composer)"
vendor_was_missing=false
if [ -x "$SAIL" ]; then
    info "vendor/ já existe; sincronizo com o composer.lock depois de subir os containers."
else
    vendor_was_missing=true
    docker run --rm \
        -u "$(id -u):$(id -g)" \
        -e HOME=/tmp \
        -v "$(pwd):/var/www/html" \
        -w /var/www/html \
        "$COMPOSER_IMAGE" \
        composer install --ignore-platform-reqs --no-interaction
fi

step "Containers (na primeira vez a imagem da aplicação é construída, o que demora alguns minutos)"
"$SAIL" up -d

if [ "$vendor_was_missing" = false ]; then
    step "Sincronizando dependências PHP"
    "$SAIL" composer install --no-interaction
fi

step "Aguardando o MySQL"
mysql_container=$(docker compose ps -q mysql)
[ -n "$mysql_container" ] || fail "Container do MySQL não encontrado. Veja: $SAIL ps"
mysql_status=starting
for _ in $(seq 1 120); do
    mysql_status=$(docker inspect -f '{{.State.Health.Status}}' "$mysql_container" 2> /dev/null || echo starting)
    [ "$mysql_status" = healthy ] && break
    sleep 2
done
[ "$mysql_status" = healthy ] || fail "O MySQL não ficou pronto em 4 minutos. Veja: $SAIL logs mysql"
info "MySQL pronto."

step "Chave da aplicação"
if [ -n "$(env_value APP_KEY)" ]; then
    info "APP_KEY já definida."
else
    "$SAIL" artisan key:generate --no-interaction
fi

step "Banco de dados (migrações e seeders)"
# Os seeders são idempotentes: não duplicam dados nem trocam senhas alteradas.
"$SAIL" artisan migrate --seed --force --no-interaction

step "Chaves VAPID (Web Push)"
if [ -n "$(env_value VAPID_PRIVATE_KEY)" ]; then
    # Gerar de novo invalidaria as inscrições de push existentes.
    info "Já existem no .env; mantidas."
else
    "$SAIL" artisan webpush:vapid --write --no-interaction
fi

step "Dependências front-end e build (npm)"
"$SAIL" npm install
"$SAIL" npm run build

step "Reiniciando o Horizon para ler o .env atualizado"
"$SAIL" restart horizon

step "Laravel Boost (diretrizes e skills dos agentes de IA)"
"$SAIL" artisan boost:install --guidelines --skills --no-interaction

step "Verificando a aplicação"
app_port=$(env_value APP_PORT)
app_url=$(env_value APP_URL)
app_url=${app_url:-http://localhost:${app_port:-8010}}
app_url=${app_url%/}
mailpit_port=$(env_value FORWARD_MAILPIT_DASHBOARD_PORT)
rustfs_console_port=$(env_value FORWARD_RUSTFS_CONSOLE_PORT)

http_status=000
for _ in $(seq 1 15); do
    http_status=$(curl -s -o /dev/null -w '%{http_code}' "${app_url}/painel/login" || true)
    [ "$http_status" = 200 ] && break
    sleep 2
done
[ "$http_status" = 200 ] || fail "${app_url}/painel/login respondeu ${http_status}. Veja: $SAIL logs laravel.test"

printf '\n\033[1;32mPronto!\033[0m\n'
info "Aplicação:      ${app_url}/painel"
info "Administrador:  veja database/seeders/AdminUserSeeder.php"
info "Mailpit:        http://localhost:${mailpit_port:-8035}"
info "Console RustFS: http://localhost:${rustfs_console_port:-9011}"
info "Testes:         $SAIL artisan test --compact"
