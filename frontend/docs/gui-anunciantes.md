# GUI dos anunciantes

A GUI atende imobiliárias, incorporadoras e proprietários. O protótipo responsivo em `/admin/inicial` define o padrão visual para as próximas telas. Indicadores, gráfico e contatos são ilustrativos. O topo e a saudação usam o nome do Pinia quando disponível e exibem um nome de exemplo na ausência dele. A presença de um nome na tela não confirma a sessão.

## Fase 1 concluída em 13/12/2026

| Elemento | Estado atual | Implicação para a GUI |
| --- | --- | --- |
| [Layout administrativo](../app/layouts/admin.vue) | Topo, menu lateral e área central com rolagem própria. | Nas páginas do painel, use `definePageMeta({ layout: "admin" })`. |
| [Página inicial](../app/pages/admin/inicial.vue) | Indicadores, gráfico semanal e contatos recentes. | A navegação administrativa ainda é demonstrativa. Visualizar portal leva à home. |
| [Configuração do Nuxt](../nuxt.config.ts) | SSR global desligado em desenvolvimento e regra de renderização no cliente para `/admin/**`. | A regra define a renderização. A proteção de acesso está pendente. |
| [Store de autenticação](../app/stores/auth.ts) | Expõe usuário, estado da consulta, autenticação e logout. | Aguarde a consulta de sessão antes de decidir o que exibir. O campo opcional `role` ainda não estabelece as permissões de cada tipo de anunciante. |
| [Perfil público](../app/components/public/MenuPerfil.vue) | Anuncie seu imóvel abre o formulário demonstrativo em `/infos-usuario/anunciar-imovel`; Sair funciona. | Definir o acesso e as permissões reais para entrar na GUI. |

## Próximas decisões

A pessoa que busca imóveis e a que pretende anunciar começam pelo mesmo cadastro. A área do cliente já tem navegação própria. O acesso ao painel de publicação, leads e métricas depende de uma etapa futura de adesão, que deverá contemplar também o corretor autônomo. CPF, CNPJ e categoria foram levantados como possibilidades. Confirme os campos, as regras e os contratos quando essa tarefa for definida.

1. Definir a primeira tarefa que o anunciante precisa realizar ao entrar e quais informações ajudam nessa tarefa.
2. Identificar o que imobiliárias, incorporadoras e proprietários compartilham e quais diferenças precisam aparecer na interface. Confirmar de onde virá o tipo de anunciante antes de condicionar ações.
3. Definir os destinos da lateral e os fluxos de Novo imóvel, notificações e perfil.
4. Planejar a substituição dos dados ilustrativos e os estados de carregamento, lista vazia e erro.

## Organização do frontend

- [Topo.vue](../app/components/admin/Topo.vue) reúne a marca, o link do portal, a ação de novo imóvel, notificações e identidade. No celular, exibe marca, notificações e iniciais.
- [MenuLateral.vue](../app/components/admin/MenuLateral.vue) apresenta os atalhos de desktop e tablet. Início é o destaque visual. Os botões ainda estão desabilitados.
- [MenuMobile.vue](../app/components/admin/MenuMobile.vue) reúne a barra inferior e o diálogo Mais. A saída usa a ação de logout da store.
- O [design system](./design-system.md#complemento-administrativo) registra a divisão entre variáveis, classes reutilizáveis e estilos locais. Aplique diretamente a escala do portal.

## Navegação responsiva

- A partir de 769px, o topo mede 80px. Acima de 1024px, o menu lateral ocupa 88px. Entre 769px e 1024px, ocupa 80px. O dashboard passa a duas colunas de indicadores e empilha gráfico e contatos até 1024px.
- Até 768px, o topo ocupa 60px e [MenuMobile.vue](../app/components/admin/MenuMobile.vue) exibe a barra flutuante de 68px. O layout reserva espaço para a barra e a área segura inferior.
- A barra reúne Início, Imóveis, Novo, Clientes e Mais. Mais abre um diálogo nativo com fechamento por botão, Escape, toque externo ou arraste da alça para baixo. Visualizar portal e Sair usam os fluxos existentes. Sair aparece com sessão autenticada. Os demais destinos futuros são demonstrativos.

## Conferência ao alterar o layout

- Conferir o topo e a lateral em 1280 × 720 e 1440 × 900. Verificar a distribuição dos quatro indicadores e a rolagem da área central.
- Comparar 1024px com 1025px e 768px com 769px. Conferir a troca de grade e a presença de apenas uma navegação visível.
- Em 320px e 390px, verificar se o último contato fica acessível acima da barra. Abrir Mais, testar o fechamento por teclado e toque e confirmar que a rolagem do painel volta ao fechar.
- Conferir visitante e sessão restaurada separadamente. Os testes com respostas simuladas cobrem a interface. A validação completa com a API real segue no [inventário de pendências](./paginas-e-destinos-pendentes.md).
