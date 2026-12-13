<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeeStructure extends Model
{
    use HasFactory;

    protected $fillable = ['class_id', 'fee_type', 'amount', 'due_date'];

    protected $casts = [
        'due_date' => 'date',
        'amount'   => 'decimal:2',
    ];

    // Kaun si class ki fee hai
    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    // Is structure ki payments
    public function payments()
    {
        return $this->hasMany(FeePayment::class);
    }
}
