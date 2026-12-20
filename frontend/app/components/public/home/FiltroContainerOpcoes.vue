<script setup lang="ts">
import { z } from "zod";
import { tiposImovel, cidades, opcoesBairro } from "~/utils/opcoesBusca";

const props = defineProps<{
  tipoFinalidade: "comprar" | "alugar";
}>();

const cidadesHome = cidades.filter((opcao) =>
  ["presidente-prudente", "sao-paulo"].includes(opcao.valor),
);

const tipoImovel = ref<string>("apartamento");
const cidade = ref("presidente-prudente");
const bairros = ref<string[]>([]);

watch(cidade, () => {
  bairros.value = [];
});

const regrasBusca = z.object({
  finalidade: z.enum(["comprar", "alugar"], "Escolha a finalidade."),
  tipo: z.string().min(1, "Selecione um tipo de imóvel."),
  cidade: z.string().min(1, "Selecione uma cidade."),
  bairros: z.array(z.string().min(1)),
});

const erroBusca = ref("");
function processarBusca() {
  const resultado = regrasBusca.safeParse({
    finalidade: props.tipoFinalidade,
    tipo: tipoImovel.value,
    cidade: cidade.value,
    bairros: bairros.value,
  });
  erroBusca.value = resultado.success ? "" : resultado.error.issues[0]!.message;
  if (!resultado.success) return;
  const finalidadeSlug = slugify(props.tipoFinalidade);
  const tipoImovelSlug = slugify(tipoImovel.value);
  const cidadeSlug = slugify(cidade.value);

  const path = `/${finalidadeSlug}/${tipoImovelSlug}/${cidadeSlug}`;
  const queryBairros = slugifyBairros(bairros.value);

  navigateTo({
    path: path,
    query: queryBairros ? { bairros: queryBairros } : {},
  });
}
</script>

<template>
  <div class="container-opcoes">
    <form action="" method="get" @submit.prevent="processarBusca">
      <div class="form-group tp-imovel">
        <PublicFiltrosSeletor
          rotulo="Tipo de imóvel"
          v-model="tipoImovel"
          :opcoes="tiposImovel"
        />
      </div>

      <div class="form-group cidade">
        <PublicFiltrosSeletor
          rotulo="Cidade"
          v-model="cidade"
          :opcoes="cidadesHome"
        />
      </div>

      <div class="form-group bairro">
        <PublicFiltrosSeletor
          rotulo="Bairro"
          v-model="bairros"
          :opcoes="opcoesBairro"
        />
      </div>

      <div class="form-group-btn">
        <button class="btn-apple-primary"><span>Buscar</span></button>
      </div>
    </form>
    <p v-if="erroBusca" role="alert">{{ erroBusca }}</p>
  </div>
</template>

<style scoped>
.container-opcoes {
  width: 100%;
  min-height: 60px;
  background: rgba(255, 255, 255, 0.75);
  padding: var(--padding-card);
  border-radius: var(--radius-xl);
  backdrop-filter: blur(24px) saturate(180%);
  -webkit-backdrop-filter: blur(24px) saturate(180%);
  border: 1px solid rgba(255, 255, 255, 0.8);

  box-shadow: var(--shadow-sm);
  transition: transform var(--transition-normal);
  display: flex;
  align-items: center;
}

.container-opcoes form {
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.form-group {
  height: 60px;
  display: flex;
  flex-direction: column;
  /* border: 1px solid red; */
}

.form-group {
  --altura-seletor: 46px;
}

.form-group.tp-imovel {
  width: 20%;
}

.form-group.bairro,
.form-group.cidade {
  width: 30%;
}

.form-group-btn {
  /* width: 20%; */
  height: 60px;
  display: flex;
  align-items: end;
  /* border: 1px solid; */
}

.btn-apple-primary {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 4px;
  gap: 0.5rem;
  height: 46px;
  padding: 0 1.75rem;
  background-color: var(--color-accent-500);
  color: var(--color-neutral-0);
  border: none;
  border-radius: var(--radius-md);
  font-family: var(--font-primary);
  font-size: var(--text-base);
  font-weight: var(--font-medium);
  cursor: pointer;
  box-shadow: 0 2px 6px rgba(128, 15, 47, 0.25);
  transition: all var(--transition-fast);
}

.btn-apple-primary:hover {
  background-color: var(--color-accent-600);
  box-shadow: var(--shadow-md);
}

@media (max-width: 768px) {
  .container-opcoes form {
    flex-direction: column;
    gap: 12px;
  }

  .form-group.tp-imovel,
  .form-group.bairro,
  .form-group.cidade,
  .form-group-btn,
  .btn-apple-primary {
    width: 100%;
  }
}
</style>
