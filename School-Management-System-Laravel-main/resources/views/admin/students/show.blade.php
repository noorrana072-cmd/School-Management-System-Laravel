@extends('layouts.app')
@section('title', 'Student Profile')
@section('page-title', 'Student Profile')

@section('content')
<div class="row g-4">
    {{-- Profile Card --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body py-4">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary mx-auto mb-3 d-flex align-items-center justify-content-center"
                     style="width:80px;height:80px;font-size:2rem;font-weight:700">
                    {{ strtoupper(substr($student->name, 0, 1)) }}
                </div>
                <h5 class="fw-bold mb-1">{{ $student->name }}</h5>
                <p class="text-muted small mb-3">Roll No: <strong>{{ $student->roll_no }}</strong></p>
                <span class="badge {{ $student->status === 'active' ? 'bg-success' : 'bg-danger' }} mb-3">
                    {{ ucfirst($student->status) }}
                </span>
                <div class="list-group list-group-flush text-start mt-2">
                    <div class="list-group-item px-0"><small class="text-muted">Class</small><br><strong>{{ $student->classRoom->full_name ?? 'N/A' }}</strong></div>
                    <div class="list-group-item px-0"><small class="text-muted">Gender</small><br><strong>{{ ucfirst($student->gender) }}</strong></div>
                    <div class="list-group-item px-0"><small class="text-muted">Date of Birth</small><br><strong>{{ $student->dob->format('d M Y') }}</strong></div>
                    <div class="list-group-item px-0"><small class="text-muted">Admission Date</small><br><strong>{{ $student->admission_date->format('d M Y') }}</strong></div>
                    <div class="list-group-item px-0"><small class="text-muted">Address</small><br><strong>{{ $student->address }}</strong></div>
                    @if($student->parent)
                    <div class="list-group-item px-0"><small class="text-muted">Parent</small><br><strong>{{ $student->parent->name }}</strong></div>
                    @endif
                </div>
                <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-warning btn-sm mt-3 w-100">
                    <i class="bi bi-pencil me-1"></i>Edit Profile
                </a>
            </div>
        </div>
    </div>

    {{-- Right Panel --}}
    <div class="col-lg-8">
        {{-- Fee Payments --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-receipt text-info me-2"></i>Fee Payments</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Fee Type</th><th>Amount Paid</th><th>Date</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($student->feePayments as $payment)
                            <tr>
                                <td>{{ $payment->feeStructure->fee_type ?? 'N/A' }}</td>
                                <td>Rs. {{ number_format($payment->amount_paid) }}</td>
                                <td>{{ $payment->payment_date->format('d M Y') }}</td>
                                <td>
                                    <span class="badge {{ $payment->status === 'paid' ? 'bg-success' : ($payment->status === 'partial' ? 'bg-warning' : 'bg-danger') }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted text-center py-3">No payments recorded</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Results --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart text-success me-2"></i>Exam Results</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Subject</th><th>Obtained</th><th>Total</th><th>Grade</th></tr></thead>
                    <tbody>
                        @forelse($student->results as $result)
                            <tr>
                                <td>{{ $result->subject->subject_name ?? 'N/A' }}</td>
                                <td>{{ $result->marks_obtained }}</td>
                                <td>{{ $result->total_marks }}</td>
                                <td><span class="badge bg-primary">{{ $result->grade }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-muted text-center py-3">No results recorded</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
