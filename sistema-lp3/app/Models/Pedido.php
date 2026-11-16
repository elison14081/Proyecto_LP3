<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    protected $table = 'pedidos';

    protected $fillable = [
        'codigo',
        'user_id',
        'producto_id',
        'nombre_producto',
        'cantidad',
        'precio_unitario',
        'total',
        'direccion_envio',
        'estado',
        'notas',
    ];

    // Usuario que realizo el pedido
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Producto artesanal asociado al pedido (si aplica)
    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}

