export default defineNuxtRouteMiddleware(async (to) => {
  const adesao = to.name === 'anunciar-imovel'
  const painel = /^\/admin(?:\/|$)/i.test(to.path)
  if (!adesao && !painel) return

  const conta = useAuthStore()
  await conta.restaurarSessao()
  if (!conta.isAuthenticated) {
    return navigateTo({ path: '/entrar', query: { continuar: 'anunciar-imovel' } }, { replace: true })
  }
  if (painel && !conta.podeAcessarPainel) return navigateTo('/anunciar-imovel', { replace: true })
  if (adesao && conta.podeAcessarPainel) return navigateTo('/admin/inicial', { replace: true })
})
