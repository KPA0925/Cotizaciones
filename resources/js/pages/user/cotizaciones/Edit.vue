<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import ConfirmDeleteModal from '@/components/ui/ConfirmDeleteModal.vue';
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
    opciones: OpcionCategoria[];
}

interface Producto {
    id: number;
    nombre: string;
    categorias: Categoria[];
    opciones_categoria: OpcionCategoria[];
}

interface Detalle {
    id?: number;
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
    imagenes_existentes: string[];
}

/* =========================
  PROPS
========================= */
const props = defineProps<{
    cotizacion: any;
    productos: Producto[];
}>();

/* =========================
  REFS
========================= */
const fileInputs = ref<Record<number, HTMLInputElement>>({});

const setFileInputRef = (el: HTMLInputElement | null, index: number) => {
    if (el) fileInputs.value[index] = el;
};

/* =========================
  BREADCRUMBS
========================= */
const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: route('dashboard') },
    { title: 'Cotizaciones', href: route('cotizaciones.index') },
    { title: 'Editar', href: null },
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
    nombre_cliente: props.cotizacion.nombre_cliente,
    telefono_cliente: props.cotizacion.telefono_cliente || '',
    correo_cliente: props.cotizacion.correo_cliente || '',
    direccion_cliente: props.cotizacion.direccion_cliente || '',
    observaciones_generales: props.cotizacion.observaciones_generales || '',
    detalles: props.cotizacion.detalles.map((d: any) => {
        const producto = props.productos.find((p) => p.id === d.producto_id);
        return {
            id: d.id,
            producto_id: d.producto_id,
            producto: producto || d.producto,
            cantidad: d.cantidad,
            ubicacion: d.ubicacion || '',
            medidas: d.medidas || { ancho: '', alto: '', unidad: 'cm' },
            opciones:
                d.opciones_seleccionadas ||
                producto?.categorias.reduce(
                    (acc, cat) => {
                        acc[cat.id] = cat.tipo === 'multiple' ? [] : null;
                        return acc;
                    },
                    {} as Record<number, number | number[] | null>,
                ) ||
                {},
            observaciones: d.observaciones || '',
            fotos: [],
            fotosPreview: [],
            imagenes_existentes: d.imagenes_existentes || [],
        };
    }),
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
        medidas: { ancho: '', alto: '', unidad: 'cm' },
        opciones: producto.categorias.reduce(
            (acc, cat) => {
                acc[cat.id] = cat.tipo === 'multiple' ? [] : null;
                return acc;
            },
            {} as Record<number, number | number[] | null>,
        ),
        observaciones: '',
        fotos: [],
        fotosPreview: [],
        imagenes_existentes: [],
    });
}

function eliminarProducto(index: number) {
    form.detalles[index].fotosPreview.forEach((url) =>
        URL.revokeObjectURL(url),
    );
    form.detalles.splice(index, 1);
}

function abrirCamara(index: number) {
    const input = fileInputs.value[index];
    if (input) input.click();
}

function agregarFotos(event: Event, index: number) {
    const input = event.target as HTMLInputElement;
    if (!input.files || input.files.length === 0) return;

    const detalle = form.detalles[index];
    const nuevasFotos = Array.from(input.files);

    detalle.fotos.push(...nuevasFotos);
    nuevasFotos.forEach((file) =>
        detalle.fotosPreview.push(URL.createObjectURL(file)),
    );

    input.value = '';
}

function eliminarFoto(detalleIndex: number, fotoIndex: number) {
    const detalle = form.detalles[detalleIndex];
    URL.revokeObjectURL(detalle.fotosPreview[fotoIndex]);
    detalle.fotos.splice(fotoIndex, 1);
    detalle.fotosPreview.splice(fotoIndex, 1);
}

function eliminarImagenExistente(detalleIndex: number, imagenIndex: number) {
    if (confirm('¿Deseas eliminar esta imagen?')) {
        form.detalles[detalleIndex].imagenes_existentes.splice(imagenIndex, 1);
    }
}

function submit() {
    form.transform((data) => ({ ...data, _method: 'PUT' })).post(
        route('cotizaciones.update', props.cotizacion.id),
        {
            forceFormData: true,
            onSuccess: () => {
                form.detalles.forEach((detalle) =>
                    detalle.fotosPreview.forEach((url) =>
                        URL.revokeObjectURL(url),
                    ),
                );
            },
            onError: (errors) => console.log(errors),
        },
    );
}
</script>

<template>
    <Head title="Editar Cotización" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <form @submit.prevent="submit" class="space-y-8 p-6">
            <!-- DATOS DEL CLIENTE -->
            <Card>
                <CardContent class="space-y-4 p-6">
                    <h2 class="text-xl font-bold">Datos del Cliente</h2>
                    <div class="grid gap-4 md:grid-cols-2">
                        <Input
                            v-model="form.nombre_cliente"
                            placeholder="Nombre del cliente"
                            required
                        />
                        <Input
                            v-model="form.telefono_cliente"
                            placeholder="Teléfono"
                        />
                        <Input
                            v-model="form.correo_cliente"
                            placeholder="Correo"
                        />
                        <Input
                            v-model="form.direccion_cliente"
                            placeholder="Dirección"
                        />
                    </div>
                </CardContent>
            </Card>

            <!-- AGREGAR PRODUCTOS -->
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

            <!-- DETALLES -->
            <div class="space-y-6">
                <Card v-for="(d, index) in form.detalles" :key="index">
                    <CardContent class="space-y-6 p-6">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-bold">
                                {{ d.producto.nombre }}
                            </h3>
                            <Button
                                type="button"
                                variant="destructive"
                                @click="eliminarProducto(index)"
                                >Quitar</Button
                            >
                        </div>

                        <div class="grid gap-4 md:grid-cols-2">
                            <Input
                                type="number"
                                min="1"
                                v-model="d.cantidad"
                                placeholder="Cantidad"
                            />
                            <Input
                                v-model="d.ubicacion"
                                placeholder="Ubicación"
                            />
                        </div>

                        <!-- MEDIDAS -->
                        <div>
                            <p class="mb-2 font-semibold">Medidas</p>
                            <div class="grid grid-cols-3 gap-3">
                                <Input
                                    v-model="d.medidas.ancho"
                                    placeholder="Ancho"
                                />
                                <Input
                                    v-model="d.medidas.alto"
                                    placeholder="Alto"
                                />
                                <select
                                    v-model="d.medidas.unidad"
                                    class="rounded border px-3 py-2"
                                >
                                    <option value="cm">cm</option>
                                    <option value="m">m</option>
                                </select>
                            </div>
                        </div>

                        <!-- FOTOS -->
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
                                :ref="
                                    (el) =>
                                        setFileInputRef(
                                            el as HTMLInputElement,
                                            index,
                                        )
                                "
                                type="file"
                                accept="image/*"
                                capture="environment"
                                multiple
                                class="hidden"
                                @change="(e) => agregarFotos(e, index)"
                            />

                            <!-- GRID ÚNICO -->
                            <div
                                v-if="
                                    d.imagenes_existentes.length ||
                                    d.fotosPreview.length
                                "
                                class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4"
                            >
                                <!-- EXISTENTES -->
                                <div
                                    v-for="(img, i) in d.imagenes_existentes"
                                    :key="`existente-${i}`"
                                    class="relative aspect-square overflow-hidden rounded-lg border"
                                >
                                    <img
                                        :src="`/storage/${img}`"
                                        class="h-full w-full object-cover"
                                    />
                                    <button
                                        type="button"
                                        @click="
                                            eliminarImagenExistente(index, i)
                                        "
                                        class="absolute top-1 right-1 rounded-full bg-red-500 p-1 text-white hover:bg-red-600"
                                    >
                                        ✕
                                    </button>
                                </div>

                                <!-- NUEVAS -->
                                <div
                                    v-for="(preview, i) in d.fotosPreview"
                                    :key="`nueva-${i}`"
                                    class="relative aspect-square overflow-hidden rounded-lg border border-blue-300"
                                >
                                    <img
                                        :src="preview"
                                        class="h-full w-full object-cover"
                                    />
                                    <button
                                        type="button"
                                        @click="eliminarFoto(index, i)"
                                        class="absolute top-1 right-1 rounded-full bg-red-500 p-1 text-white hover:bg-red-600"
                                    >
                                        ✕
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- OPCIONES -->
                        <div class="space-y-4">
                            <div
                                v-for="cat in d.producto.categorias"
                                :key="cat.id"
                            >
                                <p class="mb-2 font-semibold">
                                    {{ cat.nombre }}
                                </p>

                                <div
                                    v-if="cat.tipo === 'simple'"
                                    class="flex flex-wrap gap-4"
                                >
                                    <label
                                        v-for="op in d.producto.opciones_categoria.filter(
                                            (o) => o.categoria_id === cat.id,
                                        )"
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

                                <div v-else class="flex flex-wrap gap-4">
                                    <label
                                        v-for="op in d.producto.opciones_categoria.filter(
                                            (o) => o.categoria_id === cat.id,
                                        )"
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

                        <textarea
                            v-model="d.observaciones"
                            rows="3"
                            placeholder="Observaciones del producto"
                            class="w-full rounded border p-2"
                        ></textarea>
                    </CardContent>
                </Card>
            </div>

            <!-- OBSERVACIONES GENERALES -->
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

            <!-- ACCIONES -->
            <div class="flex justify-end gap-3">
                <Link :href="route('cotizaciones.index')">
                    <Button variant="outline">Cancelar</Button>
                </Link>
                <Button type="submit" :disabled="form.processing">
                    {{
                        form.processing
                            ? 'Actualizando...'
                            : 'Actualizar Cotización'
                    }}
                </Button>
            </div>
        </form>
    </AppLayout>
</template>
