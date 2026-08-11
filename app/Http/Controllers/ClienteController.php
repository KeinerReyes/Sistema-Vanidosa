<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Clientes; // Si el modelo se llama Inventario
use App\Models\Inventario; 
use App\Models\Factura; 
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class ClienteController extends Controller
{

    public function GuardarClientes(Request $request) {
        try {
            $request->validate([
                'Nombre' => 'required',
                'Cedula' => 'required|unique:clientes,documento_cliente|digits_between:1,10',
            ]);

            $cliente = new \App\Models\Clientes(); // Asegura la ruta completa
            $cliente->nombre_cliente = $request->Nombre;
            $cliente->documento_cliente = $request->Cedula; 
            $cliente->fecha_entrada_cliente = now();
            
            $cliente->save();

            return response()->json(['message' => 'Cliente guardado correctamente'], 200);
            
        } catch (\Exception $e) {
            // Esto te dirá el error real en la consola de Chrome (F12 > Network)
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function BusquedaProducto(Request $request){

       
        $producto = \App\Models\Inventario::where('referencia', $request->Buscar)->first();

        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        
        return response()->json([
            'message' => 'Producto encontrado',
            'producto' => $producto
        ], 200);

    }

    public function VerificacionCliente(Request $request){
                $request->validate([
                    'BuscarDocumento' => 'required|digits_between:1,10'
                ]);

                $cliente = \App\Models\Clientes::where('documento_cliente', $request->BuscarDocumento)->first();

                if ($cliente) {
                    return response()->json([
                        'nombre' => $cliente->nombre_cliente, // Asegúrate que el campo en tu BD sea nombre_cliente
                        'documento' => $cliente->documento_cliente,
                        'id' => $cliente->id
                    ], 200);
                }

                return response()->json(['message' => 'Cliente no registrado'], 404);
    }

     public function GuardarFacturas(Request $request){
        $validated = $request->validate([
            'productos' => 'required|array',
            'metodo_pago' => 'required|string',
            'total' => 'required|numeric',
        ]);

        DB::beginTransaction();

        try {

            foreach ($request->productos as $producto) {

                $inventario = Inventario::where('id', $producto['id'])
                    ->where('referencia', $producto['referencia'])
                    ->first();

                if (!$inventario) {
                    throw new \Exception(
                        "No se encontró el producto {$producto['nombre']}."
                    );
                }

                if ($inventario->cantidad <= 0) {
                    throw new \Exception(
                        "El producto {$producto['nombre']} está agotado."
                    );
                }

                if ($inventario->cantidad < $producto['cantidad']) {
                    throw new \Exception(
                        "El producto {$producto['nombre']} solo tiene {$inventario->cantidad} unidades disponibles y estás intentando vender {$producto['cantidad']}."
                    );
                }

                $inventario->cantidad -= $producto['cantidad'];
                $inventario->save();
            }

            Factura::create([
                'productos' => $request->productos,
                'metodo_pago' => $request->metodo_pago,
                'total' => $request->total
            ]);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Factura guardada correctamente.'
            ], 200);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
}
