<template>
    <div
        class="grid grid-cols-12 items-center gap-3 rounded-lg border bg-white p-3 shadow-sm"
    >
        <!-- Nombre -->
        <div class="col-span-6">
            <input
                type="text"
                v-model="opcion.nombre"
                class="w-full rounded-md border px-3 py-2"
                placeholder="Nombre de la opción"
                required
            />
        </div>

        <!-- Orden -->
        <div class="col-span-2">
            <input
                type="number"
                v-model="opcion.orden"
                class="w-full rounded-md border px-3 py-2"
                required
            />
        </div>

        <!-- Activo toggle -->
        <div class="col-span-2 flex justify-center">
            <Toggle v-model="opcion.activo" />
        </div>

        <!-- Eliminar -->
        <div class="col-span-2 flex justify-end">
            <button
                type="button"
                class="text-red-600 hover:text-red-800"
                @click="$emit('remove')"
            >
                ✖
            </button>
        </div>
    </div>
</template>

<script setup>
import Toggle from '@/components/ui/Toggle.vue';

defineProps({
    opcion: Object,
});

defineEmits(['remove']);
</script>
