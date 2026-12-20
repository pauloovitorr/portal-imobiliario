import type { FetchOptions } from "ofetch";

type ApiRequestOptions = Pick<FetchOptions<"json">, "method" | "body" | "params" | "headers">;

export function useApiRequest() {
  const cliente = useSanctumClient();
  const { apiBase } = useRuntimeConfig().public;

  function apiRequest<T = unknown>(endpoint: string, opcoes: ApiRequestOptions = {}) {
    return cliente<T>(endpoint, { ...opcoes, baseURL: apiBase });
  }

  return { apiRequest };
}
