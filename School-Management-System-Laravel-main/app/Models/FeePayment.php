<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'fee_structure_id', 'amount_paid',
        'payment_date', 'payment_method', 'receipt_no', 'status',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount_paid'  => 'decimal:2',
    ];

    // Kaun sa student
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // Kaun si fee structure
    public function feeStructure()
    {
        return $this->belongsTo(FeeStructure::class);
    }

    // Unique receipt number generate karo
    public static function generateReceiptNo(): string
    {
        // Format: RCP-YEAR-XXXXX (e.g. RCP-2024-00001)
        $lastReceipt = self::latest()->first();
        $number      = $lastReceipt ? (int) substr($lastReceipt->receipt_no, -5) + 1 : 1;
        return 'RCP-' . date('Y') . '-' . str_pad($number, 5, '0', STR_PAD_LEFT);
    }
}
