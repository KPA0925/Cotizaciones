<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router } from '@inertiajs/vue3';
import { route } from '../../../../../vendor/tightenco/ziggy/dist/index.esm';

defineProps<{
    categorias: any;
    breadcrumbs?: Array<BreadcrumbItem>;
}>();
</script>

<template>
    <Head title="Categorías" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-10 p-6">
            <!-- TÍTULO + BOTÓN CREAR -->
            <div class="flex items-center justify-between">
                <h1 class="text-3xl font-bold">Categorías</h1>

                <Link :href="route('admin.categorias.create')">
                    <Button class="bg-[#D4AF37] text-black hover:bg-[#c19e32]">
                        + Crear Categoría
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
                                        class="px-4 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                    >
                                        Nombre
                                    </th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                    >
                                        Tipo
                                    </th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                    >
                                        Opciones
                                    </th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                    >
                                        Estado
                                    </th>
                                    <th
                                        class="px-4 py-3 text-right text-xs font-medium tracking-wider text-gray-500 uppercase"
                                    >
                                        Acciones
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white">
                                <tr
                                    v-for="categoria in categorias.data"
                                    :key="categoria.id"
                                >
                                    <td class="px-4 py-3">
                                        {{ categoria.nombre }}
                                    </td>

                                    <td class="px-4 py-3 capitalize">
                                        <span
                                            class="rounded-full px-2 py-1 text-xs font-semibold"
                                            :class="
                                                categoria.tipo === 'simple'
                                                    ? 'bg-blue-100 text-blue-800'
                                                    : 'bg-purple-100 text-purple-800'
                                            "
                                        >
                                            {{ categoria.tipo }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ categoria.opciones.length }} opciones
                                    </td>

                                    <td class="px-4 py-3">
                                        <span
                                            class="rounded-full px-2 py-1 text-xs font-semibold"
                                            :class="
                                                categoria.activo
                                                    ? 'bg-green-100 text-green-800'
                                                    : 'bg-red-100 text-red-800'
                                            "
                                        >
                                            {{
                                                categoria.activo
                                                    ? 'Activo'
                                                    : 'Inactivo'
                                            }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3 text-right">
                                        <Link
                                            :href="
                                                route(
                                                    'admin.categorias.edit',
                                                    categoria.id,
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
                                            @click="
                                                router.delete(
                                                    route(
                                                        'admin.categorias.destroy',
                                                        categoria.id,
                                                    ),
                                                )
                                            "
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
                            v-if="categorias.prev_page_url"
                            :href="categorias.prev_page_url"
                            class="rounded border px-3 py-1 text-sm text-gray-700 hover:bg-gray-100"
                        >
                            ← Anterior
                        </Link>

                        <Link
                            v-if="categorias.next_page_url"
                            :href="categorias.next_page_url"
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
