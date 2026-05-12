@extends('layouts.master')

@section('title')
  Customer Support
@endsection

@section('content')
  @component('components.breadcrumb')
    @slot('li_1')
      Support
    @endslot
    @slot('li_2')
      {{ route('support.create') }}
    @endslot
    @slot('title')
      Submit a Support Request
    @endslot
  @endcomponent

  <div class="row">
    <div class="col-lg-8">
      <div class="card">
        <div class="card-body">
          @if(session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
          @endif
          <form action="{{ route('support.store') }}" method="POST">
            @csrf
            <div class="mb-3">
              <label class="form-label">Subject</label>
              <input name="subject" class="form-control" value="{{ old('subject') }}" required />
            </div>
            <div class="mb-3">
              <label class="form-label">Message</label>
              <textarea name="message" rows="8" class="form-control" required>{{ old('message') }}</textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">Email (optional)</label>
              <input name="email" class="form-control" value="{{ old('email', auth()->user()->email ?? '') }}" />
            </div>
            <div>
              <button class="btn btn-primary" type="submit">Submit Request</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
