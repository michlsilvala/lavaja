<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, Car, Map } from '@lucide/vue';
import { computed } from 'vue';

const props = defineProps<{
    lavaJato: {
        nome: string;
        endereco: string;
        latitude: string;
        longitude: string;
        fotos: { id: number; caminho: string }[];
    };
}>();

// Monta o link do Google Maps com a localização
const mapa = computed(
    () =>
        `https://www.google.com/maps/search/?api=1&query=${props.lavaJato.latitude},${props.lavaJato.longitude}`,
);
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
            <!-- Foto -->
            <img
                v-if="lavaJato.fotos.length"
                :src="`/${lavaJato.fotos[0].caminho}`"
                :alt="`Foto do ${lavaJato.nome}`"
                class="h-56 w-full object-cover md:h-80"
            />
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
            </div>
        </main>
    </div>
</template>
