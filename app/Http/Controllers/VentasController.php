<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Factura;
use App\Models\Inventario;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf; // IMPORTANTE: Esto soluciona "Undefined type Pdf"
use Illuminate\Support\Facades\Log; // IMPORTANTE: Esto soluciona "Undefined type Log"
use Exception;
use Carbon\Carbon;

class VentasController extends Controller
{
    public function Ventas(){
          return Inertia::render('ventas');
    }

    public function ListarFacturas(Request $request) {
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin    = $request->input('fecha_fin');
        $buscarId    = $request->input('buscarIdFactura'); 

        $query = Factura::query();

        // 1. Filtro por rango de fechas
        if ($fechaInicio && $fechaFin) {
            $inicio = $fechaInicio . ' 00:00:00';
            $fin    = $fechaFin . ' 23:59:59';
            $query->whereBetween('fecha_creacion', [$inicio, $fin]);
        }

        // 2. Filtro por ID de factura
        if ($buscarId) {
            $query->where('id', $buscarId)
                ->orWhere('id_factura', $buscarId);
        }

        // OBTENER TODAS LAS FACTURAS FILTRADAS (Sin paginar para el PDF y cálculos)
        $todasLasFacturas = $query->orderBy('fecha_creacion', 'desc')->get();
        
        $totalGananciasGeneral = 0;
        $totalVentasGeneral = 0; 
        $productosAgrupados = [];

        foreach ($todasLasFacturas as $factura) {
            foreach ($factura->productos ?? [] as $p) {
                $cant = (int)($p['cantidad'] ?? 0);
                $pV   = (float)($p['precioV'] ?? $p['precio'] ?? 0);
                $pC   = (float)($p['precioC'] ?? 0);
                $nombre = $p['nombre'] ?? 'Sin nombre';
                $referencia = $p['referencia'] ?? 'S/R';
                
                $totalVentaItem = $pV * $cant; 
                $gananciaIndividual = $totalVentaItem - ($pC * $cant);

                // Sumatorios generales para los totales del reporte
                $totalGananciasGeneral += $totalVentaItem; // Ojo: si esto es ventas totales o ganancias
                $totalVentasGeneral += $gananciaIndividual; // (Ajusta según lo que uses en tus variables)

                // --- AGRUPAR POR REFERENCIA O NOMBRE ---
                $claveAgrupacion = !empty($referencia) ? $referencia : $nombre;

                if (isset($productosAgrupados[$claveAgrupacion])) {
                    $productosAgrupados[$claveAgrupacion]['cantidad'] += $cant;
                    $productosAgrupados[$claveAgrupacion]['total_venta'] += $totalVentaItem;
                    $productosAgrupados[$claveAgrupacion]['ganancias'] += $gananciaIndividual;
                } else {
                    $productosAgrupados[$claveAgrupacion] = [
                        'nombre' => $nombre,
                        'referencia' => $referencia,
                        'cantidad' => $cant,
                        'p_compra' => $pC,
                        'p_venta' => $pV,
                        'total_venta' => $totalVentaItem,
                        'ganancias' => $gananciaIndividual,
                        'fecha' => $factura->fecha_creacion ?? $factura->created_at
                    ];
                }
            }
        }

        // 3. PAGINAR LAS FACTURAS PARA LA VISTA PRINCIPAL
        $facturas = $query->orderBy('fecha_creacion', 'desc')->paginate(10);
        $facturas->appends($request->all());

        return [
            'data'                  => $facturas->items(),       
            'current_page'          => $facturas->currentPage(),
            'last_page'             => $facturas->lastPage(),
            'total_paginas'         => $facturas->total(),
            'TotalGananciasGeneral' => $totalVentasGeneral,     // Tus variables actuales
            'TotalGananciasNetas'   => $totalGananciasGeneral,  // Tus variables actuales
            'todos_los_productos'   => array_values($productosAgrupados), // <--- Productos agrupados y sumados para el PDF
            'prev_page_url'         => $facturas->previousPageUrl(),
            'next_page_url'         => $facturas->nextPageUrl(),
        ];
    }
    
    public function devolverProducto(Request $request)
    {
        // Validamos que lleguen los datos necesarios
        $request->validate([
            'id_factura' => 'required',
            'id_producto' => 'required'
        ]);

        // 1. Buscamos la factura
        $factura = Factura::find($request->id_factura);
        
        if (!$factura) {
            return response()->json(['message' => 'Factura no encontrada.'], 404);
        }

        // 2. Buscamos el producto en el inventario para recuperar el stock
        $productoInventario = Inventario::where('id', $request->id_producto)
                                ->orWhere('referencia', $request->input('referencia'))
                                ->first();

        if (!$productoInventario) {
            return response()->json(['message' => 'El producto no existe en el inventario.'], 404);
        }

        // 3. Obtenemos el precio de venta para restarlo al total de la factura
        $precioVenta = $productoInventario->precioV ?? 0;
        $nuevoTotal = max(0, $factura->total - $precioVenta);
        
        $factura->total = $nuevoTotal;

        // 4. Manejo del JSON en la columna 'productos'
        // Decodificamos el JSON de la factura a un array de PHP
        $productosJson = is_string($factura->productos) ? json_decode($factura->productos, true) : $factura->productos;

        if (is_array($productosJson)) {
            foreach ($productosJson as $index => $item) {
                // Comparamos el ID del producto (asegúrate de que la clave sea 'id' en tu JSON)
                if (isset($item['id']) && $item['id'] == $request->id_producto) {
                    
                    // Si la cantidad en la factura es mayor a 1, le restamos 1
                    if (isset($item['cantidad']) && $item['cantidad'] > 1) {
                        $productosJson[$index]['cantidad'] -= 1;
                    } else {
                        // Si la cantidad es 1 o menor, eliminamos el producto por completo del JSON
                        unset($productosJson[$index]);
                    }
                    break;
                }
            }
            // Reindexamos el array y lo guardamos nuevamente como JSON
            $factura->productos = array_values($productosJson);
        }

        $factura->save();

        // 5. Devolvemos la unidad al inventario sumándola
        $productoInventario->cantidad += 1; 
        $productoInventario->save();

        return response()->json([
            'message' => 'Devolución procesada con éxito. Se actualizó el stock, el total y el JSON de productos.',
            'nuevo_total' => $nuevoTotal
        ]);
    }

    
}