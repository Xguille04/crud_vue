<script setup>
import { Head, Link } from '@inertiajs/vue3';

// Definimos las propiedades que vienen del servidor
defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});

/**
 * Función auxiliar para traducir (se usará hasta que configuremos la función global)
 * Por ahora, accedemos directamente a las propiedades compartidas por Inertia
 */
</script>

<template>
    <Head :title="$page.props.flash?.success || 'Bienvenido'" />

    <div class="min-h-screen bg-gray-100 flex flex-col items-center justify-center p-6 text-center">

        <div class="flex gap-6 mb-10 justify-center bg-white p-4 rounded-full shadow-sm">
            <Link :href="route('language.switch', 'es')" class="hover:scale-125 transition-transform" title="Español">
                <span class="text-3xl">🇪🇸</span>
            </Link>
            <Link :href="route('language.switch', 'en')" class="hover:scale-125 transition-transform" title="English">
                <span class="text-3xl">🇬🇧</span>
            </Link>
            <Link :href="route('language.switch', 'fr')" class="hover:scale-125 transition-transform" title="Français">
                <span class="text-3xl">🇫🇷</span>
            </Link>
        </div>

        <header class="mb-8">
            <h1 class="text-5xl font-extrabold text-blue-600 mb-4">
                {{ $t('Welcome') }}
            </h1>
            <p class="text-xl text-gray-600">Gestión de Alumnos Pro</p>
        </header>

        <main class="bg-white p-8 rounded-2xl shadow-xl max-w-md w-full">
            <div class="flex flex-col gap-4">
                <Link
                    v-if="canLogin"
                    :href="route('login')"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition-colors"
                >
                    {{ $t('Login') }}
                </Link>

                <Link
                    v-if="canRegister"
                    :href="route('register')"
                    class="w-full bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-3 px-6 rounded-lg transition-colors"
                >
                    {{ $t('Register') }}
                </Link>
            </div>
        </main>

        <footer class="mt-32 text-gray-500 text-sm">
            &copy; 2026 Sistema de Gestión de Alumnos.
        </footer>
    </div>
</template>
