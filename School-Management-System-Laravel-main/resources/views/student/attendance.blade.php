@extends('layouts.app')
@section('title', 'My Attendance')
@section('page-title', 'Attendance History')

@section('content')
{{-- Stats Overview --}}
<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 text-center p-4 h-100" style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);">
            <div class="text-primary opacity-50 mb-2"><i class="bi bi-calendar3 fs-3"></i></div>
            <div class="fs-1 fw-800 text-dark" style="font-weight: 800;">{{ $stats['total'] }}</div>
            <div class="text-muted small fw-bold text-uppercase">Total Days</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 text-center p-4 h-100" style="background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);">
            <div class="text-success opacity-50 mb-2"><i class="bi bi-check-circle-fill fs-3"></i></div>
            <div class="fs-1 fw-800 text-dark" style="font-weight: 800;">{{ $stats['present'] }}</div>
            <div class="text-muted small fw-bold text-uppercase">Present</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 text-center p-4 h-100" style="background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);">
            <div class="text-danger opacity-50 mb-2"><i class="bi bi-x-circle-fill fs-3"></i></div>
            <div class="fs-1 fw-800 text-dark" style="font-weight: 800;">{{ $stats['absent'] }}</div>
            <div class="text-muted small fw-bold text-uppercase">Absent</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 text-center p-4 h-100" style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);">
            <div class="text-warning opacity-50 mb-2"><i class="bi bi-info-circle-fill fs-3"></i></div>
            <div class="fs-1 fw-800 text-dark" style="font-weight: 800;">{{ $stats['leave'] }}</div>
            <div class="text-muted small fw-bold text-uppercase">Leave</div>
        </div>
    </div>
</div>

{{-- Attendance History --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-800 text-dark mb-0" style="font-weight: 800;">Daily Records</h5>
        <div class="badge bg-light text-dark border px-3 py-2 rounded-pill fw-bold">
            Attendance Percentage: <span class="text-primary">{{ $stats['total'] > 0 ? round(($stats['present'] / $stats['total']) * 100, 1) : 0 }}%</span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3">#</th>
                        <th class="py-3">Date</th>
                        <th class="py-3">Day</th>
                        <th class="py-3">Status</th>
                        <th class="pe-4 py-3 text-end">Remark</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendance as $record)
                        <tr>
                            <td class="ps-4 text-muted small">{{ $loop->iteration }}</td>
                            <td class="fw-bold">{{ date('d M Y', strtotime($record->date)) }}</td>
                            <td class="text-muted small">{{ date('l', strtotime($record->date)) }}</td>
                            <td>
                                @if($record->status === 'present')
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-bold">
                                        <i class="bi bi-check-lg me-1"></i>Present
                                    </span>
                                @elseif($record->status === 'absent')
                                    <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill fw-bold">
                                        <i class="bi bi-x-lg me-1"></i>Absent
                                    </span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill fw-bold">
                                        <i class="bi bi-info-lg me-1"></i>Leave
                                    </span>
                                @endif
                            </td>
                            <td class="pe-4 text-end text-muted small">
                                {{ $record->remark ?: '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-calendar-x fs-1 d-block mb-2 opacity-25"></i>
                                No attendance records found yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($attendance->hasPages())
        <div class="card-footer bg-white border-0 py-3 px-4">
            {{ $attendance->links() }}
        </div>
    @endif
</div>

@endsection
