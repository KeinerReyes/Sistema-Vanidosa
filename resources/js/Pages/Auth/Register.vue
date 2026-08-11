<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <Head title="Crea tu cuenta en Vanidosa" />

    <div class="min-h-screen bg-gradient-to-br from-rose-50 to-amber-50 flex items-center justify-center p-6">
        
        <!-- Tarjeta de Registro -->
        <div class="w-full max-w-md bg-white/60 backdrop-blur-xl border border-white p-8 rounded-3xl shadow-2xl">
            
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900">Crear cuenta</h2>
                <p class="text-gray-500 mt-2">Únete a Vanidosa Cuidado Capilar</p>
            </div>

            <form @submit.prevent="submit" class="space-y-5">
                <!-- Name -->
                <div>
                    <InputLabel for="name" value="Nombre Completo" />
                    <TextInput
                        id="name" type="text" class="mt-1 block w-full rounded-xl border-gray-300 focus:border-amber-500 focus:ring-amber-500"
                        v-model="form.name" required autofocus autocomplete="name"
                    />
                    <InputError class="mt-2" :message="form.errors.name" />
                </div>

                <!-- Email -->
                <div>
                    <InputLabel for="email" value="Correo Electrónico" />
                    <TextInput
                        id="email" type="email" class="mt-1 block w-full rounded-xl border-gray-300 focus:border-amber-500 focus:ring-amber-500"
                        v-model="form.email" required autocomplete="username"
                    />
                    <InputError class="mt-2" :message="form.errors.email" />
                </div>

                <!-- Password -->
                <div>
                    <InputLabel for="password" value="Contraseña" />
                    <TextInput
                        id="password" type="password" class="mt-1 block w-full rounded-xl border-gray-300 focus:border-amber-500 focus:ring-amber-500"
                        v-model="form.password" required autocomplete="new-password"
                    />
                    <InputError class="mt-2" :message="form.errors.password" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <InputLabel for="password_confirmation" value="Confirmar Contraseña" />
                    <TextInput
                        id="password_confirmation" type="password" class="mt-1 block w-full rounded-xl border-gray-300 focus:border-amber-500 focus:ring-amber-500"
                        v-model="form.password_confirmation" required autocomplete="new-password"
                    />
                    <InputError class="mt-2" :message="form.errors.password_confirmation" />
                </div>

                <!-- Botones -->
                <div class="flex items-center justify-between pt-2">
                    <Link :href="route('login')" class="text-sm text-gray-600 hover:text-amber-600 font-medium transition-colors no-underline">
                        ¿Ya tienes cuenta?
                    </Link>

                    <PrimaryButton class="px-8 py-3 rounded-xl bg-amber-600 hover:bg-amber-700 shadow-lg transition-all" 
                        :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                        Registrarse
                    </PrimaryButton>
                </div>
            </form>
        </div>
    </div>
</template>