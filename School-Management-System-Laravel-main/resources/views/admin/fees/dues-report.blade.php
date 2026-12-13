@extends('layouts.app')
@section('title', 'Finance | Dues Report')
@section('page-title', 'Fee Dues & Defaulters')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="fw-bold mb-1 text-danger">Outstanding Balances</h4>
        <p class="text-muted small mb-0">List of students with pending fee payments for the current session.</p>
    </div>
</div>

{{-- Search Filter --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4 bg-light bg-opacity-50 border-bottom">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-bold text-muted">Select Academic Class</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-funnel"></i></span>
                    <select name="class_id" class="form-select border-start-0 shadow-none" required>
                        <option value="">Choose a class to check dues...</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->full_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-danger w-100 shadow-none">
                    <i class="bi bi-search me-2"></i>Generate Report
                </button>
            </div>
        </form>
    </div>
</div>

@if($duesList->isNotEmpty())
    <div class="alert alert-danger border-0 shadow-sm mb-4 d-flex align-items-center">
        <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <div>
            <h6 class="alert-heading fw-bold mb-0">Action Required</h6>
            <span class="small text-danger">Total <strong>{{ $duesList->count() }}</strong> students have been identified with pending dues.</span>
        </div>
    </div>

    <div class="row g-4">
        @foreach($duesList as $item)
            <div class="col-xl-6">
                <div class="card border-0 shadow-sm h-100 overflow-hidden">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <div class="rounded-3 bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center me-3"
                                     style="width:48px;height:48px;font-weight:700;font-size:1.1rem">
                                    {{ strtoupper(substr($item['student']->name, 0, 1)) }}
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark">{{ $item['student']->name }}</h6>
                                    <div class="text-muted small">Roll: {{ $item['student']->roll_no }} &bull; {{ $item['student']->classRoom->class_name }}</div>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="text-danger fw-bold h5 mb-0">Rs. {{ number_format($item['dues']->sum('amount')) }}</div>
                                <div class="small text-muted" style="font-size: 0.7rem;">Total Pending</div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0 mt-3">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0 align-middle">
                                <thead class="bg-light">
                                    <tr class="small text-muted">
                                        <th class="ps-4 py-2 border-0">Fee Type</th>
                                        <th class="border-0">Due Date</th>
                                        <th class="border-0 text-end pe-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($item['dues'] as $due)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-semibold small">{{ $due->fee_type }}</div>
                                                <div class="extra-small text-muted">Rs. {{ number_format($due->amount) }}</div>
                                            </td>
                                            <td>
                                                <span class="badge {{ $due->due_date->isPast() ? 'bg-danger-subtle text-danger' : 'bg-light text-dark border' }} fw-normal px-2">
                                                    {{ $due->due_date->format('d M, Y') }}
                                                </span>
                                            </td>
                                            <td class="text-end pe-4">
                                                <a href="{{ route('admin.fee-payments.create') }}?student_id={{ $item['student']->id }}"
                                                   class="btn btn-sm btn-outline-success border-0 px-2" title="Collect Now">
                                                    <i class="bi bi-cash-coin me-1"></i> Collect
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@elseif(request()->has('class_id'))
    <div class="card border-0 shadow-sm py-5 text-center">
        <div class="card-body">
            <div class="text-success mb-3">
                <i class="bi bi-check-circle-fill" style="font-size: 4rem;"></i>
            </div>
            <h5 class="fw-bold">All Clear!</h5>
            <p class="text-muted">All students in this class have settled their accounts.</p>
        </div>
    </div>
@endif

<style>
    .bg-danger-subtle { background-color: #fee2e2; }
    .extra-small { font-size: 0.7rem; }
</style>
@endsection
