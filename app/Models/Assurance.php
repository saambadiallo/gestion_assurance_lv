<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Assurance extends Model
{
    use HasFactory;
    protected $fillable = ['id','libelle', 'montant','bonus','image', 'type_assurance'];

    public function type(): BelongsTo
    {
        return $this->belongsTo(TypeAssurance::class,foreignKey:'type_assurance');
    }
    //
}
