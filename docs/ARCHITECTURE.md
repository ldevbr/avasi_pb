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

---

# Page builder (específico deste projeto)

Tudo abaixo é construído **sobre** o kit: reaproveitar usuários, perfil (nome, e-mail, senha, 2FA), papéis/permissões, arquivos (S3 + media library), notificações, activity log, settings, Horizon e i18n. Não recriar nada disso.

## Contas (multiconta simples, sem tenancy do Filament)
* Tabelas `accounts` e `account_user` (pivot com `role`). Hoje cada conta tem um único usuário (papel `owner`); o pivot já permite equipe no futuro.
* Novo papel Spatie `Customer` no `RoleAndPermissionSeeder`, com as permissões do page builder. A equipe da plataforma continua com `Administrator`.
* Conta atual: `App\Support\CurrentAccount` (resolve a conta do usuário logado; uma só por enquanto).
* Trait `BelongsToAccount` nos modelos de cliente: preenche `account_id` ao criar e aplica escopo global pela conta atual. Policies também conferem a conta (defesa em profundidade). Administrator pode ver tudo apenas em telas de suporte explícitas.
* Criação de conta no cadastro/primeiro acesso por uma Action (`CreateAccountForUser`), que também cria o site de exemplo opcional.

## Permissões (PermissionCatalog)
Novos grupos: `sites`, `domains`, `pages`, `forms`, `leads`, `menus`, `themes`, `contexts`, `creatives`, `components` (salvos da conta). Ex.: `sites.view|create|update|delete`, `pages.publish`, `leads.export`, `creatives.sync`. Labels em `lang/*/permissions.php`.

## Painel
* Mesmo painel `painel`. Recursos novos descobertos automaticamente. Grupos de navegação novos com chaves de tradução lazy.
* `SiteResource` com sub-navegação (páginas, domínios, menus, formulários, tema, leads, configurações).
* Editor de página: página Filament customizada em tela cheia (`EditPageVariant`), com Livewire. Estado salvo por Actions (`SaveDraftVersion`, `PublishVersion`, `AddBlock`, `MoveBlock`, `UpdateBlockData`...).
* Loja de componentes: modal Livewire alimentado pelo registro de componentes.

## Registro de componentes (blocos)
* Cada componente = schema PHP + view Blade. Proposta: `app/PageBuilder/Components/<Categoria>/<Nome>Component.php` (schema: campos, tipos, limites, elementos opcionais, slots de cor, defaults, categoria, tags) e `resources/views/page-builder/components/<categoria>/<nome>.blade.php`. **Pasta nova: confirmar com o dono antes de criar** (regra do kit).
* Registro por descoberta (sem `match`/mapa manual). O formulário do Filament, a validação e (fase 2) as ferramentas MCP são gerados a partir do schema. Rótulos do schema são chaves de tradução.
* Blocos ligados a dados guardam só `menu_id`/`form_id`.
* Miniaturas da loja geradas por job (render do componente com dados default + screenshot) e salvas no `s3-public`.
* Biblioteca inicial própria (~40–60 componentes). O repositório `components-shuffle` serve só de referência de estrutura; não copiar componentes de bibliotecas licenciadas de terceiros.

## JSON de uma versão
```json
{"blocks":[{"id":"uuid","component":"hero.image-right","hidden":false,"visibility":{"desktop":true,"mobile":true},
  "elements":{"badge":true,"subtitle":true,"image":true,"secondaryButton":false},
  "colors":{"background":{"token":"bg"},"button_bg":{"hex":"#16A34A"}},
  "spacing":"md","data":{"title":"...","subtitle":"...","button":{"text":"...","link":{"type":"anchor","target":"form"}},"image":{"media_id":123}}}]}
```
Validação contra o schema do componente em toda escrita (Action).

## Tema e cores (Tailwind 4)
* Tokens do site em `site_themes`; o PHP gera o bloco `:root { --c-primary: R G B; ... }` por site.
* CSS público compilado **uma vez** (entrada Vite separada, ex. `resources/css/site.css`, com `@source` nas views dos componentes). No `@theme` do Tailwind 4, as cores apontam para as variáveis (`--color-primary: rgb(var(--c-primary))`). Componentes usam só classes de token (`bg-primary`, `text-muted`).
* Cores por bloco: token → classe fixa; hex personalizado → variável CSS local no wrapper do bloco (`style="--b-bg: #16A34A"`) + classes que leem a variável. Nunca montar nomes de classe dinamicamente.

## Entrega pública (sites dos clientes)
* As rotas do painel ficam presas ao domínio da plataforma (`Route::domain(config('app.panel_domain'))`); o `Route::redirect('/', '/painel')` do kit só vale nesse domínio.
* Qualquer outro host cai no `ServeSiteController` (sem `auth`, ver `.ai/rules/routes.md`): resolve `Host` → `domains` (verificado) → site → página por `path` → escolhe variante (regras, A/B, cookie de fixação) → entrega HTML da versão publicada.
* HTML renderizado na publicação e cacheado (Redis, chave por versão); a visita não monta Blade nem consulta muitas tabelas. Invalidação ao publicar.
* Contagem de visitas/conversões: incremento barato (Redis) e job agregando em `page_stats_daily`.
* Formulários públicos: endpoint POST com throttle, anti-spam, validação e regras no servidor (`SubmitLead` Action); webhook por job com retentativas (`DeliverLeadWebhook`).
* Imagens das páginas no disco `s3-public` (nunca a rota assinada `media.show`, que é privada).

## Domínios e SSL
* Produção: Caddy na frente com `on_demand_tls`; o `ask` chama um endpoint interno que responde 200 só para `hostname` verificado. Local: Sail sem SSL, testar com `/etc/hosts` ou `*.localhost`.
* `VerifyDomainDns` (job agendado a cada 5 min para pendentes) confere CNAME/ALIAS e atualiza status; notifica o cliente.

## Contextos e criativos
* Resolução do contexto efetivo em `ResolveContext` (Action/serviço) com cache por versão do contexto.
* Importação por URL com IA: job que busca a página e propõe linhas para revisão (fase 1 pode ficar manual se a IA não estiver configurada).
* Criativos: adaptadores por fonte (`AdsAccountSource` — Meta Marketing API, `LibraryProviderSource` — provedor terceiro, `ManualSource`). Busca grava `creative_searches`; dedupe por (`source`, `external_id`); descartados ignorados. Mídias salvas pelo kit de arquivos.
* A Ad Library API oficial da Meta não retorna anúncios comerciais do Brasil; por isso concorrentes vêm de provedor terceiro ou link colado.

## Filas (Horizon)
Jobs: `VerifyDomainDns`, `RenderComponentThumbnail`, `PublishScheduledVersions`, `AggregatePageStats`, `DeliverLeadWebhook`, `SearchCreatives`, `SyncAdsAccountCreatives`, `ImportContextFromUrl`.

## Fase 2 (não implementar agora)
* Servidor MCP remoto com OAuth por conta, ferramentas geradas a partir do schema dos componentes; MCP Apps para formulário + prévia.
* Otimizador e cobrança por créditos: ver `PRODUCT.md`.

## Ordem sugerida de implementação
1. Contas, papel `Customer`, `BelongsToAccount`, permissões.
2. Sites + domínios (com subdomínio padrão) + `ServeSiteController` mínimo.
3. Registro de componentes + 8–10 componentes + tema por variáveis CSS.
4. Páginas, variantes, versões, editor e loja de componentes; publicar.
5. Menus e formulários (com regras) + leads.
6. Entrega A/B e regras + métricas básicas.
7. Contextos; depois criativos.
