<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Login from './auth/Login.vue';

withDefaults(
    defineProps<{
        canRegister: boolean;
    }>(),
    {
        canRegister: true,
    },
);
</script>

<template>
    <Head title="Bienvenido">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>

    <main>
        <login :canResetPassword="true" :canRegister="true"/>
    </main>

</template>
