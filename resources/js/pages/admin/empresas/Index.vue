<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router } from '@inertiajs/vue3';
import { route } from '../../../../../vendor/tightenco/ziggy/dist/index.esm';

defineProps<{
    empresas: any;
    breadcrumbs?: Array<BreadcrumbItem>;
}>();
</script>

<template>
    <Head title="Empresas" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-10 p-6">
            <!-- TÍTULO + BOTÓN CREAR -->
            <div class="flex items-center justify-between">
                <h1 class="text-3xl font-bold">Información de Empresas</h1>

                <Link :href="route('admin.empresas.create')">
                    <Button class="bg-[#D4AF37] text-black hover:bg-[#c19e32]">
                        + Crear Empresa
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
                                        Logo
                                    </th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                    >
                                        Título Principal
                                    </th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                    >
                                        NIT
                                    </th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                    >
                                        Teléfono
                                    </th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                    >
                                        Correo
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
                                    v-for="empresa in empresas.data"
                                    :key="empresa.id"
                                >
                                    <td class="px-4 py-3">
                                        <img 
                                            v-if="empresa.logo_empresa"
                                            :src="`/storage/${empresa.logo_empresa}`" 
                                            alt="Logo"
                                            class="h-12 w-12 object-contain"
                                        >
                                        <span v-else class="text-gray-400 text-xs">Sin logo</span>
                                    </td>

                                    <td class="px-4 py-3 font-medium">
                                        {{ empresa.titulo_principal }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ empresa.nit_empresa || '-' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ empresa.numero_empresa || '-' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ empresa.correo_empresa || '-' }}
                                    </td>

                                    <td class="px-4 py-3 text-right">
                                        <Link
                                            :href="
                                                route(
                                                    'admin.empresas.edit',
                                                    empresa.id,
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
                                                        'admin.empresas.destroy',
                                                        empresa.id,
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
                            v-if="empresas.prev_page_url"
                            :href="empresas.prev_page_url"
                            class="rounded border px-3 py-1 text-sm text-gray-700 hover:bg-gray-100"
                        >
                            ← Anterior
                        </Link>

                        <Link
                            v-if="empresas.next_page_url"
                            :href="empresas.next_page_url"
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