@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Month Report</h2>
          <p>View monthly work allocation, time sheet logs and attendance summary.</p>
          <div class="breadcrumb">Dashboard / Reports / Month Report</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
        </div>
      </section>
      
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-users"></i></div>
              <div>
                <h3>Total Employees</h3><strong>{{ $total_employees ?? count($list) }}</strong>
                <p>Active users in report</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-briefcase"></i></div>
              <div>
                <h3>Working Days</h3><strong>{{ $total_day }}</strong>
                <p>Days in selected month</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-red"><i class="fa-solid fa-umbrella-beach"></i></div>
              <div>
                <h3>Total Holidays</h3><strong>{{ $total_holiday }}</strong>
                <p>Holidays this month</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-calendar-xmark"></i></div>
              <div>
                <h3>Total Weekends</h3><strong>{{ $total_weekend }}</strong>
                <p>Weekend days</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="s-card table-card">
        <div class="table-head">
          <h3>Monthly Report</h3>
          <div class="filters">
            <form action="{{route('report.month')}}" method="get" class="filters-form">
              <div class="filter-dropdown" data-dropdown data-target="month">
                <button type="button" class="select"><span class="filter-text">
                  @php $monthName = date('F', mktime(0, 0, 0, (int)$month, 10)); @endphp
                  {{ $monthName }}
                </span> <i class="fa-solid fa-chevron-down chev"></i></button>
                <ul class="filter-menu">
                  @for($i=1;$i<=12;$i++)
                    <li data-value="{{$i}}" @if((int)$month == $i) class="active" @endif>{{ date('F', mktime(0, 0, 0, $i, 10)) }}</li>
                  @endfor
                </ul>
              </div>
              <select class="form-input hidden-select" id="month" name="month">
                @for($i=1;$i<=12;$i++)
                  <option value="{{$i}}" @if((int)$month == $i) selected @endif>{{$i}}</option>
                @endfor
              </select>
              @php
                $selectedFy = collect($financial_year_list ?? [])->firstWhere('id', $financial_year_id ?? null);
              @endphp
              <div class="filter-dropdown" data-dropdown data-target="financial_year_id">
                <button type="button" class="select"><span class="filter-text">
                  {{ $selectedFy ? $selectedFy->title : $year }}
                </span> <i class="fa-solid fa-chevron-down chev"></i></button>
                <ul class="filter-menu">
                  @if(!empty($financial_year_list) && count($financial_year_list) > 0)
                    @foreach($financial_year_list as $fy)
                      <li data-value="{{$fy->id}}" @if((string)($financial_year_id ?? '') === (string)$fy->id) class="active" @endif>{{ $fy->title }}</li>
                    @endforeach
                  @else
                    @for($i=2020;$i<=date('Y');$i++)
                      <li data-value="{{$i}}" @if($year == $i) class="active" @endif>{{ $i }}</li>
                    @endfor
                  @endif
                </ul>
              </div>
              <select class="form-input hidden-select" id="financial_year_id" name="{{ (!empty($financial_year_list) && count($financial_year_list) > 0) ? 'financial_year_id' : 'year' }}">
                @if(!empty($financial_year_list) && count($financial_year_list) > 0)
                  @foreach($financial_year_list as $fy)
                    <option value="{{$fy->id}}" @if((string)($financial_year_id ?? '') === (string)$fy->id) selected @endif>{{ $fy->title }}</option>
                  @endforeach
                @else
                  @for($i=2020;$i<=date('Y');$i++)
                    <option value="{{$i}}" @if($year == $i) selected @endif>{{$i}}</option>
                  @endfor
                @endif
              </select>
              <button class="btn btn-primary" type="submit">Submit</button>
            </form>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search employees...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Name</th>
                  <th>T W Hour</th>
                  <th>Allocation</th>
                  <th>No Allocation</th>
                  <th>Leave</th>
                  <th>Delays</th>
                  <th>TSheet Log</th>
                </tr>
              </thead>
              <tbody>
                @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                          <td><input type="checkbox"></td>
                          <td>{{$row->first_name}} {{$row->last_name}}</td>
                          <td>{{($total_day * 10)}}</td>
                          <td>{{$row->allocation}}</td>
                          <td>{{(($total_day * 10) - $row->allocation)}}</td>
                          <td>{{$total_holiday * 10}}</td>
                          <td>{{$row->role_name}}</td>
                          <td>{{$row->total_hour}} Hour @if($row->total_minute) {{$row->total_minute}} Min @endif</td>
                        </tr>
                    @endforeach
                @endif
              </tbody>
            </table>
        </div>
        @include('partials.pagination_footer', ['list' => $list])
      </section>

@endsection


@section('js_after')
    <script type="text/javascript">
        document.querySelectorAll('.filter-dropdown').forEach(function(drop){
            var targetId = drop.getAttribute('data-target');
            var items = drop.querySelectorAll('.filter-menu li');
            items.forEach(function(item){
                item.addEventListener('click', function(){
                    var value = item.getAttribute('data-value');
                    var hiddenSelect = targetId ? document.getElementById(targetId) : drop.nextElementSibling;
                    if(hiddenSelect){
                        hiddenSelect.value = value || '';
                    }
                });
            });
        });
    </script>
@endsection
