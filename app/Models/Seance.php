<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seance extends Model
{
    protected $fillable = [
        'groupe_id', 'formateur_id', 'salle_id',
        'matiere', 'jour', 'creneau', 'type_seance', 'date'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    // Heures fixes des créneaux
    public static array $creneaux = [
        1 => ['debut' => '08h30', 'fin' => '11h00'],
        2 => ['debut' => '11h00', 'fin' => '13h30'],
        3 => ['debut' => '13h30', 'fin' => '16h00'],
        4 => ['debut' => '16h00', 'fin' => '18h30'],
    ];

    public static array $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];

    public function groupe(): BelongsTo
    {
        return $this->belongsTo(Groupe::class);
    }

    public function formateur(): BelongsTo
    {
        return $this->belongsTo(Formateur::class);
    }

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class);
    }

    public function getHeureDebutAttribute(): string
    {
        return self::$creneaux[$this->creneau]['debut'] ?? '';
    }

    public function getHeureFinAttribute(): string
    {
        return self::$creneaux[$this->creneau]['fin'] ?? '';
    }
}
