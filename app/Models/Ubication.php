<?php

namespace App\Models;

use App\Traits\NullifyMorphsOnDelete;
use App\UserTrackable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Ubication extends Model
{
    /** @use HasFactory<\Database\Factories\UbicationFactory> */
    use HasFactory, UserTrackable, NullifyMorphsOnDelete;
    protected array $nullifyMorphs = ['maintenanceOperations'];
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

    // Relacion con tipo de ubicacion

    public function ubicationType(): BelongsTo
    {
        return $this->belongsTo(UbicationType::class, 'ubication_type_id');
    }
    // Relacion de ubicaciones de un input hasmany
    public function inputs(): HasMany
    {
        return $this->hasMany(Input::class, 'ubication_id');
    }
    // Relacion de ubicaciones de un output hasmany
    public function outputs(): HasMany
    {
        return $this->hasMany(Output::class, 'ubication_id');
    }

    // Relacion de maintenance_operations de la ubicacion
    public function maintenanceOperations(): MorphMany
    {
        return $this->morphMany(MaintenanceOperation::class, 'maintenance_operationable');
    }
}
