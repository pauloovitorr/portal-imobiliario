// stores/auth.ts
import { defineStore } from 'pinia'
import type { FetchError } from 'ofetch'

// Ajuste os campos conforme o que sua API /api/user retorna
export interface User {
  id: number
  name: string
  email: string
  telefone?: string | null
  role?: string
}

export const perfisAnunciante = ['proprietario', 'corretor', 'empresa'] as const
export type PerfilAnunciante = typeof perfisAnunciante[number]
const chaveAdesao = 'meu-lugar:adesao-demonstrativa'

export const useAuthStore = defineStore('auth', () => {
  const { apiRequest } = useApiRequest()
  const consultandoSessao = ref(true)
  const saindo = ref(false)
  // STATE (o dado que fica salvo na memória compartilhada)
  const user = ref<User | null>(null)
  const perfilDemonstrativo = ref<PerfilAnunciante | null>(null)
  let consultaSessao: Promise<void> | undefined

  // GETTERS (atalhos reativos baseados no state)
  const isAuthenticated = computed(() => user.value !== null)
  const podeAcessarPainel = computed(() => import.meta.dev && isAuthenticated.value && !!perfilDemonstrativo.value)

  function restaurarAdesao(usuario: User | null) {
    perfilDemonstrativo.value = null
    if (!import.meta.dev || !import.meta.client) return
    try {
      const registro = JSON.parse(sessionStorage.getItem(chaveAdesao) ?? 'null')
      if (usuario && registro?.usuarioId === usuario.id && perfisAnunciante.includes(registro.perfil)) {
        perfilDemonstrativo.value = registro.perfil
      } else {
        sessionStorage.removeItem(chaveAdesao)
      }
    } catch {
      // Sem armazenamento disponível, mantenho a demonstração apenas em memória.
    }
  }

  function concluirAdesaoDemonstrativa(perfil: PerfilAnunciante) {
    if (!import.meta.dev || !import.meta.client || !user.value) return
    perfilDemonstrativo.value = perfil
    try {
      sessionStorage.setItem(chaveAdesao, JSON.stringify({ usuarioId: user.value.id, perfil }))
    } catch {
      // A navegação na aba continua mesmo se o navegador bloquear a gravação.
    }
  }

  // ACTIONS (funções para salvar ou limpar o usuário)
  const setUser = (userData: User | null) => {
    restaurarAdesao(userData)
    user.value = userData
    consultandoSessao.value = false
  }

  const clearUser = () => {
    setUser(null)
  }

  async function consultarUsuario() {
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

  function restaurarSessao() {
    if (!consultandoSessao.value) return
    // O middleware e o primeiro onMounted podem aguardar a mesma requisição.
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

    clearUser()
  }

  return {
    podeAcessarPainel,
    concluirAdesaoDemonstrativa,
    saindo,
    logout,
    user,
    consultandoSessao,
    restaurarSessao,
    isAuthenticated,
    setUser,
    clearUser,
  }
})
