<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

interface Role {
    name: string;
}

interface User {
    id: number;
    name: string;
    email: string;
    roles?: Role[];
}

const user = computed<User | null>(() => usePage().props.auth.user as User);

const isAdmin = computed(
    () => user.value?.roles?.some((r) => r.name === 'admin') ?? false,
);

const isUser = computed(
    () => user.value?.roles?.some((r) => r.name === 'user') ?? false,
);

const currentUrl = computed(() => usePage().url);

const isMobileMenuOpen = ref(false);
const toggleMobileMenu = () => (isMobileMenuOpen.value = !isMobileMenuOpen.value);
const closeMobileMenu = () => (isMobileMenuOpen.value = false);

function isActive(path: string, exact = false) {
    return exact ? currentUrl.value === path : currentUrl.value.startsWith(path);
}

// COLORES OFICIALES
const activeClass = 'bg-[#D4AF37] text-black font-semibold'; // Dorado
const defaultClass = 'hover:bg-[#333] transition text-white'; // Gris oscuro
</script>

<template>
    <!-- BOTÓN MOBILE -->
    <button
        @click="toggleMobileMenu"
        class="fixed left-4 top-3 z-50 flex h-11 w-11 flex-col items-center justify-center gap-1.5 md:hidden cursor-pointer"
        aria-label="Toggle menu"
    >
        <span class="block h-0.5 w-6 bg-[#D4AF37]"></span>
        <span class="block h-0.5 w-6 bg-[#D4AF37]"></span>
        <span class="block h-0.5 w-6 bg-[#D4AF37]"></span>
    </button>

    <!-- OVERLAY -->
    <div
        v-if="isMobileMenuOpen"
        @click="closeMobileMenu"
        class="fixed inset-0 z-40 bg-black/50 md:hidden"
    ></div>

    <!-- SIDEBAR -->
    <aside
        :class="[
            'fixed left-0 top-0 z-50 flex h-screen w-[60%] flex-col justify-between overflow-hidden',
            'bg-[#8e8c8c] text-white shadow-xl border-r border-[#333]',
            'rounded-br-[40px] transition-transform duration-300',
            'md:w-[25%] lg:w-[17%]',
            isMobileMenuOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0',
        ]"
    >
        <!-- CLOSE MOBILE -->
        <button
            @click="closeMobileMenu"
            class="absolute right-3 top-3 text-white md:hidden"
        >
            <i class="fas fa-times text-xl"></i>
        </button>

        <!-- LOGO -->
        <div class="flex flex-col items-center py-6 border-b border-[#333]">
            <img src="/img/logo.webp" alt="Logo" class="h-16 object-contain" />
            <p class="mt-2 text-sm text-[#fff]">Lujo y Estilo Persianas</p>
        </div>

        <!-- MENU -->
        <nav class="flex-1 space-y-2 px-4 py-4 overflow-y-auto">

            <!-- MENU USER -->
            <template v-if="isUser">
                <Link
                    href="/user/cotizaciones/create"
                    @click="closeMobileMenu"
                    :class="[
                        'flex items-center gap-3 rounded-lg px-3 py-2',
                        isActive('/user/cotizaciones/create') ? activeClass : defaultClass,
                    ]"
                >
                    <i class="fas fa-file-circle-plus w-4"></i>
                    <span>Crear Cotización</span>
                </Link>

                <Link
                    href="/user/cotizaciones"
                    @click="closeMobileMenu"
                    :class="[
                        'flex items-center gap-3 rounded-lg px-3 py-2',
                        isActive('/user/cotizaciones') ? activeClass : defaultClass,
                    ]"
                >
                    <i class="fas fa-list w-4"></i>
                    <span>Listar Cotizaciones</span>
                </Link>
            </template>

            <!-- MENU ADMIN -->
            <template v-if="isAdmin">
                <Link
                    href="/admin/productos"
                    @click="closeMobileMenu"
                    :class="[
                        'flex items-center gap-3 rounded-lg px-3 py-2',
                        isActive('/admin/productos') ? activeClass : defaultClass,
                    ]"
                >
                    <i class="fas fa-box w-4"></i>
                    <span>Gestionar Productos</span>
                </Link>

                <Link
                    href="/admin/categorias"
                    @click="closeMobileMenu"
                    :class="[
                        'flex items-center gap-3 rounded-lg px-3 py-2',
                        isActive('/admin/categorias') ? activeClass : defaultClass,
                    ]"
                >
                    <i class="fas fa-tags w-4"></i>
                    <span>Gestionar Categorías</span>
                </Link>

                <Link
                    href="/admin/empresas"
                    @click="closeMobileMenu"
                    :class="[
                        'flex items-center gap-3 rounded-lg px-3 py-2',
                        isActive('/admin/empresas') ? activeClass : defaultClass,
                    ]"
                >
                    <i class="fas fa-building w-4"></i>
                    <span>Gestionar Empresa</span>
                </Link>
            </template>

        </nav>

        <!-- FOOTER -->
        <div class="border-t border-[#333] py-4 text-center text-xs text-[#fff]">
            © 2025 Cotizaciones
        </div>
    </aside>
</template>
