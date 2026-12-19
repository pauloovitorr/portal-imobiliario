<script setup lang="ts">
const authStore = useAuthStore()
const route = useRoute()

if (import.meta.client) {
  watch(() => route.name, (nome) => {
    if (['criar-conta', 'ativar-conta', 'email-verificado'].includes(String(nome))) return
    authStore.restaurarSessao()
  }, { immediate: true })
}
</script>

<template>
  <NuxtLayout>
    <NuxtPage />
  </NuxtLayout>
</template>
