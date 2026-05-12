@extends('layouts.master')

@section('title')
  Support Tickets
@endsection

@section('content')
  @component('components.breadcrumb')
    @slot('li_1')
      Support
    @endslot
    @slot('li_2')
      {{ route('admin.supports.index') }}
    @endslot
    @slot('title')
      Support Tickets
    @endslot
  @endcomponent

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <table id="datatable" class="table table-bordered w-100">
            <thead>
              <tr>
                <th>#</th>
                <th>Subject</th>
                <th>From</th>
                <th>Status</th>
                <th>Submitted</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
          @if(isset($recent) && $recent->count())
            <hr />
            <h5>Recent support requests</h5>
            <ul class="list-group">
              @foreach($recent as $ticket)
                <li class="list-group-item d-flex justify-content-between align-items-start">
                  <div>
                    <div><strong>#{{ $ticket->id }} — {{ $ticket->subject }}</strong></div>
                    <div class="small text-muted">From: {{ $ticket->user->name ?? $ticket->name ?? $ticket->email ?? 'Guest' }}</div>
                    <div class="mt-2">{{ \Illuminate\Support\Str::limit($ticket->message, 150) }}</div>
                  </div>
                  <div class="text-end">
                    <a href="{{ route('admin.supports.show', $ticket->id) }}" class="btn btn-sm btn-primary">View</a>
                  </div>
                </li>
              @endforeach
            </ul>
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection

@section('script')
  <script>
    $(function() {
      $('#datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.supports.index') }}",
        columns: [
          { data: 'id' },
          { data: 'subject' },
          { data: 'from' },
          { data: 'status' },
          { data: 'created_at' },
          { data: 'action' }
        ],
        columnDefs: [{ className: 'text-center', targets: [0,3,5] }]
      });
    });
  </script>
@endsection
