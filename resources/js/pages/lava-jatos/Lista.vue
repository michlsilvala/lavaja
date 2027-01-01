<script setup lang="ts">
// Essa página exibe a lista de Lava Jatos disponíveis para agendamento
// Essa linha importa os componentes necessários do Inertia.js e dos ícones Lucide para serem usados na página
import { Head, Link } from '@inertiajs/vue3';
import { Car, ChevronRight, MapPin } from '@lucide/vue';
// Define as propriedades esperadas pelo componente, incluindo a lista de Lava Jatos disponíveis
defineProps<{
    lavaJatos: {
        id: number;
        nome: string;
        endereco: string;
        fotos: { id: number; caminho: string }[];
    }[];
}>();
</script>

<!-- Essa linha vai exibir a lista de Lava Jatos -->
<template>
    <Head title="Lava-jatos" />

    <div class="min-h-screen bg-[#f8fafa] text-[#191c1d]">
        <header class="bg-[#004349] text-white">
            <div class="mx-auto max-w-5xl px-4 py-7">
                <div class="flex items-center justify-between">
                    <div
                        class="flex items-center gap-2 text-[1.3rem] font-semibold"
                    >
                        <Car class="size-7 text-[#fcc019]" />
                        LavaJá
                    </div>

                    <!-- Essa linha vai exibir o local do Lava Jato -->
                    <span
                        class="flex items-center gap-1 rounded-full bg-[#fcc019] px-2 py-1 text-[0.8rem] font-extrabold tracking-[0.07em] text-[#251a00]"
                    >
                        <MapPin class="size-4" />
                        Bodocó-PE
                    </span>
                </div>

                <h1 class="mt-2 text-[1.9rem] font-semibold">
                    Escolha um lava-jato
                </h1>
                <p class="mt-1 text-[1rem] font-medium text-[#ccddde]">
                    Peça seu horário para hoje direto pelo celular, sem login.
                </p>
            </div>
        </header>

        <main class="mx-auto max-w-5xl p-4">
            <ul class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                <li
                    v-for="lavaJato in lavaJatos"
                    :key="lavaJato.id"
                    class="overflow-hidden rounded-2xl border border-[#bfc8c9] bg-white"
                >
                    <Link :href="`/lava-jatos/${lavaJato.id}`" class="block">
                        <!-- Mostra a primeira foto; sem foto, mostra o carrinho -->
                        <img
                            v-if="lavaJato.fotos.length"
                            :src="`/${lavaJato.fotos[0].caminho}`"
                            :alt="`Foto do ${lavaJato.nome}`"
                            class="h-40 w-full object-cover"
                        />
                        <div
                            v-else
                            class="flex h-40 items-center justify-center bg-[#ccddde]"
                        >
                            <Car class="size-12 text-[#004349]" />
                        </div>

                        <div
                            class="flex items-center justify-between gap-3 p-4"
                        >
                            <div class="min-w-0">
                                <h2 class="text-lg font-semibold">
                                    {{ lavaJato.nome }}
                                </h2>
                                <p
                                    class="mt-1 flex gap-1 text-sm text-[#3f484a]"
                                >
                                    <MapPin
                                        class="size-5 shrink-0 text-[#004349]"
                                    />
                                    {{ lavaJato.endereco }}
                                </p>
                            </div>
                            <ChevronRight
                                class="size-6 shrink-0 text-[#004349]"
                            />
                        </div>
                    </Link>
                </li>
            </ul>
        </main>
    </div>
</template>
