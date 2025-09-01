<?php

namespace App\Models;

use App\Traits\NullifyMorphsOnDelete;
use App\UserTrackable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class TimeRecord extends Model
{
    /** @use HasFactory<\Database\Factories\TimeRecordFactory> */
    use HasFactory, UserTrackable, NullifyMorphsOnDelete;
    protected array $nullifyMorphs = ['observations'];
    // Relación con el usuario que creó el registro
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relación con el usuario que actualizó el registro
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Relacion de las observations de la time_record
    public function observations(): MorphMany
    {
        return $this->morphMany(Observation::class, 'observationable');
    }
}
