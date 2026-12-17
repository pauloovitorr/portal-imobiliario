<script setup lang="ts">
import { ArrowLeft, ArrowRight, BriefcaseBusiness, Building2, House } from '@lucide/vue'
import type { PerfilAnunciante } from '~/stores/auth'

useSeoMeta({ title: 'Anuncie seu imóvel', robots: 'noindex, nofollow' })
definePageMeta({
  layout: "paginas-portal-logado",
  title: "Anuncie seu imóvel",
});
const conta = useAuthStore()
const demonstracao = import.meta.dev
const perfis = [
  { id: 'proprietario', nome: 'Proprietário', descricao: 'Quero anunciar um imóvel meu.', icone: House },
  { id: 'corretor', nome: 'Corretor autônomo', descricao: 'Anuncio imóveis como profissional independente.', icone: BriefcaseBusiness },
  { id: 'empresa', nome: 'Imobiliária / Incorporadora', descricao: 'Anunciamos imóveis em nome de uma empresa.', icone: Building2 },
] as const
const ufs = 'AC AL AP AM BA CE DF ES GO MA MT MS MG PA PB PR PE PI RJ RN RS RO RR SC SP SE TO'.split(' ')
const perfil = ref<PerfilAnunciante | null>(null)
const opcaoAtual = computed(() => perfis.find(opcao => opcao.id === perfil.value))
const etapa = ref<1 | 2>(1)
const titulo = ref<HTMLHeadingElement | null>(null)
const tentouEnviar = ref(false)
const formulario = ref<HTMLFormElement | null>(null)

// Apenas os campos do perfil em exibição entram no formulário e na validação.
const campos = {
  cpf: { rotulo: 'CPF', exemplo: '000.000.000-00', formato: /^\d{3}\.?\d{3}\.?\d{3}-?\d{2}$/, erro: 'Informe o CPF com 11 dígitos.' },
  cnpj: { rotulo: 'CNPJ', exemplo: '00.000.000/0000-00', formato: /^[a-z\d]{2}\.?[a-z\d]{3}\.?[a-z\d]{3}\/?[a-z\d]{4}-?\d{2}$/i, erro: 'Confira os 14 caracteres do CNPJ.' },
  razao: { rotulo: 'Razão social', exemplo: 'Nome empresarial', formato: /\S/, erro: 'Informe a razão social da empresa.' },
  creci: { rotulo: 'CRECI', exemplo: 'Número do registro', formato: /\d/, erro: 'Informe o número do CRECI.' },
  uf: { rotulo: 'UF do CRECI', exemplo: '', formato: /^[A-Z]{2}$/, erro: 'Selecione a UF do registro.' },
}
type Campo = keyof typeof campos
const camposAtivos = computed<Campo[]>(() => {
  if (perfil.value === 'empresa') return ['cnpj', 'razao', 'creci', 'uf']
  if (perfil.value === 'corretor') return ['cpf', 'creci', 'uf']
  return ['cpf']
})
const valoresIniciais = () => ({ cpf: '', cnpj: '', razao: '', creci: '', uf: '' })
const valores = ref(valoresIniciais())
const erros = computed(() => camposAtivos.value.filter(campo => !campos[campo].formato.test(valores.value[campo].trim())))
watch(perfil, () => { valores.value = valoresIniciais() })

async function mudarEtapa(destino: 1 | 2) {
  etapa.value = destino
  tentouEnviar.value = false
  await nextTick()
  titulo.value?.focus()
}

async function concluir() {
  if (!demonstracao || !perfil.value) return
  tentouEnviar.value = true
  if (erros.value.length) {
    await nextTick()
    formulario.value?.querySelector<HTMLElement>('[aria-invalid="true"]')?.focus()
    return
  }
  conta.concluirAdesaoDemonstrativa(perfil.value)
  valores.value = valoresIniciais()
  tentouEnviar.value = false
  await navigateTo('/admin/inicial', { replace: true })
}
</script>

<template>
  <section class="adesao" aria-labelledby="titulo-etapa">
    <div class="conteudo">
      <p class="etapa">Etapa {{ etapa }} de 2 <span aria-hidden="true">/</span> {{ etapa === 1 ? 'Perfil' : 'Identificação' }}</p>
      <progress class="progresso" :value="etapa" :max="2" aria-label="Progresso do cadastro" />
      <h2 id="titulo-etapa" ref="titulo" tabindex="-1">{{ etapa === 1 ? 'Como você quer anunciar?' : 'Dados de identificação' }}</h2>

      <form v-if="etapa === 1" @submit.prevent="mudarEtapa(2)">
        <fieldset aria-labelledby="titulo-etapa" class="opcoes">
          <label v-for="opcao in perfis" :key="opcao.id" class="opcao">
            <input v-model="perfil" type="radio" name="perfil" :value="opcao.id" required />
            <component :is="opcao.icone" class="icone" :size="25" :stroke-width="1.6" aria-hidden="true" />
            <span><strong>{{ opcao.nome }}</strong><small>{{ opcao.descricao }}</small></span>
          </label>
        </fieldset>
        <div class="acoes">
          <button type="submit" class="btn-primary">Continuar <ArrowRight :size="18" aria-hidden="true" /></button>
        </div>
      </form>

      <form v-else ref="formulario" novalidate @submit.prevent="concluir">
        <p class="perfil-escolhido"><component :is="opcaoAtual?.icone" :size="18" aria-hidden="true" />{{ opcaoAtual?.nome }}</p>
        <div class="campos">
          <div v-for="campo in camposAtivos" :key="campo" class="campo" :class="{ curto: campo === 'creci' || campo === 'uf' }">
            <label :for="campo">{{ campos[campo].rotulo }}</label>
            <select v-if="campo === 'uf'" :id="campo" v-model="valores.uf" required
              :aria-invalid="tentouEnviar && erros.includes(campo)" :aria-describedby="tentouEnviar && erros.includes(campo) ? 'erro-uf' : undefined">
              <option value="" disabled>Selecione</option>
              <option v-for="uf in ufs" :key="uf" :value="uf">{{ uf }}</option>
            </select>
            <input v-else :id="campo" v-model="valores[campo]" type="text" required
              :placeholder="campos[campo].exemplo" :inputmode="campo === 'cpf' ? 'numeric' : 'text'"
              :autocomplete="campo === 'razao' ? 'organization' : 'off'"
              :aria-invalid="tentouEnviar && erros.includes(campo)" :aria-describedby="tentouEnviar && erros.includes(campo) ? 'erro-' + campo : undefined" />
            <small v-if="tentouEnviar && erros.includes(campo)" :id="'erro-' + campo" class="erro">{{ campos[campo].erro }}</small>
          </div>
        </div>
        <p class="aviso">{{ demonstracao ? 'Use dados fictícios para experimentar o painel de demonstração.' : 'O cadastro de anunciantes estará disponível em breve.' }}</p>
        <div class="acoes">
          <button type="button" class="voltar" @click="mudarEtapa(1)"><ArrowLeft :size="16" aria-hidden="true" /> Voltar</button>
          <button type="submit" class="btn-primary" :disabled="!demonstracao">
            {{ demonstracao ? 'Acessar painel de demonstração' : 'Concluir cadastro' }}
          </button>
        </div>
      </form>
    </div>
  </section>
</template>

<style scoped src="~/assets/css/formulario-etapas-conta.css"></style>
