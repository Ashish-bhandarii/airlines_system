@extends('layouts.master')

@section('title')
  @lang('translation.flight.flight')
@endsection

@section('css')
  <!-- DataTables -->
  <link href="{{ URL::asset('/assets/libs/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
  <style>
    .filter-btn {
      border-radius: 25px;
      padding: 0.5rem 1.2rem;
      font-weight: 500;
      transition: all 0.3s ease;
    }
    .filter-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    .filter-btn.active {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border-color: #667eea;
    }
    .filter-btn.active:hover {
      background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }
  </style>
@endsection

@section('content')
  @component('components.breadcrumb')
    @slot('li_1')
      @lang('translation.flight.flight')
    @endslot
    @slot('li_2')
      {{ route('flights.index') }}
    @endslot
    @slot('title')
      @lang('translation.resource_list', ['resource' => __('attributes.flight')])
    @endslot
  @endcomponent

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <div class="row mb-4">
            <div class="col-md-8">
              <div class="d-flex gap-2">
                <button class="btn btn-outline-primary filter-btn active" data-filter="">
                  <i class="bx bx-globe"></i> All Flights
                </button>
                <button class="btn btn-outline-primary filter-btn" data-filter="domestic">
                  Domestic
                </button>
                <button class="btn btn-outline-success filter-btn" data-filter="international">
                  International
                </button>
              </div>
            </div>
            <div class="col-md-4">
              <div class="d-flex justify-content-end" id="action_btns">
                <a href="{{ route('flights.create') }}" class="btn btn-rounded btn-success waves-effect waves-light">
                  <i class="bx bx-plus font-size-16 me-2 align-middle"></i>@lang('translation.add_resource', ['resource' => __('attributes.flight')])
                </a>
              </div>
            </div>
          </div>
          
          <table id="datatable" class="table-hover table-bordered nowrap w-100 table">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Flight Type</th>
                <th> @lang('translation.flight.flight_number')</th>
                <th> @lang('translation.flight.route')</th>
                <th> @lang('translation.flight.time')</th>
                <th> @lang('translation.flight.seats')</th>
                <th> @lang('translation.flight.status')</th>
                <th> @lang('translation.actions')</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>

        </div>
      </div>
    </div> <!-- end col -->
  </div> <!-- end row -->
@endsection
@section('script')
  <!-- Required datatable js -->
  <script src="{{ URL::asset('/assets/libs/datatables/datatables.min.js') }}"></script>

  {{-- datatable init --}}
  <script type="text/javascript">
    $(function() {
      let currentFilter = '';
      
      let table = $('#datatable').DataTable({
        processing: true,
        serverSide: true,
        lengthChange: true,
        lengthMenu: [10, 20, 50, 100],
        pageLength: 10,
        scrollX: true,
        order: [
          [0, "desc"]
        ],
        // text transalations
        language: {
          search: "@lang('translation.search')",
          lengthMenu: "@lang('translation.lengthMenu1') _MENU_ @lang('translation.lengthMenu2')",
          processing: "@lang('translation.processing')",
          info: "@lang('translation.infoShowing') _START_ @lang('translation.infoTo') _END_ @lang('translation.infoOf') _TOTAL_ @lang('translation.infoEntries')",
          emptyTable: "@lang('translation.emptyTable')",
          paginate: {
            "first": "@lang('translation.paginateFirst')",
            "last": "@lang('translation.paginateLast')",
            "next": "@lang('translation.paginateNext')",
            "previous": "@lang('translation.paginatePrevious')"
          },
        },
        ajax: {
          url: "{{ route('flights.index') }}",
          data: function(d) {
            d.flight_type = currentFilter;
          }
        },
        columnDefs: [{
          className: "text-center",
          targets: [1, 6]
        }],
        columns: [{
            data: 'id'
          },
          {
            data: 'flight_type',
            orderable: false,
            searchable: false
          },
          {
            data: 'flight_info',
            searchable: false
          },
          {
            data: 'route',
            searchable: false
          },
          {
            data: 'time',
            searchable: false
          },
          {
            data: 'capacity',
            searchable: false
          },
          {
            data: 'status'
          },
          {
            data: 'action',
            orderable: false,
            searchable: false
          },
        ],
      });

      // Filter buttons click handler
      $('.filter-btn').on('click', function() {
        $('.filter-btn').removeClass('active');
        $(this).addClass('active');
        currentFilter = $(this).data('filter');
        table.ajax.reload();
      });

      //init buttons
      new $.fn.dataTable.Buttons(table, {
        buttons: [{
          extend: 'colvis',
          text: "@lang('translation.colvisBtn')"
        }]
      });

      //add buttons to action_btns
      table.buttons().container()
        .prependTo($('#action_btns'));

      // select dropdown for change the page length
      $('.dataTables_length select').addClass('form-select form-select-sm');

      // add margin top to the pagination and info 
      $('.dataTables_info, .dataTables_paginate').addClass('mt-3');
    });
  </script>
@endsection
