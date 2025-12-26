<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { route } from '../../../../../vendor/tightenco/ziggy/dist/index.esm';

/* ================= PROPS ================= */
interface Categoria {
    id: number;
    nombre: string;
    opciones: Array<{ id: number; nombre: string }>;
}

interface ProductoCategoria {
    id: number;
    pivot: {
        orden: number;
        es_requerida: boolean;
    };
    opciones: Array<{ id: number }>;
}

interface Producto {
    id: number;
    nombre: string;
    descripcion: string | null;
    imagen: string | null;
    activo: boolean;
    categorias: ProductoCategoria[];
}

const props = defineProps<{
    producto: Producto;
    categorias: Categoria[];
    breadcrumbs?: BreadcrumbItem[];
}>();

/* ================= FORM ================= */
const form = useForm({
    _method: 'PUT',
    nombre: props.producto.nombre,
    descripcion: props.producto.descripcion ?? '',
    imagen: null as File | null,
    activo: props.producto.activo,
    categorias: props.producto.categorias.map((cat) => ({
        id: cat.id,
        orden: cat.pivot.orden,
        es_requerida: cat.pivot.es_requerida,
        opciones: cat.opciones?.map((o) => o.id) ?? [],
    })),
});

/* ================= HELPERS ================= */
const getCategoriaForm = (id: number) =>
    form.categorias.find((c) => c.id === id);

const toggleCategoria = (categoriaId: number) => {
    const index = form.categorias.findIndex((c) => c.id === categoriaId);

    if (index >= 0) {
        form.categorias.splice(index, 1);
    } else {
        form.categorias.push({
            id: categoriaId,
            orden: form.categorias.length,
            es_requerida: false,
            opciones: [],
        });
    }
};

const onFileChange = (e: Event) => {
    const target = e.target as HTMLInputElement;
    if (target.files && target.files.length > 0) {
        form.imagen = target.files[0];
    }
};

/* ================= SUBMIT ================= */
const submit = () => {
    const opciones: Array<{
        categoria_id: number;
        opcion_categoria_id: number;
    }> = [];

    form.categorias.forEach((categoria) => {
        categoria.opciones.forEach((opcionId) => {
            opciones.push({
                categoria_id: categoria.id,
                opcion_categoria_id: opcionId,
            });
        });
    });

    form.transform((data) => ({
        ...data,
        opciones,
    })).post(route('admin.productos.update', props.producto.id), {
        forceFormData: true,
        onSuccess: () => {
            form.reset('imagen');
        },
    });
};
</script>

<template>
    <Head title="Editar Producto" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-10 p-6">
            <!-- HEADER -->
            <div class="flex items-center justify-between">
                <h1 class="text-3xl font-bold">Editar Producto</h1>

                <Link :href="route('admin.productos.index')">
                    <Button class="bg-gray-200 text-black hover:bg-gray-300">
                        Volver
                    </Button>
                </Link>
            </div>

            <Card class="bg-white shadow-sm">
                <CardContent class="p-6">
                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- NOMBRE -->
                        <div>
                            <Label>Nombre</Label>
                            <Input v-model="form.nombre" />
                        </div>

                        <!-- DESCRIPCIÓN -->
                        <div>
                            <Label>Descripción</Label>
                            <textarea
                                v-model="form.descripcion"
                                rows="3"
                                class="w-full rounded border p-2"
                            />
                        </div>

                        <!-- IMAGEN -->
                        <div>
                            <Label>Imagen</Label>
                            <input type="file" @change="onFileChange" />

                            <div v-if="producto.imagen" class="mt-2">
                                <img
                                    :src="`/storage/${producto.imagen}`"
                                    class="h-24 rounded border"
                                />
                            </div>
                        </div>

                        <!-- ACTIVO -->
                        <div class="flex items-center gap-2">
                            <input type="checkbox" v-model="form.activo" />
                            <Label>Activo</Label>
                        </div>

                        <!-- CATEGORÍAS -->
                        <div class="rounded-xl border p-4">
                            <h2 class="mb-4 text-lg font-semibold">
                                Categorías del Producto
                            </h2>

                            <div
                                v-for="categoria in categorias"
                                :key="categoria.id"
                                class="mb-4 rounded-lg border p-4"
                            >
                                <div class="flex items-center gap-2">
                                    <input
                                        type="checkbox"
                                        :checked="
                                            !!getCategoriaForm(categoria.id)
                                        "
                                        @change="toggleCategoria(categoria.id)"
                                    />
                                    <span class="font-medium">
                                        {{ categoria.nombre }}
                                    </span>
                                </div>

                                <!-- CONFIG + OPCIONES -->
                                <div
                                    v-if="getCategoriaForm(categoria.id)"
                                    class="mt-4 space-y-4"
                                >
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <Label>Orden</Label>
                                            <Input
                                                type="number"
                                                min="0"
                                                v-model="
                                                    getCategoriaForm(
                                                        categoria.id,
                                                    )!.orden
                                                "
                                            />
                                        </div>

                                        <div class="flex items-center gap-2">
                                            <input
                                                type="checkbox"
                                                v-model="
                                                    getCategoriaForm(
                                                        categoria.id,
                                                    )!.es_requerida
                                                "
                                            />
                                            <Label>Requerida</Label>
                                        </div>
                                    </div>

                                    <!-- OPCIONES -->
                                    <div>
                                        <Label class="mb-2 block">
                                            Opciones disponibles
                                        </Label>

                                        <div
                                            class="grid grid-cols-2 gap-2 md:grid-cols-3"
                                        >
                                            <label
                                                v-for="opcion in categoria.opciones"
                                                :key="opcion.id"
                                                class="flex items-center gap-2 rounded border p-2"
                                            >
                                                <input
                                                    type="checkbox"
                                                    :value="opcion.id"
                                                    v-model="
                                                        getCategoriaForm(
                                                            categoria.id,
                                                        )!.opciones
                                                    "
                                                />
                                                {{ opcion.nombre }}
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- GUARDAR -->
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
