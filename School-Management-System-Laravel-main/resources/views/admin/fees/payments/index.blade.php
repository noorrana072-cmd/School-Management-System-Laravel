@extends('layouts.app')
@section('title', 'Finance | Fee Payments')
@section('page-title', 'Fee Collection History')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h4 class="fw-bold mb-1 text-dark">Payment Transactions</h4>
        <p class="text-muted small mb-0">Monitor and manage all student fee collections.</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <div class="d-flex gap-2 justify-content-md-end">
            <a href="{{ route('admin.fee-payments.dues-report') }}" class="btn btn-outline-danger">
                <i class="bi bi-exclamation-octagon me-2"></i>Dues Report
            </a>
            <a href="{{ route('admin.fee-payments.bulk') }}" class="btn btn-primary shadow-sm">
                <i class="bi bi-ui-checks-grid me-2"></i>Quick Collect (Simple List)
            </a>
        </div>
    </div>
</div>

{{-- Professional Filters --}}
<div class="card border-0 shadow-sm mb-4 overflow-hidden">
    <div class="card-body bg-light bg-opacity-50 border-bottom">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted">Filter by Class</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-building"></i></span>
                    <select name="class_id" class="form-select border-start-0 shadow-none">
                        <option value="">All Academic Classes</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->full_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">Payment Status</label>
                <select name="status" class="form-select shadow-none">
                    <option value="">Any Status</option>
                    <option value="paid"    {{ request('status') == 'paid'    ? 'selected' : '' }}>Full Paid</option>
                    <option value="unpaid"  {{ request('status') == 'unpaid'  ? 'selected' : '' }}>Unpaid</option>
                    <option value="partial" {{ request('status') == 'partial' ? 'selected' : '' }}>Partial Payment</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100 shadow-none">
                    <i class="bi bi-funnel me-2"></i>Apply Filter
                </button>
            </div>
            @if(request()->anyFilled(['class_id', 'status']))
                <div class="col-md-2">
                    <a href="{{ route('admin.fee-payments.index') }}" class="btn btn-link text-decoration-none text-muted small px-0">Clear Filters</a>
                </div>
            @endif
        </form>
    </div>
</div>

{{-- Transaction Table --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4 py-3">Receipt / Date</th>
                        <th>Student Details</th>
                        <th>Fee Particulars</th>
                        <th>Amount Paid</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Management</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $p)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark mb-0">#{{ $p->receipt_no }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">{{ $p->payment_date->format('d M, Y') }}</div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-3" style="width:36px;height:36px;font-weight:700;font-size:0.8rem">
                                        {{ strtoupper(substr($p->student->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold small mb-0">{{ $p->student->name }}</div>
                                        <div class="text-muted small" style="font-size: 0.75rem;">Roll: {{ $p->student->roll_no }} &bull; {{ $p->student->classRoom->class_name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-semibold">{{ $p->feeStructure->fee_type ?? 'N/A' }}</div>
                                <div class="text-muted extra-small" style="font-size: 0.7rem;">Session 2026</div>
                            </td>
                            <td>
                                <div class="text-success fw-bold">Rs. {{ number_format($p->amount_paid) }}</div>
                            </td>

                            <td>
                                @if($p->status === 'paid')
                                    <span class="badge bg-success-subtle text-success border border-success border-opacity-10 px-2 py-1">
                                        <i class="bi bi-check-circle-fill me-1"></i>Completed
                                    </span>
                                @elseif($p->status === 'partial')
                                    <span class="badge bg-warning-subtle text-warning border border-warning border-opacity-10 px-2 py-1">
                                        <i class="bi bi-clock-history me-1"></i>Partial
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger border-opacity-10 px-2 py-1">
                                        <i class="bi bi-x-circle-fill me-1"></i>Pending
                                    </span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-circle" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm">
                                        <li><a class="dropdown-item" href="{{ route('admin.fee-payments.receipt', $p) }}"><i class="bi bi-printer me-2"></i>Print Receipt</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('admin.fee-payments.destroy', $p) }}" method="POST" onsubmit="return confirm('Archive this transaction?')">
                                                @csrf @method('DELETE')
                                                <button class="dropdown-item text-danger"><i class="bi bi-trash me-2"></i>Delete Record</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <img src="https://illustrations.popsy.co/gray/receipt.svg" style="height: 120px;" class="mb-3 opacity-50">
                                <h6 class="fw-bold text-muted">No Payment Transactions Found</h6>
                                <p class="text-muted small">Try adjusting your filters or record a new payment.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($payments->hasPages())
        <div class="card-footer bg-white border-0 py-4">
            {{ $payments->links() }}
        </div>
    @endif
</div>

<style>
    .bg-success-subtle { background-color: #d1fae5; }
    .bg-warning-subtle { background-color: #fef3c7; }
    .bg-danger-subtle { background-color: #fee2e2; }
    .extra-small { font-size: 0.7rem; }
    .dropdown-item { font-size: 0.85rem; font-weight: 500; padding: 8px 16px; }
</style>
@endsection
