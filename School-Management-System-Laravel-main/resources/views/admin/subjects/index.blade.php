@extends('layouts.app')
@section('title', 'Subjects Management')
@section('page-title', 'Subjects Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-1" style="color:#1e3a8a;">All Subjects</h5>
        <p class="text-muted small mb-0">Manage subjects assigned to each class</p>
    </div>
    <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle-fill me-2"></i>Add New Subject
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">#</th>
                    <th>Subject Name</th>
                    <th>Class</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subjects as $subject)
                    <tr>
                        <td class="ps-4 text-muted small">{{ $loop->iteration }}</td>
                        <td class="fw-bold" style="color:#1e3a8a;">{{ $subject->subject_name }}</td>
                        <td>
                            <span class="badge" style="background:#dbeafe;color:#1d4ed8;font-weight:700;">
                                {{ $subject->classRoom->full_name ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.subjects.edit', $subject) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.subjects.destroy', $subject) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete this subject?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-5">
                            <i class="bi bi-book fs-1 d-block mb-2 opacity-25"></i>
                            No subjects found. Add your first subject to get started.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($subjects->hasPages())
        <div class="card-footer bg-white border-top py-3 px-4">{{ $subjects->links() }}</div>
    @endif
</div>
@endsection
