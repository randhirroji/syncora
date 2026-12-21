@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Hosting</h2>
          <p>Manage hosting domains, active periods and renewal dates.</p>
          <div class="breadcrumb">Dashboard / Services / Hosting</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          @if(isUserPermitted('hosting-list', 'add'))
            <a href="{{route('hosting.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
          @endif
        </div>
      </section>
      
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-server"></i></div>
              <div>
                <h3>Total Hostings</h3><strong>{{$total_count}}</strong>
                <p>Current records</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-circle-check"></i></div>
              <div>
                <h3>Active Hostings</h3><strong>{{$active_count}}</strong>
                <p>@if($total_count) {{(int) ($active_count/$total_count*100)}}  @endif% active</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-red"><i class="fa-solid fa-circle-xmark"></i></div>
              <div>
                <h3>Inactive Hostings</h3><strong>{{$total_count - $active_count}}</strong>
                <p>@if($total_count) {{(int) (($total_count - $active_count)/$total_count*100)}} @endif% inactive</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-solid fa-calendar-xmark"></i></div>
              <div>
                <h3>Expiring Soon</h3><strong>{{$recently_added}}</strong>
                <p>No urgent renewals</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="s-card table-card">
        <div class="table-head">
          <h3>Hosting</h3>
          <div class="filters">
            @include('partials.status_filter')
            <div class="filter-dropdown" data-dropdown>
              <button class="select"><span class="filter-text">Date</span> <i class="fa-solid fa-chevron-down chev"></i></button>
              <ul class="filter-menu">
                <li class="active">All Dates</li>
                <li>Start Date</li>
                <li>End Date</li>
                <li>Created Date</li>
              </ul>
            </div>
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search hostings...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Name</th>
                  <th>Description</th>
                  <th>Start Date</th>
                  <th>End Date</th>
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
                          <td>{{$row->name}}</td>
                          <td>{{$row->description}}</td>
                          <td>{{date('dS M, Y', strtotime($row->start_date))}}</td>
                          <td>{{date('dS M, Y', strtotime($row->end_date))}}</td>
                          <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                          <td>
                                <a href="{{route('hosting.change',['id'=>$row->id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @endif
                                </a>
                              
                            </td>
                          <td>
                            <div class="actions">
                              @if(isUserPermitted('hosting-list', 'edit'))
                                <a href="{{route('hosting.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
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

@endsection