<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

// Recibimos los datos del alumno desde el controlador
const props = defineProps({
    student: Object
});

// Inicializamos el formulario con los datos actuales del alumno
const form = useForm({
    name: props.student.name,
    phone: props.student.phone
});

// Definimos la acción de envío usando el método PUT para actualizar
const submit = () => {
    form.put(route('students.update', props.student.id));
};
</script>

<template>
    <Head title="Editar Alumno" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Alumno</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                    <form @submit.prevent="submit" class="max-w-md">

                        <div class="mb-4">
                            <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Nombre del Alumno:</label>
                            <input
                                type="text"
                                id="name"
                                v-model="form.name"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                required
                            >
                            <div v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</div>
                        </div>

                        <div class="mb-6">
                            <label for="phone" class="block text-gray-700 text-sm font-bold mb-2">Teléfono:</label>
                            <input
                                type="text"
                                id="phone"
                                v-model="form.phone"
                                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                                required
                            >
                            <div v-if="form.errors.phone" class="text-red-500 text-xs mt-1">{{ form.errors.phone }}</div>
                        </div>

                        <div class="flex items-center justify-between">
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline disabled:opacity-50"
                            >
                                Actualizar Alumno
                            </button>

                            <Link :href="route('students.index')" class="inline-block align-baseline font-bold text-sm text-gray-600 hover:text-gray-900">
                                Cancelar
                            </Link>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
