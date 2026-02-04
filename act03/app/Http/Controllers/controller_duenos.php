<?php

namespace App\Http\Controllers;

use App\Models\dueno;
use Illuminate\Http\Request;

class controller_duenos extends Controller
{
    //Muestra los animales
    public function listar()
    {
        return dueno::with('animales')->get(); // Esto devolvera los dueños con sus animales
    }

    // Añade un animal
    public function crear(Request $request)
    {
        $request->validate([ // nombre y apellidos obligatorios (que no son nullable)
            'nombre' => 'required',
            'apellido' => 'required'
        ]);

        return dueno::create($request->all()); //Añade a la tabla
    }

    //Elimina un animal
    public function eliminar($id)
    {
        $dueno = dueno::find($id); //Busca el id escrito en postman
        if (!$dueno) return response()->json(['error' => 'No encontrado'], 404); //Si no encuentra el id escrito, muestra un error 404
        
        $dueno->delete(); // Esto activara la eliminacion en cascada de sus animales
        return response()->json(['mensaje' => 'Dueño y sus animales eliminados']); //Muestra un mensaje
    }
}
