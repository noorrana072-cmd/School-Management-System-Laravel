@extends('layouts.app')
@section('title', 'Student Dashboard')
@section('page-title', 'My Dashboard')

@section('content')
{{-- Unified Welcome Header --}}
<div class="d-flex align-items-center justify-content-between mb-5">
    <div>
        <h3 class="fw-800 text-dark mb-1" style="font-weight: 800; letter-spacing: -1px;">
            @php
                $hour = date('H');
                $greeting = $hour < 12 ? 'Good Morning' : ($hour < 17 ? 'Good Afternoon' : 'Good Evening');
            @endphp
            {{ $greeting }}, {{ $student->name }}!
        </h3>
        <p class="text-muted mb-0">
            Roll No: <strong>{{ $student->roll_no }}</strong> &bull; Class: <strong>{{ $student->classRoom->full_name ?? 'N/A' }}</strong>
        </p>
    </div>
    <div class="d-none d-md-block">
        <div class="text-end">
            <div class="fw-bold text-dark">{{ date('l, d M Y') }}</div>
            <div class="small text-muted"><i class="bi bi-person-check-fill me-1"></i>Active Student</div>
        </div>
    </div>
</div>

{{-- Unified Stats Cards --}}
<div class="row g-4 mb-5">
    {{-- Attendance Card --}}
    <div class="col-md-4">
        <div class="card stat-card h-100" style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border:1px solid #bfdbfe;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-icon bg-white shadow-sm" style="color:#1d4ed8;">
                        <i class="bi bi-calendar2-check-fill"></i>
                    </div>
                    <span class="badge fw-bold px-3 py-2 rounded-pill" style="background:#dbeafe;color:#1d4ed8;font-size:0.7rem;">Attendance</span>
                </div>
                <h3 class="fw-bold mb-1" style="font-weight:800;color:#1e3a8a;">{{ $attendancePct }}%</h3>
                <div class="progress mt-3" style="height:6px;background:#bfdbfe;">
                    <div class="progress-bar" style="width:{{ $attendancePct }}%;background:#1d4ed8;"></div>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <p class="text-muted small fw-semibold mb-0" style="font-size:0.7rem;">Presence Rate</p>
                    <a href="{{ route('student.attendance') }}" class="small fw-bold text-decoration-none" style="color:#1d4ed8;font-size:0.7rem;">View History <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>

    {{-- Result Card --}}
    <div class="col-md-4">
        <div class="card stat-card border-0 rounded-4 h-100" style="background: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%);">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-icon bg-white text-accent shadow-sm" style="color: #8b5cf6; border-radius: 16px;">
                        <i class="bi bi-journal-check"></i>
                    </div>
                    <span class="badge bg-white text-accent fw-bold px-3 py-2 rounded-pill shadow-sm" style="color: #8b5cf6; font-size: 0.7rem;">Exams</span>
                </div>
                <h3 class="fw-800 text-dark mb-1" style="font-weight: 800;">{{ $results->count() }}</h3>
                <p class="text-muted small mt-2 mb-0 fw-semibold" style="font-size: 0.75rem;">Subjects Graded Recently</p>
                <div class="mt-3">
                    <a href="{{ route('student.results') }}" class="text-accent small fw-bold text-decoration-none" style="color: #8b5cf6; font-size: 0.7rem;">View Report Card <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>

    {{-- Fee Status Card --}}
    <div class="col-md-4">
        <div class="card stat-card h-100" style="background: linear-gradient(135deg, #eff6ff 0%, #e0f2fe 100%); border:1px solid #7dd3fc;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="stat-icon bg-white shadow-sm" style="color:#0369a1;">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <span class="badge fw-bold px-3 py-2 rounded-pill" style="background:#e0f2fe;color:#0369a1;font-size:0.7rem;">Fees</span>
                </div>
                <h3 class="fw-bold mb-1" style="font-weight:800;color:#1e3a8a;">Rs. {{ number_format($recentPayments->sum('amount_paid')) }}</h3>
                <p class="text-muted small mt-2 mb-0 fw-semibold" style="font-size:0.75rem;">Total Amount Paid</p>
                <div class="mt-3">
                    <a href="{{ route('student.fees') }}" class="small fw-bold text-decoration-none" style="color:#0369a1;font-size:0.7rem;">View Fee History <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Exam Date Sheet (Datesheet) --}}
    <div class="col-lg-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-dark" style="font-weight: 800;"><i class="bi bi-calendar-event text-danger me-2"></i>Upcoming Exam Schedule</h6>
                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2">Datesheet</span>
            </div>
            <div class="card-body px-4 pb-4 pt-2">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 border-top">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="ps-3 py-3">Exam Name</th>
                                <th class="py-3">Subject</th>
                                <th class="py-3">Date</th>
                                <th class="py-3">Time</th>
                                <th class="py-3">Room</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($upcomingExams as $sch)
                                <tr>
                                    <td class="ps-3"><span class="fw-bold text-dark">{{ $sch->exam->exam_name }}</span></td>
                                    <td class="fw-semibold">{{ $sch->subject->subject_name }}</td>
                                    <td><span class="badge bg-light text-dark border px-2 py-1">{{ $sch->date->format('d M, Y') }}</span></td>
                                    <td class="small text-muted fw-semibold"><i class="bi bi-clock me-1 opacity-50"></i> {{ date('h:i A', strtotime($sch->start_time)) }} - {{ date('h:i A', strtotime($sch->end_time)) }}</td>
                                    <td><span class="text-muted fw-bold">{{ $sch->room ?? 'TBA' }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <i class="bi bi-calendar-x fs-1 text-muted opacity-25 d-block mb-2"></i>
                                        <h6 class="fw-bold text-muted">No Upcoming Exams</h6>
                                        <p class="text-muted small mb-0">There are no exams scheduled for your class right now.</p>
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

<div class="row g-4 mt-1">
    {{-- Recent Grades --}}
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 pb-2 px-4">
                <h6 class="fw-bold mb-0 text-dark" style="font-weight: 800;"><i class="bi bi-graph-up text-primary me-2"></i>Recent Grades</h6>
            </div>
            <div class="card-body px-4 pb-4 pt-2">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 border-top">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="ps-3 py-3">Subject</th>
                                <th class="py-3">Exam</th>
                                <th class="text-center py-3">Marks</th>
                                <th class="text-center pe-3 py-3">Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($results as $res)
                                <tr>
                                    <td class="ps-3 fw-bold text-dark">{{ $res->subject->subject_name }}</td>
                                    <td class="small text-muted fw-semibold">{{ $res->exam->exam_name }}</td>
                                    <td class="text-center fw-bold">{{ $res->marks_obtained }} / {{ $res->total_marks }}</td>
                                    <td class="text-center pe-3">
                                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">{{ $res->grade }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <i class="bi bi-file-earmark-x fs-1 text-muted opacity-25 d-block mb-2"></i>
                                        <p class="text-muted small fw-bold mb-0">No exam results have been published yet.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Fee Timeline --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 pb-2 px-4">
                <h6 class="fw-bold mb-0 text-dark" style="font-weight: 800;"><i class="bi bi-receipt text-warning me-2"></i>Recent Payments</h6>
            </div>
            <div class="card-body px-4 pb-4 pt-2">
                <div class="list-group list-group-flush">
                    @forelse($recentPayments as $pay)
                        <div class="list-group-item px-4 py-3 border-0 mb-3 rounded-4" style="background-color: #f8fafc;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold text-dark mb-1" style="font-size: 0.9rem;">{{ $pay->feeStructure->fee_type }}</div>
                                    <div class="text-muted fw-semibold" style="font-size: 0.75rem;">
                                        <i class="bi bi-calendar-event me-1 opacity-50"></i>{{ $pay->payment_date->format('d M, Y') }}
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div class="text-success fw-900 mb-1" style="font-weight: 900;">Rs. {{ number_format($pay->amount_paid) }}</div>
                                    <span class="badge bg-success-subtle text-success px-2 py-1 rounded-pill" style="font-size: 0.65rem; background-color: #dcfce7; color: #166534;"><i class="bi bi-check-circle-fill me-1"></i>PAID</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="bi bi-wallet2 fs-1 text-muted opacity-25 d-block mb-2"></i>
                            <p class="text-muted small fw-bold mb-0">No fee payment records found.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .fw-800 { font-weight: 800; }
    .fw-900 { font-weight: 900; }
    .stat-card { transition: transform 0.3s ease, box-shadow 0.3s ease; }
    .stat-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.05) !important; }
</style>
@endsection
