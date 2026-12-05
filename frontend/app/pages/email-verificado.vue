<script setup lang="ts">
import { CircleAlert, CircleCheck } from "@lucide/vue";

definePageMeta({ layout: false, key: (route) => route.fullPath });
useSeoMeta({ title: "Verificação de e-mail" });

const route = useRoute();
const { apiRequest } = useApiRequest();

const mensagens = {
  ausente: {
    titulo: "Confira seu e-mail",
    descricao:
      "Abra a mensagem do Meu Lugar e clique no link de ativação para confirmar sua conta.",
  },
  carregando: {
    titulo: "Verificando seu e-mail",
    descricao: "Aguarde enquanto confirmamos seu link de ativação.",
  },
  success: {
    titulo: "Conta ativada!",
    descricao:
      "Seu e-mail foi confirmado. Você já pode entrar na sua conta do Meu Lugar.",
  },
  verificado: {
    titulo: "Sua conta já está ativa",
    descricao: "Esse e-mail já foi confirmado.",
  },
  expirado: {
    titulo: "Seu link de ativação expirou",
    descricao:
      "Se você recebeu outro e-mail de ativação do Meu Lugar, use o link da mensagem mais recente.",
  },
  invalido: {
    titulo: "Link de ativação inválido",
    descricao:
      "Confira se você abriu o link completo da mensagem do Meu Lugar.",
  },
  limite: {
    titulo: "Muitas tentativas de verificação",
    descricao: "Aguarde alguns minutos e abra o link do e-mail novamente.",
  },
  erro: {
    titulo: "Não foi possível verificar seu e-mail",
    descricao: "Abra o link da mensagem e tente novamente em instantes.",
  },
} as const;

const status = ref<keyof typeof mensagens>("ausente");
const resultado = computed(() => mensagens[status.value]);
const confirmado = computed(
  () => status.value === "success" || status.value === "verificado",
);

async function verificarEmail() {
  const { id, hash, signature } = route.query;

  if (!id && !hash && !signature) return;

  // O Laravel valida a assinatura. Se o link for inválido, expirado ou já usado, a API retorna 404.
  if (
    typeof id !== "string" ||
    typeof hash !== "string" ||
    !/^\d+\/[a-zA-Z0-9]+$/.test(`${id}/${hash}`) ||
    typeof signature !== "string" ||
    !signature
  ) {
    status.value = "invalido";
    return;
  }

  status.value = "carregando";

  try {
    const resposta = await apiRequest<{ status: "success" | "verificado" }>(
      `/email/verify/${id}/${hash}`,
      {
        params: { signature },
      },
    );

    status.value = resposta.status;
  } catch (erro) {
    const falha = erro as { statusCode?: number; data?: { status?: string } };

    if (falha.statusCode === 429) status.value = "limite";
    else if (falha.data?.status === "expirado") status.value = "expirado";
    else if (falha.data?.status === "invalido" || falha.statusCode === 404)
      status.value = "invalido";
    else status.value = "erro";
  }
}

onMounted(verificarEmail);
</script>

<template>
  <main class="pagina-verificacao">
    <NuxtLink
      to="/"
      class="logo-verificacao"
      aria-label="Meu Lugar, página inicial"
    >
      <NuxtImg src="/meulugar.png" width="156" alt="" format="webp" />
    </NuxtLink>

    <section
      class="painel-verificacao"
      aria-labelledby="titulo-verificacao"
      :aria-busy="status === 'carregando'"
    >
      <div class="icone-verificacao">
        <CircleCheck v-if="confirmado" :size="28" aria-hidden="true" />
        <CircleAlert v-else :size="28" aria-hidden="true" />
      </div>
      <div aria-live="polite">
        <h1 id="titulo-verificacao">{{ resultado.titulo }}</h1>
        <p>{{ resultado.descricao }}</p>
      </div>
      <NuxtLink
        v-if="status === 'success'"
        to="/entrar"
        class="btn-primary link-verificacao"
      >
        Entrar na minha conta
      </NuxtLink>
      <NuxtLink
        v-else-if="!confirmado && status !== 'carregando'"
        to="/"
        class="btn-primary link-verificacao"
      >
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
