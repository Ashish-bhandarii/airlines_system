@extends('layouts.master')

@section('title')
  @lang('translation.flight.flight')
@endsection

@section('css')
  <!-- DataTables -->
  <link href="{{ URL::asset('/assets/libs/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
  <style>
    .seat {
      width: 40px;
      height: 40px;
      margin: 3px;
      border-radius: 5px;
      cursor: pointer;
      display: inline-block;
      line-height: 40px;
      text-align: center;
      font-size: 11px;
      font-weight: 500;
      transition: all 0.2s ease;
    }

    .seat.available {
      background-color: #cce5ff;
      border: 1px solid #007bff;
      color: #007bff;
    }
    
    .seat.available:hover {
      transform: scale(1.1);
      box-shadow: 0 2px 8px rgba(0,123,255,0.3);
    }

    .seat.booked {
      background-color: #f8d7da;
      border: 1px solid #dc3545;
      color: #dc3545;
      cursor: not-allowed;
    }

    .seat.selected {
      background-color: #28a745;
      color: white;
      border-color: #28a745;
    }
    
    /* Wrong class - seat belongs to different class */
    .seat.wrong-class {
      background-color: #e9ecef;
      border: 1px dashed #adb5bd;
      color: #adb5bd;
      cursor: not-allowed;
      opacity: 0.6;
    }
    
    /* Business class seats styling */
    .seat.business-seat.available {
      background-color: #e8daef;
      border: 2px solid #5C2D91;
      color: #5C2D91;
    }
    
    .seat.business-seat.selected {
      background-color: #5C2D91;
      border-color: #5C2D91;
      color: white;
    }
    
    /* Economy class seats styling */
    .seat.economy-seat.available {
      background-color: #d4edda;
      border: 2px solid #198754;
      color: #198754;
    }
    
    .seat.economy-seat.selected {
      background-color: #198754;
      border-color: #198754;
      color: white;
    }

    .seat-row {
      display: flex;
      justify-content: center;
      position: relative;
    }
    
    .seat-row.business-row {
      background-color: rgba(92, 45, 145, 0.05);
      padding: 5px 0;
      border-radius: 5px;
      margin-bottom: 2px;
    }
    
    .seat-row.economy-row {
      background-color: rgba(25, 135, 84, 0.03);
      padding: 5px 0;
    }

    .aisle {
      width: 40px;
      height: 40px;
      margin: 3px;
      display: inline-block;
    }
    
    /* Legend styles */
    .seat-legend {
      font-size: 12px;
      padding: 10px;
      background: #f8f9fa;
      border-radius: 8px;
    }
    
    .seat-sample {
      display: inline-block;
      width: 20px;
      height: 20px;
      border-radius: 3px;
      vertical-align: middle;
      margin-right: 5px;
    }
    
    .seat-sample.available {
      background-color: #cce5ff;
      border: 1px solid #007bff;
    }
    
    .seat-sample.selected {
      background-color: #28a745;
    }
    
    .seat-sample.booked {
      background-color: #f8d7da;
      border: 1px solid #dc3545;
    }
    
    .seat-sample.business-section {
      background-color: #e8daef;
      border: 2px solid #5C2D91;
    }
    
    .seat-sample.economy-section {
      background-color: #d4edda;
      border: 2px solid #198754;
    }
    
    .seat-sample.wrong-class {
      background-color: #e9ecef;
      border: 1px dashed #adb5bd;
    }
    
    .section-divider {
      border-top: 2px dashed #dee2e6;
      padding-top: 10px;
    }
    
    .text-purple {
      color: #5C2D91;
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

            <div class="col-lg-12 mb-3">
              <div class="d-flex gap-2">
                <button class="btn btn-outline-primary filter-btn active" data-filter="">All Flights</button>
                <button class="btn btn-outline-primary filter-btn" data-filter="domestic">Domestic</button>
                <button class="btn btn-outline-success filter-btn" data-filter="international">International</button>
              </div>
            </div>

            <div class="col-lg-3">
              <div class="mb-3">
                <label>@lang('translation.date_range')</label>
                <div class="input-daterange input-group" id="datepicker" data-date-format="yyyy-m-d" data-date-autoclose="true" data-provide="datepicker" data-date-container='#datepicker'>
                  <input type="text" class="form-control filter-input" id="departure" name="departure" placeholder="{{ __('translation.flight.departure') }}" onchange="dateChanged()" readonly />
                  <input type="text" class="form-control filter-input" id="arrival" name="arrival" placeholder="{{ __('translation.flight.arrival') }}" onchange="dateChanged()" readonly />
                </div>
                <small class="text-muted">Only future dates available</small>
              </div>
            </div>
          </div>

          <div>
            <button class="btn btn-primary w-sm" onclick="reset()">@lang('buttons.reset')</button>
          </div>

        </div>
      </div>
    </div> <!-- end col -->
  </div> <!-- end row -->


  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between flex-wrap gap-3 mb-4 align-items-end" id="action_btns">
            <div class="d-flex align-items-center gap-2">
              <label class="form-label mb-0" for="ticketQuantity">Number of seats</label>
              <input type="number" id="ticketQuantity" class="form-control" min="1" value="1" style="width: 100px;" />
            </div>
            <div>
              <button class="btn btn-soft-secondary" onclick="reset()">Reset Filters</button>
            </div>
          </div>
          <table id="datatable" class="table-hover table-bordered nowrap w-100 table">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th> @lang('translation.flight.flight_number')</th>
                <th> @lang('translation.flight.route')</th>
                <th> @lang('translation.flight.time')</th>
                <th> @lang('translation.flight.seats')</th>
                <th> @lang('translation.actions')</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>

        </div>
      </div>
    </div> <!-- end col -->
  </div> <!-- end row -->

  <!-- Seat Selection Modal -->
  <div class="modal fade" id="seatSelectionModal" tabindex="-1" aria-labelledby="seatSelectionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header bg-light">
          <h5 class="modal-title" id="seatSelectionModalLabel">
            <i class="fas fa-chair"></i> Select Your Seat
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <!-- Legend -->
          <div class="row mb-3">
            <div class="col-md-12">
              <h6 class="mb-3">Seat Legend:</h6>
              <div class="row">
                <div class="col-md-4">
                  <div class="seat available" style="display: inline-block;"></div>
                  <span class="ms-2">Available</span>
                </div>
                <div class="col-md-4">
                  <div class="seat booked" style="display: inline-block;"></div>
                  <span class="ms-2">Booked</span>
                </div>
                <div class="col-md-4">
                  <div class="seat selected" style="display: inline-block;"></div>
                  <span class="ms-2">Selected</span>
                </div>
              </div>
              <p class="text-muted small mt-2 d-none" id="seatSelectionHelp"></p>
            </div>
          </div>

          <div class="row align-items-end mb-3">
            <div class="col-md-5">
              <label for="modalSeatQuantity" class="form-label">Seats to book</label>
              <div class="input-group">
                <button class="btn btn-outline-secondary" type="button" id="decreaseSeatQuantity">-</button>
                <input type="number" id="modalSeatQuantity" class="form-control text-center" min="1" value="1">
                <button class="btn btn-outline-secondary" type="button" id="increaseSeatQuantity">+</button>
              </div>
              <small class="text-muted">You can reserve up to <span id="maxSeatLabel">1</span> seat(s) right now.</small>
            </div>
            <div class="col-md-5">
              <label for="seatClass" class="form-label">Select Class</label>
              <select id="seatClass" class="form-select">
                <option value="economy">Economy Class</option>
                <option value="business">Business Class</option>
              </select>
            </div>
          </div>
          
          <!-- Price Display -->
          <div class="alert alert-success mb-3" id="priceDisplay">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
              <div>
                <strong>Price per seat:</strong> <span id="pricePerSeat">Rs 0.00</span>
                <span id="basePrice" class="text-muted small ms-2" style="display: none;">
                  <del>Rs <span id="basePriceValue">0.00</span></del>
                </span>
              </div>
              <div>
                <strong>Total Amount:</strong> <span id="totalPrice" class="fs-5">Rs 0.00</span>
              </div>
            </div>
            <div id="dynamicPricingInfo" class="mt-2 small text-muted" style="display: none;">
              <i class="bx bx-trending-up me-1"></i>
              <span id="pricingMessage">Dynamic pricing applied</span>
              <span id="pricingMultiplier" class="badge bg-info ms-2"></span>
            </div>
          </div>
          <hr>
          <!-- Seat Map -->
          <div id="seat-map-container" class="text-center mb-3">
            <!-- Seat map will be generated here -->
          </div>
          <hr>
          <!-- Selected Seat Display -->
          <div class="alert alert-info" role="alert">
            <div class="d-flex justify-content-between flex-wrap gap-2">
              <div>
                <strong>Required:</strong> <span id="requiredSeatLabel">1 seat</span>
              </div>
              <div>
                <strong>Selected:</strong> <span id="selectedSeatCount">0/1</span>
              </div>
            </div>
            <div class="mt-2">
              <strong>Seat Numbers:</strong> <span id="selectedSeatDisplay" class="badge bg-primary">None</span>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-primary" id="confirmBookingBtn">
            <i class="fas fa-credit-card"></i> Proceed to Payment
          </button>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('script')
  <!-- Required datatable js -->
  <script src="{{ URL::asset('/assets/libs/datatables/datatables.min.js') }}"></script>
  {{-- bootstrap-datepicker --}}
  <script src="{{ URL::asset('assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>


  {{-- datatable init --}}
  <script type="text/javascript">
    let table;

    //datepicker Init with startDate restriction
    $("#datepicker").datepicker({
      autoclose: true,
      startDate: new Date(),
      todayHighlight: true
    });

    function dateChanged() {
      table.draw();
    }

    function reset() {
      $('.filter-input').val('').trigger('change')
      table.draw();
    }

    $(function() {
      let currentFilter = '';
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
          url: "{{ route('tickets.flights') }}",
          method: "GET",
          data: function(d) {
            d.origin = $("#origin").find(":selected").val()
            d.destination = $("#destination").find(":selected").val();
            d.airline = $("#airline").find(":selected").val();
            d.departure = $("#departure").val();
            d.arrival = $("#arrival").val();
            d.flight_type = currentFilter;
          }
        },
        columnDefs: [{
          className: "text-center",
          targets: 5
        }],
        columns: [{
            data: 'id'
          },
          {
            data: 'flight_info',
            name: "destination.name"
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
            data: 'action',
            orderable: false,
            searchable: false
          },
        ],
      })

      // Filter buttons click handler
      $('.filter-btn').on('click', function() {
        $('.filter-btn').removeClass('active');
        $(this).addClass('active');
        currentFilter = $(this).data('filter');
        table.ajax.reload();
      });

      // select dropdown for change the page length
      $('.dataTables_length select').addClass('form-select form-select-sm');

      // add margin top to the pagination and info 
      $('.dataTables_info, .dataTables_paginate').addClass('mt-3');
    });
  </script>

  <script>
    let selectedSeats = [];
    let currentFlightId = null;
    let requiredSeats = 1;
    let availableSeats = 0;
    let maxSelectableSeats = 1;
    let currentFlightData = null; // Store flight data for pricing
    let currentSeatData = null; // Store full seat data including class info

    function formatCurrency(amount) {
      return 'Rs ' + parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
    }

    function updatePriceDisplay() {
      if (!currentFlightData) return;
      
      const seatClass = $('#seatClass').val();
      const pricing = currentSeatData?.pricing?.[seatClass];
      
      let pricePerSeat, basePrice, multiplier, isDynamic;
      
      if (pricing) {
        pricePerSeat = pricing.final_price;
        basePrice = pricing.base_price;
        multiplier = pricing.multiplier;
        isDynamic = pricing.is_dynamic;
      } else {
        pricePerSeat = seatClass === 'business' 
          ? (currentFlightData.business_price || currentFlightData.price || 0)
          : (currentFlightData.economy_price || currentFlightData.price || 0);
        basePrice = pricePerSeat;
        multiplier = 1;
        isDynamic = false;
      }
      
      const totalPrice = pricePerSeat * requiredSeats;
      
      $('#pricePerSeat').text(formatCurrency(pricePerSeat));
      $('#totalPrice').text(formatCurrency(totalPrice));
      
      // Show dynamic pricing info if applicable
      if (isDynamic && multiplier != 1) {
        $('#basePrice').show();
        $('#basePriceValue').text(parseFloat(basePrice).toFixed(2));
        $('#dynamicPricingInfo').show();
        
        const changePercent = ((multiplier - 1) * 100).toFixed(0);
        if (multiplier > 1) {
          $('#pricingMessage').text('Dynamic pricing applied (+' + changePercent + '%)');
          $('#pricingMultiplier').text(multiplier.toFixed(2) + 'x').removeClass('bg-success').addClass('bg-danger');
          $('#priceDisplay').removeClass('alert-success').addClass('alert-warning');
        } else if (multiplier < 1) {
          $('#pricingMessage').text('Discount applied (' + changePercent + '%)');
          $('#pricingMultiplier').text(multiplier.toFixed(2) + 'x').removeClass('bg-danger').addClass('bg-success');
          $('#priceDisplay').removeClass('alert-warning').addClass('alert-success');
        }
      } else {
        $('#basePrice').hide();
        $('#dynamicPricingInfo').hide();
        $('#priceDisplay').removeClass('alert-warning').addClass('alert-success');
      }
    }

    function generateSeatMap(capacity, layout, bookedSeats, lockedSeats = []) {
      const container = $('#seat-map-container');
      container.html('');
      const selectedClass = $('#seatClass').val();
      const businessSeats = currentSeatData?.business_seats || [];
      const economySeats = currentSeatData?.economy_seats || [];
      const businessRows = currentSeatData?.business_rows || 2;
      const [colsLeft, colsRight] = layout.split('-').map(Number);
      const seatsPerRow = colsLeft + colsRight;
      const numRows = Math.ceil(capacity / seatsPerRow);
      const seatLetters = 'ABCDEFGHJKLMN'.split('');
      const allUnavailable = [...bookedSeats, ...lockedSeats];
      
      // Determine which seats are selectable based on class
      const selectableSeats = selectedClass === 'business' ? businessSeats : economySeats;

      // Add legend
      const legend = $(`
        <div class="seat-legend mb-3 d-flex justify-content-center gap-3 flex-wrap">
          <div><span class="seat-sample available"></span> Available</div>
          <div><span class="seat-sample selected"></span> Selected</div>
          <div><span class="seat-sample booked"></span> Booked</div>
          <div><span class="seat-sample business-section"></span> Business Class</div>
          <div><span class="seat-sample economy-section"></span> Economy Class</div>
          <div><span class="seat-sample wrong-class"></span> Different Class</div>
        </div>
      `);
      container.append(legend);

      for (let i = 0; i < numRows; i++) {
        const rowNum = i + 1;
        const isBusinessRow = rowNum <= businessRows;
        const rowClass = isBusinessRow ? 'business-row' : 'economy-row';
        const row = $(`<div class="seat-row ${rowClass}"></div>`);
        
        // Row label (left side)
        if (i === 0) {
          row.prepend(`<div class="row-label" style="position: absolute; left: -30px; font-size: 10px; color: ${isBusinessRow ? '#5C2D91' : '#198754'};">${isBusinessRow ? 'B' : 'E'}</div>`);
        }
        
        // Left side
        for (let j = 0; j < colsLeft; j++) {
          const seatNumber = `${rowNum}${seatLetters[j]}`;
          const isSeatSelectable = selectableSeats.includes(seatNumber);
          const seatClass = isBusinessRow ? 'business-seat' : 'economy-seat';
          
          let seat;
          if (bookedSeats.includes(seatNumber)) {
            seat = $(`<div class="seat booked ${seatClass}" data-seat-number="${seatNumber}" title="Already booked">${seatNumber}</div>`);
          } else if (lockedSeats.includes(seatNumber)) {
            seat = $(`<div class="seat booked ${seatClass}" data-seat-number="${seatNumber}" title="Being reserved by another user">${seatNumber}</div>`);
          } else if (!isSeatSelectable) {
            // Seat belongs to different class - show as unavailable but styled differently
            const wrongClassTitle = isBusinessRow ? 'Business class seat (select Business Class to book)' : 'Economy class seat (select Economy Class to book)';
            seat = $(`<div class="seat wrong-class ${seatClass}" data-seat-number="${seatNumber}" title="${wrongClassTitle}">${seatNumber}</div>`);
          } else {
            seat = $(`<div class="seat available ${seatClass}" data-seat-number="${seatNumber}">${seatNumber}</div>`);
          }
          seat.data('seat-number', seatNumber);
          row.append(seat);
        }

        // Aisle
        row.append('<div class="aisle"></div>');

        // Right side
        for (let j = 0; j < colsRight; j++) {
          const seatNumber = `${rowNum}${seatLetters[colsLeft + j]}`;
          const isSeatSelectable = selectableSeats.includes(seatNumber);
          const seatClass = isBusinessRow ? 'business-seat' : 'economy-seat';
          
          let seat;
          if (bookedSeats.includes(seatNumber)) {
            seat = $(`<div class="seat booked ${seatClass}" data-seat-number="${seatNumber}" title="Already booked">${seatNumber}</div>`);
          } else if (lockedSeats.includes(seatNumber)) {
            seat = $(`<div class="seat booked ${seatClass}" data-seat-number="${seatNumber}" title="Being reserved by another user">${seatNumber}</div>`);
          } else if (!isSeatSelectable) {
            const wrongClassTitle = isBusinessRow ? 'Business class seat (select Business Class to book)' : 'Economy class seat (select Economy Class to book)';
            seat = $(`<div class="seat wrong-class ${seatClass}" data-seat-number="${seatNumber}" title="${wrongClassTitle}">${seatNumber}</div>`);
          } else {
            seat = $(`<div class="seat available ${seatClass}" data-seat-number="${seatNumber}">${seatNumber}</div>`);
          }
          seat.data('seat-number', seatNumber);
          row.append(seat);
        }
        container.append(row);
      }
      
      // Add section divider after business rows
      if (businessRows > 0 && businessRows < numRows) {
        $(`.seat-row:eq(${businessRows})`).before('<div class="section-divider my-2 text-center"><small class="text-muted">── Economy Class ──</small></div>');
        container.find('.seat-row:first').before('<div class="section-label text-center mb-2"><small class="text-purple fw-bold">✈ Business Class (Front)</small></div>');
      }
    }

    function updateSelectedSeatDisplay() {
      const label = requiredSeats > 1 ? `${requiredSeats} seats` : '1 seat';
      $('#requiredSeatLabel').text(label);
      $('#maxSeatLabel').text(maxSelectableSeats);
      updatePriceDisplay();

      if (selectedSeats.length === 0) {
        $('#selectedSeatDisplay').text('None');
      } else {
        $('#selectedSeatDisplay').text(selectedSeats.join(', '));
      }

      $('#selectedSeatCount').text(`${selectedSeats.length}/${requiredSeats}`);
    }

    function enforceSeatLimit() {
      while (selectedSeats.length > requiredSeats) {
        const removedSeat = selectedSeats.pop();
        $(`.seat[data-seat-number="${removedSeat}"]`).removeClass('selected');
      }
      updateSelectedSeatDisplay();
    }

    function setRequiredSeatCount(count) {
      const parsed = parseInt(count, 10);
      const desired = Number.isNaN(parsed) ? 1 : parsed;
      requiredSeats = Math.max(1, Math.min(desired, maxSelectableSeats));
      $('#modalSeatQuantity').val(requiredSeats);
      enforceSeatLimit();
    }

    $(document).on('click', '.seat.available', function() {
      const seatNumber = $(this).data('seat-number');

      if ($(this).hasClass('selected')) {
        $(this).removeClass('selected');
        selectedSeats = selectedSeats.filter(seat => seat !== seatNumber);
      } else {
        if (selectedSeats.length >= requiredSeats) {
          Swal.fire({
            text: `You can only select ${requiredSeats} seat(s).`,
            icon: 'warning'
          });
          return;
        }
        $(this).addClass('selected');
        selectedSeats.push(seatNumber);
      }

      updateSelectedSeatDisplay();
    });

    $(document).on('click', '.book-btn', function(e) {
      e.preventDefault();
      currentFlightId = $(this).data('id');
      const remaining = parseInt($(this).data('remain'), 10);
      const requested = parseInt($('#ticketQuantity').val(), 10) || 1;
      requiredSeats = requested;
      selectedSeats = [];
      availableSeats = 0;
      maxSelectableSeats = requested;
      $('#seatSelectionModalLabel').text('Select Your Seats');
      $('#seatSelectionHelp').addClass('d-none');
      $('#modalSeatQuantity').val(requiredSeats);
      updateSelectedSeatDisplay();

      $.ajax({
        url: `/flights/${currentFlightId}/seats`,
        method: 'GET',
        dataType: 'json',
        success: function(data) {
          // Store full seat data for class-based filtering
          currentSeatData = data;
          
          const bookedCount = data.booked?.length || 0;
          availableSeats = Math.max(data.capacity - bookedCount, 0);

          const limitingSeats = [availableSeats];
          if (!Number.isNaN(remaining)) {
            limitingSeats.push(remaining);
          }
          maxSelectableSeats = Math.max(1, Math.min(...limitingSeats));
          setRequiredSeatCount(Math.min(requested, maxSelectableSeats));

          if (requested > maxSelectableSeats) {
            $('#seatSelectionHelp').removeClass('d-none').text(`Only ${maxSelectableSeats} seat(s) are available for this flight right now.`);
          }

          // Store flight data for pricing
          currentFlightData = data.flight || {};
          
          $('#seatSelectionModalLabel').text(`Select up to ${requiredSeats} seat(s)`);
          generateSeatMap(data.capacity, data.layout, data.booked, data.locked || []);
          updatePriceDisplay();
          $('#seatSelectionModal').modal('show');
        },
        error: function(xhr, status, error) {
          console.log('Error loading seats:', xhr.responseText);
          Swal.fire({
            text: "Could not load seat map. Please try again.",
            icon: "error"
          });
        }
      });
    });

    $('#decreaseSeatQuantity').on('click', function() {
      setRequiredSeatCount(requiredSeats - 1);
    });

    $('#increaseSeatQuantity').on('click', function() {
      setRequiredSeatCount(requiredSeats + 1);
    });

    $('#modalSeatQuantity').on('input change', function() {
      setRequiredSeatCount($(this).val());
    });

    // Update seat map and price when class changes
    $('#seatClass').on('change', function() {
      // Clear selected seats when changing class
      selectedSeats = [];
      updateSelectedSeatDisplay();
      
      // Regenerate seat map with new class filter
      if (currentSeatData) {
        generateSeatMap(
          currentSeatData.capacity, 
          currentSeatData.layout, 
          currentSeatData.booked, 
          currentSeatData.locked || []
        );
      }
      
      updatePriceDisplay();
    });

    $('#confirmBookingBtn').on('click', function() {
      if (selectedSeats.length === 0) {
        Swal.fire({
          text: "Please select at least one seat.",
          icon: "warning"
        });
        return;
      }

      if (selectedSeats.length !== requiredSeats) {
        Swal.fire({
          text: `Please select exactly ${requiredSeats} seat(s).`,
          icon: "warning"
        });
        return;
      }

      const seatClass = $('#seatClass').val();

      // Redirect to payment method selection page
      const paymentUrl = "{{ route('payment.select') }}";
      const params = new URLSearchParams({
        flight_id: currentFlightId,
        seats: requiredSeats,
        class: seatClass,
        seat_numbers: selectedSeats.join(',')
      });
      
      window.location.href = `${paymentUrl}?${params.toString()}`;
    });
  </script>
@endsection