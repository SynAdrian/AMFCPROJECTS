<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Schema;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'role',
        'is_active',
        'must_change_password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'must_change_password' => 'boolean',
        ];
    }
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function getNameAttribute(): ?string
    {
        return $this->attributes['name'] ?? null;
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function student(): HasOne
    {
        return $this->hasOne(Student::class, 'user_id');
    }

    public function teacher(): HasOne
    {
        return $this->hasOne(Teacher::class, 'user_id');
    }

    public function requiresPasswordChange(): bool
    {
        if ((string) $this->role !== 'student') {
            return false;
        }

        if (Schema::hasColumn('users', 'must_change_password')) {
            return (bool) $this->must_change_password;
        }

        if (! $this->exists || ! $this->created_at || ! $this->updated_at) {
            return false;
        }

        return $this->created_at->equalTo($this->updated_at);
    }
}
