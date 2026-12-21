@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Product Sync List</h2>
          <p>Manage, monitor and control all platform products.</p>
          <div class="breadcrumb">Dashboard / Projects / Product Sync List</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          @if(isUserPermitted('product-list', 'add'))
            <a href="{{route('product.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
          @endif
        </div>
      </section>
      
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-box"></i></div>
              <div>
                <h3>Total Products</h3><strong>{{$total_count}}</strong>
                <p>+{{$recently_added}} this month</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-circle-check"></i></div>
              <div>
                <h3>Active Products</h3><strong>{{$active_count}}</strong>
                <p>@if($total_count)
                     {{(int) ($active_count/$total_count*100)}}
                  @else
                    0
                  @endif% of total products</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-red"><i class="fa-solid fa-circle-xmark"></i></div>
              <div>
                <h3>Inactive Products</h3><strong>{{$total_count-$active_count}}</strong>
                <p>@if($total_count)
                     {{(int) (($total_count-$active_count)/$total_count*100)}}
                  @else
                    0
                  @endif% of total products</p>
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
          <h3>All Products</h3>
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
            <a href="{{route('product.data_sync')}}" class="select" onclick="return confirm('Are you sure?');"><i class="fa-solid fa-sync"></i> Data Sync</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search products...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Name</th>
                  <th>Icon</th>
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
                            <td>
                                @if($row->icon)
                                    <img class="in-table-img" src="{{asset('')}}/uploads/product/thumbnail/{{$row->icon}}">
                                @endif
                            </td>
                            <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                            <td>
                                <a href="{{route('product.change',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                <div class="actions">
                                  @if(isUserPermitted('product-list', 'edit'))
                                    <a href="{{route('product.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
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
