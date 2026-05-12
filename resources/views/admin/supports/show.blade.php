@extends('layouts.master')

@section('title')
  Support Request
@endsection

@section('content')
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <h4>{{ $support->subject }}</h4>
          <p class="text-muted">From: {{ $support->name ?? $support->user->name ?? 'Guest' }} - {{ $support->email }}</p>
          <div class="mt-4">
            <p>{{ $support->message }}</p>
          </div>

          <form method="POST" action="{{ route('admin.supports.toggle', $support->id) }}">
            @csrf
            <button type="submit" class="btn btn-primary">Toggle Status</button>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
