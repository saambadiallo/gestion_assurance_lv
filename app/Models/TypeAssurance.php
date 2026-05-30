<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypeAssurance extends Model
{
    use HasFactory;
    public function assurance():HasMany
    {
        return $this->hasMany(Assurance::class, 'type_assurance');
    }
}
