<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    Car,
    ChevronLeft,
    ChevronRight,
    Clock,
    Map,
    Phone,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import { resumirHorarios } from '@/lib/horarios';
import type { Horario } from '@/lib/horarios';

const props = defineProps<{
    lavaJato: {
        id: number;
        nome: string;
        endereco: string;
        latitude: string;
        longitude: string;
        fotos: { id: number; caminho: string }[];
        servicos: { id: number; nome: string; preco: string }[];
        whatsapp: string;
        horarios: Horario[];
    };
}>();

// Guarda qual foto está aparecendo
const fotoAtual = ref(0);

// passo: 1 vai para a próxima, -1 volta
function trocarFoto(passo: number) {
    const total = props.lavaJato.fotos.length;
    fotoAtual.value = (fotoAtual.value + passo + total) % total;
}

// Monta o link do Google Maps com a localização
const mapa = computed(
    () =>
        `https://www.google.com/maps/search/?api=1&query=${props.lavaJato.latitude},${props.lavaJato.longitude}`,
);

const horarios = computed(() => resumirHorarios(props.lavaJato.horarios));

// getDay() devolve o dia de hoje: 0 é domingo, igual ao banco
const abreHoje = computed(() =>
    props.lavaJato.horarios.some((h) => h.dia_semana === new Date().getDay()),
);

// "87900000004" vira "(87) 90000-0004"
const telefone = computed(() =>
    props.lavaJato.whatsapp.replace(/^(\d{2})(\d{5})(\d{4})$/, '($1) $2-$3'),
);

// "25.00" vira "R$ 25,00"
function formatarPreco(preco: string): string {
    return Number(preco).toLocaleString('pt-BR', {
        style: 'currency',
        currency: 'BRL',
    });
}
</script>

<template>
    <Head :title="lavaJato.nome" />

    <div class="min-h-screen bg-[#f8fafa] text-[#191c1d]">
        <header class="border-b border-[#bfc8c9] bg-white">
            <div class="mx-auto flex max-w-2xl items-center gap-3 px-4 py-3">
                <Link
                    href="/"
                    aria-label="Voltar para a lista"
                    class="flex size-11 items-center justify-center rounded-full border border-[#bfc8c9]"
                >
                    <ArrowLeft class="size-5" />
                </Link>
                <span class="text-lg font-semibold">Detalhes</span>
            </div>
        </header>

        <main class="mx-auto max-w-2xl pb-8">
            <!-- Fotos: as setas só aparecem com mais de uma -->
            <div v-if="lavaJato.fotos.length" class="relative">
                <img
                    :src="`/${lavaJato.fotos[fotoAtual].caminho}`"
                    :alt="`Foto ${fotoAtual + 1} do ${lavaJato.nome}`"
                    class="h-56 w-full object-cover md:h-80"
                />

                <template v-if="lavaJato.fotos.length > 1">
                    <button
                        type="button"
                        aria-label="Foto anterior"
                        class="absolute top-1/2 left-3 flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white"
                        @click="trocarFoto(-1)"
                    >
                        <ChevronLeft class="size-5" />
                    </button>
                    <button
                        type="button"
                        aria-label="Próxima foto"
                        class="absolute top-1/2 right-3 flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white"
                        @click="trocarFoto(1)"
                    >
                        <ChevronRight class="size-5" />
                    </button>
                    <div
                        class="absolute bottom-3 left-1/2 flex -translate-x-1/2 gap-2 rounded-full bg-black/50 px-3 py-1.5"
                    >
                        <span
                            v-for="(foto, indice) in lavaJato.fotos"
                            :key="foto.id"
                            class="size-2.5 rounded-full"
                            :class="
                                indice === fotoAtual
                                    ? 'bg-[#fcc019]'
                                    : 'bg-[#bfc8c9]'
                            "
                        />
                    </div>
                </template>
            </div>
            <div
                v-else
                class="flex h-56 items-center justify-center bg-[#ccddde]"
            >
                <Car class="size-14 text-[#004349]" />
            </div>

            <div class="px-4">
                <!-- Nome e endereço -->
                <h1 class="mt-4 text-2xl font-semibold">{{ lavaJato.nome }}</h1>
                <p class="mt-1 text-[#3f484a]">
                    {{ lavaJato.endereco }}, Bodocó-PE
                </p>
                <a
                    :href="mapa"
                    target="_blank"
                    rel="noopener"
                    class="mt-1 inline-flex items-center gap-1 py-2 text-sm font-semibold text-[#004349] underline"
                >
                    <Map class="size-4" />
                    Ver no mapa
                </a>

                <!-- Parte 2: serviços -->

                <!-- Parte 3: horários e telefone -->

                <!-- Funcionamento e contato -->
                <div
                    class="mt-3 divide-y divide-[#bfc8c9] rounded-2xl border border-[#bfc8c9] bg-white px-4"
                >
                    <div class="flex items-center gap-3 py-4">
                        <Clock class="size-6 shrink-0 text-[#004349]" />
                        <div class="flex-1">
                            <p class="text-xs text-[#3f484a]">Funcionamento</p>
                            <p
                                v-for="horario in horarios"
                                :key="horario"
                                class="font-medium"
                            >
                                {{ horario }}
                            </p>
                            <p v-if="!horarios.length">Não informado</p>
                        </div>
                        <span
                            v-if="horarios.length"
                            class="shrink-0 rounded-full px-2 py-1 text-xs font-medium"
                            :class="
                                abreHoje
                                    ? 'bg-[#ffecc7] text-[#251a00]'
                                    : 'bg-[#e7e8e9] text-[#3f484a]'
                            "
                        >
                            {{ abreHoje ? 'Aberto hoje' : 'Fechado hoje' }}
                        </span>
                    </div>

                    <!-- Telefone -->
                    <div class="flex items-center gap-3 py-4">
                        <Phone class="size-6 shrink-0 text-[#004349]" />
                        <div class="flex-1">
                            <p class="text-xs text-[#3f484a]">
                                Telefone / WhatsApp
                            </p>
                            <p class="font-medium">{{ telefone }}</p>
                        </div>
                        <a
                            :href="`tel:+55${lavaJato.whatsapp}`"
                            class="p-2 text-sm font-semibold text-[#004349]"
                        >
                            Ligar
                        </a>
                    </div>
                </div>

                <!-- Serviços -->
                <h2 class="mt-6 text-lg font-semibold">Serviços e preços</h2>
                <ul
                    v-if="lavaJato.servicos.length"
                    class="mt-3 divide-y divide-[#bfc8c9] rounded-2xl border border-[#bfc8c9] bg-white px-4"
                >
                    <!-- sua vez: o li com v-for -->
                    <li
                        v-for="servico in lavaJato.servicos"
                        :key="servico.id"
                        class="flex justify-between py-3"
                    >
                        <span class="font-medium">{{ servico.nome }}</span>
                        <span class="shrink-0 font-semibold text-[#004349]">{{
                            formatarPreco(servico.preco)
                        }}</span>
                    </li>
                </ul>
                <p v-else class="mt-2 text-[#3f484a]">
                    Nenhum serviço cadastrado.
                </p>

                <!-- Fica sempre visível no rodapé -->
                <div class="sticky bottom-0 bg-[#f8fafa] py-4">
                    <Link
                        :href="`/lava-jatos/${lavaJato.id}/pedir-horario`"
                        class="flex h-12 items-center justify-center rounded-xl bg-[#004349] font-semibold text-white"
                    >
                        Pedir horário
                    </Link>
                </div>
            </div>
        </main>
    </div>
</template>
