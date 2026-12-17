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

## Painéis
* **Dois painéis** (decisão do dono, fase posterior; até lá tudo pode seguir no `painel`):
  * `painel` (clientes): sites, contextos, leads, componentes salvos. Em `app.{domínio base}/painel`.
  * `admin` (equipe da plataforma): usuários, papéis, permissões, sistema, comunicados, auditoria, Horizon, contas de clientes. Em `admin.{domínio base}/admin`, preso ao host com `->domain()`.
* Mesmo guard e mesma tabela `users`; o acesso a cada painel é decidido em `User::canAccessPanel()` pelo papel (Administrator → `admin`; Customer → `painel`). Não repetir os dois guards do projeto do restaurante.
* Isso muda a regra `.ai/rules/filament.md` ("painel único"): atualizar a regra e mover os recursos do kit para `app/Filament/Admin` quando o painel `admin` for criado (pedir aprovação antes).
* Recursos novos descobertos automaticamente. Grupos de navegação novos com chaves de tradução lazy.
* `SiteResource` com sub-navegação (páginas, domínios, menus, formulários, tema, leads, configurações).
* Editor de página: página Filament customizada em tela cheia (`EditPageVariant`), com Livewire. Estado salvo por Actions (`SaveDraftVersion`, `PublishVersion`, `AddBlock`, `MoveBlock`, `UpdateBlockData`...).
* Loja de componentes: modal Livewire alimentado pelo registro de componentes.

## Registro de componentes (blocos): tipos e layouts
* O catálogo é feito de **tipos** (as categorias: `navigation`, `hero`, `benefits`, `social-proof`, `testimonials`, `pricing`, `faq`, `cta`, `form`, `footer`) e **layouts**. Cada tipo tem **um** schema de campos em `resources/views/page-builder/components/{tipo}/schema.php` (campos, elementos liga/desliga, slots de cor, espaçamento); cada layout é uma pasta `{tipo}/{layout}/` com `layout.php` + `view.blade.php` (+ miniaturas opcionais). A chave do bloco é `tipo.layout` (ex.: `hero.split-right`).
* `layout.php` traz rótulo e descrição (chaves `components.items.*` e `components.descriptions.*`; a descrição diz para que o layout serve e é mostrada e buscada na loja), tags, `uses` (campos e elementos que o layout mostra) e pode trocar só padrões: `elements` (liga/desliga padrão), `colors` (token de slots do tipo), `spacing`, `status` (`review`). Um layout nunca declara campos: campo novo entra no schema do tipo como opcional e os outros layouts o ignoram. Evite trocar o padrão de um elemento que o layout não usa (trocar de layout mantém o estado dos elementos).
* `ComponentRegistry` descobre as pastas e monta um `ComponentDefinition` por layout (`fromLayout()`); uma pasta no formato antigo (com `schema.php` próprio) falha ao carregar o catálogo. Validação, normalização, cores e elementos ficam em `BlockData`.
* Como todos os layouts de um tipo leem o mesmo schema, "Trocar layout" dentro do tipo não perde nada. O painel do bloco (`BlockForm`) mostra só o que está em `uses` e envia só os campos presentes no estado do formulário (campos escondidos não são enviados e continuam no bloco).
* Peças compartilhadas das views em `resources/views/page-builder/partials/` (`heading`, `actions`, `brand`, `nav-links`, `nav-toggle`, `check-list`, `logos`, `person`, `accordion`, `footer-links`, `lead-form`, `image`, `button`) sobre a camada `pb-*` de `resources/css/site.css`. As classes novas de uma view só entram no CSS público depois de `npm run build`.
* `components:validate` valida cada pasta de layout (schema do tipo + `layout.php`, traduções, Blade, trechos proibidos e render com o conteúdo padrão). `/teste/componentes/{chaves}` (só local, sobre o site de `components:audit-site`) renderiza vários layouts juntos para conferência visual.
* Blocos ligados a dados guardam só `menu_id`/`form_id`.
* Layouts são design próprio; nenhum markup copiado de bibliotecas de terceiros.

### Migração do catálogo antigo
* `MigrateBlocksToLayoutsSeeder` (à mão: `php artisan db:seed --class=MigrateBlocksToLayoutsSeeder --force`; fora do `DatabaseSeeder`) chama `MigrateLegacyBlocks`: todo bloco cuja chave não é um layout (versões em qualquer status e `saved_blocks`) vai para o layout do seu tipo (`LegacyBlockMapper`: sucessores fixos dos 12 componentes feitos à mão, regra por conteúdo para os gerados, campos copiados pelo nome quando cabem no schema) e as aprovações (`component_reviews`) de chaves fora do catálogo são removidas. Cada execução que muda algo grava um backup em `storage/app/private/block-migrations/`; rodar de novo não muda nada. Chave de tipo desconhecido fica como está e aparece no relatório.
* `RestoreLegacyBlocksSeeder` devolve o backup mais recente (ou o indicado na variável de ambiente `PB_MIGRATION_BACKUP` do comando): blocos, `updated_at` e aprovações. Para voltar ao catálogo antigo: `git revert` do commit que removeu as pastas, deploy, e esse seeder.
* `PageRenderer` registra em log (`page-builder.unknown-component`) todo bloco pulado por componente desconhecido.

## JSON de uma versão
```json
{"blocks":[{"id":"uuid","component":"hero.split-right","hidden":false,"visibility":{"desktop":true,"mobile":true},
  "elements":{"badge":true,"subtitle":true,"image":true,"secondary_button":false},
  "colors":{"background":{"token":"bg"},"button_bg":{"hex":"#16A34A"}},
  "spacing":"md","data":{"title":"...","subtitle":"...","button":{"text":"...","link":{"type":"anchor","target":"form"}},"image":{"media_id":123}}}]}
```
Validação contra o schema do tipo em toda escrita (Action). `data` guarda os campos de todo o tipo, inclusive os que o layout atual não mostra.

## Tema e cores (Tailwind 4)
* Tokens do site em `site_themes`; o PHP gera o bloco `:root { --c-primary: R G B; ... }` por site.
* CSS público compilado **uma vez** (entrada Vite separada, ex. `resources/css/site.css`, com `@source` nas views dos componentes). No `@theme` do Tailwind 4, as cores apontam para as variáveis (`--color-primary: rgb(var(--c-primary))`). Componentes usam só classes de token (`bg-primary`, `text-muted`).
* Derivar tons com `color-mix` em CSS (ex.: `--c-primary-dark`, `--c-primary-soft` a partir da primária), como no projeto `restaurant-menu`: o cliente escolhe poucas cores e o resto é calculado. Validar hex no servidor com fallback para o padrão.
* Cores por bloco: token → classe fixa; hex personalizado → variável CSS local no wrapper do bloco (`style="--b-bg: #16A34A"`) + classes que leem a variável. Nunca montar nomes de classe dinamicamente.

## Entrega pública (sites dos clientes)
* Hosts da plataforma (config): domínio base `avasi.com.br` (local: `avasi.localhost`), painel em `app.`, admin em `admin.`. As rotas do painel ficam presas a esses hosts (`Route::domain(...)`); o `Route::redirect('/', '/painel')` do kit só vale no host do painel.
* Nomes reservados de subdomínio: `www`, `app`, `admin`, `painel`, `api`, `mail`, `static`, `cdn` (lista em config).
* Resolução de site **sempre pelo hostname completo** na tabela `domains` (nunca "primeiro pedaço do host", erro do `restaurant-menu` que quebra `www.` e domínios próprios). Host desconhecido, não verificado ou de site inativo → 404 genérico.
* Páginas de erro públicas genéricas (401/403/404/500) sem vazar nomes, rotas ou sugestões.
* Qualquer outro host cai no `ServeSiteController` (sem `auth`, ver `.ai/rules/routes.md`): resolve `Host` → `domains` (verificado) → site → página por `path` → escolhe variante (regras, A/B, cookie de fixação) → entrega HTML da versão publicada.
* HTML renderizado na publicação e cacheado (Redis, chave por versão); a visita não monta Blade nem consulta muitas tabelas. Invalidação ao publicar.
* Contagem de visitas/conversões: incremento barato (Redis) e job agregando em `page_stats_daily`.
* Formulários públicos: endpoint POST com throttle, anti-spam, validação e regras no servidor (`SubmitLead` Action); webhook por job com retentativas (`DeliverLeadWebhook`).
* Imagens das páginas no disco `s3-public` (nunca a rota assinada `media.show`, que é privada).

## Domínios e SSL (produção no Ploi)
### Subdomínio temporário
* Todo site recebe ao criar um domínio `temp-{8 caracteres aleatórios}.{domínio base}` (ex.: `temp-k7f3x9q2.avasi.com.br`), estável, papel "padrão", não removível. Serve para ver o site sem domínio próprio.
* Páginas servidas em `temp-*` saem com `noindex` (evita indexação duplicada e reduz abuso para phishing).
* Infra feita uma única vez: DNS `*.avasi.com.br` → servidor; site no Ploi com subdomínios coringa; certificado Let's Encrypt coringa `avasi.com.br,*.avasi.com.br` via desafio DNS (DNS na Cloudflare + token). Criar subdomínio temporário é só uma linha no banco; nenhuma chamada à API.

### Domínio próprio do cliente
* O provisionamento fica atrás da interface `App\Contracts\DomainProvisioner`. Nas fundações só existe o driver `NullDomainProvisioner` (marca como ativo, sem chamada externa). O `PloiDomainProvisioner` é especificado em "Produção no Ploi" no fim deste documento.
* Recurso **Tenants** do Ploi (um vhost NGINX + certificado por domínio, na mesma instalação), via API:
  1. Cliente adiciona o domínio → `VerifyDomainDns` (job agendado a cada 5 min para pendentes) confere CNAME/ALIAS para o host da plataforma.
  2. Verificado → `ProvisionTenantDomain` chama `POST /api/servers/{server}/sites/{site}/tenants`.
  3. `RequestTenantCertificate` chama `POST /api/servers/{server}/sites/{site}/tenants/{tenant}/request-certificate`; status SSL atualizado ao concluir.
  4. Domínio removido → `DeprovisionTenantDomain` apaga o tenant no Ploi.
* Cliente Ploi isolado num serviço (`App\Services\PloiClient`), credenciais em `.env` (`PLOI_API_TOKEN`, `PLOI_SERVER_ID`, `PLOI_SITE_ID`); jobs idempotentes com retentativas; notificações do kit para verificado/falhando.
* Plano B para escala muito grande (milhares de domínios): proxy com TLS sob demanda (Caddy) na frente; não implementar agora.

### Desenvolvimento local
* `*.localhost` resolve para 127.0.0.1 no navegador e no Ubuntu (systemd-resolved): painel em `app.avasi.localhost:8010`, sites em `temp-xxxx.avasi.localhost:8010`, sem editar `/etc/hosts`.
* Domínio próprio em local: testes simulam o header `Host`; para ver no navegador, uma linha no `/etc/hosts` só quando necessário. Em local não há chamada ao Ploi (cliente fake por config).

## Contextos e criativos
* Resolução do contexto efetivo em `ResolveContext` (Action/serviço) com cache por versão do contexto.
* Importação por URL com IA: job que busca a página e propõe linhas para revisão (fase 1 pode ficar manual se a IA não estiver configurada).
* Criativos: adaptadores por fonte (`AdsAccountSource` — Meta Marketing API, `LibraryProviderSource` — provedor terceiro, `ManualSource`). Busca grava `creative_searches`; dedupe por (`source`, `external_id`); descartados ignorados. Mídias salvas pelo kit de arquivos.
* A Ad Library API oficial da Meta não retorna anúncios comerciais do Brasil; por isso concorrentes vêm de provedor terceiro ou link colado.

## Filas (Horizon)
Jobs: `VerifyDomainDns`, `RenderComponentThumbnail`, `PublishScheduledVersions`, `AggregatePageStats`, `DeliverLeadWebhook`, `SearchCreatives`, `SyncAdsAccountCreatives`, `ImportContextFromUrl`.

## Operador de componentes (projeto Python separado)
O operador gerava um componente por pasta a partir de kits de terceiros; esse formato foi substituído por tipos e layouts e as pastas geradas foram removidas. Se voltar a ser usado, a saída passa a ser uma pasta de layout (`layout.php` + `view.blade.php`, lendo o schema do tipo) com `'status' => 'review'`, validada por `components:validate`; as rotas de prévia neutra assinada (`components:preview-urls`) continuam para as miniaturas.

## Fase 2 (não implementar agora)
* Servidor MCP remoto com OAuth por conta, ferramentas geradas a partir dos schemas dos tipos (a IA escolhe tipo e layout pela descrição e preenche os campos); MCP Apps para formulário + prévia.
* Otimizador e cobrança por créditos: ver `PRODUCT.md`.

## Ordem sugerida de implementação
> **Foco atual: fundações da plataforma (passos 1 e 2).** Não avançar para os passos seguintes, nem para o operador de componentes, sem pedido explícito.

1. Contas, papel `Customer`, `BelongsToAccount`, permissões.
2. Sites + domínios (subdomínio `temp-` + domínio próprio com verificação de DNS e `NullDomainProvisioner`; sem Ploi) + entrega por host mínima + páginas de erro genéricas.
3. Registro de componentes + 8–10 componentes + tema por variáveis CSS.
4. Páginas, variantes, versões, editor e loja de componentes; publicar.
5. Menus e formulários (com regras) + leads.
6. Entrega A/B e regras + métricas básicas.
7. Contextos; depois criativos.

## Fundações: detalhamento dos passos 1 e 2
Telas de referência: `docs/ui-reference/` (seção "Plano por passo" do README de lá diz o que de cada tela entra em cada passo).
Seguir `CLAUDE.md` e `.ai/rules`: lógica em Actions, permissões no `PermissionCatalog`, textos nos 3 idiomas, recursos com `Schemas/` e `Tables/`, testes de feature para cada comportamento, Pint no fim.

### Passo 1: contas e acesso
1. **Migrations:** `accounts` (`name`, `slug` único, `status` active/suspended, timestamps) e `account_user` (`account_id`, `user_id`, `role`, único no par, timestamps).
2. **Modelos e enums:** `Account`, enum `AccountRole` (`Owner` por enquanto). `User::accounts()` e `User::currentAccount()`.
3. **`App\Support\CurrentAccount`** (singleton por requisição): resolve a conta do usuário logado; pode ser definida explicitamente (jobs, entrega pública, testes). Jobs nunca dependem do usuário logado: recebem o `account_id` e definem a conta.
4. **Trait `BelongsToAccount`:** relação `account()`, preenche `account_id` ao criar e aplica escopo global pela conta atual. Policies também conferem a conta (defesa dupla).
5. **Papel e permissões:** papel `Customer` no `RoleAndPermissionSeeder`; grupos `sites` (`sites.view|create|update|delete`) e `domains` (`domains.view|create|update|delete`) no catálogo, com labels nos 3 idiomas. Administrator continua com tudo.
6. **Criação de conta:** Action `CreateAccountForUser` (cria conta + vínculo owner + papel `Customer`). Por enquanto o Administrator cria o cliente pela tela de Usuários do kit, com uma ação "Criar conta de cliente"; cadastro público fica para depois.
7. **Painel:** cliente não vê os recursos do kit (já garantido pelas permissões). Nome da conta exibido fixo no topo do menu (render hook), sem seletor de conta.
8. **Testes:** criação de conta pela Action; escopo isola registros de contas diferentes; policy nega acesso a registro de outra conta mesmo com ID direto; teste catálogo × seeder e `TranslationParityTest` verdes.

### Passo 2: sites, domínios e entrega por host
1. **Config `config/platform.php`:** `base_domain` (local `avasi.localhost`, produção `avasi.com.br`), host do painel (`app.`), host do admin (`admin.`), alvo do CNAME (`sites.{base}`) e IPs aceitos, nomes reservados, prefixo `temp-`, driver do provisionador (`null`). Valores via `.env`.
2. **Migrations:** `sites` (`account_id`, `name`, `slug` único por conta, `status` active/archived, timestamps) e `domains` (`account_id`, `site_id`, `hostname` único global, `kind` temporary/custom, `role` primary/alias/redirect, `status` pending/verified/active/failing, `verified_at`, `last_checked_at`, `last_error`). Coluna de página-alvo fica para o passo 4.
3. **Modelos e enums:** `Site`, `Domain` (ambos `BelongsToAccount`), `SiteStatus`, `DomainKind`, `DomainRole`, `DomainStatus`. Normalização de hostname num só lugar (`App\Support\Hostname`): minúsculas, sem porta, sem ponto final, IDN para punycode.
4. **Actions:**
   * `CreateSite`: cria o site e o domínio `temp-{8 chars}` (único, minúsculas e dígitos, sem nomes reservados), `kind` temporary, `role` primary, `status` active.
   * `UpdateSite`, `ArchiveSite`, `DeleteSite` (confirmação; remove domínios).
   * `AddCustomDomain`: valida formato, recusa o domínio base e seus subdomínios, recusa duplicado; cria `pending`.
   * `VerifyDomain`: consulta DNS via interface `DnsResolver` (fake nos testes); CNAME para o alvo ou A/AAAA para os IPs aceitos → `verified`, chama o provisionador → `active`; falha → `failing` com `last_error`.
   * `MakeDomainPrimary`, `RemoveDomain` (o temporário não pode ser removido).
   * `DomainProvisioner` com `NullDomainProvisioner`.
5. **Jobs e agenda:** `VerifyPendingDomains` a cada 5 min (pendentes e `failing`) disparando `VerifyDomainDns` por domínio. Notificações `DomainVerified` e `DomainFailing` pelo catálogo de notificações do kit.
6. **Filament (painel do cliente):** `SiteResource` (lista, criar, editar, arquivar, excluir) com sub-navegação do site; tela de Domínios do site: tabela (domínio, função, status, verificado em), ação de cabeçalho "Adicionar domínio" com instruções de DNS, ações de linha "Verificar agora", "Tornar principal", "Remover" (com confirmação). `SitePolicy` e `DomainPolicy` com permissão + conta. Seguir o canvas de telas.
7. **Roteamento por host:**
   * host do painel → painel (e o `redirect('/', '/painel')` do kit só nesse host);
   * host do admin → reservado (painel admin vem depois);
   * domínio base puro → página simples da plataforma ou redirecionamento ao painel;
   * qualquer outro host → entrega de site: normaliza, busca em `domains` (sem escopo de usuário, consulta explícita), exige `active` e site não arquivado, define a `CurrentAccount` do site; senão 404 genérico.
   * Domínio com `role` redirect → 301 para o primário, mantendo caminho e query.
8. **Entrega mínima (`ServeSiteController`):** por enquanto, uma página "em construção" com o nome do site (as páginas reais vêm no passo 4). Em hosts `temp-*`: `<meta name="robots" content="noindex">` e header `X-Robots-Tag: noindex`.
9. **Páginas de erro públicas** genéricas (401/403/404/500), sem vazar nada; o painel mantém as do Filament.
10. **Testes:** normalização de hostname; geração do temporário (único, sem reservados); validação de domínio próprio (base e duplicado recusados); verificação de DNS com resolver fake (pending → verified → active, e falha → failing); host temporário entrega o site; host desconhecido e site arquivado → 404; host do painel não é capturado pela entrega; redirect 301; `noindex` nos temporários; cliente não acessa site/domínio de outra conta pelo painel.

**Fora dos passos 1 e 2:** páginas, variantes, componentes, temas, menus, formulários, Ploi real, painel admin separado, cobrança.

## Produção no Ploi
Objetivo: colocar a plataforma em produção em `avasi.com.br`, com subdomínios temporários e domínios próprios de clientes com SSL. As fundações já têm `DomainProvisioner` (interface), `NullDomainProvisioner`, `VerifyDomain`, `RemoveDomain` e os jobs de verificação; aqui entra o driver real.

### 1. Domínio da plataforma
* Trocar os exemplos `avapages.com`/`avapages.localhost` por `avasi.com.br`/`avasi.localhost` em `docs/`, `.env.example` e defaults de `config/platform.php`.
* Produção: `PLATFORM_BASE_DOMAIN=avasi.com.br` → painel `app.avasi.com.br`, admin `admin.avasi.com.br`, temporários `temp-xxxxxxxx.avasi.com.br`, alvo do CNAME `sites.avasi.com.br`, `PLATFORM_ACCEPTED_IPS` = IP(s) do servidor (para domínios raiz com ALIAS/ANAME).
* `avasi.com.br` puro é servido pela própria aplicação (página simples ou redirecionamento para o painel).

### 2. Driver `PloiDomainProvisioner` (código)
* `config/services.php` → `ploi`: `token` (`PLOI_API_TOKEN`), `server_id` (`PLOI_SERVER_ID`), `site_id` (`PLOI_SITE_ID`), `base_url` (`https://ploi.io/api`). `PLATFORM_DOMAIN_PROVISIONER=ploi` liga o driver no `AppServiceProvider` (o `match` já existe).
* `App\Services\PloiClient`: HTTP do Laravel (sem dependência nova), `Authorization: Bearer`, `Accept: application/json`, timeout curto, retentativa em 429/5xx. Métodos: `createTenant`, `listTenants`, `requestTenantCertificate`, `deleteTenant`.
  * Criar tenant: `POST /servers/{server}/sites/{site}/tenants` com `{"tenants": ["<hostname>"]}`.
  * Pedir certificado: `POST /servers/{server}/sites/{site}/tenants/{tenant}/request-certificate` com `{"domains": "<hostname>", "webhook": "<URL assinada>"}`. O Ploi chama o `webhook` quando o certificado foi emitido.
  * Remover: `DELETE` do tenant (ver doc "delete tenant" da API); 404 conta como sucesso.
* `provision()` não chama a API direto: despacha o job `ProvisionPloiTenant` (fila `domains`, retentativas com backoff). O job garante o tenant (lista antes; se já existe, segue), pede o certificado com o webhook e deixa o domínio em `verified` até a confirmação.
* Webhook: rota pública assinada (`URL::signedRoute`, por domínio) fora dos hosts de site, sem `auth` (ver `.ai/rules/routes.md`), com throttle. Ao receber: marca `active`, grava `provisioned_at`, limpa `last_error`. Idempotente.
* Rede de segurança: job agendado `CheckProvisioningDomains` (a cada 10 min) para domínios `verified` há mais de 15 min: testa HTTPS no hostname; se responde com certificado válido, marca `active`; após 2 h sem sucesso, registra `last_error = ploi_certificate_timeout`, notifica (catálogo de notificações) e permite "Verificar agora" refazer o pedido.
* `deprovision()` despacha `DeprovisionPloiTenant` (idempotente). Erros da API ficam em `last_error` com códigos (`ploi_tenant_failed`, `ploi_certificate_failed`), com tradução para exibir na tela de domínios.
* Migration: `domains.provisioned_at` (nullable).
* Testes com `Http::fake`: criação idempotente do tenant, pedido de certificado com webhook assinado, webhook ativa o domínio (e recusa assinatura inválida), timeout marca erro, remoção chama o delete e aceita 404, driver `null` continua igual.

### 3. Infra (feito pelo dono no painel do Ploi e na Cloudflare)
1. **DNS (Cloudflare, "DNS only")**: `A avasi.com.br → IP` e `A *.avasi.com.br → IP` (o coringa cobre `app.`, `admin.`, `sites.` e os `temp-`).
2. **Site no Ploi**: domínio `avasi.com.br`, com **subdomínios coringa** ligados; deploy do repositório; `.env` de produção.
3. **SSL coringa**: certificado Let's Encrypt `avasi.com.br,*.avasi.com.br` via DNS (provedor Cloudflare + token).
4. **Token da API do Ploi** → `PLOI_API_TOKEN`; anotar `PLOI_SERVER_ID` e `PLOI_SITE_ID`.
5. **Filas e agenda**: daemon do Horizon e o cron do `schedule:run` no Ploi.
6. Testar: criar site (abre no `temp-`), adicionar um domínio de teste com CNAME para `sites.avasi.com.br`, aguardar verificação + SSL.

