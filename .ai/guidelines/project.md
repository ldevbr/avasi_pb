# Diretrizes Específicas do Projeto

Regras permanentes para agentes de IA neste repositório. Complementam as instruções, skills e ferramentas do Laravel Boost.

---

# 1. Contexto do Projeto

Plataforma SaaS de páginas de vendas (landing pages) multiconta: o cliente aponta o próprio domínio, monta páginas com componentes prontos (sem arrastar e soltar), testa variantes por A/B ou regras, captura leads com formulários com regras e mantém contextos tabelados (produto, concorrentes, criativos) para uso por IA. Hoje uma pessoa por conta; o painel do kit (usuários, papéis, sistema) é da equipe da plataforma.

Antes de implementar funcionalidades relevantes, consulte somente a documentação necessária para a tarefa atual. Não carregue toda a documentação em toda tarefa.

* `docs/PRODUCT.md` — objetivos, funcionalidades, usuários, escopo e regras de produto.
* `docs/DOMAIN.md` — entidades, relações, estados, eventos, invariantes e regras conceituais.
* `docs/UX.md` — padrões de interface, vocabulário visível e convenções de tela.
* `docs/ARCHITECTURE.md` — stack, padrões técnicos, organização da aplicação e decisões arquiteturais.
* `docs/DEVELOPMENT.md` — ambiente local, comandos, workflow e ferramentas.

---

# 2. Hierarquia de Contexto

* PRODUCT.md responde: o que o produto deve fazer?
* DOMAIN.md responde: como o negócio funciona?
* UX.md responde: como o produto deve parecer e se comportar?
* ARCHITECTURE.md responde: como o sistema é construído?
* DEVELOPMENT.md responde: como trabalhar no projeto?

Em conflito: o código atual vence a documentação; se o código contradiz uma regra de produto, pergunte antes de mudar.

---

# 3. Ambiente

* Todos os comandos rodam via Sail: `vendor/bin/sail artisan ...`, `vendor/bin/sail composer ...`, `vendor/bin/sail npm ...`.
* Detalhes (portas, serviços, primeiro uso) em `docs/DEVELOPMENT.md`.
* Formate PHP com `vendor/bin/sail bin pint --dirty` antes de concluir.

---

# 4. Regras de Trabalho

* Siga as convenções existentes: confira arquivos vizinhos antes de criar novos.
* Antes de editar um arquivo, leia a regra correspondente em `.ai/rules/index.md`.
* Lógica de negócio fica em Actions (`app/Actions`), não em Resources, Pages ou Livewire.
* Crie testes para toda mudança de comportamento e rode apenas os testes afetados (`--filter`); a suíte completa roda no fim.
* Não adicione dependências sem aprovação.
* Não altere o que não foi pedido; registre dúvidas e decisões em vez de supor.
* Nunca comite segredos; `.env` fica fora do git.

---

# 5. Idioma

* Interface: pt_BR, en e es, sempre com chaves de tradução (ver `.ai/rules/i18n.md`). Nenhum texto visível literal no código.
* Código, nomes de classes, métodos, variáveis e commits: inglês ou português, seguindo o que já existe na área; comentários só quando o porquê não é óbvio.
* Documentação em `docs/`: português.

---

# 6. UX de Formulários e Interfaces Filament

* Formulários organizados em `Section` com título e descrição curtos; campos relacionados juntos.
* Grid de colunas responsivo (`columns`), campos longos em `columnSpanFull()`.
* Ações destrutivas sempre com confirmação (`requiresConfirmation()`).
* Rótulos, placeholders, textos de ajuda e notificações via tradução.
* Respeite permissões: ação visível apenas a quem pode executá-la, e autorizada também no servidor.
* Detalhes específicos do cliente ficam em `docs/UX.md`.
