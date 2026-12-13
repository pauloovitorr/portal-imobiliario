<script setup lang="ts">
import { SlidersHorizontal } from "@lucide/vue";

definePageMeta({ layout: "paginas-portal-logado", title: "Preferências de busca" });
</script>

<template>
  <ContaEstadoVazio titulo="Nenhuma preferência definida" descricao="Aqui ficarão suas preferências de localização, tipo de imóvel e finalidade.">
    <SlidersHorizontal :size="28" />
  </ContaEstadoVazio>
</template>
