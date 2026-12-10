# UX

Referência visual aprovada: **`docs/ui-reference/`** (abra `index.html`; plano por passo em `docs/ui-reference/README.md`; prints em `screenshots/`). As telas são o alvo; a implementação usa componentes nativos do Filament 5, sem copiar o HTML/CSS. Original editável: canvas "Page Builder — Telas Filament" no claude.ai.

## Identidade visual (nome, logo, cores)
* Nome provisório: "PageBuilder". Nome, logo e cor primária vêm das configurações do sistema do kit (não fixar no código).
* Visual padrão do Filament; primária provisória índigo (#4F46E5).

## Vocabulário visível ao usuário
Use sempre estes termos na interface (via chaves de tradução):
* Site, Domínio, Página (não "slot"), Variante, Entrega, Regra, Publicar, Rascunho, Alterações não publicadas.
* Componente, Loja de componentes, Bloco, Estrutura, Salvos da conta, Tema, Cores do bloco, "Do tema", "Personalizada".
* Menu, Item, Formulário, Campo, Regra (SE / E / OU / ENTÃO / SENÃO), Lead, Bloqueado por regra.
* Contexto, Empresa, Produto, Oferta, Concorrente, Criativo, Gancho, Ângulo, Referência, Descartados.

## Navegação e agrupamentos
* Menu lateral do cliente: **Sites**, **Contextos**, **Leads**; grupo **Biblioteca**: Componentes; grupo **Configurações**: Conta (perfil do kit) e, na fase 2, Agentes e MCP.
* Sem seletor de conta: o nome da conta aparece fixo no topo do menu.
* Itens do kit (Usuários, Papéis, Permissões, Sistema, Comunicados, Auditoria, Arquivos) só aparecem para quem tem a permissão (equipe da plataforma).
* Dentro de um site: sub-navegação em abas: Páginas e variantes · Domínios · Menus · Formulários · Tema · Leads · Configurações (Filament record sub-navigation).
* O editor de página abre em tela cheia (sem menu lateral), com barra superior: voltar, endereço, status, seletor de variante, Desktop/Mobile, Histórico, Pré-visualizar, Salvar rascunho, Publicar.

## Telas e ações (resumo do canvas)
* **Sites:** tabela (nome, domínio principal, páginas, contexto, status, atualizado); ações: Abrir, Páginas e variantes, Domínios, Tema, Ver ao vivo, Duplicar, Exportar JSON, Arquivar, Excluir; cabeçalho: Importar site, Novo site.
* **Domínios:** instruções DNS com copiar; tabela (domínio, função, DNS, SSL, aponta para); ações: Verificar agora, Tornar principal, Redirecionar 301, Apontar para página, Ver instruções, Remover.
* **Páginas:** tabela (endereço + título, variantes, entrega, status, visitas, conversão); ações: Editar, Variantes, Ver ao vivo, Copiar link, SEO, Duplicar, Definir como inicial, Histórico, Despublicar, Excluir.
* **Variantes e entrega:** modo (única / A/B / regras + A/B), dias de fixação; tabela de variantes com peso; regras com SE/E/OU/ENTÃO, ordenar ↑ ↓, testar com URL; SENÃO = A/B.
* **Editor:** estrutura (↑ ↓ e menu do bloco), prévia, painel Bloco | Página (SEO). Campos do bloco, elementos liga/desliga, Aparência (fundo, espaçamento, visível em) e **Cores do bloco** (Fundo, Título, Texto, Botão fundo, Botão texto: "Do tema" / token / "Personalizada" + hex; "Restaurar cores do tema").
* **Loja de componentes:** modal com categorias e contagem, busca, filtros, "Inserir: após o bloco selecionado", cartões com miniatura, Pré-visualizar e Adicionar.
* **Menus, Formulários, Leads, Tema, Contextos, Criativos:** conforme canvas.
* **Criativos:** cartões no formato da biblioteca de anúncios (status, início da veiculação, plataformas, ID, anunciante, texto, mídia, barra de chamada). Ações: Próprio/Concorrente, tags, Marcar como referência, Vincular a outro contexto, Remover (com confirmação; vai para Descartados).

## Padrões de formulário e tabela
* Seguem `CLAUDE.md` seção 6 (Sections, grid responsivo, confirmação em destrutivas, traduções).
* Ordenação sempre por botões ↑ ↓ (sem arrastar e soltar).
* Tabelas com busca, filtros, ações de linha e ações em massa.

## Mensagens e notificações
* Notificações do kit para: domínio verificado/falhando, falha de webhook, busca de criativos concluída, publicação agendada executada.

## Responsividade e acessibilidade
* Painel funcional em telas estreitas (sidebar recolhe). Páginas publicadas: mobile-first, contraste mínimo 4.5:1 nos tokens padrão do tema.
