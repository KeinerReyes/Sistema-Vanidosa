<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    //
    protected $table = 'facturas';
    protected $primaryKey = 'id_factura';
    public $timestamps = false; // Desactivamos porque usamos nuestra propia columna

    protected $casts = [
        'productos' => 'array',
    ];

    protected $fillable = ['productos', 'metodo_pago', 'total', 'fecha_creacion'];
}
