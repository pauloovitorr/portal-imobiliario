<script setup lang="ts">
import { Copy, Heart, MessageCircle, Share } from '@lucide/vue'

const salvo = ref(false)
const compartilharAberto = ref(false)
const grupoCompartilhar = ref<HTMLElement | null>(null)
const botaoCompartilhar = ref<HTMLButtonElement | null>(null)
const campoLink = ref<HTMLInputElement | null>(null)
const urlImovel = ref('')
const statusCopia = ref<'pronto' | 'copiado' | 'manual'>('pronto')
const urlCodificada = computed(() => encodeURIComponent(urlImovel.value))
const rota = useRoute()

function alternarCompartilhamento() {
    if (compartilharAberto.value) {
        compartilharAberto.value = false
        return
    }

    urlImovel.value = window.location.href
    statusCopia.value = 'pronto'
    compartilharAberto.value = true
}

async function copiarLink() {
    try {
        await navigator.clipboard.writeText(urlImovel.value)
        statusCopia.value = 'copiado'
    } catch {
        statusCopia.value = 'manual'
        await nextTick()
        campoLink.value?.focus()
        campoLink.value?.select()
    }
}

function fecharFora(event: PointerEvent) {
    if (event.target instanceof Node && !grupoCompartilhar.value?.contains(event.target)) {
        compartilharAberto.value = false
    }
}

function fecharComEscape(event: KeyboardEvent) {
    if (!compartilharAberto.value || event.key !== 'Escape') return

    compartilharAberto.value = false
    botaoCompartilhar.value?.focus()
}

watch(() => rota.fullPath, () => {
    compartilharAberto.value = false
})

onMounted(() => {
    document.addEventListener('pointerdown', fecharFora)
    document.addEventListener('keydown', fecharComEscape)
})

onUnmounted(() => {
    document.removeEventListener('pointerdown', fecharFora)
    document.removeEventListener('keydown', fecharComEscape)
})
</script>


<template>
    <div class="cabecalho-imovel">
        <nav class="breadcrumb-imovel" aria-label="Navegação estrutural">
            <ol class="breadcrumb-lista">
                <li class="breadcrumb-item">
                    <span>Apartamento à venda</span>
                </li>
                <li class="breadcrumb-item">
                    <span aria-hidden="true">›</span>
                    <span>SP</span>
                </li>
                <li class="breadcrumb-item">
                    <span aria-hidden="true">›</span>
                    <span>Presidente Prudente</span>
                </li>
                <li class="breadcrumb-item breadcrumb-localizacao">
                    <span aria-hidden="true">›</span>
                    <span>Jardim América</span>
                </li>
            </ol>
        </nav>

        <div class="acoes-imovel">
            <div ref="grupoCompartilhar" class="grupo-compartilhar">
                <button ref="botaoCompartilhar" class="btn-compartilhar" type="button" aria-label="Compartilhar imóvel"
                    :aria-expanded="compartilharAberto" aria-controls="opcoes-compartilhar" @click="alternarCompartilhamento">
                    <Share aria-hidden="true" />
                    <span>Compartilhar</span>
                </button>

                <div v-show="compartilharAberto" id="opcoes-compartilhar" class="opcoes-compartilhar">
                    <button type="button" @click="copiarLink"><Copy aria-hidden="true" /> Copiar link</button>
                    <a :href="`https://wa.me/?text=${urlCodificada}`" target="_blank" rel="noopener noreferrer">
                        <MessageCircle aria-hidden="true" /> WhatsApp
                    </a>
                    <a :href="`https://www.facebook.com/sharer/sharer.php?u=${urlCodificada}`" target="_blank"
                        rel="noopener noreferrer"><Share aria-hidden="true" /> Facebook</a>
                    <div class="status-compartilhar" role="status">
                        <p v-if="statusCopia === 'copiado'">Link copiado.</p>
                        <p v-else-if="statusCopia === 'manual'">Copie o endereço abaixo.</p>
                    </div>
                    <input v-if="statusCopia === 'manual'" ref="campoLink" :value="urlImovel" readonly
                        aria-label="Endereço do imóvel">
                </div>
            </div>
            <button class="btn-salvar" :class="{ 'esta-salvo': salvo }" type="button"
                :aria-label="salvo ? 'Remover imóvel dos salvos' : 'Salvar imóvel'" :aria-pressed="salvo"
                @click="salvo = !salvo">
                <Heart :fill="salvo ? 'currentColor' : 'none'" aria-hidden="true" />
            </button>
        </div>
    </div>
</template>


<style scoped>
.cabecalho-imovel {
    display: flex;
    min-width: 0;
    align-items: center;
    justify-content: space-between;
    gap: var(--padding-md);
    margin-bottom: 16px;
}

.breadcrumb-imovel {
    min-width: 0;
    flex: 1;
    color: var(--color-neutral-500, #786c72);
    font-size: var(--text-sm, 0.875rem);
}

.breadcrumb-lista {
    display: flex;
    min-width: 0;
    align-items: center;
    gap: var(--padding-2xs);
    margin: 0;
    padding: 0;
    list-style: none;
    white-space: nowrap;
}

.breadcrumb-item {
    display: inline-flex;
    min-width: 0;
    flex-shrink: 0;
    align-items: center;
    gap: var(--padding-2xs);
}

.breadcrumb-localizacao {
    flex: 1;
}

.breadcrumb-item>span:last-child {
    overflow: hidden;
    text-overflow: ellipsis;
}

.acoes-imovel {
    display: flex;
    flex-shrink: 0;
    align-items: center;
    gap: var(--padding-xs);
}

.btn-compartilhar,
.btn-salvar {
    display: inline-flex;
    min-height: 40px;
    align-items: center;
    justify-content: center;
    gap: var(--padding-2xs);
    border: 1px solid var(--color-neutral-200);
    border-radius: var(--radius-full);
    background: var(--color-neutral-0);
    color: var(--color-neutral-700);
    cursor: pointer;
    transition: background-color var(--transition-fast), color var(--transition-fast);
}

.btn-compartilhar {
    padding: 0 var(--padding-md);
    font: inherit;
    font-size: var(--text-sm);
}

.grupo-compartilhar {
    position: relative;
}

.opcoes-compartilhar {
    position: absolute;
    z-index: var(--z-dropdown);
    inset: calc(100% + var(--padding-xs)) 0 auto auto;
    width: min(220px, calc(100vw - 2 * var(--padding-xl)));
    padding: var(--padding-2xs);
    border: 1px solid var(--border-color);
    border-radius: var(--radius-md);
    background: var(--bg-surface);
    box-shadow: var(--shadow-md);
    font-size: var(--text-sm);
}

.opcoes-compartilhar :is(button, a) {
    display: flex;
    width: 100%;
    min-height: 40px;
    align-items: center;
    gap: var(--padding-xs);
    padding: var(--padding-xs);
    border: 0;
    border-radius: var(--radius-sm);
    background: transparent;
    color: var(--text-main);
    font: inherit;
    text-decoration: none;
    cursor: pointer;
}

.opcoes-compartilhar :is(button, a):hover {
    background: var(--color-neutral-100);
}

.opcoes-compartilhar svg {
    width: 16px;
    height: 16px;
}

.status-compartilhar p {
    padding: var(--padding-2xs) var(--padding-xs);
    color: var(--color-neutral-600);
}

.opcoes-compartilhar input {
    width: 100%;
    padding: var(--padding-2xs);
    border: 1px solid var(--border-color);
    border-radius: var(--radius-sm);
    font: inherit;
}

.btn-salvar {
    width: 40px;
    padding: 0;
}

.btn-compartilhar svg,
.btn-salvar svg {
    width: 18px;
    height: 18px;
    flex-shrink: 0;
}

.btn-compartilhar:hover,
.btn-salvar:hover {
    background: var(--color-neutral-100);
}

.btn-salvar.esta-salvo {
    border-color: var(--color-accent-400);
    background: var(--color-focus-ring);
    color: var(--color-accent-500);
}

.btn-salvar.esta-salvo svg {
    animation: marcar-favorito var(--transition-normal);
}

@keyframes marcar-favorito {
    50% { transform: scale(1.18); }
}

@media (prefers-reduced-motion: reduce) {
    .btn-salvar.esta-salvo svg {
        animation: none;
    }
}

.btn-compartilhar:focus-visible,
.btn-salvar:focus-visible,
.opcoes-compartilhar :is(button, a, input):focus-visible {
    outline: 2px solid var(--color-accent-500);
    outline-offset: 2px;
}

@media (max-width: 640px) {
    .cabecalho-imovel {
        align-items: flex-start;
        flex-direction: column;
    }

    .breadcrumb-imovel {
        width: 100%;
    }

    .acoes-imovel {
        align-self: flex-end;
    }
}
</style>
