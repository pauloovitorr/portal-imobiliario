<script setup lang="ts">
import CallAction from './CallAction.vue';

const estatisticas = [
    { valor: '+56 mil', label: 'Imóveis negociados' },
    { valor: '+67 mil', label: 'Clientes atendidos' },
    { valor: '+500 mil', label: 'Acessos mensais' },
    { valor: '+1 mil', label: 'Novos imóveis por mês' }
];
</script>

<template>
  
    <section class="section-estatisticas">
        <div class="container-estatisticas container-alinhado">
            
            <div class="estatisticas-header">
                <h2 class="estatisticas-titulo">
                    O Meu Lugar em <span>números</span>
                </h2>
                <p class="estatisticas-descricao">
                    Com expertise e foco na excelência, nos consolidamos como referência no mercado imobiliário. 
                    Cada número expressa a confiança dos nossos clientes e a dedicação em transformar projetos 
                    em grandes histórias de sucesso.
                </p>
                <NuxtLink to="/criar-conta" class="btn-primary estatisticas-cta">
                    Criar conta
                </NuxtLink>
            </div>

            <div class="estatisticas-grid">
                <div v-for="item in estatisticas" :key="item.label" data-aos="fade-up" data-aos-delay="50" data-aos-duration="500" data-aos-easing="ease-in-out">
                    <div class="estatisticas-card">
                        <div class="card-valor">{{ item.valor }}</div>
                        <div class="card-label">{{ item.label }}</div>
                    </div>
                </div>
            </div>

        </div>
    </section>

     
</template>

<style scoped>

.section-estatisticas {
    width: 100%;
    background-color: var(--color-accent-600);
}

.container-estatisticas{
    width: 100%;
    padding-block: var(--padding-3xl);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 32px;
}


.estatisticas-header {
    text-align: center;
    max-width: 800px;
}

.estatisticas-titulo {
    font-family: var(--font-secondary);
    font-size: var(--text-4xl);
    font-weight: var(--font-medium);
    color: var(--color-neutral-0);
    line-height: var(--leading-tight);
    margin-bottom: 12px;
}


.estatisticas-titulo span {
    font-weight: var(--font-light);
    font-style: italic;
}

.estatisticas-descricao {
    font-size: var(--text-lg);
    color: var(--color-neutral-100);
    line-height: var(--leading-relaxed);
}


.estatisticas-cta {
    margin-top: var(--padding-lg);
    background-color: var(--color-neutral-0);
    color: var(--color-accent-600);
}

.estatisticas-cta:hover {
    background-color: var(--color-neutral-100);
    transform: translateY(-4px);
}

.estatisticas-cta:active {
    transform: translateY(-4px) scale(0.98);
}

@media (prefers-reduced-motion: reduce) {
    .estatisticas-cta {
        transition: none;
    }

    .estatisticas-cta:hover,
    .estatisticas-cta:active {
        transform: none;
    }
}

.estatisticas-cta:focus-visible {
    outline: 2px solid var(--color-neutral-0);
    outline-offset: 2px;
}

.estatisticas-grid {
    width: 100%;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 32px;
}


.estatisticas-card {
    height: 100%;
    background-color: var(--color-neutral-0);
    padding: var(--padding-2xl);
    border-radius: var(--radius-xl);
    border: 1px solid var(--color-neutral-200);
    text-align: center;
    box-shadow: var(--shadow-sm); 
    transition: box-shadow var(--transition-normal), border-color var(--transition-normal);
}


.estatisticas-card:hover {
    box-shadow: var(--shadow-md);
    border-color: var(--color-neutral-300);
}


.card-valor {
    font-family: var(--font-primary);
    font-size: var(--text-4xl);
    font-weight: var(--font-bold);
    color: var(--color-accent-500); 
    line-height: var(--leading-tight);
    margin-bottom: 12px;
    letter-spacing: -1px;
}

.card-label {
    font-size: var(--text-base);
    font-weight: var(--font-medium);
    color: var(--color-neutral-600);
}


@media (max-width: 1024px) {
    .estatisticas-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .container-estatisticas {
        padding-block: var(--padding-2xl);
    }

    .estatisticas-titulo {
        font-size: var(--text-3xl);
    }
    
    .estatisticas-descricao {
        font-size: var(--text-base);
    }

    .card-valor {
        font-size: var(--text-3xl);
    }
}

@media (max-width: 480px) {
    .estatisticas-grid {
        grid-template-columns: 1fr;
        gap: 24px;
    }
    
    .estatisticas-card {
        padding: var(--padding-xl);
    }
}
</style>
