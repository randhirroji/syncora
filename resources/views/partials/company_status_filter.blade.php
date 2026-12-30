@php
  $filterAction = $action ?? url()->current();
  $targetFormId = $formId ?? 'companyStatusFilterForm';
@endphp
<form method="get" action="{{ $filterAction }}" id="{{ $targetFormId }}" class="filters-form" style="display: inline-flex; align-items: center; gap: 10px;">
  @foreach(request()->except(['page', 'company_id', 'status']) as $qKey => $qVal)
    @if(is_scalar($qVal) && $qVal !== '')
      <input type="hidden" name="{{ $qKey }}" value="{{ $qVal }}">
    @endif
  @endforeach
  @include('partials.status_filter', [
    'formId' => $targetFormId,
    'name' => 'company_id',
    'defaultLabel' => 'All Companies',
    'selected' => $company_id ?? '',
    'options' => $company_options ?? ['' => 'All Companies'],
  ])
  @include('partials.status_filter', ['formId' => $targetFormId])
</form>
