@extends('layouts.app')
@section('title', 'Marks Entry')
@section('page-title', 'Exam Marks Entry')

@section('content')
{{-- Exam Selector --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Select Exam *</label>
                <select name="exam_id" class="form-select" required>
                    <option value="">-- Select Exam --</option>
                    @foreach($exams as $e)
                        <option value="{{ $e->id }}" {{ request('exam_id') == $e->id ? 'selected' : '' }}>
                            {{ $e->exam_name }} ({{ $e->classRoom->full_name ?? 'N/A' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Load Students</button>
            </div>
            @if($exam)
                <div class="col-md-5 text-end">
                    <a href="{{ route('admin.results.report-card') }}?exam_id={{ $exam->id }}&student_id=1"
                       class="btn btn-outline-success btn-sm">
                        <i class="bi bi-file-earmark-pdf me-1"></i>Download Report Card
                    </a>
                </div>
            @endif
        </form>
    </div>
</div>

@if($exam && $students->isNotEmpty())
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 pt-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-pencil-square text-primary me-2"></i>
                {{ $exam->exam_name }} — {{ $exam->classRoom->full_name }}
            </h6>
            <p class="text-muted small mt-1">Enter marks for each subject. Total marks default to 100.</p>
        </div>
        <div class="card-body p-0">
            <form action="{{ route('admin.results.store') }}" method="POST">
                @csrf
                <input type="hidden" name="exam_id" value="{{ $exam->id }}">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Student</th>
                                <th>Roll No</th>
                                @foreach($subjects as $subject)
                                    <th class="text-center" style="min-width:130px">
                                        {{ $subject->subject_name }}
                                        <div class="text-muted fw-normal" style="font-size:0.7rem">Obtained / Total</div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                                {{-- Get existing results for this student --}}
                                @php
                                    $studentResults = \App\Models\Result::where('student_id', $student->id)
                                        ->where('exam_id', $exam->id)->pluck('marks_obtained', 'subject_id');
                                    $studentTotals = \App\Models\Result::where('student_id', $student->id)
                                        ->where('exam_id', $exam->id)->pluck('total_marks', 'subject_id');
                                @endphp
                                <tr>
                                    <td class="ps-3 fw-semibold small">{{ $student->name }}</td>
                                    <td><code class="small">{{ $student->roll_no }}</code></td>
                                    @foreach($subjects as $subject)
                                        <td>
                                            <div class="d-flex gap-1">
                                                <input type="number" step="0.5" min="0"
                                                       name="results[{{ $student->id }}][{{ $subject->id }}][marks_obtained]"
                                                       class="form-control form-control-sm text-center"
                                                       value="{{ $studentResults->get($subject->id, '') }}"
                                                       placeholder="--">
                                                <span class="align-self-center text-muted">/</span>
                                                <input type="number" min="1"
                                                       name="results[{{ $student->id }}][{{ $subject->id }}][total_marks]"
                                                       class="form-control form-control-sm text-center"
                                                       value="{{ $studentTotals->get($subject->id, 100) }}"
                                                       style="max-width:65px">
                                            </div>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i>Save All Marks
                    </button>
                </div>
            </form>
        </div>
    </div>
@elseif($exam)
    <div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-2"></i>No active students found in this class.</div>
@endif
@endsection
