#!/usr/bin/env bash
#
# Prepara o servidor de produção (Ubuntu no Ploi) para os filtros de país e
# ASN dos perfis de entrega: instala o mmdblookup, baixa as bases GeoLite2
# da MaxMind e agenda a atualização automática. Pode rodar quantas vezes
# quiser; cada execução só atualiza o que mudou.
#
# Uso (como root):
#   - no Ploi: crie um script com este conteúdo, preencha as duas variáveis
#     abaixo só lá (nunca no repositório) e rode no servidor como root; ou
#   - por SSH: sudo MAXMIND_ACCOUNT_ID=... MAXMIND_LICENSE_KEY=... bash ploi-geoip.sh
#
# Depois, no .env do site: PLATFORM_GEOIP_PATH=/usr/share/GeoIP e um deploy.

set -euo pipefail

# Conta gratuita em https://www.maxmind.com/en/geolite2/signup
# (Manage License Keys → Generate new license key).
MAXMIND_ACCOUNT_ID="${MAXMIND_ACCOUNT_ID:-}"
MAXMIND_LICENSE_KEY="${MAXMIND_LICENSE_KEY:-}"

GEOIP_DIR="${GEOIP_DIR:-/usr/share/GeoIP}"
APP_USER="${APP_USER:-ploi}"
CONFIG_FILE=/etc/GeoIP.conf
CRON_FILE=/etc/cron.d/geoipupdate-avasi

step() {
    printf '\n\033[1;34m==> %s\033[0m\n' "$1"
}

fail() {
    printf '\033[1;31m%s\033[0m\n' "$1" >&2
    exit 1
}

[ "$(id -u)" -eq 0 ] || fail "Rode como root (no Ploi, escolha o usuário root; por SSH, use sudo)."
[[ "$MAXMIND_ACCOUNT_ID" =~ ^[0-9]+$ ]] || fail "Defina MAXMIND_ACCOUNT_ID (número da conta MaxMind)."
[ -n "$MAXMIND_LICENSE_KEY" ] || fail "Defina MAXMIND_LICENSE_KEY (chave de licença da MaxMind)."

step "Instalando mmdblookup e geoipupdate"
export DEBIAN_FRONTEND=noninteractive
apt-get update -qq

if ! apt-cache show geoipupdate >/dev/null 2>&1; then
    apt-get install -y -qq software-properties-common
    add-apt-repository -y ppa:maxmind/ppa
    apt-get update -qq
fi

apt-get install -y -qq mmdb-bin geoipupdate

step "Gravando $CONFIG_FILE"
umask 077
cat > "$CONFIG_FILE" <<EOF
AccountID $MAXMIND_ACCOUNT_ID
LicenseKey $MAXMIND_LICENSE_KEY
EditionIDs GeoLite2-Country GeoLite2-ASN
DatabaseDirectory $GEOIP_DIR
EOF
chmod 600 "$CONFIG_FILE"
umask 022

step "Baixando as bases em $GEOIP_DIR"
mkdir -p "$GEOIP_DIR"
chmod 755 "$GEOIP_DIR"
geoipupdate -f "$CONFIG_FILE" -v
chmod 644 "$GEOIP_DIR"/GeoLite2-*.mmdb

step "Agendando a atualização (quarta e sábado, 05:17)"
cat > "$CRON_FILE" <<EOF
# Bases GeoLite2 dos perfis de entrega (a MaxMind publica às terças e sextas).
SHELL=/bin/sh
PATH=/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin
17 5 * * 3,6 root geoipupdate -f $CONFIG_FILE && chmod 644 $GEOIP_DIR/GeoLite2-*.mmdb
EOF
chmod 644 "$CRON_FILE"

step "Testando como $APP_USER (IP 8.8.8.8 deve dar US e AS15169)"
country=$(sudo -u "$APP_USER" mmdblookup --file "$GEOIP_DIR/GeoLite2-Country.mmdb" --ip 8.8.8.8 country iso_code)
asn=$(sudo -u "$APP_USER" mmdblookup --file "$GEOIP_DIR/GeoLite2-ASN.mmdb" --ip 8.8.8.8 autonomous_system_number)
echo "País: $(echo "$country" | tr -s ' \n' ' ')"
echo "ASN:  $(echo "$asn" | tr -s ' \n' ' ')"
echo "$country" | grep -q '"US"' || fail "A consulta de país não respondeu US."
echo "$asn" | grep -q '15169' || fail "A consulta de ASN não respondeu 15169."

step "Conferindo se o PHP-FPM pode executar processos (proc_open)"
if grep -hs '^disable_functions' /etc/php/*/fpm/php.ini | grep -q 'proc_open'; then
    fail "proc_open está em disable_functions do PHP-FPM: libere no Ploi (PHP → php.ini) e reinicie o PHP."
fi
echo "proc_open liberado."

step "Pronto"
echo "Agora, no .env do site no Ploi: PLATFORM_GEOIP_PATH=$GEOIP_DIR"
echo "Depois, rode um deploy (ou php artisan config:cache) para a configuração valer."
