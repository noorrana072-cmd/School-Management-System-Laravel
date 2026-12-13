@extends('layouts.app')
@section('title', 'Attendance Report')
@section('page-title', 'Monthly Attendance Report')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Class</label>
                <select name="class_id" class="form-select">
                    <option value="">Select Class</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Month</label>
                <select name="month" class="form-select">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                            {{ date('F', mktime(0,0,0,$m,1)) }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Year</label>
                <select name="year" class="form-select">
                    @for($y = date('Y'); $y >= date('Y')-2; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i>View
                </button>
            </div>
        </form>
    </div>
</div>

@if($selectedClass && $attendanceData->isNotEmpty())
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 pt-3">
        <h6 class="fw-bold mb-0">
            <i class="bi bi-calendar-month text-primary me-2"></i>
            {{ $selectedClass->full_name }} &mdash; {{ date('F Y', mktime(0,0,0,$month,1,$year)) }}
        </h6>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">#</th>
                    <th>Student</th>
                    <th class="text-success">Present</th>
                    <th class="text-danger">Absent</th>
                    <th class="text-warning">Leave</th>
                    <th>Total</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
                @foreach($attendanceData as $i => $data)
                <tr>
                    <td class="ps-3 text-muted">{{ $i + 1 }}</td>
                    <td>
                        <div class="fw-semibold small">{{ $data['student']->name }}</div>
                        <code class="small">{{ $data['student']->roll_no }}</code>
                    </td>
                    <td class="text-success fw-bold">{{ $data['present'] }}</td>
                    <td class="text-danger fw-bold">{{ $data['absent'] }}</td>
                    <td class="text-warning fw-bold">{{ $data['leave'] }}</td>
                    <td>{{ $data['total'] }}</td>
                    <td style="min-width:150px">
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height:8px">
                                <div class="progress-bar {{ $data['pct'] >= 75 ? 'bg-success' : ($data['pct'] >= 50 ? 'bg-warning' : 'bg-danger') }}"
                                     style="width:{{ $data['pct'] }}%"></div>
                            </div>
                            <span class="small fw-bold {{ $data['pct'] >= 75 ? 'text-success' : 'text-danger' }}">
                                {{ $data['pct'] }}%
                            </span>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@elseif($selectedClass)
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>Is period mein koi attendance record nahi mila.
    </div>
@endif
@endsection
