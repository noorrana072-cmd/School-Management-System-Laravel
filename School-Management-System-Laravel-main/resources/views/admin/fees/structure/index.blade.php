@extends('layouts.app')
@section('title', 'Finance | Fee Structure')
@section('page-title', 'Academic Fee Structure')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-7">
        <h4 class="fw-bold mb-1 text-dark">Class-wise Fee Setup</h4>
        <p class="text-muted small mb-0">Define and manage monthly or annual fee types for each academic class.</p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.fee-structures.create') }}" class="btn btn-primary shadow-sm px-4">
            <i class="bi bi-plus-lg me-2"></i>Create New Fee Type
        </a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr class="text-muted small text-uppercase fw-bold">
                                <th class="ps-4 py-3">Academic Class</th>
                                <th>Fee Particulars</th>
                                <th>Billing Cycle</th>
                                <th>Standard Amount</th>
                                <th>Due Date Policy</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($structures as $s)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="d-flex align-items-center justify-content-center me-3 fw-bold"
                                                 style="width:36px;height:36px;border-radius:10px;background:#dbeafe;color:#1d4ed8;font-size:0.8rem;">
                                                {{ substr($s->classRoom->class_name, 0, 2) }}
                                            </div>
                                            <span class="fw-bold" style="color:#1e3a8a;">{{ $s->classRoom->full_name ?? 'N/A' }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-primary">{{ $s->fee_type }}</div>
                                        <div class="text-muted extra-small">General Admission Category</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border-0 fw-normal">Monthly Recurring</span>
                                    </td>
                                    <td>
                                        <div class="text-dark fw-bold fs-6">Rs. {{ number_format($s->amount) }}</div>
                                    </td>
                                    <td>
                                        <div class="small"><i class="bi bi-calendar-event me-1 text-muted"></i>{{ $s->due_date->format('d M, Y') }}</div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group shadow-none">
                                            <a href="{{ route('admin.fee-structures.edit', $s) }}" class="btn btn-sm btn-outline-primary border-0" title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('admin.fee-structures.destroy', $s) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Delete this fee configuration?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger border-0" title="Delete">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="opacity-25 mb-3">
                                            <i class="bi bi-database-fill-exclamation" style="font-size: 4rem;"></i>
                                        </div>
                                        <h6 class="fw-bold text-muted">No Fee Structure Configured</h6>
                                        <p class="text-muted small">Please define at least one fee type to start recording payments.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .extra-small { font-size: 0.7rem; }
</style>
@endsection
