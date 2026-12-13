@extends('layouts.app')
@section('title', 'Add Fee Structure')
@section('page-title', 'Add Fee Structure')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4">
                <h6 class="fw-bold mb-0"><i class="bi bi-cash text-primary me-2"></i>New Fee Structure</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.fee-structures.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Class *</label>
                        <select name="class_id" class="form-select @error('class_id') is-invalid @enderror" required>
                            <option value="">Select Class</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>{{ $class->full_name }}</option>
                            @endforeach
                        </select>
                        @error('class_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Fee Type *</label>
                        <input type="text" name="fee_type" class="form-control @error('fee_type') is-invalid @enderror"
                               value="{{ old('fee_type') }}" placeholder="e.g. Tuition Fee, Exam Fee" required>
                        @error('fee_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Amount (Rs.) *</label>
                        <input type="number" step="0.01" name="amount" class="form-control @error('amount') is-invalid @enderror"
                               value="{{ old('amount') }}" placeholder="5000" required>
                        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Due Date *</label>
                        <input type="date" name="due_date" class="form-control @error('due_date') is-invalid @enderror"
                               value="{{ old('due_date') }}" required>
                        @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>Save</button>
                        <a href="{{ route('admin.fee-structures.index') }}" class="btn btn-light px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@section('scripts')
<script>
    document.querySelector('select[name="class_id"]').addEventListener('change', function() {
        const text = this.options[this.selectedIndex].text.toLowerCase();
        const amountInput = document.querySelector('input[name="amount"]');
        
        if (text.includes('1') || text.includes('2') || text.includes('3')) {
            amountInput.value = '2000';
        } else if (text.includes('4') || text.includes('5') || text.includes('6')) {
            amountInput.value = '2500';
        }
    });
</script>
@endsection
@endsection
