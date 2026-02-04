<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class animal extends Model
{
    protected $table = 'animales'; //Fuerza a conectarse a una tabla especifica (la de animales). Esto se hace para asegurar que entrara a esa base de datos.
    
    protected $fillable = ['nombre', 'tipo', 'peso', 'enfermedad', 'comentarios', 'dueno_id']; //Indica que columnas se pueden rellenar desde un json en Postman. Sin esto, al hacer un put daria fallo
    
}
