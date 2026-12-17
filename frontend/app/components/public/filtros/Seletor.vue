<script setup lang="ts">
import { ChevronDown } from "@lucide/vue";

const props = defineProps<{
  rotulo: string;
  opcoes: { valor: string; rotulo: string }[];
}>();
const selecao = defineModel<string | string[]>({ required: true });
const id = useId();
const lista = ref<HTMLDetailsElement>();

const resumo = computed(() => {
  const valor = selecao.value;
  if (Array.isArray(valor)) {
    if (!valor.length) return "Todos os bairros";
    if (valor.length > 1) return valor.length + " bairros selecionados";
  }
  const escolhido = Array.isArray(valor) ? valor[0] : valor;
  return (
    props.opcoes.find((opcao) => opcao.valor === escolhido)?.rotulo ?? escolhido
  );
});
</script>

<template>
  <div class="seletor">
    <span :id="id">{{ rotulo }}</span>
    <details ref="lista" name="seletores-busca">
      <summary :aria-labelledby="id + ' ' + id + '-resumo'">
        <span :id="id + '-resumo'">{{ resumo }}</span>
        <ChevronDown :size="16" aria-hidden="true" />
      </summary>
      <div class="lista" role="group" :aria-labelledby="id">
        <label v-for="opcao in opcoes" :key="opcao.valor" class="opcao">
          <input
            v-if="Array.isArray(selecao)"
            v-model="selecao"
            type="checkbox"
            :value="opcao.valor"
          />
          <input
            v-else
            v-model="selecao"
            type="radio"
            :name="id"
            :value="opcao.valor"
            @click="lista?.removeAttribute('open')"
          />
          <span>{{ opcao.rotulo }}</span>
        </label>
      </div>
    </details>
  </div>
</template>

<style scoped>
.seletor {
  min-width: 0;
  display: grid;
  gap: var(--padding-3xs);
}
.seletor > span {
  color: var(--color-neutral-600);
  font-size: var(--text-xs);
  font-weight: var(--font-semibold);
}
details {
  position: relative;
  min-width: 0;
}
summary::-webkit-details-marker {
  display: none;
}
.seletor summary {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: var(--padding-xs);
  min-width: 0;
  width: 100%;
  height: var(--altura-seletor, 42px);
  padding-inline: var(--padding-sm);
  border: 1px solid var(--color-neutral-300);
  border-radius: var(--radius-md);
  background: var(--bg-surface);
  color: var(--text-main);
  font: inherit;
  font-size: var(--text-sm);
  cursor: pointer;
}
.seletor summary span {
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.seletor summary svg {
  flex-shrink: 0;
}
.seletor summary:focus-visible,
details[open] > summary {
  outline: 2px solid var(--color-accent-500);
  outline-offset: 1px;
}
.lista {
  position: absolute;
  inset-inline: 0;
  top: calc(100% + 4px);
  z-index: var(--z-dropdown);
  margin: 0;
  padding: var(--padding-3xs);
  overflow-y: auto;
  overscroll-behavior: contain;
  border: 1px solid var(--border-color);
  border-radius: var(--radius-md);
  background: var(--bg-surface);
  color: var(--text-main);
  box-shadow: var(--shadow-md);
}
.opcao {
  display: flex;
  align-items: center;
  position: relative;
  min-height: 44px;
  gap: var(--padding-xs);
  padding-inline: var(--padding-sm);
  border-radius: var(--radius-sm);
  font-size: var(--text-sm);
  cursor: pointer;
}
.opcao:hover,
.opcao:has(:focus-visible) {
  background: var(--bg-app);
}
.opcao:has(:focus-visible) {
  outline: 2px solid var(--color-accent-500);
  outline-offset: -2px;
}
.opcao:has(:checked) {
  color: var(--color-accent-600);
  font-weight: var(--font-semibold);
}
.opcao input[type="checkbox"] {
  width: 16px;
  height: 16px;
  accent-color: var(--color-accent-500);
}
.opcao input[type="radio"] {
  position: absolute;
  opacity: 0;
}
</style>
