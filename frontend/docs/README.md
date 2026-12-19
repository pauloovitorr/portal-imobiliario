# Contexto do frontend — Meu Lugar

Esta pasta reúne o contexto de produto, interface e implementação do frontend do portal imobiliário **Meu Lugar**. Use estes documentos como orientação inicial ao receber uma tarefa de interface; confirme sempre o comportamento e os detalhes atuais diretamente no código antes de alterar qualquer componente.

## Contexto para o próximo agente

Revisão de 16 de dezembro de 2026.

Leia os capítulos nesta ordem: README, Projeto e estrutura do frontend, Design system, GUI dos anunciantes e Páginas, destinos e pendências. Os caminhos de código citados partem de `frontend/`. Depois da leitura, confira o componente real, seus consumidores e as alterações manuais existentes.

O Meu Lugar tem um cadastro comum. Quem procura imóvel usa a área do cliente em `/infos-usuario/`. Quem pretende anunciar poderá passar por uma adesão para acessar o painel em `/admin/`. O fluxo de adesão e as permissões ainda precisam ser definidos.

Na área do cliente, use Anuncie seu imóvel como referência para formulários em etapas. Preferências de busca segue o mesmo painel, cartões, alinhamento, barra de progresso e navegação. Quando faltar uma referência interna, priorize os portais do diretório indicado abaixo e adapte a solução ao contexto da tela.

**Como interpretar um print.** Identifique a tarefa da pessoa, a ordem das opções e a relação entre navegação, conteúdo e ações. Para decidir fonte, cor, raio, espaçamento e estados, consulte primeiro a implementação equivalente do Meu Lugar. Por exemplo, a imagem de Favoritos orientou a posição de criar e ordenar; o componente da conta determina a aparência dessas ações em todas as páginas que o usam.

Trabalhe em português brasileiro, exclusivamente no frontend. Consulte o backend em leitura quando precisar confirmar contratos. Preserve as alterações do autor, peça autorização para commits e mantenha pedidos de análise ou opinião em modo de leitura. Ao concluir uma mudança de padrão, confira cada tela que o reutiliza e atualize o capítulo correspondente.

### Base visual do painel

Em 13 de dezembro de 2026, a primeira fase da [GUI dos anunciantes](./gui-anunciantes.md) foi concluída. A referência para novas telas é `/admin/inicial`, com layout responsivo, navegação desktop e mobile e componentes visuais compartilhados. O dashboard usa dados demonstrativos. Consulte as [pendências](./paginas-e-destinos-pendentes.md) antes de iniciar integrações.

## Como usar este contexto em uma tarefa

Informe o caminho desta pasta e descreva a mudança desejada, por exemplo:

> Use o contexto em `frontend/docs` e ajuste o card de imóvel para destacar melhor o preço no mobile.

Consulte os documentos conforme a tarefa:

- [`projeto-frontend.md`](./projeto-frontend.md): desenvolvimento local, rotas, componentes, integração de conta e preparação para deploy.
- [`design-system.md`](./design-system.md): identidade visual, tokens CSS e convenções de estilo.
- [`paginas-e-destinos-pendentes.md`](./paginas-e-destinos-pendentes.md): estado atual, dados demonstrativos e pendências por área.

## Referências de outros portais imobiliários

Quando uma tarefa exigir encontrar ou pesquisar outros portais imobiliários, consulte a [lista de portais disponíveis para integração da ImobiBrasil](https://ajuda.imobibrasil.com.br/central-ajuda/portais-para-integracao/). Use essa tabela como diretório para descobrir os nomes e sites dos portais; para avaliar identidade visual ou padrões de interface, acesse e confira o próprio portal. A lista de integrações não é uma especificação de design nem garante que todos os destinos estejam disponíveis ou atualizados.

## Princípios de implementação

- Priorize a manutenção por quem tem pouca experiência com Vue. Em formulários longos, separe etapas com responsabilidades claras e mantenha os campos, as máscaras e o objeto Zod perto do HTML correspondente. Em Anuncie seu imóvel, a página coordena o fluxo, EscolhaPerfil apresenta os perfis e Identificacao valida os dados do perfil selecionado.

- Nos formulários, siga o cadastro de conta. Declare as regras dos campos juntos em um objeto Zod no próprio componente e valide os dados com `safeParse` antes de avançar ou enviar. Em fluxos por etapas, valide os campos da etapa atual. Use Maska nos campos com formato definido e associe cada erro ao campo ou à etapa correspondente.

- Escolha nomes que deixem clara a função de cada trecho. Organize as regras de validação juntas e mantenha o fluxo de envio fácil de acompanhar.
- Escreva comentários curtos em primeira pessoa nos pontos que exigem contexto. Por exemplo, “Aguardo a confirmação antes de redirecionar”. Explique a decisão e evite narrar operações evidentes.
- Priorize simplicidade e mudanças pequenas, focadas no pedido. Leia o arquivo atual antes de editar; preserve código, conteúdo e alterações existentes que não façam parte da tarefa.
- Não substitua arquivos inteiros nem reformule componentes quando um ajuste localizado resolver o problema.
- Mantenha cada estilo junto do componente que renderiza os elementos. Estilos compartilhados ficam no componente compartilhado; estilos específicos de página ficam na página. Evite `:deep`, seletores globais e regras que atravessam componentes.
- Reutilize componentes existentes quando houver uma responsabilidade realmente compartilhada. Não crie componentes, props, abstrações ou arquivos auxiliares apenas para organizar poucas regras locais.
- Para tarefas visuais, priorize HTML semântico e CSS. Prefira animações e estados em CSS aos componentes de transição do Vue. Use JavaScript quando a interação exigir controle de estado ou do navegador.
- Priorize CSS legível. Use diretamente a escala do portal e media queries simples para ajustes por dispositivo. Reserve as variáveis administrativas para padrões exclusivos e compartilhados do painel. Para propriedades sem token apropriado, use valores diretos simples, sem criar variáveis globais desnecessárias.
- Evite alterações em arquivos fora do escopo e não remova mudanças preexistentes de outras tarefas.

## Papel, missão e limites

O portal atende quem procura imóveis e a GUI atende quem anuncia. Trabalhe exclusivamente no frontend. Consulte o backend apenas para leitura quando precisar confirmar contratos. Nunca altere arquivos do backend.

Não trate o projeto como uma tela isolada: preserve a identidade visual e a consistência entre a home, a listagem, os detalhes do imóvel e os demais componentes relacionados.

### Permitido

- Ajustar a estrutura semântica de HTML nos templates Vue para compor o layout.
- Ajustar estilos CSS locais ou globais, respeitando o design system.
- Implementar ou corrigir interações estritamente visuais necessárias ao layout, como abrir/fechar um menu, alternar abas de apresentação ou expandir um accordion.
- Preservar e melhorar responsividade, estados visuais, acessibilidade e comportamento de apresentação.

### Fora do escopo de tarefas visuais

- Não alterar nem criar lógica de negócio, regras do produto, validações funcionais ou cálculos.
- Não alterar chamadas de API, integrações, modelos/dados, autenticação, autorização, persistência ou estado funcional do produto.
- Não mudar fluxos de navegação ou comportamento funcional, exceto o mínimo necessário para uma interação puramente visual pedida na tarefa.
- Se um ajuste visual parecer depender de uma mudança funcional, mantenha a lógica existente e explique a limitação em vez de ampliar o escopo por conta própria.

## Orientações para tarefas de interface

1. Localize o componente e a página que o utilizam antes de editar; verifique também componentes irmãos ou versões reutilizadas.
2. Use os tokens e padrões existentes antes de introduzir novos valores ou estilos globais. Para detalhes, consulte [`design-system.md`](./design-system.md).
3. Preserve a lógica, os dados, as props, os eventos e os fluxos existentes. Não os altere para além do escopo visual descrito acima.
4. Considere desktop e mobile. Mantenha conteúdo legível, controles utilizáveis por toque e layouts que não causem overflow.
5. Preserve semântica HTML, estados interativos perceptíveis, foco de teclado e atributos de acessibilidade já presentes; inclua-os ao criar novos controles.
6. Respeite a separação entre componentes públicos e administrativos e os padrões Vue/Nuxt já adotados.
7. Não invente nem modifique dados, endpoints, regras de negócio ou fluxos de backend. Confirme no código o que já existe e sinalize limitações reais quando forem relevantes.
8. Faça mudanças focadas, sem reformular áreas fora do escopo. Atualize documentação relacionada quando uma mudança alterar uma convenção compartilhada.
9. Valide a alteração com o menor comando ou teste aplicável. Em mudanças apenas documentais, uma revisão das referências é suficiente.

## Fontes de verdade

- Tokens e estilos globais: [`app/assets/css/base.css`](../app/assets/css/base.css) e [`app/assets/css/main.css`](../app/assets/css/main.css).
- Comportamento visual e responsividade de cada componente: o próprio componente Vue e seus consumidores.
- Rotas, módulos, SEO e configuração de execução: `app/pages/` e `nuxt.config.ts`. Consulte-os para entender o contexto, não como autorização para alterar lógica fora da missão visual.

Este contexto é um resumo intencionalmente compacto, não substitui a leitura dos arquivos relevantes nem deve ser considerado especificação de funcionalidades ainda não implementadas.
