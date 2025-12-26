<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { route } from '../../../../vendor/tightenco/ziggy/dist/index.esm';
import { type BreadcrumbItem } from '@/types';

defineProps<{
    breadcrumbs?: Array<BreadcrumbItem>;
}>();
</script>

<template>
    <Head title="Dashboard Administrador" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-10 p-6">

            <!-- TÍTULO -->
            <div class="flex items-center justify-between">
                <h1 class="text-3xl font-bold">Panel de Administración</h1>
            </div>

            <!-- GRID DE CARDS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- Productos -->
                <Link :href="route('admin.productos.index')">
                    <Card class="bg-white shadow-md hover:shadow-xl transition cursor-pointer">
                        <CardContent class="p-6">
                            <div class="flex items-center gap-4">
                                <div class="p-3 bg-[#D4AF37] rounded-lg">
                                    <i class="fas fa-box text-2xl text-black"></i>
                                </div>

                                <div>
                                    <h3 class="text-lg font-semibold">Productos</h3>
                                    <p class="text-sm text-gray-500">Gestionar productos</p>
                                </div>
                            </div>

                            <div class="mt-4 text-right">
                                <span class="text-sm text-[#D4AF37] font-semibold">Ver todos →</span>
                            </div>
                        </CardContent>
                    </Card>
                </Link>

                <!-- Categorías -->
                <Link :href="route('admin.categorias.index')">
                    <Card class="bg-white shadow-md hover:shadow-xl transition cursor-pointer">
                        <CardContent class="p-6">
                            <div class="flex items-center gap-4">
                                <div class="p-3 bg-[#D4AF37] rounded-lg">
                                    <i class="fas fa-tags text-2xl text-black"></i>
                                </div>

                                <div>
                                    <h3 class="text-lg font-semibold">Categorías</h3>
                                    <p class="text-sm text-gray-500">Gestionar categorías</p>
                                </div>
                            </div>

                            <div class="mt-4 text-right">
                                <span class="text-sm text-[#D4AF37] font-semibold">Ver todas →</span>
                            </div>
                        </CardContent>
                    </Card>
                </Link>

                <!-- Empresa -->
                <Link :href="route('admin.empresas.index')">
                    <Card class="bg-white shadow-md hover:shadow-xl transition cursor-pointer">
                        <CardContent class="p-6">
                            <div class="flex items-center gap-4">
                                <div class="p-3 bg-[#D4AF37] rounded-lg">
                                    <i class="fas fa-building text-2xl text-black"></i>
                                </div>

                                <div>
                                    <h3 class="text-lg font-semibold">Empresa</h3>
                                    <p class="text-sm text-gray-500">Gestionar empresa</p>
                                </div>
                            </div>

                            <div class="mt-4 text-right">
                                <span class="text-sm text-[#D4AF37] font-semibold">Ver todas →</span>
                            </div>
                        </CardContent>
                    </Card>
                </Link>

            </div>

            <!-- SECCIÓN DE INFORMACIÓN -->
            <Card class="bg-white shadow-sm">
                <CardContent class="p-6">
                    <h2 class="text-xl font-semibold mb-3">Bienvenido al Panel de Administración</h2>
                    <p class="text-gray-600">
                        Desde aquí puedes gestionar todos los productos y categorías del sistema.
                        Usa el menú lateral para navegar entre las diferentes secciones.
                    </p>
                </CardContent>
            </Card>

        </div>
    </AppLayout>
</template>
