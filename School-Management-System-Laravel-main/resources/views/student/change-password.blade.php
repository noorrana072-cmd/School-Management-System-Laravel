@extends('layouts.app')
@section('title', 'Change Password')
@section('page-title', 'Security Settings')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header border-0 pt-4 pb-3 px-4" style="background:linear-gradient(135deg,#eff6ff,#dbeafe);border-bottom:1px solid #bfdbfe !important;">
                <h6 class="fw-bold mb-1" style="color:#1e3a8a;"><i class="bi bi-shield-lock-fill me-2" style="color:#1d4ed8;"></i>Change My Password</h6>
                <p class="text-muted small mb-0">Enter your current password to set a new one.</p>
            </div>
            <div class="card-body px-4 pb-4">
                <form action="{{ route('student.update-password') }}" method="POST">
                    @csrf
                    
                    {{-- Current Password --}}
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Current Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-key text-muted"></i></span>
                            <input type="password" name="current_password" class="form-control bg-light border-start-0 @error('current_password') is-invalid @enderror" 
                                   placeholder="Enter current password" required>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4 opacity-10">

                    {{-- New Password --}}
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">New Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock-fill text-muted"></i></span>
                            <input type="password" name="new_password" id="new_password" class="form-control bg-light border-start-0 @error('new_password') is-invalid @enderror" 
                                   placeholder="Min. 6 characters" required>
                            <button class="btn btn-outline-light border border-start-0 text-muted" type="button" onclick="togglePass('new_password')">
                                <i class="bi bi-eye"></i>
                            </button>
                            @error('new_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Confirm Password --}}
                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Confirm New Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-check-all text-muted"></i></span>
                            <input type="password" name="new_password_confirmation" id="confirm_password" class="form-control bg-light border-start-0" 
                                   placeholder="Repeat new password" required>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary py-2 fw-bold">
                            <i class="bi bi-shield-check me-2"></i>Update Password
                        </button>
                        <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary py-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="alert alert-info border-0 mt-4 shadow-sm">
            <div class="d-flex">
                <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                <div class="small">
                    <strong>Note:</strong> After changing your password, you will need to use the <strong>new password</strong> for your next login. Please keep it safe.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePass(id) {
        const input = document.getElementById(id);
        const icon = event.currentTarget.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>
@endsection
