<?php

namespace App\Models;

use App\Traits\NullifyMorphsOnDelete;
use App\UserTrackable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class BurningOperation extends Model
{
    /** @use HasFactory<\Database\Factories\BurningOperationFactory> */
    use HasFactory, UserTrackable, NullifyMorphsOnDelete;

    // Campos que se deben anular en las relaciones morfológicas
    protected array $nullifyMorphs = ['archives', 'inputs', 'outputs', 'observations', 'maintenanceOperations'];

    // Relación con el usuario que creó el registro de burning operation
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    // Relación con el usuario que actualizó el registro de burning operation
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
    // Relacion de la reference_version de la extrusion_operation
    public function referenceVersion(): BelongsTo
    {
        return $this->belongsTo(ReferenceVersion::class, 'reference_version_id');
    }

    // Relacion de archives de la extrusion_operation
    public function archives(): MorphMany
    {
        return $this->morphMany(Archive::class, 'archiveable');
    }

    // Relacion de los inputs con la cart_operation morphmany
    public function inputs(): MorphMany
    {
        return $this->morphMany(Input::class, 'inputable');
    }

    // Relacion de los outputs con la cart_operation morphmany
    public function outputs(): MorphMany
    {
        return $this->morphMany(Output::class, 'outputable');
    }

    // Relacion de las observations de la burning_operation
    public function observations(): MorphMany
    {
        return $this->morphMany(Observation::class, 'observationable');
    }


    // Relacion de maintenance_operations de la burning_operation
    public function maintenanceOperations(): MorphMany
    {
        return $this->morphMany(MaintenanceOperation::class, 'maintenance_operationable');
    }

}
