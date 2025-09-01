<?php

namespace App\Models;

use App\UserTrackable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReferenceVersion extends Model
{
    /** @use HasFactory<\Database\Factories\ReferenceVersionFactory> */
    use HasFactory, UserTrackable;
    // Relación con el usuario que creó el registro
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relación con el usuario que actualizó el registro
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Relacion de las extrusion_operations de la reference_version hasmany
    public function extrusionOperations(): HasMany
    {
        return $this->hasMany(ExtrusionOperation::class, 'reference_version_id');
    }

    // Relacion de las referencias de los productos many to many
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_reference_version');
    }
}
