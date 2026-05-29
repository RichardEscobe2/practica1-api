<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    // Agrega esta línea para permitir que Laravel guarde estos datos:
    protected $fillable = ['nombre', 'descripcion', 'precio', 'stock'];
}
