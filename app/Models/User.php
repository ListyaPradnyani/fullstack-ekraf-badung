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
        'admin' => 'Admin',
        'sekretaris' => 'Sekretaris',
        'tim' => 'Tim Internal',
        'user' => 'Pelaku Usaha',
    ];

    public const INTERNAL_ROLES = ['admin', 'sekretaris', 'tim'];

    protected $fillable = ['name', 'email', 'password', 'role', 'avatar'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isInternal(): bool
    {
        return in_array($this->role, self::INTERNAL_ROLES, true);
    }

    public function canManageAgenda(): bool
    {
        return $this->isInternal();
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
        if ($this->canManageAgenda()) {
            return 'agenda.index';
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
