
<template>
  <Head title="Keinova" />
  <AuthenticatedLayout>
    <div class="w-full max-w-7xl mx-auto p-4 md:p-6">
      
      <div class="mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
        
          <div class="relative w-full md:max-w-md">
              <!-- Input de búsqueda con padding derecho para que el texto no quede debajo del botón -->
              <input 
                  type="text" 
                  v-model="Buscar"
                  @keyup.enter="ListarProductos(1)"
                  placeholder="Buscar productos..." 
                  class="w-full pl-4 pr-12 py-3 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition-all shadow-sm text-gray-800 placeholder-gray-400"
              >
              
              <!-- Botón con icono perfectamente centrado -->
              <button 
                  @click="ListarProductos(1)" 
                  class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 bg-black text-white rounded-lg hover:bg-gray-800 transition-colors flex items-center justify-center shadow-sm"
                  title="Buscar"
              >
                  <i class="bi bi-search text-sm"></i>
              </button>
          </div>

          <div class="flex flex-wrap items-center gap-2 justify-center w-full md:w-auto">
              <input type="file" ref="fileInput" @change="subirExcel" class="hidden" accept=".xlsx, .xls">
              
              <button @click="$refs.fileInput.click()" class="bg-emerald-600 text-white px-4 py-2 rounded-lg flex items-center gap-2 hover:bg-emerald-700 transition">
                  <i class="bi bi-file-earmark-arrow-down"></i> Importar
              </button>

             <button @click="exportarExcel" class="bg-indigo-600 text-white px-4 py-2.5 rounded-lg font-semibold hover:bg-indigo-700 transition flex items-center gap-2 shadow-sm">
                <i class="bi bi-file-earmark-arrow-up"></i> Exportar
              </button>

              <button 
                type="button" 
                class="flex items-center justify-center w-12 h-12 bg-black text-white rounded-lg shadow-md transition-transform hover:scale-105"
                data-bs-toggle="modal" 
                data-bs-target="#modalProducto"
              >
                <i class="bi bi-plus text-3xl font-black leading-none"></i>
              </button>
          </div>
      </div>

      <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto w-full">
          <table class="w-full text-left border-collapse bg-white min-w-[700px]">
            <thead>
              <tr class="bg-gray-100 border-b border-gray-200">
                <th class="p-4 font-bold text-gray-700 uppercase text-xs tracking-wider">ID</th>
                <th class="p-4 font-bold text-gray-700 uppercase text-xs tracking-wider">Nombre</th>
                <th class="p-4 font-bold text-gray-700 uppercase text-xs tracking-wider">Referencia</th>
                <th class="p-4 font-bold text-gray-700 uppercase text-xs tracking-wider">P. Compra</th>
                <th class="p-4 font-bold text-gray-700 uppercase text-xs tracking-wider">P. Venta</th>
                
                <th class="p-4 font-bold text-gray-700 uppercase text-xs tracking-wider">Cantidad</th>
                <th class="p-4 font-bold text-gray-700 uppercase text-xs tracking-wider text-center">Acciones</th>
              </tr>
            </thead>
              <tbody class="divide-y divide-gray-200">
                  <tr v-for="producto in productos" :key="producto.id" class="hover:bg-blue-50/50 transition-colors">
                      <td class="p-4 text-gray-800 font-semibold">{{ producto.id }}</td>
                      <td class="p-4 text-gray-900 font-medium">{{ producto.nombre }}</td>
                      <td class="p-4 text-gray-700">{{ producto.referencia }}</td>
                       <td class="p-4 text-gray-700 font-mono">{{ formatearMoneda(producto.precioC) }}</td>
                      <td class="p-4 text-gray-700 font-mono">{{ formatearMoneda(producto.precioV) }}</td>
                   
                      <td class="p-4 text-gray-700 font-bold text-center">{{ producto.cantidad }}</td>
                      
                      <td class="p-4 flex justify-center items-center gap-2">
                          <button class="text-blue-600 hover:bg-blue-100 p-2 rounded-lg transition" @click="ActualizarProducto(producto)" data-bs-toggle="modal" data-bs-target="#modalEditarProducto">
                              <i class="bi bi-pencil-fill"></i>
                          </button>
                          <button class="text-red-600 hover:bg-red-100 p-2 rounded-lg transition" @click="EliminarProducto(producto.id)">
                              <i class="bi bi-trash-fill"></i>
                          </button>
                      </td>
                  </tr>
              </tbody>
          </table>
        </div>

       <div class="px-4 py-4 bg-gray-50 border-t flex flex-col sm:flex-row justify-between items-center gap-3 text-sm">
        <span class="text-gray-500">Página {{ paginacion.current_page }} de {{ paginacion.last_page }}</span>
          <div class="flex gap-2">
              <button @click="ListarProductos(paginacion.current_page - 1)" :disabled="!paginacion.prev_page_url" class="px-4 py-2 border rounded-lg bg-white disabled:opacity-50">Ant</button>
              <button @click="ListarProductos(paginacion.current_page + 1)" :disabled="!paginacion.next_page_url" class="px-4 py-2 border rounded-lg bg-white disabled:opacity-50">Sig</button>
          </div>
      </div>
      </div>
    </div>
  </AuthenticatedLayout>


  <div class="modal fade" id="modalProducto" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-xl border-0 shadow-2xl">
      
      <div class="modal-header border-b-0 p-6 pb-0">
        <h5 class="modal-title font-bold text-xl" id="modalLabel">Nuevo Producto</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body p-6">
        <form class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nombre del producto</label>
            <input type="text" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"  required v-model="Nombre">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Referencia</label>
            <input type="text" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required v-model="Referencia">
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Precio Compra</label>
              <input type="number" class="w-full border-gray-300 rounded-lg shadow-sm"  required v-model="PrecioC">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Precio Venta</label >
              <input type="number" class="w-full border-gray-300 rounded-lg shadow-sm"  required v-model="PrecioV">
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Cantidad</label >
            <input type="number" class="w-full border-gray-300 rounded-lg shadow-sm"  required v-model="Cantidad">
          </div>
        </form>
      </div>

      <div class="modal-footer border-0 p-6 pt-0 flex gap-2">
      <button 
        type="button" 
        class="px-4 py-2 text-gray-600 hover:text-gray-800 font-medium transition" 
        data-bs-dismiss="modal">
        Cancelar
      </button>
      <button 
      id="botonmodal"
      type="button" 
      class="bg-black hover:bg-gray-800 text-white px-6 py-2 rounded-lg font-medium shadow-md transition" 
      @click="GuardarProductos"
    >
      Guardar
    </button>
    </div>
      
    </div>
  </div>
  </div>

    <div class="modal fade" id="modalEditarProducto" tabindex="-1" aria-labelledby="modalLabelEdit" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-xl border-0 shadow-2xl">
        
        <div class="modal-header border-b-0 p-6 pb-0">
          <h5 class="modal-title font-bold text-xl" id="modalLabelEdit">Editar Producto</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

          <div class="modal-body p-6">
            <form class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nombre del producto</label>
                <input type="text" class="w-full border-gray-300 rounded-lg shadow-sm" v-model="productoSeleccionado.nombre">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Referencia</label>
                <input type="text" class="w-full border-gray-300 rounded-lg shadow-sm" v-model="productoSeleccionado.referencia">
              </div>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Precio Compra</label>
                  <input type="number" class="w-full border-gray-300 rounded-lg shadow-sm" v-model="productoSeleccionado.precioC">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Precio Venta</label>
                  <input type="number" class="w-full border-gray-300 rounded-lg shadow-sm" v-model="productoSeleccionado.precioV">
                </div>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Cantidad</label>
                <input type="number" class="w-full border-gray-300 rounded-lg shadow-sm" v-model="productoSeleccionado.cantidad">
              </div>
            </form>
        </div>

        <div class="modal-footer border-0 p-6 pt-0 flex gap-2">
          <button type="button" class="px-4 py-2 text-gray-600 hover:text-gray-800 font-medium transition" data-bs-dismiss="modal">
            Cancelar
          </button>
          <button 
            type="button" 
            class="bg-black hover:bg-gray-800 text-white px-6 py-2 rounded-lg font-medium shadow-md transition" 
          @click="guardarEdicion"
          >
            Guardar Cambios
          </button>
        </div>
        
      </div>
    </div>
  </div>
  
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
      errorMensaje: '',
      Nombre : '',
      Referencia: '',
      PrecioC: '',
      PrecioV:'',
      Cantidad:'',
      productos: [],
      Buscar : '',
      paginacion: {},
      productoSeleccionado: {    // El producto que se está editando actualmente
            id: '',
            nombre: '',
            referencia: '',
            precioC: '',
            precioV: '',
            cantidad: ''
        }
      };
    },
    methods: {
    GuardarProductos() {
      if (!this.Nombre) {
        Swal.fire('Atención', 'El campo Nombre está vacío', 'warning');
        return; 
    }
    if (!this.Referencia) {
        Swal.fire('Atención', 'El campo Referencia está vacío', 'warning');
        return;
    }
    if (!this.PrecioC) {
        Swal.fire('Atención', 'El campo Precio Compra está vacío', 'warning');
        return;
    }
    if (!this.PrecioV) {
        Swal.fire('Atención', 'El campo Precio Venta está vacío', 'warning');
        return;
    }
    if (!this.Cantidad) {
        Swal.fire('Atención', 'El campo Cantidad está vacío', 'warning');
        return;
    }

      axios.post('/GuardarP', {
        Nombre: this.Nombre,
        Referencia: this.Referencia,
        PrecioC: this.PrecioC,
        PrecioV: this.PrecioV,
        Cantidad: this.Cantidad,
      })
      .then((response) => {
        // Si Laravel responde con éxito
        Swal.fire('¡Éxito!', 'Producto guardado correctamente', 'success');
        this.ListarProductos();
        // Limpiar campos
        this.Nombre = '';
        this.Referencia = '';
        this.PrecioC = '';
        this.PrecioV = '';
        this.Cantidad = '';
      })
      .catch((error) => {
        Swal.fire('Error', 'No se pudo guardar', 'error');
        let mensajeError = "Error desconocido";
        if (error.response && error.response.data && error.response.data.message) {
            mensajeError = error.response.data.message;
        }
        
        // Esto mostrará el error real en tu pantalla
        Swal.fire('Error', mensajeError, 'error');
        console.log(error.response.data); // Míralo también en la consola
          });
    },
    ListarProductos(page = 1) { // Añadimos el parámetro page por defecto
            this.errorMensaje = '';

            axios.get('ListarProductos', {
                params: { 
                    Buscar: this.Buscar,
                    page: page // Enviamos la página solicitada
                }
            })
            .then((response) => {
                // Laravel al paginar pone los resultados en response.data.data
                this.productos = response.data.data;
                this.paginacion = response.data; // Guardamos todo el meta del paginador

                if (this.productos.length === 0) {
                    this.errorMensaje = 'No se encontraron productos.';
                }
            })
            .catch((error) => {
                this.errorMensaje = 'Ocurrió un error.';
            });
    },
    EliminarProducto(id) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: "¡Esta acción no se puede revertir!",
            icon: 'warning',
            showCancelButton: true,
            // Configuración de botones
            confirmButtonColor: '#dc2626', // Rojo intenso para eliminar
            cancelButtonColor: 'transparent', // Sin color de fondo
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            // Estilo extra para el botón de cancelar (le quitamos el borde y lo ponemos gris oscuro)
            customClass: {
                cancelButton: 'text-gray-600 font-bold border-none shadow-none hover:text-black'
            },
            buttonsStyling: true // Mantenemos el estilo de botones de Swal
        }).then((result) => {
            if (result.isConfirmed) {
                axios.post('/EliminarProductos', { id: id })
                .then((response) => {
                    Swal.fire('¡Eliminado!', 'El producto se eliminó correctamente.', 'success');
                    this.ListarProductos();
                })
                .catch((error) => {
                    Swal.fire('Error', 'No se pudo eliminar el producto.', 'error');
                });
            }
        });
    },
    ActualizarProducto(producto) {
      console.log(producto)
        this.productoSeleccionado = { ...producto };
    },
    guardarEdicion() {
        axios.post('/ActualizarProducto', { 
            ProductosS: this.productoSeleccionado.id, 
            Datos: this.productoSeleccionado 
        })
        .then(response => {
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: response.data.message,
                confirmButtonText: 'Aceptar'
            });
            
            this.ListarProductos();
            
        })
        .catch(error => {
            let mensajeError = 'Ocurrió un error inesperado.';

            // 1. Error de validación (422)
            if (error.response && error.response.status === 422) {
                const errors = error.response.data.errors;
                // Extrae el primer mensaje de error disponible
                mensajeError = Object.values(errors)[0][0];
            } 
            // 2. Error general del servidor (4xx, 5xx)
            else if (error.response) {
                mensajeError = error.response.data.message || 'Error en el servidor.';
            } 
            // 3. Error de red o configuración
            else {
                mensajeError = 'No se pudo conectar con el servidor.';
            }

            Swal.fire({
                icon: 'error',
                title: '¡Atención!',
                text: mensajeError,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Entendido'
            });
        });
    },
    subirExcel(event) {
    let file = event.target.files[0];
    let formData = new FormData();
    formData.append('file', file);

    axios.post('/ImportarExcel', formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
    })
    .then(response => {
        Swal.fire('¡Éxito!', 'Archivo importado con éxito', 'success');
        this.ListarProductos();
    })
    .catch(error => {
        Swal.fire('Error', 'No se pudo importar el archivo', 'error');
    });
    },
    exportarExcel() {
    // 1. Llamada a tu ruta de Laravel (asegúrate de que sea get o post según tu API)
    axios.get('/exportar-productos', {
        responseType: 'blob' // CRÍTICO: Esto le dice a Axios que el archivo es un binario
    })
    .then(response => {
        // 2. Crear un objeto URL con el archivo recibido
        const url = window.URL.createObjectURL(new Blob([response.data]));
        const link = document.createElement('a');
        
        link.href = url;
        link.setAttribute('download', 'Reporte_Productos.xlsx'); // Nombre del archivo
        document.body.appendChild(link);
        link.click();
        
        // 3. Limpieza
        document.body.removeChild(link);
        window.URL.revokeObjectURL(url);

        Swal.fire('¡Éxito!', 'Archivo exportado con éxito', 'success');
    })
    .catch(error => {
        console.error(error);
        Swal.fire('Error', 'No se pudo exportar el archivo', 'error');
    });
    },
    formatearMoneda(valor) {
        return new Intl.NumberFormat('es-CO', {
            style: 'currency',
            currency: 'COP',
            minimumFractionDigits: 0, // Esto quita los ",00"
            maximumFractionDigits: 0
        }).format(valor);
    },
    
  },
  mounted() {
       
        this.ListarProductos();
    },
  };
  </script>
<style>
  .botonmodal{
    color: black;
  }

</style>