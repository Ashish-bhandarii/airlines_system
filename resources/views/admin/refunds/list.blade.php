@extends('layouts.master')

@section('title', 'All Refunds')

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Admin @endslot
    @slot('li_2') {{ route('admin.refunds.index') }} @endslot
    @slot('title') All Refunds @endslot
@endcomponent

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bx bx-refresh me-2"></i>Refund History</h5>
                    <div class="d-flex gap-2">
                        <!-- Status Filter -->
                        <select class="form-select form-select-sm" id="statusFilter" style="width: auto;">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                        </select>
                        
                        <a href="{{ route('admin.refunds.index') }}" class="btn btn-sm btn-outline-primary">
                            <i class="bx bx-tachometer me-1"></i>Dashboard
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if($refunds->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Refund ID</th>
                                    <th>Customer</th>
                                    <th>Ticket / Flight</th>
                                    <th>Original Amount</th>
                                    <th>Refund Amount</th>
                                    <th>Forfeited</th>
                                    <th>Policy</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($refunds as $refund)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.refunds.show', $refund->id) }}" class="fw-bold text-primary">
                                            #{{ $refund->id }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <div class="avatar-xs">
                                                    <div class="avatar-title rounded-circle bg-primary text-white">
                                                        {{ strtoupper(substr($refund->user->name ?? 'U', 0, 1)) }}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-2">
                                                <h6 class="mb-0">{{ $refund->user->name ?? 'N/A' }}</h6>
                                                <small class="text-muted">{{ $refund->user->email ?? '' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-medium">{{ $refund->ticket->ticket_number ?? 'N/A' }}</span>
                                        <br>
                                        <small class="text-muted">
                                            @if($refund->flight)
                                                {{ $refund->flight->origin->name ?? '' }} → {{ $refund->flight->destination->name ?? '' }}
                                            @endif
                                        </small>
                                    </td>
                                    <td>Rs {{ number_format($refund->original_amount, 2) }}</td>
                                    <td class="text-success fw-bold">Rs {{ number_format($refund->refund_amount, 2) }}</td>
                                    <td class="text-danger">Rs {{ number_format($refund->forfeited_amount, 2) }}</td>
                                    <td>
                                        @if($refund->refundPolicy)
                                            <span class="badge bg-info">{{ $refund->refundPolicy->name }}</span>
                                            <br>
                                            <small class="text-muted">{{ $refund->refund_percentage }}% - Rs {{ number_format($refund->processing_fee) }} fee</small>
                                        @else
                                            <span class="badge bg-secondary">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($refund->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($refund->status == 'completed')
                                            <span class="badge bg-success">Completed</span>
                                        @elseif($refund->status == 'failed')
                                            <span class="badge bg-danger">Failed</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($refund->status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span title="{{ $refund->created_at->format('Y-m-d H:i:s') }}">
                                            {{ $refund->created_at->format('M d, Y') }}
                                            <br>
                                            <small class="text-muted">{{ $refund->created_at->format('H:i') }}</small>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bx bx-dots-vertical-rounded"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('admin.refunds.show', $refund->id) }}">
                                                        <i class="bx bx-show me-2"></i>View Details
                                                    </a>
                                                </li>
                                                @if($refund->status == 'pending')
                                                    <li>
                                                        <form action="{{ route('admin.refunds.process', $refund->id) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="dropdown-item text-success" onclick="return confirm('Mark this refund as completed?')">
                                                                <i class="bx bx-check me-2"></i>Mark Completed
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <form action="{{ route('admin.refunds.fail', $refund->id) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Mark this refund as failed?')">
                                                                <i class="bx bx-x me-2"></i>Mark Failed
                                                            </button>
                                                        </form>
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $refunds->appends(request()->query())->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bx bx-inbox display-1 text-muted"></i>
                        <h5 class="mt-3">No Refunds Found</h5>
                        <p class="text-muted">
                            @if(request('status'))
                                No {{ request('status') }} refunds found.
                                <a href="{{ route('admin.refunds.list') }}">View all refunds</a>
                            @else
                                No refunds have been processed yet.
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row">
    <div class="col-md-4">
        <div class="card border-warning">
            <div class="card-body text-center">
                <h3 class="text-warning">{{ $pendingCount ?? 0 }}</h3>
                <p class="mb-0 text-muted">Pending Refunds</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-success">
            <div class="card-body text-center">
                <h3 class="text-success">{{ $completedCount ?? 0 }}</h3>
                <p class="mb-0 text-muted">Completed Refunds</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-danger">
            <div class="card-body text-center">
                <h3 class="text-danger">{{ $failedCount ?? 0 }}</h3>
                <p class="mb-0 text-muted">Failed Refunds</p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Status filter
    document.getElementById('statusFilter').addEventListener('change', function() {
        const status = this.value;
        const url = new URL(window.location.href);
        
        if (status) {
            url.searchParams.set('status', status);
        } else {
            url.searchParams.delete('status');
        }
        
        window.location.href = url.toString();
    });
});
</script>
@endsection
