@extends('layouts.master')

@section('title', 'Refund Policies')

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Admin @endslot
    @slot('li_2') {{ route('admin.refunds.index') }} @endslot
    @slot('title') Refund Policies @endslot
@endcomponent

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bx bx-list-ul me-2"></i>Refund Policy Tiers</h5>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPolicyModal">
                    <i class="bx bx-plus me-1"></i>Add Policy
                </button>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="bx bx-info-circle me-2"></i>
                    Define refund tiers based on how many hours before departure the customer cancels. 
                    Policies are automatically applied based on the time remaining until the flight.
                </div>
                
                @if($policies->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Priority</th>
                                    <th>Policy Name</th>
                                    <th>Hours Before Departure</th>
                                    <th>Refund %</th>
                                    <th>Processing Fee</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($policies as $policy)
                                <tr class="{{ !$policy->is_active ? 'table-secondary' : '' }}">
                                    <td>
                                        <span class="badge bg-secondary">{{ $policy->priority }}</span>
                                    </td>
                                    <td>
                                        <strong>{{ $policy->name }}</strong>
                                        @if($policy->description)
                                            <br><small class="text-muted">{{ Str::limit($policy->description, 50) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($policy->max_hours_before_departure)
                                            {{ $policy->min_hours_before_departure }} - {{ $policy->max_hours_before_departure }} hours
                                            <br><small class="text-muted">
                                                ({{ floor($policy->min_hours_before_departure / 24) }} - {{ floor($policy->max_hours_before_departure / 24) }} days)
                                            </small>
                                        @else
                                            {{ $policy->min_hours_before_departure }}+ hours
                                            <br><small class="text-muted">
                                                ({{ floor($policy->min_hours_before_departure / 24) }}+ days)
                                            </small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $policy->refund_percentage >= 100 ? 'success' : ($policy->refund_percentage >= 75 ? 'primary' : ($policy->refund_percentage >= 50 ? 'warning' : 'danger')) }} fs-6">
                                            {{ $policy->refund_percentage }}%
                                        </span>
                                    </td>
                                    <td>Rs {{ number_format($policy->processing_fee, 2) }}</td>
                                    <td>
                                        @if($policy->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-primary edit-policy" 
                                                data-id="{{ $policy->id }}"
                                                data-name="{{ $policy->name }}"
                                                data-description="{{ $policy->description }}"
                                                data-min-hours="{{ $policy->min_hours_before_departure }}"
                                                data-max-hours="{{ $policy->max_hours_before_departure }}"
                                                data-refund-percentage="{{ $policy->refund_percentage }}"
                                                data-processing-fee="{{ $policy->processing_fee }}"
                                                data-priority="{{ $policy->priority }}"
                                                data-is-active="{{ $policy->is_active }}"
                                                data-bs-toggle="modal" data-bs-target="#editPolicyModal">
                                                <i class="bx bx-edit"></i>
                                            </button>
                                            <form action="{{ route('admin.refunds.policies.destroy', $policy->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Are you sure you want to delete this policy?')">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bx bx-file display-1 text-muted"></i>
                        <h5 class="mt-3">No Refund Policies</h5>
                        <p class="text-muted">Create your first refund policy to start processing refunds.</p>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPolicyModal">
                            <i class="bx bx-plus me-1"></i>Create Policy
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bx bx-help-circle me-2"></i>How It Works</h5>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h6>Policy Priority</h6>
                    <p class="text-muted small">Lower priority numbers are checked first. Policies are matched based on hours before departure.</p>
                </div>
                
                <div class="mb-4">
                    <h6>Time Calculation</h6>
                    <p class="text-muted small">
                        When a customer cancels, the system calculates the hours remaining until departure and applies the matching policy.
                    </p>
                </div>
                
                <div class="mb-4">
                    <h6>Refund Formula</h6>
                    <div class="bg-light p-2 rounded">
                        <code>Refund = (Ticket Price × Refund%) - Processing Fee</code>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h6>Example Policies</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2">
                            <span class="badge bg-success">100%</span> 7+ days before
                        </li>
                        <li class="mb-2">
                            <span class="badge bg-primary">75%</span> 3-7 days before
                        </li>
                        <li class="mb-2">
                            <span class="badge bg-warning">50%</span> 1-3 days before
                        </li>
                        <li class="mb-2">
                            <span class="badge bg-danger">0%</span> Less than 24 hours (no cancellation)
                        </li>
                    </ul>
                </div>
                
                <div>
                    <h6>Cancellation Cutoff</h6>
                    <p class="text-muted small">
                        Current setting: <strong>{{ config('app.cancellation_hours_before_departure', 24) }} hours</strong> before departure.
                        Tickets cannot be cancelled after this time.
                    </p>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bx bx-cog me-2"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('admin.refunds.index') }}" class="btn btn-outline-primary w-100 mb-2">
                    <i class="bx bx-tachometer me-1"></i>Refund Dashboard
                </a>
                <a href="{{ route('admin.refunds.list') }}" class="btn btn-outline-info w-100 mb-2">
                    <i class="bx bx-list-check me-1"></i>View All Refunds
                </a>
                <a href="{{ route('admin.refunds.list', ['status' => 'pending']) }}" class="btn btn-outline-warning w-100">
                    <i class="bx bx-time me-1"></i>Pending Refunds
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Add Policy Modal -->
<div class="modal fade" id="addPolicyModal" tabindex="-1" aria-labelledby="addPolicyModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.refunds.policies.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="addPolicyModalLabel">Add Refund Policy</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Policy Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g., Full Refund">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Policy description..."></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Min Hours Before <span class="text-danger">*</span></label>
                                <input type="number" name="min_hours_before_departure" class="form-control" required min="0" placeholder="e.g., 168">
                                <small class="text-muted">Minimum hours before departure</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Max Hours Before</label>
                                <input type="number" name="max_hours_before_departure" class="form-control" min="0" placeholder="Leave empty for no limit">
                                <small class="text-muted">Leave empty for unlimited</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Refund Percentage <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="refund_percentage" class="form-control" required min="0" max="100" placeholder="e.g., 100">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Processing Fee</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rs</span>
                                    <input type="number" name="processing_fee" class="form-control" min="0" step="0.01" value="0" placeholder="e.g., 200">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Priority <span class="text-danger">*</span></label>
                                <input type="number" name="priority" class="form-control" required min="1" value="{{ $policies->count() + 1 }}" placeholder="e.g., 1">
                                <small class="text-muted">Lower = higher priority</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="is_active" class="form-select">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Policy</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Policy Modal -->
<div class="modal fade" id="editPolicyModal" tabindex="-1" aria-labelledby="editPolicyModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editPolicyForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editPolicyModalLabel">Edit Refund Policy</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Policy Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit_name" class="form-control" required placeholder="e.g., Full Refund">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="edit_description" class="form-control" rows="2" placeholder="Policy description..."></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Min Hours Before <span class="text-danger">*</span></label>
                                <input type="number" name="min_hours_before_departure" id="edit_min_hours" class="form-control" required min="0">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Max Hours Before</label>
                                <input type="number" name="max_hours_before_departure" id="edit_max_hours" class="form-control" min="0">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Refund Percentage <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" name="refund_percentage" id="edit_refund_percentage" class="form-control" required min="0" max="100">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Processing Fee</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rs</span>
                                    <input type="number" name="processing_fee" id="edit_processing_fee" class="form-control" min="0" step="0.01">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Priority <span class="text-danger">*</span></label>
                                <input type="number" name="priority" id="edit_priority" class="form-control" required min="1">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="is_active" id="edit_is_active" class="form-select">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Policy</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Edit policy modal handler
    document.querySelectorAll('.edit-policy').forEach(function(button) {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            const form = document.getElementById('editPolicyForm');
            form.action = '{{ route("admin.refunds.policies.update", "") }}/' + id;
            
            document.getElementById('edit_name').value = this.dataset.name;
            document.getElementById('edit_description').value = this.dataset.description;
            document.getElementById('edit_min_hours').value = this.dataset.minHours;
            document.getElementById('edit_max_hours').value = this.dataset.maxHours || '';
            document.getElementById('edit_refund_percentage').value = this.dataset.refundPercentage;
            document.getElementById('edit_processing_fee').value = this.dataset.processingFee;
            document.getElementById('edit_priority').value = this.dataset.priority;
            document.getElementById('edit_is_active').value = this.dataset.isActive;
        });
    });
});
</script>
@endsection
