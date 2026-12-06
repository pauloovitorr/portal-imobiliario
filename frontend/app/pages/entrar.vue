<script setup lang="ts">
import { z } from "zod";
import type { FetchError } from "ofetch";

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
    await apiRequest("/login", { method: "POST", body: resultado.data });
    await $swal.fire({
      icon: "success",
      title: "Login realizado com sucesso.",
    });
  } catch (error) {
    const dados = (error as FetchError<{ message?: string }>)?.data;
    await $swal.fire({
      icon: "error",
      title: "Não foi possível entrar",
      text: dados?.message || "Confira sua conexão e tente novamente.",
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
          </form>

          <p class="alternativa-login">
            Não tem conta?
            <NuxtLink to="/anunciar">Criar sua conta</NuxtLink>
          </p>
          <NuxtLink class="link-portal-login" to="/">Acessar portal</NuxtLink>
        </div>
      </section>
    </div>
  </main>
</template>

<style scoped>
.pagina-login {
  width: 100%;
  height: 100vh;
  height: 100dvh;
  overflow: hidden;
  background: var(--bg-surface);
}

.estrutura-login {
  display: grid;
  width: 100%;
  height: 100%;
  grid-template-columns: 65% 35%;
  grid-template-areas: "imagem formulario";
  align-items: stretch;
}

.painel-login {
  display: flex;
  grid-area: formulario;
  align-items: center;
  justify-content: center;
  padding: clamp(var(--padding-lg), 4vw, var(--padding-2xl));
  background: var(--bg-surface);
}

.conteudo-login {
  width: 100%;
  max-width: 520px;
}

.cabecalho-login {
  margin-bottom: var(--padding-xl);
}

.logo-login {
  display: block;
  max-width: 100%;
  height: auto;
  margin-bottom: var(--padding-md);
}

.chamada-login {
  display: inline-block;
  margin-bottom: var(--padding-xs);
  color: var(--color-accent-500);
  font-size: var(--text-sm);
  font-weight: var(--font-semibold);
}

.cabecalho-login h1 {
  color: var(--text-main);
  font-family: var(--font-secondary);
  font-size: clamp(var(--text-2xl), 3vw, var(--text-3xl));
  font-weight: var(--font-semibold);
  line-height: var(--leading-tight);
}

.cabecalho-login p {
  margin-top: var(--padding-xs);
  color: var(--text-muted);
  line-height: var(--leading-normal);
}

.formulario-login {
  display: grid;
  gap: 28px;
}

.campo-login {
  display: grid;
  gap: var(--padding-2xs);
}

.campo-login label {
  color: var(--color-neutral-700);
  font-size: var(--text-sm);
  font-weight: var(--font-medium);
}

.campo-login input {
  width: 100%;
  min-height: 48px;
  padding: 0 var(--padding-md);
  border: 1px solid var(--color-neutral-300);
  border-radius: var(--radius-md);
  outline: none;
  background: var(--bg-surface);
  color: var(--text-main);
  font: inherit;
  transition:
    border-color var(--transition-fast),
    box-shadow var(--transition-fast);
}

.campo-login input::placeholder {
  color: var(--color-neutral-400);
}

.campo-login input:focus-visible {
  border-color: var(--color-accent-500);
  box-shadow: 0 0 0 3px var(--color-focus-ring);
}

.botao-login {
  min-height: 48px;
  margin-top: var(--padding-xs);
  padding: var(--padding-sm) var(--padding-lg);
  border: 0;
  border-radius: var(--radius-md);
  background: var(--color-accent-500);
  color: var(--color-neutral-0);
  font: inherit;
  font-weight: var(--font-semibold);
  cursor: pointer;
  transition:
    background-color var(--transition-fast),
    transform var(--transition-fast);
}

.botao-login:hover {
  background: var(--color-accent-600);
}

.botao-login:active {
  transform: scale(0.99);
}

.botao-login:focus-visible,
.alternativa-login a:focus-visible,
.link-portal-login:focus-visible {
  outline: 3px solid var(--color-focus-ring);
  outline-offset: 3px;
}

.alternativa-login {
  margin-top: var(--padding-xl);
  color: var(--text-muted);
  font-size: var(--text-sm);
  text-align: center;
}

.alternativa-login a {
  margin-left: var(--padding-3xs);
  color: var(--color-accent-500);
  font-weight: var(--font-semibold);
  text-decoration: none;
}

.alternativa-login a:hover {
  color: var(--color-accent-600);
  text-decoration: underline;
}

.link-portal-login {
  display: block;
  margin-top: var(--padding-xs);
  color: var(--color-accent-500);
  font-size: var(--text-sm);
  text-align: center;
  text-decoration: none;
}

.link-portal-login:hover {
  color: var(--color-accent-600);
  text-decoration: underline;
}

.imagem-login {
  position: relative;
  grid-area: imagem;
  min-width: 0;
  height: 100vh;
  height: 100dvh;
  overflow: hidden;
  background: var(--color-neutral-200);
}

.foto-login {
  display: block;
  width: 100%;
  height: 100%;
  object-fit: cover;
}

@media (max-width: 760px) {
  .estrutura-login {
    grid-template-columns: minmax(0, 1fr);
    grid-template-areas: "formulario";
    align-items: center;
  }

  .painel-login {
    max-width: 520px;
    padding: var(--padding-xl);
  }

  .imagem-login {
    display: none;
  }
}

@media (max-height: 760px) {
  .painel-login {
    padding-top: var(--padding-xs);
    padding-bottom: var(--padding-xs);
  }

  .cabecalho-login {
    margin-bottom: var(--padding-sm);
  }

  .formulario-login {
    gap: var(--padding-xs);
  }

  .campo-login input {
    min-height: 40px;
  }

  .campo-login {
    gap: var(--padding-3xs);
  }

  .alternativa-login {
    margin-top: var(--padding-sm);
  }
}
</style>
