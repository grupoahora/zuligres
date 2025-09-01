<?php

namespace App\Models;

use App\UserTrackable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Input extends Model
{
    /** @use HasFactory<\Database\Factories\InputFactory> */
    use HasFactory/* , UserTrackable */;
    /* // Relación con el usuario que creó el registro
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relación con el usuario que actualizó el registro
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    } */

    // Relacion polimorfica para definir a que operation pertenece el input
    public function inputable(): MorphTo
    {
        return $this->morphTo('inputable');
    }

    // Relacion de los inputs con el product
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Relacion de los inputs con la ubication
    public function ubication(): BelongsTo
    {
        return $this->belongsTo(Ubication::class);
    }
}
