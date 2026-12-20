<script setup lang="ts">
import { z } from "zod";

definePageMeta({
  layout: "paginas-portal-logado",
  title: "Meus dados",
});
const auth = useAuthStore();
const nome = ref("");
const telefone = ref("");
const erros = reactive({ nome: "", telefone: "" });
const regrasPerfil = z.object({
  nome: z
    .string()
    .trim()
    .min(4, "Informe um nome com pelo menos 4 caracteres.")
    .max(255, "O nome pode ter até 255 caracteres."),
  telefone: z
    .string()
    .regex(
      /^\(\d{2}\) \d{4,5}-\d{4}$/,
      "Informe um telefone completo com DDD.",
    ),
});
function validar(campo: "nome" | "telefone") {
  const valor = campo === "nome" ? nome.value : telefone.value;
  const resultado = regrasPerfil.shape[campo].safeParse(valor);
  erros[campo] = resultado.success ? "" : resultado.error.issues[0]!.message;
}

watch(
  () => auth.user,
  (usuario) => {
    erros.nome = erros.telefone = "";
    nome.value = usuario?.name ?? "";
    telefone.value = usuario?.telefone ?? "";
  },
  { immediate: true },
);
</script>

<template>
  <section class="dados-pessoais" aria-labelledby="titulo-dados">
    <h2 id="titulo-dados">Dados pessoais</h2>
    <form @submit.prevent>
      <label for="conta-nome">Nome completo</label>
      <input
        id="conta-nome"
        v-model="nome"
        @blur="validar('nome')"
        @input="erros.nome = ''"
        :aria-invalid="!!erros.nome"
        :aria-describedby="erros.nome ? 'erro-nome' : undefined"
        autocomplete="name"
        :disabled="!auth.user"
      />
      <small v-if="erros.nome" id="erro-nome" class="erro" role="status">{{
        erros.nome
      }}</small>
      <label for="conta-telefone">Telefone</label>
      <input
        id="conta-telefone"
        v-model="telefone"
        @blur="validar('telefone')"
        @input="erros.telefone = ''"
        :aria-invalid="!!erros.telefone"
        :aria-describedby="erros.telefone ? 'erro-telefone' : undefined"
        v-maska="{ mask: ['(##) ####-####', '(##) #####-####'] }"
        type="tel"
        autocomplete="tel-national"
        :disabled="!auth.user"
      />
      <small
        v-if="erros.telefone"
        id="erro-telefone"
        class="erro"
        role="status"
        >{{ erros.telefone }}</small
      >
      <label for="conta-email">E-mail</label>
      <input
        id="conta-email"
        :value="auth.user?.email"
        type="email"
        disabled
      />
      <button type="submit" class="btn-primary" disabled>
        Salvar alterações
      </button>
      <small>O salvamento dos dados estará disponível em breve.</small>
    </form>
    <p v-if="auth.isAuthenticated && !auth.perfilAnunciante">
      <NuxtLink class="preferencias" to="/infos-usuario/anunciar-imovel">Cadastrar perfil de anunciante</NuxtLink>
    </p>
    <NuxtLink class="preferencias" to="/infos-usuario/preferencias-de-busca"
      >Ver preferências de busca</NuxtLink
    >
  </section>
</template>

<style scoped>
.dados-pessoais {
  padding: var(--padding-xl);
  background: var(--bg-surface);
  border: 1px solid var(--border-color);
  border-radius: var(--radius-lg);
}
h2 {
  font-size: var(--text-xl);
}
form {
  display: grid;
  max-width: 520px;
  margin-block: var(--padding-xl);
  gap: var(--padding-xs);
}
input {
  min-width: 0;
  margin-bottom: var(--padding-sm);
  padding: var(--padding-sm) var(--padding-md);
  background: var(--bg-surface);
  color: var(--text-main);
  border: 1px solid var(--color-neutral-300);
  border-radius: var(--radius-md);
  font: inherit;
}
input:focus-visible {
  outline: 2px solid var(--color-accent-500);
}
input:disabled {
  background: var(--color-neutral-100);
  color: var(--text-muted);
}
button:disabled {
  justify-self: start;
  border: 0;
  opacity: 0.65;
  cursor: not-allowed;
}
small {
  color: var(--text-muted);
}
.preferencias {
  color: var(--color-accent-600);
  font-weight: var(--font-semibold);
}
</style>
