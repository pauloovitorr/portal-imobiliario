<script setup lang="ts">
defineProps<{ nome: string; rotulo: string }>()
const quantidade = defineModel<string>({ required: true })
</script>

<template>
  <fieldset class="grupo-opcoes">
    <legend>{{ rotulo }}</legend>
    <div class="opcoes-quantidade">
      <label class="opcao-filtro">
        <input v-model="quantidade" type="radio" :name="nome" value="qualquer" />
        <span>Qualquer</span>
      </label>
      <label v-for="numero in 5" :key="numero" class="opcao-filtro">
        <input v-model="quantidade" type="radio" :name="nome" :value="String(numero)" />
        <span>{{ numero }}+</span>
      </label>
    </div>
  </fieldset>
</template>

<style scoped src="~/assets/css/opcoes-filtro.css"></style>
