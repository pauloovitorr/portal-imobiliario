<script setup lang="ts">
import { Mail } from "@lucide/vue";

definePageMeta({ layout: false, key: (route) => route.fullPath });
useSeoMeta({ title: "Ativar conta" });

const route = useRoute();
const hash = route.query.hash;
const carregando = ref(typeof hash === "string" && hash.length > 0);
const { apiRequest } = useApiRequest();
const emailCadastro = ref("");
const statusAviso = ref("");

async function consultarAviso() {
  if (hash === undefined) return;

  if (typeof hash !== "string" || !hash) {
    statusAviso.value = "Não foi possível identificar este aviso de cadastro.";
    return;
  }

  try {
    const resposta = await apiRequest<{
      valido: boolean;
      email?: string;
      verificado?: boolean;
    }>(`/email/verify/${encodeURIComponent(hash)}`);

    if (resposta.verificado) {
      statusAviso.value = "Seu e-mail já foi confirmado.";
    } else if (resposta.valido) {
      emailCadastro.value = resposta.email ?? "";
    }

  } catch (erro) {
    const falha = erro as { statusCode?: number; data?: { motivo?: string; verificado?: boolean }};

    if (falha.data?.verificado)
      statusAviso.value = "Seu e-mail já foi confirmado.";
    else if (falha.data?.motivo === "expirado")
      statusAviso.value =
        "Este aviso de cadastro expirou. Use o link de ativação recebido por e-mail.";
    else if (falha.statusCode === 422)
      statusAviso.value =
        "Não foi possível identificar este aviso de cadastro.";
    else if (falha.statusCode === 429)
      statusAviso.value =
        "Muitas tentativas. Aguarde alguns minutos antes de tentar novamente.";
    else
      statusAviso.value =
        "Não foi possível consultar o aviso de cadastro agora.";
  } finally {
    carregando.value = false;
  }
}

onMounted(consultarAviso);
</script>

<template>
  <main class="pagina-ativacao">
    <NuxtLink
      to="/"
      class="logo-ativacao"
      aria-label="Meu Lugar — página inicial"
    >
      <NuxtImg src="/meulugar.png" width="156" alt="" format="webp" />
    </NuxtLink>

    <p v-if="carregando" class="painel-ativacao" role="status">
      Consultando os dados do cadastro…
    </p>
    <section v-else class="painel-ativacao" aria-labelledby="titulo-ativacao">
      <div class="icone-ativacao">
        <Mail :size="28" aria-hidden="true" />
      </div>

      <h1 id="titulo-ativacao">Confira seu e-mail</h1>
      <p v-if="statusAviso" class="orientacao-ativacao" role="status">
        {{ statusAviso }}
      </p>
      <div v-if="emailCadastro">
        <p class="orientacao-ativacao">Enviamos um link de ativação para:</p>
        <p class="email-cadastro">{{ emailCadastro }}</p>
      </div>

      <section class="passos-ativacao" aria-labelledby="titulo-passos">
        <h2 id="titulo-passos">Como ativar sua conta</h2>
        <ol>
          <li>Abra a caixa de entrada do e-mail usado no cadastro.</li>
          <li>Procure a mensagem enviada pelo <strong>Meu Lugar</strong>.</li>
          <li>Clique em <strong>Ativar conta</strong> na mensagem.</li>
        </ol>
      </section>

      <p class="dica-ativacao">
        Se a mensagem não aparecer na caixa de entrada, confira as pastas de
        spam e lixo eletrônico.
      </p>
    </section>
  </main>
</template>

<style scoped>
.pagina-ativacao {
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

.logo-ativacao {
  display: block;
  border-radius: var(--radius-sm);
}

.logo-ativacao img {
  display: block;
  max-width: 100%;
  height: auto;
}

.painel-ativacao {
  width: min(100%, 520px);
  padding: clamp(var(--padding-xl), 5vw, var(--padding-3xl));
  border: 1px solid var(--border-color);
  border-radius: var(--radius-xl);
  background: var(--bg-surface);
  box-shadow: var(--shadow-sm);
  text-align: center;
}

.icone-ativacao {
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

.orientacao-ativacao {
  margin-top: var(--padding-sm);
  color: var(--color-neutral-700);
  line-height: var(--leading-relaxed);
}

.email-cadastro {
  margin-top: var(--padding-3xs);
  color: var(--color-accent-600);
  font-weight: var(--font-semibold);
  overflow-wrap: anywhere;
}

.passos-ativacao {
  margin-top: var(--padding-xl);
  padding: var(--padding-md);
  border: 1px solid var(--border-color);
  border-radius: var(--radius-md);
  background: var(--bg-app);
  color: var(--color-neutral-700);
  text-align: left;
}

.passos-ativacao h2 {
  margin-bottom: var(--padding-xs);
  color: var(--text-main);
  font-size: var(--text-base);
  font-weight: var(--font-semibold);
}

.passos-ativacao ol {
  display: grid;
  gap: var(--padding-3xs);
  padding-inline-start: var(--padding-lg);
  font-size: var(--text-sm);
}

.passos-ativacao li::marker {
  color: var(--color-accent-600);
  font-weight: var(--font-semibold);
}

.dica-ativacao {
  margin-top: var(--padding-lg);
  color: var(--color-neutral-600);
  font-size: var(--text-sm);
}

.logo-ativacao:focus-visible {
  outline: 2px solid var(--color-accent-500);
  outline-offset: 3px;
}
</style>
