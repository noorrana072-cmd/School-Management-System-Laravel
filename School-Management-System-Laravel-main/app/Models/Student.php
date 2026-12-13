<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'roll_no', 'roll_no_sequence', 'dob', 'gender', 'address',
        'parent_id', 'class_id', 'admission_date', 'status',
    ];

    protected $casts = [
        'dob'            => 'date',
        'admission_date' => 'date',
    ];

    // Student ka user account
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Student ki class
    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    // Student ka parent (user)
    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    // Student ki attendance records
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    // Student ke results
    public function results()
    {
        return $this->hasMany(Result::class);
    }

    // Student ki fee payments
    public function feePayments()
    {
        return $this->hasMany(FeePayment::class);
    }

    // Is mahine ki attendance percentage calculate karo
    public function attendancePercentage(string $month, string $year): float
    {
        $total   = $this->attendances()->whereYear('date', $year)->whereMonth('date', $month)->count();
        $present = $this->attendances()->whereYear('date', $year)->whereMonth('date', $month)
                        ->where('status', 'present')->count();

        return $total > 0 ? round(($present / $total) * 100, 1) : 0;
    }
}
