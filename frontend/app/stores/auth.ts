// stores/auth.ts
import { defineStore } from 'pinia'
import type { FetchError } from 'ofetch'

// Ajuste os campos conforme o que sua API /api/user retorna
export interface User {
  id: number
  name: string
  email: string
  role?: string
}

export const useAuthStore = defineStore('auth', () => {
  const { apiRequest } = useApiRequest()
  const consultandoSessao = ref(true)
  // STATE (o dado que fica salvo na memória compartilhada)
  const user = ref<User | null>(null)

  // GETTERS (atalhos reativos baseados no state)
  const isAuthenticated = computed(() => user.value !== null)
//   const isBroker = computed(() => user.value?.role === 'broker')

  // ACTIONS (funções para salvar ou limpar o usuário)
  const setUser = (userData: User | null) => {
    user.value = userData
    consultandoSessao.value = false
  }

  const clearUser = () => {
    setUser(null)
  }

  async function restaurarSessao() {
    if (!consultandoSessao.value) return

    try {
      // O /user devolve o usuário diretamente, sem o campo data do login.
      const usuario = await apiRequest<User>('/user')

      // Evito sobrescrever um login ou logout concluído durante a consulta.
      if (consultandoSessao.value) setUser(usuario)
    } catch (erro) {
      if (!consultandoSessao.value) return
      if ((erro as FetchError).statusCode === 401) {
        clearUser()
        return
      }
      console.warn('Não foi possível consultar a sessão.')
    } finally {
      consultandoSessao.value = false
    }
  }

  return {
    user,
    consultandoSessao,
    restaurarSessao,
    isAuthenticated,
    setUser,
    clearUser,
  }
})
