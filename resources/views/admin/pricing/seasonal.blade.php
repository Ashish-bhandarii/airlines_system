@extends('layouts.master')

@section('title', 'Seasonal Pricing')

@section('css')
<style>
    .season-card {
        border-radius: 10px;
        border: 1px solid #e0e0e0;
        margin-bottom: 15px;
        padding: 20px;
        transition: all 0.3s ease;
    }
    .season-card:hover {
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .season-card.inactive {
        opacity: 0.6;
        background-color: #f8f9fa;
    }
    .season-card.current {
        border-left: 4px solid #28a745;
        background-color: #f8fff9;
    }
    .season-card.upcoming {
        border-left: 4px solid #ffc107;
    }
    .season-card.past {
        border-left: 4px solid #6c757d;
    }
    .date-range {
        font-size: 0.9em;
        color: #666;
    }
    .multiplier-badge {
        padding: 8px 15px;
        border-radius: 25px;
        font-weight: 600;
        font-size: 1.1em;
    }
    .multiplier-up { background-color: #fff3cd; color: #856404; }
    .multiplier-down { background-color: #d4edda; color: #155724; }
</style>
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Dynamic Pricing @endslot
    @slot('li_2') {{ route('admin.pricing.index') }} @endslot
    @slot('title') Seasonal Pricing @endslot
@endcomponent

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bx bx-calendar-event me-2"></i>Seasonal Pricing Periods</h5>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSeasonModal">
                    <i class="bx bx-plus"></i> Add Season
                </button>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <div class="alert alert-info">
                    <i class="bx bx-info-circle me-2"></i>
                    Seasonal pricing applies automatically for flights departing within the defined date range.
                    For Nepal, consider adding Dashain, Tihar, Holi, and other major festivals.
                </div>

                @php
                    $today = now()->toDateString();
                @endphp

                @forelse($seasons as $season)
                @php
                    $status = 'upcoming';
                    if ($season->start_date->toDateString() <= $today && $season->end_date->toDateString() >= $today) {
                        $status = 'current';
                    } elseif ($season->end_date->toDateString() < $today) {
                        $status = 'past';
                    }
                @endphp
                <div class="season-card {{ $season->is_active ? '' : 'inactive' }} {{ $status }}">
                    <div class="row align-items-center">
                        <div class="col-md-5">
                            <div class="d-flex align-items-center">
                                <div class="form-check form-switch me-3">
                                    <input class="form-check-input" type="checkbox" {{ $season->is_active ? 'checked' : '' }} disabled>
                                </div>
                                <div>
                                    <h5 class="mb-1">
                                        {{ $season->name }}
                                        @if($status === 'current')
                                        <span class="badge bg-success ms-2">Active Now</span>
                                        @elseif($status === 'past')
                                        <span class="badge bg-secondary ms-2">Past</span>
                                        @else
                                        <span class="badge bg-warning ms-2">Upcoming</span>
                                        @endif
                                    </h5>
                                    <div class="date-range">
                                        <i class="bx bx-calendar me-1"></i>
                                        {{ $season->start_date->format('M d, Y') }} - {{ $season->end_date->format('M d, Y') }}
                                        <span class="text-muted">({{ $season->start_date->diffInDays($season->end_date) + 1 }} days)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <span class="multiplier-badge {{ $season->multiplier > 1 ? 'multiplier-up' : 'multiplier-down' }}">
                                {{ $season->multiplier > 1 ? '+' : '' }}{{ round(($season->multiplier - 1) * 100, 1) }}%
                                (×{{ $season->multiplier }})
                            </span>
                        </div>
                        <div class="col-md-3 text-end">
                            <button class="btn btn-sm btn-outline-primary edit-season"
                                    data-season='@json($season)'
                                    data-bs-toggle="modal"
                                    data-bs-target="#editSeasonModal">
                                <i class="bx bx-edit"></i> Edit
                            </button>
                            <form action="{{ route('admin.pricing.seasonal.destroy', $season) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this season?')">
                                    <i class="bx bx-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-5">
                    <i class="bx bx-calendar-event" style="font-size: 4rem; color: #ccc;"></i>
                    <p class="mt-3 text-muted">No seasonal pricing periods defined yet.</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSeasonModal">
                        Add Your First Season
                    </button>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Add Season Modal -->
<div class="modal fade" id="addSeasonModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.pricing.seasonal.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Seasonal Pricing</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Season Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g., Dashain Festival 2025" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price Multiplier</label>
                        <input type="number" name="multiplier" class="form-control" step="0.01" min="0.1" max="5" value="1.20" required>
                        <small class="text-muted">
                            1.00 = no change, 1.20 = +20% increase, 0.90 = 10% discount
                        </small>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="addSeasonActive" checked>
                        <label class="form-check-label" for="addSeasonActive">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Season</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Season Modal -->
<div class="modal fade" id="editSeasonModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editSeasonForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Seasonal Pricing</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Season Name</label>
                        <input type="text" name="name" id="editSeasonName" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" id="editSeasonStart" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" id="editSeasonEnd" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price Multiplier</label>
                        <input type="number" name="multiplier" id="editSeasonMultiplier" class="form-control" step="0.01" min="0.1" max="5" required>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="editSeasonActive">
                        <label class="form-check-label" for="editSeasonActive">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Season</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $('.edit-season').on('click', function() {
        const season = $(this).data('season');
        
        $('#editSeasonForm').attr('action', `/dashboard/pricing/seasonal/${season.id}`);
        $('#editSeasonName').val(season.name);
        $('#editSeasonStart').val(season.start_date.split('T')[0]);
        $('#editSeasonEnd').val(season.end_date.split('T')[0]);
        $('#editSeasonMultiplier').val(season.multiplier);
        $('#editSeasonActive').prop('checked', season.is_active);
    });
</script>
@endsection
