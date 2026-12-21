@extends('layouts.backend')


@section('css_after')
  <style>
    .table-responsive {
        width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
    }

    #datatablesSimple {
        min-width: 1200px;
        width: max-content;
        white-space: nowrap;
    }

    #datatablesSimple th,
    #datatablesSimple td {
        padding: 8px 12px;
        vertical-align: middle;
    }

    #datatablesSimple th {
        text-align: center;
    }
  </style>
@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Year Report</h2>
          <p>View yearly work allocation, time sheet logs and attendance summary.</p>
          <div class="breadcrumb">Dashboard / Reports / Year Report</div>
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
                <h3>Total Employees</h3><strong>{{ count($list) }}</strong>
                <p>Active users in report</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-briefcase"></i></div>
              <div>
                <h3>Working Days</h3><strong>{{ $total_day }}</strong>
                <p>Days in selected year</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-red"><i class="fa-solid fa-umbrella-beach"></i></div>
              <div>
                <h3>Total Holidays</h3><strong>{{ $total_holiday }}</strong>
                <p>Holidays this year</p>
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
          <h3>Yearly Report</h3>
          <div class="filters">
            <form action="" method="get" class="filters-form">
              <input type="hidden" id="financial_year_id" name="financial_year_id" value="{{$financial_year_id}}">
              <div class="filter-dropdown" data-dropdown>
                <button type="button" class="select"><span class="filter-text">
                  {{$financial_year_details->start_date}} To {{$financial_year_details->end_date}}
                </span> <i class="fa-solid fa-chevron-down chev"></i></button>
                <ul class="filter-menu">
                  @foreach($financial_year_list as $value)
                    <li data-value="{{$value->id}}" @if($financial_year_id == $value->id) class="active" @endif>
                        {{$value->start_date}} - {{$value->end_date}}
                    </li>
                  @endforeach
                </ul>
              </div>
              <button class="btn btn-primary" type="submit">Submit</button>
            </form>
          </div>
        </div>
        <div class="table-wrap table-responsive">
            <table id="datatablesSimple">
              <thead>
                <tr>
                  <th rowspan="2" style="text-align-last: center;">Name</th>
                  <th colspan="10" style="text-align-last: center;">Overall Data</th>
                  @foreach($months as $month)
                      <th colspan="6" style="text-align-last: center;">
                          {{$month['name']}}  {{$month['year']}}
                      </th>
                  @endforeach
                </tr>
                <tr>
                  <th>Work <br> Hour</th>
                  <th>Allowd <br> Leave</th>
                  <th>Leave <br> Taken</th>
                  <th>Holiday <br> Not Taken</th>
                  <th>Paid <br> Leave Hour</th>
                  <th>Balance <br> Leave</th>
                  <th>Delays</th>
                  <th>Allocation</th>
                  <th>No  <br>Allocation</th>
                  <th>TSheet  <br>Log</th>
                  @foreach($months as $month)
                      <th>T W <br>Hour</th>
                      <th>Allocation</th>
                      <th>No <br>Allocation</th>
                      <th>Leave</th>
                      <th>Delays</th>
                      <th>TSheet  <br>Log</th>
                  @endforeach
                </tr>
              </thead>
              <tbody>
                @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                          <td>{{$row->first_name}} {{$row->last_name}} <br> {{$row->email}}</td>
                          <td>{{($total_day * $total_work_hour)}}</td>
                          <td>{{$total_allocation_leave}}</td>
                          <td>{{$row->user_leave}}</td>
                          <td>{{$row->holiday_not_taken}}</td>
                          <td>-</td>
                          <td>{{$total_allocation_leave - $row->user_leave}}</td>
                          <td>-</td>
                          <td>{{$row->allocation}}</td>
                          <td>{{($total_day * $total_work_hour) - $row->allocation}}</td>
                          <td>{{$row->total_hour}} Hour @if($row->total_minute) {{$row->total_minute}} Min @endif</td>
                          @foreach($row->months as $month)
                              <td>{{$month['tw_hours'] * $total_work_hour}}</td>
                              <td>{{$month['allocation']}}</td>
                              <td>{{($month['tw_hours'] * $total_work_hour) - $month['allocation']}}</td>
                              <td>{{$month['user_leave']}}</td>
                              <td>-</td>
                              <td>{{$month['total_hour']}} Hour @if($month['total_minute']) {{$month['total_minute']}} Min @endif</td>
                          @endforeach
                        </tr>
                    @endforeach
                @endif
              </tbody>
            </table>
        </div>
      </section>

@endsection


@section('js_after')
    <script type="text/javascript">
        document.querySelectorAll('.filter-dropdown').forEach(function(drop){
            var items = drop.querySelectorAll('.filter-menu li');
            items.forEach(function(item){
                item.addEventListener('click', function(e){
                    e.stopPropagation();
                    var value = item.getAttribute('data-value');
                    console.log(value);
                    $('#financial_year_id').val(value);
                });
            });
        });

        window.addEventListener('DOMContentLoaded', event => {
            const datatablesSimple = document.getElementById('datatablesSimple');

            if (datatablesSimple) {
                new simpleDatatables.DataTable(datatablesSimple, {
                    searchable: true,
                    perPage: 10,
                    perPageSelect: [10, 25, 50, 100],
                    fixedHeight: false
                });
            }
        });
    </script>
@endsection
