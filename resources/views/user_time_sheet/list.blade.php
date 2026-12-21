@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Time Sheet</h2>
          <p>Track and manage all employee time sheet entries.</p>
          <div class="breadcrumb">Dashboard / Time Sheet</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          <a href="{{route('user_time_sheet.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
        </div>
      </section>
      
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-regular fa-clock"></i></div>
              <div>
                <h3>Total Time Sheets</h3><strong>{{$total_count}}</strong>
                <p>All entries</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-circle-check"></i></div>
              <div>
                <h3>Active</h3><strong>{{$active_count}}</strong>
                <p>Currently active</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-red"><i class="fa-solid fa-circle-xmark"></i></div>
              <div>
                <h3>Inactive</h3><strong>{{$inactive_count}}</strong>
                <p>Currently inactive</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-solid fa-calendar-plus"></i></div>
              <div>
                <h3>New This Month</h3><strong>{{$new_this_month_count}}</strong>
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
            <div class="filter-dropdown" data-dropdown>
              <button class="select"><span class="filter-text">Project Type</span> <i
                  class="fa-solid fa-chevron-down chev"></i></button>
              <ul class="filter-menu">
                <li class="active">All Types</li>
                <li>Project</li>
                <li>Product</li>
              </ul>
            </div>
            @include('partials.status_filter')
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search time sheets...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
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
                            <td><input type="checkbox"></td>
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
                                @if($row->is_approved)
                                    @if($row->approved_by)
                                        @if(strtolower($row->user_title) != "other")
                                            {{$row->user_title}} 
                                        @endif {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                                    @else
                                        Company
                                    @endif
                                    
                                @else
                                    <span class="status unverified-s">Pending</span>
                                @endif
                            </td>
                            <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                            <td>
                                <a href="{{route('user_time_sheet.change',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                <div class="actions">
                                  <a href="{{route('user_time_sheet.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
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
