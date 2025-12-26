<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { route } from '../../../../../vendor/tightenco/ziggy/dist/index.esm';
import { ref } from 'vue';

// Definir la interfaz explícita del formulario
interface EmpresaFormData {
    _method: 'put';
    titulo_principal: string;
    titulo_principal2: string;
    titulo_principal3: string;
    titulo_principal4: string;
    titulo_principal5: string;
    descripcion: string;
    descripcion2: string;
    descripcion3: string;
    descripcion4: string;
    descripcion5: string;
    nit_empresa: string;
    numero_empresa: string;
    correo_empresa: string;
    logo_empresa: File | null;
    pagina_web: string;
    instagram_empresa: string;
    facebook_empresa: string;
    tiktok_empresa: string;
    representante_1: string;
    representante_2: string;
    representante_3: string;
    representante_4: string;
    representante_5: string;
}

const props = defineProps<{
    empresa: any;
    breadcrumbs?: Array<BreadcrumbItem>;
}>();

// Crear el formulario con tipo explícito
const formData: EmpresaFormData = {
    _method: 'put',
    titulo_principal: props.empresa.titulo_principal || '',
    titulo_principal2: props.empresa.titulo_principal2 || '',
    titulo_principal3: props.empresa.titulo_principal3 || '',
    titulo_principal4: props.empresa.titulo_principal4 || '',
    titulo_principal5: props.empresa.titulo_principal5 || '',
    descripcion: props.empresa.descripcion || '',
    descripcion2: props.empresa.descripcion2 || '',
    descripcion3: props.empresa.descripcion3 || '',
    descripcion4: props.empresa.descripcion4 || '',
    descripcion5: props.empresa.descripcion5 || '',
    nit_empresa: props.empresa.nit_empresa || '',
    numero_empresa: props.empresa.numero_empresa || '',
    correo_empresa: props.empresa.correo_empresa || '',
    logo_empresa: null,
    pagina_web: props.empresa.pagina_web || '',
    instagram_empresa: props.empresa.instagram_empresa || '',
    facebook_empresa: props.empresa.facebook_empresa || '',
    tiktok_empresa: props.empresa.tiktok_empresa || '',
    representante_1: props.empresa.representante_1 || '',
    representante_2: props.empresa.representante_2 || '',
    representante_3: props.empresa.representante_3 || '',
    representante_4: props.empresa.representante_4 || '',
    representante_5: props.empresa.representante_5 || '',
};

const form = useForm(formData);

const logoPreview = ref<string | null>(null);

const handleLogoChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0];
    if (file) {
        form.logo_empresa = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            logoPreview.value = e.target?.result as string;
        };
        reader.readAsDataURL(file);
    }
};

const submit = () => {
    form.post(route('admin.empresas.update', props.empresa.id), {
        forceFormData: true,
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Editar Empresa" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-10 p-6">
            <!-- TÍTULO -->
            <div class="flex items-center justify-between">
                <h1 class="text-3xl font-bold">Editar Información de Empresa</h1>
                <Link :href="route('admin.empresas.index')">
                    <Button variant="outline">
                        Volver
                    </Button>
                </Link>
            </div>

            <!-- FORMULARIO -->
            <Card class="bg-white shadow-sm">
                <CardContent class="p-6">
                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- Logo -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">
                                Logo de la Empresa
                            </label>
                            <input
                                type="file"
                                @change="handleLogoChange"
                                accept="image/*"
                                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                            >
                            <div v-if="logoPreview || empresa.logo_empresa" class="mt-3">
                                <img 
                                    :src="logoPreview || `/storage/${empresa.logo_empresa}`" 
                                    alt="Logo Preview"
                                    class="max-h-40 object-contain border rounded p-2"
                                >
                            </div>
                            <p v-if="form.errors.logo_empresa" class="text-red-500 text-sm">
                                {{ form.errors.logo_empresa }}
                            </p>
                        </div>

                        <!-- Títulos -->
                        <div class="bg-gray-50 p-4 rounded-lg space-y-4">
                            <h3 class="text-lg font-semibold text-gray-700">Títulos</h3>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Título Principal <span class="text-red-500">*</span>
                                </label>
                                <input
                                    v-model="form.titulo_principal"
                                    type="text"
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    required
                                >
                                <p v-if="form.errors.titulo_principal" class="text-red-500 text-sm mt-1">
                                    {{ form.errors.titulo_principal }}
                                </p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Título 2
                                </label>
                                <input
                                    v-model="form.titulo_principal2"
                                    type="text"
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Título 3
                                </label>
                                <input
                                    v-model="form.titulo_principal3"
                                    type="text"
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Título 4
                                </label>
                                <input
                                    v-model="form.titulo_principal4"
                                    type="text"
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Título 5
                                </label>
                                <input
                                    v-model="form.titulo_principal5"
                                    type="text"
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                >
                            </div>
                        </div>

                        <!-- Descripciones -->
                        <div class="bg-gray-50 p-4 rounded-lg space-y-4">
                            <h3 class="text-lg font-semibold text-gray-700">Descripciones</h3>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Descripción Principal <span class="text-red-500">*</span>
                                </label>
                                <textarea
                                    v-model="form.descripcion"
                                    rows="3"
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                ></textarea>
                                <p v-if="form.errors.descripcion" class="text-red-500 text-sm mt-1">
                                    {{ form.errors.descripcion }}
                                </p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Descripción 2
                                </label>
                                <textarea
                                    v-model="form.descripcion2"
                                    rows="2"
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                ></textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Descripción 3
                                </label>
                                <textarea
                                    v-model="form.descripcion3"
                                    rows="2"
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                ></textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Descripción 4
                                </label>
                                <textarea
                                    v-model="form.descripcion4"
                                    rows="2"
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                ></textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Descripción 5
                                </label>
                                <textarea
                                    v-model="form.descripcion5"
                                    rows="2"
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                ></textarea>
                            </div>
                        </div>

                        <!-- Información de Contacto -->
                        <div class="bg-gray-50 p-4 rounded-lg space-y-4">
                            <h3 class="text-lg font-semibold text-gray-700">Información de Contacto</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">NIT</label>
                                    <input
                                        v-model="form.nit_empresa"
                                        type="text"
                                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    >
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                                    <input
                                        v-model="form.numero_empresa"
                                        type="text"
                                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    >
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Correo Electrónico</label>
                                    <input
                                        v-model="form.correo_empresa"
                                        type="email"
                                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    >
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Página Web</label>
                                    <input
                                        v-model="form.pagina_web"
                                        type="url"
                                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    >
                                </div>
                            </div>
                        </div>

                        <!-- Redes Sociales -->
                        <div class="bg-gray-50 p-4 rounded-lg space-y-4">
                            <h3 class="text-lg font-semibold text-gray-700">Redes Sociales</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Instagram</label>
                                    <input
                                        v-model="form.instagram_empresa"
                                        type="text"
                                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    >
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Facebook</label>
                                    <input
                                        v-model="form.facebook_empresa"
                                        type="text"
                                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    >
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">TikTok</label>
                                    <input
                                        v-model="form.tiktok_empresa"
                                        type="text"
                                        class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                    >
                                </div>
                            </div>
                        </div>

                        <!-- Representantes -->
                        <div class="bg-gray-50 p-4 rounded-lg space-y-4">
                            <h3 class="text-lg font-semibold text-gray-700">Representantes</h3>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Representante 1
                                </label>
                                <input
                                    v-model="form.representante_1"
                                    type="text"
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Representante 2
                                </label>
                                <input
                                    v-model="form.representante_2"
                                    type="text"
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Representante 3
                                </label>
                                <input
                                    v-model="form.representante_3"
                                    type="text"
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Representante 4
                                </label>
                                <input
                                    v-model="form.representante_4"
                                    type="text"
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Representante 5
                                </label>
                                <input
                                    v-model="form.representante_5"
                                    type="text"
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                >
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="flex justify-end gap-4">
                            <Link :href="route('admin.empresas.index')">
                                <Button type="button" variant="outline">
                                    Cancelar
                                </Button>
                            </Link>
                            <Button
                                type="submit"
                                :disabled="form.processing"
                                class="bg-[#D4AF37] text-black hover:bg-[#c19e32]"
                            >
                                Actualizar Empresa
                            </Button>
                        </div>
                    </form>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>