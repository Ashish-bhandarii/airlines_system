@extends('layouts.master')

@section('title')
  @lang('translation.edit_resource', ['resource' => __('attributes.flight')])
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
      @lang('translation.edit_resource', ['resource' => __('attributes.flight')])
    @endslot
  @endcomponent

  <div class="row">
    <div class="col-xl-12">
      <div class="card">
        <div class="card-body">
          @if ($errors->any())
            <div class="alert alert-danger">
              <ul>
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif
          <form class="needs-validation" novalidate action="{{ route('flights.update', $flight->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
              <div class="col-8">

                <div class="row mb-4">
                  <label for="airline" class="col-sm-3 col-form-label">@lang('translation.flight.airline')</label>
                  <div class="col-sm-9">
                    <select class="form-control select2" id="airline" name="airline_id" required>
                      <option value="">@lang('translation.none')</option>
                      @foreach ($airlines as $key => $value)
                        <option value="{{ $key }}" @selected($key === $flight->airline_id)>{{ $value }}</option>
                      @endforeach
                    </select>
                    <div class="valid-feedback">
                      @lang('validation.good')
                    </div>
                    <div class="invalid-feedback">
                      @lang('validation.required', ['attribute' => __('translation.flight.airline')])
                    </div>
                  </div>
                </div>

                {{-- planes --}}
                <div class="row mb-4">
                  <label for="plane" class="col-sm-3 col-form-label">@lang('translation.flight.plane')</label>
                  <div class="col-sm-9">
                    <select class="form-control select2" id="plane" name="plane_id" required>
                      <option value="">@lang('translation.none')</option>
                      @foreach ($planes as $key => $value)
                        <option value="{{ $key }}" @selected($key === $flight->plane_id)>{{ $value }}</option>
                      @endforeach
                    </select>
                    <div class="valid-feedback">
                      @lang('validation.good')
                    </div>
                    <div class="invalid-feedback">
                      @lang('validation.required', ['attribute' => __('translation.flight.plane')])
                    </div>
                  </div>
                </div>

                {{-- time (departure, arival) --}}
                <div class="row mb-4">
                  <label for="loan_limit" class="col-sm-3 col-form-label">@lang('translation.flight.time')</label>
                  <div class="col-sm-9">
                    <div class="row">
                      <div class="col-md-6">
                        <label class="form-label">@lang('translation.flight.departure')</label>
                        <input type="datetime-local" class="form-control" id="departure" name="departure" 
                               value="{{ $flight->departure ? $flight->departure->format('Y-m-d\TH:i') : '' }}"
                               min="{{ now()->format('Y-m-d\TH:i') }}" required />
                        <div class="valid-feedback">@lang('validation.good')</div>
                        <div class="invalid-feedback">@lang('validation.required', ['attribute' => __('translation.flight.departure')])</div>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">@lang('translation.flight.arrival')</label>
                        <input type="datetime-local" class="form-control" id="arrival" name="arrival" 
                               value="{{ $flight->arrival ? $flight->arrival->format('Y-m-d\TH:i') : '' }}"
                               min="{{ now()->format('Y-m-d\TH:i') }}" required />
                        <div class="valid-feedback">@lang('validation.good')</div>
                        <div class="invalid-feedback">@lang('validation.required', ['attribute' => __('translation.flight.arrival')])</div>
                      </div>
                    </div>
                    <small class="text-muted">Select departure and arrival date/time. Only future dates are allowed.</small>
                  </div>
                </div>

                {{-- route (origin, destination) --}}
                <div class="row mb-4">
                  <label for="loan_limit" class="col-sm-3 col-form-label">@lang('translation.flight.route')</label>
                  <div class="col-sm-9">
                    <!-- Flight Type Indicator -->
                    <div id="flight-type-indicator" class="alert" style="margin-bottom: 15px; padding: 10px 15px;">
                      <strong>Flight Type:</strong> <span id="flight-type-text"></span>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="origin" class="col-sm-3 col-form-label">@lang('translation.flight.origin')</label>
                          <select class="form-control select2" id="origin" name="origin_id" required>
                            <option value="">@lang('translation.none')</option>
                            @foreach ($airlines as $key => $value)
                              <option value="{{ $key }}" @selected($key === $flight->origin_id)>{{ $value }}</option>
                            @endforeach
                          </select>
                          <div class="valid-feedback">
                            @lang('validation.good')
                          </div>
                          <div class="invalid-feedback">
                            @lang('validation.required', ['attribute' => __('translation.flight.origin')])
                          </div>
                        </div>
                      </div>

                      <div class="col-md-6">
                        <div class="mb-3">
                          <label for="destination" class="col-sm-3 col-form-label">@lang('translation.flight.destination')</label>
                          <select class="form-control select2" id="destination" name="destination_id" required>
                            <option value="">@lang('translation.none')</option>
                            @foreach ($airlines as $key => $value)
                              <option value="{{ $key }}" @selected($key === $flight->destination_id)>{{ $value }}</option>
                            @endforeach
                          </select>
                          <div class="valid-feedback">
                            @lang('validation.good')
                          </div>
                          <div class="invalid-feedback">
                            @lang('validation.required', ['attribute' => __('translation.flight.destination')])
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                {{-- price --}}
                <div class="row mb-4">
                  <label for="price" class="col-sm-3 col-form-label">@lang('translation.flight.price')</label>
                  <div class="col-sm-9">
                    <div class="input-group">
                      <div class="input-group-text">Rs</div>
                      <input type="number" step="0.01" min="0" class="form-control" id="price" name="price" value="{{ old('price', $flight->price) }}" required>
                      <small class="form-text text-muted">Enter a price up to 9,999,999,999.99</small>
                      <div class="valid-feedback">
                        @lang('validation.good')
                      </div>
                      <div class="invalid-feedback">
                        @lang('validation.required', ['attribute' => __('translation.flight.price')])
                      </div>
                    </div>
                  </div>
                </div>

                <div class="row justify-content-end">
                  <div class="col-sm-9">
                    <div>
                      <button class="btn btn-primary" type="submit">@lang('buttons.submit')</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </form>


        </div>
      </div>
      <!-- end card -->
    </div> <!-- end col -->
  </div>
@endsection
@section('script')
  {{-- bootstrap-datepicker --}}
  <script src="{{ URL::asset('assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>

  <script>
    // ready document 
    $(document).ready(function() {
      // Date validation: Arrival must be after departure
      $('#departure').on('change', function() {
        const departureVal = $(this).val();
        if (departureVal) {
          $('#arrival').attr('min', departureVal);
          // If arrival is before new departure, reset it
          if ($('#arrival').val() && $('#arrival').val() < departureVal) {
            $('#arrival').val('');
          }
        }
      });

      $('#arrival').on('change', function() {
        const departureVal = $('#departure').val();
        const arrivalVal = $(this).val();
        if (departureVal && arrivalVal && arrivalVal <= departureVal) {
          alert('Arrival time must be after departure time!');
          $(this).val('');
        }
      });

      // Airport country mapping (from server)
      const airportCountries = {!! json_encode(\App\Models\Airport::with('city.country')->get()->mapWithKeys(function($airport) {
        return [$airport->id => [
          'name' => $airport->name,
          'country_id' => $airport->city->country_id ?? null,
          'country_name' => $airport->city->country->name ?? 'Unknown'
        ]];
      })) !!};

      // Function to check flight type
      function updateFlightType() {
        const originId = $('#origin').val();
        const destId = $('#destination').val();
        
        if (originId && destId && airportCountries[originId] && airportCountries[destId]) {
          const originCountry = airportCountries[originId].country_id;
          const destCountry = airportCountries[destId].country_id;
          const originCountryName = airportCountries[originId].country_name;
          const destCountryName = airportCountries[destId].country_name;
          
          const indicator = $('#flight-type-indicator');
          const typeText = $('#flight-type-text');
          
          if (originCountry === destCountry) {
            // Domestic flight
            indicator.removeClass('alert-success').addClass('alert-primary').show();
            typeText.html('<span class="badge bg-primary" style="font-size: 14px; padding: 8px 15px;">Domestic Flight</span> <small class="text-muted">(Within ' + originCountryName + ')</small>');
          } else {
            // International flight
            indicator.removeClass('alert-primary').addClass('alert-success').show();
            typeText.html('<span class="badge bg-success" style="font-size: 14px; padding: 8px 15px;">International Flight</span> <small class="text-muted">(' + originCountryName + ' → ' + destCountryName + ')</small>');
          }
        } else {
          $('#flight-type-indicator').hide();
        }
      }

      // Initial detection on page load
      updateFlightType();

      // Listen to origin/destination changes
      $('#origin, #destination').on('change', function() {
        updateFlightType();
      });

      //on chanage airline select
      $('#airline').on('change', function() {
        //get airline id
        let airline_id = $(this).val();
        //if airline id is not empty
        if (airline_id != '') {
          //get planes by airline id
          // before send ajax request reset plane select
          $('#plane').html('');
          $.ajax({
            url: "{{ route('flights.getPlanesByAirline') }}",
            type: "GET",
            data: {
              airline_id: airline_id
            },
            success: function(data) {
              //if data is not empty
              if (data != '') {
                //set plane select2 options
                $('#plane').select2({
                  data: data
                });
              } else {
                $('#plane').select2({
                  data: [{
                    id: '',
                    text: "@lang('translation.flight.no_plane_found')"
                  }]
                });
              }
            }
          });
        }
      });

      $('#destination').on('change', function() {
        let destination = $(this).val();
        let origin = $('#origin').val();
        if (origin == destination) {
          swal.fire({
            text: "@lang('messages.origin_destination_same')",
            icon: "error",
            timer: 1000,
            showCancelButton: false,
            confirmButtonText: "@lang('buttons.ok')",
          }).then((result) => {
            if (result.isConfirmed) {
              $('#destination').val('').trigger('change');
            }
          });
        }
      });
    });
  </script>
@endsection
