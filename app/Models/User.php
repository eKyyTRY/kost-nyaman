<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'phone',
    'password',
    'role',
    'is_active',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
            'is_active' => 'boolean',
        ];
    }

    public function penghuni(): HasOne
    {
        return $this->hasOne(Penghuni::class);
    }

    public function properties(): BelongsToMany
    {
        return $this->belongsToMany(Property::class)->withTimestamps();
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_active !== false && ($this->isOwner() || $this->isAdmin());
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPenyewa(): bool
    {
        return $this->role === 'penyewa';
    }

    /**
     * Properti yang boleh diakses user ini.
     *
     * Pemilik maupun admin hanya melihat properti yang ditugaskan kepadanya.
     *
     * @return array<int>
     */
    public function accessiblePropertyIds(): array
    {
        return $this->propertyIds();
    }

    /**
     * @return array<int>
     */
    public function propertyIds(): array
    {
        return $this->properties()->pluck('properties.id')->all();
    }
}
