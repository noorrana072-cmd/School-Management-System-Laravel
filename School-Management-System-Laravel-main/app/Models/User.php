<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'status',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // User ka teacher profile
    public function teacher()
    {
        return $this->hasOne(Teacher::class);
    }

    // User ka student profile
    public function student()
    {
        return $this->hasOne(Student::class);
    }

    // User ke students (parent relation)
    public function students()
    {
        return $this->hasMany(Student::class, 'parent_id');
    }

    // Helper: kya ye admin hai?
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Helper: kya ye teacher hai?
    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }

    // Helper: kya ye student hai?
    public function isStudent(): bool
    {
        return $this->role === 'student';
    }
}
