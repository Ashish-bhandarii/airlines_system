@extends('layouts.master')

@section('title', 'Flight Pricing')

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Dynamic Pricing @endslot
    @slot('li_2') {{ route('admin.pricing.index') }} @endslot
    @slot('title') Flight-Specific Pricing @endslot
@endcomponent

<div class="row">
    <div class="col-12">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bx bx-search me-2"></i>Select Flight</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <input type="text" class="form-control" id="flightSearch" placeholder="Search flights...">
                </div>
                <div class="list-group" id="flightList" style="max-height: 500px; overflow-y: auto;">
                    @foreach($flights as $flight)
                    <a href="{{ route('admin.pricing.flight', $flight->id) }}" 
                       class="list-group-item list-group-item-action {{ request('id') == $flight->id ? 'active' : '' }}">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $flight->flight_number }}</strong>
                                <br>
                                <small>{{ $flight->origin->name }} → {{ $flight->destination->name }}</small>
                            </div>
                            <div class="text-end">
                                <small>{{ $flight->departure->format('d M') }}</small>
                                @if($flight->flightPricing)
                                <span class="badge bg-success ms-1">Custom</span>
                                @endif
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        @if(isset($selectedFlight))
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bx bx-paper-plane me-2"></i>
                    {{ $selectedFlight->flight_number }} - {{ $selectedFlight->origin->name }} → {{ $selectedFlight->destination->name }}
                </h5>
                <span class="badge bg-info">{{ $selectedFlight->departure->format('d M Y H:i') }}</span>
            </div>
            <div class="card-body">
                <!-- Flight Info -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <small class="text-muted">Base Economy</small>
                            <h5 class="mb-0">Rs {{ number_format($selectedFlight->price) }}</h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <small class="text-muted">Total Seats</small>
                            <h5 class="mb-0">{{ $selectedFlight->available_seats }}</h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <small class="text-muted">Booked</small>
                            <h5 class="mb-0">{{ $selectedFlight->bookings_count ?? 0 }}</h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded">
                            <small class="text-muted">Days Until</small>
                            <h5 class="mb-0">{{ $selectedFlight->departure->diffInDays(now()) }}</h5>
                        </div>
                    </div>
                </div>
                
                <form action="{{ route('admin.pricing.flight.update', $selectedFlight->id) }}" method="POST">
                    @csrf
                    
                    <!-- Dynamic Pricing Toggle -->
                    <div class="card mb-4 border-primary">
                        <div class="card-body">
                            <div class="form-check form-switch form-switch-lg">
                                <input class="form-check-input" type="checkbox" name="dynamic_pricing_enabled" id="dynamicEnabled"
                                       {{ ($flightPricing->dynamic_pricing_enabled ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="dynamicEnabled">
                                    <strong>Enable Dynamic Pricing for this Flight</strong>
                                    <small class="d-block text-muted">When disabled, only base/manual prices are used</small>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Custom Base Prices -->
                    <h6 class="text-muted mb-3"><i class="bx bx-dollar-circle me-2"></i>Custom Base Prices</h6>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Economy Class Base Price</label>
                            <div class="input-group">
                                <span class="input-group-text">Rs</span>
                                <input type="number" name="base_economy_price" class="form-control"
                                       value="{{ $flightPricing->base_economy_price ?? $selectedFlight->price }}"
                                       placeholder="{{ $selectedFlight->price }}">
                            </div>
                            <small class="text-muted">Leave empty to use flight's default price</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Business Class Base Price</label>
                            <div class="input-group">
                                <span class="input-group-text">Rs</span>
                                <input type="number" name="base_business_price" class="form-control"
                                       value="{{ $flightPricing->base_business_price ?? round($selectedFlight->price * 1.5) }}"
                                       placeholder="{{ round($selectedFlight->price * 1.5) }}">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Price Bounds -->
                    <h6 class="text-muted mb-3"><i class="bx bx-line-chart me-2"></i>Price Bounds</h6>
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <label class="form-label">Min Economy</label>
                            <div class="input-group">
                                <span class="input-group-text">Rs</span>
                                <input type="number" name="min_economy_price" class="form-control"
                                       value="{{ $flightPricing->min_economy_price ?? '' }}" placeholder="Global">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Max Economy</label>
                            <div class="input-group">
                                <span class="input-group-text">Rs</span>
                                <input type="number" name="max_economy_price" class="form-control"
                                       value="{{ $flightPricing->max_economy_price ?? '' }}" placeholder="Global">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Min Business</label>
                            <div class="input-group">
                                <span class="input-group-text">Rs</span>
                                <input type="number" name="min_business_price" class="form-control"
                                       value="{{ $flightPricing->min_business_price ?? '' }}" placeholder="Global">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Max Business</label>
                            <div class="input-group">
                                <span class="input-group-text">Rs</span>
                                <input type="number" name="max_business_price" class="form-control"
                                       value="{{ $flightPricing->max_business_price ?? '' }}" placeholder="Global">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Manual Override -->
                    <h6 class="text-muted mb-3"><i class="bx bx-edit me-2"></i>Manual Override</h6>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Manual Multiplier</label>
                            <input type="number" name="manual_multiplier" class="form-control" step="0.01" min="0.5" max="5"
                                   value="{{ $flightPricing->manual_multiplier ?? 1 }}">
                            <small class="text-muted">Additional multiplier applied on top of dynamic pricing (1.0 = no change)</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Override Reason</label>
                            <input type="text" name="override_reason" class="form-control"
                                   value="{{ $flightPricing->override_reason ?? '' }}" placeholder="e.g., Special promotion">
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between">
                        @if($flightPricing)
                        <button type="button" class="btn btn-outline-danger" onclick="resetPricing()">
                            <i class="bx bx-refresh me-1"></i> Reset to Default
                        </button>
                        @else
                        <div></div>
                        @endif
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save me-1"></i> Save Pricing
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Current Price Preview -->
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="bx bx-show me-2"></i>Current Dynamic Prices</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="text-center p-4 border rounded bg-light">
                            <i class="bx bx-chair display-6 text-primary mb-2"></i>
                            <h6>Economy Class</h6>
                            <h3 class="text-success">Rs {{ number_format($currentEconomyPrice ?? $selectedFlight->price) }}</h3>
                            @if(isset($economyMultiplier))
                            <small class="text-muted">{{ $economyMultiplier }}x from base</small>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-center p-4 border rounded bg-light">
                            <i class="bx bx-crown display-6 text-warning mb-2"></i>
                            <h6>Business Class</h6>
                            <h3 class="text-success">Rs {{ number_format($currentBusinessPrice ?? round($selectedFlight->price * 1.5)) }}</h3>
                            @if(isset($businessMultiplier))
                            <small class="text-muted">{{ $businessMultiplier }}x from base</small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bx bx-paper-plane display-1 text-muted mb-3"></i>
                <h5 class="text-muted">Select a Flight</h5>
                <p class="text-muted">Choose a flight from the list to configure its pricing.</p>
            </div>
        </div>
        @endif
    </div>
</div>

@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Flight search
    const searchInput = document.getElementById('flightSearch');
    const flightItems = document.querySelectorAll('#flightList .list-group-item');
    
    searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase();
        flightItems.forEach(item => {
            const text = item.textContent.toLowerCase();
            item.style.display = text.includes(query) ? '' : 'none';
        });
    });
});

function resetPricing() {
    if (confirm('Are you sure you want to reset this flight to default pricing? This will delete all custom pricing settings.')) {
        // Submit a delete request
        fetch('{{ route("admin.pricing.flight.reset", $selectedFlight->id ?? 0) }}', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
}
</script>
@endsection
