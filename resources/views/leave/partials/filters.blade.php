@php
  $leaveTypeOptions = [
    '' => 'All Types',
    '1' => 'Full Day',
    '2' => 'Partial',
  ];
  $currentLeaveType = (string) ($leave_type ?? '');
  $leaveTypeLabel = $currentLeaveType !== '' ? ($leaveTypeOptions[$currentLeaveType] ?? 'Leave Type') : 'Leave Type';

  $monthOptions = [
    '' => 'All Months',
    '1' => 'January',
    '2' => 'February',
    '3' => 'March',
    '4' => 'April',
    '5' => 'May',
    '6' => 'June',
    '7' => 'July',
    '8' => 'August',
    '9' => 'September',
    '10' => 'October',
    '11' => 'November',
    '12' => 'December',
  ];
  $currentMonth = (string) ($month ?? '');
  $monthLabel = $currentMonth !== '' ? ($monthOptions[$currentMonth] ?? 'Month') : 'Month';
  $showMonthFilter = $showMonth ?? false;
@endphp
<form method="get" action="{{ $actionRoute }}" id="leaveListFilterForm" class="filters-form" style="display: inline-flex; align-items: center; gap: 10px;">
  <input type="hidden" name="leave_type" id="filter_leave_type" value="{{ $currentLeaveType }}">
  @if($showMonthFilter)
    <input type="hidden" name="month" id="filter_leave_month" value="{{ $currentMonth }}">
  @endif
  <div class="filter-dropdown" data-dropdown>
    <button type="button" class="select"><span class="filter-text">{{ $leaveTypeLabel }}</span> <i
        class="fa-solid fa-chevron-down chev"></i></button>
    <ul class="filter-menu">
      @foreach($leaveTypeOptions as $key => $label)
        <li class="{{ $currentLeaveType === (string)$key ? 'active' : '' }}" onclick="filterLeaveByType('{{ $key }}')">{{ $label }}</li>
      @endforeach
    </ul>
  </div>
  @if($showMonthFilter)
    <div class="filter-dropdown" data-dropdown>
      <button type="button" class="select"><span class="filter-text">{{ $monthLabel }}</span> <i
          class="fa-solid fa-chevron-down chev"></i></button>
      <ul class="filter-menu">
        @foreach($monthOptions as $key => $label)
          <li class="{{ $currentMonth === (string)$key ? 'active' : '' }}" onclick="filterLeaveByMonth('{{ $key }}')">{{ $label }}</li>
        @endforeach
      </ul>
    </div>
  @endif
</form>
