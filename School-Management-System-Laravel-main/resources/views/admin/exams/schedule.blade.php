@extends('layouts.app')
@section('title', 'Exam Schedule')
@section('page-title', 'Exam Schedule')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 pt-4 pb-0">
        <h6 class="fw-bold mb-0">
            <i class="bi bi-calendar-event text-primary me-2"></i>
            Schedule: {{ $exam->exam_name }} — {{ $exam->classRoom->full_name }}
        </h6>
        <p class="text-muted small mt-1">{{ $exam->start_date->format('d M') }} to {{ $exam->end_date->format('d M Y') }}</p>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.exams.save-schedule', $exam) }}" method="POST">
            @csrf
            <div id="schedule-container">
                @forelse($schedules as $i => $schedule)
                    <div class="row g-3 mb-3 schedule-row align-items-end border-bottom pb-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Subject *</label>
                            <select name="schedules[{{ $i }}][subject_id]" class="form-select" required>
                                <option value="">Select Subject</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}" {{ $schedule->subject_id == $subject->id ? 'selected' : '' }}>
                                        {{ $subject->subject_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Date *</label>
                            <input type="date" name="schedules[{{ $i }}][date]" class="form-control"
                                   value="{{ $schedule->date->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Start Time *</label>
                            <input type="time" name="schedules[{{ $i }}][start_time]" class="form-control"
                                   value="{{ $schedule->start_time }}" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">End Time *</label>
                            <input type="time" name="schedules[{{ $i }}][end_time]" class="form-control"
                                   value="{{ $schedule->end_time }}" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Room</label>
                            <input type="text" name="schedules[{{ $i }}][room]" class="form-control"
                                   value="{{ $schedule->room }}" placeholder="Hall A">
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-x-lg"></i></button>
                        </div>
                    </div>
                @empty
                    <div class="row g-3 mb-3 schedule-row align-items-end border-bottom pb-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Subject *</label>
                            <select name="schedules[0][subject_id]" class="form-select" required>
                                <option value="">Select Subject</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}">{{ $subject->subject_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Date *</label>
                            <input type="date" name="schedules[0][date]" class="form-control" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Start Time *</label>
                            <input type="time" name="schedules[0][start_time]" class="form-control" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">End Time *</label>
                            <input type="time" name="schedules[0][end_time]" class="form-control" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold">Room</label>
                            <input type="text" name="schedules[0][room]" class="form-control" placeholder="Hall A">
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-x-lg"></i></button>
                        </div>
                    </div>
                @endforelse
            </div>

            <button type="button" id="add-row" class="btn btn-outline-primary btn-sm mb-4">
                <i class="bi bi-plus-circle me-1"></i>Add Subject Row
            </button>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Save Schedule</button>
                <a href="{{ route('admin.exams.index') }}" class="btn btn-light px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let rowIndex = {{ count($schedules) > 0 ? count($schedules) : 1 }};
    const subjectsHtml = `{!! addslashes('<option value="">Select Subject</option>' . $subjects->map(fn($s) => '<option value="'.$s->id.'">'.$s->subject_name.'</option>')->implode('')) !!}`;

    document.getElementById('add-row').addEventListener('click', function () {
        const container = document.getElementById('schedule-container');
        const div = document.createElement('div');
        div.className = 'row g-3 mb-3 schedule-row align-items-end border-bottom pb-3';
        div.innerHTML = `
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Subject *</label>
                <select name="schedules[${rowIndex}][subject_id]" class="form-select" required>${subjectsHtml}</select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Date *</label>
                <input type="date" name="schedules[${rowIndex}][date]" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Start Time *</label>
                <input type="time" name="schedules[${rowIndex}][start_time]" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">End Time *</label>
                <input type="time" name="schedules[${rowIndex}][end_time]" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Room</label>
                <input type="text" name="schedules[${rowIndex}][room]" class="form-control" placeholder="Hall A">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-x-lg"></i></button>
            </div>`;
        container.appendChild(div);
        rowIndex++;
    });

    document.addEventListener('click', function (e) {
        if (e.target.closest('.remove-row')) {
            e.target.closest('.schedule-row').remove();
        }
    });
</script>
@endsection
