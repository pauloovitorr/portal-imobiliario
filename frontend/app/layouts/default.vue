<script setup lang="ts">
import { X } from "@lucide/vue";
import { abrirContato } from "~/utils/contatoImovel";

const dialogo = ref<HTMLDialogElement>();
const imovel = ref("");
provide(abrirContato, (referencia) => {
  imovel.value = referencia;
  dialogo.value?.showModal();
});
const rota = useRoute();
watch(
  () => rota.path,
  () => dialogo.value?.close(),
);
</script>

<template>
  <div class="layout-guest">
    <PublicNavBar />
    <main class="content">
      <slot />
    </main>
    <PublicFooter />
    <dialog
      ref="dialogo"
      class="dialogo-contato"
      aria-label="Contato com o anunciante"
      @close="imovel = ''"
    >
      <button
        class="fechar-contato"
        type="button"
        aria-label="Fechar contato"
        @click="dialogo?.close()"
      >
        <X :size="18" />
      </button>
      <PublicImovelFormContato v-if="imovel" :imovel="imovel" />
    </dialog>
  </div>
</template>
<style scoped>
.dialogo-contato {
  --espaco-fechar-contato: 56px;
  position: fixed;
  margin: auto;
  padding: 0;
  container: contato / inline-size;
  width: min(34rem, calc(100% - 2rem));
  max-height: calc(100dvh - 1rem);
  border: 0;
  border-radius: var(--radius-lg);
  box-shadow: var(--shadow-lg);
  overscroll-behavior: contain;
}
.dialogo-contato::backdrop {
  background: rgb(31 23 26 / 55%);
}
.fechar-contato {
  position: absolute;
  z-index: 1;
  top: var(--padding-xs);
  right: var(--padding-xs);
  display: grid;
  place-items: center;
  width: 40px;
  height: 40px;
  color: var(--text-main);
  background: var(--bg-surface);
  border: 1px solid var(--border-color);
  border-radius: var(--radius-full);
  cursor: pointer;
}
@media (max-width: 600px) {
  .dialogo-contato {
    width: 100%;
    max-width: 100%;
    max-height: 100dvh;
    border-radius: var(--radius-md);
  }
}
</style>
