# Domínio

## Glossário
* **Conta (account):** o tenant. Agrupa sites, contextos, leads etc. Hoje uma pessoa por conta.
* **Site:** conjunto de páginas servido em um ou mais domínios, com tema, menus e formulários próprios.
* **Domínio:** hostname que aponta para a plataforma (CNAME/ALIAS) e entrega um site ou uma página.
* **Página (slot):** um endereço do site (`/`, `/oferta`). Não tem conteúdo próprio: o conteúdo está nas variantes.
* **Variante:** uma versão do conteúdo de uma página (A, B, C...).
* **Versão:** snapshot do conteúdo de uma variante (rascunho ou publicada).
* **Bloco:** instância de um componente dentro de uma versão, com seus dados.
* **Componente:** um layout de um tipo do catálogo, chave `tipo.layout` (ex.: `hero.split-right`, "Hero · imagem à direita").
* **Tipo:** categoria do catálogo (hero, benefícios, preços...) com um único schema de campos; todos os seus layouts leem esse schema.
* **Layout:** o visual de um tipo (uma view). Trocar de layout dentro do tipo mantém todo o conteúdo. Não confundir com **Variante** (versão A/B de uma página).
* **Componente salvo da conta:** bloco pré-configurado salvo pelo cliente para reutilizar.
* **Tema:** tokens visuais do site (cores, fontes, raio, escala).
* **Menu:** lista hierárquica de links do site, usada por blocos de navegação/rodapé.
* **Formulário:** campos + regras + ações pós-envio + integrações; usado por blocos de formulário.
* **Lead:** um envio de formulário.
* **Regra de entrega:** condição que decide qual variante um visitante recebe.
* **Contexto:** nó da árvore de conhecimento (empresa, produto, oferta, público...) com dados tabelados.
* **Criativo:** anúncio catalogado (próprio ou de concorrente) ligado a um contexto.

## Entidades e relações
Toda entidade abaixo, exceto as globais marcadas, tem `account_id`.

* `accounts` 1—N `account_user` N—1 `users` (pivot com `role`; hoje uma linha por conta, papel dono).
* `accounts` 1—N `sites`.
* `sites` 1—N `domains` (`hostname` único global, `role`: primary/alias/redirect, `target`: site inteiro ou `page_id`, `dns_status`, `ssl_status`, `verified_at`, `last_checked_at`). Todo site tem um domínio padrão `{slug}.{domínio da plataforma}`.
* `sites` 1—1 `site_themes` (tokens em JSON validado).
* `sites` 1—N `pages` (`path` único por site, `is_home`, `delivery_mode`: single/ab/rules_ab, `sticky_days`, SEO).
* `pages` 1—N `page_variants` (`key` A/B/C, `name`, `weight`, `status`: active/paused/rule_only).
* `page_variants` 1—N `page_versions` (`blocks` JSON, `status`: draft/published/archived, `published_at`, `scheduled_for`, `note`, autor). No máximo uma `published` e uma `draft` por variante.
* `pages` 1—N `delivery_rules` (`position`, `conditions` JSON com E/OU, `page_variant_id`).
* `accounts` 1—N `saved_blocks` (componente + dados pré-preenchidos). Catálogo de componentes é **global** (código), não tabela.
* `sites` 1—N `menus` 1—N `menu_items` (`parent_id`, `position`, `label`, `link_type`: page/anchor/url/none, `page_id`, `url`, `new_tab`, `style`: link/button, `show_desktop`, `show_mobile`).
* `sites` 1—N `forms` 1—N `form_fields` (`name`, `type`, `label`, `required`, `options`, `position`), 1—N `form_rules` (`position`, `conditions`, `actions`, `enabled`), configurações pós-envio, integrações e proteção.
* `forms` 1—N `leads` (`data` JSON, `status`: accepted/accepted_without_integrations/blocked/integration_failed, `blocked_by_rule_id`, `tags`, `page_id`, `page_variant_id`, `utm` JSON, `ip_hash`, `user_agent`). `leads` 1—N `lead_deliveries` (tentativas de webhook).
* `page_stats_daily` (agregados: `page_variant_id`, `date`, `visits`, `conversions`).
* `contexts` (árvore: `parent_id`, `type`: company/product/offer/audience/campaign, `name`, segmentação: `niche`, `ticket`, `country`, `platforms`, `awareness`).
* Tabelas de dados do contexto (cada linha pertence a um contexto): `context_product_facts`, `context_competitors`, `context_audiences`, `context_brand_voices`, `context_notes` (anexos pelo kit de arquivos), `context_exclusions` (item herdado ocultado neste contexto).
* `contextables` (polimórfica): liga contextos a `sites`, `pages`, `page_variants`, `forms`.
* `creatives` (`context_id`, `owner`: own/competitor, `advertiser`, `library_id` / `external_id`, `platforms`, `status` ativo/inativo, `started_at`, `body`, `headline`, `cta`, `link_domain`, `media` (arquivos), `hook`, `angle`, `tags`, `is_reference`, `source`: ads_account/library_provider/manual, `discarded_at`, `discard_reason`). Único por (`account_id`, `source`, `external_id`).
* `creative_searches` (termo, filtros, contexto, data, `new_count`, `known_count`).

## Estados e transições
* **Domínio:** pending_dns → verified → (ssl) issuing → active; verified pode voltar a failing se o DNS sumir.
* **Versão:** draft → published (a anterior vira archived); draft → scheduled → published.
* **Variante:** active ⇄ paused; rule_only (só entra por regra). "Promover vencedora" = peso 100 nela e pausa as demais.
* **Lead:** accepted | accepted_without_integrations | blocked (com regra) | integration_failed → accepted (após reenvio ok).
* **Criativo:** novo → catalogado → (referência) | descartado. Descartado é definitivo para buscas futuras (pode ser restaurado manualmente).

## Eventos
* `PagePublished`, `DomainVerified`, `DomainFailing`, `LeadReceived`, `LeadBlocked`, `LeadIntegrationFailed`, `CreativeSearchCompleted`. Notificações relevantes usam o sistema de notificações do kit.

## Invariantes e regras conceituais
* Toda leitura e escrita de dados de cliente é filtrada por `account_id` do usuário logado; nunca confiar em IDs vindos da requisição sem esse escopo.
* `hostname` é único em toda a plataforma.
* Uma página tem sempre ao menos uma variante; soma dos pesos das variantes ativas no A/B = 100.
* Regras de entrega são avaliadas em ordem; a primeira que bater decide; se nenhuma bater, vale o A/B.
* A mesma variante é mantida para o visitante durante `sticky_days`.
* O visitante só recebe versões `published`; nunca rascunho.
* Blocos ligados a dados (menu, formulário) guardam só a referência (`menu_id`, `form_id`) e o visual; os dados vivem na entidade.
* Cores de bloco: ou referência a um token do tema, ou hex personalizado validado. Nunca classe CSS montada dinamicamente.
* Regras de formulário são sempre reavaliadas no servidor; o navegador só antecipa.
* Contexto efetivo = soma da cadeia de ancestrais; campos únicos o filho sobrescreve; listas acumulam, menos as ocultadas em `context_exclusions`. Vários contextos ligados a uma entidade são unidos.
* Criativo com mesma (`source`, `external_id`) nunca é duplicado; descartado não volta em nova busca.
