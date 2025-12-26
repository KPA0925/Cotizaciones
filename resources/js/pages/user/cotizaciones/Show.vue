<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { route } from '../../../../../vendor/tightenco/ziggy/dist/index.esm';

/* =========================
  PROPS
========================= */
const props = defineProps<{
    cotizacion: {
        id: number;
        numero_cotizacion: string;
        estado: string;
        nombre_cliente: string;
        telefono_cliente: string;
        correo_cliente: string;
        direccion_cliente: string;
        observaciones_generales: string;
        created_at: string;
        updated_at: string;
        detalles: Array<{
            id: number;
            cantidad: number;
            ubicacion: string;
            medidas: {
                ancho: string;
                alto: string;
                unidad: string;
            } | null;
            observaciones: string;
            fotos: Array<{
                id: number;
                ruta: string;
                tipo: string;
            }>;
            producto: {
                nombre: string;
            };
            opciones_seleccionadas: Record<string, any> | null;
        }>;
    };
}>();

/* =========================
  BREADCRUMBS
========================= */
const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: route('dashboard') },
    { title: 'Cotizaciones', href: route('cotizaciones.index') },
    { title: `#${props.cotizacion.numero_cotizacion}`, href: null },
];

/* =========================
  HELPERS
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

function formatearFecha(fecha: string) {
    return new Date(fecha).toLocaleDateString('es-CO', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
}
</script>

<template>
    <Head :title="`Cotización #${cotizacion.numero_cotizacion}`" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6 p-6">
            <!-- HEADER -->
            <div
                class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between"
            >
                <div>
                    <div class="mb-2 flex flex-wrap items-center gap-3">
                        <h1 class="text-3xl font-bold text-gray-900">
                            Cotización #{{ cotizacion.numero_cotizacion }}
                        </h1>
                        <span
                            class="inline-flex items-center gap-1 rounded-full border px-4 py-1.5 text-sm font-semibold"
                            :class="estadoClases(cotizacion.estado)"
                        >
                            {{ estadoIcono(cotizacion.estado) }}
                            {{ estadoLabel(cotizacion.estado) }}
                        </span>
                    </div>
                    <div class="space-y-1 text-sm text-gray-500">
                        <p>
                            <span class="font-medium">Creada:</span>
                            {{ formatearFecha(cotizacion.created_at) }}
                        </p>
                        <p
                            v-if="
                                cotizacion.updated_at !== cotizacion.created_at
                            "
                        >
                            <span class="font-medium"
                                >Última actualización:</span
                            >
                            {{ formatearFecha(cotizacion.updated_at) }}
                        </p>
                    </div>
                </div>

                <div class="flex gap-2">
                    <Link :href="route('cotizaciones.index')">
                        <Button variant="outline"> ← Volver </Button>
                    </Link>

                    <Link :href="route('cotizaciones.edit', cotizacion.id)">
                        <Button> ✏️ Editar </Button>
                    </Link>
                </div>
            </div>

            <!-- DATOS DEL CLIENTE -->
            <Card>
                <CardContent class="p-6">
                    <h2 class="mb-4 flex items-center gap-2 text-xl font-bold">
                        <span>👤</span>
                        Información del Cliente
                    </h2>

                    <div class="grid gap-6 md:grid-cols-2">
                        <div class="space-y-1">
                            <p class="text-sm font-medium text-gray-500">
                                Nombre completo
                            </p>
                            <p class="text-lg font-semibold text-gray-900">
                                {{ cotizacion.nombre_cliente }}
                            </p>
                        </div>

                        <div
                            v-if="cotizacion.telefono_cliente"
                            class="space-y-1"
                        >
                            <p class="text-sm font-medium text-gray-500">
                                Teléfono
                            </p>
                            <a
                                :href="`tel:${cotizacion.telefono_cliente}`"
                                class="flex items-center gap-2 text-lg text-blue-600 hover:text-blue-700"
                            >
                                📱 {{ cotizacion.telefono_cliente }}
                            </a>
                        </div>

                        <div v-if="cotizacion.correo_cliente" class="space-y-1">
                            <p class="text-sm font-medium text-gray-500">
                                Correo electrónico
                            </p>
                            <a
                                :href="`mailto:${cotizacion.correo_cliente}`"
                                class="flex items-center gap-2 text-lg text-blue-600 hover:text-blue-700"
                            >
                                📧 {{ cotizacion.correo_cliente }}
                            </a>
                        </div>

                        <div
                            v-if="cotizacion.direccion_cliente"
                            class="space-y-1"
                        >
                            <p class="text-sm font-medium text-gray-500">
                                Dirección
                            </p>
                            <p class="text-lg text-gray-900">
                                📍 {{ cotizacion.direccion_cliente }}
                            </p>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- PRODUCTOS -->
            <div class="space-y-4">
                <h2 class="flex items-center gap-2 text-2xl font-bold">
                    <span>📦</span>
                    Productos Cotizados
                    <span class="text-sm font-normal text-gray-500"
                        >({{ cotizacion.detalles.length }})</span
                    >
                </h2>

                <Card
                    v-for="(detalle, index) in cotizacion.detalles"
                    :key="detalle.id"
                >
                    <CardContent class="p-6">
                        <!-- NOMBRE DEL PRODUCTO -->
                        <div
                            class="mb-6 flex items-start justify-between border-b pb-4"
                        >
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900">
                                    <span class="text-gray-400"
                                        >{{ index + 1 }}.</span
                                    >
                                    {{ detalle.producto.nombre }}
                                </h3>
                                <p class="mt-1 text-sm text-gray-500">
                                    Cantidad solicitada:
                                    <span class="font-semibold"
                                        >{{ detalle.cantidad }} unidad(es)</span
                                    >
                                </p>
                            </div>
                        </div>

                        <!-- INFORMACIÓN BÁSICA -->
                        <div
                            class="mb-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3"
                        >
                            <div v-if="detalle.ubicacion" class="space-y-1">
                                <p class="text-sm font-medium text-gray-500">
                                    📍 Ubicación
                                </p>
                                <p class="text-base font-medium text-gray-900">
                                    {{ detalle.ubicacion }}
                                </p>
                            </div>

                            <div
                                v-if="
                                    detalle.medidas?.ancho ||
                                    detalle.medidas?.alto
                                "
                                class="space-y-1"
                            >
                                <p class="text-sm font-medium text-gray-500">
                                    📏 Medidas
                                </p>
                                <p class="text-base font-medium text-gray-900">
                                    <span v-if="detalle.medidas.ancho"
                                        >Ancho: {{ detalle.medidas.ancho
                                        }}{{ detalle.medidas.unidad }}</span
                                    >
                                    <span
                                        v-if="
                                            detalle.medidas.ancho &&
                                            detalle.medidas.alto
                                        "
                                    >
                                        ×
                                    </span>
                                    <span v-if="detalle.medidas.alto"
                                        >Alto: {{ detalle.medidas.alto
                                        }}{{ detalle.medidas.unidad }}</span
                                    >
                                </p>
                            </div>
                        </div>

                        <!-- OPCIONES SELECCIONADAS -->
                        <div
                            v-if="
                                detalle.opciones_seleccionadas &&
                                Object.keys(detalle.opciones_seleccionadas)
                                    .length
                            "
                            class="mb-6"
                        >
                            <p class="mb-3 text-sm font-medium text-gray-500">
                                ⚙️ Opciones Seleccionadas
                            </p>
                            <div class="flex flex-wrap gap-2">
                                <span
                                    v-for="(
                                        valor, key
                                    ) in detalle.opciones_seleccionadas"
                                    :key="key"
                                    class="inline-flex items-center rounded-full bg-blue-50 px-4 py-1.5 text-sm font-medium text-blue-700"
                                >
                                    {{ key }}: {{ valor }}
                                </span>
                            </div>
                        </div>

                        <!-- FOTOS DEL ESPACIO -->
                        <div
                            v-if="detalle.fotos && detalle.fotos.length"
                            class="mb-6"
                        >
                            <p class="mb-3 text-sm font-medium text-gray-500">
                                📷 Fotos del Espacio ({{
                                    detalle.fotos.length
                                }})
                            </p>
                            <div
                                class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5"
                            >
                                <a
                                    v-for="(foto, imgIndex) in detalle.fotos"
                                    :key="foto.id"
                                    :href="`/storage/${foto.ruta}`"
                                    target="_blank"
                                    class="group relative h-32 w-full overflow-hidden rounded-lg border-2 border-gray-200 transition-all hover:border-blue-400 hover:shadow-lg"
                                >
                                    <img
                                        :src="`/storage/${foto.ruta}`"
                                        :alt="`Foto ${imgIndex + 1} del espacio`"
                                        class="h-full w-full object-cover transition-transform group-hover:scale-110"
                                        loading="lazy"
                                    />
                                    <div
                                        class="bg-opacity-0 group-hover:bg-opacity-40 absolute inset-0 flex items-center justify-center transition-all"
                                    >
                                        <div
                                            class="flex flex-col items-center gap-2 opacity-0 transition-opacity group-hover:opacity-100"
                                        >
                                            <svg
                                                class="h-8 w-8 text-white"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"
                                                />
                                            </svg>
                                            <span
                                                class="text-xs font-medium text-white"
                                                >Ver ampliada</span
                                            >
                                        </div>
                                    </div>
                                    <!-- Número de foto -->
                                    <div
                                        class="bg-opacity-70 absolute right-2 bottom-2 rounded-full bg-black px-2 py-0.5 text-xs font-medium text-white"
                                    >
                                        {{ imgIndex + 1 }}/{{
                                            detalle.fotos.length
                                        }}
                                    </div>
                                </a>
                            </div>
                        </div>

                        <!-- OBSERVACIONES DEL PRODUCTO -->
                        <div
                            v-if="detalle.observaciones"
                            class="rounded-lg bg-gray-50 p-4"
                        >
                            <p
                                class="mb-2 flex items-center gap-2 text-sm font-medium text-gray-700"
                            >
                                📝 Observaciones del producto
                            </p>
                            <p
                                class="text-base leading-relaxed whitespace-pre-wrap text-gray-800"
                            >
                                {{ detalle.observaciones }}
                            </p>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- OBSERVACIONES GENERALES -->
            <Card v-if="cotizacion.observaciones_generales">
                <CardContent class="p-6">
                    <h2 class="mb-4 flex items-center gap-2 text-xl font-bold">
                        📋 Observaciones Generales
                    </h2>
                    <div class="rounded-lg bg-gray-50 p-4">
                        <p
                            class="text-base leading-relaxed whitespace-pre-wrap text-gray-800"
                        >
                            {{ cotizacion.observaciones_generales }}
                        </p>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
