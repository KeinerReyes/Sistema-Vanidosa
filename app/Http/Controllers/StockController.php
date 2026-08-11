<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Inventario;

class StockController extends Controller
{
    public function Stock(){
          return Inertia::render('stock');
    }
    public function ListarProductosStock(Request $request) {
    $buscar = $request->Buscar;
    $filtro = $request->SeccionSeleccionada;

    $query = Inventario::query();

    // Filtro por texto (usando LIKE para que sea más flexible)
    if ($buscar) {
        $query->where('referencia',  $buscar );
    }

    // Filtro por cantidad
    if (!empty($filtro)) {
        $query->where(function ($q) use ($filtro) {
            if ($filtro === 'agotado') {
                $q->where('cantidad', [0,1]);
            } 
            elseif ($filtro === 'pendiente') {
                $q->whereBetween('cantidad', [2, 4]);
            } 
            elseif ($filtro === 'excelente') {
                $q->where('cantidad', '>=', 5);
            }
        });
    }

    return $query->paginate(10);
    }
}
