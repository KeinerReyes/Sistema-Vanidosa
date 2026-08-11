<?php

namespace App\Http\Controllers;
use App\Models\Inventario; // Si el modelo se llama Inventario
use Illuminate\Http\Request;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\InventarioImport;
use Illuminate\Support\Facades\DB;
use App\Exports\InventarioExport; 

class InventarioFController extends Controller
{
     public function index(){
          return Inertia::render('inventario');
     }

    public function GuardarProductos(Request $request) {
    try {
        $request->validate([
            'Nombre' => 'required',
            'Referencia' => 'required',
            'PrecioC' => 'required|numeric',
            'PrecioV' => 'required|numeric',
            'Cantidad' => 'required|integer',
        ]);
            $producto = new Inventario();
            $producto->Nombre = $request->Nombre;
            $producto->referencia = $request->Referencia; 
            $producto->precioC = $request->PrecioC;
            $producto->precioV = $request->PrecioV;
            $producto->cantidad = $request->Cantidad;
            $producto->fecha_entrada = now();
            $producto->save();

            return response()->json(['mensaje' => 'Guardado exitosamente']);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function ImportarExcel(Request $request)
    {
        $request->validate(['file' => 'required|mimes:xlsx,xls']);

        try {
            Excel::import(new InventarioImport, $request->file('file'));
            return response()->json(['mensaje' => 'Importación exitosa']);
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            // Esto captura los errores específicos de validación (ej: "La fila 2 tiene el nombre vacío")
            $failures = $e->failures();
            return response()->json(['error' => 'Error en la fila ' . $failures[0]->row() . ': ' . $failures[0]->errors()[0]], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error grave: ' . $e->getMessage()], 500);
        }
    }
    
    
    public function ListarProductos( Request $request) {

       $buscar = $request->Buscar;
      if ($buscar) {
            // Buscamos con paginación
            $Datos = Inventario::where('referencia', $buscar)->paginate(10);
        } else {
            // Listamos todo con paginación (10 items por página)
            $Datos = Inventario::paginate(10);
        }

            return $Datos;
    }

    public function EliminarProductos(Request $request) {
    
        $id = $request->id;
        $producto = Inventario::find($id);

        if ($producto) {
            $producto->delete();
            return response()->json(['success' => true, 'message' => 'Producto eliminado correctamente']);
        } else {
            return response()->json(['success' => false, 'message' => 'Producto no encontrado'], 404);
        }

    }

    public function ActualizarProducto(Request $request) {
        try {
            $datos = $request->input('Datos');
            $producto = Inventario::find($datos['id']);

            if (!$producto) {
                return response()->json(['message' => 'Producto no encontrado'], 404);
            }

            $producto->update([
                'nombre'        => $datos['nombre'],
                'referencia'    => $datos['referencia'],
                'precioC'       => $datos['precioC'],
                'precioV'       => $datos['precioV'],
                'cantidad'      => $datos['cantidad'],
            ]);

            return response()->json(['message' => '¡Actualizado correctamente!'], 200);
            
        } catch (\Exception $e) {
            // Esto captura errores de base de datos o de sintaxis
            return response()->json(['message' => 'Error en el servidor: ' . $e->getMessage()], 500);
        }
    }
    public function exportar(){
        // Cambia aquí también al instanciar la clase
        return Excel::download(new InventarioExport, 'reporte_inventario.xlsx');
    }



}
