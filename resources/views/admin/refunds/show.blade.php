@extends('layouts.master')

@section('title', 'Refund Details')

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Refunds @endslot
    @slot('li_2') {{ route('admin.refunds.list') }} @endslot
    @slot('title') Refund #{{ $refund->id }} @endslot
@endcomponent

<div class="row">
    <div class="col-lg-8">
        <!-- Refund Details Card -->
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bx bx-refresh me-2"></i>Refund Details</h5>
                    @if($refund->status == 'pending')
                        <span class="badge bg-warning fs-6">Pending</span>
                    @elseif($refund->status == 'completed')
                        <span class="badge bg-success fs-6">Completed</span>
                    @elseif($refund->status == 'failed')
                        <span class="badge bg-danger fs-6">Failed</span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th class="text-muted" style="width: 40%">Refund ID</th>
                                <td class="fw-bold">#{{ $refund->id }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Created At</th>
                                <td>{{ $refund->created_at->format('M d, Y H:i:s') }}</td>
                            </tr>
                            @if($refund->completed_at)
                            <tr>
                                <th class="text-muted">Completed At</th>
                                <td>{{ \Carbon\Carbon::parse($refund->completed_at)->format('M d, Y H:i:s') }}</td>
                            </tr>
                            @endif
                            <tr>
                                <th class="text-muted">Hours Before Departure</th>
                                <td>{{ number_format($refund->hours_before_departure, 1) }} hours</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th class="text-muted" style="width: 40%">Policy Applied</th>
                                <td>
                                    @if($refund->refundPolicy)
                                        <span class="badge bg-info">{{ $refund->refundPolicy->name }}</span>
                                    @else
                                        <span class="badge bg-secondary">N/A</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="text-muted">Refund Percentage</th>
                                <td><span class="badge bg-success">{{ $refund->refund_percentage }}%</span></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Processing Fee</th>
                                <td>Rs {{ number_format($refund->processing_fee, 2) }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <hr>
                
                <!-- Amount Breakdown -->
                <h6 class="mb-3"><i class="bx bx-money me-2"></i>Amount Breakdown</h6>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <td class="bg-light fw-bold">Original Ticket Amount</td>
                                <td class="text-end">Rs {{ number_format($refund->original_amount, 2) }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light">Refund Percentage</td>
                                <td class="text-end">{{ $refund->refund_percentage }}%</td>
                            </tr>
                            <tr>
                                <td class="bg-light">Amount After Percentage</td>
                                <td class="text-end">Rs {{ number_format($refund->original_amount * $refund->refund_percentage / 100, 2) }}</td>
                            </tr>
                            <tr>
                                <td class="bg-light">Processing Fee</td>
                                <td class="text-end text-danger">- Rs {{ number_format($refund->processing_fee, 2) }}</td>
                            </tr>
                            <tr class="table-success">
                                <td class="fw-bold">Final Refund Amount</td>
                                <td class="text-end fw-bold fs-5 text-success">Rs {{ number_format($refund->refund_amount, 2) }}</td>
                            </tr>
                            <tr class="table-danger">
                                <td class="fw-bold">Forfeited Amount</td>
                                <td class="text-end fw-bold text-danger">Rs {{ number_format($refund->forfeited_amount, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                @if($refund->reason)
                <div class="mt-3">
                    <h6><i class="bx bx-comment me-2"></i>Cancellation Reason</h6>
                    <p class="text-muted bg-light p-3 rounded">{{ $refund->reason }}</p>
                </div>
                @endif
                
                @if($refund->admin_notes)
                <div class="mt-3">
                    <h6><i class="bx bx-note me-2"></i>Admin Notes</h6>
                    <p class="text-muted bg-light p-3 rounded">{{ $refund->admin_notes }}</p>
                </div>
                @endif
            </div>
            
            @if($refund->status == 'pending')
            <div class="card-footer">
                <div class="d-flex gap-2">
                    <form action="{{ route('admin.refunds.process', $refund->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success" onclick="return confirm('Mark this refund as completed? This confirms the refund has been processed.')">
                            <i class="bx bx-check me-1"></i>Mark as Completed
                        </button>
                    </form>
                    <form action="{{ route('admin.refunds.fail', $refund->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Mark this refund as failed?')">
                            <i class="bx bx-x me-1"></i>Mark as Failed
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>
        
        <!-- Ticket Information -->
        @if($refund->ticket)
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bx bx-receipt me-2"></i>Ticket Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th class="text-muted" style="width: 40%">Ticket Number</th>
                                <td class="fw-bold">{{ $refund->ticket->ticket_number }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Passenger</th>
                                <td>{{ $refund->ticket->passenger_name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Seat</th>
                                <td>{{ $refund->ticket->seat_number ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Class</th>
                                <td>
                                    @if($refund->ticket->seat_class == 'business')
                                        <span class="badge bg-warning">Business</span>
                                    @else
                                        <span class="badge bg-secondary">Economy</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th class="text-muted" style="width: 40%">Status</th>
                                <td>
                                    <span class="badge bg-{{ $refund->ticket->status == 'cancelled' ? 'danger' : 'secondary' }}">
                                        {{ ucfirst($refund->ticket->status) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th class="text-muted">Booking Date</th>
                                <td>{{ $refund->ticket->created_at->format('M d, Y') }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Cancellation Date</th>
                                <td>{{ $refund->ticket->cancelled_at ? \Carbon\Carbon::parse($refund->ticket->cancelled_at)->format('M d, Y H:i') : 'N/A' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
    
    <div class="col-lg-4">
        <!-- Customer Information -->
        @if($refund->user)
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bx bx-user me-2"></i>Customer Information</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="avatar-lg mx-auto">
                        <div class="avatar-title rounded-circle bg-primary text-white fs-2">
                            {{ strtoupper(substr($refund->user->name, 0, 1)) }}
                        </div>
                    </div>
                    <h5 class="mt-3 mb-0">{{ $refund->user->name }}</h5>
                    <p class="text-muted">{{ $refund->user->email }}</p>
                </div>
                
                <table class="table table-sm table-borderless">
                    <tr>
                        <th class="text-muted">Phone</th>
                        <td>{{ $refund->user->phone ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Member Since</th>
                        <td>{{ $refund->user->created_at->format('M Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>
        @endif
        
        <!-- Flight Information -->
        @if($refund->flight)
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bx bx-plane me-2"></i>Flight Information</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <h4 class="mb-1">
                        {{ $refund->flight->origin->name }} 
                        <i class="bx bx-right-arrow-alt"></i> 
                        {{ $refund->flight->destination->name }}
                    </h4>
                    <p class="text-muted mb-0">Flight #{{ $refund->flight->flight_number }}</p>
                </div>
                
                <table class="table table-sm table-borderless">
                    <tr>
                        <th class="text-muted">Departure</th>
                        <td>{{ $refund->flight->departure ? \Carbon\Carbon::parse($refund->flight->departure)->format('M d, Y H:i') : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Airline</th>
                        <td>{{ $refund->flight->airline->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Aircraft</th>
                        <td>{{ $refund->flight->aircraft ?? 'N/A' }}</td>
                    </tr>
                </table>
            </div>
        </div>
        @endif
        
        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bx bx-cog me-2"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('admin.refunds.list') }}" class="btn btn-outline-primary w-100 mb-2">
                    <i class="bx bx-left-arrow-alt me-1"></i>Back to Refunds
                </a>
                <a href="{{ route('admin.refunds.index') }}" class="btn btn-outline-info w-100 mb-2">
                    <i class="bx bx-tachometer me-1"></i>Refund Dashboard
                </a>
                @if($refund->ticket)
                <a href="{{ route('admin.tickets.all') }}" class="btn btn-outline-secondary w-100">
                    <i class="bx bx-receipt me-1"></i>View All Tickets
                </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
