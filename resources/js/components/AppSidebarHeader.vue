<script setup lang="ts">
import Breadcrumbs from '@/components/Breadcrumbs.vue';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import type { BreadcrumbItemType } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';

withDefaults(
    defineProps<{
        breadcrumbs?: BreadcrumbItemType[];
    }>(),
    {
        breadcrumbs: () => [],
    },
);

const page = usePage();
const user = page.props.auth?.user;
</script>

<template>
    <header
        class="fixed top-0 right-0 w-full left-0 z-40
        md:w-[75%] lg:w-[83%] lg:left-[17%] md:left-[25%]
        flex h-16 items-center justify-between
        bg-[#8e8c8c] border-b border-[#333] px-6 text-white shadow"
    >
        <!-- BREADCRUMBS -->
        <div class="flex items-center gap-3 pl-14 md:pl-0">
            <template v-if="breadcrumbs && breadcrumbs.length">
                <Breadcrumbs :breadcrumbs="breadcrumbs" />
            </template>
        </div>

        <!-- DROPDOWN USER -->
        <DropdownMenu>
            <DropdownMenuTrigger class="flex items-center gap-3 focus:outline-none">
                
                <!-- AVATAR -->
                <div
                    class="flex h-9 w-9 items-center justify-center rounded-full
                    bg-[#D4AF37] text-black font-semibold"
                >
                    {{ user?.name?.charAt(0)?.toUpperCase() || 'U' }}
                </div>

                <!-- NAME -->
                <span
                    class="text-sm font-medium text-white truncate max-w-[160px]"
                    :title="user?.name"
                >
                    {{ user?.name || 'Usuario' }}
                </span>

            </DropdownMenuTrigger>

            <!-- MENU -->
            <DropdownMenuContent
                align="end"
                class="w-60 bg-[#8e8c8c] border border-[#333] rounded-xl shadow-xl p-2"
            >

                <DropdownMenuItem>
                    <Link
                        href="/profile"
                        class="block w-full text-left text-[#e3b930] transition"
                    >
                        Perfil
                    </Link>
                </DropdownMenuItem>

                <DropdownMenuSeparator class="bg-[#333]" />

                <DropdownMenuItem>
                    <Link
                        href="/logout"
                        method="post"
                        as="button"
                        class="block w-full text-left text-red-500 font-medium transition cursor-pointer"
                    >
                        Cerrar sesión
                    </Link>
                </DropdownMenuItem>

            </DropdownMenuContent>
        </DropdownMenu>

    </header>
</template>
