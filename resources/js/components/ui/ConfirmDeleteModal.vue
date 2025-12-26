<script setup lang="ts">
import { Button } from '@/components/ui/button';

defineProps<{
    show: boolean;
    title?: string;
    message?: string;
    loading?: boolean;
}>();

const emit = defineEmits<{
    (e: 'confirm'): void;
    (e: 'cancel'): void;
}>();
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50"
    >
        <div
            class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl"
        >
            <h2 class="text-xl font-bold text-gray-900">
                {{ title ?? '¿Eliminar?' }}
            </h2>

            <p class="mt-2 text-sm text-gray-600">
                {{ message ?? 'Esta acción no se puede deshacer.' }}
            </p>

            <div class="mt-6 flex justify-end gap-3">
                <Button
                    variant="outline"
                    :disabled="loading"
                    @click="emit('cancel')"
                >
                    Cancelar
                </Button>

                <Button
                    variant="destructive"
                    :disabled="loading"
                    @click="emit('confirm')"
                >
                    {{ loading ? 'Eliminando...' : 'Sí, eliminar' }}
                </Button>
            </div>
        </div>
    </div>
</template>
