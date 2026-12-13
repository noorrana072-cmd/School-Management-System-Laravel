@extends('layouts.app')
@section('title', 'Exam Datesheet')
@section('page-title', 'Examination Schedule')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <div class="card border-0 shadow-sm overflow-hidden" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
            <div class="card-body p-4 text-white">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="fw-bold mb-1">Academic Datesheet</h4>
                        <p class="mb-0 opacity-75">View your upcoming examination schedule, timings, and venues.</p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <button class="btn btn-white text-primary fw-bold" onclick="window.print()">
                            <i class="bi bi-printer-fill me-2"></i>Print Datesheet
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @forelse($datesheet as $examName => $schedules)
        <div class="col-12 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-journal-text text-primary me-2"></i>{{ $examName }}
                    </h5>
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                        {{ count($schedules) }} Papers
                    </span>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr class="text-muted small">
                                    <th class="border-0 ps-0">Subject</th>
                                    <th class="border-0">Date</th>
                                    <th class="border-0">Day</th>
                                    <th class="border-0">Time Slot</th>
                                    <th class="border-0">Room / Hall</th>
                                    <th class="border-0 text-end">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($schedules as $sch)
                                    @php
                                        $isPast = $sch->date->isPast();
                                        $isToday = $sch->date->isToday();
                                    @endphp
                                    <tr class="{{ $isPast ? 'opacity-50' : ($isToday ? 'bg-light' : '') }}">
                                        <td class="ps-0">
                                            <div class="d-flex align-items-center">
                                                <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3" style="width: 40px; height: 40px;">
                                                    <i class="bi bi-book"></i>
                                                </div>
                                                <span class="fw-bold text-dark">{{ $sch->subject->subject_name }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="fw-semibold">{{ $sch->date->format('d M, Y') }}</span>
                                        </td>
                                        <td>
                                            <span class="text-muted">{{ $sch->date->format('l') }}</span>
                                        </td>
                                        <td>
                                            <div class="small">
                                                <i class="bi bi-clock-history me-1 text-primary"></i>
                                                {{ date('h:i A', strtotime($sch->start_time)) }} - {{ date('h:i A', strtotime($sch->end_time)) }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border fw-normal px-2">
                                                <i class="bi bi-geo-alt me-1"></i>{{ $sch->room ?? 'TBA' }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            @if($isPast)
                                                <span class="badge bg-secondary">Completed</span>
                                            @elseif($isToday)
                                                <span class="badge bg-danger animate-pulse">Happening Today</span>
                                            @else
                                                <span class="badge bg-success">Upcoming</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm py-5 text-center">
                <div class="card-body">
                    <img src="https://illustrations.popsy.co/gray/calendar.svg" alt="No Exams" style="height: 150px;" class="mb-4">
                    <h5 class="fw-bold">No Exam Schedule Found</h5>
                    <p class="text-muted">You have no upcoming or past exams scheduled at the moment.</p>
                </div>
            </div>
        </div>
    @endforelse
</div>

<style>
    .animate-pulse {
        animation: pulse-red 2s infinite;
    }
    @keyframes pulse-red {
        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.7); }
        70% { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(220, 38, 38, 0); }
        100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(220, 38, 38, 0); }
    }
    .btn-white {
        background: white;
        border: none;
        color: var(--primary);
    }
    .btn-white:hover {
        background: #f8fafc;
        transform: translateY(-2px);
    }
</style>
@endsection
