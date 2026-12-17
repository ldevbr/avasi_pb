# Produto

## Visão geral
Plataforma SaaS de páginas de vendas (landing pages). O cliente cria sites, aponta o próprio domínio para a plataforma e monta páginas escolhendo componentes prontos numa "loja de componentes". Cada endereço (página) pode ter várias variantes, entregues por teste A/B ou por regras (UTM, dispositivo etc.). Os formulários capturam leads com regras de filtragem. Um gerenciador de contextos guarda, de forma tabelada, tudo sobre empresa, produtos, ofertas, concorrentes, criativos e público, para alimentar IAs na criação de copy e, no futuro, gerar inteligência.

Primeiro uso: interno (o dono do projeto usa para os próprios projetos). Depois de validado, pode virar produto vendido. A base já nasce multiconta (SaaS).

## Objetivos
* Eliminar a necessidade de contratar hospedagem para ter páginas: o cliente só aponta o domínio.
* Montar páginas rápido, sem arrastar e soltar: clicar para adicionar, ordenar com ↑ ↓, editar campos.
* Testar e otimizar páginas (variantes, A/B, regras) sem trocar de URL.
* Ter dados estruturados (contextos, criativos, resultados) para IA e inteligência futura.

## Usuários e perfis
* **Cliente (dono da conta):** hoje, **uma pessoa por conta**. Vê e altera somente os dados da própria conta. No futuro poderá haver mais pessoas por conta (o modelo de dados já prevê).
* **Equipe da plataforma (Administrator do kit):** gerencia usuários, papéis, configurações do sistema, comunicados, auditoria e Horizon, usando as telas que já vêm no kit.

## Funcionalidades

### MVP (fase 1, uso próprio)
1. **Contas (multiconta simples):** cada cliente tem uma conta; tudo pertence a uma conta. Sem o tenancy do Filament, sem seletor de conta.
2. **Sites:** CRUD, duplicar, arquivar, exportar/importar JSON, contextos vinculados, tema.
3. **Domínios:** subdomínio padrão da plataforma + domínios próprios por CNAME/ALIAS, verificação automática de DNS e SSL automático. Funções: principal, alias, redirecionamento 301; pode apontar para o site inteiro ou para uma página específica.
4. **Páginas (slots) e variantes:** cada página é um endereço do site; cada página tem uma ou mais variantes; rascunho e versão publicada; histórico de versões; publicar agora ou agendar.
5. **Entrega:** variante única, teste A/B por peso ou regras + A/B. O visitante fica preso na mesma variante por um período (cookie).
6. **Editor de página (builder):** estrutura de blocos com ↑ ↓, duplicar, ocultar, ocultar só no mobile, trocar layout, salvar como componente da conta, copiar para outra variante, remover. Painel de campos do bloco: textos, imagens, links, elementos liga/desliga, **cores do bloco** (do tema ou personalizadas), espaçamento, visibilidade por dispositivo. Prévia desktop/mobile.
7. **Loja de componentes:** catálogo por tipo (navegação, hero, benefícios, depoimentos, prova social, preços, FAQ, CTA, formulário, rodapé), cada tipo com vários layouts descritos (para que serve cada um), busca, filtros, miniatura, pré-visualizar, adicionar. Inclui "Salvos da conta". A variedade vem de layout × cores do bloco × tema, não de milhares de componentes.
8. **Tema do site:** tokens de cor, fontes, escala, arredondamento e estilo de botão, aplicados por variáveis CSS.
9. **Menus:** menus do site com itens e subitens (página do site, âncora, URL externa), botão em destaque, visibilidade por dispositivo. Blocos de navegação/rodapé referenciam um menu.
10. **Formulários:** campos tipados, regras SE/ENTÃO (E/OU) com ações: não cadastrar e mostrar mensagem, cadastrar sem integrações, adicionar tag, redirecionar, mostrar/esconder campo, tornar obrigatório. Após o envio (mensagem ou redirecionamento, repasse de UTMs), webhook, anti-spam, bloqueio de duplicados, aceite LGPD.
11. **Leads:** todos os envios, inclusive bloqueados por regra, com motivo; filtros; exportar CSV; reenviar integração; aceitar manualmente; excluir (LGPD).
12. **Métricas básicas:** visitas e conversões por página e variante.
13. **Contextos:** árvore (empresa → produto → oferta), herança e combinação; dados tabelados (produto, concorrentes, criativos, público, voz da marca, notas e anexos); segmentação fixa; importação assistida por IA a partir de URL; "pacote resolvido" para IA.
14. **Criativos:** catálogo por contexto no formato da biblioteca de anúncios; próprios (via conta de anúncios conectada) e de concorrentes (via provedor terceiro ou link colado); remover = descartar e catalogar para não voltar em novas buscas; marcar como referência; tags de gancho/ângulo.

### Fase 2
* Servidor MCP remoto (OAuth por conta) para agentes (Claude, ChatGPT, Cursor) criarem e editarem páginas; formulários e prévia via MCP Apps.
* Analytics detalhado (rolagem, cliques, abandono de formulário).
* Mais pessoas por conta (equipe).

### Fase 3
* Otimizador autônomo: gatilhos por métrica criam variante, testam com parte do tráfego e promovem ou revertem.
* Cobrança por uso com créditos pré-pagos (Pix), limite de gasto e carência.

## Escopo
* **Dentro:** o que está em "MVP".
* **Fora agora:** arrastar e soltar livre, bloco de código HTML livre, cobrança, otimizador, MCP, coleta automática por scraping próprio.

## Regras de produto
* O cliente nunca vê dados de outra conta.
* Publicar nunca derruba a página: a versão anterior continua no ar até a nova estar pronta; histórico permite voltar.
* Removido/descartado em criativos não reaparece em novas buscas.
* Lead bloqueado por regra fica registrado com o motivo e não dispara integrações.
* Domínio só é servido depois de verificado; o subdomínio padrão não pode ser removido.

## Fora do kit base
Autenticação, usuários, papéis, permissões, arquivos, notificações, comunicados, auditoria e configurações do sistema já vêm no kit (ver `ARCHITECTURE.md`). O perfil do usuário (nome, e-mail, senha, 2FA) é a página de perfil do kit; não recriar.
