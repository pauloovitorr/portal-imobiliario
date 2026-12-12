# Páginas, destinos e pendências

Veja a lista de rotas e seus pontos de entrada em [Projeto e estrutura do frontend](./projeto-frontend.md). Este inventário registra comportamentos atuais para orientar a próxima tarefa.

| Área | Já disponível | Pendente |
| --- | --- | --- |
| Home e busca | Buscas populares leva a rotas reais por finalidade, tipo e cidade. O **Ver tudo** dessa seção aponta para **Explore as capitais**. Capitais e Categorias levam a uma listagem demonstrativa fixa. | Destinos específicos para os cards de capitais e categorias, caso o fluxo seja solicitado. |
| Menus e rodapé | Os menus levam a `/entrar` e `/criar-conta`. O rodapé também leva a `/criar-conta`. | Links de compra, aluguel, categorias, imobiliárias e notícias ainda usam `#` nos menus. O rodapé tem links de descoberta e de parceiros com `#`, incluindo Área do corretor e Cadastrar imobiliária. |
| Destaques, lançamentos e notícias | As seções já aparecem na home. Os cards de notícias apontam para matérias externas. | Links **Ver tudo** de Destaques, Lançamentos e Notícias ainda recebem um destino vazio. Os cards de Lançamentos têm URL vazia. A listagem interna de notícias ainda não existe. |
| Listagem e mapa | Rotas, sugestões de cidade, painel de filtros, visualização em mapa com clusters, etiquetas e popups. | Resultados, posições e contagens são demonstrativos. **Mostrar imóveis** fecha o painel sem aplicar filtros aos resultados. |
| Detalhes | Galeria, compartilhamento, sugestões de imóveis e tags de bairros. O botão de favorito altera seu estado visual. | Conteúdo do imóvel e anunciante demonstrativos. Formulário de contato e perguntas rápidas sem envio. Favoritos sem persistência e sem página própria. |
| Conta | Cadastro com API e telas de aviso e verificação via JSON. Login envia uma requisição à API. | Finalizar o tratamento de sucesso no login, a restauração da sessão, os destinos autenticados e a recuperação de senha. Validar cadastro → e-mail → ativação → login em ambiente integrado. |
| Configuração do Nuxt | [`nuxt.config.ts`](../nuxt.config.ts) | Analisar as configurações do Nuxt no projeto. |

Para mudanças de layout, preserve os destinos atuais. Ao receber uma tarefa de integração, confirme os contratos e os componentes consumidores antes de ligar placeholders ou criar páginas.
