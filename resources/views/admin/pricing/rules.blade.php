@extends('layouts.master')

@section('title', 'Pricing Rules')

@section('css')
<style>
    .rule-card {
        border-radius: 10px;
        border: 1px solid #e0e0e0;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }
    .rule-card:hover {
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .rule-card.inactive {
        opacity: 0.6;
        background-color: #f8f9fa;
    }
    .rule-type-badge {
        padding: 5px 12px;
        border-radius: 15px;
        font-size: 0.75em;
        font-weight: 600;
    }
    .type-occupancy { background-color: #e3f2fd; color: #1565c0; }
    .type-time_to_departure { background-color: #e8f5e9; color: #2e7d32; }
    .type-day_of_week { background-color: #fff3e0; color: #ef6c00; }
    .type-time_of_day { background-color: #fce4ec; color: #c2185b; }
    .type-surge { background-color: #f3e5f5; color: #7b1fa2; }
    .multiplier-display {
        font-size: 1.5rem;
        font-weight: 700;
    }
    .multiplier-up { color: #dc3545; }
    .multiplier-down { color: #28a745; }
    .multiplier-neutral { color: #6c757d; }
    .priority-badge {
        background: #667eea;
        color: white;
        padding: 3px 8px;
        border-radius: 10px;
        font-size: 0.75em;
    }
</style>
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('li_1') Dynamic Pricing @endslot
    @slot('li_2') {{ route('admin.pricing.index') }} @endslot
    @slot('title') Pricing Rules @endslot
@endcomponent

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bx bx-list-ul me-2"></i>Manage Pricing Rules</h5>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRuleModal">
                    <i class="bx bx-plus"></i> Add New Rule
                </button>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <!-- Filter by Type -->
                <div class="mb-4">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-primary filter-btn active" data-type="all">All</button>
                        @foreach($types as $key => $label)
                        <button type="button" class="btn btn-outline-primary filter-btn" data-type="{{ $key }}">{{ $label }}</button>
                        @endforeach
                    </div>
                </div>

                <!-- Rules List -->
                <div id="rulesList">
                    @foreach($rules->groupBy('type') as $type => $typeRules)
                    <div class="type-section mb-4" data-type="{{ $type }}">
                        <h6 class="text-muted mb-3">
                            <span class="rule-type-badge type-{{ $type }}">{{ $types[$type] ?? ucfirst($type) }}</span>
                        </h6>
                        
                        @foreach($typeRules as $rule)
                        <div class="rule-card p-3 {{ $rule->is_active ? '' : 'inactive' }}" data-type="{{ $rule->type }}">
                            <div class="row align-items-center">
                                <div class="col-md-5">
                                    <div class="d-flex align-items-center">
                                        <div class="form-check form-switch me-3">
                                            <input class="form-check-input toggle-rule" type="checkbox" 
                                                   {{ $rule->is_active ? 'checked' : '' }}
                                                   data-rule-id="{{ $rule->id }}">
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $rule->name }}</h6>
                                            <small class="text-muted">{{ $rule->description }}</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2 text-center">
                                    <span class="priority-badge">Priority: {{ $rule->priority }}</span>
                                </div>
                                <div class="col-md-2 text-center">
                                    <span class="multiplier-display {{ $rule->multiplier > 1 ? 'multiplier-up' : ($rule->multiplier < 1 ? 'multiplier-down' : 'multiplier-neutral') }}">
                                        {{ $rule->multiplier > 1 ? '+' : '' }}{{ round(($rule->multiplier - 1) * 100, 1) }}%
                                    </span>
                                    <small class="d-block text-muted">×{{ $rule->multiplier }}</small>
                                </div>
                                <div class="col-md-3 text-end">
                                    <button class="btn btn-sm btn-outline-primary edit-rule" 
                                            data-rule='@json($rule)'
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editRuleModal">
                                        <i class="bx bx-edit"></i>
                                    </button>
                                    <form action="{{ route('admin.pricing.rules.destroy', $rule) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this rule?')">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            @if($rule->conditions)
                            <div class="mt-2 pt-2 border-top">
                                <small class="text-muted">
                                    <strong>Conditions:</strong>
                                    @foreach($rule->conditions as $key => $value)
                                        @if(is_array($value))
                                            {{ str_replace('_', ' ', $key) }}: [{{ implode(', ', $value) }}]
                                        @else
                                            {{ str_replace('_', ' ', $key) }}: {{ $value }}
                                        @endif
                                        @if(!$loop->last) | @endif
                                    @endforeach
                                </small>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Rule Modal -->
<div class="modal fade" id="addRuleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.pricing.rules.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add New Pricing Rule</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Rule Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select" id="addRuleType" required>
                                @foreach($types as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Multiplier</label>
                            <input type="number" name="multiplier" class="form-control" step="0.01" min="0.1" max="5" value="1.00" required>
                            <small class="text-muted">1.00 = no change, 1.20 = +20%, 0.90 = -10%</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Priority</label>
                            <input type="number" name="priority" class="form-control" min="0" max="1000" value="50" required>
                            <small class="text-muted">Higher priority rules are checked first</small>
                        </div>
                    </div>
                    
                    <!-- Dynamic Conditions based on Type -->
                    <div id="addConditionsContainer">
                        <!-- Occupancy conditions -->
                        <div class="condition-fields condition-occupancy">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Min Occupancy %</label>
                                    <input type="number" name="conditions[min_occupancy]" class="form-control" min="0" max="100" value="0">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Max Occupancy %</label>
                                    <input type="number" name="conditions[max_occupancy]" class="form-control" min="0" max="100" value="100">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Time to departure conditions -->
                        <div class="condition-fields condition-time_to_departure" style="display: none;">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Min Days Before Departure</label>
                                    <input type="number" name="conditions[min_days]" class="form-control" min="0" value="0">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Max Days Before Departure</label>
                                    <input type="number" name="conditions[max_days]" class="form-control" min="0" value="365">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Day of week conditions -->
                        <div class="condition-fields condition-day_of_week" style="display: none;">
                            <label class="form-label">Select Days</label>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach(['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $index => $day)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="conditions[days][]" value="{{ $index }}" id="addDay{{ $index }}">
                                    <label class="form-check-label" for="addDay{{ $index }}">{{ $day }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Time of day conditions -->
                        <div class="condition-fields condition-time_of_day" style="display: none;">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Start Hour (0-23)</label>
                                    <input type="number" name="conditions[start_hour]" class="form-control" min="0" max="23" value="0">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">End Hour (0-23)</label>
                                    <input type="number" name="conditions[end_hour]" class="form-control" min="0" max="23" value="23">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="addIsActive" checked>
                        <label class="form-check-label" for="addIsActive">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Rule</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Rule Modal -->
<div class="modal fade" id="editRuleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editRuleForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Pricing Rule</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Rule Name</label>
                            <input type="text" name="name" id="editName" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Type</label>
                            <select name="type" id="editType" class="form-select" required>
                                @foreach($types as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Multiplier</label>
                            <input type="number" name="multiplier" id="editMultiplier" class="form-control" step="0.01" min="0.1" max="5" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Priority</label>
                            <input type="number" name="priority" id="editPriority" class="form-control" min="0" max="1000" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="editDescription" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="editIsActive">
                        <label class="form-check-label" for="editIsActive">Active</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Rule</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    // Filter buttons
    $('.filter-btn').on('click', function() {
        $('.filter-btn').removeClass('active');
        $(this).addClass('active');
        
        const type = $(this).data('type');
        
        if (type === 'all') {
            $('.type-section').show();
        } else {
            $('.type-section').hide();
            $(`.type-section[data-type="${type}"]`).show();
        }
    });

    // Show/hide condition fields based on type
    $('#addRuleType').on('change', function() {
        const type = $(this).val();
        $('.condition-fields').hide();
        $(`.condition-${type}`).show();
    });

    // Toggle rule active status
    $('.toggle-rule').on('change', function() {
        const ruleId = $(this).data('rule-id');
        
        $.ajax({
            url: `/dashboard/pricing/rules/${ruleId}/toggle`,
            method: 'POST',
            data: { _token: '{{ csrf_token() }}' },
            success: function(response) {
                if (response.success) {
                    location.reload();
                }
            }
        });
    });

    // Edit rule modal
    $('.edit-rule').on('click', function() {
        const rule = $(this).data('rule');
        
        $('#editRuleForm').attr('action', `/dashboard/pricing/rules/${rule.id}`);
        $('#editName').val(rule.name);
        $('#editType').val(rule.type);
        $('#editMultiplier').val(rule.multiplier);
        $('#editPriority').val(rule.priority);
        $('#editDescription').val(rule.description);
        $('#editIsActive').prop('checked', rule.is_active);
    });
</script>
@endsection
