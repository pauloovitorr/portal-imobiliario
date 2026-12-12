// stores/auth.ts
import { defineStore } from 'pinia'

// Ajuste os campos conforme o que sua API /api/user retorna
export interface User {
  id: number
  name: string
  email: string
  role?: string
}

export const useAuthStore = defineStore('auth', () => {
  // STATE (o dado que fica salvo na memória compartilhada)
  const user = ref<User | null>(null)

  // GETTERS (atalhos reativos baseados no state)
  const isAuthenticated = computed(() => user.value !== null)
//   const isBroker = computed(() => user.value?.role === 'broker')

  // ACTIONS (funções para salvar ou limpar o usuário)
  const setUser = (userData: User | null) => {
    user.value = userData
  }

  const clearUser = () => {
    user.value = null
  }

  return {
    user,
    isAuthenticated,
    setUser,
    clearUser,
  }
})