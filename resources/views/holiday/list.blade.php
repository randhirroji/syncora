@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Holidays</h2>
          <p>Manage and track all company holidays throughout the year.</p>
          <div class="breadcrumb">Dashboard / Organization / Holidays</div>
        </div>
        <div class="page-actions">
          <!-- <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button> -->
          @if(isUserPermitted('holiday-list', 'list'))
            <a href="{{route('holiday.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
          @endif
        </div>
      </section>
      
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-calendar-days"></i></div>
              <div>
                <h3>Total Holidays</h3><strong>{{$total_count}}</strong>
                <p>This financial year</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-calendar-plus"></i></div>
              <div>
                <h3>Upcoming Holidays</h3><strong>{{$upcoming_count}}</strong>
                <!-- <p>Next 30 days</p> -->
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-calendar-check"></i></div>
              <div>
                <h3>Past Holidays</h3><strong>{{$past_count}}</strong>
                <p>Already occurred</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-solid fa-calendar"></i></div>
              <div>
                <h3>This Month</h3><strong>{{$month_count}}</strong>
                <p>Current month</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="s-card table-card">
        <div class="table-head">
          <h3>All Holidays</h3>
          <div class="filters">
            <form method="get" action="{{route('holiday')}}" id="holidayFilterForm" class="filters-form" style="display: inline-flex; align-items: center; gap: 10px;">
              <input type="hidden" name="financial_year_id" id="filter_financial_year_id" value="{{ $financial_year_id ?? '' }}">
              <div class="filter-dropdown" data-dropdown>
                @php
                  $selectedFy = isset($financial_year_list) && !empty($financial_year_id)
                      ? $financial_year_list->where('id', $financial_year_id)->first()
                      : null;
                @endphp
                <button type="button" class="select"><span class="filter-text">{{ $selectedFy ? $selectedFy->title : 'All Years' }}</span> <i
                    class="fa-solid fa-chevron-down chev"></i></button>
                <ul class="filter-menu">
                  <li class="{{ empty($financial_year_id) ? 'active' : '' }}" data-value="" onclick="filterByFinancialYear('');">All Years</li>
                  @if(isset($financial_year_list))
                    @foreach($financial_year_list as $fy)
                      <li class="{{ ($financial_year_id == $fy->id) ? 'active' : '' }}" data-value="{{$fy->id}}" onclick="filterByFinancialYear('{{$fy->id}}');">{{$fy->title}}</li>
                    @endforeach
                  @endif
                </ul>
              </div>
              @include('partials.status_filter', ['formId' => 'holidayFilterForm'])
            </form>
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search holidays...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Financial Year</th>
                  <th>Master Holiday</th>
                  <th>From Date</th>
                  <th>To Date</th>
                  <th>No of Holidays</th>
                  <th>Image</th>
                  <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                  @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                          <td><input type="checkbox"></td>
                          <td>{{$row->financial_year_title}}</td>
                          <td>{{$row->holiday_master_name}}</td>
                          <td>{{$row->t_start}}</td>
                          <td>{{$row->t_end}}</td>
                          <td>{{ \Carbon\Carbon::parse($row->t_end)->diffInDays(\Carbon\Carbon::parse($row->t_start)) + 1 }}</td>
                          <td>
                              @if($row->holiday_image)
                                    <img src="{{asset('')}}uploads/holiday_image/{{$row->holiday_image}}" class="in-table-img">
                                @else
                                    <img src="{{asset('')}}image/holiday_default.png" class="in-table-img">
                                @endif
                          </td>
                          <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                          <td>
                              @if(session()->get('pmz_user_type') == 'company')
                                    <a href="{{route('holiday.change',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                        @if($row->status == 1)
                                            <span class="status active-s"><span>&#9679;</span> Active</span>
                                        @else
                                            <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                        @endif
                                    </a>
                                @else
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @endif
                                @endif
                          </td>
                          <td>
                            <div class="actions">
                              @if(isUserPermitted('holiday-list', 'edit'))
                                <a href="{{route('holiday.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
                              @endif
                              
                              @if(isUserPermitted('holiday-list', 'delete'))
                                <a href="{{route('holiday.delete',['id'=>$row->id])}}" class="act delete-icon" onclick="javascript:return confirm('Do you really want to cancel booking?');"><i class="fa-solid fa-trash"></i></a>
                              @endif
                            </div>
                          </td>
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
        function filterByFinancialYear(fyId) {
            document.getElementById('filter_financial_year_id').value = fyId || '';
            document.getElementById('holidayFilterForm').submit();
        }
    </script>
@endsection