<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $table = 'attendance';

    protected $fillable = [
        'student_id', 'class_id', 'date', 'status', 'marked_by',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    // Kaun sa student
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // Kaun si class
    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    // Kisne mark kiya
    public function markedBy()
    {
        return $this->belongsTo(User::class, 'marked_by');
    }
}
