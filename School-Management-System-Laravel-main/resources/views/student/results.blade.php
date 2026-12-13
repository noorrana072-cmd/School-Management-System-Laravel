@extends('layouts.app')
@section('title', 'My Results')
@section('page-title', 'Exam Results')

@section('content')
<div class="row">
    <div class="col-12">
        @forelse($results as $examId => $examResults)
            @php $exam = $examResults->first()->exam; @endphp
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-primary">
                        <i class="bi bi-journal-check me-2"></i>{{ $exam->exam_name }}
                    </h6>
                    <span class="badge bg-light text-muted">{{ $exam->start_date->format('M Y') }}</span>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Subject</th>
                                    <th class="text-center">Obtained Marks</th>
                                    <th class="text-center">Total Marks</th>
                                    <th class="text-center">Percentage</th>
                                    <th class="text-center">Grade</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($examResults as $res)
                                    @php $pct = round(($res->marks_obtained / $res->total_marks) * 100, 1); @endphp
                                    <tr>
                                        <td class="fw-semibold">{{ $res->subject->subject_name }}</td>
                                        <td class="text-center fw-bold text-dark">{{ $res->marks_obtained }}</td>
                                        <td class="text-center text-muted">{{ $res->total_marks }}</td>
                                        <td class="text-center">
                                            <div class="d-flex align-items-center justify-content-center gap-2">
                                                <div class="progress flex-grow-1" style="height: 5px; min-width: 50px;">
                                                    <div class="progress-bar bg-primary" style="width: {{ $pct }}%"></div>
                                                </div>
                                                <span class="small">{{ $pct }}%</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge {{ $res->grade == 'F' ? 'bg-danger' : 'bg-success' }} bg-opacity-10 {{ $res->grade == 'F' ? 'text-danger' : 'text-success' }} px-3 py-1">
                                                {{ $res->grade }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                @php 
                                    $sumObt = $examResults->sum('marks_obtained');
                                    $sumTot = $examResults->sum('total_marks');
                                    $totalPct = $sumTot > 0 ? round(($sumObt / $sumTot) * 100, 1) : 0;
                                @endphp
                                <tr class="fw-bold">
                                    <td>Total Performance</td>
                                    <td class="text-center">{{ $sumObt }}</td>
                                    <td class="text-center">{{ $sumTot }}</td>
                                    <td class="text-center">{{ $totalPct }}%</td>
                                    <td class="text-center">
                                        <span class="text-primary">{{ $totalPct >= 50 ? 'PASS' : 'FAIL' }}</span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        @empty
            <div class="card border-0 shadow-sm p-5 text-center">
                <i class="bi bi-emoji-frown fs-1 text-muted mb-3"></i>
                <h5 class="text-muted">No exam results have been published yet.</h5>
            </div>
        @endforelse
    </div>
</div>
@endsection
