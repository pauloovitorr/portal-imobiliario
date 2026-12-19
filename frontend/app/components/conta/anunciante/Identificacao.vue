<script setup lang="ts">
import { ArrowLeft } from "@lucide/vue";
import { z } from "zod";
import type { PerfilAnunciante } from "~/stores/auth";

const props = defineProps<{ perfil: PerfilAnunciante; nomePerfil: string }>();
const emit = defineEmits<{ voltar: []; concluir: [] }>();
const demonstracao = import.meta.dev;
const ufs = "AC AL AP AM BA CE DF ES GO MA MT MS MG PA PB PR PE PI RJ RN RS RO RR SC SP SE TO".split(" ");
const mascaraCnpj = {
  mask: "XX.XXX.XXX/XXXX-##",
  tokens: { X: { pattern: /[a-z0-9]/i, transform: (valor: string) => valor.toUpperCase() } },
};

const regras = z.object({
  cpf: z.string().regex(/^\d{3}\.?\d{3}\.?\d{3}-?\d{2}$/, "Informe o CPF com 11 dígitos."),
  cnpj: z.string().regex(/^[a-z\d]{2}\.?[a-z\d]{3}\.?[a-z\d]{3}\/?[a-z\d]{4}-?\d{2}$/i, "Confira os 14 caracteres do CNPJ."),
  razao: z.string().trim().min(1, "Informe a razão social da empresa."),
  creci: z.string().regex(/\d/, "Informe o número do CRECI."),
  uf: z.enum(ufs, "Selecione a UF do registro."),
});
const regrasPorPerfil = {
  proprietario: regras.pick({ cpf: true }),
  corretor: regras.pick({ cpf: true, creci: true, uf: true }),
  empresa: regras.pick({ cnpj: true, razao: true, creci: true, uf: true }),
};
const erros = ref<Record<string, string>>({});
function voltar() {
  erros.value = {};
  emit("voltar");
}
function validar(evento: Event) {
  const form = evento.currentTarget as HTMLFormElement;
  const resultado = regrasPorPerfil[props.perfil].safeParse(Object.fromEntries(new FormData(form)));
  erros.value = {};
  if (!resultado.success) {
    for (const problema of resultado.error.issues) {
      erros.value[String(problema.path[0])] = problema.message;
    }
    return false;
  }
  return true;
}
async function concluir(evento: SubmitEvent) {
  if (!demonstracao) return;
  const form = evento.currentTarget as HTMLFormElement;
  if (validar(evento)) {
    emit("concluir");
    return;
  }
  await nextTick();
  form.querySelector<HTMLElement>('[aria-invalid="true"]')?.focus();
}
</script>

<template>
  <form novalidate @submit.prevent="concluir" @input="Object.keys(erros).length && validar($event)">
    <p class="perfil-escolhido">{{ nomePerfil }}</p>
    <div class="campos">
      <div v-if="perfil !== 'empresa'" class="campo">
        <label for="cpf">CPF</label>
        <input id="cpf" name="cpf" required
          :aria-invalid="!!erros.cpf" :aria-describedby="erros.cpf ? 'erro-cpf' : undefined"
          v-maska="'###.###.###-##'" inputmode="numeric" placeholder="000.000.000-00" />
        <small v-if="erros.cpf" id="erro-cpf" class="erro">{{ erros.cpf }}</small>
      </div>
      <div v-if="perfil === 'empresa'" class="campo">
        <label for="cnpj">CNPJ</label>
        <input id="cnpj" name="cnpj" required
          :aria-invalid="!!erros.cnpj" :aria-describedby="erros.cnpj ? 'erro-cnpj' : undefined"
          v-maska="mascaraCnpj" placeholder="00.000.000/0000-00" />
        <small v-if="erros.cnpj" id="erro-cnpj" class="erro">{{ erros.cnpj }}</small>
      </div>
      <div v-if="perfil === 'empresa'" class="campo">
        <label for="razao">Razão social</label>
        <input id="razao" name="razao" required
          :aria-invalid="!!erros.razao" :aria-describedby="erros.razao ? 'erro-razao' : undefined"
          autocomplete="organization" placeholder="Nome empresarial" />
        <small v-if="erros.razao" id="erro-razao" class="erro">{{ erros.razao }}</small>
      </div>
      <div v-if="perfil !== 'proprietario'" class="campo curto">
        <label for="creci">CRECI</label>
        <input id="creci" name="creci" required
          :aria-invalid="!!erros.creci" :aria-describedby="erros.creci ? 'erro-creci' : undefined"
          placeholder="Número do registro" />
        <small v-if="erros.creci" id="erro-creci" class="erro">{{ erros.creci }}</small>
      </div>
      <div v-if="perfil !== 'proprietario'" class="campo curto">
        <label for="uf">UF do CRECI</label>
        <select id="uf" name="uf" required
          :aria-invalid="!!erros.uf" :aria-describedby="erros.uf ? 'erro-uf' : undefined">
          <option value="">Selecione</option>
          <option v-for="uf in ufs" :key="uf">{{ uf }}</option>
        </select>
        <small v-if="erros.uf" id="erro-uf" class="erro">{{ erros.uf }}</small>
      </div>
    </div>
    <p class="aviso">
      {{
        demonstracao
          ? "Use dados fictícios nesta etapa de identificação."
          : "O cadastro de anunciantes estará disponível em breve."
      }}
    </p>
    <div class="acoes">
      <button type="button" class="voltar" @click="voltar">
        <ArrowLeft :size="16" aria-hidden="true" /> Voltar
      </button>
      <button type="submit" class="btn-primary" :disabled="!demonstracao">
        {{
          demonstracao
            ? "Acessar painel administrativo"
            : "Concluir cadastro"
        }}
      </button>
    </div>
  </form>
</template>

<style scoped src="~/assets/css/formulario-etapas-conta.css"></style>
<style scoped>
.campo :is(input, select) {
  height: calc(1.5em + 2 * var(--padding-sm) + 2px);
}
</style>
