<script setup lang="ts">
import { BedDouble, CarFront, Heart, MapPin, Ruler, ShowerHead } from '@lucide/vue'
import { abrirContato } from '~/utils/contatoImovel'

const mostrarContato = inject(abrirContato)
</script>

<template>
    <div class="container-descricao">
        <NuxtLink
            to="/imovel/apartamento-a-venda-jardim-america-sao-paulo-50504"
            class="link-detalhes"
            aria-label="Ver detalhes do imóvel Residencial Parque dos Girassóis"
        />

        <div class="conteudo-descricao">
            <div class="linha-superior">
                <div class="identificacao-imovel">
                    <span class="tipo-imovel">Casa à venda</span>
                    <h3 class="bairro-imovel">Residencial Parque dos Girassóis</h3>
                </div>
                <button class="btn-favorito" type="button" aria-label="Favoritar imóvel">
                    <Heart class="icone-favoritar" />
                </button>
            </div>

            <div class="localizacao-imovel">
                <MapPin class="icone-localizacao" aria-hidden="true" />
                <span>Presidente Prudente/SP</span>
            </div>

            <div class="caracteristicas-imovel" aria-label="Características do imóvel">
                <span class="caracteristica">
                    <Ruler aria-hidden="true" />
                    462 m²
                </span>
                <span class="caracteristica">
                    <BedDouble aria-hidden="true" />
                    4 dorms
                </span>
                <span class="caracteristica">
                    <ShowerHead aria-hidden="true" />
                    4 suítes
                </span>
                <span class="caracteristica">
                    <CarFront aria-hidden="true" />
                    6 vagas
                </span>
            </div>

            <div class="footer-valor">
                <div class="bloco-preco">
                    <span class="label-venda">Venda</span>
                    <span class="valor-imovel">R$ 18.000.000</span>
                </div>
                <button type="button" aria-haspopup="dialog" @click="mostrarContato?.('Casa à venda · Residencial Parque dos Girassóis · Presidente Prudente/SP')"
                    class="btn-contato"
                >
                    Falar com o anunciante
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>
.container-descricao {
    position: relative;
    isolation: isolate;
    cursor: pointer;
    display: flex;
    min-width: 0;
    flex: 1;
    flex-direction: column;
    justify-content: space-between;
    gap: var(--padding-sm);
    padding: var(--padding-lg);
    background-color: var(--bg-surface);
}

.link-detalhes {
    position: absolute;
    z-index: 1;
    inset: 0;
    cursor: pointer;
}

.conteudo-descricao {
    position: relative;
    display: flex;
    min-width: 0;
    flex: 1;
    flex-direction: column;
    justify-content: space-between;
    gap: var(--padding-sm);
    pointer-events: none;
}

.linha-superior {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: var(--padding-sm);
}

.identificacao-imovel {
    min-width: 0;
}

.tipo-imovel {
    color: var(--text-muted);
    font-size: var(--text-xs);
}

.bairro-imovel {
    margin-top: var(--padding-3xs);
    color: var(--text-main);
    font-size: var(--text-lg);
    font-weight: var(--font-semibold);
    line-height: var(--leading-tight);
}

.btn-favorito {
    position: relative;
    z-index: 2;
    display: flex;
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    align-items: center;
    justify-content: center;
    border: 0;
    border-radius: var(--radius-full);
    background: var(--color-neutral-100);
    cursor: pointer;
    pointer-events: auto;
    transition: background-color var(--transition-fast), transform var(--transition-fast);
}

.btn-favorito:hover {
    background: var(--color-neutral-200);
    transform: scale(1.05);
}

.icone-favoritar {
    width: 19px;
    height: 19px;
    color: var(--color-neutral-600);
}

.localizacao-imovel {
    display: flex;
    align-items: center;
    gap: var(--padding-2xs);
    color: var(--color-neutral-700);
    font-size: var(--text-sm);
}

.icone-localizacao {
    width: 17px;
    height: 17px;
    flex-shrink: 0;
    color: var(--color-neutral-500);
}

.caracteristicas-imovel {
    display: flex;
    flex-wrap: wrap;
    gap: var(--padding-md);
    color: var(--color-neutral-600);
    font-size: var(--text-sm);
}

.caracteristica {
    display: inline-flex;
    align-items: center;
    gap: var(--padding-2xs);
}

.caracteristica :deep(svg) {
    width: 18px;
    height: 18px;
    color: var(--color-neutral-600);
}

.footer-valor {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: var(--padding-md);
    margin-top: var(--padding-lg);
    padding-top: var(--padding-md);
    border-top: 1px solid var(--color-neutral-200);
}

.bloco-preco {
    display: flex;
    flex-direction: column;
}

.label-venda {
    color: var(--text-muted);
    font-size: var(--text-xs);
}

.valor-imovel {
    color: var(--text-main);
    font-size: var(--text-2xl);
    font-weight: var(--font-semibold);
    line-height: var(--leading-tight);
}

.btn-contato {
    border: 0;
    font-family: inherit;
    cursor: pointer;
    position: relative;
    z-index: 2;
    display: inline-flex;
    min-height: 44px;
    align-items: center;
    justify-content: center;
    padding: 0 var(--padding-md);
    border-radius: var(--radius-md);
    background-color: var(--color-accent-500);
    color: var(--color-neutral-0);
    font-size: var(--text-sm);
    font-weight: var(--font-semibold);
    text-align: center;
    text-decoration: none;
    white-space: nowrap;
    pointer-events: auto;
    transition: background-color var(--transition-fast);
}

.btn-contato:hover {
    background-color: var(--color-accent-600);
}

@media (max-width: 900px) and (min-width: 701px) {
    .container-descricao {
        padding: var(--padding-md);
    }

    .footer-valor {
        align-items: flex-start;
        flex-direction: column;
    }

    .btn-contato {
        width: 100%;
    }
}

@media (max-width: 480px) {
    .container-descricao {
        padding: var(--padding-md);
    }

    .footer-valor {
        align-items: stretch;
        flex-direction: column;
    }

    .btn-contato {
        width: 100%;
    }
}
</style>
