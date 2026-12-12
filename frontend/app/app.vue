<script setup lang="ts">
const authStore = useAuthStore()

// Consulto a sessão uma vez ao abrir o portal, inclusive após um F5.
onMounted(() => authStore.restaurarSessao())
</script>

<template>
  <NuxtLayout>
    <NuxtPage />
  </NuxtLayout>
</template>
