@extends('layouts.app')
@section('title', 'My Profile')
@section('page-title', 'Teacher Profile')

@section('content')
<div class="row">
    <div class="col-lg-4">
        {{-- Profile Card --}}
        <div class="card border-0 shadow-sm text-center p-4 mb-4">
            <div class="card-body">
                <div class="position-relative d-inline-block mb-3">
                    <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center mx-auto" 
                         style="width:100px; height:100px; font-size:3rem; font-weight:700">
                        {{ strtoupper(substr($teacher->name, 0, 1)) }}
                    </div>
                </div>
                <h5 class="fw-bold mb-1">{{ $teacher->name }}</h5>
                <p class="text-muted small mb-3">Faculty Member</p>
                <div class="d-grid">
                    <span class="badge bg-success bg-opacity-10 text-success py-2 fs-6">
                        {{ $teacher->subject->subject_name ?? 'Senior Teacher' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Quick Stats --}}
        <div class="card border-0 shadow-sm p-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3 border-bottom pb-2">Academic Info</h6>
                <div class="mb-3">
                    <label class="text-muted extra-small d-block mb-1">Employee ID</label>
                    <div class="fw-bold text-primary">{{ $teacher->teacher_id ?? 'T-'.str_pad($teacher->id, 4, '0', STR_PAD_LEFT) }}</div>
                </div>
                <div>
                    <label class="text-muted extra-small d-block mb-1">Primary Subject</label>
                    <div class="fw-bold text-dark">{{ $teacher->subject->subject_name ?? 'N/A' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        {{-- Professional Details --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h6 class="fw-bold mb-0">Professional Details</h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="text-muted small d-block mb-1">Full Legal Name</label>
                        <div class="p-3 bg-light rounded-3 fw-bold">{{ $teacher->name }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block mb-1">Official Email</label>
                        <div class="p-3 bg-light rounded-3 fw-bold">{{ auth()->user()->email }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block mb-1">Phone Number</label>
                        <div class="p-3 bg-light rounded-3 fw-bold text-primary">{{ $teacher->phone ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block mb-1">Joining Date</label>
                        <div class="p-3 bg-light rounded-3 fw-bold text-capitalize">{{ $teacher->joining_date ?? 'N/A' }}</div>
                    </div>
                    <div class="col-12">
                        <label class="text-muted small d-block mb-1">Home Address</label>
                        <div class="p-3 bg-light rounded-3 fw-bold">
                            <i class="bi bi-geo-alt me-2 text-primary"></i>{{ $teacher->address ?? 'Address not updated' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Verification Status --}}
        <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
            <div class="card-body p-4 text-white">
                <div class="d-flex align-items-center">
                    <i class="bi bi-patch-check-fill fs-1 me-3"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Verified Faculty Account</h6>
                        <p class="mb-0 opacity-75 small">Your account is fully verified and managed by the school administration.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .extra-small { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px; }
</style>
@endsection
