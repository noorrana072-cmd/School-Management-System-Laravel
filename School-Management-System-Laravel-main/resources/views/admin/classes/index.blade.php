@extends('layouts.app')
@section('title', 'Manage Classes')
@section('page-title', 'Classes Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-1" style="color:#1e3a8a;">All Classes</h5>
        <p class="text-muted small mb-0">Manage school classes and sections</p>
    </div>
    <a href="{{ route('admin.classes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle-fill me-2"></i>Add New Class
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Class Name</th>
                        <th>Section</th>
                        <th>Total Students</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($classes as $class)
                        <tr>
                            <td class="ps-4 text-muted small">{{ $loop->iteration }}</td>
                            <td class="fw-bold" style="color:#1e3a8a;">{{ $class->class_name }}</td>
                            <td>
                                <span class="badge" style="background:#dbeafe;color:#1d4ed8;font-weight:700;">
                                    Section {{ $class->section }}
                                </span>
                            </td>
                            <td>
                                <span class="badge" style="background:#dcfce7;color:#15803d;font-weight:700;">
                                    {{ $class->students_count }} Students
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.classes.edit', $class) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.classes.destroy', $class) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this class?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="bi bi-building fs-1 d-block mb-2 opacity-25"></i>
                                No classes found. Add your first class to get started.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($classes->hasPages())
        <div class="card-footer bg-white border-top py-3 px-4">{{ $classes->links() }}</div>
    @endif
</div>
@endsection
