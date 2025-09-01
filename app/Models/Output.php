<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Output extends Model
{
    /** @use HasFactory<\Database\Factories\OutputFactory> */
    use HasFactory;
    // Relacion polimorfica para definir a que operation pertenece el output
    public function outputable(): MorphTo
    {
        return $this->morphTo('outputable');
    }

    // Relacion de los outputs con el product
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
    // Relacion de los outputs con la ubication
    public function ubication(): BelongsTo
    {
        return $this->belongsTo(Ubication::class);
    }
}
