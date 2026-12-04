// Pego o valor da variável de ambiente NUXT_PUBLIC_API_BASE, que é a URL base da API do backend Laravel
export function getBaseUrlApi(): string {
    const config = useRuntimeConfig();
    const baseUrl = config.public.apiBase;
    return baseUrl;
}
