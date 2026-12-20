export default defineNuxtRouteMiddleware(async (to) => {
    if (!/^\/admin(?:\/|$)/i.test(to.path)) return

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

    if (!auth.perfilAnunciante || !['empresa', 'corretor', 'proprietario'].includes(auth.perfilAnunciante)) {
        return navigateTo('/infos-usuario/meus-dados', { replace: true })
    }

    if (/^\/admin\/?$/i.test(to.path)) {
        return navigateTo('/admin/inicial', { replace: true })
    }
})
