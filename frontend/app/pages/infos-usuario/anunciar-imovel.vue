<script setup lang="ts">
import {
  ArrowLeft,
  ArrowRight,
  House,
  BriefcaseBusiness,
  Building2,
} from "@lucide/vue";
import type { FetchError } from "ofetch";
import { z } from "zod";
import type { PerfilAnunciante } from "~/stores/auth";

useSeoMeta({ title: "Anuncie seu imóvel", robots: "noindex, nofollow" });
definePageMeta({
  layout: "paginas-portal-logado",
  title: "Anuncie seu imóvel",
});
const { apiRequest } = useApiRequest();
const auth = useAuthStore();
const consultando = ref(true);
const erroConsulta = ref("");
const enviando = ref(false);
const erroEnvio = ref("");
const etapa = ref<1 | 2>(1);
const perfil = ref<PerfilAnunciante>();
const titulo = ref<HTMLHeadingElement>();
const erros = ref<Record<string, string>>({});
const perfis = [
  {
    id: "proprietario",
    nome: "Proprietário",
    descricao: "Quero anunciar um imóvel meu.",
    icone: House,
  },
  {
    id: "corretor",
    nome: "Corretor autônomo",
    descricao: "Anuncio imóveis como profissional independente.",
    icone: BriefcaseBusiness,
  },
  {
    id: "empresa",
    nome: "Imobiliária / Incorporadora",
    descricao: "Anunciamos imóveis em nome de uma empresa.",
    icone: Building2,
  },
] as const;

const ufs =
  "AC AL AP AM BA CE DF ES GO MA MT MS MG PA PB PR PE PI RJ RN RS RO RR SC SP SE TO".split(
    " ",
  );
const mascaraCnpj = {
  mask: "XX.XXX.XXX/XXXX-##",
  tokens: {
    X: {
      pattern: /[a-z0-9]/i,
      transform: (valor: string) => valor.toUpperCase(),
    },
  },
};

const regras = z.object({
  perfil: z.enum(
    perfis.map((opcao) => opcao.id),
    "Escolha um perfil para continuar.",
  ),
  cpf: z
    .string()
    .regex(/^\d{3}\.?\d{3}\.?\d{3}-?\d{2}$/, "Informe o CPF com 11 dígitos."),
  cnpj: z
    .string()
    .regex(
      /^[a-z\d]{2}\.?[a-z\d]{3}\.?[a-z\d]{3}\/?[a-z\d]{4}-?\d{2}$/i,
      "Confira os 14 caracteres do CNPJ.",
    ),
  razao_social: z.string().trim().min(1, "Informe a razão social da empresa.").max(160, "Use até 160 caracteres."),
  creci: z.string().trim().min(1, "Informe o número do CRECI.").max(30, "Use até 30 caracteres."),
  creci_uf: z.enum(ufs, "Selecione a UF do registro."),
});
const regrasPorPerfil = {
  proprietario: regras.pick({ cpf: true }),
  corretor: regras.pick({ cpf: true, creci: true, creci_uf: true }),
  empresa: regras.pick({ cnpj: true, razao_social: true, creci: true, creci_uf: true }),
};

async function mudarEtapa(destino: 1 | 2) {
  etapa.value = destino;
  erros.value = {};
  await nextTick();
  titulo.value?.focus();
}

async function consultarPerfil() {
  const usuario = auth.user;
  consultando.value = true;
  erroConsulta.value = "";
  try {
    const resposta = await apiRequest<{ perfil: PerfilAnunciante }>("/perfil");
    if (auth.user !== usuario) return;
    auth.perfilAnunciante = resposta.perfil;
    await navigateTo("/admin/inicial", { replace: true });
  } catch (erro) {
    if (auth.user !== usuario) return;
    if ((erro as FetchError).statusCode === 404) {
      auth.perfilAnunciante = null;
    } else {
      erroConsulta.value = "Não foi possível consultar seu perfil de anunciante.";
    }
  } finally {
    consultando.value = false;
  }
}
onMounted(consultarPerfil);

function continuar() {
  const resultado = regras.shape.perfil.safeParse(perfil.value);
  if (!resultado.success) {
    erros.value.perfil = resultado.error.issues[0]!.message;
    return;
  }
  mudarEtapa(2);
}

async function enviar(evento: SubmitEvent) {
  if (enviando.value || !perfil.value) return;
  const form = evento.currentTarget as HTMLFormElement;
  const resultado = regrasPorPerfil[perfil.value].safeParse(Object.fromEntries(new FormData(form)));
  erros.value = {};
  erroEnvio.value = "";
  if (!resultado.success) {
    for (const problema of resultado.error.issues) {
      erros.value[String(problema.path[0])] = problema.message;
    }
    return;
  }

  const usuario = auth.user;
  enviando.value = true;
  try {
    await apiRequest("/perfil", {
      method: "POST",
      body: { perfil: perfil.value, ...resultado.data },
    });
    if (auth.user !== usuario) return;
    auth.perfilAnunciante = perfil.value;
    await navigateTo("/admin/inicial", { replace: true });
  } catch (erro) {
    const falha = erro as FetchError<{ message?: string; errors?: Record<string, string[]> }>;
    erroEnvio.value = Object.values(falha.data?.errors ?? {}).flat()[0]
      || falha.data?.message || "Não foi possível cadastrar seu perfil. Tente novamente.";
  } finally {
    enviando.value = false;
  }
}
</script>

<template>
  <section class="adesao" aria-label="Cadastro de anunciante">
    <p v-if="consultando" class="conteudo" role="status">Consultando seu perfil…</p>
    <div v-else-if="erroConsulta" class="conteudo">
      <p role="alert">{{ erroConsulta }}</p>
      <button type="button" class="btn-primary" @click="consultarPerfil">Tentar novamente</button>
    </div>
    <div v-else class="conteudo">
      <p class="etapa">
        Etapa {{ etapa }} de 2 <span aria-hidden="true">/</span>
        {{ etapa === 1 ? "Perfil" : "Identificação" }}
      </p>
      <progress
        class="progresso"
        :value="etapa"
        :max="2"
        aria-label="Progresso do cadastro"
      />
      <h2 id="titulo-etapa" ref="titulo" tabindex="-1">
        {{
          etapa === 1 ? "Como você quer anunciar?" : "Dados de identificação"
        }}
      </h2>

      <form novalidate @submit.prevent="etapa === 1 ? continuar() : enviar($event)">
        <fieldset
          class="etapa-formulario"
          v-show="etapa === 1"
          :disabled="etapa !== 1"
          aria-label="Perfil"
        >
          <fieldset aria-labelledby="titulo-etapa" class="opcoes">
            <label v-for="opcao in perfis" :key="opcao.id" class="opcao">
              <input
                v-model="perfil"
                :aria-invalid="!!erros.perfil"
                :aria-describedby="erros.perfil ? 'erro-perfil' : undefined"
                @change="erros.perfil = ''"
                type="radio"
                name="perfil"
                :value="opcao.id"
                required
              />
              <component
                :is="opcao.icone"
                class="icone"
                :size="25"
                :stroke-width="1.6"
                aria-hidden="true"
              />
              <span
                ><strong>{{ opcao.nome }}</strong
                ><small>{{ opcao.descricao }}</small></span
              >
            </label>
          </fieldset>
          <small
            v-if="erros.perfil"
            id="erro-perfil"
            class="erro"
            role="alert"
            >{{ erros.perfil }}</small
          >
          <div class="acoes">
            <button type="submit" class="btn-primary">
              Continuar <ArrowRight :size="18" aria-hidden="true" />
            </button>
          </div>
        </fieldset>

        <fieldset
          class="etapa-formulario"
          v-show="etapa === 2"
          :disabled="etapa !== 2 || enviando"
          :key="perfil"
          aria-label="Identificação"
        >
          <p class="perfil-escolhido">
            {{ perfis.find((opcao) => opcao.id === perfil)?.nome }}
          </p>
          <div class="campos">
            <div v-if="perfil !== 'empresa'" class="campo">
              <label for="cpf">CPF</label>
              <input
                id="cpf"
                name="cpf"
                required
                :aria-invalid="!!erros.cpf"
                :aria-describedby="erros.cpf ? 'erro-cpf' : undefined"
                v-maska="'###.###.###-##'"
                inputmode="numeric"
                placeholder="000.000.000-00"
              />
              <small v-if="erros.cpf" id="erro-cpf" class="erro">{{
                erros.cpf
              }}</small>
            </div>
            <div v-if="perfil === 'empresa'" class="campo">
              <label for="cnpj">CNPJ</label>
              <input
                id="cnpj"
                name="cnpj"
                required
                :aria-invalid="!!erros.cnpj"
                :aria-describedby="erros.cnpj ? 'erro-cnpj' : undefined"
                v-maska="mascaraCnpj"
                placeholder="00.000.000/0000-00"
              />
              <small v-if="erros.cnpj" id="erro-cnpj" class="erro">{{
                erros.cnpj
              }}</small>
            </div>
            <div v-if="perfil === 'empresa'" class="campo">
              <label for="razao_social">Razão social</label>
              <input
                id="razao_social"
                name="razao_social"
                required
                :aria-invalid="!!erros.razao_social"
                :aria-describedby="erros.razao_social ? 'erro-razao_social' : undefined"
                autocomplete="organization"
                placeholder="Nome empresarial"
              />
              <small v-if="erros.razao_social" id="erro-razao_social" class="erro">{{
                erros.razao_social
              }}</small>
            </div>
            <div v-if="perfil !== 'proprietario'" class="campo curto">
              <label for="creci">CRECI</label>
              <input
                id="creci"
                name="creci"
                required
                :aria-invalid="!!erros.creci"
                :aria-describedby="erros.creci ? 'erro-creci' : undefined"
                placeholder="Número do registro"
              />
              <small v-if="erros.creci" id="erro-creci" class="erro">{{
                erros.creci
              }}</small>
            </div>
            <div v-if="perfil !== 'proprietario'" class="campo curto">
              <label for="creci_uf">UF do CRECI</label>
              <select
                id="creci_uf"
                name="creci_uf"
                required
                :aria-invalid="!!erros.creci_uf"
                :aria-describedby="erros.creci_uf ? 'erro-creci_uf' : undefined"
              >
                <option value="">Selecione</option>
                <option v-for="uf in ufs" :key="uf">{{ uf }}</option>
              </select>
              <small v-if="erros.creci_uf" id="erro-creci_uf" class="erro">{{
                erros.creci_uf
              }}</small>
            </div>
          </div>
          <p v-if="erroEnvio" class="erro" role="alert">{{ erroEnvio }}</p>
          <div class="acoes">
            <button type="button" class="voltar" @click="mudarEtapa(1)">
              <ArrowLeft :size="16" aria-hidden="true" /> Voltar
            </button>
            <button type="submit" class="btn-primary">
              {{ enviando ? "Cadastrando…" : "Acessar painel administrativo" }}
            </button>
          </div>
        </fieldset>
      </form>
    </div>
  </section>
</template>

<style scoped src="~/assets/css/formulario-etapas-conta.css"></style>
<style scoped>
.etapa-formulario {
  min-width: 0;
  padding: 0;
  border: 0;
}
.campo :is(input, select) {
  height: calc(1.5em + 2 * var(--padding-sm) + 2px);
}
</style>
