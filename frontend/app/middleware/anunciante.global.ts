export default defineNuxtRouteMiddleware(async (to) => {
  if (!/^\/infos-usuario(?:\/|$)/i.test(to.path)) return

  const conta = useAuthStore()
  await conta.restaurarSessao()

  if (!conta.isAuthenticated) {
    return navigateTo(
      {
        path: '/entrar',
        query: { redirect: to.fullPath }
      },
      { replace: true }
    )
  }
})
