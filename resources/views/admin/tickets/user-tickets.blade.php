@extends('layouts.master')

@section('title')
  @lang('translation.ticket.ticket')
@endsection

@section('css')
  <!-- DataTables -->
  <link href="{{ URL::asset('/assets/libs/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
  @component('components.breadcrumb')
    @slot('li_1')
      @lang('translation.ticket.ticket')
    @endslot
    @slot('li_2')
      {{ route('tickets.userTickets') }}
    @endslot
    @slot('title')
      @lang('translation.resource_list', ['resource' => __('attributes.ticket')])
    @endslot
  @endcomponent

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-3">
              <div class="mb-3">
                <label for="formrow-inputCity" class="form-label">@lang('translation.flight.origin')</label>
                <select class="form-select select2 filter-input" id="origin" name="origin" onchange="dateChanged()">
                  <option value="" selected>@lang('translation.none')</option>
                  @forelse ($cities as $key => $value)
                    <option value="{{ $key }}">{{ $value }}</option>
                  @empty
                    <option value="">@lang('translation.none')</option>
                  @endforelse
                </select>
              </div>
            </div>

            <div class="col-lg-3">
              <div class="mb-3">
                <label for="formrow-inputCity" class="form-label">@lang('translation.flight.destination')</label>
                <select class="form-select select2 filter-input" id="destination" name="destination" onchange="dateChanged()">
                  <option value="" selected>@lang('translation.none')</option>
                  @forelse ($cities as $key => $value)
                    <option value="{{ $key }}">{{ $value }}</option>
                  @empty
                    <option value="">@lang('translation.none')</option>
                  @endforelse
                </select>
              </div>
            </div>

            <div class="col-lg-3">
              <div class="mb-3">
                <label>@lang('translation.flight.airline')</label>
                <select class="form-select select2 filter-input" id="airline" name="airline" onchange="dateChanged()">
                  <option value="" selected>@lang('translation.none')</option>
                  @forelse ($airlines as $key => $value)
                    <option value="{{ $key }}">{{ $value }}</option>
                  @empty
                    <option value="">@lang('translation.none')</option>
                  @endforelse
                </select>
              </div>
            </div>

            <div class="col-lg-3">
              <div class="mb-3">
                <label>@lang('translation.date_range')</label>
                <div class="input-daterange input-group" id="datepicker" data-date-format="yyyy-m-d" data-date-autoclose="true" data-provide="datepicker" data-date-container='#datepicker'>
                  <input type="text" class="form-control filter-input" id="departure" name="departure" placeholder="{{ __('translation.flight.departure') }}" onchange="dateChanged()" />
                  <input type="text" class="form-control filter-input" id="arrival" name="arrival" placeholder="{{ __('translation.flight.arrival') }}" onchange="dateChanged()" />
                </div>
              </div>
            </div>
          </div>

          <div>
            <button class="btn btn-light w-sm" onclick="reset()">@lang('buttons.reset')</button>
          </div>

        </div>
      </div>
    </div> <!-- end col -->
  </div> <!-- end row -->


  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-end mb-4" id="action_btns">
          </div>
          <table id="datatable" class="table-hover table-bordered nowrap w-100 table">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th> @lang('translation.flight.flight_number')</th>
                <th>Route</th>
                <th>Time</th>
                <th>Seat(s)</th>
                <th>Status</th>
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
  {{-- bootstrap-datepicker --}}
  <script src="{{ URL::asset('assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>


  {{-- datatable init --}}
  <script type="text/javascript">
    let table;

    //datepicker Init
    $("#datepicker").datepicker();

    function dateChanged() {
      table.draw();
    }

    function reset() {
      $('.filter-input').val('').trigger('change')
      table.draw();
    }

    $(function() {
      table = $('#datatable').DataTable({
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
          url: "{{ route('tickets.userTickets') }}",
          method: "GET",
          data: function(d) {
            d.origin = $("#origin").find(":selected").val()
            d.destination = $("#destination").find(":selected").val();
            d.airline = $("#airline").find(":selected").val();
            d.departure = $("#departure").val();
            d.arrival = $("#arrival").val();
          }
        },
        columnDefs: [{
          className: "text-center",
          targets: 4
        }],
        columns: [{
            data: 'id'
          },
          {
            data: 'flight_info',
            searchable: false,
        },
          {
            data: 'route',
            searchable: false,
          },
          {
            data: 'time',
            searchable: false,
          },
          {
            data: 'seat_number'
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
      })

      // select dropdown for change the page length
      $('.dataTables_length select').addClass('form-select form-select-sm');

      // add margin top to the pagination and info 
      $('.dataTables_info, .dataTables_paginate').addClass('mt-3');
    });
    $(document).on('click', '.btn-secondary[title="PDF package not installed"]', function(e) {
      e.preventDefault();
      Swal.fire({
        title: "{{ __('messages.pdf_not_installed_short') }}",
        text: "{{ __('messages.pdf_not_installed_help') }}",
        icon: 'info'
      });
    });
  </script>

  <script>
    $(document).on('click', '.cancel-btn', function(e) {
      e.preventDefault();
      const id = $(this).data('id');

      // First, get refund preview
      Swal.fire({
        title: 'Loading refund details...',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading();
        }
      });

      $.ajax({
        url: "{{ route('tickets.refundPreview') }}",
        method: "POST",
        data: {
          _token: "{{ csrf_token() }}",
          id: id
        },
        success: function(refundData) {
          Swal.close();
          
          if (!refundData.can_refund) {
            Swal.fire({
              title: 'Cannot Cancel',
              text: refundData.reason,
              icon: 'error'
            });
            return;
          }

          // Build refund info HTML
          let refundHtml = `
            <div class="text-start">
              <div class="alert alert-info mb-3">
                <strong><i class="bx bx-info-circle me-1"></i>Refund Policy: ${refundData.policy_name}</strong>
              </div>
              <table class="table table-sm">
                <tr>
                  <td>Tickets to Cancel:</td>
                  <td class="text-end fw-bold">${refundData.ticket_count}</td>
                </tr>
                <tr>
                  <td>Original Amount:</td>
                  <td class="text-end">Rs ${parseFloat(refundData.total.original_amount).toLocaleString('en-NP', {minimumFractionDigits: 2})}</td>
                </tr>
                <tr>
                  <td>Refund Percentage:</td>
                  <td class="text-end">${refundData.refund_percentage}%</td>
                </tr>`;
          
          if (refundData.processing_fee > 0) {
            refundHtml += `
                <tr>
                  <td>Processing Fee (per ticket):</td>
                  <td class="text-end text-danger">- Rs ${parseFloat(refundData.processing_fee).toLocaleString('en-NP', {minimumFractionDigits: 2})}</td>
                </tr>`;
          }

          refundHtml += `
                <tr class="table-success">
                  <td><strong>You Will Receive:</strong></td>
                  <td class="text-end"><strong class="text-success">Rs ${parseFloat(refundData.total.refund_amount).toLocaleString('en-NP', {minimumFractionDigits: 2})}</strong></td>
                </tr>`;

          if (refundData.total.forfeited_amount > 0) {
            refundHtml += `
                <tr class="table-warning">
                  <td>Non-refundable Amount:</td>
                  <td class="text-end text-muted">Rs ${parseFloat(refundData.total.forfeited_amount).toLocaleString('en-NP', {minimumFractionDigits: 2})}</td>
                </tr>`;
          }

          refundHtml += `
              </table>
              <small class="text-muted">
                <i class="bx bx-time me-1"></i>Cancelling ${refundData.hours_before_departure} hours before departure
              </small>
            </div>
          `;

          // Show confirmation with refund details
          Swal.fire({
            title: "Cancel Booking & Get Refund?",
            html: refundHtml,
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: `<i class="bx bx-check me-1"></i> Yes, Cancel & Refund`,
            cancelButtonText: "{{ __('buttons.close') }}",
            customClass: {
              confirmButton: 'btn btn-danger mt-2',
              cancelButton: 'btn btn-light ms-2 mt-2'
            },
            buttonsStyling: false
          }).then(function(willCancel) {
            if (willCancel.isConfirmed) {
              // Process cancellation
              Swal.fire({
                title: 'Processing cancellation...',
                allowOutsideClick: false,
                didOpen: () => {
                  Swal.showLoading();
                }
              });

              $.ajax({
                url: "{{ route('tickets.cancel') }}",
                method: "POST",
                data: {
                  _token: "{{ csrf_token() }}",
                  id
                },
                success: function(data) {
                  Swal.fire({
                    title: "Booking Cancelled!",
                    html: `<p>${data.message}</p>
                           <div class="alert alert-success mt-2">
                             <strong>Refund Amount:</strong> Rs ${parseFloat(data.data?.refund_amount || 0).toLocaleString('en-NP', {minimumFractionDigits: 2})}
                           </div>`,
                    icon: "success"
                  });
                  $('#datatable').DataTable().ajax.reload();
                },
                error: function(data) {
                  if (data.responseJSON?.status === 500) {
                    Swal.fire({
                      timer: "5000",
                      title: data.responseJSON.message,
                      text: data.responseJSON.errors,
                      icon: "error",
                    });
                    return;
                  }

                  Swal.fire({
                    timer: "4000",
                    title: data.responseJSON?.message || 'An error occurred',
                    icon: "error",
                  });
                }
              });
            }
          });
        },
        error: function(data) {
          Swal.fire({
            title: 'Error',
            text: data.responseJSON?.error || 'Failed to load refund details',
            icon: 'error'
          });
        }
      });
    });
  </script>
@endsection
