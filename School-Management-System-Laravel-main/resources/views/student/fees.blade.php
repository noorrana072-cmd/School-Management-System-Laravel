@extends('layouts.app')
@section('title', 'Fee History')
@section('page-title', 'Fee Payments & History')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-clock-history me-2"></i>Payment History</h6>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Receipt No</th>
                                <th>Fee Type</th>
                                <th>Amount Paid</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $pay)
                                <tr>
                                    <td><code class="small">{{ $pay->receipt_no }}</code></td>
                                    <td class="fw-semibold small">{{ $pay->feeStructure->fee_type }}</td>
                                    <td class="text-success fw-bold">Rs. {{ number_format($pay->amount_paid) }}</td>
                                    <td class="small text-muted">{{ $pay->payment_date->format('d M, Y') }}</td>
                                    <td>
                                        <span class="badge bg-success bg-opacity-10 text-success">PAID</span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('student.fees.receipt', $pay) }}" class="btn btn-sm btn-outline-primary" title="Print Receipt">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted small">No payment history found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        {{-- Quick Summary --}}
        <div class="card border-0 shadow-sm bg-primary text-white mb-4">
            <div class="card-body p-4">
                <h6 class="opacity-75 small fw-bold text-uppercase mb-3">Total Paid (Till Date)</h6>
                <h2 class="fw-bold mb-0">Rs. {{ number_format($payments->sum('amount_paid')) }}</h2>
                <hr class="opacity-25 my-3">
                <div class="small opacity-75">
                    <i class="bi bi-info-circle me-1"></i> This includes all tuition, exam, and other fees paid.
                </div>
            </div>
        </div>


    </div>
</div>
@endsection
