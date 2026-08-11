<template>
   <Head title="Keinova" />
  <AuthenticatedLayout>
    <div class="p-6 bg-gray-50 min-h-screen">

      <!-- Grid Principal -->
      <div class="grid grid-cols-12 gap-6">
        
        <!-- Columna Izquierda: Tarjetas de Resumen -->
        <div class="col-span-3 grid grid-cols-2 gap-4">
              <div class="bg-white p-4 rounded-lg shadow-sm border col-span-1">
               <p class="text-sm text-gray-500">Total Ventas Hoy</p>
               <h2 class="text-xl font-bold">{{ formatearMoneda(Ventas) }}</h2>
              </div>
              <!-- Repetir estructura para las otras 3 tarjetas pequeñas -->
              <div class="bg-white p-4 rounded-lg shadow-sm border col-span-1">
               <p class="text-sm text-gray-500">Ganancias Totales Hoy</p>
               <h2 class="text-xl font-bold text-green-600">{{formatearMoneda(gananciasTotales)}}</h2>
              </div>
              <div class="bg-white p-4 rounded-lg shadow-sm border col-span-1">
               <p class="text-sm text-gray-500">Productos Vendidos Hoy</p>
               <h2 class="text-xl font-bold text-gray-800">{{ productosHoy }}</h2>
              </div>
        </div>

        <div class="col-span-9 grid grid-cols-2 gap-6">
              
              <div class="bg-white p-6 rounded-lg shadow-sm border">
              <h3 class="font-bold mb-4 text-gray-800">Productos Más Vendidos</h3>
              <div class="space-y-4">
              <div v-for="(cantidad, nombre) in masVendidos" :key="nombre" class="flex justify-between items-center border-b pb-2">
                     <span class="text-sm text-gray-600">{{ nombre }}</span>
                     <span class="font-semibold text-gray-800">{{ cantidad }} unidades</span>
              </div>
              </div>
              </div>

              <div class="bg-white p-6 rounded-lg shadow-sm border">
              <h3 class="font-bold mb-4 text-gray-800">Productos Menos Vendidos</h3>
              <div class="space-y-4">
              <div v-for="(cantidad, nombre) in menosVendidos" :key="nombre" class="flex justify-between items-center border-b pb-2">
                     <span class="text-sm text-gray-600">{{ nombre }}</span>
                     <span class="font-semibold text-gray-800">{{ cantidad }} unidades</span>
              </div>
              </div>
              </div>

       </div>
       
      </div>
      <br>
    
        <div class="bg-white p-8 rounded-lg shadow-sm border w-full">
              <h3 class="font-bold mb-8 text-gray-800">Ganancias Netas Anuales</h3>
              
              <div class="flex items-end justify-between h-56 space-x-4 border-b border-gray-100">
              
              <div 
              v-for="item in monthlyEarnings" 
              :key="item.month" 
              class="flex flex-col items-center flex-1 h-full justify-end relative" 
              >
              <span 
                     class="text-[10px] font-bold text-gray-700 mb-1"
              >
                     ${{ item.value > 0 ? item.value.toLocaleString() : '0' }}
              </span>

              <div 
                     class="w-full bg-green-500 rounded-t hover:bg-green-600 transition-all duration-300 min-h-[4px]"
                     :style="{ height: `${item.percentage > 0 ? item.percentage : 2}%` }"
              >
              </div>
              
              <span class="text-xs text-gray-500 mt-3 font-medium">{{ item.month }}</span>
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
       productosHoy: 0,
       Ventas: 0,
       gananciasTotales: 0,
       masVendidos: {},
       menosVendidos: {},
       monthlyEarnings: {}
      
      };
    },
    methods: {
    async Datos() {
        try {
            const response = await axios.get('/dashboard-data');
            const data = response.data;

            this.Ventas = data.totales.ventas_hoy;
            this.gananciasTotales = data.totales.ganancias_hoy;
            this.productosHoy = data.totales.cantidad_hoy;
            this.listaProductos = Object.keys(data.lista_productos).map(key => ({
                nombre: key,
                ...data.lista_productos[key]
            }));

        } catch (error) {
            console.error("Error al cargar los datos del dashboard:", error);
         
        }
    },
    formatearMoneda(valor) {
        return new Intl.NumberFormat('es-CO', {
            style: 'currency',
            currency: 'COP',
            minimumFractionDigits: 0, // Esto quita los ",00"
            maximumFractionDigits: 0
        }).format(valor);
    },
    async PromedioDeDatos() {
            try {
                const response = await axios.get('/PromedioDeDatos');
                this.masVendidos = response.data.mas_vendidos;
                this.menosVendidos = response.data.menos_vendidos;
            } catch (error) {
                console.error("Error al cargar los datos:", error);
            }
    },
    async fetchMonthlyEarnings() {
        try {
            const response = await axios.get('/getMonthlyEarnings');
            console.log("Datos recibidos:", response.data);
            this.monthlyEarnings = response.data; // Aquí los datos vienen ya calculados
        } catch (error) {
            console.error("Error al cargar ganancias mensuales", error);
        }
    } 
     
    
  },
  mounted() {
       this.Datos();
       this.PromedioDeDatos();
       this.fetchMonthlyEarnings();
      
    },
  };
  </script>
<style>
  .botonmodal{
    color: black;
  }

</style>