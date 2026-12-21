@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Time Sheet</h2>
          <p>Manage, monitor and approve all employee time sheets.</p>
          <div class="breadcrumb">Dashboard / Time Sheet / Company Time Sheet</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          @if(isUserPermitted('user-time-sheet-list', 'add'))
            <a href="{{route('company_time_sheet.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
          @endif
        </div>
      </section>
      
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-clock"></i></div>
              <div>
                <h3>Total Time Sheets</h3><strong>{{ $total_count }}</strong>
                <p>All submitted time sheets</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-circle-check"></i></div>
              <div>
                <h3>Active Time Sheets</h3><strong>{{ $active_count }}</strong>
                <p>Currently active</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-red"><i class="fa-solid fa-circle-xmark"></i></div>
              <div>
                <h3>Inactive Time Sheets</h3><strong>{{ $inactive_count }}</strong>
                <p>Disabled entries</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-calendar-plus"></i></div>
              <div>
                <h3>This Month</h3><strong>{{ $new_this_month_count }}</strong>
                <p>Added this month</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="s-card table-card">
        <div class="table-head">
          <h3>All Time Sheets</h3>
          <div class="filters">
            <form method="get" action="" id="companyTimesheetFilterForm" class="filters-form">
              <input type="hidden" name="search_type" id="search_type" value="1">
              <button type="submit" class="btn" onclick="changeSearchType(2)"><i class="fa-solid fa-download"></i> CSV Download</button>
              <div class="filter-dropdown" data-dropdown>
                <button type="button" class="select"><span class="filter-text">
                  @if($search_user_id)
                    @php $selected_user = $user_list->where('id', $search_user_id)->first(); @endphp
                    @if($selected_user)
                      @if(strtolower($selected_user->title) != "other"){{ $selected_user->title }} @endif{{ $selected_user->first_name }} {{ $selected_user->middle_name }} {{ $selected_user->last_name }}
                    @else
                      All Users
                    @endif
                  @else
                    All Users
                  @endif
                </span> <i class="fa-solid fa-chevron-down chev"></i></button>
                <ul class="filter-menu">
                  <li class="active" data-value="">All Users</li>
                  @foreach($user_list as $value)
                    <li data-value="{{ $value->id }}">@if(strtolower($value->title) != "other"){{ $value->title }} @endif{{ $value->first_name }} {{ $value->middle_name }} {{ $value->last_name }}</li>
                  @endforeach
                </ul>
              </div>
              <select class="form-input hidden-select" id="search_user_id" name="search_user_id">
                <option value="">All</option>
                @foreach($user_list as $value)
                    <option value="{{$value->id}}" @if($search_user_id == $value->id) selected @endif >{{$value->title}} {{$value->first_name}} {{$value->middle_name}} {{$value->last_name}}</option>
                @endforeach
              </select>
              @include('partials.status_filter', ['formId' => 'companyTimesheetFilterForm'])
              <button type="submit" class="btn btn-primary" onclick="changeSearchType(1);">Search</button>
            </form>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search time sheets...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                    <th><input type="checkbox" onclick="completedAll();"></th>
                    <th>User Name</th>
                    <th>Project</th>
                    <th>Title</th>
                    <th>Sheet Date</th>
                    <th>Time</th>
                    <th>Is Approved</th>
                    <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                            <td>
                              <input class="checkbox" type="checkbox" name="checkbox1" id="checkbox_{{$row->id}}" value="{{$row->id}}">
                            </td>
                            <td>
                                @if(strtolower($row->user_title) != "other")
                                        {{$row->user_title}} 
                                    @endif {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                            </td>
                            <td>
                                @if($row->project_type == "Project")
                                    {{$row->project_name}}
                                @else
                                    {{$row->product_name}}
                                @endif
                            </td>
                            <td>{{$row->title}}</td>
                            <td>{{date('Y/m/d', strtotime($row->sheet_date))}}</td>
                            <td>{{$row->hours}} : {{$row->minutes}}</td>
                            <td>
                                <a href="{{route('company_time_sheet.is_approved',['id'=>$row->id])}}" onclick="return confirm('Are you sure?');" style="text-decoration:none;">
                                    @if($row->is_approved)
                                        <span class="status verified-s"><span>&#9679;</span> YES</span>
                                    @else
                                        <span class="status unverified-s"><span>&#9679;</span> NO</span>
                                    @endif
                                </a>
                            </td>
                            <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                            <td>
                                <a href="{{route('company_time_sheet.change',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                <div class="actions">
                                  @if(isUserPermitted('user-time-sheet-list', 'edit'))
                                    <a href="{{route('company_time_sheet.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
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
        
        function completedAll(){
            let ids = [];

            document.querySelectorAll('.checkbox:checked').forEach(function(el){
                ids.push(el.value);
            });

            if(ids.length === 0){
                alert("Please select at least one.");
                return;
            }

            if(confirm("Do you really want to mark selected time sheet as approved?")){
                // Redirect with IDs
                window.location.href = "{{ route('company_time_sheet.bulk_approved') }}?ids=" + ids.join(',');
            }
        }
        function changeSearchType(type){
            document.getElementById('search_type').value = type;
        }

        document.querySelectorAll('.filter-dropdown').forEach(function(drop){
            var items = drop.querySelectorAll('.filter-menu li');
            items.forEach(function(item){
                item.addEventListener('click', function(e){
                    e.stopPropagation();
                    var value = item.getAttribute('data-value');
                    var hiddenSelect = document.getElementById('search_user_id');
                    if(hiddenSelect){
                        hiddenSelect.value = value || '';
                    }
                });
            });
        });
    </script>
@endsection
