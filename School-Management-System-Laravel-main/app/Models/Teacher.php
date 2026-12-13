<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'employee_code', 'qualification', 'joining_date', 'phone',
    ];

    protected $casts = [
        'joining_date' => 'date',
    ];

    // Teacher ka user account
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Teacher ke assigned subjects (many-to-many)
    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'teacher_subject')
                    ->withPivot('class_id')
                    ->withTimestamps();
    }
}
