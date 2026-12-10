# Referência visual (telas aprovadas)

Telas desenhadas e validadas com o dono do produto, exportadas como HTML estático. Abra `index.html` no navegador para navegar entre elas (os links do menu e das abas funcionam). Cada tela tem também um print em `screenshots/`.

## Como usar
* **É referência, não código para copiar.** Implemente com componentes nativos do Filament 5 (tables, actions, modals, forms, infolists, sub-navigation). Não copie o CSS/HTML destas telas para o projeto.
* O que vale seguir: **estrutura da tela, colunas, filtros, ações (cabeçalho, linha, menu ⋯, em massa), campos, vocabulário e fluxo entre telas**.
* Cores e marca vêm das configurações do sistema do kit; o índigo daqui é provisório.
* Todos os textos viram chaves de tradução (pt_BR, en, es).
* Os dados mostrados são fictícios.
* Onde a tela tem algo que ainda não existe no passo atual (ex.: aba "Menus" durante o passo 2), **não implemente nem mostre**; a tela inteira é o alvo final.

## Telas
| Arquivo | Tela | Passo |
| --- | --- | --- |
| `Sidebar.html` | Menu lateral do cliente (nome da conta fixo, sem seletor) | 1 |
| `Equipe.html` | Conta e acesso (perfil; equipe "em breve"; MCP = fase 2) | 1 |
| `Sites.html` | Lista de sites | 2 |
| `SiteTabs.html` | Abas (sub-navegação) do site | 2 |
| `Dominios.html` | Domínios do site | 2 |
| `Modais.html` | Novo site, Nova página, Adicionar domínio, Publicar | 2 e 4 |
| `Tema.html` | Tema do site (variáveis CSS) | 3 |
| `Loja.html` | Loja de componentes (modal) | 3 e 4 |
| `Paginas.html` | Páginas e variantes do site | 4 |
| `Builder.html` | Editor de página (inclui "Cores do bloco") | 4 |
| `Menus.html` | Menus do site | 5 |
| `Formularios.html` | Formulários e regras | 5 |
| `Leads.html` | Leads | 5 |
| `Variantes.html` | Variantes, A/B e regras de entrega | 6 |
| `Contextos.html` | Contextos (árvore, herança, dados) | 7 |
| `Criativos.html` | Criativos no formato da biblioteca de anúncios | 7 |

## Plano por passo

### Passo 1: contas e acesso
* **Menu lateral (`Sidebar.html`)**: navegação do painel do cliente com os grupos da tela; mostrar só os itens que já existem (no fim do passo 1: nenhum item de negócio ainda, só o que o kit expõe ao `Customer`). Nome da conta fixo no topo via render hook. **Sem** seletor de conta.
* **Conta (`Equipe.html`)**: usar a página de perfil do kit (nome, e-mail, senha, 2FA); não recriar. Seção "Equipe" e "Agentes e MCP" não entram agora.
* **Admin**: ação "Criar conta de cliente" na tela de Usuários do kit (chama `CreateAccountForUser`).
* Pronto quando: cliente loga e vê painel vazio com o nome da conta; não vê telas do kit; não acessa nada de outra conta.

### Passo 2: sites, domínios e entrega
* **Sites (`Sites.html`)**: `SiteResource` → tabela com nome/slug, domínio principal, status, atualizado; busca; filtro por status; ação de cabeçalho "Novo site" (modal de `Modais.html`, só nome; o `temp-` é gerado). Ações de linha neste passo: Abrir, Domínios, Ver ao vivo, Arquivar, Excluir (com confirmação). Colunas "Páginas" e "Contexto", e ações Duplicar/Exportar/Importar/Tema ficam para os passos em que existirem.
* **Abas do site (`SiteTabs.html`)**: sub-navegação do registro; neste passo só "Domínios" e "Configurações" (nome do site).
* **Domínios (`Dominios.html` + modal "Adicionar domínio")**: tabela (domínio, função, status, verificado em, aponta para = site inteiro); card de instruções DNS com copiar (CNAME e ALIAS para o alvo da config); ações "Verificar agora", "Tornar principal", "Remover" (o `temp-` não tem remover). SSL aparece como status simples (sem Ploi neste passo).
* **Entrega**: página "em construção" do site no host `temp-*.avasi.localhost`; erros genéricos.
* Pronto quando: criar site gera o `temp-` acessível no navegador; adicionar domínio fica pendente e a verificação (fake nos testes) leva a ativo; isolamento entre contas testado.

### Passo 3: componentes e tema
* **Tema (`Tema.html`)**: cores (8 tokens com amostra + hex), tipografia, escala, arredondamento, botões; prévia; bloco ":root" gerado (pode ficar só para admin/debug).
* **Loja (`Loja.html`)**: catálogo lido do registro de componentes (categorias com contagem, busca, miniatura, Pré-visualizar). O botão "Adicionar" só funciona no passo 4.

### Passo 4: páginas e editor
* **Páginas (`Paginas.html`)**: tabela de endereços com variantes e status; Nova página (modal); Editar → editor; menu ⋯.
* **Editor (`Builder.html`)**: página Filament customizada em tela cheia: estrutura (↑ ↓, menu ⋯ do bloco), prévia desktop/mobile, painel Bloco | Página (SEO) com campos gerados do schema, elementos liga/desliga, aparência e **Cores do bloco**; Salvar rascunho; Publicar (modal de `Modais.html`); Histórico.
* **Loja**: "Adicionar" insere após o bloco selecionado.

### Passo 5: menus, formulários e leads
* `Menus.html`, `Formularios.html` (campos + regras SE/E/OU/ENTÃO + após envio + integrações + proteção), `Leads.html` (lista + detalhe com motivo do bloqueio).

### Passo 6: entrega inteligente
* `Variantes.html`: modo de entrega, pesos, regras ordenadas, fixação do visitante, métricas por variante.

### Passo 7: contextos e criativos
* `Contextos.html` (árvore, herança, abas de dados, segmentação) e `Criativos.html` (cartões, busca, abas Catalogados/Novos/Descartados/Histórico, remover = descartar).
