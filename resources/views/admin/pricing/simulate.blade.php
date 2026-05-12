@extends('layouts.master')

@section('title', 'Price Simulator')

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Dynamic Pricing @endslot
    @slot('li_2') {{ route('admin.pricing.index') }} @endslot
    @slot('title') Price Simulator @endslot
@endcomponent

<div class="row">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bx bx-calculator me-2"></i>Simulation Parameters</h5>
            </div>
            <div class="card-body">
                <form id="simulationForm">
                    <div class="mb-3">
                        <label class="form-label">Select Flight</label>
                        <select name="flight_id" id="flightSelect" class="form-select" required>
                            <option value="">Choose a flight...</option>
                            @foreach($flights as $flight)
                            <option value="{{ $flight->id }}" 
                                    data-economy="{{ $flight->price }}"
                                    data-business="{{ $flight->business_price ?? $flight->price * 1.5 }}"
                                    data-departure="{{ $flight->departure->format('Y-m-d H:i') }}">
                                {{ $flight->flight_number }} - {{ $flight->origin->name }} → {{ $flight->destination->name }}
                                ({{ $flight->departure->format('d M Y H:i') }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Seat Class</label>
                        <select name="seat_class" id="seatClass" class="form-select" required>
                            <option value="economy">Economy Class</option>
                            <option value="business">Business Class</option>
                        </select>
                    </div>
                    
                    <hr>
                    
                    <h6 class="text-muted mb-3">Simulation Overrides (Optional)</h6>
                    
                    <div class="mb-3">
                        <label class="form-label">Override Occupancy Rate (%)</label>
                        <input type="number" name="occupancy_override" id="occupancyOverride" class="form-control" 
                               min="0" max="100" placeholder="Leave empty to use actual">
                        <small class="text-muted">Simulate a specific seat occupancy</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Override Days Until Departure</label>
                        <input type="number" name="days_override" id="daysOverride" class="form-control" 
                               min="0" max="365" placeholder="Leave empty to use actual">
                        <small class="text-muted">Simulate a specific booking time</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Simulate Date</label>
                        <input type="date" name="simulate_date" id="simulateDate" class="form-control">
                        <small class="text-muted">Check seasonal pricing for specific date</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bx bx-play me-1"></i> Run Simulation
                    </button>
                </form>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0"><i class="bx bx-bulb me-2"></i>Quick Scenarios</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-info scenario-btn" data-occupancy="20" data-days="30">
                        <i class="bx bx-leaf me-2"></i>Low Demand, Early Booking
                    </button>
                    <button class="btn btn-outline-warning scenario-btn" data-occupancy="70" data-days="3">
                        <i class="bx bx-hot me-2"></i>High Demand, Last Minute
                    </button>
                    <button class="btn btn-outline-danger scenario-btn" data-occupancy="95" data-days="1">
                        <i class="bx bx-error me-2"></i>Almost Full, Emergency
                    </button>
                    <button class="btn btn-outline-success scenario-btn" data-occupancy="50" data-days="14">
                        <i class="bx bx-analyse me-2"></i>Balanced (50% Occupancy, 2 Weeks)
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-7">
        <div class="card" id="resultsCard" style="display: none;">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bx bx-bar-chart-alt-2 me-2"></i>Simulation Results</h5>
                <span class="badge bg-primary" id="resultTimestamp"></span>
            </div>
            <div class="card-body">
                <!-- Price Summary -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="text-center p-3 border rounded bg-light">
                            <small class="text-muted">Base Price</small>
                            <h4 class="mb-0" id="basePrice">-</h4>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 border rounded">
                            <small class="text-muted">Total Multiplier</small>
                            <h4 class="mb-0" id="totalMultiplier">-</h4>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 border rounded bg-success text-white">
                            <small>Final Price</small>
                            <h4 class="mb-0" id="finalPrice">-</h4>
                        </div>
                    </div>
                </div>
                
                <!-- Multiplier Breakdown -->
                <h6 class="text-muted mb-3">Multiplier Breakdown</h6>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Factor</th>
                                <th class="text-center">Value</th>
                                <th class="text-center">Multiplier</th>
                                <th class="text-center">Impact</th>
                            </tr>
                        </thead>
                        <tbody id="breakdownTable">
                            <!-- Populated by JavaScript -->
                        </tbody>
                    </table>
                </div>
                
                <!-- Visual Impact -->
                <h6 class="text-muted mb-3 mt-4">Visual Impact</h6>
                <div id="impactBars">
                    <!-- Populated by JavaScript -->
                </div>
                
                <!-- Applied Rules -->
                <h6 class="text-muted mb-3 mt-4">Applied Pricing Rules</h6>
                <div id="appliedRules">
                    <!-- Populated by JavaScript -->
                </div>
            </div>
        </div>
        
        <div class="card" id="placeholderCard">
            <div class="card-body text-center py-5">
                <i class="bx bx-calculator display-1 text-muted mb-3"></i>
                <h5 class="text-muted">Run a Simulation</h5>
                <p class="text-muted">Select a flight and parameters to see how dynamic pricing affects the final price.</p>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('simulationForm');
    const resultsCard = document.getElementById('resultsCard');
    const placeholderCard = document.getElementById('placeholderCard');
    
    // Scenario buttons
    document.querySelectorAll('.scenario-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('occupancyOverride').value = this.dataset.occupancy;
            document.getElementById('daysOverride').value = this.dataset.days;
        });
    });
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const flightId = document.getElementById('flightSelect').value;
        if (!flightId) {
            alert('Please select a flight');
            return;
        }
        
        const formData = new FormData(form);
        
        fetch('{{ route("admin.pricing.api.simulate") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            displayResults(data);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error running simulation');
        });
    });
    
    function displayResults(data) {
        placeholderCard.style.display = 'none';
        resultsCard.style.display = 'block';
        
        document.getElementById('resultTimestamp').textContent = new Date().toLocaleTimeString();
        document.getElementById('basePrice').textContent = 'Rs ' + numberFormat(data.base_price);
        document.getElementById('totalMultiplier').textContent = data.total_multiplier.toFixed(3) + 'x';
        document.getElementById('finalPrice').textContent = 'Rs ' + numberFormat(data.final_price);
        
        // Breakdown table
        let tableHtml = '';
        const factors = data.breakdown || {};
        
        for (const [factor, info] of Object.entries(factors)) {
            const multiplier = info.multiplier || 1;
            const impact = ((multiplier - 1) * 100).toFixed(1);
            const impactClass = multiplier > 1 ? 'text-danger' : (multiplier < 1 ? 'text-success' : 'text-muted');
            const impactSign = multiplier > 1 ? '+' : '';
            
            tableHtml += `
                <tr>
                    <td>
                        <i class="${getFactorIcon(factor)} me-2"></i>
                        ${formatFactorName(factor)}
                    </td>
                    <td class="text-center"><code>${info.value || '-'}</code></td>
                    <td class="text-center"><strong>${multiplier.toFixed(3)}x</strong></td>
                    <td class="text-center ${impactClass}">${impactSign}${impact}%</td>
                </tr>
            `;
        }
        document.getElementById('breakdownTable').innerHTML = tableHtml;
        
        // Impact bars
        let barsHtml = '';
        for (const [factor, info] of Object.entries(factors)) {
            const multiplier = info.multiplier || 1;
            const impact = Math.abs((multiplier - 1) * 100);
            const barClass = multiplier > 1 ? 'bg-danger' : (multiplier < 1 ? 'bg-success' : 'bg-secondary');
            
            barsHtml += `
                <div class="mb-2">
                    <div class="d-flex justify-content-between mb-1">
                        <small>${formatFactorName(factor)}</small>
                        <small>${multiplier.toFixed(2)}x</small>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar ${barClass}" style="width: ${Math.min(impact * 2, 100)}%"></div>
                    </div>
                </div>
            `;
        }
        document.getElementById('impactBars').innerHTML = barsHtml;
        
        // Applied rules
        let rulesHtml = '';
        if (data.applied_rules && data.applied_rules.length > 0) {
            data.applied_rules.forEach(rule => {
                rulesHtml += `
                    <span class="badge bg-info me-1 mb-1">${rule.name} (${rule.multiplier}x)</span>
                `;
            });
        } else {
            rulesHtml = '<span class="text-muted">No specific rules applied</span>';
        }
        document.getElementById('appliedRules').innerHTML = rulesHtml;
    }
    
    function formatFactorName(factor) {
        return factor.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
    }
    
    function getFactorIcon(factor) {
        const icons = {
            'occupancy': 'bx bx-user',
            'time_to_departure': 'bx bx-time',
            'day_of_week': 'bx bx-calendar',
            'time_of_day': 'bx bx-sun',
            'seasonal': 'bx bx-calendar-event',
            'surge': 'bx bx-bolt'
        };
        return icons[factor] || 'bx bx-purchase-tag';
    }
    
    function numberFormat(num) {
        return new Intl.NumberFormat('en-NP').format(num);
    }
});
</script>
@endsection
