<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';

    protected $fillable = [
        'nombre',
        'categoria',
        'descripcion',
        'precio',
        'stock',
        'origen',
    ];

    // Relacion con pedidos donde se solicito este producto
    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }
}

