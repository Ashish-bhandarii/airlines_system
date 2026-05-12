@extends('layouts.master')

@section('title', 'Dynamic Pricing Dashboard')

@section('css')
<style>
    .pricing-card {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: transform 0.3s ease;
    }
    .pricing-card:hover {
        transform: translateY(-5px);
    }
    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        padding: 25px;
    }
    .stat-card.green {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }
    .stat-card.orange {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    .stat-card.blue {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }
    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
    }
    .breakdown-item {
        padding: 10px 15px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .breakdown-item:last-child {
        border-bottom: none;
    }
    .multiplier-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85em;
    }
    .multiplier-up {
        background-color: #fff3cd;
        color: #856404;
    }
    .multiplier-down {
        background-color: #d4edda;
        color: #155724;
    }
    .multiplier-neutral {
        background-color: #e2e3e5;
        color: #383d41;
    }
    .quick-links a {
        display: block;
        padding: 15px 20px;
        border-radius: 10px;
        background: #f8f9fa;
        margin-bottom: 10px;
        text-decoration: none;
        color: #333;
        transition: all 0.3s ease;
    }
    .quick-links a:hover {
        background: #667eea;
        color: white;
        transform: translateX(5px);
    }
    .quick-links a i {
        margin-right: 10px;
        width: 20px;
    }
    .status-badge {
        padding: 8px 15px;
        border-radius: 25px;
        font-weight: 600;
    }
    .status-enabled {
        background-color: #d4edda;
        color: #155724;
    }
    .status-disabled {
        background-color: #f8d7da;
        color: #721c24;
    }
</style>
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Dashboard @endslot
    @slot('li_2') {{ route('admin.root') }} @endslot
    @slot('title') Dynamic Pricing @endslot
@endcomponent

<div class="row">
    <!-- Stats Cards -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1 text-white-50">Dynamic Pricing</p>
                    <span class="status-badge {{ ($settings['dynamic_pricing_enabled'] ?? 'true') === 'true' ? 'status-enabled' : 'status-disabled' }}">
                        {{ ($settings['dynamic_pricing_enabled'] ?? 'true') === 'true' ? 'ENABLED' : 'DISABLED' }}
                    </span>
                </div>
                <i class="bx bx-purchase-tag" style="font-size: 3rem; opacity: 0.5;"></i>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stat-card green mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1 text-white-50">Active Rules</p>
                    <div class="stat-number">{{ $activeRulesCount }}/{{ $rulesCount }}</div>
                </div>
                <i class="bx bx-list-ul" style="font-size: 3rem; opacity: 0.5;"></i>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stat-card orange mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1 text-white-50">Seasonal Periods</p>
                    <div class="stat-number">{{ $seasonalCount }}</div>
                </div>
                <i class="bx bx-calendar-event" style="font-size: 3rem; opacity: 0.5;"></i>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6">
        <div class="stat-card blue mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1 text-white-50">Surge Threshold</p>
                    <div class="stat-number">{{ $settings['surge_threshold'] ?? 5 }}</div>
                </div>
                <i class="bx bx-bolt" style="font-size: 3rem; opacity: 0.5;"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Quick Links -->
    <div class="col-xl-4">
        <div class="card pricing-card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bx bx-cog me-2"></i>Quick Actions</h5>
            </div>
            <div class="card-body quick-links">
                <a href="{{ route('admin.pricing.rules') }}">
                    <i class="bx bx-list-ul"></i> Manage Pricing Rules
                </a>
                <a href="{{ route('admin.pricing.seasonal') }}">
                    <i class="bx bx-calendar-event"></i> Seasonal Pricing
                </a>
                <a href="{{ route('admin.pricing.settings') }}">
                    <i class="bx bx-cog"></i> Global Settings
                </a>
                <a href="{{ route('admin.pricing.simulate') }}">
                    <i class="bx bx-test-tube"></i> Price Simulator
                </a>
                <form action="{{ route('admin.pricing.recalculate') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-warning w-100 mt-2">
                        <i class="bx bx-refresh me-2"></i> Recalculate All Prices
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Sample Pricing Breakdown -->
    <div class="col-xl-8">
        <div class="card pricing-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bx bx-bar-chart-alt-2 me-2"></i>Sample Price Breakdown</h5>
                @if($sampleFlight)
                <span class="badge bg-primary">{{ $sampleFlight->flight_number }}</span>
                @endif
            </div>
            <div class="card-body">
                @if($sampleFlight && $samplePricing)
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted">Flight Details</h6>
                        <p class="mb-1"><strong>Route:</strong> {{ $sampleFlight->origin->code ?? 'N/A' }} → {{ $sampleFlight->destination->code ?? 'N/A' }}</p>
                        <p class="mb-1"><strong>Departure:</strong> {{ $sampleFlight->departure->format('M d, Y H:i') }}</p>
                        <p class="mb-0"><strong>Remaining Seats:</strong> {{ $sampleFlight->remain_seats ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h6 class="text-muted">Dynamic Price</h6>
                        <p class="mb-1"><strong>Base Price:</strong> Rs {{ number_format($samplePricing['base_price'], 2) }}</p>
                        <p class="mb-1">
                            <strong>Final Price:</strong> 
                            <span class="fs-4 text-{{ $samplePricing['percentage_change'] > 0 ? 'danger' : ($samplePricing['percentage_change'] < 0 ? 'success' : 'secondary') }}">
                                Rs {{ number_format($samplePricing['final_price'], 2) }}
                            </span>
                        </p>
                        <p class="mb-0">
                            <span class="multiplier-badge {{ $samplePricing['percentage_change'] > 0 ? 'multiplier-up' : ($samplePricing['percentage_change'] < 0 ? 'multiplier-down' : 'multiplier-neutral') }}">
                                {{ $samplePricing['percentage_change'] >= 0 ? '+' : '' }}{{ $samplePricing['percentage_change'] }}%
                            </span>
                        </p>
                    </div>
                </div>
                
                <h6 class="text-muted mb-3">Price Factors Applied</h6>
                <div class="bg-light rounded">
                    @forelse($samplePricing['applied_rules'] ?? [] as $factor)
                    <div class="breakdown-item">
                        <div>
                            <strong>{{ $factor['name'] ?? 'Unknown Factor' }}</strong>
                            <small class="text-muted d-block">{{ ucfirst(str_replace('_', ' ', $factor['type'] ?? 'unknown')) }}</small>
                        </div>
                        <span class="multiplier-badge {{ ($factor['multiplier'] ?? 1) > 1 ? 'multiplier-up' : (($factor['multiplier'] ?? 1) < 1 ? 'multiplier-down' : 'multiplier-neutral') }}">
                            {{ ($factor['multiplier'] ?? 1) > 1 ? '+' : '' }}{{ round((($factor['multiplier'] ?? 1) - 1) * 100, 1) }}%
                        </span>
                    </div>
                    @empty
                    <div class="breakdown-item text-center text-muted">
                        No price adjustments applied - using base price
                    </div>
                    @endforelse
                </div>
                @else
                <div class="text-center text-muted py-5">
                    <i class="bx bx-plane" style="font-size: 4rem;"></i>
                    <p class="mt-3">No upcoming flights available to show sample pricing.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Pricing Rules Overview -->
<div class="row">
    <div class="col-12">
        <div class="card pricing-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bx bx-pie-chart-alt-2 me-2"></i>Pricing Algorithm Overview</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-2 mb-3">
                        <div class="p-3 bg-light rounded">
                            <i class="bx bx-group text-primary" style="font-size: 2rem;"></i>
                            <h6 class="mt-2 mb-0">Occupancy</h6>
                            <small class="text-muted">Based on seats filled</small>
                        </div>
                    </div>
                    <div class="col-md-2 mb-3">
                        <div class="p-3 bg-light rounded">
                            <i class="bx bx-time text-success" style="font-size: 2rem;"></i>
                            <h6 class="mt-2 mb-0">Time to Departure</h6>
                            <small class="text-muted">Early bird / Last minute</small>
                        </div>
                    </div>
                    <div class="col-md-2 mb-3">
                        <div class="p-3 bg-light rounded">
                            <i class="bx bx-calendar text-warning" style="font-size: 2rem;"></i>
                            <h6 class="mt-2 mb-0">Day of Week</h6>
                            <small class="text-muted">Weekend premium</small>
                        </div>
                    </div>
                    <div class="col-md-2 mb-3">
                        <div class="p-3 bg-light rounded">
                            <i class="bx bx-sun text-info" style="font-size: 2rem;"></i>
                            <h6 class="mt-2 mb-0">Time of Day</h6>
                            <small class="text-muted">Peak hour pricing</small>
                        </div>
                    </div>
                    <div class="col-md-2 mb-3">
                        <div class="p-3 bg-light rounded">
                            <i class="bx bx-leaf text-danger" style="font-size: 2rem;"></i>
                            <h6 class="mt-2 mb-0">Seasonal</h6>
                            <small class="text-muted">Festival / Holiday</small>
                        </div>
                    </div>
                    <div class="col-md-2 mb-3">
                        <div class="p-3 bg-light rounded">
                            <i class="bx bx-bolt text-purple" style="font-size: 2rem;"></i>
                            <h6 class="mt-2 mb-0">Surge</h6>
                            <small class="text-muted">High booking velocity</small>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info mt-4 mb-0">
                    <i class="bx bx-info-circle me-2"></i>
                    <strong>How it works:</strong> The final price is calculated by applying all applicable multipliers to the base price. 
                    For example, if base price is Rs 5,000 and multipliers are 1.20 (High Demand) × 1.15 (Weekend) × 1.10 (Peak Hour) = 1.518, 
                    the final price would be Rs 7,590.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
