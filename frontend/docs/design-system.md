# Design system do frontend

## Direção visual

A interface usa uma base neutra quente, tons de vinho/burgundy como destaque e uma composição tipográfica que combina uma sans-serif legível com uma serifada usada pontualmente. O resultado sugerido pelos tokens é acolhedor e sofisticado, adequado à apresentação de imóveis. Mantenha a informação imobiliária — especialmente imagens, preço e atributos — clara e fácil de comparar.

Este documento resume os valores atuais. **A fonte de verdade dos tokens é [`app/assets/css/base.css`](../app/assets/css/base.css)**; confira esse arquivo antes de reutilizar ou alterar tokens. Os estilos e classes globais ficam em [`app/assets/css/main.css`](../app/assets/css/main.css), que importa `base.css`. Os valores e componentes podem evoluir.

## Arquivos CSS de referência

- [`app/assets/css/base.css`](../app/assets/css/base.css) — declara fontes, cores, tokens semânticos, superfícies, raios, sombras, transições, camadas, espaçamentos e largura máxima.
- [`app/assets/css/main.css`](../app/assets/css/main.css) — importa `base.css` e define reset, estilos globais do `body`, classes compartilhadas de botões e container.

Esses paths são relativos à raiz do frontend. Para ajustes de layout em um componente, verifique também o `<style>` local daquele componente; os dois arquivos acima são as referências globais, não substitutos dos estilos específicos.

## Tipografia

| Token | Valor atual | Uso indicado nos comentários da folha global |
| --- | --- | --- |
| `--font-primary` | Anek Latin, com fallbacks de sistema | Fonte predominante. |
| `--font-secondary` | Lora, serif | Uso pontual, inclusive em alguns títulos. |
| `--font-light` a `--font-extrabold` | 300, 400, 500, 600, 700, 800 | Pesos disponíveis. |
| `--text-xs` a `--text-4xl` | 0.75rem a 2.75rem | Escala de legendas até títulos de hero. |
| `--leading-tight`, `--leading-normal`, `--leading-relaxed` | 1.2, 1.5, 1.625 | Entrelinha compacta, padrão e confortável. |

Prefira a escala existente e preserve hierarquia tipográfica: preço, localização e características devem ser escaneáveis sem competir com o título principal.

## Cores

### Acento burgundy

| Token | Valor | Papel indicado |
| --- | --- | --- |
| `--color-accent-400` | `#a82046` | Destaques e badges. |
| `--color-accent-500` | `#800f2f` | CTA principal. |
| `--color-accent-600` | `#590d22` | Hover do CTA. |
| `--color-accent-700` | `#3d0818` | Estados pressionados e destaques escuros. |
| `--color-accent-800` | `#25050f` | Texto de alto contraste e bordas profundas. |

### Neutros e semântica

| Token | Valor | Papel indicado |
| --- | --- | --- |
| `--color-neutral-0` | `#ffffff` | Superfície branca. |
| `--color-neutral-50` | `#f9f6f7` | Fundo suave da aplicação. |
| `--color-neutral-100` | `#f5f2f3` | Cards secundários e inputs. |
| `--color-neutral-200` | `#e8e2e4` | Bordas sutis. |
| `--color-neutral-300` | `#d4cbcf` | Bordas de inputs. |
| `--color-neutral-400` | `#a6999e` | Neutro intermediário. |
| `--color-neutral-500` | `#786c72` | Texto secundário e ícones. |
| `--color-neutral-600` | `#5c5257` | Texto intermediário e legendas em destaque. |
| `--color-neutral-700` | `#42383c` | Texto principal de corpo. |
| `--color-neutral-900` | `#1f171a` | Títulos e destaques. |
| `--color-success` | `#10b981` | Disponível/vendido. |
| `--color-warning` | `#f59e0b` | Reservado/em análise. |
| `--color-danger` | `#ef4444` | Ações destrutivas/favorito ativo. |

Atalhos semânticos existentes: `--bg-app`, `--bg-surface`, `--border-color`, `--text-main` e `--text-muted`. Prefira-os quando o significado do estilo corresponder.

## Tokens de superfície e componentes

| Categoria | Tokens de referência |
| --- | --- |
| Transparências | `--bg-glass-card`, `--bg-glass-segmented`, `--bg-glass-input`, `--border-glass-card`, `--border-glass-segmented`. |
| Foco e sombra de acento | `--color-focus-ring`, `--shadow-accent-sm`, `--shadow-accent-lg`. |
| Raios | `--radius-sm` (9px), `--radius-md` (12px), `--radius-lg` (18px), `--radius-xl` (24px), `--radius-full` (pill). |
| Elevação | `--shadow-sm`, `--shadow-md`, `--shadow-lg`, `--shadow-hover`. |
| Transições | `--transition-fast` (150ms), `--transition-normal` (250ms), `--transition-bounce` (500ms). |
| Espaçamento | `--padding-3xs` (4px) até `--padding-3xl` (48px), com incrementos nomeados. |
| Espaçamento entre blocos | `--espaco-entre-blocos` (64px, ou `--padding-3xl` até 768px) para separar blocos principais. |
| Atalhos de componente | `--padding-btn-sm`, `--padding-btn-md`, `--padding-btn-lg`, `--padding-card`, `--padding-modal`, `--padding-drawer`. |
| Camadas | `--z-banner`, `--z-dropdown`, `--z-sticky`, `--z-fixed`, `--z-modal-backdrop`, `--z-modal`, `--z-tooltip`. |
| Largura | `--max-width` (1280px). |

Os atalhos têm semântica: escolha o token mais próximo do uso real em vez de copiar um valor isolado. Não adicione novas camadas de z-index ou valores globais sem verificar as existentes.

## Padrões globais já implementados

Em `app/assets/css/main.css`:

- Reset global de margem, padding e `box-sizing`.
- `body` usa `--font-primary`, `--bg-app`, `--text-main` e `--leading-normal`.
- `.btn-primary` é um botão/CTA burgundy com padding, raio, transição e sombra tokenizados; hover e active têm estados próprios.
- `.btn-secondary` é uma ação neutra com borda, alinhamento centralizado e hover.
- `.container-alinhado` padroniza os wrappers externos com largura máxima de `--max-width` e centralização; em viewports até 1280px, inclui gutters laterais de `--padding-xl`.
- `.estilo-container` aplica 64px de espaçamento vertical. Combine com `.container-alinhado` quando a seção precisar do mesmo alinhamento horizontal dos demais wrappers.
- Os componentes da página de imóvel usam superfícies brancas, bordas neutras, raios tokenizados e acento burgundy; mapa, perguntas rápidas e similares mantêm layout adaptável, sem integração funcional quando preenchidos com conteúdo demonstrativo.

Verifique se um padrão global atende ao componente antes de criar regras locais duplicadas. Se um botão existente precisar de comportamento ou hierarquia visual diferente, confirme o padrão de uso no restante do projeto antes de alterar a classe global.

## Responsividade, interação e acessibilidade

- Não há breakpoints centralizados no design system observado. Os componentes definem seus próprios limites; preserve-os ou ajuste-os de acordo com o layout afetado e teste as larguras relevantes.
- Reduza padding e reorganize conteúdo quando necessário, mantendo controles fáceis de usar em telas pequenas e evitando rolagem horizontal involuntária.
- Use estados visíveis de hover, foco, ativo e desabilitado quando aplicáveis; não dependa apenas da cor para transmitir seleção ou status.
- Preserve contraste e legibilidade, especialmente em texto sobre fotografia e em metadados menores.
- Mantenha foco de teclado, elementos HTML apropriados e atributos ARIA que comunicam estado ou rótulos.

## Convenções ao evoluir o sistema

1. Reutilize tokens existentes de `base.css` e classes globais de `main.css`.
2. Prefira estilos locais ao componente para particularidades que não são um padrão compartilhado.
3. Só introduza ou altere um token global quando houver necessidade reutilizável; atualize esta referência junto com a fonte de verdade.
4. Não copie uma paleta, um breakpoint ou um raio de outro produto sem necessidade explícita.

## Padrões em uso

- Escreva nomes de classes CSS em português, como `cabecalho-login` e `formulario-cadastro`. Mantenha os seletores no componente que renderiza os elementos.
- Na home, use `--espaco-entre-blocos` para as transições principais. Estatísticas usa `--color-accent-600` com cards brancos e texto claro. O rodapé usa `--color-accent-800`.
- Na listagem, mantenha os campos em superfícies brancas. Opções de finalidade e características compartilham bordas, cantos e estado selecionado em vinho. No mapa, aplique efeitos ao conteúdo interno da etiqueta para preservar a posição gerenciada pelo MapLibre.
- Na galeria do imóvel, use superfícies translúcidas com `--bg-glass-card` e `--border-glass-card`, imagens arredondadas e um controle de fechar visível. Para animações pontuais, prefira CSS e respeite `prefers-reduced-motion`.
- Nas telas de conta, use o logotipo do Meu Lugar, títulos com Lora, ações em vinho, foco visível e espaçamentos da escala existente.

## Perfil e área dos anunciantes

- Na área do cliente, Criar pasta e Criar alerta compartilham fundo branco, contorno, ícone e texto em vinho. Ordenar por usa a mesma forma arredondada, com contorno e texto cinza. O componente de ações da conta define esse padrão para as duas páginas.

- Em `app/components/conta/Acoes.vue`, os botões têm altura mínima de 44 px, rótulo visível e ícone decorativo oculto de leitores de tela. O estado indisponível usa o atributo HTML `disabled`. Valide as duas páginas em conjunto, inclusive a quebra de linha em 320 px. Para controles ativos, confira também Tab, foco visível e acionamento por teclado.
- Na conta, mantenha Anek Latin no corpo e Lora no título principal. O botão de perfil do topo tem formato de cápsula. A inspiração Apple aparece nas superfícies discretas, no alinhamento e na hierarquia; a tipografia Inter e a barra inferior flutuante pertencem ao administrativo.

- Na lateral da conta do cliente, a opção atual usa ícone branco em círculo vinho e rótulo seminegrito, seguindo a seleção do painel. O menu de perfil acompanha a ordem da lateral, com Preferências de busca logo após Notificações.

- No desktop, o perfil público mostra avatar vinho com iniciais e primeiro nome. No mobile, a faixa vinho reúne avatar claro, nome completo e e-mail. As opções usam ícones Lucide e divisórias neutras.

## Complemento administrativo

A fonte de verdade dos valores comuns continua sendo [base.css](../app/assets/css/base.css). Para decidir onde colocar uma regra, use estes critérios.

| Necessidade | Onde definir |
| --- | --- |
| Cor da marca, espaçamento, raio, peso ou tamanho de texto existente | Consumir a variável do portal diretamente, como `gap: var(--padding-md)`. |
| Valor exclusivo que se repete no painel | Declarar em [base-admin.css](../app/assets/css/admin/base-admin.css), em `:root`, com prefixo `--admin-`. |
| Conjunto de estilos reutilizado entre telas | Criar uma classe com prefixo `admin-` em [main.admin.css](../app/assets/css/admin/main.admin.css). O Nuxt carrega essa folha globalmente. |
| Grade do layout, geometria de um gráfico ou interação de um componente | Manter no estilo local do arquivo que renderiza o elemento. |

### Padrão aprovado na fase 1

- Tipografia Inter com fallback para a fonte do portal. Títulos e indicadores usam espaçamento de letras de -0,035em. Valores e horários usam algarismos tabulares.
- Fundo externo `#fcfcfc`, superfície branca e borda de 1px em `#eee`. A classe `.admin-superficie` acrescenta sombra suave ao painel e a controles elevados. A classe `.admin-cartao` usa borda e raio grande, sem sombra interna.
- O preenchimento dos cartões usa a escala do portal. São 24px em telas grandes, 16px até 1024px de largura ou 760px de altura e 12px até 768px de largura. A regra mobile tem prioridade.
- O vinho indica seleção e ações principais. A navegação móvel usa vidro translúcido. Respeite a preferência de movimento reduzido e mantenha o foco de teclado visível.
- Prefira espaçamentos explícitos por breakpoint. Use medidas relativas à janela quando a função depender dela, como a altura dinâmica do layout. Veja os [comportamentos da GUI](./gui-anunciantes.md).
