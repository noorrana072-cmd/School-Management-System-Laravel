@extends('layouts.app')
@section('title', 'Mark Attendance')
@section('page-title', 'Mark Attendance')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Class *</label>
                <select name="class_id" class="form-select" required>
                    <option value="">Select Class</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Date *</label>
                <input type="date" name="date" class="form-control" value="{{ $date }}" max="{{ date('Y-m-d') }}" required>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-people me-1"></i>Load Students
                </button>
            </div>
        </form>
    </div>
</div>

@if($selectedClass && $students->isNotEmpty())
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-0">
                <i class="bi bi-calendar-check text-primary me-2"></i>
                {{ $selectedClass->full_name }} &mdash; {{ \Carbon\Carbon::parse($date)->format('d M Y') }}
            </h6>
            <p class="text-muted small mb-0 mt-1">{{ $students->count() }} students</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" onclick="markAll('present')" class="btn btn-sm btn-outline-success">
                <i class="bi bi-check-all me-1"></i>All Present
            </button>
            <button type="button" onclick="markAll('absent')" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-x-lg me-1"></i>All Absent
            </button>
        </div>
    </div>
    <div class="card-body p-0">
        <form action="{{ route('teacher.attendance.store') }}" method="POST">
            @csrf
            <input type="hidden" name="class_id" value="{{ $selectedClass->id }}">
            <input type="hidden" name="date" value="{{ $date }}">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Student</th>
                            <th>Roll No</th>
                            <th>Attendance Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $i => $student)
                        <tr>
                            <td class="ps-4 text-muted">{{ $i + 1 }}</td>
                            <td class="fw-semibold">{{ $student->name }}</td>
                            <td><code>{{ $student->roll_no }}</code></td>
                            <td>
                                <div class="d-flex gap-3">
                                    <div class="form-check mb-0">
                                        <input class="form-check-input att-radio" type="radio"
                                            name="attendance[{{ $student->id }}][status]"
                                            id="p_{{ $student->id }}" value="present"
                                            {{ ($student->attendance_status ?? 'present') === 'present' ? 'checked' : '' }} required>
                                        <label class="form-check-label text-success fw-semibold" for="p_{{ $student->id }}">Present</label>
                                    </div>
                                    <div class="form-check mb-0">
                                        <input class="form-check-input att-radio" type="radio"
                                            name="attendance[{{ $student->id }}][status]"
                                            id="a_{{ $student->id }}" value="absent"
                                            {{ ($student->attendance_status ?? '') === 'absent' ? 'checked' : '' }}>
                                        <label class="form-check-label text-danger fw-semibold" for="a_{{ $student->id }}">Absent</label>
                                    </div>
                                    <div class="form-check mb-0">
                                        <input class="form-check-input att-radio" type="radio"
                                            name="attendance[{{ $student->id }}][status]"
                                            id="l_{{ $student->id }}" value="leave"
                                            {{ ($student->attendance_status ?? '') === 'leave' ? 'checked' : '' }}>
                                        <label class="form-check-label text-warning fw-semibold" for="l_{{ $student->id }}">Leave</label>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3 border-top">
                <button type="submit" class="btn btn-success px-5">
                    <i class="bi bi-check-lg me-1"></i>Save Attendance
                </button>
            </div>
        </form>
    </div>
</div>
@elseif($selectedClass)
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle me-2"></i>Is class mein koi active student nahi.
    </div>
@endif
@endsection

@section('scripts')
<script>
function markAll(status) {
    document.querySelectorAll('.att-radio').forEach(function(r) {
        if (r.value === status) r.checked = true;
    });
}
</script>
@endsection
