@extends('layouts.app')
@section('title', 'Exams')
@section('page-title', 'Exams Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">All Exams</h5>
    <a href="{{ route('admin.exams.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Create Exam</a>
</div>
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>#</th><th>Exam Name</th><th>Class</th><th>Start Date</th><th>End Date</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($exams as $exam)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $exam->exam_name }}</td>
                        <td><span class="badge bg-primary bg-opacity-10 text-primary">{{ $exam->classRoom->full_name ?? 'N/A' }}</span></td>
                        <td>{{ $exam->start_date->format('d M Y') }}</td>
                        <td>{{ $exam->end_date->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.exams.schedule', $exam) }}" class="btn btn-sm btn-outline-success me-1" title="Schedule">
                                <i class="bi bi-calendar-event"></i>
                            </a>
                            <a href="{{ route('admin.results.entry') }}?exam_id={{ $exam->id }}" class="btn btn-sm btn-outline-info me-1" title="Enter Marks">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="{{ route('admin.exams.edit', $exam) }}" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.exams.destroy', $exam) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this exam?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted"><i class="bi bi-journal-text fs-3 d-block mb-2 opacity-25"></i>No exams found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($exams->hasPages())
        <div class="card-footer bg-white">{{ $exams->links() }}</div>
    @endif
</div>
@endsection
