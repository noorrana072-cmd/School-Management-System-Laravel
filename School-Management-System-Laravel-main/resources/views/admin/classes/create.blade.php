@extends('layouts.app')
@section('title', 'Add Class')
@section('page-title', 'Add New Class')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4">
                <h6 class="fw-bold mb-0"><i class="bi bi-building me-2 text-primary"></i>New Class Details</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.classes.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Class Name <span class="text-danger">*</span></label>
                        <input type="text" name="class_name" class="form-control @error('class_name') is-invalid @enderror"
                               value="{{ old('class_name') }}" placeholder="e.g. Class 10" required>
                        @error('class_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Section / Category <span class="text-danger">*</span></label>
                        <select name="section" class="form-select @error('section') is-invalid @enderror" required>
                            <option value="A" {{ old('section') == 'A' ? 'selected' : '' }}>Category A</option>
                            <option value="B" {{ old('section') == 'B' ? 'selected' : '' }}>Category B</option>
                        </select>
                        @error('section')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Save Class</button>
                        <a href="{{ route('admin.classes.index') }}" class="btn btn-light px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
