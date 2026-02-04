<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class dueno extends Model
{
    protected $table = 'duenos'; //Fuerza a conectarse a una tabla especifica (la de dueños). Esto se hace para asegurar que entrara a esa base de datos.
    
    protected $fillable = ['nombre', 'apellido']; //Indica que columnas se pueden rellenar desde un json en Postman. Sin esto, al hacer un put daria fallo
    
    public function animales() {
        return $this->hasMany(Animal::class); //La relacion de que un dueño tiene muchso animales
    }
}