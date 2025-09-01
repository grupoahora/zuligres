<?php

namespace App\Models;

use App\Traits\NullifyMorphsOnDelete;
use App\UserTrackable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class GrindingOperation extends Model
{
    /** @use HasFactory<\Database\Factories\GrindingOperationFactory> */
    use HasFactory, UserTrackable, NullifyMorphsOnDelete;
    protected array $nullifyMorphs = ['archives', 'observations', 'maintenanceOperations'];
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

    // Relación de que silo pertenece a la operación de molienda
    public function silo(): BelongsTo
    {
        return $this->belongsTo(Silo::class, 'silo_id');
    }

    // Relación de archivos de una GrindingOperation
    public function archives(): MorphMany
    {
        return $this->morphMany(Archive::class, 'archivable');
    }

    // Relacion de las observations de la grinding_operation
    public function observations(): MorphMany
    {
        return $this->morphMany(Observation::class, 'observationable');
    }

    // Relacion de maintenance_operations de la grinding_operation
    public function maintenanceOperations(): MorphMany
    {
        return $this->morphMany(MaintenanceOperation::class, 'maintenance_operationable');
    }

}
