<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categoria';

    protected $primaryKey = 'id_categoria';

    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'nombre',
        'tipo_movimiento',
        'descripcion',
        'estado'
    ];
}