@extends('layouts.master')

@section('title', 'Refund Management')

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Admin @endslot
    @slot('li_2') {{ route('admin.root') }} @endslot
    @slot('title') Refund Management @endslot
@endcomponent

<div class="row">
    <!-- Statistics Cards -->
    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-uppercase fw-medium text-muted mb-0">Total Refunds</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold mb-4">{{ number_format($stats['total_refunds']) }}</h4>
                        <a href="{{ route('admin.refunds.list') }}" class="text-decoration-underline">View all refunds</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-info rounded fs-3">
                            <i class="bx bx-refresh"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-uppercase fw-medium text-muted mb-0">Pending Refunds</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold mb-4 {{ $stats['pending_refunds'] > 0 ? 'text-warning' : '' }}">
                            {{ number_format($stats['pending_refunds']) }}
                        </h4>
                        <a href="{{ route('admin.refunds.list', ['status' => 'pending']) }}" class="text-decoration-underline">Process pending</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-warning rounded fs-3">
                            <i class="bx bx-time"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-uppercase fw-medium text-muted mb-0">Total Refunded</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold mb-4 text-success">Rs {{ number_format($stats['total_refunded'], 2) }}</h4>
                        <span class="text-muted">Amount returned to customers</span>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-success rounded fs-3">
                            <i class="bx bx-wallet"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="text-uppercase fw-medium text-muted mb-0">Revenue Retained</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold mb-4 text-primary">Rs {{ number_format($stats['total_forfeited'], 2) }}</h4>
                        <span class="text-muted">From cancellation fees</span>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-primary rounded fs-3">
                            <i class="bx bx-trending-up"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Refund Policies -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bx bx-list-ul me-2"></i>Refund Policies</h5>
                <a href="{{ route('admin.refunds.policies') }}" class="btn btn-sm btn-primary">Manage Policies</a>
            </div>
            <div class="card-body">
                @if($policies->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Policy</th>
                                    <th>Time Before Departure</th>
                                    <th>Refund %</th>
                                    <th>Fee</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($policies as $policy)
                                <tr>
                                    <td><strong>{{ $policy->name }}</strong></td>
                                    <td>
                                        @if($policy->max_hours_before_departure)
                                            {{ $policy->min_hours_before_departure }}h - {{ $policy->max_hours_before_departure }}h
                                        @else
                                            {{ $policy->min_hours_before_departure }}h+
                                        @endif
                                    </td>
                                    <td><span class="badge bg-success">{{ $policy->refund_percentage }}%</span></td>
                                    <td>Rs {{ number_format($policy->processing_fee) }}</td>
                                    <td>
                                        @if($policy->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bx bx-file display-4 text-muted"></i>
                        <p class="text-muted mt-2">No refund policies configured</p>
                        <a href="{{ route('admin.refunds.policies') }}" class="btn btn-primary">Create Policy</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Refunds -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bx bx-history me-2"></i>Recent Refunds</h5>
                <a href="{{ route('admin.refunds.list') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                @if($recentRefunds->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>User</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentRefunds as $refund)
                                <tr>
                                    <td>{{ $refund->user->name ?? 'N/A' }}</td>
                                    <td class="text-success fw-bold">Rs {{ number_format($refund->refund_amount, 2) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $refund->status_badge }}">{{ ucfirst($refund->status) }}</span>
                                    </td>
                                    <td>{{ $refund->created_at->format('M d, H:i') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bx bx-inbox display-4 text-muted"></i>
                        <p class="text-muted mt-2">No refunds processed yet</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Policy Tiers Visualization -->
<div class="row mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bx bx-bar-chart me-2"></i>Refund Policy Tiers</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($policies->where('is_active', true) as $policy)
                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-3 h-100 {{ $policy->refund_percentage >= 100 ? 'border-success' : ($policy->refund_percentage >= 75 ? 'border-primary' : 'border-warning') }}">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="mb-0">{{ $policy->name }}</h6>
                                <span class="badge bg-{{ $policy->refund_percentage >= 100 ? 'success' : ($policy->refund_percentage >= 75 ? 'primary' : 'warning') }} fs-6">
                                    {{ $policy->refund_percentage }}%
                                </span>
                            </div>
                            <p class="text-muted small mb-2">{{ $policy->description }}</p>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted small">
                                    <i class="bx bx-time me-1"></i>
                                    @if($policy->max_hours_before_departure)
                                        {{ floor($policy->min_hours_before_departure / 24) }}-{{ floor($policy->max_hours_before_departure / 24) }} days
                                    @else
                                        {{ floor($policy->min_hours_before_departure / 24) }}+ days
                                    @endif
                                </span>
                                <span class="text-muted small">
                                    Fee: Rs {{ number_format($policy->processing_fee) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    
                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-3 h-100 border-danger bg-danger bg-opacity-10">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="mb-0">No Refund</h6>
                                <span class="badge bg-danger fs-6">0%</span>
                            </div>
                            <p class="text-muted small mb-2">Cancellation not allowed or no refund applies</p>
                            <span class="text-muted small">
                                <i class="bx bx-time me-1"></i>Less than {{ config('app.cancellation_hours_before_departure', 24) }} hours
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
