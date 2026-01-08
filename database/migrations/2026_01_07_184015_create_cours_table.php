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
        Schema::create('cours', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('titre', 20);
            $table->string('categorie', 20);
            $table->string('duree', 20);
            $table->float('prix');
            $table->integer('note');
            $table->unsignedBigInteger('enseignantId');
            $table->text('description');
            $table->foreign('enseignantId')->references('id')->on('utilisateurs')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cours');
    }
};
