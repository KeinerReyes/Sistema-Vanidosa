<template>
     <Head title="Keinova" />
    <AuthenticatedLayout>
    <div class="w-full max-w-7xl mx-auto p-4 md:p-6">
       
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                
        <!-- Grupo Izquierdo: Filtro de Fechas + Búsqueda por ID -->
        <div class="d-flex flex-wrap align-items-center gap-2">
            
            <!-- Filtro de Fechas -->
            <div class="d-flex align-items-center bg-white border rounded-pill shadow-sm py-1 px-3">
                <span class="text-muted small px-2">De</span>
                <input type="date" v-model="fechaInicio" class="form-control form-control-sm border-0 shadow-none bg-transparent" style="width: 120px;">
                
                <span class="text-muted border-start px-2">a</span>
                
                <input type="date" v-model="fechaFin" class="form-control form-control-sm border-0 shadow-none bg-transparent" style="width: 120px;">
                
                <button @click="ListarFacturas(1)" class="btn btn-dark btn-sm rounded-pill ms-2 px-3">
                    Filtrar
                </button>
            </div>

            <!-- Input de Búsqueda por ID de Factura con Lupa -->
           <div class="d-flex align-items-center bg-white border rounded-pill shadow-sm py-1 px-3" style="width: 190px;">
                <input 
                    type="text" 
                    v-model="buscarIdFactura" 
                    @keyup.enter="ListarFacturas(1)" 
                    placeholder="ID Factura..." 
                    class="form-control form-control-sm border-0 shadow-none bg-transparent p-0">
                
                <button 
                    @click="ListarFacturas(1)" 
                    class="btn btn-sm border-0 bg-transparent p-0 ms-2 text-muted" 
                    title="Buscar">
                    <i class="bi bi-search"></i>
                </button>
            </div>

        </div>
                        
        <!-- Grupo Derecho: Ganancias y Botón PDF -->
        <div class="d-flex align-items-center gap-3">
            <div class="text-end">
                <small class="text-muted d-block text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">Ganancias del mes</small>
                <span class="fw-bold fs-5">{{formatearMoneda(GananciasMES)}}</span>
            </div>
            
            <div class="text-end border-start ps-3">
                <small class="text-muted d-block text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">Ganancias netas del mes</small>
                <span class="fw-bold fs-5 text-success">{{formatearMoneda(Ganancias)}}</span>
            </div>

            <button 
                class="btn btn-danger rounded shadow-sm px-3 py-2" 
                title="Descargar PDF"
                @click="descargarPDF">
                <i class="bi bi-file-earmark-pdf text-white"></i>
            </button>
        </div>
        
    </div>
        <br>
       <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto w-full">
           <table class="w-full text-left border-collapse bg-white min-w-[900px]">
            <thead>
                <tr class="bg-gray-100 border-b border-gray-200">
                    <th class="p-4 font-bold text-gray-700 uppercase text-xs tracking-wider whitespace-nowrap">ID Factura</th>
                    <th class="p-4 font-bold text-gray-700 uppercase text-xs tracking-wider whitespace-nowrap">Método de pago</th>
                    <th class="p-4 font-bold text-gray-700 uppercase text-xs tracking-wider whitespace-nowrap text-right">Total Venta</th>
                    <th class="p-4 font-bold text-gray-700 uppercase text-xs tracking-wider whitespace-nowrap text-center">Productos</th>
                    <th class="p-4 font-bold text-gray-700 uppercase text-xs tracking-wider whitespace-nowrap text-center">Fecha</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <tr class="hover:bg-blue-50/50 transition-colors" v-for="factura in Facturas" :key="factura.id">
                    <!-- ID de la Factura -->
                    <td class="p-4 text-gray-800 font-semibold whitespace-nowrap">#{{ factura.id_factura}}</td>
                    
                    <!-- Método de pago -->
                    <td class="p-4 text-gray-900 font-medium whitespace-nowrap">{{ factura.metodo_pago }}</td>
                    
                    <!-- Total de la Factura -->
                    <td class="p-4 text-gray-900 font-mono text-right font-bold whitespace-nowrap">
                        ${{ Number(factura.total).toLocaleString('es-CO') }}
                    </td>
                    
                     <td class="p-4 text-gray-900 font-mono text-right font-bold whitespace-nowrap">
                        <button @click="verProductosModal(factura.productos, factura.id_factura)" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                            <i class="bi bi-box-seam me-1"></i> Ver ({{ factura.productos ? factura.productos.length : 0 }})
                        </button>
                    </td>
                    <!-- Fecha de creación -->
                    <td class="p-4 text-gray-700 font-mono text-center whitespace-nowrap">
                        {{ formatearFecha(factura.fecha_creacion || factura.fecha) }}
                    </td>
                </tr>
            </tbody>
        </table>
        </div>

       <div class="px-4 py-4 bg-gray-50 border-t flex flex-col sm:flex-row justify-between items-center gap-3 text-sm">
            <span class="text-gray-500">Página {{ paginacion.current_page }} de {{ paginacion.last_page }}</span>
            <div class="flex gap-2">
                <button @click="ListarFacturas(paginacion.current_page - 1)" :disabled="!paginacion.prev_page_url" class="px-4 py-2 border rounded-lg bg-white disabled:opacity-50">Ant</button>
                <button @click="ListarFacturas(paginacion.current_page + 1)" :disabled="!paginacion.next_page_url" class="px-4 py-2 border rounded-lg bg-white disabled:opacity-50">Sig</button>
            </div>
        </div>
        </div>
     </div> 
    </AuthenticatedLayout>

    <!-- Modal para ver los productos de la factura -->
    <div class="modal fade" id="modalProductosFactura" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header bg-dark text-white rounded-top-4">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-box-seam me-2"></i> Productos de la Factura
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover table-borderless align-middle m-0" style="border: none !important;">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Nombre</th>
                                    <th class="border-0">Referencia</th>
                                    <th class="text-center border-0">Cantidad</th>
                                    <th class="text-right border-0">P. Compra</th>
                                    <th class="text-right border-0">P. Venta</th>
                                    <th class="text-center border-0">Ganancias</th>
                                    <th class="text-center border-0">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="producto in productosSeleccionados" :key="producto.id">
                                    <td class="fw-bold text-dark border-0">{{ producto.nombre }}</td>
                                    <td class="fw-semibold text-muted border-0">{{ producto.referencia || 'N/A' }}</td>
                                    <td class="text-center font-mono border-0">{{ producto.cantidad }}</td>
                                    <td class="text-right font-mono border-0">
                                        ${{ ((producto.precioC || 0) * producto.cantidad).toLocaleString('es-CO') }}
                                    </td>
                                    <td class="text-right font-mono border-0">
                                        ${{ ((producto.precioV || producto.precio || 0) * producto.cantidad).toLocaleString('es-CO') }}
                                    </td>
                                    <td class="text-center font-mono fw-bold text-success border-0">
                                        ${{ (((producto.precioV || producto.precio || 0) - (producto.precioC || 0)) * producto.cantidad).toLocaleString('es-CO') }}
                                    </td>
                                    <td class="text-center border-0">
                                        <div class="d-flex justify-content-center gap-2">
                                           
                                            <!-- Botón de Devolución -->
                                            <button @click="devolverProducto(producto)" class="btn btn-sm btn-light text-warning rounded-circle p-2 shadow-sm" title="Devolución">
                                                <i class="bi bi-arrow-counterclockwise"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-secondary btn-sm px-4 rounded-pill" data-bs-dismiss="modal">Cerrar</button>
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
  import jsPDF from 'jspdf';
  import 'jspdf-autotable';
  import autoTable from 'jspdf-autotable'
  import * as bootstrap from 'bootstrap';

  export default {
    data() {
      return {
        Facturas : [],
        FacturasPfd: [],
        fechaInicio: '', 
        fechaFin: '',
        paginacion: {  },
        Ganancias: 0,
        cantidadADevolver : 1,
        productoADevolver : [],
        GananciasMES : 0,
        buscarIdFactura : '',
        productosSeleccionados: [],
        idFacturaActual: '',
        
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
    formatearFecha(fechaISO) {
        const fecha = new Date(fechaISO);
        
        // Opciones para el formato de fecha
        const opcionesFecha = { day: 'numeric', month: 'long', year: 'numeric' };
        // Opciones para la hora
        const opcionesHora = { hour: 'numeric', minute: '2-digit', hour12: true };
        
        const fechaFormateada = fecha.toLocaleDateString('es-ES', opcionesFecha);
        const horaFormateada = fecha.toLocaleTimeString('es-ES', opcionesHora);
        
        return `${fechaFormateada} a las ${horaFormateada}`;
    },
    ListarFacturas(page = 1) {
        this.errorMensaje = '';

        axios.get('/ListarFacturas', {
            params: {
                page: page,
                fecha_inicio: this.fechaInicio,
                fecha_fin: this.fechaFin,
                buscarIdFactura : this.buscarIdFactura
            }
        })
        .then((response) => {
            this.Facturas = response.data.data;
            this.FacturasPfd = response.data.todos_los_productos;
            this.Ganancias = response.data.TotalGananciasNetas;  
            this.GananciasMES = response.data.TotalGananciasGeneral;
            this.paginacion = response.data;
        })
        .catch((error) => {
            console.error(error);
            this.errorMensaje = 'Ocurrió un error al cargar las ventas.';
        });
    },
    descargarPDF() {
            const doc = new jsPDF();

            doc.setFontSize(14);
            doc.text("Reporte de Ventas y Productos Agrupados", 14, 15);

            // Subtítulo con fechas si están filtradas
            if (this.fechaInicio && this.fechaFin) {
                doc.setFontSize(10);
                doc.setTextColor(100);
                doc.text(`Período: ${this.fechaInicio} al ${this.fechaFin}`, 14, 22);
            }

            const totalVentasMes = this.GananciasMES; 
            const totalGananciasNetas = this.Ganancias; 

            // Generamos la tabla con los productos agrupados
            autoTable(doc, {
                head: [['Referencia', 'Nombre del Producto', 'Cant. Total', 'P. Venta U.', 'Total Venta', 'Ganancias Netas']],
                body: (this.FacturasPfd || []).map(item => [
                    item.referencia || 'N/A',
                    item.nombre,
                    item.cantidad,
                    "$" + (Number(item.p_venta) || 0).toLocaleString(),
                    "$" + (Number(item.total_venta) || 0).toLocaleString(),
                    "$" + (Number(item.ganancias) || 0).toLocaleString()
                ]),
                startY: 28, 
                theme: 'striped',
                styles: { fontSize: 8 },
                headStyles: { fillColor: [33, 37, 41] }, // Encabezado oscuro profesional
                foot: [
                    [
                        '', '', '', 
                        'Ventas del Filtro:', 
                        '$' + (Number(totalVentasMes) || 0).toLocaleString(), 
                        ''
                    ],
                    [
                        '', '', '', 
                        'Ganancias Netas:', 
                        '', 
                        '$' + (Number(totalGananciasNetas) || 0).toLocaleString()
                    ]
                ],
                footStyles: {
                    fillColor: [240, 240, 240],
                    textColor: [0, 0, 0],
                    fontStyle: 'bold'
                }
            });

            doc.save('reporte_productos_agrupados.pdf');
        },
    verProductosModal(productos, id) {
            this.productosSeleccionados = productos || [];
            this.idFacturaActual = id; // Aquí ya viene el ID limpio (ej. 1, 5, etc.)
            console.log("ID de factura capturado:", this.idFacturaActual);

            let modalElement = document.getElementById('modalProductosFactura');
            if (modalElement) {
                let modal = new bootstrap.Modal(modalElement);
                modal.show();
            }
    },
    // Función para hacer la devolución enviando id_factura e id del producto al servidor
   devolverProducto(producto) {
       
        const datosDevolucion = {
            id_factura: this.idFacturaActual, // ID de la factura actual
            id_producto: producto.id          // ID del producto que se está devolviendo
        };

        console.log("Enviando datos:", datosDevolucion);

        Swal.fire({
            title: '¿Deseas procesar la devolución?',
            text: `Se procesará la devolución del producto: ${producto.nombre || 'Seleccionado'}`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, devolver',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#d97706',
            cancelButtonColor: '#6b7280'
        }).then((result) => {
            if (result.isConfirmed) {
                // CAMBIADO DE axios.get A axios.post
                axios.post('/devolver-producto', datosDevolucion)
                    .then((response) => {
                        Swal.fire({
                            title: 'Éxito',
                            text: response.data.message || 'Devolución procesada correctamente',
                            icon: 'success',
                            confirmButtonText: 'Aceptar'
                        }).then(() => {
                            // Actualizamos la página para reflejar los cambios en el inventario
                            window.location.reload();
                        });
                    })
                    .catch((error) => {
                        console.error('Error completo:', error);
                        let mensaje = error.response?.data?.message || 'Ocurrió un error al procesar la devolución.';
                        
                        Swal.fire({
                            title: 'Error',
                            text: mensaje,
                            icon: 'error',
                            confirmButtonText: 'Entendido'
                        });
                    });
            }
        });
    }
    
  },
  mounted() {
       this.ListarFacturas()
    },
  };
  </script>