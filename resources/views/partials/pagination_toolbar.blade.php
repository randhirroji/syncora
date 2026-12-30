@php
  $toolbarAction = $action ?? url()->current();
  $currentPerPage = $per_page ?? (int) request('per_page', 10);
  $currentSearch = $search ?? (string) request('search', '');
@endphp
<form method="get" action="{{ $toolbarAction }}" class="laravel-table-toolbar">
  @foreach(request()->except(['page', 'per_page', 'search']) as $qKey => $qVal)
    @if(is_scalar($qVal) && $qVal !== '')
      <input type="hidden" name="{{ $qKey }}" value="{{ $qVal }}">
    @elseif(is_array($qVal))
      @foreach($qVal as $subVal)
        @if(is_scalar($subVal) && $subVal !== '')
          <input type="hidden" name="{{ $qKey }}[]" value="{{ $subVal }}">
        @endif
      @endforeach
    @endif
  @endforeach
  <div class="datatable-dropdown">
    <label>
      <select name="per_page" class="datatable-selector" onchange="this.form.submit()">
        @foreach([10, 25, 50, 100] as $size)
          <option value="{{ $size }}" {{ $currentPerPage == $size ? 'selected' : '' }}>{{ $size }}</option>
        @endforeach
      </select>
      entries per page
    </label>
  </div>
  <div class="laravel-search-group">
    <input type="text" name="search" class="form-input" placeholder="{{ page_placeholder('search', $placeholder ?? 'Search...') }}" value="{{ $currentSearch }}">
    <button type="submit" class="select"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
    @if($currentSearch !== '')
      <a href="{{ url()->current() . (count(request()->except(['page', 'search'])) ? '?' . http_build_query(request()->except(['page', 'search'])) : '') }}" class="select">Reset</a>
    @endif
  </div>
</form>
