<script setup lang="ts">
import { BellRing } from "@lucide/vue";

definePageMeta({ layout: "paginas-portal-logado", title: "Alertas de anúncios" });
</script>

<template>
  <div>
    <ContaAcoes adicionar="Criar alerta" />
    <ContaEstadoVazio titulo="Nenhum alerta cadastrado" descricao="Seus alertas reunirão novos anúncios que correspondem à sua busca.">
      <BellRing :size="28" />
    </ContaEstadoVazio>
  </div>
</template>
