<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransportType extends Model
{
    /** @use HasFactory<\Database\Factories\TransportTypeFactory> */
    use HasFactory;
    // transportes de cada tipo
    public function transports(): HasMany
    {
        return $this->hasMany(Transport::class, 'transport_type_id');
    }
}
