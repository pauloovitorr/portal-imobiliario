<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref } from 'vue'
import Glide from '@glidejs/glide';
import '@glidejs/glide/dist/css/glide.core.css'
import { ChevronLeft, ChevronRight } from '@lucide/vue'

const props = defineProps<{
    imagem?: string;
    imagens?: string[];
    compacto?: boolean;
}>()

// Referência para o elemento do carrossel
const glideRef = ref<HTMLElement | null>(null)
let glideInstance: any = null
const imagens = computed(() => {
    if (props.imagens?.length) return props.imagens
    return props.imagem ? [props.imagem] : Array(5).fill('/imovel.png')
})

onMounted(() => {
    if (glideRef.value) {
        glideInstance = new Glide(glideRef.value, {
            type: 'slider',
            startAt: 0,
            perView: 1,
            gap: 0,
            rewind: true,
            autoplay: false,
        })
        glideInstance.mount()
    }
})

onUnmounted(() => {
    if (glideInstance) {
        glideInstance.destroy()
    }
})
</script>


<template>
    <div ref="glideRef" class="glide container-imagem" :class="{ 'imagem-compacta': compacto }">
        <!-- <span class="tag-imagem">1016</span> -->
        <div class="glide__track" data-glide-el="track">
            <ul class="glide__slides">
                <li v-for="(imagemSrc, index) in imagens" :key="`${imagemSrc}-${index}`" class="glide__slide">
                    <NuxtImg :src="imagemSrc" format="webp" loading="lazy" alt="Imagem do imóvel" />
                </li>
            </ul>
        </div>

        <!-- Setas de Navegação -->
        <div v-if="imagens.length > 1" class="glide__arrows" data-glide-el="controls">
            <button type="button" class="glide__arrow glide__arrow--left" data-glide-dir="<" aria-label="Imagem anterior">
                <ChevronLeft class="icone-seta" />
            </button>
            <button type="button" class="glide__arrow glide__arrow--right" data-glide-dir=">" aria-label="Próxima imagem">
                <ChevronRight class="icone-seta" />
            </button>
        </div>

        <div v-if="imagens.length > 1" class="glide__bullets" data-glide-el="controls[nav]">
            <button v-for="(imagemSrc, index) in imagens" :key="`${imagemSrc}-bullet-${index}`" class="glide__bullet" :data-glide-dir="`=${index}`" :aria-label="`Slide ${index + 1}`"></button>
        </div>
    </div>
</template>


<style scoped>
.container-imagem {
    position: relative;
    width: 100%;
    height: 250px;
}

.imagem-compacta {
    flex: none;
    height: auto;
    aspect-ratio: 16 / 10;
}

.imagem-compacta .glide__track {
    position: absolute;
    inset: 0;
}

/* .tag-imagem{
    padding: var(--padding-3xs) var(--padding-xs);
    background-color: var(--bg-glass-segmented);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-radius: var( --radius-sm);
    border: 1px solid var(--border-glass-segmented);
    font-size: var(--text-xs) ;
    

    position: absolute;
    top: 10px;
    right: 15px;
    z-index: 5;
} */

.glide__track,
.glide__slides,
.glide__slide {
    height: 100%;
}

.container-imagem img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* --- Estilização das Setas --- */
.glide__arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: var(--border-glass-card);
    border: none;
    border-radius: 50%;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background 0.2s, opacity 0.2s;
    z-index: 2;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    opacity: 0;
}

.container-imagem:hover .glide__arrow {
    opacity: 1;
}

.glide__arrow--left {
    left: 12px;
}

.glide__arrow--right {
    right: 12px;
}

.glide__arrow:hover {
    background: rgba(255, 255, 255, 1);
}

.icone-seta {
    width: 20px;
    height: 20px;
    color: #333;
}

/* --- Estilização das Bolinhas (Bullets) --- */
.glide__bullets {
    position: absolute;
    bottom: 12px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 6px;
    z-index: 2;
}

.glide__bullet {
    width: 8px;
    height: 8px;
    padding: 0;
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.5);
    border: none;
    cursor: pointer;
    transition: var(--transition-normal);
}

.glide__bullet--active {
    background-color: #ffffff;
    /* transform: scale(1.2); */
    width: 20px;
    border-radius: 30px;
}
</style>
