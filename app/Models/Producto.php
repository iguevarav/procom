<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $casts = ['costo' => 'decimal:2', 'precio' => 'decimal:2', 'stock' => 'integer'];

    protected $fillable = [
        'nombre', 'descripcion', 'id_categoria', 'id_marca', 'costo', 'precio', 'stock', 'id_unidad', 'estado',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria');
    }

    public function marca()
    {
        return $this->belongsTo(Marca::class, 'id_marca');
    }

    public function unidad()
    {
        return $this->belongsTo(Unidad::class, 'id_unidad');
    }

    public function detallesOrdenCompra()
    {
        return $this->hasMany(OrdenCompraDetalle::class, 'producto_id');
    }
}
