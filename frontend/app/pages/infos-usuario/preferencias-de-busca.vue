<script setup lang="ts">
import { ArrowLeft, ArrowRight, House, KeyRound, Building2 } from "@lucide/vue";

definePageMeta({
  layout: "paginas-portal-logado",
  title: "Preferências de busca",
});

const etapas = [
  { nome: "Finalidade", pergunta: "Você pretende comprar ou alugar?" },
  { nome: "Condição", pergunta: "Qual condição você prefere?" },
  { nome: "Tipo de imóvel", pergunta: "Quais tipos de imóvel te interessam?" },
  { nome: "Localização e orçamento", pergunta: "Onde e por quanto?" },
  { nome: "Características", pergunta: "Quanto espaço você precisa?" },
];
const finalidades = [
  {
    nome: "Comprar",
    descricao: "Procuro um imóvel para comprar.",
    icone: House,
  },
  {
    nome: "Alugar",
    descricao: "Procuro um imóvel para alugar.",
    icone: KeyRound,
  },
];
const tipos = [
  "Apartamento",
  "Casa",
  "Studio",
  "Casa em condomínio",
  "Chácara",
  "Terreno",
  "Sala comercial",
];
const grupos = ["quartos", "banheiros"] as const;
const preferencias = ref({
  finalidade: "",
  condicao: "",
  tipos: [] as string[],
  local: "",
  minimo: "",
  maximo: "",
  quartos: "qualquer",
  banheiros: "qualquer",
});
const etapa = ref(0);
const concluido = ref(false);
const titulo = ref<HTMLElement>();
const moeda = new Intl.NumberFormat("pt-BR", {
  style: "currency",
  currency: "BRL",
  maximumFractionDigits: 2,
});
const resumo = computed(() => {
  const p = preferencias.value;
  const preco = [
    p.minimo !== "" && "A partir de " + moeda.format(Number(p.minimo)),
    p.maximo !== "" && "Até " + moeda.format(Number(p.maximo)),
  ]
    .filter(Boolean)
    .join(" · ");
  return [
    ["Finalidade", p.finalidade],
    ["Condição", p.condicao],
    ["Tipo de imóvel", p.tipos.join(", ")],
    ["Localização", p.local],
    ["Orçamento", preco],
    ...grupos.map((grupo) => [
      grupo === "quartos" ? "Quartos" : "Banheiros",
      p[grupo] === "qualquer" ? "Qualquer" : p[grupo] + "+",
    ]),
  ];
});
function abrir() {
  etapa.value = 0;
  concluido.value = false;
  nextTick(() => titulo.value?.focus());
}
async function irPara(indice: number) {
  etapa.value = indice;
  await nextTick();
  titulo.value?.focus();
}
function continuar() {
  if (etapa.value < etapas.length - 1) return irPara(etapa.value + 1);
  concluido.value = true;
  nextTick(() => titulo.value?.focus());
}
</script>

<template>
  <section class="formulario-etapas" aria-labelledby="pergunta">
    <div class="conteudo">
      <template v-if="concluido">
        <h2 id="pergunta" ref="titulo" tabindex="-1">Seu perfil de busca</h2>
        <dl>
          <div v-for="[rotulo, valor] in resumo" :key="rotulo">
            <dt>{{ rotulo }}</dt>
            <dd>{{ valor || "Sem preferência" }}</dd>
          </div>
        </dl>
        <div class="acoes">
          <button class="btn-primary" @click="abrir">
            Editar preferências
          </button>
        </div>
      </template>
      <form v-else @submit.prevent="continuar">
        <p class="etapa">
          Etapa {{ etapa + 1 }} de {{ etapas.length }}
          <span aria-hidden="true">/</span> {{ etapas[etapa]?.nome }}
        </p>
        <progress
          class="progresso"
          :value="etapa + 1"
          :max="etapas.length"
          aria-label="Progresso das preferências"
        />
        <h2 id="pergunta" ref="titulo" tabindex="-1">
          {{ etapas[etapa]?.pergunta }}
        </h2>
        <fieldset v-if="etapa === 0" class="opcoes" aria-labelledby="pergunta">
          <label v-for="opcao in finalidades" :key="opcao.nome" class="opcao">
            <input
              v-model="preferencias.finalidade"
              type="radio"
              name="finalidade"
              :value="opcao.nome"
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
        <fieldset
          v-else-if="etapa === 1"
          class="opcoes"
          aria-labelledby="pergunta"
        >
          <label
            class="opcao"
            v-for="valor in ['Novo', 'Usado', 'Sem preferência']"
            :key="valor"
            ><input
              v-model="preferencias.condicao"
              type="radio"
              name="condicao"
              :value="valor"
              required
            /><House class="icone" :size="25" aria-hidden="true" /><strong>{{
              valor
            }}</strong></label
          >
        </fieldset>
        <fieldset
          v-else-if="etapa === 2"
          class="opcoes"
          aria-labelledby="pergunta"
        >
          <label class="opcao" v-for="tipo in tipos" :key="tipo"
            ><input
              v-model="preferencias.tipos"
              type="checkbox"
              :value="tipo"
            /><Building2
              class="icone"
              :size="25"
              aria-hidden="true"
            /><strong>{{ tipo }}</strong></label
          >
        </fieldset>
        <div v-else-if="etapa === 3" class="campos">
          <label class="campo"
            >Cidade ou bairro<input
              v-model.trim="preferencias.local"
              placeholder="Ex.: Campinas, SP"
          /></label>
          <label class="campo curto"
            >Valor mínimo (R$)<input
              v-model="preferencias.minimo"
              type="number"
              min="0"
              step="0.01"
          /></label>
          <label class="campo curto"
            >Valor máximo (R$)<input
              v-model="preferencias.maximo"
              type="number"
              :min="preferencias.minimo || 0"
              step="0.01"
          /></label>
        </div>
        <div v-else class="caracteristicas">
          <PublicFiltrosQuantidade
            v-for="grupo in grupos"
            :key="grupo"
            v-model="preferencias[grupo]"
            :nome="grupo"
            :rotulo="grupo === 'quartos' ? 'Dormitórios' : 'Banheiros'"
          />
        </div>
        <div class="acoes">
          <button
            v-if="etapa"
            class="voltar"
            type="button"
            @click="irPara(etapa - 1)"
          >
            <ArrowLeft :size="16" aria-hidden="true" /> Voltar
          </button>
          <button class="btn-primary" type="submit">
            {{ etapa === etapas.length - 1 ? "Concluir" : "Continuar" }}
            <ArrowRight :size="18" aria-hidden="true" />
          </button>
        </div>
      </form>
    </div>
  </section>
</template>

<style scoped src="~/assets/css/formulario-etapas-conta.css"></style>
<style scoped>
.caracteristicas {
  display: grid;
  gap: var(--padding-sm);
}
@media (min-width: 421px) {
  .campos {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}
dl div {
  display: grid;
  grid-template-columns: 1fr 2fr;
  gap: var(--padding-sm);
  padding-block: var(--padding-xs);
  border-bottom: 1px solid var(--border-color);
}
dt {
  color: var(--text-muted);
}
dd {
  overflow-wrap: anywhere;
}
</style>
