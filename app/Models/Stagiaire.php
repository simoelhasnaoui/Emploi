<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stagiaire extends Model
{
    protected $fillable = ['user_id', 'groupe_id', 'cne'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function groupe(): BelongsTo
    {
        return $this->belongsTo(Groupe::class);
    }
}
