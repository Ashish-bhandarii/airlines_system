@extends('layouts.master')

@section('title', 'Pricing Settings')

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Dynamic Pricing @endslot
    @slot('li_2') {{ route('admin.pricing.index') }} @endslot
    @slot('title') Global Settings @endslot
@endcomponent

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bx bx-cog me-2"></i>Global Pricing Settings</h5>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <form action="{{ route('admin.pricing.settings.update') }}" method="POST">
                    @csrf
                    
                    <!-- Master Switch -->
                    <div class="card mb-4 border-primary">
                        <div class="card-body">
                            <div class="form-check form-switch form-switch-lg">
                                <input class="form-check-input" type="checkbox" name="dynamic_pricing_enabled" id="dynamicPricingEnabled"
                                       {{ $settings->where('key', 'dynamic_pricing_enabled')->first()?->value === 'true' ? 'checked' : '' }}>
                                <label class="form-check-label" for="dynamicPricingEnabled">
                                    <strong>Enable Dynamic Pricing</strong>
                                    <small class="d-block text-muted">When disabled, all flights will use their base price</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Surge Pricing Settings -->
                    <h6 class="text-muted mb-3"><i class="bx bx-bolt me-2"></i>Surge Pricing</h6>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Surge Threshold (bookings/hour)</label>
                            <input type="number" name="surge_threshold" class="form-control" min="1" max="100"
                                   value="{{ $settings->where('key', 'surge_threshold')->first()?->value ?? 5 }}">
                            <small class="text-muted">Number of bookings in the last hour to trigger surge pricing</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Surge Multiplier</label>
                            <input type="number" name="surge_multiplier" class="form-control" step="0.01" min="1" max="3"
                                   value="{{ $settings->where('key', 'surge_multiplier')->first()?->value ?? 1.20 }}">
                            <small class="text-muted">Price multiplier when surge is active (e.g., 1.20 = +20%)</small>
                        </div>
                    </div>

                    <!-- Price Bounds -->
                    <h6 class="text-muted mb-3"><i class="bx bx-line-chart me-2"></i>Price Bounds (NPR)</h6>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Min Economy Price</label>
                            <div class="input-group">
                                <span class="input-group-text">Rs</span>
                                <input type="number" name="min_economy_price" class="form-control" min="0"
                                       value="{{ $settings->where('key', 'min_economy_price')->first()?->value ?? 2000 }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Max Economy Price</label>
                            <div class="input-group">
                                <span class="input-group-text">Rs</span>
                                <input type="number" name="max_economy_price" class="form-control" min="0"
                                       value="{{ $settings->where('key', 'max_economy_price')->first()?->value ?? 50000 }}">
                            </div>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Min Business Price</label>
                            <div class="input-group">
                                <span class="input-group-text">Rs</span>
                                <input type="number" name="min_business_price" class="form-control" min="0"
                                       value="{{ $settings->where('key', 'min_business_price')->first()?->value ?? 5000 }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Max Business Price</label>
                            <div class="input-group">
                                <span class="input-group-text">Rs</span>
                                <input type="number" name="max_business_price" class="form-control" min="0"
                                       value="{{ $settings->where('key', 'max_business_price')->first()?->value ?? 100000 }}">
                            </div>
                        </div>
                    </div>

                    <!-- Business Class Multiplier -->
                    <h6 class="text-muted mb-3"><i class="bx bx-crown me-2"></i>Class Settings</h6>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Default Business Class Multiplier</label>
                            <input type="number" name="business_class_multiplier" class="form-control" step="0.1" min="1" max="5"
                                   value="{{ $settings->where('key', 'business_class_multiplier')->first()?->value ?? 1.5 }}">
                            <small class="text-muted">Business price = Economy price × this value (when not set explicitly)</small>
                        </div>
                    </div>

                    <hr>
                    
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.pricing.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save me-1"></i> Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bx bx-info-circle me-2"></i>About Settings</h5>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h6><i class="bx bx-toggle-right text-primary me-2"></i>Dynamic Pricing</h6>
                    <p class="text-muted small">Master switch to enable or disable all dynamic pricing calculations. When off, flights use their base price.</p>
                </div>
                
                <div class="mb-4">
                    <h6><i class="bx bx-bolt text-warning me-2"></i>Surge Pricing</h6>
                    <p class="text-muted small">Automatically increases prices when booking velocity is high. Useful for high-demand periods.</p>
                </div>
                
                <div class="mb-4">
                    <h6><i class="bx bx-line-chart text-success me-2"></i>Price Bounds</h6>
                    <p class="text-muted small">Sets minimum and maximum price limits. Even with extreme multipliers, prices won't go beyond these bounds.</p>
                </div>
                
                <div class="alert alert-warning mb-0">
                    <i class="bx bx-error me-2"></i>
                    <strong>Note:</strong> Changes take effect immediately. Cached prices will be recalculated on next request.
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="bx bx-data me-2"></i>Current Settings</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tbody>
                        @foreach($settings as $setting)
                        <tr>
                            <td><code>{{ $setting->key }}</code></td>
                            <td class="text-end">{{ $setting->value }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
