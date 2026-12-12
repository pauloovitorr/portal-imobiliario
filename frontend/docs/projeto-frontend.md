# Projeto e estrutura do frontend

O Meu Lugar reúne uma home pública, uma listagem por finalidade, tipo e cidade, detalhes de imóveis e telas de conta. As áreas de busca e imóveis ainda exibem dados demonstrativos. Cadastro e verificação de e-mail já têm integração no frontend, e o login está em andamento.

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
| `/entrar` | `entrar.vue` | Formulário envia `POST /api/login`. O tratamento do sucesso e a atualização da sessão ainda estão em implementação. |
| `/criar-conta` | `criar-conta.vue` | Cadastro com confirmação de senha e envio para `POST /api/register`. |
| `/ativar-conta` | `ativar-conta.vue` | Aviso de envio do e-mail e instruções de ativação. |
| `/email-verificado` | `email-verificado.vue` | Consulta a verificação assinada e apresenta o resultado da API. |

## Componentes e interações

- `app/components/public/home/` compõe a home. Buscas populares tem oito cidades com seis links de compra e aluguel por cidade, usando as rotas dinâmicas da listagem. O **Ver tudo** aponta para **Explore as capitais**. Cards de Capitais e Categorias usam uma rota demonstrativa fixa. Estatísticas encerra a home em uma faixa vinho e tem o botão **Criar conta**, que aponta para `/criar-conta`.
- `app/components/public/filtros/` reúne o painel lateral e o modal mobile, o resumo da busca, os cards de lista e o mapa. As sugestões de cidade trocam a rota mantendo finalidade e tipo, e limpam `bairros` ao trocar de cidade. Finalidade usa opções lado a lado. Dormitórios, Banheiros e Vagas vão de **Qualquer** a **5+**. Tipo, Cidade e Bairro usam selects.
- `MapaImoveis.vue` usa MapLibre com fonte GeoJSON demonstrativa e clusters. O clique usa a expansão assíncrona do cluster, e o efeito de hover fica no conteúdo interno das etiquetas de preço. O MapLibre controla a posição do elemento externo.
- `app/components/public/imovel/` concentra os detalhes. **Compartilhar** oferece cópia, WhatsApp e Facebook. **Explorar fotos** abre uma grade em diálogo nativo, com imagens locais ilustrativas de reserva quando as externas falham. O favorito tem estado local. Fale com o anunciante e Pergunte ao anunciante continuam demonstrativos. As tags de bairros levam à listagem com `?bairros=<slug>`.
- A home e a lista reutilizam `capasImoveisDemonstrativos.ts`. Os Destaques e a listagem repetem a capa nos slides dos carrosséis Glide. Os quatro imóveis similares usam capas distintas. Os arquivos locais ficam em `public/home/`.
- `app/layouts/default.vue` fornece navegação e rodapé públicos. As telas de conta usam `layout: false`. Existe um layout administrativo, e as rotas públicas acima são o escopo deste inventário.

## Cadastro e verificação de e-mail

- Use `useApiRequest()` para as chamadas Laravel no frontend. Passe caminhos relativos à API, como `/register` e `/login`. O composable usa `config.public.apiBase` para montar o destino final e `config.public.backendUrl` para obter o cookie em `/sanctum/csrf-cookie`. As chamadas passam pelo cliente do Sanctum.
- O cadastro envia `name`, `email`, `telefone`, `senha` e `senha_confirmation`. Após a resposta, encaminha para `/ativar-conta?hash=...` usando o valor retornado pelo Laravel. A página consulta `GET /api/email/verify/:hash` para obter o endereço e o estado do aviso. Acesso sem hash mantém as instruções genéricas.
- O e-mail aponta para `/email-verificado?id=...&hash=...&signature=...`, com `expires` quando o Laravel emitir assinatura temporária. O listener atual usa `signedRoute`. O Nuxt repassa os parâmetros a `GET /api/email/verify/:id/:hash`, e o Laravel devolve JSON. Apenas `success` confirmado pela API mostra **Entrar na minha conta**. O acesso direto sem os dados do link exibe orientação para conferir o e-mail.
- A configuração atual do Sanctum usa `client.initialRequest: false`, por isso abrir a home não dispara `/api/user`. A restauração de identidade, a experiência pós-login e a recuperação de senha ainda precisam de definição no frontend.

## Preparação para deploy

- Em desenvolvimento, `ssr: false` é intencional. Antes do deploy, habilite `ssr: true` para as páginas públicas e preserve a regra de renderização no cliente para `/admin/**`. Valide o carregamento das bibliotecas de navegador, em especial MapLibre, Glide e AOS.
- Defina `NUXT_PUBLIC_SITE_URL` com o endereço público. Confira HTML servido, metadados, URLs canônicas, Schema.org, sitemap e prévias Open Graph. O sitemap usa a fonte `/sitemap-urls` na API configurada.
- Com SSR, valide a geração do Nuxt OG Image. Se optar por manter a renderização apenas no cliente, use `ogImage: { enabled: false }` para desativar o gerador e reavalie o uso de Schema.org. Confirme que a origem pública da API corresponde à origem das URLs que o Laravel assina.
