<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: { type: Boolean },
    status: { type: String },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Iniciar Sesión - Keinova" />

        <!-- Alerta de estado -->
        <div v-if="status" class="mb-6 p-4 text-sm text-center font-medium text-emerald-700 bg-emerald-50 rounded-xl border border-emerald-100">
            {{ status }}
        </div>

        <!-- Encabezado del Formulario -->
        <div class="mb-8 text-center sm:text-left">
            <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Iniciar Sesión</h2>
            <p class="text-sm text-gray-500 mt-1">Ingresa tus credenciales para acceder a tu panel.</p>
        </div>

        <form @submit.prevent="submit" class="space-y-6">
            <!-- Campo de Correo -->
            <div>
                <InputLabel for="email" value="Correo electrónico" class="text-gray-700 font-semibold" />
                <TextInput
                    id="email"
                    type="email"
                    class="mt-2 block w-full rounded-xl border-gray-200 bg-gray-50/50 p-3 shadow-sm focus:border-amber-600 focus:ring-amber-600 text-gray-800"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="tucorreo@dominio.com"
                />
                <InputError class="mt-2 text-xs" :message="form.errors.email" />
            </div>

            <!-- Campo de Contraseña -->
            <div>
                <InputLabel for="password" value="Contraseña" class="text-gray-700 font-semibold" />
                <TextInput
                    id="password"
                    type="password"
                    class="mt-2 block w-full rounded-xl border-gray-200 bg-gray-50/50 p-3 shadow-sm focus:border-amber-600 focus:ring-amber-600 text-gray-800"
                    v-model="form.password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                />
                <InputError class="mt-2 text-xs" :message="form.errors.password" />
            </div>

            <!-- Opciones extra: Recordarme y Olvidé contraseña -->
            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center group cursor-pointer select-none">
                    <Checkbox name="remember" v-model:checked="form.remember" class="rounded border-gray-300 text-amber-600 focus:ring-amber-500 w-4 h-4" />
                    <span class="ms-3 text-gray-600 group-hover:text-gray-900 transition-colors">Recordarme</span>
                </label>

                <Link
                    v-if="canResetPassword"
                    :href="route('password.request')"
                    class="text-amber-600 hover:text-amber-700 font-semibold no-underline transition-colors"
                >
                    ¿Olvidaste tu contraseña?
                </Link>
            </div>

            <!-- Botón de Envío -->
            <PrimaryButton
                class="w-full flex justify-center items-center py-3.5 bg-gray-900 hover:bg-black text-white rounded-xl transition-all shadow-md hover:shadow-lg font-bold tracking-wide"
                :class="{ 'opacity-50 cursor-not-allowed': form.processing }"
                :disabled="form.processing"
            >
                Entrar a la plataforma
            </PrimaryButton>
        </form>
    </GuestLayout>
</template>