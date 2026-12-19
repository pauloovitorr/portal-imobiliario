<script setup lang="ts">
import type { PerfilAnunciante } from "~/stores/auth";
import EscolhaPerfil from "~/components/conta/anunciante/EscolhaPerfil.vue";
import Identificacao from "~/components/conta/anunciante/Identificacao.vue";

useSeoMeta({ title: "Anuncie seu imóvel", robots: "noindex, nofollow" });
definePageMeta({
  layout: "paginas-portal-logado",
  title: "Anuncie seu imóvel",
});
const conta = useAuthStore();
const etapa = ref<1 | 2>(1);
const titulo = ref<HTMLHeadingElement>();
const perfil = ref<PerfilAnunciante | null>(null);
const nomePerfil = ref("");

async function mudarEtapa(destino: 1 | 2) {
  etapa.value = destino;
  await nextTick();
  titulo.value?.focus();
}
function continuar(escolhido: PerfilAnunciante, nome: string) {
  perfil.value = escolhido;
  nomePerfil.value = nome;
  mudarEtapa(2);
}
async function concluir() {
  if (!import.meta.dev || !perfil.value) return;
  conta.concluirAdesaoDemonstrativa(perfil.value);
  await navigateTo("/admin/inicial", { replace: true });
}
</script>

<template>
  <section class="adesao" aria-labelledby="titulo-etapa">
    <div class="conteudo">
      <p class="etapa">
        Etapa {{ etapa }} de 2 <span aria-hidden="true">/</span>
        {{ etapa === 1 ? "Perfil" : "Identificação" }}
      </p>
      <progress
        class="progresso"
        :value="etapa"
        :max="2"
        aria-label="Progresso do cadastro"
      />
      <h2 id="titulo-etapa" ref="titulo" tabindex="-1">
        {{
          etapa === 1 ? "Como você quer anunciar?" : "Dados de identificação"
        }}
      </h2>

      <EscolhaPerfil v-show="etapa === 1" @alterar="perfil = null" @continuar="continuar" />
      <Identificacao
        v-if="perfil"
        v-show="etapa === 2"
        :perfil="perfil"
        :nome-perfil="nomePerfil"
        @voltar="mudarEtapa(1)"
        @concluir="concluir"
      />
    </div>
  </section>
</template>

<style scoped src="~/assets/css/formulario-etapas-conta.css"></style>
