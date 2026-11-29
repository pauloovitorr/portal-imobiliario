<script setup lang="ts">
import { CircleAlert, CircleCheck } from '@lucide/vue'

definePageMeta({ layout: false })
useSeoMeta({ title: 'Verificação de e-mail' })

const route = useRoute()

const resultado = computed(() => {
    switch (route.query.status) {
        case 'success':
            return {
                confirmado: true,
                titulo: 'Conta ativada!',
                descricao: 'Seu e-mail foi confirmado. Você já pode entrar na sua conta do Meu Lugar.',
            }
        case 'verificado':
            return {
                confirmado: true,
                titulo: 'Sua conta já está ativa',
                descricao: 'Esse e-mail já foi confirmado. Você pode entrar normalmente na sua conta.',
            }
        case 'invalido':
            return {
                confirmado: false,
                titulo: 'Link de ativação inválido',
                descricao: 'Abra o e-mail de ativação mais recente do Meu Lugar e tente usar o link da mensagem.',
            }
        default:
            return {
                confirmado: false,
                titulo: 'Confira seu e-mail',
                descricao: 'Abra a mensagem do Meu Lugar e clique no link de ativação para confirmar sua conta.',
            }
    }
})
</script>

<template>
    <main class="pagina-verificacao">
        <NuxtLink to="/" class="logo-verificacao" aria-label="Meu Lugar, página inicial">
            <NuxtImg src="/meulugar.png" width="156" alt="" format="webp" />
        </NuxtLink>

        <section class="painel-verificacao" aria-labelledby="titulo-verificacao">
            <div class="icone-verificacao">
                <CircleCheck v-if="resultado.confirmado" :size="28" aria-hidden="true" />
                <CircleAlert v-else :size="28" aria-hidden="true" />
            </div>
            <h1 id="titulo-verificacao">{{ resultado.titulo }}</h1>
            <p>{{ resultado.descricao }}</p>
            <NuxtLink v-if="route.query.status === 'success'" to="/entrar" class="btn-primary link-verificacao">
                Entrar na minha conta
            </NuxtLink>
            <NuxtLink v-else-if="!resultado.confirmado" to="/" class="btn-primary link-verificacao">
                Voltar para o início
            </NuxtLink>
        </section>
    </main>
</template>

<style scoped>
.pagina-verificacao {
    display: flex;
    min-height: 100vh;
    min-height: 100dvh;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: var(--padding-xl);
    padding: var(--padding-2xl) var(--padding-md);
    background: var(--bg-app);
}

.logo-verificacao img {
    display: block;
    max-width: 100%;
    height: auto;
}

.painel-verificacao {
    width: min(100%, 520px);
    padding: clamp(var(--padding-xl), 5vw, var(--padding-3xl));
    border: 1px solid var(--border-color);
    border-radius: var(--radius-xl);
    background: var(--bg-surface);
    box-shadow: var(--shadow-sm);
    text-align: center;
}

.icone-verificacao {
    display: grid;
    width: 56px;
    aspect-ratio: 1;
    place-items: center;
    margin: 0 auto var(--padding-md);
    border-radius: var(--radius-lg);
    background: var(--color-focus-ring);
    color: var(--color-accent-500);
}

h1 {
    color: var(--text-main);
    font-family: var(--font-secondary);
    font-size: clamp(var(--text-2xl), 5vw, var(--text-3xl));
    font-weight: var(--font-semibold);
    line-height: var(--leading-tight);
}

.painel-verificacao p {
    margin-top: var(--padding-sm);
    color: var(--color-neutral-700);
    line-height: var(--leading-relaxed);
}

.link-verificacao {
    margin-top: var(--padding-xl);
}

.logo-verificacao:focus-visible,
.link-verificacao:focus-visible {
    outline: 2px solid var(--color-accent-500);
    outline-offset: 3px;
}
</style>
