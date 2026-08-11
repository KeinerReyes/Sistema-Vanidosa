
<template>
     <Head title="Keinova" />
  <AuthenticatedLayout>
        <div class="w-full max-w-7xl mx-auto p-4 md:p-6">
        
        <div class="mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
            
            <div class="relative w-full md:max-w-md">
                <!-- Input con espacio a la derecha (pr-12) para que el texto no tape el botón -->
                <input 
                    type="text" 
                    v-model="Buscar"
                    @keyup.enter="ListarProductosStock"
                    placeholder="Buscar productos..." 
                    class="w-full pl-4 pr-12 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition-all shadow-sm text-gray-800 placeholder-gray-400"
                >
                
                <!-- Botón con centrado vertical exacto y formato cuadrado -->
                <button 
                    @click="ListarProductosStock"
                    class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 bg-black text-white rounded-lg hover:bg-gray-800 transition-colors flex items-center justify-center shadow-sm"
                    title="Buscar"
                >
                    <i class="bi bi-search text-sm"></i>
                </button>
            </div>

            <div class="w-full md:w-auto">
                <select 
                    v-model="SeccionSeleccionada" 
                    @change="ListarProductosStock(1)" 
                    class="w-full md:w-64 px-4 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition-all shadow-sm text-gray-700"
                >
                    <option value="">Opciones</option>
                    <option value="agotado">Agotado</option>
                    <option value="pendiente">Pendiente</option>
                    <option value="excelente">Excelente</option> </select>
            </div>
        
        </div>

        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse bg-white min-w-[700px]">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="p-4 text-gray-700 font-bold uppercase text-xs tracking-wider">ID</th>
                            <th class="p-4 text-gray-700 font-bold uppercase text-xs tracking-wider">Nombre</th>
                            <th class="p-4 text-gray-700 font-bold uppercase text-xs tracking-wider">Referencia</th>
                            <th class="p-4 text-gray-700 font-bold uppercase text-xs tracking-wider text-center">Cantidad</th>
                            <th class="p-4 text-gray-700 font-bold uppercase text-xs tracking-wider text-center">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr class="hover:bg-blue-50/50 transition-colors" v-for="Producto in Productos" :key="Producto.id">
                            <td class="p-4 text-gray-800 font-semibold">{{ Producto.id }}</td>
                            <td class="p-4 text-gray-900 font-medium">{{ Producto.nombre }}</td>
                            <td class="p-4 text-gray-700">{{ Producto.referencia }}</td>
                            <td class="p-4 text-gray-700 font-mono text-center">{{ Producto.cantidad }}</td>
                            <td class="p-4">
                                <div class="flex items-center justify-center">
                                    <span 
                                    :class="{
                                        'bg-red-50 text-red-600 border-red-200': Producto.cantidad <= 1,
                                        'bg-amber-50 text-amber-600 border-amber-200': Producto.cantidad >= 2 && Producto.cantidad <= 4,
                                        'bg-emerald-50 text-emerald-600 border-emerald-200': Producto.cantidad >= 5
                                    }"
                                    class="flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border uppercase tracking-wide"
                                >
                                    <i class="bi" :class="{
                                        'bi-x-circle-fill': Producto.cantidad <= 1,
                                        'bi-exclamation-triangle-fill': Producto.cantidad >= 2 && Producto.cantidad <= 4,
                                        'bi-check-circle-fill': Producto.cantidad >= 5
                                    }"></i>
                                    
                                    </span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        <div class="px-4 py-4 bg-gray-50 border-t flex flex-col sm:flex-row justify-between items-center gap-3 text-sm">
            <span class="text-gray-500">Página {{ paginacion.current_page }} de {{ paginacion.last_page }}</span>
            <div class="flex gap-2">
                <button @click="ListarProductosStock(paginacion.current_page - 1)" :disabled="!paginacion.prev_page_url" class="px-4 py-2 border rounded-lg bg-white disabled:opacity-50">Ant</button>
                <button @click="ListarProductosStock(paginacion.current_page + 1)" :disabled="!paginacion.next_page_url" class="px-4 py-2 border rounded-lg bg-white disabled:opacity-50">Sig</button>
            </div>
        </div>
        
        </div>
        </div>
  </AuthenticatedLayout>


 

  
  
</template>
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
</script>
<script>
  
  import axios from 'axios';
  import Swal from 'sweetalert2';
  import * as XLSX from 'xlsx';

  export default {
    data() {
      return {
        Productos : [],
        Buscar : '',
        paginacion: {},
        SeccionSeleccionada : '',
      
      };
    },
    methods: {
    formatearMoneda(valor) {
        return new Intl.NumberFormat('es-CO', {
            style: 'currency',
            currency: 'COP',
            minimumFractionDigits: 0, // Esto quita los ",00"
            maximumFractionDigits: 0
        }).format(valor);
    },
     ListarProductosStock(page = 1) { 
            this.errorMensaje = '';

            axios.get('ListarProductosStock', {
                params: { 
                    Buscar: this.Buscar,
                    page: page,
                    SeccionSeleccionada : this.SeccionSeleccionada,
                }
            })
            .then((response) => {
               
                this.Productos = response.data.data;
                this.paginacion = response.data; 

                if (this.productos.length === 0) {
                    this.errorMensaje = 'No se encontraron productos.';
                }
            })
            .catch((error) => {
                this.errorMensaje = 'Ocurrió un error.';
            });
    },
    
  },
  mounted() {
       this.ListarProductosStock()
    },
  };
  </script>
<style>
  .botonmodal{
    color: black;
  }

</style>