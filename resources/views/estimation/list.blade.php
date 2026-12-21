@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Estimation</h2>
          <p>Manage, monitor and control all estimations.</p>
          <div class="breadcrumb">Dashboard / Quotations / Estimation</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          @if(isUserPermitted('estimation-list', 'add'))
            <a href="{{route('estimation.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
          @endif
        </div>
      </section>
      
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-file-invoice-dollar"></i></div>
              <div>
                <h3>Total Estimations</h3><strong>{{ $total_count }}</strong>
                <p>All estimations</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-circle-check"></i></div>
              <div>
                <h3>Active Estimations</h3><strong>{{ $active_count }}</strong>
                <p>Currently active</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-red"><i class="fa-solid fa-circle-xmark"></i></div>
              <div>
                <h3>Inactive Estimations</h3><strong>{{ $inactive_count }}</strong>
                <p>Currently inactive</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-solid fa-calendar-plus"></i></div>
              <div>
                <h3>New This Month</h3><strong>{{ $new_this_month_count }}</strong>
                <p>Added this month</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="s-card table-card">
        <div class="table-head">
          <h3>All Estimations</h3>
          <div class="filters">
            @include('partials.status_filter')
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search ...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Name</th>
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
                          <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                          <td>
                            <a href="{{route('estimation.change',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                              @if($row->status == 1)
                                <span class="status active-s"><span>&#9679;</span> Active</span>
                              @else
                                <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                              @endif
                            </a>
                          </td>
                          <td>
                            <div class="actions">
                              @if(isUserPermitted('estimation-list', 'edit'))
                                <a href="{{route('estimation.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
                              @endif
                              <a href="{{route('estimation.view',['id'=>$row->id])}}" class="act view"><i class="fa-regular fa-eye"></i></a>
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
        
        

    </script>

@endsection
