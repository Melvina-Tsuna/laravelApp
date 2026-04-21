<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    // Liste des champs que l'on autorise à remplir en masse.
    // Ajoute ici tous les champs définis dans la migration.
    protected $fillable = [
        'name',
        'description',
        // 'statut',
        // 'prix',
        'user_id',
        'fichier',
    ];

    // Relation : ce Client appartient à un utilisateur
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
