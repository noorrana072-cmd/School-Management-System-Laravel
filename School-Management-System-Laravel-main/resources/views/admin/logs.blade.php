@extends('layouts.app')
@section('title', 'Security Logs')
@section('page-title', 'Security & Activity Logs')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 pt-4 pb-0">
        <h6 class="fw-bold mb-0"><i class="bi bi-shield-lock-fill text-danger me-2"></i>System Activity History</h6>
        <p class="text-muted small mt-1">Monitor password changes and other security-related events.</p>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Timestamp</th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Activity</th>
                        <th>Description</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="ps-4 small text-muted">{{ $log->created_at->format('d M Y, h:i A') }}</td>
                            <td>
                                <div class="fw-semibold small">{{ $log->user->name ?? 'Unknown User' }}</div>
                                <div class="text-muted" style="font-size:0.75rem">{{ $log->user->email ?? '' }}</div>
                            </td>
                            <td>
                                <span class="badge {{ $log->user->role === 'admin' ? 'bg-danger' : ($log->user->role === 'teacher' ? 'bg-success' : 'bg-primary') }}">
                                    {{ ucfirst($log->user->role ?? 'N/A') }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border small fw-normal">
                                    {{ str_replace('_', ' ', strtoupper($log->activity_type)) }}
                                </span>
                            </td>
                            <td class="small">{{ $log->description }}</td>
                            <td><code class="small">{{ $log->ip_address }}</code></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-info-circle fs-2 d-block mb-2 opacity-25"></i>
                                No activity logs found yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($logs->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
