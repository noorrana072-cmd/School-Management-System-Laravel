<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fee Receipt — {{ $feePayment->receipt_no }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #1a1a1a; }
        .page { width: 100%; padding: 25px; }
        .header { text-align: center; background: #1e40af; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .school-name { font-size: 18px; font-weight: bold; letter-spacing: 1px; }
        .receipt-title { font-size: 11px; opacity: 0.85; margin-top: 3px; }
        .receipt-no { font-size: 13px; font-weight: bold; background: rgba(255,255,255,0.2); display: inline-block; padding: 3px 12px; border-radius: 20px; margin-top: 6px; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 15px; }
        .info-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; width: 48%; }
        .info-label { font-size: 10px; color: #64748b; font-weight: bold; text-transform: uppercase; margin-bottom: 3px; }
        .info-value { font-size: 13px; font-weight: bold; color: #1e293b; }
        .amount-box { background: #dcfce7; border: 2px solid #16a34a; border-radius: 8px; padding: 15px; text-align: center; margin-bottom: 20px; }
        .amount-label { font-size: 11px; color: #166534; font-weight: bold; text-transform: uppercase; }
        .amount-value { font-size: 28px; font-weight: 900; color: #16a34a; }
        .details-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .details-table th { background: #f1f5f9; color: #475569; font-size: 10px; text-transform: uppercase; padding: 8px 10px; text-align: left; border: 1px solid #e2e8f0; }
        .details-table td { padding: 8px 10px; border: 1px solid #e2e8f0; }
        .status-paid { background: #dcfce7; color: #166534; padding: 3px 10px; border-radius: 20px; font-weight: bold; font-size: 11px; }
        .status-partial { background: #fef9c3; color: #854d0e; padding: 3px 10px; border-radius: 20px; font-weight: bold; font-size: 11px; }
        .footer { text-align: center; border-top: 1px dashed #cbd5e1; padding-top: 12px; color: #94a3b8; font-size: 10px; }
        .watermark { text-align: center; color: #dcfce7; font-size: 48px; font-weight: 900; opacity: 0.3; margin: -10px 0; }
        .signature-area { display: flex; justify-content: flex-end; margin-top: 30px; }
        .sig-line { border-top: 1px solid #334155; width: 160px; text-align: center; padding-top: 4px; font-size: 10px; color: #64748b; }
    </style>
</head>
<body>
<div class="page">
    <!-- Header -->
    <div class="header">
        <div class="school-name">SCHOOL MANAGEMENT SYSTEM</div>
        <div class="receipt-title">OFFICIAL FEE RECEIPT</div>
        <div class="receipt-no">{{ $feePayment->receipt_no }}</div>
    </div>

    <!-- Student & Payment Info -->
    <div class="info-row">
        <div class="info-box">
            <div class="info-label">Student Name</div>
            <div class="info-value">{{ $feePayment->student->name }}</div>
            <div style="font-size:11px; color:#64748b; margin-top:4px">
                Roll No: {{ $feePayment->student->roll_no }}
            </div>
            <div style="font-size:11px; color:#64748b;">
                Class: {{ $feePayment->student->classRoom->full_name ?? 'N/A' }}
            </div>
        </div>
        <div class="info-box">
            <div class="info-label">Payment Information</div>
            <div class="info-value">{{ $feePayment->payment_date->format('d M Y') }}</div>
            <div style="font-size:11px; color:#64748b; margin-top:4px">
                Method: {{ ucfirst($feePayment->payment_method) }}
            </div>
            <div style="font-size:11px; color:#64748b;">
                Receipt: {{ $feePayment->receipt_no }}
            </div>
        </div>
    </div>

    <!-- Amount Paid -->
    <div class="amount-box">
        <div class="amount-label">Amount Received</div>
        <div class="amount-value">Rs. {{ number_format($feePayment->amount_paid, 2) }}</div>
    </div>

    <!-- Details Table -->
    <table class="details-table">
        <thead>
            <tr>
                <th>Fee Description</th>
                <th>Total Amount</th>
                <th>Amount Paid</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $feePayment->feeStructure->fee_type ?? 'N/A' }}</td>
                <td>Rs. {{ number_format($feePayment->feeStructure->amount ?? 0, 2) }}</td>
                <td><strong>Rs. {{ number_format($feePayment->amount_paid, 2) }}</strong></td>
                <td>
                    <span class="{{ $feePayment->status === 'paid' ? 'status-paid' : 'status-partial' }}">
                        {{ strtoupper($feePayment->status) }}
                    </span>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- Watermark for PAID -->
    @if($feePayment->status === 'paid')
        <div class="watermark">✓ PAID</div>
    @endif

    <!-- Signature -->
    <div class="signature-area">
        <div class="sig-line">Authorized Signature</div>
    </div>

    <div class="footer">
        <p>This is a computer-generated receipt. No signature required if stamped.</p>
        <p>Generated on {{ date('d M Y, h:i A') }} — School Management System</p>
    </div>
</div>
</body>
</html>
