# Start Kit

Base Laravel 13 + Filament 5 para novos projetos: painel administrativo com usuários, papéis e permissões, auditoria, configurações do sistema (manutenção, recuperação de senha), gerenciador de arquivos em S3 (RustFS no desenvolvimento), notificações (sino, e-mail, Web Push), comunicados, perfil e interface em pt_BR, en e es. Tudo roda em Docker com Laravel Sail.

## Primeiro uso

Com Docker instalado, um comando sobe tudo (dependências, containers, banco, assets e diretrizes de IA):

```bash
./install.sh
```

Ou, passo a passo:

```bash
cp .env.example .env
vendor/bin/sail up -d
vendor/bin/sail artisan key:generate
vendor/bin/sail artisan migrate --seed
vendor/bin/sail artisan webpush:vapid --write
vendor/bin/sail npm install && vendor/bin/sail npm run build
```

Em máquina limpa, o primeiro `composer install` precisa de Docker (veja `docs/DEVELOPMENT.md`). O painel fica em http://app.avasi.localhost:8010/painel; o administrador vem do `AdminUserSeeder`.

## Testes

```bash
vendor/bin/sail artisan test --compact
```

## Documentação

* `docs/ARCHITECTURE.md` e `docs/DEVELOPMENT.md` descrevem o kit.
* `docs/PRODUCT.md`, `docs/DOMAIN.md` e `docs/UX.md` são modelos a preencher por cliente.
* `.ai/` contém diretrizes e regras para agentes de IA (Laravel Boost).
