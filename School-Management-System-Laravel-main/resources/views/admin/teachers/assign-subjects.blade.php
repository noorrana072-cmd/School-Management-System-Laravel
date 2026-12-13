@extends('layouts.app')
@section('title', 'Assign Subjects')
@section('page-title', 'Assign Subjects to Teacher')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-book-fill text-success me-2"></i>
                    Assigning subjects to: <span class="text-primary">{{ $teacher->user->name }}</span>
                </h6>
                <p class="text-muted small mt-1">Select the subjects you wish to assign to this teacher.</p>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.teachers.save-subjects', $teacher) }}" method="POST">
                    @csrf
                    @forelse($classes as $class)
                        <div class="mb-4">
                            <h6 class="fw-bold text-dark bg-light px-3 py-2 rounded">
                                <i class="bi bi-building me-2 text-primary"></i>{{ $class->full_name }}
                            </h6>
                            @if($class->subjects->count() > 0)
                                <div class="row g-2 px-3">
                                    @foreach($class->subjects as $subject)
                                        <div class="col-md-4">
                                            <div class="form-check form-check-card border rounded p-3">
                                                <input class="form-check-input" type="checkbox"
                                                       name="subjects[{{ $subject->id }}]"
                                                       value="{{ $class->id }}"
                                                       id="sub_{{ $subject->id }}"
                                                       {{ isset($assigned[$subject->id]) && $assigned[$subject->id] == $class->id ? 'checked' : '' }}>
                                                <label class="form-check-label w-100 ms-2" for="sub_{{ $subject->id }}">
                                                    <span class="fw-semibold small">{{ $subject->subject_name }}</span>
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted small px-3">No subjects found for this class.</p>
                            @endif
                        </div>
                    @empty
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>Please add classes and subjects first.
                        </div>
                    @endforelse

                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-success px-4"><i class="bi bi-check-lg me-1"></i>Save Assignments</button>
                        <a href="{{ route('admin.teachers.index') }}" class="btn btn-light px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
