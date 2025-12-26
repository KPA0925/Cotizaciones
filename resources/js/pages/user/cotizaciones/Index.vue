<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { route } from '../../../../../vendor/tightenco/ziggy/dist/index.esm';

/* =========================
  PROPS
========================= */
const props = defineProps<{
    cotizaciones: {
        data: Array<{
            id: number;
            estado: string;
            numero_cotizacion: string;
            nombre_cliente: string;
            telefono_cliente: string;
            created_at: string;
            detalles_count?: number;
        }>;
    };
    filters?: {
        cliente?: string;
        mes?: string;
        estado?: string | null;
        fecha_inicio?: string;
        fecha_fin?: string;
    };
}>();

/* =========================
  BREADCRUMBS
========================= */
const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: route('dashboard') },
    { title: 'Cotizaciones', href: route('cotizaciones.index') },
];

/* =========================
  FILTROS
========================= */
const filtros = ref({
    cliente: props.filters?.cliente ?? '',
    mes: props.filters?.mes ?? '',
    estado: props.filters?.estado ?? null,
    fecha_inicio: props.filters?.fecha_inicio ?? '',
    fecha_fin: props.filters?.fecha_fin ?? '',
});

function buscar() {
    router.get(route('cotizaciones.index'), filtros.value, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
}

function limpiar() {
    filtros.value = {
        cliente: '',
        mes: '',
        estado: null,
        fecha_inicio: '',
        fecha_fin: '',
    };
    buscar();
}

/* =========================
  URL DE EXPORTACIÓN
========================= */
const exportUrl = computed(() => {
    const params = new URLSearchParams({
        module: 'cotizaciones',
    });

    // Agregar solo los filtros que tienen valor
    if (filtros.value.cliente) params.append('cliente', filtros.value.cliente);
    if (filtros.value.mes) params.append('mes', filtros.value.mes);
    if (filtros.value.estado) params.append('estado', filtros.value.estado);
    if (filtros.value.fecha_inicio)
        params.append('fecha_inicio', filtros.value.fecha_inicio);
    if (filtros.value.fecha_fin)
        params.append('fecha_fin', filtros.value.fecha_fin);

    return route('export.excel') + '?' + params.toString();
});

/* =========================
  HELPERS ESTADO
========================= */
function estadoLabel(estado: string) {
    switch (estado) {
        case 'terminada':
            return 'Terminada';
        case 'pendiente':
            return 'Pendiente';
        case 'nunca_se_hizo':
            return 'Nunca se hizo';
        default:
            return 'Pendiente';
    }
}

function estadoClases(estado: string) {
    switch (estado) {
        case 'terminada':
            return 'bg-green-100 text-green-700 border-green-300';
        case 'pendiente':
            return 'bg-yellow-100 text-yellow-700 border-yellow-300';
        case 'nunca_se_hizo':
            return 'bg-red-100 text-red-700 border-red-300';
        default:
            return 'bg-yellow-100 text-yellow-700 border-yellow-300';
    }
}

function estadoIcono(estado: string) {
    switch (estado) {
        case 'terminada':
            return '✅';
        case 'pendiente':
            return '⏳';
        case 'nunca_se_hizo':
            return '❌';
        default:
            return '⏳';
    }
}

/* =========================
  MÉTODOS
========================= */
function cambiarEstado(id: number, nuevoEstado: string) {
    router.post(
        route('cotizaciones.cambiar-estado', id),
        { estado: nuevoEstado },
        { preserveScroll: true },
    );
}
</script>

<template>
    <Head title="Mis Cotizaciones" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6 p-6">
            <!-- HEADER -->
            <div
                class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
            >
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        Mis Cotizaciones
                    </h1>
                    <p class="mt-1 text-sm text-gray-500">
                        Gestiona todas tus cotizaciones de Lujo y Estilo
                        Persianas
                    </p>
                </div>

                <div class="flex gap-2">
                    <!-- BOTÓN NUEVA COTIZACIÓN -->
                    <Link :href="route('cotizaciones.create')">
                        <Button class="w-full sm:w-auto">
                            ✨ Nueva Cotización
                        </Button>
                    </Link>
                </div>
            </div>

            <!-- FILTROS -->
            <Card>
                <CardContent class="space-y-4 p-6">
                    <h2 class="text-lg font-semibold text-gray-800">
                        🔍 Filtros de búsqueda
                    </h2>

                    <div class="grid gap-4 md:grid-cols-5">
                        <div>
                            <label class="text-sm font-medium">Cliente</label>
                            <input
                                v-model="filtros.cliente"
                                type="text"
                                placeholder="Nombre del cliente"
                                class="mt-1 w-full rounded border px-3 py-2"
                            />
                        </div>

                        <div>
                            <label class="text-sm font-medium">Mes</label>
                            <input
                                v-model="filtros.mes"
                                type="month"
                                class="mt-1 w-full rounded border px-3 py-2"
                            />
                        </div>

                        <div>
                            <label class="text-sm font-medium">Estado</label>
                            <select
                                v-model="filtros.estado"
                                class="mt-1 w-full rounded border px-3 py-2"
                            >
                                <option :value="null">Todos los estados</option>
                                <option value="pendiente">Pendiente</option>
                                <option value="terminada">Terminada</option>
                                <option value="nunca_se_hizo">
                                    Nunca se hizo
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="text-sm font-medium"
                                >Fecha inicio</label
                            >
                            <input
                                v-model="filtros.fecha_inicio"
                                type="date"
                                class="mt-1 w-full rounded border px-3 py-2"
                            />
                        </div>

                        <div>
                            <label class="text-sm font-medium">Fecha fin</label>
                            <input
                                v-model="filtros.fecha_fin"
                                type="date"
                                class="mt-1 w-full rounded border px-3 py-2"
                            />
                        </div>
                    </div>

                    <div class="flex justify-end gap-2">
                        <Button variant="outline" @click="buscar">
                            🔍 Buscar
                        </Button>

                        <Button variant="destructive" @click="limpiar">
                            🧹 Limpiar
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- LISTADO -->
            <div v-if="cotizaciones.data.length" class="grid gap-4">
                <Card
                    v-for="c in cotizaciones.data"
                    :key="c.id"
                    class="transition-shadow hover:shadow-md"
                >
                    <CardContent class="p-6">
                        <div class="mb-4 flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full border px-3 py-1 text-xs font-semibold"
                                        :class="estadoClases(c.estado)"
                                    >
                                        {{ estadoIcono(c.estado) }}
                                        {{ estadoLabel(c.estado) }}
                                    </span>
                                    <span class="text-sm text-gray-500">
                                        #{{ c.numero_cotizacion }}
                                    </span>
                                </div>

                                <h3
                                    class="mt-2 text-xl font-bold text-gray-900"
                                >
                                    {{ c.nombre_cliente }}
                                </h3>

                                <div
                                    class="mt-1 flex flex-wrap items-center gap-3 text-sm text-gray-500"
                                >
                                    <span v-if="c.telefono_cliente">
                                        📱 {{ c.telefono_cliente }}
                                    </span>
                                    <span>
                                        📅
                                        {{
                                            new Date(
                                                c.created_at,
                                            ).toLocaleDateString('es-CO', {
                                                day: 'numeric',
                                                month: 'short',
                                                year: 'numeric',
                                            })
                                        }}
                                    </span>
                                    <span v-if="c.detalles_count">
                                        📦 {{ c.detalles_count }} producto(s)
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <Link :href="route('cotizaciones.show', c.id)">
                                <Button variant="outline" size="sm"
                                    >👁️ Ver</Button
                                >
                            </Link>

                            <Link :href="route('cotizaciones.edit', c.id)">
                                <Button variant="outline" size="sm"
                                    >✏️ Editar</Button
                                >
                            </Link>

                            <a
                                :href="
                                    route('export.excel') +
                                    '?cotizacion=' +
                                    c.id
                                "
                                target="_blank"
                            >
                                <Button
                                    variant="outline"
                                    size="sm"
                                    class="text-green-600 hover:bg-green-50"
                                >
                                    📊 Excel
                                </Button>
                            </a>

                            <div
                                class="flex items-center gap-2 rounded-md border p-1"
                            >
                                <span class="px-2 text-xs">Estado:</span>

                                <button
                                    @click="cambiarEstado(c.id, 'pendiente')"
                                    class="rounded px-3 py-1 text-xs"
                                    :class="
                                        c.estado === 'pendiente'
                                            ? 'bg-yellow-100 text-yellow-700'
                                            : 'bg-gray-50 hover:bg-yellow-50'
                                    "
                                >
                                    ⏳
                                </button>

                                <button
                                    @click="cambiarEstado(c.id, 'terminada')"
                                    class="rounded px-3 py-1 text-xs"
                                    :class="
                                        c.estado === 'terminada'
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-gray-50 hover:bg-green-50'
                                    "
                                >
                                    ✅
                                </button>

                                <button
                                    @click="
                                        cambiarEstado(c.id, 'nunca_se_hizo')
                                    "
                                    class="rounded px-3 py-1 text-xs"
                                    :class="
                                        c.estado === 'nunca_se_hizo'
                                            ? 'bg-red-100 text-red-700'
                                            : 'bg-gray-50 hover:bg-red-50'
                                    "
                                >
                                    ❌
                                </button>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- EMPTY -->
            <Card v-else class="border-dashed">
                <CardContent class="p-12 text-center">
                    <div class="mb-4 text-6xl">📋</div>
                    <h3 class="text-xl font-semibold">
                        No tienes cotizaciones aún
                    </h3>
                    <p class="mb-6 text-gray-500">
                        Comienza creando tu primera cotización para Lujo y
                        Estilo Persianas
                    </p>
                    <Link :href="route('cotizaciones.create')">
                        <Button> ✨ Crear mi primera cotización </Button>
                    </Link>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
