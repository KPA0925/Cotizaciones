<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Card, CardContent } from '@/components/ui/card';
import { route } from '../../../../vendor/tightenco/ziggy/dist/index.esm';
import type { BreadcrumbItem } from '@/types';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: route('dashboard'),
    },
];
</script>

<template>
    <Head title="Dashboard Usuario" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-10 p-6">

            <!-- TÍTULO -->
            <h1 class="text-3xl font-bold">Panel de Cotizaciones</h1>

            <!-- GRID -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- NUEVA -->
                <Link :href="route('cotizaciones.create')">
                    <Card class="bg-white shadow-md hover:shadow-xl transition">
                        <CardContent class="p-6">
                            <h3 class="text-lg font-semibold">
                                Nueva Cotización
                            </h3>
                            <p class="text-sm text-gray-500">
                                Crear una nueva cotización
                            </p>
                        </CardContent>
                    </Card>
                </Link>

                <!-- LISTADO -->
                <Link :href="route('cotizaciones.index')">
                    <Card class="bg-white shadow-md hover:shadow-xl transition">
                        <CardContent class="p-6">
                            <h3 class="text-lg font-semibold">
                                Mis Cotizaciones
                            </h3>
                            <p class="text-sm text-gray-500">
                                Ver cotizaciones creadas
                            </p>
                        </CardContent>
                    </Card>
                </Link>

            </div>

            <!-- INFO -->
            <Card>
                <CardContent class="p-6">
                    <p class="text-gray-600">
                        Desde aquí puedes crear y gestionar tus cotizaciones.
                    </p>
                </CardContent>
            </Card>

        </div>
    </AppLayout>
</template>
