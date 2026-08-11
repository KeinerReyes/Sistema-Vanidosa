<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: { type: Boolean },
    canRegister: { type: Boolean },
});
</script>

<template>
    <Head title="Bienvenido a Keinova" />

    <div class="min-h-screen bg-gradient-to-br from-rose-50 to-amber-50 flex flex-col items-center justify-center p-6 font-sans">
        
        <header class="absolute top-0 w-full p-8 flex justify-end">
            <nav v-if="canLogin" class="flex gap-4">
                <Link 
                    :href="route('login')" 
                    class="px-5 py-2 text-sm font-semibold text-gray-700 hover:text-amber-600 transition-colors no-underline"
                >
                    Iniciar Sesión
                </Link>

                
            </nav>
        </header>

        <div class="bg-white/40 backdrop-blur-lg border border-white/50 p-10 rounded-3xl shadow-2xl max-w-lg w-full text-center">
            

            <!-- TÍTULO ACTUALIZADO: De Vanidosa a Keinova -->
            <h1 class="text-5xl font-extrabold text-gray-900 tracking-tight mb-4">
                Keinova <span class="block text-2xl text-amber-700 font-medium mt-2">Gestión Integral</span>
            </h1>

            <div class="w-16 h-1 bg-amber-500 mx-auto rounded-full mb-6"></div>

            <!-- DESCRIPCIÓN ACTUALIZADA: Texto genérico para gestión de negocios -->
            <p class="text-gray-600 text-lg mb-8 leading-relaxed">
                Bienvenido a tu plataforma de gestión empresarial. Accede para controlar eficientemente tus clientes, inventario, finanzas y citas, optimizando el rendimiento de tu negocio desde un solo lugar.
            </p>

            <Link :href="route('login')" class="inline-block px-10 py-4 bg-gray-900 text-white rounded-full font-bold shadow-lg hover:bg-gray-800 hover:shadow-xl transition-all no-underline">
                Comenzar ahora
            </Link>
        </div>

        <!-- FOOTER ACTUALIZADO -->
        <footer class="mt-12 text-gray-500 text-sm">
            &copy; 2026 Keinova. Todos los derechos reservados.
        </footer>
    </div>
</template>