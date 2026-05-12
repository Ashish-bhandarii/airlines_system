@extends('layouts.master')

@section('title')
  @lang('translation.add_resource', ['resource' => __('attributes.airport')])
@endsection

@section('content')
  @component('components.breadcrumb')
    @slot('li_1')
      @lang('translation.airport.airport')
    @endslot
    @slot('li_2')
      {{ route('airports.index') }}
    @endslot
    @slot('title')
      @lang('translation.add_resource', ['resource' => __('attributes.airport')])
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
          <form class="needs-validation" novalidate action="{{ route('airports.store') }}" method="POST">
            @csrf
            <div class="row">
              <div class="col-8">

                <div class="row mb-4">
                  <label for="name" class="col-sm-3 col-form-label">@lang('translation.airport.name')</label>
                  <div class="col-sm-9">
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                    <div class="valid-feedback">
                      @lang('validation.good')
                    </div>
                    <div class="invalid-feedback">
                      @lang('validation.required', ['attribute' => __('translation.airport.name')])
                    </div>
                  </div>
                </div>
                
                <div class="row mb-4">
                  <label for="city" class="col-sm-3 col-form-label">@lang('translation.airport.city')</label>
                  <div class="col-sm-9">
                    <select class="form-control select2" id="city" name="city_id" required>
                      <option value="">@lang('translation.none')</option>
                      @foreach ($cities as $key => $value)
                        <option value="{{ $key }}"  @selected($key === old('city_id'))>{{ $value }}</option>
                      @endforeach
                    </select>
                    <small class="text-muted d-block mt-2">Can't find the city? <a href="#" id="add-city-link">Add city</a></small>
                    <div class="valid-feedback">
                      @lang('validation.good')
                    </div>
                    <div class="invalid-feedback">
                      @lang('validation.required', ['attribute' => __('translation.user.citie')])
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
  <script>
    $(document).ready(function() {
      $('#add-city-link').on('click', function(e) {
        e.preventDefault();
        // show modal
        if (!$('#addCityModal').length) {
          const modal = `
          <div class="modal fade" id="addCityModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Add City</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="mb-3">
                    <label for="city_name">City Name</label>
                    <input type="text" id="city_name" class="form-control" />
                  </div>
                  <div class="mb-3">
                    <label for="country_id">Country</label>
                    <select id="country_id" class="form-control select2">
                      <option value="">Select Country</option>
                      @foreach($countries as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  <button type="button" id="saveCityBtn" class="btn btn-primary">Save City</button>
                </div>
              </div>
            </div>
          </div>`;
          $('body').append(modal);
          $('#addCityModal').modal('show');
        } else {
          $('#addCityModal').modal('show');
        }

        $(document).on('click', '#saveCityBtn', function() {
          const name = $('#city_name').val();
          const countryId = $('#country_id').val();

          if (!name || !countryId) {
            alert('Please enter a city name and select a country.');
            return;
          }

          $.ajax({
            url: "{{ route('citys.ajaxStore') }}",
            method: 'POST',
            data: {
              _token: '{{ csrf_token() }}',
              name: name,
              country_id: countryId
            },
            success: function(res) {
              // add option to select2 and select it
              const option = new Option(res.city.name, res.city.id, true, true);
              $('#city').append(option).trigger('change');
              $('#addCityModal').modal('hide');
            },
            error: function(err) {
              alert('Failed to add city: ' + (err.responseJSON?.message || 'Unknown'));
            }
          });
        });
      });
    });
  </script>
@endsection