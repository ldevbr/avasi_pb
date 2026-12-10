# Desenvolvimento

Todos os comandos rodam via Sail (`vendor/bin/sail ...`).

## Primeiro uso
O jeito rápido é o script, que só precisa de Docker. Ele faz todas as etapas abaixo, mais o `boost:install`, e pode rodar de novo a qualquer momento (por exemplo, depois de um `git pull`): pula o que já está feito e nunca sobrescreve o `.env`, a `APP_KEY` nem as chaves VAPID.

```bash
./install.sh
```

Passo a passo manual: em máquina limpa não existe `vendor/`; o primeiro `composer install` precisa de Docker. Não há imagem `laravelsail/php85-composer`; a de PHP 8.4 com `--ignore-platform-reqs` funciona:

```bash
docker run --rm -u "$(id -u):$(id -g)" -v "$(pwd):/var/www/html" -w /var/www/html laravelsail/php84-composer:latest composer install --ignore-platform-reqs
```

Depois:

```bash
cp .env.example .env
vendor/bin/sail up -d
vendor/bin/sail artisan key:generate
vendor/bin/sail artisan migrate --seed
vendor/bin/sail artisan webpush:vapid --write
vendor/bin/sail npm install && vendor/bin/sail npm run build
```

Painel em http://app.avasi.localhost:8010/painel (o host vem de `APP_URL` e `PLATFORM_BASE_DOMAIN`); os sites temporários respondem em http://temp-xxxxxxxx.avasi.localhost:8010. O usuário administrador é criado pelo `AdminUserSeeder` (veja o seeder). Buckets são criados automaticamente pelo `rustfs-init`.

## Serviços e portas
Ver `docs/ARCHITECTURE.md`. E-mails de desenvolvimento chegam ao Mailpit (http://localhost:8035); console do RustFS em http://localhost:9011.

## Comandos úteis
* Front em desenvolvimento: `vendor/bin/sail npm run dev`.
* Agenda (verificação de domínios próprios a cada 5 min e publicações agendadas a cada minuto): `vendor/bin/sail artisan schedule:work`. Não há serviço de agenda no `compose.yaml`.
* Filas: o serviço `horizon` roda sozinho; painel em `/horizon` (acesso restrito). Depois de `horizon:terminate` ou de mudar o `.env`, pode ser preciso `vendor/bin/sail restart horizon`.
* Chaves VAPID de Web Push: `vendor/bin/sail artisan webpush:vapid --write`.
* Notificação de teste: `vendor/bin/sail artisan notifications:test usuario@exemplo.com --sync`.
* Diagnóstico de notificações: `vendor/bin/sail artisan notifications:diagnose`.
* Formatação: `vendor/bin/sail bin pint --dirty`.
* Testes: `vendor/bin/sail artisan test --compact` (ou `--filter=Nome`).
* Boost (agentes): `vendor/bin/sail artisan boost:install --guidelines --skills --mcp -n` após mudar `.ai/` ou `boost.json`.

## Workflow
* Leia `.ai/rules/index.md` antes de editar um arquivo.
* Novos textos de interface: chaves nos três idiomas.
* Novas permissões: `PermissionCatalog` + seeder.
* Rode Pint e os testes afetados antes de commitar; suíte completa no fim.
* `docs/superpowers/` e `.superpowers/` ficam fora do git.

## Adaptando para um cliente
Preencha `docs/PRODUCT.md`, `docs/DOMAIN.md`, `docs/UX.md` e a seção "Contexto do Projeto" em `.ai/guidelines/project.md`, depois rode o `boost:install` acima.
