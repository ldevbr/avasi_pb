# Arquitetura

## Stack
Laravel 13, Filament 5 (painel único `painel`), Livewire, Tailwind, MySQL, Redis, Horizon (filas), Spatie Permission, activity log, Web Push.

## Serviços (Sail)
`compose.yaml` define: `laravel.test` (app), `horizon` (filas), `mysql`, `redis`, `mailpit`, `rustfs` e `rustfs-init` (cria os buckets com `amazon/aws-cli`).

| Serviço | Porta no host (padrão) |
| --- | --- |
| App | 8010 (`APP_PORT`) |
| Vite | 5174 (`VITE_PORT`) |
| MySQL | 3310 (`FORWARD_DB_PORT`) |
| Redis | 6390 (`FORWARD_REDIS_PORT`) |
| Mailpit SMTP / painel | 1035 / 8035 |
| RustFS S3 / console | 9010 / 9011 |

## Armazenamento e S3
Dois discos: `s3` (privado, padrão) e `s3-public`. O RustFS local é só um servidor S3 compatível; para usar outro (AWS, MinIO, R2...) altere apenas as variáveis no `.env` (`AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_PUBLIC_BUCKET`, `AWS_ENDPOINT`, `AWS_PUBLIC_URL`, `AWS_USE_PATH_STYLE_ENDPOINT`). Nenhum código referencia o RustFS.

## Configurações do sistema
`App\Settings\SystemSettings` é lido por `App\Support\SystemSettingsReader` (tolera tabela ausente) e aplicado a cada requisição por `App\Http\Middleware\ApplySystemSettings`. Edição em Configurações → Sistema (`App\Filament\Pages\ManageSystem`), salva por `SaveSystemSettings`. Inclui modo de manutenção (`EnforceMaintenanceMode`) e liga/desliga da recuperação de senha (`BlockDisabledPasswordReset`).

## Arquivos
Tela Arquivos com pastas, lixeira, restauração e exclusão definitiva. Modelo `App\Models\FileEntry`; operações em `app/Actions` (`UploadFile`, `CreateFolder`, `RenameFileEntry`, `MoveFileEntry`, `TrashFileEntry`, `RestoreFileEntry`, `ForceDeleteFileEntry`). Arquivos privados só são servidos por `App\Support\MediaUrl` e a rota assinada `media.show`; visualização inline apenas para tipos seguros; tipos bloqueados em `FileTypeRules`. Para anexos em outros modelos: trait `App\Concerns\InteractsWithAttachments` e campo `App\Filament\Forms\AttachmentUpload`.

## Notificações
Tipos estendem `App\Notifications\AppNotification` e são registrados em `App\Support\NotificationCatalog`. Canais: banco (sino), e-mail e Web Push; o usuário escolhe preferências no perfil. Entrega push por `SendWebPushNotification`.

## Comunicados
`App\Models\Announcement` com público e canais; envio por `App\Actions\SendAnnouncement`, entregue só a destinatários ativos conforme canais ∩ preferências. O destinatário marca como lido.

## Permissões
Catálogo único em `App\Support\PermissionCatalog`, semeado por `RoleAndPermissionSeeder`. Papéis e permissões são gerenciados em recursos Filament; Administrator passa por `Gate::before`. Há também página de auditoria (`AuditLog`) sobre o activity log.

## Internacionalização
`lang/pt_BR`, `lang/en`, `lang/es`, com `TranslationParityTest` garantindo as mesmas chaves. Sem textos literais na interface.

## Agentes de IA
`boost.json` + Laravel Boost geram `CLAUDE.md`, `AGENTS.md`, `.mcp.json` e skills. Diretrizes em `.ai/guidelines/project.md` e regras por caminho em `.ai/rules/`.
