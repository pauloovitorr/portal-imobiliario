<script setup lang="ts">
defineProps<{ titulo: string; descricao: string }>();
</script>

<template>
  <section class="estado-vazio">
    <span class="icone-estado" aria-hidden="true"><slot /></span>
    <h2>{{ titulo }}</h2>
    <p>{{ descricao }}</p>
  </section>
</template>

<style scoped>
.estado-vazio { display: grid; justify-items: center; align-content: center; min-height: 320px; padding: var(--padding-2xl); text-align: center; background: var(--bg-surface); border: var(--admin-border); border-radius: var(--radius-lg); }
.icone-estado { display: grid; place-items: center; width: 64px; height: 64px; border-radius: var(--radius-full); background: var(--bg-app); color: var(--color-accent-500); }
h2 { margin: var(--padding-xl) 0 var(--padding-xs); font-size: var(--text-xl); }
p { max-width: 44ch; color: var(--text-muted); }
</style>
