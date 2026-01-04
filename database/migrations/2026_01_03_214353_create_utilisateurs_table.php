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
        Schema::create('utilisateurs', function (Blueprint $table) {
            $table->id();
            $table->string("nom", 30);
            $table->string("prenom", 30);
            $table->string("email", 30);
            $table->string("pwd", 30);
            $table->enum("role", ['admin', 'prof', 'etudiant']);
            $table->enum("sexe", ['Male', 'Femelle']);
            $table->boolean("is_active")->default(false);
            $table->date("dateNaissance");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utilisateurs');
    }
};
