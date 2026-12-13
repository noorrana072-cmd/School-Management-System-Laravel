<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassRoom extends Model
{
    use HasFactory;

    // Database table ka naam
    protected $table = 'classes';

    protected $fillable = ['class_name', 'section'];

    // Is class ke saare students
    public function students()
    {
        return $this->hasMany(Student::class, 'class_id');
    }

    // Is class ke saare subjects
    public function subjects()
    {
        return $this->hasMany(Subject::class, 'class_id');
    }

    // Is class ke saare exams
    public function exams()
    {
        return $this->hasMany(Exam::class, 'class_id');
    }

    // Is class ki fee structures
    public function feeStructures()
    {
        return $this->hasMany(FeeStructure::class, 'class_id');
    }

    // Class ka full naam (e.g. "Class 10 - A")
    public function getFullNameAttribute(): string
    {
        return $this->class_name . ' - ' . $this->section;
    }
}
