<script setup lang="ts">
import { z } from "zod";
import type { Sessao } from "~/stores/auth";
import type { FetchError } from "ofetch";

const auth = useAuthStore();
const rota = useRoute();

definePageMeta({ layout: false });

const { apiRequest } = useApiRequest();
const { $swal } = useNuxtApp();
const email = ref("");
const senha = ref("");
const carregando = ref(false);

const regrasLogin = z.object({
  email: z
    .string()
    .trim()
    .min(1, "Informe seu e-mail.")
    .min(5, "O e-mail deve ter pelo menos 5 caracteres.")
    .max(255, "O e-mail pode ter até 255 caracteres.")
    .pipe(z.email("Informe um endereço de e-mail válido.")),
  // Preservo os espaços da senha para enviar exatamente o que a pessoa digitou.
  senha: z
    .string()
    .min(1, "Informe sua senha.")
    .min(8, "A senha deve ter pelo menos 8 caracteres.")
    .max(16, "A senha pode ter até 16 caracteres."),
});

async function enviarLogin() {
  if (carregando.value) return;

  const resultado = regrasLogin.safeParse({
    email: email.value,
    senha: senha.value,
  });
  if (!resultado.success) {
    const problema = resultado.error.issues[0]!;
    await $swal.fire({
      icon: "warning",
      title: "Confira seus dados",
      text: problema.message,
    });
    document.getElementById(`login-${String(problema.path[0])}`)?.focus();
    return;
  }

  carregando.value = true;
  // Deixo o alerta aberto enquanto aguardo a resposta do login.
  void $swal.fire({
    title: "Entrando…",
    allowOutsideClick: false,
    allowEscapeKey: false,
    showConfirmButton: false,
    didOpen: () => $swal.showLoading(),
  });

  try {
    await apiRequest("/login", {
      method: "POST",
      body: resultado.data,
    });

    const sessao = await apiRequest<Sessao>("/user");
    auth.setUser(sessao);

    await $swal.close();

    const retorno = rota.query.redirect;
    if (typeof retorno === "string" && /^\/admin(?:[/?#]|$)/i.test(retorno)) {
      await navigateTo(retorno, { replace: true });
      return;
    }
    const destino = rota.query.continuar;
    if (destino === "anunciar-imovel") {
      await navigateTo("/admin/inicial", { replace: true });
      return;
    }
    await navigateTo(
      destino === "favoritos"
        ? "/infos-usuario/" + destino
        : "/",
    );
  } catch (error) {
    const falha = error as FetchError<{ message?: string }>;
    await $swal.fire({
      icon: "error",
      title: "Não foi possível entrar",
      text:
        falha.statusCode === 401
          ? "Usuário ou senha inválido."
          : falha.data?.message || "Confira sua conexão e tente novamente.",
    });
  } finally {
    carregando.value = false;
  }
}
</script>

<template>
  <main class="pagina-login">
    <div class="estrutura-login">
      <aside class="imagem-login">
        <NuxtImg
          src="/login.png"
          alt="Equipe do Meu Lugar reunida em um evento"
          format="webp"
          loading="lazy"
          class="foto-login"
        />
      </aside>

      <section class="painel-login" aria-labelledby="login-title">
        <div class="conteudo-login">
          <header class="cabecalho-login">
            <NuxtImg
              src="/meulugar.png"
              width="156"
              alt="Meu Lugar"
              format="webp"
              class="logo-login"
            />
            <span class="chamada-login">Acesse sua conta</span>
            <h1 id="login-title">Bem-vindo de volta!</h1>
            <p>Entre para continuar sua jornada no Meu Lugar.</p>
          </header>

          <form
            class="formulario-login"
            novalidate
            @submit.prevent="enviarLogin"
          >
            <div class="campo-login">
              <label for="login-email">E-mail</label>
              <input
                id="login-email"
                name="email"
                type="email"
                placeholder="seuemail@exemplo.com"
                autocomplete="email"
                required
                v-model="email"
              />
            </div>

            <div class="campo-login">
              <label for="login-senha">Senha</label>
              <input
                id="login-senha"
                name="password"
                type="password"
                placeholder="Digite sua senha"
                autocomplete="current-password"
                required
                v-model="senha"
              />
            </div>

            <button class="botao-login" type="submit" :disabled="carregando">
              {{ carregando ? "Entrando…" : "Entrar" }}
            </button>

            <nav
              class="alternativa-login opcoes-conta"
              aria-label="Opções de acesso"
            >
              <p>
                Esqueceu sua senha?
                <NuxtLink to="/redefinir-senha">Recuperar senha</NuxtLink>
              </p>
              <p>
                Não tem conta?
                <NuxtLink to="/criar-conta">Criar sua conta</NuxtLink>
              </p>
            </nav>
          </form>

          <NuxtLink class="link-portal-login" to="/">Acessar portal</NuxtLink>
        </div>
      </section>
    </div>
  </main>
</template>

<style scoped src="~/assets/css/acesso-conta.css"></style>

<style scoped>
.botao-login {
  margin-block: var(--padding-xs);
}

.opcoes-conta {
  display: grid;
  gap: var(--padding-xs);
  margin-top: 0;
}

.link-portal-login {
  margin-top: var(--padding-xl);
}
</style>
