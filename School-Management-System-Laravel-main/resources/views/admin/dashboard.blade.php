@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('content')
{{-- Welcome Header --}}
<div class="d-flex align-items-center justify-content-between mb-5">
    <div>
        <h3 class="fw-800 text-dark mb-1" style="font-weight: 800; letter-spacing: -1px;">
            @php
                $hour = date('H');
                $greeting = $hour < 12 ? 'Good Morning' : ($hour < 17 ? 'Good Afternoon' : 'Good Evening');
            @endphp
            {{ $greeting }}, Admin!
        </h3>
        <p class="text-muted mb-0">Here's what's happening in your school today.</p>
    </div>
    <div class="d-none d-md-block">
        <div class="text-end">
            <div class="fw-bold text-dark">{{ date('l, d M Y') }}</div>
            <div class="small text-muted"><i class="bi bi-clock me-1"></i>System Active</div>
        </div>
    </div>
</div>

{{-- Stats Cards --}}
<div class="row g-4 mb-5">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100" style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border:1px solid #bfdbfe;">
            <div class="card-body p-4 d-flex align-items-center gap-4">
                <div class="stat-icon bg-white shadow-sm" style="color:#1d4ed8;">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <div class="fw-800 text-uppercase mb-1" style="letter-spacing:1px;font-size:0.65rem;color:#64748b;">Total Students</div>
                    <div class="fs-2 fw-bold" style="font-weight:800;color:#1e3a8a;">{{ $totalStudents }}</div>
                    <div class="small fw-bold" style="color:#1d4ed8;"><i class="bi bi-graph-up-arrow me-1"></i>Active</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100" style="background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%); border:1px solid #a7f3d0;">
            <div class="card-body p-4 d-flex align-items-center gap-4">
                <div class="stat-icon bg-white shadow-sm" style="color:#059669;">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
                <div>
                    <div class="fw-800 text-uppercase mb-1" style="letter-spacing:1px;font-size:0.65rem;color:#64748b;">Total Teachers</div>
                    <div class="fs-2 fw-bold" style="font-weight:800;color:#064e3b;">{{ $totalTeachers }}</div>
                    <div class="small fw-bold" style="color:#059669;"><i class="bi bi-check-circle-fill me-1"></i>Verified</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100" style="background: linear-gradient(135deg, #eef2f6 0%, #dbeafe 100%); border:1px solid #bfdbfe;">
            <div class="card-body p-4 d-flex align-items-center gap-4">
                <div class="stat-icon bg-white shadow-sm" style="color:#7c3aed;">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>
                <div>
                    <div class="fw-800 text-uppercase mb-1" style="letter-spacing:1px;font-size:0.65rem;color:#64748b;">Today Attendance</div>
                    <div class="fs-2 fw-bold" style="font-weight:800;color:#1e3a8a;">{{ $todayAttendancePct }}%</div>
                    <div class="small fw-bold text-muted">Live Status</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100" style="background: linear-gradient(135deg, #eff6ff 0%, #e0f2fe 100%); border:1px solid #7dd3fc;">
            <div class="card-body p-4 d-flex align-items-center gap-4">
                <div class="stat-icon bg-white shadow-sm" style="color:#0369a1;">
                    <i class="bi bi-cash-coin"></i>
                </div>
                <div>
                    <div class="fw-800 text-uppercase mb-1" style="letter-spacing:1px;font-size:0.65rem;color:#64748b;">Fee Collection</div>
                    <div class="fs-5 fw-bold" style="font-weight:800;color:#1e3a8a;">Rs. {{ number_format($monthlyFeeCollected) }}</div>
                    <div class="small fw-bold" style="color:#0369a1;">This Month</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Academic Explorer --}}
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm overflow-hidden rounded-4">
            <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-800 mb-0 text-dark" style="font-weight: 800;">
                        <i class="bi bi-grid-3x3-gap-fill text-indigo me-2"></i>Academic Explorer
                    </h5>
                    <p class="text-muted extra-small mb-0 mt-1">Quickly browse students by their respective class and section category</p>
                </div>
                <div class="badge bg-indigo bg-opacity-10 text-indigo py-2 px-3 rounded-pill fw-bold">
                    {{ count($groupedClasses) }} Classes Active
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    @forelse($groupedClasses as $className => $classes)
                        <div class="col-md-4 col-xl-2 col-sm-6">
                            <div class="p-3 border rounded-4 bg-light bg-opacity-30 h-100 transition-hover shadow-sm border-2 border-transparent hover-border-indigo">
                                <div class="fw-800 text-dark mb-3 border-bottom pb-2 small d-flex align-items-center justify-content-between" style="font-weight: 800;">
                                    <span><i class="bi bi-building me-2 opacity-50"></i>{{ $className }}</span>
                                    <span class="badge bg-white text-muted border fw-normal" style="font-size: 0.6rem;">{{ $classes->count() }} Sec</span>
                                </div>
                                <div class="d-flex flex-column gap-2">
                                    @foreach($classes->sortBy('section') as $cls)
                                        <button type="button" 
                                           class="btn btn-xs {{ $cls->section == 'A' ? 'btn-indigo' : 'btn-outline-indigo' }} w-100 fw-bold py-2 shadow-sm" 
                                           style="font-size: 0.75rem;"
                                           onclick="showStudents('{{ $className }}', '{{ $cls->section }}', {{ json_encode($cls->students->map(function($s){ return ['name'=>$s->name, 'roll'=>$s->roll_no, 'id'=>$s->id]; })) }})"
                                           title="View Category {{ $cls->section }} Students">
                                            Category {{ $cls->section }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5 text-muted">
                            <i class="bi bi-folder2-open fs-1 d-block mb-2 opacity-25"></i>
                            No classes configured yet.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Instant Student Modal -->
<div class="modal fade" id="studentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 bg-light rounded-top-4 py-3">
                <h6 class="modal-title fw-bold text-dark" id="modalTitle">Students List</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive" style="max-height: 400px;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-white sticky-top shadow-sm">
                            <tr>
                                <th class="ps-4 py-3 small text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Roll Number</th>
                                <th class="py-3 small text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Student Name</th>
                                <th class="pe-4 py-3 text-end small text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Quick Actions</th>
                            </tr>
                        </thead>
                        <tbody id="studentTableBody">
                            <!-- Students will be injected here -->
                        </tbody>
                    </table>
                </div>
                <div id="emptyMessage" class="text-center py-5 d-none">
                    <i class="bi bi-people-fill fs-1 text-muted opacity-25 d-block mb-2"></i>
                    <p class="text-muted small mb-0">No students found in this category.</p>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light rounded-bottom-4 py-2">
                <button type="button" class="btn btn-sm btn-secondary fw-bold px-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    function showStudents(className, section, students) {
        const title = document.getElementById('modalTitle');
        const body = document.getElementById('studentTableBody');
        const empty = document.getElementById('emptyMessage');
        
        title.innerHTML = `<i class="bi bi-building-fill text-indigo me-2"></i>${className} - Category ${section} Students`;
        body.innerHTML = '';
        
        if (students.length === 0) {
            empty.classList.remove('d-none');
            body.closest('.table-responsive').classList.add('d-none');
        } else {
            empty.classList.add('d-none');
            body.closest('.table-responsive').classList.remove('d-none');
            
            students.forEach(student => {
                const row = `
                    <tr>
                        <td class="ps-4">
                            <span class="badge bg-light text-primary border border-primary border-opacity-10 fw-bold px-2 py-1">
                                ${student.roll}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-indigo bg-opacity-10 text-indigo d-flex align-items-center justify-content-center me-2 fw-bold" style="width:28px;height:28px;font-size:0.7rem;">
                                    ${student.name.charAt(0).toUpperCase()}
                                </div>
                                <span class="fw-semibold text-dark">${student.name}</span>
                            </div>
                        </td>
                        <td class="pe-4 text-end">
                            <a href="/admin/students/${student.id}" class="btn btn-xs btn-outline-indigo" title="View Profile">
                                <i class="bi bi-eye"></i>
                            </a>
                             <a href="/admin/fee-payments/quick-list" class="btn btn-xs btn-outline-success" title="Collect Fee">
                                <i class="bi bi-cash-coin"></i>
                            </a>
                        </td>
                    </tr>
                `;
                body.insertAdjacentHTML('beforeend', row);
            });
        }
        
        const myModal = new bootstrap.Modal(document.getElementById('studentModal'));
        myModal.show();
    }
</script>

<style>
    .text-indigo { color: #1d4ed8; }
    .border-indigo { border-color: #1d4ed8 !important; }
    .btn-indigo { background-color: #1d4ed8; color: white; border: none; }
    .btn-indigo:hover { background-color: #1e3a8a; color: white; }
    .btn-outline-indigo { border: 1.5px solid #1d4ed8; color: #1d4ed8; background: transparent; }
    .btn-outline-indigo:hover { background-color: #1d4ed8; color: white; }
    .bg-indigo { background-color: #eff6ff; }
    .transition-hover:hover { transform: translateY(-3px); transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(29,78,216,0.12) !important; }
    .btn-xs { padding: 0.25rem 0.5rem; line-height: 1.2; border-radius: 6px; font-weight: 700; }
    .extra-small { font-size: 0.72rem; }
</style>

<div class="row g-4">
    {{-- Class-wise Students Chart --}}
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                <h6 class="fw-bold mb-0 text-dark" style="font-weight: 800;"><i class="bi bi-bar-chart-fill text-primary me-2"></i>Class-wise Students</h6>
            </div>
            <div class="card-body">
                <canvas id="classChart" height="260"></canvas>
            </div>
        </div>
    </div>

    {{-- Recent Students --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0 text-dark" style="font-weight: 800;"><i class="bi bi-person-plus-fill text-success me-2"></i>Recent Admissions</h6>
                <a href="{{ route('admin.students.index') }}" class="btn btn-sm btn-outline-primary border-0 fw-bold">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush mt-2">
                    @forelse($recentStudents as $student)
                        <div class="list-group-item border-0 px-4 py-3 bg-transparent">
                            <div class="d-flex align-items-center">
                                <div class="rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center me-3"
                                     style="width:42px;height:42px;font-weight:700;">
                                    {{ strtoupper(substr($student->name, 0, 1)) }}
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-bold text-dark mb-0 small">{{ $student->name }}</div>
                                    <div class="text-muted" style="font-size:0.75rem">
                                        <span class="text-primary fw-semibold">{{ $student->roll_no }}</span> &bull; {{ $student->classRoom->full_name ?? 'N/A' }}
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div class="small text-muted" style="font-size:0.7rem">{{ $student->created_at->diffForHumans() }}</div>
                                    <a href="{{ route('admin.fee-payments.bulk') }}" class="text-success" title="Collect Fee">
                                        <i class="bi bi-cash-coin"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-person-exclamation fs-1 d-block mb-2 opacity-25"></i>
                            No students admitted recently.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Quick Action Buttons --}}
<div class="row g-3 mt-2 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body px-4 py-4">
                <h6 class="fw-bold mb-3 text-dark" style="font-weight: 800;"><i class="bi bi-lightning-fill text-warning me-2"></i>Quick Actions</h6>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.students.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-person-plus me-1"></i>Admit Student
                    </a>
                    <a href="{{ route('admin.teachers.create') }}" class="btn btn-success btn-sm">
                        <i class="bi bi-person-badge me-1"></i>Add Teacher
                    </a>
                    <a href="{{ route('admin.exams.create') }}" class="btn btn-warning btn-sm text-dark">
                        <i class="bi bi-journal-plus me-1"></i>Create Exam
                    </a>
                    <a href="{{ route('admin.fee-payments.bulk') }}" class="btn btn-info btn-sm text-white">
                        <i class="bi bi-ui-checks-grid me-1"></i>Collect Fees
                    </a>
                    <a href="{{ route('admin.attendance.report') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-calendar-check me-1"></i>View Attendance
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('classChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($classWiseData->pluck('full_name')) !!},
            datasets: [{
                label: 'Students',
                data: {!! json_encode($classWiseData->pluck('students_count')) !!},
                backgroundColor: 'rgba(30, 64, 175, 0.7)',
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });
</script>
@endsection
