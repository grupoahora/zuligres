<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Traits\NullifyMorphsOnDelete;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, NullifyMorphsOnDelete;
    protected array $nullifyMorphs = ['archives'];
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    // Referencias creadas por este usuario
    public function referenceVersionsCreated(): HasMany
    {
        return $this->hasMany(ReferenceVersion::class, 'created_by');
    }

    // Referencias actualizadas por este usuario
    public function referenceVersionsUpdated(): HasMany
    {
        return $this->hasMany(ReferenceVersion::class, 'updated_by');
    }
    // Registro de entrada de este usuario
    public function timeRecords(): HasMany
    {
        return $this->hasMany(TimeRecord::class, 'user_id');
    }

    // Registro de entrada creadas por este usuario
    public function timeRecordsCreated(): HasMany
    {
        return $this->hasMany(TimeRecord::class, 'created_by');
    }

    // Registro de entrada actualizadas por este usuario
    public function timeRecordsUpdated(): HasMany
    {
        return $this->hasMany(TimeRecord::class, 'updated_by');
    }
    // productos creadas por este usuario
    public function productsCreated(): HasMany
    {
        return $this->hasMany(Product::class, 'created_by');
    }

    // productos actualizadas por este usuario
    public function productsUpdated(): HasMany
    {
        return $this->hasMany(Product::class, 'updated_by');
    }
    // ubicaciones creadas por este usuario
    public function ubicationsCreated(): HasMany
    {
        return $this->hasMany(Ubication::class, 'created_by');
    }

    // ubicaciones actualizadas por este usuario
    public function ubicationsUpdated(): HasMany
    {
        return $this->hasMany(Ubication::class, 'updated_by');
    }

    // explotaciones creadas por este usuario
    public function exploitationOperationsCreated(): HasMany
    {
        return $this->hasMany(ExploitationOperation::class, 'created_by');
    }

    // explotaciones actualizadas por este usuario
    public function exploitationOperationsUpdated(): HasMany
    {
        return $this->hasMany(ExploitationOperation::class, 'updated_by');
    }
    
    // archives creadas por este usuario
    public function archivesCreated(): HasMany
    {
        return $this->hasMany(Archive::class, 'created_by');
    }

    // archives actualizadas por este usuario
    public function archivesUpdated(): HasMany
    {
        return $this->hasMany(Archive::class, 'updated_by');
    }

    // archives del usuario morphMany
    public function archives(): MorphMany
    {
        return $this->morphMany(Archive::class, 'archivable');
    }

}
