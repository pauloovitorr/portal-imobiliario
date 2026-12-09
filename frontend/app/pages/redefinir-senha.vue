<script setup lang="ts">
import { z } from "zod";

definePageMeta({ layout: false, key: (route) => route.fullPath });

const rota = useRoute();
const { apiRequest } = useApiRequest();
const { $swal } = useNuxtApp();

const redefinir = ref(false);
const email = ref("");
const senha = ref("");
const confirmacao = ref("");

async function consultarHash() {
  const hash = rota.query.hash;
  if (typeof hash !== "string" || !hash.trim()) return;

  try {
    // Só exibo a nova senha depois que a API confirmar a validade do hash.
    const resposta = await apiRequest<{ valido: boolean }>(
      `/email/verify/${encodeURIComponent(hash)}`,
    );
    redefinir.value = resposta.valido === true;
  } catch {
    redefinir.value = false;
  }
}

onMounted(consultarHash);

const regrasEmail = z.object({
  email: z.string().trim()
    .min(1, "Informe seu e-mail.")
    .min(5, "O e-mail deve ter pelo menos 5 caracteres.")
    .max(255, "O e-mail pode ter até 255 caracteres.")
    .pipe(z.email("Informe um endereço de e-mail válido.")),
});

const regrasSenha = z.object({
  senha: z.string()
    .min(8, "A senha deve ter pelo menos 8 caracteres.")
    .max(16, "A senha pode ter até 16 caracteres."),
  confirmacao: z.string().min(1, "Confirme a nova senha."),
}).refine(dados => dados.senha === dados.confirmacao, {
  path: ["confirmacao"],
  message: "As senhas não coincidem.",
});

async function enviarFormulario() {
  const resultado = redefinir.value
    ? regrasSenha.safeParse({ senha: senha.value, confirmacao: confirmacao.value })
    : regrasEmail.safeParse({ email: email.value });

  if (!resultado.success) {
    const problema = resultado.error.issues[0]!;
    await $swal.fire({
      icon: "warning",
      title: "Confira seus dados",
      text: problema.message,
    });
    document.getElementById(`recuperar-${String(problema.path[0])}`)?.focus();
    return;
  }

  // Enquanto aguardo a integração, informo que a ação ainda está indisponível.
  await $swal.fire({
    icon: "info",
    title: redefinir.value ? "Redefinição indisponível" : "Envio de e-mail indisponível",
    text: "Tente novamente mais tarde.",
  });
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
            <span class="chamada-login">Acesso à conta</span>
            <h1 id="login-title">{{ redefinir ? "Redefinir senha" : "Recuperar senha" }}</h1>
            <p>{{ redefinir ? "Crie uma senha de 8 a 16 caracteres." : "Informe seu e-mail de cadastro para receber o link de recuperação." }}</p>
          </header>

          <form class="formulario-login" novalidate @submit.prevent="enviarFormulario">
            <div v-if="!redefinir" class="campo-login">
              <label for="recuperar-email">E-mail de cadastro</label>
              <input id="recuperar-email" v-model="email" name="email" type="email"
                autocomplete="email" placeholder="seuemail@exemplo.com" required />
            </div>

            <template v-else>
              <div class="campo-login">
                <label for="recuperar-senha">Nova senha</label>
                <input id="recuperar-senha" v-model="senha" name="senha" type="password"
                  autocomplete="new-password" placeholder="Digite a nova senha" required />
              </div>
              <div class="campo-login">
                <label for="recuperar-confirmacao">Confirme a nova senha</label>
                <input id="recuperar-confirmacao" v-model="confirmacao" name="senha_confirmation" type="password"
                  autocomplete="new-password" placeholder="Repita a nova senha" required />
              </div>
            </template>

            <button class="botao-login" type="submit">
              {{ redefinir ? "Redefinir senha" : "Enviar link de recuperação" }}
            </button>
          </form>

          <p class="alternativa-login">
            Lembrou a senha?
            <NuxtLink to="/entrar">Entrar na minha conta</NuxtLink>
          </p>
          <NuxtLink class="link-portal-login" to="/">Acessar portal</NuxtLink>
        </div>
      </section>
    </div>
  </main>
</template>

<style scoped src="~/assets/css/acesso-conta.css"></style>
