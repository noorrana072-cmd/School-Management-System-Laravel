<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = ['subject_name', 'class_id'];

    // Subject ki class
    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    // Is subject ke assigned teachers (many-to-many)
    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'teacher_subject')
                    ->withPivot('class_id')
                    ->withTimestamps();
    }

    // Is subject ke exam schedules
    public function examSchedules()
    {
        return $this->hasMany(ExamSchedule::class);
    }

    // Is subject ke results
    public function results()
    {
        return $this->hasMany(Result::class);
    }
}
