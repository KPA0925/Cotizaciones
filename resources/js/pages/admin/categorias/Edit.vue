<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { route } from '../../../../../vendor/tightenco/ziggy/dist/index.esm';

const props = defineProps<{
    breadcrumbs?: Array<BreadcrumbItem>;
    categoria: {
        id?: number;
        nombre: string;
        descripcion: string | null;
        tipo: string;
        activo: boolean;
        opciones: Array<{
            id?: number;
            nombre: string;
            orden: number;
            activo: boolean;
        }>;
    };
}>();

// FORMULARIO
const form = useForm({
    nombre: props.categoria.nombre,
    descripcion: props.categoria.descripcion,
    tipo: props.categoria.tipo,
    activo: props.categoria.activo,

    // Clonar opciones para NO afectar props
    opciones: props.categoria.opciones.map((op) => ({
        id: op.id,
        nombre: op.nombre,
        orden: op.orden,
        activo: op.activo,
    })),
});

// AGREGAR OPCIÓN
const addOption = () => {
    form.opciones.push({
        id: undefined,
        nombre: '',
        orden: form.opciones.length,
        activo: true,
    });
};

// REMOVER OPCIÓN
const removeOption = (index: number) => {
    form.opciones.splice(index, 1);
};

// ENVIAR
const submit = () => {
    form.put(route('admin.categorias.update', props.categoria.id));
};
</script>

<template>
    <Head title="Editar Categoría" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-10 p-6">
            <!-- TÍTULO -->
            <div class="flex items-center justify-between">
                <h1 class="text-3xl font-bold">Editar Categoría</h1>

                <Link :href="route('admin.categorias.index')">
                    <Button class="bg-gray-200 text-black hover:bg-gray-300">
                        Volver
                    </Button>
                </Link>
            </div>

            <Card class="bg-white shadow-sm">
                <CardContent class="p-6">
                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- Nombre -->
                        <div>
                            <Label>Nombre</Label>
                            <Input v-model="form.nombre" />
                            <p
                                v-if="form.errors.nombre"
                                class="text-sm text-red-600"
                            >
                                {{ form.errors.nombre }}
                            </p>
                        </div>

                        <!-- Descripción -->
                        <div>
                            <Label>Descripción</Label>
                            <textarea
                                v-model="form.descripcion"
                                rows="3"
                                class="w-full rounded border p-2"
                            ></textarea>
                            <p
                                v-if="form.errors.descripcion"
                                class="text-sm text-red-600"
                            >
                                {{ form.errors.descripcion }}
                            </p>
                        </div>

                        <!-- Tipo -->
                        <div>
                            <Label>Tipo</Label>
                            <select
                                v-model="form.tipo"
                                class="w-full rounded border p-2"
                            >
                                <option value="simple">Simple</option>
                                <option value="multiple">Multiple</option>
                            </select>
                            <p
                                v-if="form.errors.tipo"
                                class="text-sm text-red-600"
                            >
                                {{ form.errors.tipo }}
                            </p>
                        </div>

                        <!-- Activo -->
                        <div class="flex items-center gap-3">
                            <Label>Activo</Label>
                            <input
                                type="checkbox"
                                v-model="form.activo"
                                class="h-4 w-4 rounded border-gray-300"
                            />
                        </div>

                        <!-- Opciones -->
                        <div class="rounded-xl border p-4">
                            <div class="mb-4 flex items-center justify-between">
                                <h2 class="text-lg font-semibold">Opciones</h2>

                                <Button
                                    type="button"
                                    class="bg-[#D4AF37] text-black hover:bg-[#c19e32]"
                                    @click="addOption"
                                >
                                    Agregar opción
                                </Button>
                            </div>

                            <div
                                v-if="form.opciones.length === 0"
                                class="text-gray-500"
                            >
                                No hay opciones agregadas.
                            </div>

                            <div
                                v-for="(op, index) in form.opciones"
                                :key="index"
                                class="mb-4 rounded-lg border bg-gray-50 p-4"
                            >
                                <div
                                    class="grid grid-cols-1 gap-4 md:grid-cols-2"
                                >
                                    <!-- Nombre opción -->
                                    <div>
                                        <Label>Nombre</Label>
                                        <Input v-model="op.nombre" />
                                        <p
                                            v-if="
                                                form.errors[
                                                    `opciones.${index}.nombre`
                                                ]
                                            "
                                            class="text-sm text-red-600"
                                        >
                                            {{
                                                form.errors[
                                                    `opciones.${index}.nombre`
                                                ]
                                            }}
                                        </p>
                                    </div>

                                    <!-- Orden -->
                                    <div>
                                        <Label>Orden</Label>
                                        <Input
                                            v-model="op.orden"
                                            type="number"
                                            min="0"
                                        />
                                        <p
                                            v-if="
                                                form.errors[
                                                    `opciones.${index}.orden`
                                                ]
                                            "
                                            class="text-sm text-red-600"
                                        >
                                            {{
                                                form.errors[
                                                    `opciones.${index}.orden`
                                                ]
                                            }}
                                        </p>
                                    </div>
                                </div>

                                <div
                                    class="mt-4 flex items-center justify-between"
                                >
                                    <!-- Activo opción -->
                                    <div class="flex items-center gap-2">
                                        <Label>Activo</Label>
                                        <input
                                            type="checkbox"
                                            v-model="op.activo"
                                            class="h-4 w-4"
                                        />
                                    </div>

                                    <Button
                                        variant="destructive"
                                        type="button"
                                        @click="removeOption(index)"
                                    >
                                        Eliminar
                                    </Button>
                                </div>
                            </div>
                        </div>

                        <!-- BOTÓN GUARDAR -->
                        <div class="flex justify-end">
                            <Button
                                type="submit"
                                :disabled="form.processing"
                                class="bg-[#D4AF37] text-black hover:bg-[#c19e32]"
                            >
                                Guardar Cambios
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
