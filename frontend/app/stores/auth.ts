import { defineStore } from 'pinia'
import type { FetchError } from 'ofetch'

export interface User {
  id: number
  name: string
  email: string
  telefone?: string | null
  role?: string
}

export type PerfilAnunciante = 'proprietario' | 'corretor' | 'empresa'
export interface Sessao {
  data: User
  perfil: PerfilAnunciante | null
}

export const useAuthStore = defineStore('auth', () => {
  const { apiRequest } = useApiRequest()
  const user = ref<User | null>(null)
  const perfilAnunciante = ref<PerfilAnunciante | null>(null)
  const isAuthenticated = computed(() => user.value !== null)
  const consultandoSessao = ref(true)
  const saindo = ref(false)
  let consultaSessao: Promise<void> | undefined

  function setUser(sessao: Sessao | null) {
    user.value = sessao?.data ?? null
    perfilAnunciante.value = sessao?.perfil ?? null
    consultandoSessao.value = false
  }

  async function consultarUsuario() {
    try {
      const sessao = await apiRequest<Sessao>('/user')

      // Evito sobrescrever um login ou logout concluído durante a consulta.
      if (consultandoSessao.value) setUser(sessao)
    } catch (erro) {
      if (!consultandoSessao.value) return
      if ((erro as FetchError).statusCode === 401) {
        setUser(null)
        return
      }
      console.warn('Não foi possível consultar a sessão.')
    } finally {
      consultandoSessao.value = false
    }
  }

  function restaurarSessao() {
    if (!consultandoSessao.value) return
    // O app e o middleware aguardam a mesma consulta.
    return consultaSessao ??= consultarUsuario()
  }

  async function logout() {
    if (saindo.value) return

    saindo.value = true
    try {
      await apiRequest('/logout', { method: 'POST' })
    } catch (erro) {
      // Se a sessão já expirou, também posso limpar o usuário local.
      if ((erro as FetchError).statusCode !== 401) throw erro
    } finally {
      saindo.value = false
    }

    setUser(null)
  }

  return {
    perfilAnunciante,
    saindo,
    logout,
    user,
    consultandoSessao,
    restaurarSessao,
    isAuthenticated,
    setUser,
  }
})
