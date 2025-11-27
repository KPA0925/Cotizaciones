<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const name = page.props.name;

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="relative grid h-dvh flex-col items-center justify-center px-8 sm:px-0 lg:max-w-none lg:grid-cols-2 lg:px-0 bg-gray-200"
    >
        <div class="relative hidden h-full flex-col p-10 text-white lg:flex">
            <div
                class="absolute inset-0 bg-cover bg-center"
                style="background-image: url('/img/foto-login.webp')"
            ></div>

            <div class="absolute inset-0 bg-black/20"></div>

            <div class="relative z-20 mt-auto text-white drop-shadow-lg">
                <h2 class="text-2xl font-bold tracking-tight text-black">
                    Lujo y Estilo Persianas
                </h2>
                <p class="text-sm text-black mt-1">
                    Velo - Onda Serena
                </p>
            </div>
        </div>

        <div class="flex items-center justify-center lg:p-8">

            <div
                class="mx-auto w-full sm:w-[380px] rounded-2xl border bg-white p-8 shadow-[0_10px_40px_rgba(0,0,0,0.2)] relative overflow-hidden"
                style="border-color: #0F0F0F"
            >
                <div class="absolute top-0 left-0 right-0 h-1"></div>

                <div class="flex flex-col space-y-2 text-center mb-6">
                    <h1
                        class="text-2xl font-bold tracking-tight text-[#0F0F0F]"
                        v-if="title"
                    >
                        {{ title }}
                    </h1>
                    <p
                        class="text-sm text-gray-600"
                        v-if="description"
                    >
                        {{ description }}
                    </p>
                </div>

                <slot />
            </div>

        </div>
    </div>
</template>
