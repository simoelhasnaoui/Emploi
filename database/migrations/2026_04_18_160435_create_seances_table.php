<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('seances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('groupe_id')->constrained('groupes')->onDelete('cascade');
            $table->foreignId('formateur_id')->constrained('formateurs')->onDelete('cascade');
            $table->foreignId('salle_id')->constrained('salles')->onDelete('cascade');
            $table->string('matiere');
            $table->enum('jour', ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi']);
            $table->unsignedTinyInteger('creneau'); // 1, 2, 3, 4
            $table->enum('type_seance', ['Cours', 'TP', 'TD'])->default('Cours');
            $table->timestamps();

            // Unicité : même groupe/formateur/salle ne peut pas avoir 2 séances au même créneau
            $table->unique(['groupe_id', 'jour', 'creneau'], 'unique_groupe_creneau');
            $table->unique(['formateur_id', 'jour', 'creneau'], 'unique_formateur_creneau');
            $table->unique(['salle_id', 'jour', 'creneau'], 'unique_salle_creneau');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seances');
    }
};
