# Projeto e estrutura do frontend

O Meu Lugar reúne home, listagem, detalhes de imóveis e telas de conta. Busca e imóveis usam dados demonstrativos. O frontend já integra os fluxos de conta. O painel segue o padrão da [GUI dos anunciantes](./gui-anunciantes.md).

## Desenvolvimento local

- Execute `npm install` e `npm run dev` na pasta `frontend`. A porta padrão do Nuxt é 3000. Execute `npm run build` para validar o build de produção.
- O projeto usa Nuxt 4, Vue 3, TypeScript, Nuxt Image, Nuxt SEO, Pinia, Sanctum, Glide, MapLibre e AOS. A convenção para componentes públicos é a autoimportação pelo caminho, como `PublicHomeHero`.
- Crie `frontend/.env` ao lado de `nuxt.config.ts` para a configuração local. Use `NUXT_PUBLIC_SITE_URL` para a origem pública, `NUXT_PUBLIC_BACKEND_URL` para a origem Laravel sem `/api`, `NUXT_PUBLIC_API_BASE` para a base Laravel com `/api`, e `NUXT_IMAGE_DOMAINS` para os domínios permitidos pelo Nuxt Image. Em desenvolvimento, use o mesmo host nas origens e nas URLs assinadas, inclusive a escolha entre `localhost` e `127.0.0.1`.

## Rotas e pontos de entrada

| Rota | Arquivo em `app/pages/` | Estado atual |
| --- | --- | --- |
| `/` | `index.vue` | Hero e busca, capitais, destaques, categorias, empreendimentos e lançamentos. O bloco final reúne Buscas populares, Notícias e Estatísticas, nessa ordem. |
| `/:finalidade/:tipo/:cidade` | `[finalidade]/[tipo]/[cidade].vue` | Lista e mapa de imóveis demonstrativos. O título e as sugestões de cidade acompanham a rota. |
| `/imovel/:slug` | `imovel/[slug].vue` | Detalhes demonstrativos, galeria, compartilhamento, anunciante, imóveis similares e buscas relacionadas. |
| `/entrar` | `entrar.vue` | Login via Sanctum, atualização do Pinia e retorno à home ou à adesão de anunciante quando solicitado pelo middleware. |
| `/criar-conta` | `criar-conta.vue` | Cadastro com confirmação de senha e envio para `POST /api/register`. |
| `/ativar-conta` | `ativar-conta.vue` | Aviso de envio do e-mail e instruções de ativação. |
| `/email-verificado` | `email-verificado.vue` | Consulta a verificação assinada e apresenta o resultado da API. |
| `/redefinir-senha` | `redefinir-senha.vue` | Solicitação do link e troca de senha após validar o hash. |
| `/infos-usuario/anunciar-imovel` | `infos-usuario/anunciar-imovel.vue` | Cadastro de perfil de anunciante via API, dentro do layout da área do cliente. |
| `/admin/inicial` | `admin/inicial.vue` | Dashboard responsivo e demonstrativo. O middleware exige sessão autenticada e perfil de empresa, corretor ou proprietário. A área /infos-usuario exige apenas sessão. |

## Componentes e interações

- `app/components/public/home/` compõe a home. Buscas populares tem oito cidades com seis links de compra e aluguel por cidade, usando as rotas dinâmicas da listagem. O **Ver tudo** aponta para **Explore as capitais**. Cards de Capitais e Categorias usam uma rota demonstrativa fixa. Estatísticas encerra a home em uma faixa vinho e tem o botão **Criar conta**, que aponta para `/criar-conta`.
- `app/components/public/filtros/` reúne o painel lateral e o modal mobile, o resumo da busca, os cards de lista e o mapa. As sugestões de cidade trocam a rota mantendo finalidade e tipo, e limpam `bairros` ao trocar de cidade. Finalidade usa opções lado a lado. Dormitórios, Banheiros e Vagas vão de **Qualquer** a **5+**. Tipo de imóvel e Cidade usam seleção única. Bairro usa caixas de seleção e aceita vários bairros. A home e o painel compartilham esses controles. A busca da home envia os bairros separados por vírgula na query e o painel recupera essa seleção.
- `MapaImoveis.vue` usa MapLibre com fonte GeoJSON demonstrativa e clusters. O clique usa a expansão assíncrona do cluster, e o efeito de hover fica no conteúdo interno das etiquetas de preço. O MapLibre controla a posição do elemento externo.
- `app/components/public/imovel/` concentra os detalhes. **Compartilhar** oferece cópia, WhatsApp e Facebook. **Explorar fotos** abre uma grade em diálogo nativo, com imagens locais ilustrativas de reserva quando as externas falham. O favorito tem estado local. Fale com o anunciante usa o mesmo formulário na lateral do imóvel e no diálogo aberto pelos cards de Destaques, listagem e similares. O envio de mensagem e as perguntas rápidas continuam demonstrativos. Para habilitar o WhatsApp da imobiliária demonstrativa, configure `NUXT_PUBLIC_WHATSAPP_ANUNCIANTE_DEMO` com o número autorizado, incluindo o código do país e o DDD. O link abre a conversa com a mensagem editável. As tags de bairros levam à listagem com `?bairros=<slug>`.
- A home e a lista reutilizam `capasImoveisDemonstrativos.ts`. Os Destaques e a listagem repetem a capa nos slides dos carrosséis Glide. Os quatro imóveis similares usam capas distintas. Os arquivos locais ficam em `public/home/`.
- O layout padrão fornece navegação e rodapé públicos. As telas de cadastro e autenticação usam `layout: false`. O layout administrativo reúne topo, lateral e conteúdo. Consulte o [padrão do painel](./gui-anunciantes.md).

## Layouts da conta e do painel

### Área do cliente

As páginas em `app/pages/infos-usuario/` usam o layout `paginas-portal-logado`. O topo público e o menu de conta permanecem montados ao navegar. O título acompanha a rota e o conteúdo é renderizado no slot. No desktop, a lateral mede 250 px; entre 769 e 900 px, mede 212 px. Até 768 px, a navegação passa para o botão **Menu da conta** acima do conteúdo. Escape recolhe o menu e devolve o foco ao botão.

| Rota sob `/infos-usuario/` | O que a pessoa encontra |
| --- | --- |
| `meus-dados` | Nome e telefone editáveis localmente com sessão disponível, telefone com Maska, e-mail desabilitado e salvamento pendente. |
| `favoritos` | Criar pasta, Ordenar por e estado vazio. |
| `alertas-de-anuncios` | Criar alerta e estado vazio. |
| `historico-de-busca` | Estado vazio de buscas recentes. |
| `notificacoes` | Estado vazio de novidades. |
| `preferencias-de-busca` | Formulário em cinco etapas, com resumo e edição das escolhas enquanto a página estiver aberta. |
| `anunciar-imovel` | Consulta GET /perfil ao abrir. Um perfil existente leva ao painel. Com 404, o formulário permite escolher o perfil e concluir o cadastro com POST /perfil. |

O menu lateral e o perfil público seguem a sequência Meus dados, Favoritos, Alertas de anúncios, Histórico de busca, Notificações, Preferências de busca, Anuncie seu imóvel e Sair. A adesão fica em `/infos-usuario/anunciar-imovel`; a antiga rota `/anunciar-imovel` foi removida. O perfil do topo e o da gaveta mobile compartilham `MenuPerfil.vue`. Antes de alterar uma opção, confira também `app/components/conta/Menu.vue`.

### Área do anunciante

O [layout admin](../app/layouts/admin.vue) organiza o topo, a navegação e o conteúdo das páginas. Use `definePageMeta({ layout: "admin" })` nas páginas administrativas. O Nuxt autoimporta os componentes de `app/components/admin/` com o prefixo `Admin`. O menu mobile do portal e o administrativo são componentes distintos.

O Nuxt registra `main.css` e depois `admin/main.admin.css`. Cada arquivo importa sua base de variáveis. O layout carrega a fonte Inter e aplica a família apenas na área administrativa. Consulte o [guia da GUI](./gui-anunciantes.md) para os componentes e os limites de cada resolução.

## Conta e sessão

- Use `useApiRequest()` para as chamadas Laravel no frontend. Passe caminhos relativos à API, como `/register` e `/login`. O composable usa `config.public.apiBase` como base das chamadas. O cliente do Sanctum gerencia os cookies e o cabeçalho CSRF e consulta `/sanctum/csrf-cookie` na origem Laravel quando precisa inicializar o cookie.
- O cadastro envia `nome`, `email`, `telefone`, `senha` e `senha_confirmation`. Após a resposta, encaminha para `/ativar-conta?hash=...` usando o valor retornado pelo Laravel. A página consulta `GET /api/email/verify/:hash` para obter o endereço e o estado do aviso. Acesso sem hash mantém as instruções genéricas.
- O e-mail aponta para `/email-verificado?id=...&hash=...&signature=...`, com `expires` quando o Laravel emitir assinatura temporária. O listener atual usa `signedRoute`. O Nuxt repassa os parâmetros a `GET /api/email/verify/:id/:hash`, e o Laravel devolve JSON. Apenas `success` confirmado pela API mostra **Entrar na minha conta**. O acesso direto sem os dados do link exibe orientação para conferir o e-mail.
- O login envia `POST /api/login` com email e senha. Após o login, a página consulta `GET /api/user` para guardar usuário e perfil no Pinia antes de navegar. Os formulários usam Zod e SweetAlert2. O telefone recebe máscara com Maska. Login e recuperação compartilham [acesso-conta.css](../app/assets/css/acesso-conta.css).
- [app.vue](../app/app.vue) chama `restaurarSessao()` no primeiro onMounted, inclusive após F5. Mesmo com `client.initialRequest: false`, a [store](../app/stores/auth.ts) consulta explicitamente `GET /api/user`. Essa resposta traz o usuário em `data` e a categoria de anunciante em `perfil`, que pode ser nulo. O Pinia guarda a identidade em memória. A página de adesão preenche `perfilAnunciante` com a categoria retornada por GET /perfil ou confirmada após POST /perfil. A store limpa essa categoria ao sair ou trocar de usuário. Durante a consulta, o menu aguarda o fim de `consultandoSessao`. Um 401 limpa o usuário. Falhas de rede geram aviso no console e podem deixar o menu em estado de visitante.
- **Sair** envia `POST /api/logout`. A store bloqueia envios repetidos e limpa o usuário em caso de sucesso ou 401. Após a saída, o portal fecha a gaveta mobile e volta à home. Outros erros preservam o usuário e exibem um alerta.
- A recuperação usa três chamadas POST. `/api/link-redefinir-senha` recebe o e-mail. Ao abrir `/redefinir-senha?hash=...`, a página consulta `/api/redefinir-senha/validar-link` antes de renderizar. Somente `valido: true` abre o formulário de senha. Links inválidos ou expirados geram aviso e permitem pedir outro. `/api/redefinir-senha` recebe hash, senha e senha_confirmation. Após confirmar o sucesso, o usuário volta a `/entrar`.

## Navegação da conta

- NavBar coordena MenuDesktop, MenuNavegacao e MenuMobile. Favoritos leva visitantes ao login. O coração autenticado ainda está desabilitado.
- MenuPerfil reúne as opções e a saída. No desktop, o mouse abre o painel, o clique o fixa e Escape ou saída de foco o fecham. Até 900 px, a gaveta mobile mostra o perfil expandido antes da navegação e bloqueia a rolagem da página.

## Preparação para deploy

- Em desenvolvimento, `ssr: false` é intencional. Antes do deploy, habilite `ssr: true` para as páginas públicas e preserve a regra de renderização no cliente para `/admin/**`. Valide o carregamento das bibliotecas de navegador, em especial MapLibre, Glide e AOS.
- Defina `NUXT_PUBLIC_SITE_URL` com o endereço público. Confira HTML servido, metadados, URLs canônicas, Schema.org, sitemap e prévias Open Graph. O sitemap usa a fonte `/sitemap-urls` na API configurada.
- Com SSR, valide a geração do Nuxt OG Image. Se optar por manter a renderização apenas no cliente, use `ogImage: { enabled: false }` para desativar o gerador e reavalie o uso de Schema.org. Confirme que a origem pública da API corresponde à origem das URLs que o Laravel assina.
