<script setup lang="ts">
import { History } from "@lucide/vue";

definePageMeta({ layout: "paginas-portal-logado", title: "Histórico de busca" });
</script>

<template>
  <ContaEstadoVazio titulo="Nenhuma busca recente" descricao="Suas buscas recentes aparecerão aqui.">
    <History :size="28" />
  </ContaEstadoVazio>
</template>
