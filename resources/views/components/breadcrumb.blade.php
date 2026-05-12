<!-- start page title -->
<div class="row">
  <div class="col-12">
    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center">
        @php
          $previous = url()->previous();
          $current = url()->current();
        @endphp

        {{-- Show a back arrow when previous URL is not the same as current URL --}}
        @if ($previous && $previous !== $current)
          <a href="{{ $previous }}" class="btn btn-sm btn-outline-secondary me-2" aria-label="Back" title="Back">
            <i class="bx bx-arrow-back"></i>
          </a>
        @endif

        <h4 class="mb-sm-0 font-size-18">{{ $title }}</h4>
      </div>

      <div class="page-title-right">
        <ol class="breadcrumb m-0">
          <li class="breadcrumb-item"><a href="{{ $li_2 ?? 'sd' }}">{{ $li_1 }}</a></li>
          @if (isset($title))
            <li class="breadcrumb-item active">{{ $title }}</li>
          @endif
        </ol>
      </div>

    </div>
  </div>
</div>
<!-- end page title -->
