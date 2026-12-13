@extends('layouts.app')
@section('title', 'Teacher Dashboard')
@section('page-title', 'Teacher Dashboard')

@section('content')
{{-- Unified Welcome Header --}}
<div class="d-flex align-items-center justify-content-between mb-5">
    <div>
        <h3 class="fw-800 text-dark mb-1" style="font-weight: 800; letter-spacing: -1px;">
            @php
                $hour = date('H');
                $greeting = $hour < 12 ? 'Good Morning' : ($hour < 17 ? 'Good Afternoon' : 'Good Evening');
            @endphp
            {{ $greeting }}, {{ auth()->user()->name }}!
        </h3>
        <p class="text-muted mb-0">
            @if($teacher)
                Emp Code: <strong>{{ $teacher->employee_code }}</strong> &bull; Qualification: <strong>{{ $teacher->qualification }}</strong>
            @else
                Welcome back to your dashboard.
            @endif
        </p>
    </div>
    <div class="d-none d-md-block">
        <div class="text-end">
            <div class="fw-bold text-dark">{{ date('l, d M Y') }}</div>
            <div class="small text-muted"><i class="bi bi-clock me-1"></i>System Active</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card stat-card h-100" style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border:1px solid #bfdbfe;">
            <div class="card-body p-4 d-flex align-items-center gap-4">
                <div class="stat-icon bg-white shadow-sm" style="color:#1d4ed8;">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>
                <div>
                    <div class="fw-bold text-uppercase mb-1" style="letter-spacing:1px;font-size:0.65rem;color:#64748b;">Today's Marked Classes</div>
                    <div class="fs-2 fw-bold" style="font-weight:800;color:#1e3a8a;">{{ $todayAttendanceClasses }}</div>
                    <div class="small fw-bold" style="color:#1d4ed8;"><i class="bi bi-activity me-1"></i>Live</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card h-100" style="background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%); border:1px solid #a7f3d0;">
            <div class="card-body p-4 d-flex align-items-center gap-4">
                <div class="stat-icon bg-white shadow-sm" style="color:#059669;">
                    <i class="bi bi-building"></i>
                </div>
                <div>
                    <div class="fw-bold text-uppercase mb-1" style="letter-spacing:1px;font-size:0.65rem;color:#64748b;">Total Classes</div>
                    <div class="fs-2 fw-bold" style="font-weight:800;color:#064e3b;">{{ $totalClasses }}</div>
                    <div class="small fw-bold" style="color:#059669;"><i class="bi bi-check-circle-fill me-1"></i>Assigned</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card h-100" style="background: linear-gradient(135deg, #eef2f6 0%, #dbeafe 100%); border:1px solid #bfdbfe;">
            <div class="card-body p-4 d-flex align-items-center gap-4">
                <div class="stat-icon bg-white shadow-sm" style="color:#7c3aed;">
                    <i class="bi bi-journal-text"></i>
                </div>
                <div>
                    <div class="fw-bold text-uppercase mb-1" style="letter-spacing:1px;font-size:0.65rem;color:#64748b;">Upcoming Exams</div>
                    <div class="fs-2 fw-bold" style="font-weight:800;color:#1e3a8a;">{{ $upcomingExams->count() }}</div>
                    <div class="small fw-bold text-muted">Scheduled</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Quick Actions --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-dark" style="font-weight: 800;"><i class="bi bi-lightning-fill text-warning me-2"></i>Quick Actions</h6>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="d-grid gap-3">
                    <a href="{{ route('teacher.attendance.mark') }}" class="btn btn-primary rounded-3 py-3 text-start fw-bold shadow-sm" style="transition: all 0.2s;">
                        <i class="bi bi-calendar-check me-3 fs-5"></i>Mark Attendance
                    </a>
                    <a href="{{ route('teacher.attendance.report') }}" class="btn btn-outline-primary rounded-3 py-3 text-start fw-bold" style="border-width: 1.5px; transition: all 0.2s;">
                        <i class="bi bi-bar-chart me-3 fs-5"></i>View Attendance Report
                    </a>
                    <a href="{{ route('teacher.results.entry') }}" class="btn btn-outline-success rounded-3 py-3 text-start fw-bold" style="border-width: 1.5px; transition: all 0.2s;">
                        <i class="bi bi-pencil-square me-3 fs-5"></i>Enter Exam Marks
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Upcoming Exams --}}
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-dark" style="font-weight: 800;"><i class="bi bi-journal-text text-danger me-2"></i>Upcoming Exams</h6>
                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2">Schedule</span>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush mt-2">
                    @forelse($upcomingExams as $exam)
                        <div class="list-group-item border-0 px-4 py-3 bg-transparent">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="d-flex align-items-center justify-content-center fw-bold rounded-3" style="width:42px;height:42px;font-size:0.8rem;background:#dbeafe;color:#1d4ed8;">
                                        {{ $exam->classRoom->section ?? '?' }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark mb-0 small">{{ $exam->exam_name }}</div>
                                        <div class="text-muted" style="font-size:0.75rem">
                                            {{ $exam->classRoom->full_name ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-warning-subtle text-warning border border-warning border-opacity-10 px-3 py-2 rounded-pill fw-bold" style="background-color: #fef3c7; color: #d97706;">
                                        <i class="bi bi-calendar-event me-1"></i>{{ $exam->start_date->format('d M Y') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-journal-x fs-1 d-block mb-2 opacity-25"></i>
                            <p class="small mb-0">No upcoming exams scheduled.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 15px rgba(0,0,0,0.05); }
</style>
@endsection
