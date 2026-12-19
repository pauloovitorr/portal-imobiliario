<script setup lang="ts">
import { z } from 'zod'
import { Mail, MessageCircle } from '@lucide/vue'

const props = defineProps<{ imovel: string }>()
const id = useId()
const mensagem = ref('Olá! Tenho interesse neste imóvel: ' + props.imovel + '. Ele ainda está disponível?')
const regrasContato = z.object({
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
    mensagem: z.string().trim().min(1, "Escreva uma mensagem.").max(500, "Use até 500 caracteres."),
})
const erro = ref('')
function validarContato(evento: SubmitEvent) {
    const form = evento.currentTarget as HTMLFormElement
    const resultado = regrasContato.safeParse(Object.fromEntries(new FormData(form)))
    tentouEnviar.value = resultado.success
    erro.value = ''
    if (!resultado.success) {
        const problema = resultado.error.issues[0]!
        erro.value = problema.message
        const campo = form.elements.namedItem(String(problema.path[0])) as HTMLElement | null
        campo?.focus()
    }
}
const tentouEnviar = ref(false)
const numero = String(useRuntimeConfig().public.whatsappAnuncianteDemo).replace(/\D/g, '')
const whatsapp = computed(() => /^\d{10,15}$/.test(numero)
    ? 'https://wa.me/' + numero + '?text=' + encodeURIComponent(mensagem.value)
    : '')
</script>

<template>
    <section class="card-contato" :aria-labelledby="id + '-titulo'">
        <header class="perfil-anunciante">
            <p>Anunciado por <strong>Ipê Imóveis</strong></p>
            <small>São Paulo, SP · 24 imóveis no portal</small>
        </header>
        <form class="form-contato" novalidate @submit.prevent="validarContato" @input="erro = ''; tentouEnviar = false">
            <div class="cabecalho"><h2 :id="id + '-titulo'">Fale com o anunciante</h2><p>{{ imovel }}</p></div>
            <div class="campo campo-curto">
                <label :for="id + '-nome'">Nome</label>
                <input
                    :id="id + '-nome'"
                    name="nome"
                    type="text"
                    autocomplete="name"
                    placeholder="Seu nome"
                    required
                >
            </div>

            <div class="campo campo-curto">
                <label :for="id + '-email'">E-mail</label>
                <input
                    :id="id + '-email'"
                    name="email"
                    type="email"
                    autocomplete="email"
                    placeholder="seu@email.com"
                    required
                >
            </div>

            <div class="campo">
                <label :for="id + '-telefone'">Telefone</label>
                <input
                    :id="id + '-telefone'"
                    name="telefone"
                    type="tel"
                    v-maska="{ mask: ['(##) ####-####', '(##) #####-####'] }"
                    autocomplete="tel"
                    placeholder="(00) 00000-0000"
                    required
                >
            </div>

            <div class="campo">
                <label :for="id + '-mensagem'">Mensagem</label>
                <textarea
                    :id="id + '-mensagem'"
                    name="mensagem"
                    v-model="mensagem"
                    rows="2"
                    maxlength="500"
                    required
                ></textarea>
            </div>

            <button class="botao-enviar" type="submit"><Mail :size="18" aria-hidden="true" />Enviar mensagem</button>
            <p v-if="erro" role="alert">{{ erro }}</p>
            <p v-if="tentouEnviar" role="status" class="aviso-privacidade">Este formulário é demonstrativo. Nenhuma mensagem foi enviada.</p>
            <a v-if="whatsapp" class="canal-whatsapp" :href="whatsapp" target="_blank" rel="noopener noreferrer">
                <MessageCircle :size="18" aria-hidden="true" /> Conversar pelo WhatsApp
            </a>
            <button v-else class="canal-whatsapp" type="button" disabled><MessageCircle :size="18" aria-hidden="true" /> WhatsApp indisponível</button>
        </form>
    </section>
</template>

<style scoped>
.card-contato { width: 100%; overflow: hidden; border: 1px solid var(--border-color); border-radius: var(--radius-lg); background: var(--bg-surface); box-shadow: var(--shadow-sm); }
.perfil-anunciante { margin-inline: var(--padding-lg); padding: var(--padding-md) 0; padding-inline-end: var(--espaco-fechar-contato, 0px); border-bottom: 1px solid var(--border-color); }
.perfil-anunciante p { color: var(--text-muted); font-size: var(--text-sm); }
.perfil-anunciante strong { font: var(--font-medium) var(--text-lg)/var(--leading-tight) var(--font-secondary); color: var(--color-neutral-900); }
.perfil-anunciante small { color: var(--text-muted); font-size: var(--text-sm); }
.cabecalho p { font-size: var(--text-sm); color: var(--text-muted); }
.cabecalho h2 { margin-bottom: var(--padding-3xs); font: var(--font-medium) var(--text-xl)/var(--leading-tight) var(--font-secondary); }
.form-contato { display: grid; gap: var(--padding-sm); padding: var(--padding-lg); }
.canal-whatsapp { display: flex; align-items: center; justify-content: center; gap: var(--padding-xs); min-height: 44px; border-radius: var(--radius-md); border: 1px solid var(--border-color); color: var(--color-accent-600); background: var(--bg-surface); text-decoration: none; font: inherit; }
.canal-whatsapp:disabled { color: var(--text-muted); }
.campo {
    display: flex;
    min-width: 0;
    flex-direction: column;
    gap: var(--padding-3xs);
}

.campo label {
    color: var(--color-neutral-700);
    font-size: var(--text-sm);
    font-weight: var(--font-medium);
}

.campo:focus-within label {
    color: var(--color-accent-600);
}

.campo input,
.campo textarea {
    box-sizing: border-box;
    width: 100%;
    min-width: 0;
    padding: var(--padding-sm);
    border: 1px solid var(--color-neutral-300);
    border-radius: var(--radius-md);
    outline: none;
    background: var(--color-neutral-0);
    color: var(--text-main);
    font: inherit;
    font-size: var(--text-sm);
    transition: border-color var(--transition-fast), box-shadow var(--transition-fast);
}

.campo input {
    min-height: 46px;
}

.campo textarea {
    min-height: 72px;
    resize: vertical;
    line-height: var(--leading-normal);
}

.campo input::placeholder {
    color: var(--color-neutral-500);
    opacity: 0.8;
}

.campo input:focus,
.campo textarea:focus {
    border-color: var(--color-accent-500);
    box-shadow: 0 0 0 3px var(--color-focus-ring);
}

.botao-enviar {
    display: inline-flex;
    min-height: 48px;
    align-items: center;
    justify-content: center;
    gap: var(--padding-xs);
    margin-top: var(--padding-2xs);
    padding: var(--padding-sm) var(--padding-lg);
    border: 0;
    border-radius: var(--radius-md);
    background: var(--color-accent-500);
    color: var(--color-neutral-0);
    font: inherit;
    font-size: var(--text-base);
    font-weight: var(--font-semibold);
    cursor: pointer;
    transition: background-color var(--transition-fast), box-shadow var(--transition-fast);
}

.botao-enviar:hover {
    background: var(--color-accent-600);
    box-shadow: var(--shadow-accent-sm);
}

.botao-enviar:focus-visible {
    outline: 2px solid var(--color-accent-500);
    outline-offset: 3px;
}

.botao-enviar svg {
    width: 18px;
    height: 18px;
}

.aviso-privacidade {
    margin: 0;
    color: var(--text-muted);
    font-size: var(--text-xs);
    line-height: var(--leading-normal);
}

@container contato (min-width: 460px) {
    .form-contato { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .form-contato > * { grid-column: 1 / -1; }
    .form-contato > .campo-curto { grid-column: auto; }
}
</style>
