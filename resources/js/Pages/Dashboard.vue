<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Keinova"/>
    <AuthenticatedLayout>
        <div class="max-w-7xl mx-auto p-6 grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-6">
                
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex gap-2">
                    <input 
                        type="text" 
                        placeholder="Buscar producto por referencia..." 
                        class="w-full p-3 rounded-xl border border-gray-200 outline-none"
                        v-model="BuscarReferencia"
                        @keyup.enter="BusquedaProducto"
                    />
                    <button class="bg-gray-900 px-5 rounded-xl flex items-center justify-center hover:bg-gray-800 transition-all" @click="BusquedaProducto">
                        <i class="bi bi-search font-black text-white text-2xl"></i>
                    </button>
                </div>
            </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="p-4 font-bold text-gray-600">id</th>
                                <th class="p-4 font-bold text-gray-600">Nombre</th>
                                <th class="p-4 font-bold text-gray-600">Referencia</th>
                                <th class="p-4 font-bold text-gray-600">Precio</th>
                                <th class="p-4 font-bold text-gray-600">Cantidad</th>
                                <th class="p-4 font-bold text-gray-600 text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b" v-for="Producto in Carrito">
                                 <td class="p-4">{{ Producto.id }}</td>
                                 <td class="p-4">{{ Producto.nombre }}</td>
                                 <td class="p-4">{{ Producto.referencia }}</td>
                                 <td class="p-4">
                                    {{ formatearMoneda(Producto.precioV * Producto.cantidad) }}
                                </td>
                                <td class="p-4">
                                   <input 
                                        type="number" 
                                        v-model.number="Producto.cantidad" 
                                        min="1" 
                                        class="w-16 p-2 border border-gray-200 rounded-lg text-center font-bold focus:ring-2 focus:ring-amber-500 outline-none"
                                    />
                                </td>
                                <td class="p-4 text-center">
                                    <button class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition-all flex items-center gap-2" @click="EliminarProducto(Producto.id)">
                                        <i class="bi bi-trash font-bold text-lg"></i>
                                        Eliminar
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 h-fit">
                <h2 class="text-lg font-bold mb-4 text-gray-800">Factura</h2>
                    <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Método de Pago</label>
                    <div class="flex gap-2">
                        <!-- Botón Efectivo -->
                        <button 
                            @click="metodoPago = 'Efectivo'"
                            :class="metodoPago === 'Efectivo' 
                                ? 'border-emerald-500 bg-emerald-50 text-emerald-700' 
                                : 'border-gray-200 text-gray-600 hover:bg-gray-50'"
                            class="flex-1 py-2 text-sm font-semibold border rounded-xl transition-all">
                            Efectivo
                        </button>

                        <!-- Botón Transferencia -->
                        <button 
                            @click="metodoPago = 'Transferencia'"
                            :class="metodoPago === 'Transferencia' 
                                ? 'border-emerald-500 bg-emerald-50 text-emerald-700' 
                                : 'border-gray-200 text-gray-600 hover:bg-gray-50'"
                            class="flex-1 py-2 text-sm font-semibold border rounded-xl transition-all">
                            Transferencia
                        </button>

                        
                    </div>
                </div>

                

               <div class="border-t pt-4 space-y-2">
                    <!-- Descuento existente -->
                    <div class="flex justify-between items-center">
                        <span>Descuento</span>
                        <input type="number" v-model.number="descuento" class="w-20 p-1 border rounded text-right">
                    </div>
                    <hr>
                    <br>
                    <!-- NUEVO: Efectivo recibido -->
                   <div class="flex justify-between items-center">
                        <span class="text-gray-600">Efectivo recibido</span>
                        <input 
                            type="text" 
                            v-model="efectivoFormateado" 
                            @input="actualizarEfectivo" 
                            placeholder="0" 
                            class="w-32 p-1 border rounded text-right font-medium"
                        >
                    </div>

                    <!-- NUEVO: Cambio / Vuelto -->
                    <div class="flex justify-between items-center text-gray-700">
                        <span>Su cambio</span>
                        <span class="font-bold">{{ cambioDevolver }}</span>
                    </div>

                    <!-- Total existente -->
                    <div class="flex justify-between text-xl font-black text-amber-600 pt-2 border-t">
                        <span>Total</span>
                        <span>{{ totalGeneral }}</span>
                    </div>
                </div>

                <button class="w-full mt-6 py-3 bg-amber-600 text-white font-bold rounded-xl" @click="ConfirmarImpresion">
                    Finalizar Venta
                </button>
            </div>
        </div>
    </AuthenticatedLayout>

    <div class="modal fade" id="modalCliente" tabindex="-1" aria-labelledby="modalClienteLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-xl border-0 shadow-2xl">
      <div class="modal-header border-b-0 p-6 pb-0">
        <h5 class="modal-title font-bold text-xl" id="modalClienteLabel">Agregar Nuevo Cliente</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body p-6">
        <form class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
            <input type="text" class="w-full border-gray-300 rounded-lg shadow-sm" placeholder="Nombre completo" v-model="Nombre">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Cedula</label>
            <input type="text" class="w-full border-gray-300 rounded-lg shadow-sm" placeholder="Número de contacto" v-model="Cedula">
          </div>
        </form>
      </div>

      <div class="modal-footer border-0 p-6 pt-0 flex gap-2">
        <button type="button" class="px-4 py-2 text-gray-600 hover:text-gray-800 transition" data-bs-dismiss="modal">
          Cancelar
        </button>
        <button type="button" class="bg-black hover:bg-gray-800 text-white px-6 py-2 rounded-lg transition" @click="GuardarClientes">
          Guardar Cliente
        </button>
      </div>
    </div>
  </div>
    </div>
</template>
<script >
  import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
  import axios from 'axios';
  import Swal from 'sweetalert2';


  export default {
    data() {
      return {
      Nombre : '',
      Cedula : '',
      BuscarReferencia : '' ,
      Carrito : [],
      DocumentoCliente: '',
      descuento: 0,
      efectivoRecibido: 0,
      metodoPago: 'Efectivo'
      };
    },
    methods: {
    GuardarClientes() {
        if (!this.Nombre || !this.Cedula) {
            Swal.fire('Atención', 'Todos los campos son obligatorios', 'warning');
            return;
        }

        axios.post('/GuardarClientes', {
            Nombre: this.Nombre,
            Cedula: this.Cedula,
        })
        .then((response) => {
            Swal.fire('¡Éxito!', 'Cliente guardado correctamente', 'success');
            this.Nombre = '';
            this.Cedula = '';
        })
        .catch((error) => {
            // Por defecto, mensaje genérico
            let mensajeError = "Ocurrió un error inesperado";
            
            if (error.response) {
                // Caso 1: Error de Validación (422) - Laravel nos da los campos específicos
                if (error.response.status === 422) {
                    const errors = error.response.data.errors;
                    mensajeError = Object.values(errors)[0][0];
                } 
                // Caso 2: Error de servidor o base de datos (500)
                else if (error.response.data && error.response.data.message) {
                    mensajeError = error.response.data.message;
                }
            } else {
                // Caso 3: Error de conexión (ej. el servidor está apagado)
                mensajeError = "No se pudo conectar con el servidor.";
            }
            
            // Esto mostrará el error real que viene del servidor
            Swal.fire('Error', mensajeError, 'error');
            
            // OPCIONAL: Ver el error completo en consola para depurar mejor
            console.log("Error detallado:", error);
        });
    },
    BusquedaProducto() {
        // 1. Validación básica: no buscar si el campo está vacío
        if (!this.BuscarReferencia.trim()) {
            Swal.fire('Atención', 'Por favor, ingresa una referencia primero', 'warning');
            return;
        }

        // 2. Llamada al servidor
        axios.post('/BusquedaProducto', { 
            Buscar: this.BuscarReferencia 
        })
        .then(response => {
            const nuevoProducto = response.data.producto;
            
            // 3. Verificamos si el producto ya está en el carrito para solo sumar cantidad
            const productoExistente = this.Carrito.find(p => p.id === nuevoProducto.id);
            
            if (productoExistente) {
                // Si ya existe, aumentamos su cantidad en 1
                productoExistente.cantidad = parseInt(productoExistente.cantidad) + 1;
                Swal.fire({
                    icon: 'info',
                    title: 'Producto actualizado',
                    text: 'Se ha sumado 1 a la cantidad del producto ya existente.',
                    timer: 1500,
                    showConfirmButton: false
                });
            } else {
                // 4. Si es nuevo, asignamos cantidad inicial y lo agregamos
                nuevoProducto.cantidad = 1; 
                this.Carrito.push(nuevoProducto);
            }

            // 5. Limpiamos el buscador para la siguiente entrada
            this.BuscarReferencia = '';
        })
        .catch(error => {
            // Manejo de errores (si no se encuentra o hay error de servidor)
            let mensaje = "Producto no encontrado";
            if (error.response && error.response.data.message) {
                mensaje = error.response.data.message;
            }
            
            Swal.fire('Error', mensaje, 'error');
        });
    },
    EliminarProducto(idProducto) {
    this.Carrito = this.Carrito.filter(p => p.id !== idProducto);
    },
    formatearMoneda(valor) {
        return new Intl.NumberFormat('es-CO', {
            style: 'currency',
            currency: 'COP',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(valor);
    },
    VerificacionCliente() {
    if (!this.DocumentoCliente) {
        Swal.fire('Atención', 'Ingresa un número de documento', 'warning');
        return;
    }

    axios.get('/VerificacionCliente', {
        params: { 
            BuscarDocumento: this.DocumentoCliente 
        }
    })
    .then(response => {
        // Lógica si el cliente existe
        Swal.fire('¡Encontrado!', 'Cliente: ' + response.data.nombre, 'success');
    })
    .catch(error => {
        Swal.fire('Error', 'Cliente no encontrado o error en el sistema', 'error');
    });
    },

    obtenerTotalNumerico() {
        return this.Carrito.reduce((suma, item) => {
            return suma + (parseFloat(item.precioV) * parseInt(item.cantidad || 0));
        }, 0) - (this.descuento || 0); // Restamos el descuento numérico
    },
    actualizarEfectivo(e) {
        // Remover todo lo que no sea número
        let valorLimpio = e.target.value.replace(/\D/g, '');
        
        if (valorLimpio === '') {
            this.efectivoRecibido = 0;
            this.efectivoFormateado = '';
            return;
        }

        // Guardar el valor numérico real
        this.efectivoRecibido = parseInt(valorLimpio, 10);

        // Mostrar formateado con separadores de miles
        this.efectivoFormateado = Number(valorLimpio).toLocaleString('es-CO');
    },
    GuardarFactura(facturaPersonalizada = null, debeImprimir = false) {
                        // Si no se pasan datos personalizados, los armamos del estado actual
                        const facturaData = facturaPersonalizada || {
                            productos: this.Carrito,
                            metodo_pago: this.metodoPago,
                            total: this.obtenerTotalNumerico(),
                            descuento: this.descuento || 0
                        };

                        axios.post('/GuardarFacturas', facturaData)
                            .then((response) => {
                                Swal.fire({
                                    title: 'Éxito',
                                    text: response.data.message || 'Venta guardada correctamente',
                                    icon: 'success',
                                    confirmButtonText: 'Aceptar'
                                }).then(() => {
                                    // Recargamos la página cuando el usuario hace clic en Aceptar
                                    window.location.reload();
                                });

                                // Si indicó que quiere imprimir y viene del flujo donde no se imprimió antes
                                if (debeImprimir) {
                                    this.imprimirTicket(response.data.factura || facturaData);
                                }

                                // Limpiamos el carrito y campos
                                this.Carrito = [];
                                this.descuento = '';
                                this.metodoPago = '';
                            })
                            .catch((error) => {
                                console.error('Error completo:', error);
                                let mensaje = error.response?.data?.message || 'Ocurrió un error inesperado.';
                                
                                Swal.fire({
                                    title: 'Error',
                                    text: mensaje,
                                    icon: 'error',
                                    confirmButtonText: 'Entendido'
                                });
                            });
    },
    ConfirmarImpresion() {
            // Validamos que haya productos antes de abrir el modal
            if (!this.Carrito || this.Carrito.length === 0) {
                Swal.fire({
                    title: 'Carrito vacío',
                    text: 'Agrega productos antes de procesar la venta.',
                    icon: 'warning',
                    confirmButtonText: 'Entendido'
                });
                return;
            }

            Swal.fire({
                title: '¿Deseas imprimir la factura?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, imprimir',
                cancelButtonText: 'No, solo guardar',
                confirmButtonColor: '#d97706', 
                cancelButtonColor: '#6b7280'
            }).then((result) => {
                const facturaData = {
                    productos: this.Carrito,
                    metodo_pago: this.metodoPago,
                    total: this.obtenerTotalNumerico(),
                    descuento: this.descuento || 0
                };

                if (result.isConfirmed) {
                    // 1. Si dice que SÍ: Imprime de inmediato y luego guarda en la BD (sin re-imprimir)
                    this.imprimirTicket(facturaData);
                    this.GuardarFactura(facturaData, false);

                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    // 2. Si dice que NO: Solo guarda en la BD sin imprimir nada
                    this.GuardarFactura(facturaData, false);
                }
            });
    },
    imprimirTicket(venta) {
        console.log(venta);
            let ventanaImpresion = window.open('', '_blank', 'width=400,height=600');

            let filasProductos = '';
            if (venta.productos) {
                venta.productos.forEach(item => {
                    let precioVenta = Number(item.precioV || 0);
                    let cantidad = Number(item.cantidad || 0);
                    let subtotal = precioVenta * cantidad;
                    let nombreProducto = item.nombre || '';

                    filasProductos += '<tr>' +
                        '<td style="text-align: left; padding: 3px 0;">' + cantidad + 'x ' + nombreProducto + '</td>' +
                        '<td style="text-align: right; padding: 3px 0; vertical-align: top;">$' + subtotal.toLocaleString() + '</td>' +
                        '</tr>';
                });
            }

            let fechaActual = new Date().toLocaleDateString();
            let horaActual = new Date().toLocaleTimeString();
            let metodoPago = venta.metodo_pago || 'Efectivo';
            let totalVenta = Number(venta.total).toLocaleString();
            let descuentoVenta = venta.descuento ? Number(venta.descuento).toLocaleString() : '0';

            let contenidoHtml = '<html>' +
                '<head>' +
                    '<title>Ticket de Venta</title>' +
                    '<style>' +
                        'body { font-family: \'Courier New\', Courier, monospace; font-size: 12px; width: 250px; margin: 0 auto; color: #000; background: #fff; }' +
                        '.text-center { text-align: center; }' +
                        '.text-right { text-align: right; }' +
                        '.bold { font-weight: bold; }' +
                        '.divider { border-top: 1px dashed #000; margin: 8px 0; }' +
                        'table { width: 100%; border-collapse: collapse; border: none; }' +
                        'td, th { border: none; }' +
                        '.footer { margin-top: 15px; text-align: center; font-size: 11px; }' +
                    '</style>' +
                '</head>' +
                '<body>' +
                    '<div class="text-center">' +
                        '<span class="bold" style="font-size: 14px;">ADA SKIN & BODY CARE</span><br>' +
                        '<span>DIAMANTE DOS</span><br>' +
                        '<span>ADA San Martín, César</span><br>' +
                    '</div>' +
                    '<div class="divider"></div>' +
                    '<div>' +
                        '<strong>Fecha:</strong> ' + fechaActual + '<br>' +
                        '<strong>Hora:</strong> ' + horaActual + '<br>' +
                        '<strong>Pago:</strong> ' + metodoPago +
                    '</div>' +
                    '<div class="divider"></div>' +
                    '<table>' +
                        '<tbody>' +
                            filasProductos +
                        '</tbody>' +
                    '</table>' +
                    '<div class="divider"></div>' +
                    '<table>' +
                        '<tr>' +
                            '<td>Descuento:</td>' +
                            '<td class="text-right">-$' + descuentoVenta + '</td>' +
                        '</tr>' +
                        '<tr>' +
                            '<td class="bold" style="font-size: 14px;">TOTAL:</td>' +
                            '<td class="text-right bold" style="font-size: 14px;">$' + totalVenta + '</td>' +
                        '</tr>' +
                    '</table>' +
                   '<div class="divider"></div>' +
                    '<div class="footer">' +
                        '¡Gracias por tu compra!<br>' +
                        'Conserve este ticket para cambios.<br><br>' +
                        'Instagram: @ada.bodycare<br>' +
                        'WhatsApp: 3164416807' +
                    '</div>' +
                '</body>' +
                '</html>';

            ventanaImpresion.document.write(contenidoHtml);
            ventanaImpresion.document.close();

            setTimeout(() => {
                ventanaImpresion.print();
                ventanaImpresion.close();
            }, 300);
    }

  },
  mounted() {
       
       
    },
  computed: {
    totalGeneral() {
    // 1. Calcular el subtotal sumando los productos
    const subtotal = this.Carrito.reduce((suma, item) => {
            return suma + (parseFloat(item.precioV) * parseInt(item.cantidad || 0));
        }, 0);

        // 2. Aplicar el descuento (asegurándonos de que no sea negativo)
        const descuentoValor = parseFloat(this.descuento) || 0;
        const totalFinal = Math.max(0, subtotal - descuentoValor);

        // 3. Formatear para moneda colombiana
        return new Intl.NumberFormat('es-CO', {
            style: 'currency',
            currency: 'COP',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(totalFinal);
    },
    cambioDevolver() {
        const cambio = this.efectivoRecibido - this.obtenerTotalNumerico();
        if (isNaN(cambio) || this.efectivoRecibido <= 0) return '$0';
        return cambio > 0 ? `$${cambio.toLocaleString()}` : '$0';
    }
  }
  };
  </script>
<style scoped>

.container{
    padding-top:20px;
}

</style>