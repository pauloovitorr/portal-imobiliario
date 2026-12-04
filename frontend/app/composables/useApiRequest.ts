// composables/useApiRequest.ts

// Define os métodos HTTP aceitos para evitar erros de digitação
type HttpMethod = "GET" | "POST" | "PUT" | "PATCH" | "DELETE";

// Define o formato das opções que pode passar ao chamar apiRequest()
interface ApiRequestOptions {
  method?: HttpMethod; // Método da requisição (se não informar, assume "GET")
  body?: Record<string, any> | BodyInit | null; 
  params?: Record<string, any> | null; // Parâmetros da URL 
  headers?: HeadersInit; // Cabeçalhos extras, se precisar
  requiresCsrf?: boolean; // Permite forçar buscar (ou ignorar) o token CSRF manualmente
}

// Cria o composable que o Nuxt importa automaticamente nas suas páginas
export const useApiRequest = () => {
  // Pega o cliente HTTP do módulo nuxt-auth-sanctum (que já envia cookies de sessão automaticamente)
  const sanctumClient = useSanctumClient();

  // Pega as variáveis públicas definidas no runtimeConfig do nuxt.config.ts
  const config = useRuntimeConfig();

  const backendUrl = config.public.backendUrl || "http://localhost:8000";
  const apiBaseUrl = config.public.apiBase || `${backendUrl}/api`;

  // Guarda a requisição do CSRF em andamento para evitar chamadas duplicadas simultâneas
  let csrfPromise: Promise<any> | null = null;

  // Função interna que pede o cookie de segurança CSRF para o Laravel antes de enviar dados
  const ensureCsrf = async () => {
    // Só faz a chamada se ainda não houver uma busca de CSRF acontecendo neste exato momento
    if (!csrfPromise) {
      csrfPromise = sanctumClient("/sanctum/csrf-cookie", {
        baseURL: backendUrl,
        method: "GET",
      }).finally(() => {
        // Quando terminar (com sucesso ou erro), limpa a variável para futuras chamadas
        csrfPromise = null;
      });
    }
    // Retorna a promessa para o código aguardar (await) o cookie chegar antes de continuar
    return csrfPromise;
  };

  // Função principal
  const apiRequest = async <T = any>( endpoint: string,  options: ApiRequestOptions = {}): Promise<T> => {
    // Garante que o método esteja em maiúsculo; se não foi passado, usa "GET"
    const method = (options.method || "GET").toUpperCase() as HttpMethod;

    // Verifica se é uma requisição que altera dados no banco (o Laravel exige CSRF nesses casos)
    const isMutating = ["POST", "PUT", "PATCH", "DELETE"].includes(method);

    // Usa o valor manual de requiresCsrf se você passou; senão, decide automático pelo método
    const shouldFetchCsrf = options.requiresCsrf ?? isMutating;

    // Se precisar de CSRF, busca e espera o cookie antes de disparar a requisição real
    if (shouldFetchCsrf) {
      await ensureCsrf();
    }

    // Garante que a rota sempre comece com "/" (ex: "api/register" vira "/api/register")
    const normalizedEndpoint = endpoint.startsWith("/") ? endpoint : `/${endpoint}`;

    // Executa a requisição final no Laravel e retorna a resposta tipada (<T>)
    return await sanctumClient<T>(normalizedEndpoint, {
      baseURL: apiBaseUrl,
      method,
      body: options.body,
      params: options.params ?? undefined,
      headers: options.headers,
    });
  };

  // Expõe apenas a função apiRequest para ser usada dentro dos componentes/páginas
  return {
    apiRequest,
  };
};