<script setup lang="ts">
import { Eye, Heart, House, Users } from "@lucide/vue";

definePageMeta({ layout: "admin" });
useSeoMeta({ title: "Visão geral" });

const auth = useAuthStore();

console.log(auth.perfilAnunciante);

const primeiroNome = computed(() => auth.user?.name.trim().split(/\s+/)[0] || "Paulo");

// Uso dados ilustrativos para avaliar o espaço de cada bloco do painel.
const indicadores = [
  { titulo: "Imóveis publicados", valor: "24", icone: House },
  { titulo: "Visualizações", valor: "1.284", icone: Eye },
  { titulo: "Novos contatos", valor: "38", icone: Users },
  { titulo: "Favoritos", valor: "96", icone: Heart },
];

const semana = [
  { dia: "Seg", total: 120 },
  { dia: "Ter", total: 178 },
  { dia: "Qua", total: 146 },
  { dia: "Qui", total: 218 },
  { dia: "Sex", total: 190 },
  { dia: "Sáb", total: 242 },
  { dia: "Dom", total: 190 },
];

const picoSemanal = Math.max(...semana.map((dia) => dia.total));

const contatos = [
  { nome: "Mariana Costa", imovel: "Apartamento no Centro", hora: "14:32" },
  { nome: "Rafael Lima", imovel: "Casa no Jardim América", hora: "12:05" },
  { nome: "Ana Ribeiro", imovel: "Cobertura na Vila Nova", hora: "10:48" },
  { nome: "Bruno Alves", imovel: "Sobrado no Bela Vista", hora: "09:21" },
];
</script>

<template>
  <div class="painel">
    <header>
      <p>Olá, {{ primeiroNome }}!</p>
      <h1>Visão geral</h1>
    </header>

    <dl class="indicadores">
      <div v-for="item in indicadores" :key="item.titulo" class="admin-cartao indicador">
        <dt>
          <component :is="item.icone" :size="20" aria-hidden="true" />
          {{ item.titulo }}
        </dt>
        <dd>{{ item.valor }}</dd>
      </div>
    </dl>

    <div class="detalhes">
      <section class="admin-cartao visualizacoes">
        <h2>Visualizações</h2>
        <p>Últimos 7 dias</p>
        <div class="grafico">
          <div v-for="dia in semana" :key="dia.dia" class="coluna">
            <div
              class="barra"
              :class="{ destaque: dia.total === picoSemanal }"
              :style="{ height: dia.total / 300 * 100 + '%' }"
            >
              <strong>{{ dia.total }}</strong>
            </div>
            <span>{{ dia.dia }}</span>
          </div>
        </div>
      </section>

      <section class="admin-cartao">
        <h2>Contatos recentes</h2>
        <ul>
          <li v-for="contato in contatos" :key="contato.nome">
            <span class="avatar" aria-hidden="true">{{ contato.nome[0] }}</span>
            <div>
              <strong>{{ contato.nome }}</strong>
              <p>{{ contato.imovel }}</p>
            </div>
            <time>{{ contato.hora }}</time>
          </li>
        </ul>
      </section>
    </div>
  </div>
</template>

<style scoped>
.painel {
  display: grid;
  gap: var(--padding-xl);
  padding: var(--padding-2xl);
  color: var(--text-main);
}

h1, h2, dd {
  letter-spacing: var(--admin-title-spacing);
  line-height: var(--leading-tight);
  font-weight: var(--font-semibold);
  color: var(--color-neutral-900);
}

h1 {
  font-size: var(--text-3xl);
  margin-top: var(--padding-3xs);
}

h2 {
  font-size: var(--text-lg);
  margin-bottom: var(--padding-3xs);
}

dd, time, .grafico {
  font-variant-numeric: tabular-nums;
}

li strong {
  font-size: var(--text-sm);
  font-weight: var(--font-semibold);
}

p, dt, time, .grafico {
  color: var(--color-neutral-600);
  font-size: var(--text-sm);
}

header p {
  font-size: var(--text-base);
  color: var(--color-accent-500);
}

.indicadores, .detalhes {
  display: grid;
  gap: inherit;
  grid-template-columns: repeat(4, minmax(0, 1fr));
}

.detalhes {
  grid-template-columns: 1.8fr 1fr;
}

dt, li {
  display: flex;
  align-items: center;
  gap: var(--padding-sm);
}

dt svg, .avatar {
  color: var(--color-accent-500);
  background: var(--admin-bg-icon);
  border-radius: var(--radius-md);
  width: var(--admin-control-size);
  height: var(--admin-control-size);
  padding: 10px;
}

dd {
  margin: var(--padding-sm) 0 0;
  font-size: var(--text-3xl);
}

ul {
  margin-top: var(--padding-sm);
}

li {
  padding-block: var(--padding-sm);
}

li + li {
  border-top: var(--admin-border);
}

.avatar {
  display: grid;
  place-items: center;
  border-radius: var(--radius-full);
  font-weight: var(--font-semibold);
  line-height: 1;
}

time {
  margin-left: auto;
  font-size: var(--text-xs);
}

.visualizacoes {
  display: flex;
  flex-direction: column;
}

.grafico {
  display: flex;
  flex: 1;
  min-height: 200px;
  margin: var(--padding-xl) 0 var(--padding-2xl);
  background: repeating-linear-gradient(to top, var(--admin-border-color) 0 1px, transparent 1px 25%);
}

.coluna {
  position: relative;
  flex: 1;
  display: flex;
  align-items: end;
  justify-content: center;
}

.barra {
  position: relative;
  width: min(48%, 58px);
  border-radius: var(--radius-sm) var(--radius-sm) 0 0;
  background: color-mix(in srgb, var(--color-accent-500) 56%, var(--bg-surface));
}

.barra.destaque {
  background: var(--color-accent-500);
}

.coluna:hover .barra {
  background: var(--color-accent-600);
}

.coluna:hover strong, .coluna:hover span {
  color: var(--color-accent-600);
}

@media (prefers-reduced-motion: no-preference) {
  .barra {
    transition: background-color var(--transition-fast);
  }

  .painel {
    animation: aparecer var(--admin-entry-transition);
  }

  @keyframes aparecer {
    from {
      opacity: 0;
      transform: translateY(var(--padding-3xs));
    }
  }
}

.barra strong, .coluna span {
  position: absolute;
  left: 50%;
  transform: translateX(-50%);
}

.barra strong {
  bottom: calc(100% + var(--padding-3xs));
  font-weight: var(--font-medium);
}

.coluna span {
  top: calc(100% + var(--padding-xs));
}

@media (max-width: 1024px), (max-height: 760px) {
  .painel {
    gap: var(--padding-md);
    padding: var(--padding-xl);
  }
}

@media (max-height: 760px) {
  .painel {
    padding-block: var(--padding-lg);
  }

  li {
    padding-block: var(--padding-xs);
  }
}
@media (max-width: 1024px) {
  .indicadores {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .detalhes {
    grid-template-columns: minmax(0, 1fr);
  }
}

@media (max-width: 768px) {
  .painel {
    gap: var(--padding-sm);
    padding: var(--padding-md);
  }

  h1, dd {
    font-size: var(--text-2xl);
  }

  dt {
    flex-direction: column;
    align-items: flex-start;
    gap: var(--padding-xs);
    font-size: var(--text-xs);
  }

  dt svg, .avatar {
    width: 32px;
    height: 32px;
    padding: var(--padding-2xs);
    flex-shrink: 0;
  }

  .indicador {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .grafico {
    font-size: var(--text-xs);
    min-height: 160px;
  }

  li {
    gap: var(--padding-xs);
  }
}
</style>
