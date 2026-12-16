<script setup lang="ts">
import { ArrowUpDown, Plus } from "@lucide/vue";

defineProps<{ adicionar: string; ordenar?: boolean }>();
</script>

<template>
  <div class="acoes-conta">
    <button class="btn-secondary criar" type="button" disabled>
      <Plus :size="18" aria-hidden="true" />{{ adicionar }}
    </button>
    <button v-if="ordenar" class="btn-secondary" type="button" disabled>
      <ArrowUpDown :size="18" aria-hidden="true" />Ordenar por
    </button>
  </div>
</template>

<style scoped>
.acoes-conta {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  gap: var(--padding-sm);
}
.btn-secondary {
  display: inline-flex;
  align-items: center;
  min-height: 44px;
  gap: var(--padding-xs);
  border-radius: var(--radius-full);
  background-color: var(--bg-surface);
  color: var(--text-muted);
  font-family: inherit;
}
.criar {
  color: var(--color-accent-500);
  border-color: currentColor;
}
button:disabled {
  cursor: not-allowed;
}
</style>
