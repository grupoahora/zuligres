<?php

namespace App\Models;

use App\Traits\NullifyMorphsOnDelete;
use App\UserTrackable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Silo extends Model
{
    /** @use HasFactory<\Database\Factories\SiloFactory> */
    use HasFactory, UserTrackable, NullifyMorphsOnDelete;

    protected array $nullifyMorphs = ['archives', 'maintenanceOperations'];

    // Relación con el usuario que creó el registro de exploitation
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    // Relación con el usuario que actualizó el registro de exploitation
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
    // Relación con las operaciones de molienda
    public function grindingOperations(): HasMany
    {
        return $this->hasMany(GrindingOperation::class, 'silo_id');
    }

    // Relación de archivos de un silo
    public function archives(): MorphMany
    {
        return $this->morphMany(Archive::class, 'archivable');
    }

    // Relacion de maintenance_operations del silo
    public function maintenanceOperations(): MorphMany
    {
        return $this->morphMany(MaintenanceOperation::class, 'maintenance_operationable');
    }
}
