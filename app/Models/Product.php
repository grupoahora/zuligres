<?php

namespace App\Models;

use App\Traits\NullifyMorphsOnDelete;
use App\UserTrackable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory, UserTrackable, NullifyMorphsOnDelete;

    protected array $nullifyMorphs = ['archives'];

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

    // Relación de archivos de un producto
    public function archives(): MorphMany
    {
        return $this->morphMany(Archive::class, 'archivable');
    }
    // Relación many to many con reference_versions
    public function referenceVersions(): BelongsToMany
    {
        return $this->belongsToMany(ReferenceVersion::class, 'product_reference_version');
    }
    
    // Relacion de inputs de un producto hasmany
    public function inputs(): HasMany
    {
        return $this->hasMany(Input::class, 'product_id');
    }
    // Relacion de outputs de un producto hasmany
    public function outputs(): HasMany
    {
        return $this->hasMany(Output::class, 'product_id');
    }
}
