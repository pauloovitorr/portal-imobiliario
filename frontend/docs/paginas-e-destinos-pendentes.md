# Páginas, destinos e pendências

Veja a lista de rotas e seus pontos de entrada em [Projeto e estrutura do frontend](./projeto-frontend.md). Este inventário registra comportamentos atuais para orientar a próxima tarefa.

| Área | Já disponível | Pendente |
| --- | --- | --- |
| Home e busca | Buscas populares leva a rotas reais por finalidade, tipo e cidade. O **Ver tudo** dessa seção aponta para **Explore as capitais**. Capitais e Categorias levam a uma listagem demonstrativa fixa. | Destinos específicos para os cards de capitais e categorias, caso o fluxo seja solicitado. |
| Menus e rodapé | Os menus levam a `/entrar` e `/criar-conta`. O rodapé também leva a `/criar-conta`. | Links de compra, aluguel, categorias, imobiliárias e notícias ainda usam `#` nos menus. O rodapé tem links de descoberta e de parceiros com `#`, incluindo Área do corretor e Cadastrar imobiliária. |
| Destaques, lançamentos e notícias | As seções já aparecem na home. Os cards de notícias apontam para matérias externas. | Links **Ver tudo** de Destaques, Lançamentos e Notícias ainda recebem um destino vazio. Os cards de Lançamentos têm URL vazia. A listagem interna de notícias ainda não existe. |
| Listagem e mapa | Rotas, sugestões de cidade, painel de filtros, visualização em mapa com clusters, etiquetas e popups. | Resultados, posições e contagens são demonstrativos. **Mostrar imóveis** fecha o painel sem aplicar filtros aos resultados. |
| Detalhes | Galeria, compartilhamento, sugestões de imóveis e tags de bairros. O botão de favorito altera seu estado visual. | Conteúdo do imóvel e anunciante demonstrativos. Formulário de contato e perguntas rápidas sem envio. A página Favoritos já existe em `/infos-usuario/favoritos`. A seleção local ainda precisa de persistência e integração com essa página. |
| Conta | Cadastro, ativação, login, restauração após F5, saída e recuperação de senha integrados no frontend. | Validar o ciclo completo com a API real, incluindo links expirados, saída seguida de F5 e falhas de rede. |
| Perfil | Menus autenticados no desktop e mobile com acesso às telas da conta, formulário demonstrativo de adesão em `/infos-usuario/anunciar-imovel` e saída. | Definir os dados e permissões reais da adesão, integrar o coração autenticado e direcionar visitantes ao login ao salvar imóveis. |
| GUI dos anunciantes | Fase 1 concluída. Layout responsivo, dashboard demonstrativo, menus e estilos compartilhados. | Definir o acesso pelo perfil público, a proteção das rotas e as permissões de imobiliárias, incorporadoras e proprietários. |
| Navegação administrativa | Início no mobile, Mais, Visualizar portal e saída autenticada no mobile. | Implementar Imóveis, Clientes, Mensagens, Agenda, Relatórios, Ajustes, Novo imóvel, notificações e ações do perfil desktop. |
| Dados do painel | Indicadores, gráfico semanal, contatos e nome de exemplo quando a store está vazia. | Confirmar contratos, substituir os exemplos por dados reais e tratar carregamento, ausência de dados e falhas. Ver [guia da GUI](./gui-anunciantes.md). |
| Configuração do Nuxt | [`nuxt.config.ts`](../nuxt.config.ts) | Analisar SSR, restauração da sessão e redirecionamentos do Sanctum para `/login`, pois a página do portal é `/entrar`. |

Para mudanças de layout, preserve os destinos atuais. Ao receber uma tarefa de integração, confirme os contratos e os componentes consumidores antes de ligar placeholders ou criar páginas.

### Área do cliente

As páginas em `/infos-usuario/` compartilham o topo público, a lateral no desktop e o menu recolhível no celular. A rota `anunciar-imovel` apresenta o formulário demonstrativo de adesão, sem integração real dos dados. Meus dados permite editar nome e telefone no formulário e exibe o e-mail desabilitado. Salvar alterações aguarda a rota de atualização de perfil. Favoritos apresenta Criar pasta e Ordenar por. Alertas de anúncios apresenta Criar alerta. Esses controles aguardam integração. Preferências de busca permite definir e editar critérios localmente. A persistência na conta aguarda integração. Histórico e Notificações mantêm estados vazios ilustrativos.
