@extends('layouts.app')
@section('title', 'Simple Fee List')
@section('page-title', 'Quick Fee Marking')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="fw-bold mb-1" style="color:#1e3a8a;">Collect Fees — Simple List</h4>
        <p class="text-muted small mb-0">Select class and fee type, then mark students as Paid with one click.</p>
    </div>
</div>

{{-- Filters --}}
<div class="card border-0 shadow-sm mb-4 overflow-hidden">
    <div class="card-body bg-light bg-opacity-50 border-bottom">
        <form method="GET" class="row g-3 align-items-end" id="bulkForm">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted">Select Class</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-building"></i></span>
                    <select name="class_id" class="form-select border-start-0 shadow-none" onchange="document.getElementById('bulkForm').submit()">
                        <option value="">Choose Class...</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ $selectedClassId == $class->id ? 'selected' : '' }}>{{ $class->full_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            @if($selectedClassId)
            <div class="col-md-5">
                <label class="form-label small fw-bold text-muted">Select Fee Structure</label>
                <select name="fee_structure_id" class="form-select shadow-none" onchange="document.getElementById('bulkForm').submit()">
                    <option value="">Choose Fee Type...</option>
                    @foreach($feeStructures as $fs)
                        <option value="{{ $fs->id }}" {{ $selectedStructureId == $fs->id ? 'selected' : '' }}>
                            {{ $fs->fee_type }} (Rs. {{ number_format($fs->amount) }}) - Due: {{ \Carbon\Carbon::parse($fs->due_date)->format('d M') }}
                        </option>
                    @endforeach
                </select>
            </div>
            @endif
        </form>
    </div>
</div>

@if($selectedClassId && $selectedStructureId)
{{-- Students Table --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 pt-4 pb-3 d-flex align-items-center justify-content-between">
        <h6 class="fw-bold mb-0"><i class="bi bi-people-fill text-primary me-2"></i>Students List</h6>
        <div class="search-box">
            <div class="input-group input-group-sm" style="width: 250px;">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="studentSearch" class="form-control bg-light border-start-0" placeholder="Search student name...">
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="studentsTable">
                <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4 py-3">Roll No</th>
                        <th>Student Name</th>
                        <th class="text-center">Fee Status</th>
                        <th class="text-end pe-4">Mark Payment</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        @php
                            $payment = $student->feePayments->first();
                            $status = $payment ? $payment->status : 'unpaid';
                        @endphp
                        <tr>
                            <td class="ps-4 fw-bold text-muted">{{ $student->roll_no }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-3" style="width:36px;height:36px;font-weight:700;font-size:0.8rem">
                                        {{ strtoupper(substr($student->name, 0, 1)) }}
                                    </div>
                                    <div class="fw-bold small mb-0">{{ $student->name }}</div>
                                </div>
                            </td>
                            <td class="text-center" id="status-badge-{{ $student->id }}">
                                @if($status === 'paid')
                                    <span class="badge bg-success-subtle text-success border border-success border-opacity-10 px-3 py-2 rounded-pill">
                                        <i class="bi bi-check-circle-fill me-1"></i>Paid
                                    </span>
                                @elseif($status === 'partial')
                                    <span class="badge bg-warning-subtle text-warning border border-warning border-opacity-10 px-3 py-2 rounded-pill">
                                        <i class="bi bi-clock-history me-1"></i>Partial
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger border-opacity-10 px-3 py-2 rounded-pill">
                                        <i class="bi bi-x-circle-fill me-1"></i>Unpaid
                                    </span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group shadow-sm rounded-pill overflow-hidden" role="group">
                                    <button type="button" class="btn btn-sm {{ $status === 'paid' ? 'btn-success' : 'btn-outline-success' }} btn-update-status" data-student="{{ $student->id }}" data-status="paid">
                                        <i class="bi bi-check-lg me-1"></i>Paid
                                    </button>
                                    <button type="button" class="btn btn-sm {{ $status === 'partial' ? 'btn-warning text-dark' : 'btn-outline-warning text-dark' }} btn-update-status" data-student="{{ $student->id }}" data-status="partial">
                                        Partial
                                    </button>
                                    <button type="button" class="btn btn-sm {{ $status === 'unpaid' ? 'btn-danger' : 'btn-outline-danger' }} btn-update-status" data-student="{{ $student->id }}" data-status="unpaid">
                                        <i class="bi bi-x-lg me-1"></i>Unpaid
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <i class="bi bi-people fs-1 text-muted opacity-25 d-block mb-2"></i>
                                <h6 class="fw-bold text-muted">No Students Found</h6>
                                <p class="text-muted small">This class has no active students.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<style>
    .bg-success-subtle { background-color: #d1fae5; }
    .bg-warning-subtle { background-color: #fef3c7; }
    .bg-danger-subtle { background-color: #fee2e2; }
    .btn-update-status { font-weight: 600; font-size: 0.75rem; padding: 6px 12px; }
</style>

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Search functionality
        const searchInput = document.getElementById('studentSearch');
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const value = this.value.toLowerCase();
                const rows = document.querySelectorAll('#studentsTable tbody tr');
                rows.forEach(row => {
                    const name = row.querySelector('.fw-bold.small').textContent.toLowerCase();
                    const roll = row.querySelector('.ps-4').textContent.toLowerCase();
                    if (name.includes(value) || roll.includes(value)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }

        const buttons = document.querySelectorAll('.btn-update-status');
        const csrfToken = '{{ csrf_token() }}';
        const feeStructureId = '{{ $selectedStructureId }}';

        buttons.forEach(button => {
            button.addEventListener('click', function() {
                const studentId = this.dataset.student;
                const newStatus = this.dataset.status;

                const rowButtons = this.closest('.btn-group').querySelectorAll('button');
                rowButtons.forEach(btn => btn.disabled = true);
                
                const originalHtml = this.innerHTML;
                this.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';

                fetch('{{ route("admin.fee-payments.quick-update") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        student_id: studentId,
                        fee_structure_id: feeStructureId,
                        status: newStatus
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        rowButtons.forEach(btn => {
                            btn.disabled = false;
                            const status = btn.dataset.status;
                            if (status === 'paid') {
                                btn.className = `btn btn-sm btn-update-status ${status === newStatus ? 'btn-success' : 'btn-outline-success'}`;
                            } else if (status === 'partial') {
                                btn.className = `btn btn-sm btn-update-status ${status === newStatus ? 'btn-warning text-dark' : 'btn-outline-warning text-dark'}`;
                            } else {
                                btn.className = `btn btn-sm btn-update-status ${status === newStatus ? 'btn-danger' : 'btn-outline-danger'}`;
                            }
                        });

                        this.innerHTML = originalHtml;

                        const badgeContainer = document.getElementById(`status-badge-${studentId}`);
                        if (newStatus === 'paid') {
                            badgeContainer.innerHTML = `<span class="badge bg-success-subtle text-success border border-success border-opacity-10 px-3 py-2 rounded-pill"><i class="bi bi-check-circle-fill me-1"></i>Paid</span>`;
                        } else if (newStatus === 'partial') {
                            badgeContainer.innerHTML = `<span class="badge bg-warning-subtle text-warning border border-warning border-opacity-10 px-3 py-2 rounded-pill"><i class="bi bi-clock-history me-1"></i>Partial</span>`;
                        } else {
                            badgeContainer.innerHTML = `<span class="badge bg-danger-subtle text-danger border border-danger border-opacity-10 px-3 py-2 rounded-pill"><i class="bi bi-x-circle-fill me-1"></i>Unpaid</span>`;
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    rowButtons.forEach(btn => btn.disabled = false);
                    this.innerHTML = originalHtml;
                    alert('An error occurred. Please try again.');
                });
            });
        });
    });
</script>
@endsection
@endsection
