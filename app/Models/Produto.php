<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Categoria;
class Produto extends Model
{
    protected $fillable = ['nome', 'preco', 'imagem'];

     public function categorias()
    {
        return $this->belongsToMany(Categoria::class);
    }
}

