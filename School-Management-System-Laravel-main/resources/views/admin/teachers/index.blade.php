@extends('layouts.app')
@section('title', 'Teachers Management')
@section('page-title', 'Teachers Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-1" style="color:#1e3a8a;">All Teachers</h5>
        <p class="text-muted small mb-0">Total: {{ $teachers->total() }} teachers on staff</p>
    </div>
    <a href="{{ route('admin.teachers.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus-fill me-2"></i>Add New Teacher
    </a>
</div>

{{-- Search --}}
<div class="card mb-4">
    <div class="card-body py-3 px-4">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Search Teachers</label>
                <div class="input-group">
                    <span class="input-group-text bg-white" style="border-color:#e2e8f0;"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Search by name or employee code..."
                           value="{{ request('search') }}" style="border-left:none;">
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Search</button>
                @if(request('search'))
                    <a href="{{ route('admin.teachers.index') }}" class="btn btn-outline-secondary">Clear</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Teacher</th>
                        <th>Employee Code</th>
                        <th>Qualification</th>
                        <th>Phone</th>
                        <th>Joining Date</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teachers as $teacher)
                        <tr>
                            <td class="ps-4 text-muted small">{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="d-flex align-items-center justify-content-center fw-bold"
                                         style="width:38px;height:38px;border-radius:10px;background:#dbeafe;color:#1d4ed8;font-size:0.9rem;">
                                        {{ strtoupper(substr($teacher->user->name ?? 'T', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold" style="color:#1e3a8a;">{{ $teacher->user->name ?? 'N/A' }}</div>
                                        <div class="text-muted small">{{ $teacher->user->email ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge" style="background:#eef2f6;color:#1e3a8a;font-weight:700;letter-spacing:0.5px;">{{ $teacher->employee_code }}</span></td>
                            <td class="fw-500">{{ $teacher->qualification }}</td>
                            <td class="fw-500">{{ $teacher->phone }}</td>
                            <td class="small text-muted">{{ $teacher->joining_date->format('d M Y') }}</td>
                            <td class="text-end pe-4">
                                <div class="d-flex gap-1 justify-content-end">
                                    <a href="{{ route('admin.teachers.assign-subjects', $teacher) }}"
                                       class="btn btn-sm btn-outline-success" title="Assign Subjects">
                                        <i class="bi bi-book"></i>
                                    </a>
                                    <a href="{{ route('admin.teachers.edit', $teacher) }}"
                                       class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.teachers.destroy', $teacher) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this teacher?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-person-badge fs-1 d-block mb-2 opacity-25"></i>
                                No teachers found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($teachers->hasPages())
        <div class="card-footer bg-white border-top py-3 px-4">{{ $teachers->links() }}</div>
    @endif
</div>
@endsection
