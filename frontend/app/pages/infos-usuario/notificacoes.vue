<script setup lang="ts">
import { Bell } from "@lucide/vue";

definePageMeta({ layout: "paginas-portal-logado", title: "Notificações" });
</script>

<template>
  <ContaEstadoVazio titulo="Nenhuma notificação nova" descricao="As novidades sobre os imóveis que você acompanha aparecerão aqui.">
    <Bell :size="28" />
  </ContaEstadoVazio>
</template>
