<script setup lang="ts">
import { ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import type { BreadcrumbItem } from '@/types';
import { route } from '../../../../../vendor/tightenco/ziggy/dist/index.esm';

/* =========================
  TIPOS
========================= */
interface OpcionCategoria {
    id: number;
    nombre: string;
    categoria_id: number;
}

interface Categoria {
    id: number;
    nombre: string;
    tipo: 'simple' | 'multiple';
}

interface Producto {
    id: number;
    nombre: string;
    categorias: Categoria[];
    opciones_categoria: OpcionCategoria[];
}

interface Detalle {
    producto_id: number;
    producto: Producto;
    cantidad: number;
    ubicacion: string;
    medidas: {
        ancho: string;
        alto: string;
        unidad: string;
    };
    opciones: Record<number, number | number[] | null>;
    observaciones: string;
    fotos: File[];
    fotosPreview: string[];
}

/* =========================
  PROPS
========================= */
defineProps<{
    productos: Producto[];
}>();

/* =========================
  REFS - CORREGIDO
========================= */
const fileInputs = ref<Record<number, HTMLInputElement>>({});

const setFileInputRef = (el: HTMLInputElement | null, index: number) => {
    if (el) {
        fileInputs.value[index] = el;
    }
};

/* =========================
  BREADCRUMBS
========================= */
const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: route('dashboard') },
    { title: 'Cotizaciones', href: route('cotizaciones.index') },
    { title: 'Crear', href: null },
];

/* =========================
  FORM
========================= */
const form = useForm<{
    nombre_cliente: string;
    telefono_cliente: string;
    correo_cliente: string;
    direccion_cliente: string;
    observaciones_generales: string;
    detalles: Detalle[];
}>({
    nombre_cliente: '',
    telefono_cliente: '',
    correo_cliente: '',
    direccion_cliente: '',
    observaciones_generales: '',
    detalles: [],
});

/* =========================
  MÉTODOS
========================= */
function agregarProducto(producto: Producto) {
    form.detalles.push({
        producto_id: producto.id,
        producto,
        cantidad: 1,
        ubicacion: '',
        medidas: {
            ancho: '',
            alto: '',
            unidad: 'cm',
        },
        opciones: producto.categorias.reduce((acc, cat) => {
            acc[cat.id] = cat.tipo === 'multiple' ? [] : null;
            return acc;
        }, {} as Record<number, number | number[] | null>),
        observaciones: '',
        fotos: [],
        fotosPreview: [],
    });
}

function eliminarProducto(index: number) {
    // Limpiar previews
    form.detalles[index].fotosPreview.forEach(url => URL.revokeObjectURL(url));
    form.detalles.splice(index, 1);
}

function abrirCamara(index: number) {
    const input = fileInputs.value[index];
    if (input) {
        input.click();
    }
}

function agregarFotos(event: Event, index: number) {
    const input = event.target as HTMLInputElement;
    if (!input.files || input.files.length === 0) return;

    const detalle = form.detalles[index];
    const nuevasfotos = Array.from(input.files);
    
    // Agregar archivos
    detalle.fotos.push(...nuevasfotos);
    
    // Crear previews
    nuevasfotos.forEach(file => {
        const url = URL.createObjectURL(file);
        detalle.fotosPreview.push(url);
    });

    // Resetear input para poder tomar más fotos
    input.value = '';
}

function eliminarFoto(detalleIndex: number, fotoIndex: number) {
    const detalle = form.detalles[detalleIndex];
    
    // Revocar URL del preview
    URL.revokeObjectURL(detalle.fotosPreview[fotoIndex]);
    
    // Eliminar foto y preview
    detalle.fotos.splice(fotoIndex, 1);
    detalle.fotosPreview.splice(fotoIndex, 1);
}

function submit() {
    form.post(route('cotizaciones.store'), {
        forceFormData: true,
        onSuccess: () => {
            // Limpiar todos los previews al finalizar
            form.detalles.forEach(detalle => {
                detalle.fotosPreview.forEach(url => URL.revokeObjectURL(url));
            });
        }
    });
}
</script>

<template>
    <Head title="Nueva Cotización" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <form @submit.prevent="submit" class="space-y-8 p-6">

            <!-- ================= CLIENTE ================= -->
            <Card>
                <CardContent class="space-y-4 p-6">
                    <h2 class="text-xl font-bold">Datos del Cliente</h2>

                    <div class="grid gap-4 md:grid-cols-2">
                        <Input v-model="form.nombre_cliente" placeholder="Nombre del cliente" required />
                        <Input v-model="form.telefono_cliente" placeholder="Teléfono" />
                        <Input v-model="form.correo_cliente" placeholder="Correo" />
                        <Input v-model="form.direccion_cliente" placeholder="Dirección" />
                    </div>
                </CardContent>
            </Card>

            <!-- ================= AGREGAR PRODUCTOS ================= -->
            <Card>
                <CardContent class="p-6">
                    <h2 class="mb-4 font-semibold">Agregar producto</h2>

                    <div class="flex flex-wrap gap-3">
                        <Button
                            v-for="p in productos"
                            :key="p.id"
                            type="button"
                            variant="outline"
                            @click="agregarProducto(p)"
                        >
                            + {{ p.nombre }}
                        </Button>
                    </div>
                </CardContent>
            </Card>

            <!-- ================= DETALLES ================= -->
            <div class="space-y-6">
                <Card v-for="(d, index) in form.detalles" :key="index">
                    <CardContent class="space-y-6 p-6">

                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-bold">{{ d.producto.nombre }}</h3>
                            <Button type="button" variant="destructive" @click="eliminarProducto(index)">
                                Quitar
                            </Button>
                        </div>

                        <div class="grid gap-4 md:grid-cols-2">
                            <Input type="number" min="1" v-model="d.cantidad" placeholder="Cantidad" />
                            <Input v-model="d.ubicacion" placeholder="Ubicación" />
                        </div>

                        <div>
                            <p class="mb-2 font-semibold">Medidas</p>
                            <div class="grid grid-cols-3 gap-3">
                                <Input v-model="d.medidas.ancho" placeholder="Ancho" />
                                <Input v-model="d.medidas.alto" placeholder="Alto" />
                                <select v-model="d.medidas.unidad" class="rounded border px-3 py-2">
                                    <option value="cm">cm</option>
                                    <option value="m">m</option>
                                </select>
                            </div>
                        </div>

                        <!-- ================= FOTOS - CORREGIDO ================= -->
                        <div>
                            <p class="mb-2 font-semibold">Fotos del espacio</p>

                            <Button
                                type="button"
                                variant="outline"
                                @click="abrirCamara(index)"
                            >
                                📷 Tomar foto
                            </Button>

                            <input
                                :ref="(el) => setFileInputRef(el as HTMLInputElement, index)"
                                type="file"
                                accept="image/*"
                                capture="environment"
                                multiple
                                class="hidden"
                                @change="(e) => agregarFotos(e, index)"
                            />

                            <!-- Galería de fotos -->
                            <div v-if="d.fotos.length" class="mt-4 space-y-2">
                                <p class="text-sm font-medium text-gray-700">
                                    {{ d.fotos.length }} foto(s) agregada(s)
                                </p>
                                
                                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4">
                                    <div 
                                        v-for="(preview, fotoIndex) in d.fotosPreview" 
                                        :key="fotoIndex"
                                        class="relative aspect-square overflow-hidden rounded-lg border"
                                    >
                                        <img 
                                            :src="preview" 
                                            :alt="`Foto ${fotoIndex + 1}`"
                                            class="h-full w-full object-cover"
                                        />
                                        <button
                                            type="button"
                                            @click="eliminarFoto(index, fotoIndex)"
                                            class="absolute right-1 top-1 rounded-full bg-red-500 p-1 text-white hover:bg-red-600"
                                        >
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4">
                            <div v-for="cat in d.producto.categorias" :key="cat.id">
                                <p class="mb-1 font-semibold">{{ cat.nombre }}</p>

                                <!-- SIMPLE -->
                                <div v-if="cat.tipo === 'simple'" class="flex flex-wrap gap-4">
                                    <label
                                        v-for="op in d.producto.opciones_categoria.filter(o => o.categoria_id === cat.id)"
                                        :key="op.id"
                                        class="flex items-center gap-2"
                                    >
                                        <input
                                            type="radio"
                                            :name="`cat-${cat.id}-${index}`"
                                            :value="op.id"
                                            v-model="d.opciones[cat.id]"
                                        />
                                        {{ op.nombre }}
                                    </label>
                                </div>

                                <!-- MULTIPLE -->
                                <div v-else class="flex flex-wrap gap-4">
                                    <label
                                        v-for="op in d.producto.opciones_categoria.filter(o => o.categoria_id === cat.id)"
                                        :key="op.id"
                                        class="flex items-center gap-2"
                                    >
                                        <input
                                            type="checkbox"
                                            :value="op.id"
                                            v-model="d.opciones[cat.id]"
                                        />
                                        {{ op.nombre }}
                                    </label>
                                </div>
                            </div>
                        </div>
                        </div>

                        <textarea
                            v-model="d.observaciones"
                            rows="3"
                            placeholder="Observaciones del producto"
                            class="w-full rounded border p-2"
                        ></textarea>

                    </CardContent>
                </Card>
            </div>

            <!-- ================= OBSERVACIONES GENERALES ================= -->
            <Card>
                <CardContent class="p-6">
                    <textarea
                        v-model="form.observaciones_generales"
                        rows="4"
                        placeholder="Observaciones generales"
                        class="w-full rounded border p-2"
                    ></textarea>
                </CardContent>
            </Card>

            <!-- ================= ACCIONES ================= -->
            <div class="flex justify-end gap-3">
                <Link :href="route('cotizaciones.index')">
                    <Button variant="outline">Cancelar</Button>
                </Link>
                <Button type="submit" :disabled="form.processing">
                    {{ form.processing ? 'Guardando...' : 'Guardar Cotización' }}
                </Button>
            </div>

        </form>
    </AppLayout>
</template>