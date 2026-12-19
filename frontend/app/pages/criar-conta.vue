<script setup lang="ts">
import { z } from "zod";
import type { FetchError } from "ofetch";

type ErroCadastro = {
  errors?: Record<string, string[]>;
  message?: string;
};

definePageMeta({
  layout: false,
});

const { apiRequest } = useApiRequest();

const { $swal } = useNuxtApp();

const nome = ref("");
const email = ref("");
const telefone = ref("");
const senha = ref("");
const confirmacaoSenha = ref("");
const carregando = ref(false);

const regrasCadastro = z
  .object({
    nome: z
      .string()
      .trim()
      .min(4, "Informe um nome com pelo menos 4 caracteres.")
      .max(255, "O nome pode ter até 255 caracteres."),
    email: z
      .string()
      .trim()
      .min(1, "Informe seu e-mail.")
      .min(5, "O e-mail deve ter pelo menos 5 caracteres.")
      .max(255, "O e-mail pode ter até 255 caracteres.")
      .pipe(z.email("Informe um endereço de e-mail válido.")),
    telefone: z
      .string()
      .regex(
        /^\(\d{2}\) \d{4,5}-\d{4}$/,
        "Informe um telefone completo com DDD.",
      ),
    senha: z
      .string()
      .min(8, "A senha deve ter pelo menos 8 caracteres.")
      .max(16, "A senha pode ter até 16 caracteres."),
    // Uso o nome que o Laravel espera para confirmar a senha.
    senha_confirmation: z.string().min(1, "Confirme sua senha."),
  })
  .refine((dados) => dados.senha === dados.senha_confirmation, {
    path: ["senha_confirmation"],
    message: "As senhas não coincidem.",
  });

async function enviarCadastro() {
  if (carregando.value) return;

  const resultado = regrasCadastro.safeParse({
    nome: nome.value,
    email: email.value,
    telefone: telefone.value,
    senha: senha.value,
    senha_confirmation: confirmacaoSenha.value,
  });
  if (!resultado.success) {
    const problema = resultado.error.issues[0]!;
    await $swal.fire({
      icon: "warning",
      title: "Confira seus dados",
      text: problema.message,
    });
    // Uso o nome do campo indicado pelo Zod para devolver o foco ao input.
    const campo = String(problema.path[0]);
    document.getElementById(`cadastro-${campo}`)?.focus();
    return;
  }

  carregando.value = true;
  // Abro o alerta sem await para iniciar a requisição enquanto ele está visível.
  void $swal.fire({
    title: "Criando sua conta…",
    allowOutsideClick: false,
    allowEscapeKey: false,
    showConfirmButton: false,
    didOpen: () => $swal.showLoading(),
  });

  try {
    const resposta = await apiRequest<{ hash: string }>("/register", {
      method: "POST",
      body: resultado.data,
    });
    // Espero a pessoa confirmar o sucesso antes de ir para a ativação.
    await $swal.fire({
      icon: "success",
      title: "Conta criada!",
      text: "Confira seu e-mail para ativar a conta.",
      confirmButtonText: "Continuar",
      allowOutsideClick: false,
      allowEscapeKey: false,
    });
    await navigateTo({ path: "/ativar-conta", query: { hash: resposta.hash } });
    
  } catch (error) {
    const dados = (error as FetchError<ErroCadastro>)?.data;
    const primeiroErro = Object.values(dados?.errors ?? {}).flat()[0];
    await $swal.fire({
      icon: "error",
      title: "Não foi possível concluir o cadastro",
      text:
        primeiroErro ||
        dados?.message ||
        "Confira sua conexão e tente novamente.",
    });
  } finally {
    carregando.value = false;
  }
}
</script>

<template>
  <main class="pagina-cadastro">
    <div class="estrutura-cadastro">
      <section class="painel-cadastro" aria-labelledby="titulo-cadastro">
        <div class="conteudo-cadastro">
          <header class="cabecalho-cadastro">
            <span class="chamada-cadastro">Meu Lugar</span>
            <h1 id="titulo-cadastro">Criar conta</h1>
            <p>Preencha seus dados para se cadastrar no Meu Lugar.</p>
          </header>

          <form
            class="formulario-cadastro"
            novalidate
            @submit.prevent="enviarCadastro"
          >
            <div class="campo-cadastro">
              <label for="cadastro-nome">Nome completo</label>
              <input
                id="cadastro-nome"
                name="name"
                type="text"
                placeholder="Digite seu nome completo"
                autocomplete="name"
                required
                v-model="nome"
              />
            </div>

            <div class="campo-cadastro">
              <label for="cadastro-email">E-mail</label>
              <input
                id="cadastro-email"
                name="email"
                type="email"
                placeholder="seuemail@exemplo.com"
                autocomplete="email"
                required
                v-model="email"
              />
            </div>

            <div class="campo-cadastro">
              <label for="cadastro-telefone">Telefone</label>
              <input
                id="cadastro-telefone"
                name="telefone"
                type="tel"
                placeholder="(00) 00000-0000"
                autocomplete="tel"
                required
                v-model="telefone"
                v-maska="{ mask: ['(##) ####-####', '(##) #####-####'] }"
              />
            </div>

            <div class="campo-cadastro">
              <label for="cadastro-senha">Senha</label>
              <input
                id="cadastro-senha"
                name="password"
                type="password"
                placeholder="Crie uma senha"
                autocomplete="new-password"
                minlength="8"
                maxlength="16"
                aria-describedby="cadastro-senha-ajuda"
                required
                v-model="senha"
              />
              <small id="cadastro-senha-ajuda">
                Use de 8 a 16 caracteres.
              </small>
            </div>

            <div class="campo-cadastro">
              <label for="cadastro-senha_confirmation">Confirme a senha</label>
              <input
                id="cadastro-senha_confirmation"
                v-model="confirmacaoSenha"
                name="senha_confirmation"
                type="password"
                autocomplete="new-password"
                placeholder="Confirme sua senha"
                required
              />
            </div>

            <button class="botao-cadastro" type="submit" :disabled="carregando">
              {{ carregando ? "Criando conta…" : "Criar conta" }}
            </button>
          </form>

          <p class="alternativa-cadastro">
            Já tem uma conta?
            <NuxtLink to="/entrar">Entrar</NuxtLink>
          </p>
          <NuxtLink class="link-portal-cadastro" to="/"
            >Acessar portal</NuxtLink
          >
        </div>
      </section>

      <aside class="imagem-cadastro">
        <NuxtImg
          src="/cadastro.png"
          alt="Profissionais do mercado imobiliário reunidos em um evento"
          format="webp"
          loading="lazy"
          class="foto-cadastro"
        />
      </aside>
    </div>
  </main>
</template>

<style scoped>
.pagina-cadastro {
  width: 100%;
  height: 100vh;
  height: 100dvh;
  overflow: hidden;
  background: var(--bg-surface);
}

.estrutura-cadastro {
  display: grid;
  width: 100%;
  height: 100%;
  grid-template-columns: 35% 65%;
  grid-template-areas: "formulario imagem";
}

.painel-cadastro {
  display: flex;
  grid-area: formulario;
  align-items: center;
  justify-content: center;
  padding: clamp(var(--padding-lg), 4vw, var(--padding-2xl));
  background: var(--bg-surface);
}

.conteudo-cadastro {
  width: 100%;
  max-width: 520px;
}

.cabecalho-cadastro {
  margin-bottom: var(--padding-xl);
}

.chamada-cadastro {
  display: inline-block;
  margin-bottom: var(--padding-xs);
  color: var(--color-accent-500);
  font-size: var(--text-sm);
  font-weight: var(--font-semibold);
}

.cabecalho-cadastro h1 {
  color: var(--text-main);
  font-family: var(--font-secondary);
  font-size: clamp(var(--text-2xl), 3vw, var(--text-3xl));
  font-weight: var(--font-semibold);
  line-height: var(--leading-tight);
}

.cabecalho-cadastro p {
  margin-top: var(--padding-xs);
  color: var(--text-muted);
  font-size: var(--text-sm);
  line-height: var(--leading-normal);
}

.formulario-cadastro {
  display: grid;
  gap: 28px;
}

.campo-cadastro {
  display: grid;
  gap: var(--padding-2xs);
}

.campo-cadastro label {
  color: var(--color-neutral-700);
  font-size: var(--text-sm);
  font-weight: var(--font-medium);
}

.campo-cadastro input {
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

.campo-cadastro input::placeholder {
  color: var(--color-neutral-400);
}

.campo-cadastro input:focus-visible {
  border-color: var(--color-accent-500);
  box-shadow: 0 0 0 3px var(--color-focus-ring);
}

.campo-cadastro small {
  color: var(--text-muted);
  font-size: var(--text-xs);
  line-height: var(--leading-normal);
}

.botao-cadastro {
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

.botao-cadastro:hover {
  background: var(--color-accent-600);
}

.botao-cadastro:active {
  transform: scale(0.99);
}

.botao-cadastro:focus-visible,
.alternativa-cadastro a:focus-visible,
.link-portal-cadastro:focus-visible {
  outline: 3px solid var(--color-focus-ring);
  outline-offset: 3px;
}

.alternativa-cadastro {
  margin-top: var(--padding-xl);
  color: var(--text-muted);
  font-size: var(--text-sm);
  text-align: center;
}

.alternativa-cadastro a {
  margin-left: var(--padding-3xs);
  color: var(--color-accent-500);
  font-weight: var(--font-semibold);
  text-decoration: none;
}

.alternativa-cadastro a:hover {
  color: var(--color-accent-600);
  text-decoration: underline;
}

.link-portal-cadastro {
  display: block;
  margin-top: var(--padding-xs);
  color: var(--color-accent-500);
  font-size: var(--text-sm);
  text-align: center;
  text-decoration: none;
}

.link-portal-cadastro:hover {
  color: var(--color-accent-600);
  text-decoration: underline;
}

.imagem-cadastro {
  position: relative;
  grid-area: imagem;
  min-width: 0;
  height: 100vh;
  height: 100dvh;
  overflow: hidden;
  background: var(--color-neutral-200);
}

.foto-cadastro {
  display: block;
  width: 100%;
  height: 100%;
  object-fit: cover;
}

@media (max-width: 760px) {
  .pagina-cadastro {
    height: auto;
    min-height: 100vh;
    min-height: 100dvh;
    overflow-x: hidden;
    overflow-y: auto;
  }

  .estrutura-cadastro {
    height: auto;
    min-height: 100vh;
    min-height: 100dvh;
    grid-template-columns: minmax(0, 1fr);
    grid-template-areas: "formulario";
  }

  .painel-cadastro {
    padding: var(--padding-xl);
  }

  .imagem-cadastro {
    display: none;
  }
}

@media (max-height: 760px) {
  .painel-cadastro {
    padding-top: var(--padding-xs);
    padding-bottom: var(--padding-xs);
  }

  .cabecalho-cadastro {
    margin-bottom: var(--padding-sm);
  }

  .formulario-cadastro {
    gap: var(--padding-xs);
  }

  .campo-cadastro input {
    min-height: 40px;
  }

  .campo-cadastro {
    gap: var(--padding-3xs);
  }

  .alternativa-cadastro {
    margin-top: var(--padding-sm);
  }
}
</style>
