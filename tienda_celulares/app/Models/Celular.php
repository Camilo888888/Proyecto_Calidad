<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Celular extends Model
{
    protected $fillable = ['nombre','marca','precio','categoria_id','descripcion','imagen'];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
}

