<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventario extends Model
{
    use HasFactory;

    // Esta es la tabla que debe estar en tu base de datos
    protected $table = 'productos'; 

    // Estos son los campos que permites insertar o editar masivamente
    protected $fillable = [
        'nombre', 
        'referencia', 
        'precioC', 
        'precioV', 
        'cantidad', 
        'fecha_entrada'
    ];

    // Opcional: Si no usas las columnas created_at y updated_at, pon esto en false
    // public $timestamps = true; 
}