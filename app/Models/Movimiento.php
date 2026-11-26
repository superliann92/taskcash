<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Movimiento
 * 
 * @property int $id_movimiento
 * @property int $id_usuario
 * @property int $id_categoria
 * @property int|null $id_recurrencia
 * @property Carbon|null $fecha_programada
 * @property string $concepto
 * @property float $valor
 * @property Carbon $fecha
 * @property string|null $descripcion
 * @property Carbon $fecha_registro
 * @property bool $estado
 * 
 * @property Usuario $usuario
 * @property Categorium $categorium
 * @property Recurrencium|null $recurrencium
 * @property Pago|null $pago
 *
 * @package App\Models
 */
class Movimiento extends Model
{
	protected $table = 'movimiento';
	protected $primaryKey = 'id_movimiento';
	public $timestamps = false;

	protected $casts = [
		'id_usuario' => 'int',
		'id_categoria' => 'int',
		'id_recurrencia' => 'int',
		'fecha_programada' => 'datetime',
		'valor' => 'float',
		'fecha' => 'datetime',
		'fecha_registro' => 'datetime',
		'estado' => 'bool'
	];

	protected $fillable = [
		'id_usuario',
		'id_categoria',
		'id_recurrencia',
		'fecha_programada',
		'concepto',
		'valor',
		'fecha',
		'descripcion',
		'fecha_registro',
		'estado'
	];

	public function usuario()
	{
		return $this->belongsTo(Usuario::class, 'id_usuario');
	}

	public function categorium()
	{
		return $this->belongsTo(Categorium::class, 'id_categoria');
	}

	public function recurrencium()
	{
		return $this->belongsTo(Recurrencium::class, 'id_recurrencia')
					->where('recurrencia.id_recurrencia', '=', 'movimiento.id_recurrencia')
					->where('recurrencia.id_usuario', '=', 'movimiento.id_usuario');
	}

	public function pago()
	{
		return $this->hasOne(Pago::class, 'id_movimiento');
	}
}
