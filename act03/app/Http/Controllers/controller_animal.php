<?php

namespace App\Http\Controllers;

use App\Models\animal;
use Illuminate\Http\Request;

class controller_animal extends Controller
{
    //Muestra todos los animales
    public function index()
    {
        return animal::all();
    }

    //Crea un animal
    public function guardar(Request $request) //
    {
        $request->validate([ //Validadores
            'nombre' => 'required',
            'tipo' => 'required|in:perro,gato,hámster,conejo',
            'peso' => 'required|numeric',
            'enfermedad' => 'required',
            'dueno_id' => 'required|exists:duenos,id'
        ]);

        return animal::create($request->all()); //Crea todo
    }

    //Muerstra un animal
    public function ver($id)
    {
        $animal = animal::find($id); //Busca el animal por su id
        if (!$animal) return response()->json(['error' => 'No encontrado'], 404); //Si encuentra el id a buscar, muestra un error
        return $animal; //Devuelve un resultado
    }

    //Actualiza un animal
    public function editar(Request $request, $id)
    {
        $animal = animal::find($id);
        //Si no encuentra animales, muestra un mensaje de error
        if (!$animal) return response()->json(['error' => 'No encontrado'], 404);
        
        $animal->update($request->all()); //Realiza las modificaciones necesarias (reescribe lo cambiado en postman)
        return $animal;
    }

    // Elimina un animal
    public function eliminar($id)
    {
        $animal = animal::find($id);//Busca el id de un animal
        if (!$animal) return response()->json(['error' => 'No encontrado'], 404);
        
        $animal->delete();
        return response()->json(['mensaje' => 'Animal eliminado']);
    }
}
