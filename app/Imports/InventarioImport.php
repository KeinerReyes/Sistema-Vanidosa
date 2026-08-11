<?php

namespace App\Imports;

use App\Models\Inventario;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows; // <--- ESTO ES LO QUE NECESITAS

class InventarioImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows
{
    public function model(array $row)
    {
        // Esta función convierte 1111,50 a 1111.50 automáticamente antes de guardar
        $precioC = str_replace(',', '.', $row['precioc']);
        $precioV = str_replace(',', '.', $row['preciov']);

        return new Inventario([
            'nombre'     => $row['nombre'],
            'referencia' => (string)$row['referencia'],
            'precioC'    => (float)$precioC,
            'precioV'    => (float)$precioV,
            'cantidad'   => $row['cantidad'],
            'fecha_entrada' => now(),
        ]);
    }

    public function rules(): array
    {
        return [
            'nombre'     => 'required',
            'referencia' => 'required',
            'precioc'    => 'required|numeric',
            'preciov'    => 'required|numeric',
            'cantidad'   => 'required|integer',
        ];
    }
}