<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Clientes extends Model
{
    protected $table = 'Clientes'; 
    protected $primaryKey = 'id_cliente';
    public $timestamps = false;

    // Estos son los campos que permites insertar o editar masivamente
    protected $fillable = [
        'nombre_cliente', 
        'documento_cliente', 
        'fecha_entrada_cliente',
        
    ];
}
