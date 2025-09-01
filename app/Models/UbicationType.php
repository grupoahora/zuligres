<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UbicationType extends Model
{
    /** @use HasFactory<\Database\Factories\UbicationTypeFactory> */
    use HasFactory;

    // ubicaciones de cada tipo
    public function ubications(): HasMany
    {
        return $this->hasMany(Ubication::class, 'ubication_type_id');
    }
}
