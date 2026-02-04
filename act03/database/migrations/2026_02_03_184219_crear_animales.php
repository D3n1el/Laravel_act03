<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('animales', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->enum('tipo', ['perro', 'gato', 'hámster', 'conejo']); // El desplegable en base de dtaos
            $table->decimal('peso', 8, 2); //8 digitos, 2 decimales
            $table->string('enfermedad');
            $table->text('comentarios')->nullable(); //Se puede dejar vacio
            $table->foreignId('dueno_id')->constrained('duenos')->onDelete('cascade'); //Clave foranea con eliminacion en cascada
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
