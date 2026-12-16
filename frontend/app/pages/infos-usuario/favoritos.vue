<script setup lang="ts">
import { Heart } from "@lucide/vue";

definePageMeta({ layout: "paginas-portal-logado", title: "Favoritos" });
</script>

<template>
  <div>
    <ContaAcoes adicionar="Criar pasta" ordenar />
    <ContaEstadoVazio titulo="Nenhum imóvel favorito" descricao="Os imóveis que você marcar com o coração aparecerão aqui.">
      <Heart :size="28" />
    </ContaEstadoVazio>
  </div>
</template>
