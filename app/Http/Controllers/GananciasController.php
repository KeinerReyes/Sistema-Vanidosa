<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Factura;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GananciasController extends Controller
{
    public function index(){
          return Inertia::render('Ganancias');
     }

     public function getData(){
          $inicio = Carbon::today()->startOfDay();
          $fin = Carbon::today()->endOfDay();

          $facturasHoy = Factura::whereBetween('fecha_creacion', [$inicio, $fin])->get();

          $ventasProcesadas = [];
          $totales = ['ventas_hoy' => 0, 'ganancias_hoy' => 0, 'cantidad_hoy' => 0];

          foreach ($facturasHoy as $factura) {
               // Laravel ya convierte el JSON a array gracias a los $casts
               $items = $factura->productos; 

               if (is_array($items)) {
                    foreach ($items as $item) {
                         $nombre = $item['nombre'];
                         $cantidad = (int)$item['cantidad'];
                         $precioV = (float)$item['precioV'];
                         $precioC = (float)$item['precioC'];

                         // Acumuladores
                         $totales['ventas_hoy'] += ($precioV * $cantidad);
                         $totales['ganancias_hoy'] += (($precioV - $precioC) * $cantidad);
                         $totales['cantidad_hoy'] += $cantidad;

                         // Agrupar lista
                         if (!isset($ventasProcesadas[$nombre])) {
                         $ventasProcesadas[$nombre] = ['cantidad' => 0];
                         }
                         $ventasProcesadas[$nombre]['cantidad'] += $cantidad;
                    }
               }
          }

          return response()->json([
               'lista_productos' => $ventasProcesadas,
               'totales' => $totales
          ]);
     }

     public function PromedioDeDatos(){
     // Obtenemos todas las facturas (o podrías filtrar por fecha si prefieres)
          $facturas = \App\Models\Factura::all();
          
          $conteoProductos = [];

          foreach ($facturas as $factura) {
               $items = $factura->productos; // Laravel convierte el JSON a array automáticamente

               if (is_array($items)) {
                    foreach ($items as $item) {
                         $nombre = $item['nombre'];
                         $cantidad = (int)$item['cantidad'];

                         if (!isset($conteoProductos[$nombre])) {
                              $conteoProductos[$nombre] = 0;
                         }
                         $conteoProductos[$nombre] += $cantidad;
                    }
               }
          }

          // Ordenamos de mayor a menor para los más vendidos
          arsort($conteoProductos);

          // Obtenemos los 5 primeros (más vendidos)
          $masVendidos = array_slice($conteoProductos, 0, 5, true);

          // Obtenemos los 5 últimos (menos vendidos)
          $menosVendidos = array_slice($conteoProductos, -5, 5, true);

          return response()->json([
               'mas_vendidos' => $masVendidos,
               'menos_vendidos' => $menosVendidos
          ]);
     }
     public function getMonthlyEarnings(){
     // Obtenemos todas las facturas del año actual
          $facturas = \App\Models\Factura::whereYear('fecha_creacion', date('Y'))->get();
          
          // Inicializamos un array con los 12 meses
          $monthlyData = array_fill(1, 12, 0);

          foreach ($facturas as $factura) {
               $mes = (int)date('n', strtotime($factura->fecha_creacion));
               $items = $factura->productos; // Gracias al cast en el modelo

               if (is_array($items)) {
                    foreach ($items as $item) {
                         // Fórmula: (Precio Venta - Precio Compra) * Cantidad
                         $ganancia = (($item['precioV'] - $item['precioC']) * $item['cantidad']);
                         $monthlyData[$mes] += $ganancia;
                    }
               }
          }

          // Formateamos para el frontend
          $mesesNombres = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
          $resultado = [];
          
          foreach ($monthlyData as $mes => $valor) {
               $resultado[] = [
                    'month' => $mesesNombres[$mes - 1],
                    'value' => $valor,
                    // Calculamos el porcentaje basado en el mes más alto para la altura de la barra
                    'percentage' => (max($monthlyData) > 0) ? ($valor / max($monthlyData)) * 100 : 0
               ];
          }

          return response()->json($resultado);
     }
     
}
