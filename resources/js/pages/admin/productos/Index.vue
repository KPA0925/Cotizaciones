<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';
import { Head, Link, router } from '@inertiajs/vue3';
import { route } from '../../../../../vendor/tightenco/ziggy/dist/index.esm';

defineProps<{
    productos: any;
    breadcrumbs?: BreadcrumbItem[];
}>();

const destroy = (id: number) => {
    if (confirm('¿Seguro que deseas eliminar este producto?')) {
        router.delete(route('admin.productos.destroy', id));
    }
};
</script>

<template>
    <Head title="Productos" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-10 p-6">
            <!-- TÍTULO + BOTÓN CREAR -->
            <div class="flex items-center justify-between">
                <h1 class="text-3xl font-bold">Productos</h1>

                <Link :href="route('admin.productos.create')">
                    <Button class="bg-[#D4AF37] text-black hover:bg-[#c19e32]">
                        + Crear Producto
                    </Button>
                </Link>
            </div>

            <!-- LISTADO -->
            <Card class="bg-white shadow-sm">
                <CardContent class="p-6">
                    <!-- Tabla -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500"
                                    >
                                        Producto
                                    </th>

                                    <th
                                        class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500"
                                    >
                                        Categorías
                                    </th>

                                    <th
                                        class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500"
                                    >
                                        Estado
                                    </th>

                                    <th
                                        class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500"
                                    >
                                        Acciones
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white">
                                <tr
                                    v-for="producto in productos.data"
                                    :key="producto.id"
                                >
                                    <!-- Producto -->
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <img
                                                v-if="producto.imagen"
                                                :src="`/storage/${producto.imagen}`"
                                                class="h-12 w-12 rounded object-cover"
                                            />

                                            <div>
                                                <p class="font-semibold">
                                                    {{ producto.nombre }}
                                                </p>
                                                <p
                                                    class="text-sm text-gray-500"
                                                >
                                                    {{
                                                        producto.descripcion ??
                                                        'Sin descripción'
                                                    }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Categorías -->
                                    <td class="px-4 py-3">
                                        <div class="flex flex-wrap gap-2">
                                            <span
                                                v-for="cat in producto.categorias"
                                                :key="cat.id"
                                                class="rounded-full bg-gray-100 px-2 py-1 text-xs"
                                            >
                                                {{ cat.nombre }}
                                            </span>

                                            <span
                                                v-if="
                                                    !producto.categorias ||
                                                    producto.categorias.length ===
                                                        0
                                                "
                                                class="text-sm text-gray-400"
                                            >
                                                Sin categorías
                                            </span>
                                        </div>
                                    </td>

                                    <!-- Estado -->
                                    <td class="px-4 py-3">
                                        <span
                                            class="rounded-full px-2 py-1 text-xs font-semibold"
                                            :class="
                                                producto.activo
                                                    ? 'bg-green-100 text-green-800'
                                                    : 'bg-red-100 text-red-800'
                                            "
                                        >
                                            {{
                                                producto.activo
                                                    ? 'Activo'
                                                    : 'Inactivo'
                                            }}
                                        </span>
                                    </td>

                                    <!-- Acciones -->
                                    <td class="px-4 py-3 text-right">
                                        <Link
                                            :href="
                                                route(
                                                    'admin.productos.edit',
                                                    producto.id,
                                                )
                                            "
                                        >
                                            <Button size="sm" class="mr-2">
                                                Editar
                                            </Button>
                                        </Link>

                                        <Button
                                            size="sm"
                                            variant="destructive"
                                            @click="destroy(producto.id)"
                                        >
                                            Eliminar
                                        </Button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- PAGINACIÓN -->
                    <div class="mt-6 flex justify-end gap-2">
                        <Link
                            v-if="productos.prev_page_url"
                            :href="productos.prev_page_url"
                            class="rounded border px-3 py-1 text-sm text-gray-700 hover:bg-gray-100"
                        >
                            ← Anterior
                        </Link>

                        <Link
                            v-if="productos.next_page_url"
                            :href="productos.next_page_url"
                            class="rounded border px-3 py-1 text-sm text-gray-700 hover:bg-gray-100"
                        >
                            Siguiente →
                        </Link>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
