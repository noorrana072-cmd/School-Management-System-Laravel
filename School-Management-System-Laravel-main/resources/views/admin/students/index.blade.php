@extends('layouts.app')
@section('title', 'Students List')
@section('page-title', 'Students Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-1" style="color:#1e3a8a;">All Students</h5>
        <p class="text-muted small mb-0">Manage and explore enrolled students</p>
    </div>
    <a href="{{ route('admin.students.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus-fill me-2"></i>Admit New Student
    </a>
</div>

{{-- Academic Explorer (Quick Filter) --}}
<div class="card border-0 shadow-sm mb-4 border-top border-primary border-4">
    <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0 text-dark">
            <i class="bi bi-grid-3x3-gap-fill text-primary me-2"></i>Class Explorer
        </h6>
        <button class="btn btn-sm btn-light fw-bold text-primary px-3 rounded-pill" onclick="filterTable('all', this)">
            <i class="bi bi-arrow-repeat me-1"></i>Show All
        </button>
    </div>
    <div class="card-body">
        <div class="d-flex flex-wrap gap-3">
            @foreach($groupedClasses as $className => $clsGroup)
                <div class="class-group-box p-2 border rounded-4 bg-light bg-opacity-50 shadow-xs" style="min-width: 140px;">
                    <div class="fw-bold text-dark mb-2 small border-bottom pb-1 px-1">
                        <i class="bi bi-building me-1 opacity-50"></i>{{ $className }}
                    </div>
                    <div class="d-flex gap-1 px-1">
                        @foreach($clsGroup as $cls)
                            <button type="button" 
                               class="btn btn-xs btn-outline-primary flex-grow-1 fw-bold filter-btn"
                               data-class-id="{{ $cls->id }}"
                               onclick="filterTable({{ $cls->id }}, this)"
                               style="font-size: 0.65rem; padding: 2px 5px;">
                                Cat {{ $cls->section }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Search Bar --}}
<div class="mb-4">
    <div class="input-group shadow-sm rounded-pill overflow-hidden border">
        <span class="input-group-text bg-white border-0 ps-4"><i class="bi bi-search text-muted"></i></span>
        <input type="text" id="tableSearch" class="form-control border-0 py-3 px-3" placeholder="Instant Search name, roll no, or class..." onkeyup="instantSearch()">
    </div>
</div>

{{-- Table --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="studentMainTable">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Name</th>
                        <th>Roll No</th>
                        <th>Class</th>
                        <th>Status</th>
                        <th class="pe-4 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="studentTableBody">
                    @forelse($students as $student)
                        <tr class="student-row" data-class-id="{{ $student->class_id }}">
                            <td class="ps-4 text-muted small">{{ $students->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold"
                                         style="width:36px;height:36px;font-size:0.85rem">
                                        {{ strtoupper(substr($student->name, 0, 1)) }}
                                    </div>
                                    <span class="fw-bold text-dark">{{ $student->name }}</span>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $student->roll_no }}</span></td>
                            <td><span class="text-primary fw-semibold">{{ $student->classRoom->full_name ?? 'N/A' }}</span></td>
                            <td>
                                <span class="badge rounded-pill {{ $student->status === 'active' ? 'bg-success' : 'bg-danger' }} px-3">
                                    {{ ucfirst($student->status) }}
                                </span>
                            </td>
                            <td class="pe-4 text-end">
                                <a href="{{ route('admin.students.show', $student) }}" class="btn btn-sm btn-light text-info rounded-circle p-2" title="View"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.fee-payments.bulk') }}" class="btn btn-sm btn-light text-success rounded-circle p-2 mx-1" title="Collect Fee"><i class="bi bi-cash-coin"></i></a>
                                <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-sm btn-light text-primary rounded-circle p-2" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('admin.students.destroy', $student) }}" method="POST" class="d-inline ms-1" onsubmit="return confirm('Are you sure?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-light text-danger rounded-circle p-2" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-people fs-1 d-block mb-2 opacity-25"></i>
                                No students found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($students->hasPages())
        <div class="card-footer bg-white border-0 py-3">{{ $students->links() }}</div>
    @endif
</div>

<style>
    .btn-xs { padding: 0.25rem 0.4rem; line-height: 1.2; border-radius: 6px; }
    .class-group-box { transition: all 0.3s ease; border: 1px solid #dbeafe !important; }
    .class-group-box:hover { background-color: #eff6ff !important; border-color: #1d4ed8 !important; transform: translateY(-2px); }
    .row-highlight { animation: pulse-highlight 1.5s ease-out; }
    @keyframes pulse-highlight { 0% { background-color: rgba(29,78,216,0.08); } 100% { background-color: transparent; } }
    .shadow-xs { box-shadow: 0 2px 4px rgba(0,0,0,0.03); }
</style>

<script>
    function filterTable(classId, btn) {
        // Reset all buttons
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('btn-primary', 'shadow-sm'));
        if(btn.classList.contains('filter-btn')) {
            btn.classList.add('btn-primary', 'shadow-sm');
        }

        const rows = document.querySelectorAll('.student-row');
        rows.forEach(row => {
            row.classList.remove('row-highlight');
            if (classId === 'all' || row.getAttribute('data-class-id') == classId) {
                row.style.display = '';
                if (classId !== 'all') {
                    row.classList.add('row-highlight');
                }
            } else {
                row.style.display = 'none';
            }
        });
    }

    function instantSearch() {
        const input = document.getElementById('tableSearch').value.toLowerCase();
        const rows = document.querySelectorAll('.student-row');
        
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            if (text.includes(input)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>
@endsection
