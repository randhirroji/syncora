@php
  $statusOptions = $options ?? ['' => 'All Status', '1' => 'Active', '0' => 'Inactive'];
  $paramName = $name ?? 'status';
  $defaultText = $defaultLabel ?? 'Status';
  $currentStatus = (string) ($selected ?? $status ?? request($paramName, ''));
  $statusLabel = ($currentStatus !== '' && isset($statusOptions[$currentStatus])) ? $statusOptions[$currentStatus] : $defaultText;
  $targetFormId = $formId ?? 'statusFilterForm';
  $inputId = $inputId ?? ('filter_' . $paramName . '_' . $targetFormId);
@endphp
@if(empty($formId))
  <form method="get" action="{{ $action ?? url()->current() }}" id="{{ $targetFormId }}" class="filters-form" style="display: inline-flex; align-items: center; gap: 10px;">
    @foreach(request()->except(['page', $paramName]) as $qKey => $qVal)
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
@endif
  <input type="hidden" name="{{ $paramName }}" id="{{ $inputId }}" value="{{ $currentStatus }}">
  <div class="filter-dropdown" data-dropdown>
    <button type="button" class="select"><span class="filter-text">{{ $statusLabel }}</span> <i
        class="fa-solid fa-chevron-down chev"></i></button>
    <ul class="filter-menu">
      @foreach($statusOptions as $optVal => $optLabel)
        <li class="{{ $currentStatus === (string)$optVal ? 'active' : '' }}" onclick="var f=document.getElementById('{{ $targetFormId }}');var i=document.getElementById('{{ $inputId }}');if(f&&i){i.value='{{ $optVal }}';f.submit();}">{{ $optLabel }}</li>
      @endforeach
    </ul>
  </div>
@if(empty($formId))
  </form>
@endif
