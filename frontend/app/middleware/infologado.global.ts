export default defineNuxtRouteMiddleware(async (to) => {
  if (!/^\/infos-usuario(?:\/|$)/i.test(to.path)) return

  const auth = useAuthStore();
  await auth.restaurarSessao()

  if (!auth.isAuthenticated) {
    return navigateTo(
      {
        path: '/entrar',
        query: { redirect: to.fullPath }
      },
      { replace: true }
    )
  }
})
