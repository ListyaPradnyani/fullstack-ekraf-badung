<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLES = [
        'support_admin' => 'Support Admin',
        'admin' => 'Admin (Read-Only)',
        'user' => 'Pelaku Usaha',
    ];

    public const INTERNAL_ROLES = ['support_admin', 'admin'];

    protected $fillable = ['name', 'email', 'password', 'role', 'avatar'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isSupportAdmin(): bool
    {
        return $this->role === 'support_admin';
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['support_admin', 'admin'], true);
    }

    public function isReadOnlyAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function canEdit(): bool
    {
        return $this->isSupportAdmin();
    }

    public function isInternal(): bool
    {
        return in_array($this->role, self::INTERNAL_ROLES, true);
    }

    public function canManageAgenda(): bool
    {
        return $this->isSupportAdmin();
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? ucfirst((string) $this->role);
    }

    public function homeRouteName(): string
    {
        if ($this->isAdmin()) {
            return 'admin.dashboard';
        }

        return 'umkm.index';
    }

    public function umkms(): HasMany
    {
        return $this->hasMany(Umkm::class);
    }

    public function agendas(): HasMany
    {
        return $this->hasMany(Agenda::class);
    }

    public function eventForms(): HasMany
    {
        return $this->hasMany(EventForm::class, 'created_by');
    }

    public function formSubmissions(): HasMany
    {
        return $this->hasMany(FormSubmission::class);
    }

    public function avatarUrl(): ?string
    {
        if ($this->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->avatar)) {
            return asset('storage/' . $this->avatar);
        }
        return null;
    }
}
