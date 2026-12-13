<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = ['exam_name', 'class_id', 'start_date', 'end_date'];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    // Exam ki class
    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    // Exam ka schedule
    public function schedules()
    {
        return $this->hasMany(ExamSchedule::class);
    }

    // Exam ke results
    public function results()
    {
        return $this->hasMany(Result::class);
    }
}
