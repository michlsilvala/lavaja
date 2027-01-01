<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Info } from '@lucide/vue';

const props = defineProps<{
    lavaJato: { id: number; nome: string };
    horarios: string[];
}>();

// Guarda os campos, os erros e se o formulário está sendo enviado
const form = useForm({ nome: '', telefone: '', carro: '', horario: '' });

function enviar() {
    form.post(`/lava-jatos/${props.lavaJato.id}/pedidos`);
}

const classeCampo =
    'mt-1 h-12 w-full rounded-xl border border-[#bfc8c9] bg-white px-4';
</script>

<template>
    <Head title="Pedir horário" />

    <div class="min-h-screen bg-[#f8fafa] text-[#191c1d]">
        <header class="border-b border-[#bfc8c9] bg-white">
            <div class="mx-auto flex max-w-2xl items-center gap-3 px-4 py-3">
                <Link
                    :href="`/lava-jatos/${lavaJato.id}`"
                    aria-label="Voltar para os detalhes"
                    class="flex size-11 shrink-0 items-center justify-center rounded-full border border-[#bfc8c9]"
                >
                    <ArrowLeft class="size-5" />
                </Link>
                <div>
                    <h1 class="text-lg font-semibold">Pedir horário</h1>
                    <p class="text-xs text-[#3f484a]">{{ lavaJato.nome }}</p>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-2xl px-4 py-4">
            <p v-if="!horarios.length">
                Não há mais horários para hoje. Escolha outro lava-jato ou volte
                amanhã.
            </p>

            <form v-else class="space-y-4" @submit.prevent="enviar">
                <div>
                    <label for="nome" class="text-sm font-medium">Nome</label>
                    <input
                        id="nome"
                        v-model="form.nome"
                        autocomplete="name"
                        :class="classeCampo"
                    />
                    <p class="text-sm text-red-700">{{ form.errors.nome }}</p>
                </div>

                <div>
                    <label for="telefone" class="text-sm font-medium">
                        WhatsApp
                    </label>
                    <input
                        id="telefone"
                        v-model="form.telefone"
                        type="tel"
                        autocomplete="tel-national"
                        placeholder="(87) 90000-0000"
                        :class="classeCampo"
                    />
                    <p class="text-sm text-red-700">
                        {{ form.errors.telefone }}
                    </p>
                </div>

                <div>
                    <label for="carro" class="text-sm font-medium">Carro</label>
                    <input
                        id="carro"
                        v-model="form.carro"
                        placeholder="Gol prata"
                        :class="classeCampo"
                    />
                    <p class="text-sm text-red-700">{{ form.errors.carro }}</p>
                </div>

                <div>
                    <label for="horario" class="text-sm font-medium">
                        Horário
                    </label>

                    <select
                        id="horario"
                        v-model="form.horario"
                        :class="classeCampo"
                    >
                        <option value="">Escolha um horário</option>
                        <option
                            v-for="horario in horarios"
                            :key="horario"
                            :value="horario"
                        >
                            Hoje às {{ horario }}
                        </option>
                    </select>
                    <p class="text-sm text-red-700">
                        {{ form.errors.horario }}
                    </p>
                </div>

                <div
                    class="flex gap-3 rounded-xl border border-[#fcc019] bg-[#ffecd1] p-4 text-sm"
                >
                    <Info class="size-5 shrink-0 text-[#785900]" />
                    <p>
                        O pedido é para hoje e só vale depois que o lava-jato
                        aceitar. A resposta chega pelo WhatsApp.
                    </p>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="h-12 w-full rounded-xl bg-[#004349] font-semibold text-white disabled:opacity-60"
                >
                    {{ form.processing ? 'Enviando...' : 'Enviar pedido' }}
                </button>
            </form>
        </main>
    </div>
</template>
