<?php

namespace App\Exports;

use App\Models\Inventario; // <--- Importante: Que el nombre coincida con tu archivo en app/Models/
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class InventarioExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        // Asegúrate de que Inventario sea el nombre de tu modelo real
        return Inventario::select('nombre', 'referencia', 'precioC', 'precioV', 'cantidad', 'fecha_entrada')->get();
    }

    public function headings(): array
    {
        return ['Nombre', 'Referencia', 'Precio Compra', 'Precio Venta', 'Cantidad', 'Fecha Entrada'];
    }
}