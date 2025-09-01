<?php

namespace App\Models;

use App\Traits\NullifyMorphsOnDelete;
use App\UserTrackable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Transport extends Model
{
    /** @use HasFactory<\Database\Factories\TransportFactory> */
    use HasFactory, UserTrackable, NullifyMorphsOnDelete;

    protected array $nullifyMorphs = ['archives', 'maintenanceOperations'];

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relación con el usuario que actualizó el registro
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Relación con el tipo de transporte
    public function transportType(): BelongsTo
    {
        return $this->belongsTo(TransportType::class, 'transport_type_id');
    }

    // Relacion de archivos de un transporte
    public function archives(): MorphMany
    {
        return $this->morphMany(Archive::class, 'archivable');
    }

    // Relacion de maintenance_operations de un transporte
    public function maintenanceOperations(): MorphMany
    {
        return $this->morphMany(MaintenanceOperation::class, 'maintenance_operationable');
    }
}
