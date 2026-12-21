@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Project Related Access</h2>
          <p>Manage, monitor and control all project related access.</p>
          <div class="breadcrumb">Dashboard / Projects / Project Related Access</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          @if(isUserPermitted('user-access-list', 'add'))
            <a href="{{route('user_access.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
          @endif
        </div>
      </section>
      
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-lock"></i></div>
              <div>
                <h3>Total User Access</h3><strong>{{$total_count}}</strong>
                <p>+{{$recently_added}} this month</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-circle-check"></i></div>
              <div>
                <h3>Active Access</h3><strong>{{$active_count}}</strong>
                <p>@if($total_count)
                     {{(int) ($active_count/$total_count*100)}}
                  @else
                    0
                  @endif% of total access</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-red"><i class="fa-solid fa-circle-xmark"></i></div>
              <div>
                <h3>Inactive Access</h3><strong>{{$total_count - $active_count}}</strong>
                <p>@if($total_count)
                     {{(int) (($total_count - $active_count)/$total_count*100)}}
                  @else
                    0
                  @endif% of total access</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-plus"></i></div>
              <div>
                <h3>New This Month</h3><strong>{{$recently_added}}</strong>
                <p>+{{$recently_added}} this month</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="s-card table-card">
        <div class="table-head">
          <h3>All Project Related Access</h3>
          <div class="filters">
            @include('partials.status_filter')
            <div class="filter-dropdown" data-dropdown>
              <button class="select"><span class="filter-text">Date</span> <i
                  class="fa-solid fa-chevron-down chev"></i></button>
              <ul class="filter-menu">
                <li class="active">All Time</li>
                <li>Today</li>
                <li>This Week</li>
                <li>This Month</li>
                <li>This Year</li>
              </ul>
            </div>
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search employee or access name...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Emp Name</th>
                  <th>Name</th>
                  <th>Access Date</th>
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
                            <td>@if(strtolower($row->title) != "other")
                                    {{$row->title}} 
                                @endif {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}</td>
                            <td>{{$row->name}}</td>
                            <td>{{$row->date}}</td>
                            <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                            <td>
                                <a href="{{route('user_access.change',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                <div class="actions">
                                  @if(isUserPermitted('user-access-list', 'edit'))
                                    <a href="{{route('user_access.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
                                  @endif
                                  <a href="{{route('user_access.delete',['id'=>$row->id])}}" class="act delete-icon" onclick="javascript:return confirm('Do you really want to cancel booking?');"><i class="fa-solid fa-trash"></i></a>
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

@endsection
