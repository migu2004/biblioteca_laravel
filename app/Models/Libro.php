<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    // Aquí suele ir tu variable $fillable con los campos de la tabla
    protected $fillable = ['titulo', 'autor', 'isbn', 'cantidad'];

    // 👇 ¡Aquí va la nueva función! Adentro de la clase Libro
    public function prestamos()
    {
        return $this->hasMany(Prestamo::class);
    }
}