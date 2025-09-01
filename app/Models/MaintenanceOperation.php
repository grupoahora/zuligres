<?php

namespace App\Models;

use App\Traits\NullifyMorphsOnDelete;
use App\UserTrackable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class MaintenanceOperation extends Model
{
    /** @use HasFactory<\Database\Factories\MaintenanceOperationFactory> */
    use HasFactory, UserTrackable, NullifyMorphsOnDelete;
    protected array $nullifyMorphs = ['archives','observations'];

    // Relación con el usuario que creó el registro de maintenance_operation
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    // Relación con el usuario que actualizó el registro de maintenance_operation
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
    
    // Relacion de los outputs con la extrusion_operation morphmany
    public function outputs(): MorphMany
    {
        return $this->morphMany(Output::class, 'outputable');
    }
    // Relacion de archives del maintenance_operation
    public function archives(): MorphMany
    {
        return $this->morphMany(Archive::class, 'archiveable');
    }
    // Relacion de las observations del maintenance_operation
    public function observations(): MorphMany
    {
        return $this->morphMany(Observation::class, 'observationable');
    }

    // Relacion polimofica de maintenance_operation
    public function maintenanceOperations(): MorphTo
    {
        return $this->morphTo('maintenance_operationable');
    }
}
