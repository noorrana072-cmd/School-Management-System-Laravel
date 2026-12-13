@extends('layouts.app')
@section('title', 'My Profile')
@section('page-title', 'Student Profile')

@section('content')
<div class="row">
    <div class="col-lg-4">
        {{-- Profile Card --}}
        <div class="card text-center p-4 mb-4" style="border:1px solid #dbeafe;">
            <div class="card-body">
                <div class="position-relative d-inline-block mb-3">
                    <div class="d-flex align-items-center justify-content-center mx-auto fw-bold"
                         style="width:96px;height:96px;font-size:2.8rem;border-radius:24px;background:linear-gradient(135deg,#1d4ed8,#3b82f6);color:#fff;">
                        {{ strtoupper(substr($student->name, 0, 1)) }}
                    </div>
                    <span class="position-absolute bottom-0 end-0 badge rounded-pill bg-success border border-white border-3 p-2">
                        <span class="visually-hidden">Active</span>
                    </span>
                </div>
                <h5 class="fw-bold mb-1" style="color:#1e3a8a;">{{ $student->name }}</h5>
                <p class="text-muted small mb-3">Student ID: <strong>{{ $student->roll_no }}</strong></p>
                <div class="d-grid">
                    <span class="badge py-2 fs-6" style="background:#dbeafe;color:#1d4ed8;font-weight:700;border-radius:8px;">
                        {{ $student->classRoom->full_name ?? 'N/A' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Contact Brief --}}
        <div class="card border-0 shadow-sm p-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3 border-bottom pb-2">Contact Info</h6>
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-envelope text-primary me-3"></i>
                    <div class="small">
                        <div class="text-muted">Email Address</div>
                        <div class="fw-semibold">{{ auth()->user()->email }}</div>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <i class="bi bi-geo-alt text-primary me-3"></i>
                    <div class="small">
                        <div class="text-muted">Home Address</div>
                        <div class="fw-semibold">{{ $student->address }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        {{-- Personal Details --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h6 class="fw-bold mb-0">Personal Details</h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="text-muted small d-block mb-1">Full Name</label>
                        <div class="p-3 bg-light rounded-3 fw-bold">{{ $student->name }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Roll Number</label>
                        <div class="p-3 rounded-3 fw-bold" style="background:#eff6ff;color:#1d4ed8;">{{ $student->roll_no }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block mb-1">Date of Birth</label>
                        <div class="p-3 bg-light rounded-3 fw-bold">{{ $student->dob->format('d M, Y') }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block mb-1">Gender</label>
                        <div class="p-3 bg-light rounded-3 fw-bold text-capitalize">{{ $student->gender }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block mb-1">Admission Date</label>
                        <div class="p-3 bg-light rounded-3 fw-bold">{{ $student->admission_date->format('d M, Y') }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block mb-1">Current Status</label>
                        <div class="p-3 bg-light rounded-3">
                            <span class="badge bg-success">Active Student</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Parent Info --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h6 class="fw-bold mb-0">Guardian Information</h6>
            </div>
            <div class="card-body p-4">
                @if($student->parent)
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <div class="rounded-circle bg-secondary bg-opacity-10 text-secondary d-flex align-items-center justify-content-center" style="width:50px; height:50px;">
                                <i class="bi bi-person-badge fs-4"></i>
                            </div>
                        </div>
                        <div class="col">
                            <div class="fw-bold">{{ $student->parent->name }}</div>
                            <div class="text-muted small">Registered Guardian</div>
                        </div>
                        <div class="col-auto">
                            <a href="mailto:{{ $student->parent->email }}" class="btn btn-sm btn-outline-primary">Contact</a>
                        </div>
                    </div>
                @else
                    <p class="text-muted mb-0 small">No guardian information linked to this profile.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
