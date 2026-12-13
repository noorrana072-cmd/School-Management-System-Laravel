<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'exam_id', 'subject_id',
        'marks_obtained', 'total_marks', 'grade',
    ];

    // Grade automatically calculate karo marks ke hisaab se
    public static function calculateGrade(float $obtained, float $total): string
    {
        if ($total <= 0) return 'N/A';
        $percentage = ($obtained / $total) * 100;

        return match (true) {
            $percentage >= 90 => 'A+',
            $percentage >= 80 => 'A',
            $percentage >= 70 => 'B',
            $percentage >= 60 => 'C',
            $percentage >= 50 => 'D',
            default           => 'F',
        };
    }

    // Percentage accessor
    public function getPercentageAttribute(): float
    {
        return $this->total_marks > 0
            ? round(($this->marks_obtained / $this->total_marks) * 100, 1)
            : 0;
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
