<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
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
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isManajer(): bool
    {
        return $this->role === 'manajer';
    }

    public function isAnakAsuh(): bool
    {
        return $this->role === 'anak_asuh';
    }

    public function anakAsuh(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(AnakAsuh::class);
    }

    /**
     * Backward-compatibility aliases during transition to 2 roles
     */
    public function isSuperAdmin(): bool
    {
        return $this->isAdmin();
    }

    public function isTimProgram(): bool
    {
        return $this->isAdmin();
    }

    public function applicationsChecked(): HasMany
    {
        return $this->hasMany(Application::class, 'diperiksa_oleh');
    }

    public function surveys(): HasMany
    {
        return $this->hasMany(Survey::class, 'petugas_id');
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(Approval::class, 'manajer_id');
    }

    public function implementations(): HasMany
    {
        return $this->hasMany(Implementation::class, 'petugas_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'user_id');
    }
}
