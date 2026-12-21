@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Fiscal Years</h2>
          <p>Manage and configure your organization's financial year periods.</p>
          <div class="breadcrumb">Dashboard / Organization / Fiscal Years</div>
        </div>
        <div class="page-actions">
          <!-- <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button> -->
          @if(isUserPermitted('financial-year-list', 'add'))
            <a href="{{route('financial_year.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
          @endif
        </div>
      </section>
      
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-calendar-days"></i></div>
              <div>
                <h3>Total Fiscal Years</h3><strong>{{$total_count}}</strong>
                <p>All configured years</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-circle-check"></i></div>
              <div>
                <h3>Active Fiscal Years</h3><strong>{{$active_count}}</strong>
                <p>Currently active</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-circle-xmark"></i></div>
              <div>
                <h3>Inactive Fiscal Years</h3><strong>{{$total_count-$active_count}}</strong>
                <p>Completed or disabled</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-solid fa-star"></i></div>
              <div>
                <h3>Default Fiscal Year</h3><strong>{{$default_count}}</strong>
                <p>@if($default_data) {{$default_data->title}} @endif </p>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="s-card table-card">
        <div class="table-head">
          <h3>All Fiscal Years</h3>
          <div class="filters">
            @include('partials.status_filter')
            <a href="{{route('financial_year.download_csv')}}" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search fiscal years...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Title</th>
                  <th>Date</th>
                  <th>Is Default</th>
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
                          <td>{{$row->title}}</td>
                          <td>{{date('dS M, Y', strtotime($row->start_date))}} - {{date('dS M, Y', strtotime($row->end_date))}}</td>
                          <td>
                              @if($row->is_default == 1)
                                <span class="status verified-s">Yes</span>
                              @else
                                <span class="status unverified-s">No</span>
                              @endif
                          </td>
                          <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                          <td>
                              <a href="{{route('financial_year.change',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @endif
                              </a>
                          </td>
                          <td>
                            <div class="actions">
                                @if(isUserPermitted('financial-year-list', 'edit'))
                                    <a href="{{route('financial_year.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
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