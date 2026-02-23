<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

// El sistema recibe la variable 'students' desde el controlador
defineProps({
    students: Object
});
</script>

<template>
    <Head title="Alumnos" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center w-full">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Gestión de Alumnos
                </h2>

                <Link :href="route('students.create')" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Añadir Alumno
                </Link>
            </div>
        </template>

        <div v-if="$page.props.flash.success" class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-6">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-sm" role="alert">
                <span class="block sm:inline font-medium">{{ $page.props.flash.success }}</span>
            </div>
        </div>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                    <ul class="divide-y divide-gray-200">
                        <li v-for="student in students.data" :key="student.id" class="py-4 flex justify-between items-center">
                            <div>
                                <p class="text-lg font-medium text-gray-900">{{ student.name }}</p>
                                <p class="text-sm text-gray-500">{{ student.phone }}</p>
                            </div>

                            <div class="flex items-center gap-3">
                                <Link
                                    :href="route('students.edit', student.id)"
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm font-semibold transition-colors"
                                >
                                    Editar
                                </Link>

                                <Link
                                    :href="route('students.destroy', student.id)"
                                    method="delete"
                                    as="button"
                                    type="button"
                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm font-semibold transition-colors"
                                >
                                    Eliminar
                                </Link>
                            </div>
                        </li>
                    </ul>
                    <div class="mt-6 flex justify-center pb-4">
                        <template v-for="(link, index) in students.links" :key="index">
                            <Link
                                v-if="link.url"
                                :href="link.url"
                                v-html="link.label"
                                class="mx-1 px-4 py-2 border rounded text-sm transition-colors"
                                :class="{ 'bg-blue-600 text-white border-blue-600': link.active, 'bg-white text-gray-700 hover:bg-gray-100': !link.active }"
                            />
                            <span
                                v-else
                                v-html="link.label"
                                class="mx-1 px-4 py-2 border rounded text-sm text-gray-400 bg-gray-50 cursor-not-allowed"
                            ></span>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
