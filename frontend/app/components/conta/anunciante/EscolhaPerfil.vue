<script setup lang="ts">
import { ArrowRight, House, BriefcaseBusiness, Building2 } from "@lucide/vue";
import { z } from "zod";
import type { PerfilAnunciante } from "~/stores/auth";

const emit = defineEmits<{
  continuar: [perfil: PerfilAnunciante, nome: string];
  alterar: [];
}>();
const perfis = [
  {
    id: "proprietario",
    nome: "Proprietário",
    descricao: "Quero anunciar um imóvel meu.",
    icone: House,
  },
  {
    id: "corretor",
    nome: "Corretor autônomo",
    descricao: "Anuncio imóveis como profissional independente.",
    icone: BriefcaseBusiness,
  },
  {
    id: "empresa",
    nome: "Imobiliária / Incorporadora",
    descricao: "Anunciamos imóveis em nome de uma empresa.",
    icone: Building2,
  },
] as const;

const perfil = ref<PerfilAnunciante | null>(null);
const erroPerfil = ref("");
const regrasPerfil = z.object({
  perfil: z.enum(perfis.map(opcao => opcao.id), "Escolha um perfil para continuar."),
});

function continuarPerfil() {
  const resultado = regrasPerfil.safeParse({ perfil: perfil.value });
  if (!resultado.success) {
    erroPerfil.value = resultado.error.issues[0]!.message;
    document.querySelector<HTMLInputElement>('input[name="perfil"]')?.focus();
    return;
  }
  const escolhido = perfis.find(opcao => opcao.id === resultado.data.perfil)!;
  emit("continuar", escolhido.id, escolhido.nome);
}
</script>

<template>
  <form novalidate @submit.prevent="continuarPerfil">
    <fieldset aria-labelledby="titulo-etapa" class="opcoes">
      <label v-for="opcao in perfis" :key="opcao.id" class="opcao">
        <input
          v-model="perfil"
          @change="erroPerfil = ''; emit('alterar')"
          type="radio"
          name="perfil"
          :value="opcao.id"
          required
        />
        <component
          :is="opcao.icone"
          class="icone"
          :size="25"
          :stroke-width="1.6"
          aria-hidden="true"
        />
        <span
          ><strong>{{ opcao.nome }}</strong
          ><small>{{ opcao.descricao }}</small></span
        >
      </label>
    </fieldset>
    <p v-if="erroPerfil" class="erro" role="alert">{{ erroPerfil }}</p>
    <div class="acoes">
      <button type="submit" class="btn-primary">
        Continuar <ArrowRight :size="18" aria-hidden="true" />
      </button>
    </div>
  </form>
</template>

<style scoped src="~/assets/css/formulario-etapas-conta.css"></style>
