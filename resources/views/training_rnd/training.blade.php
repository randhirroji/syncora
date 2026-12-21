@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Training</h2>
          <p>Manage and monitor all training programs and resources.</p>
          <div class="breadcrumb">Dashboard / Training</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
        </div>
      </section>
      
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-graduation-cap"></i></div>
              <div>
                <h3>Total Trainings</h3><strong>0</strong>
                <p>All training programs</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-circle-check"></i></div>
              <div>
                <h3>Active Trainings</h3><strong>0</strong>
                <p>Currently active</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-red"><i class="fa-solid fa-circle-xmark"></i></div>
              <div>
                <h3>Inactive Trainings</h3><strong>0</strong>
                <p>Currently inactive</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-solid fa-calendar-plus"></i></div>
              <div>
                <h3>New This Month</h3><strong>0</strong>
                <p>Added this month</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="s-card table-card">
        <div class="table-head">
          <h3>All Trainings</h3>
          <div class="filters">
            <div class="filter-dropdown" data-dropdown>
              <button class="select"><span class="filter-text">Technology</span> <i
                  class="fa-solid fa-chevron-down chev"></i></button>
              <ul class="filter-menu">
                <li class="active">All Technologies</li>
                <li>PHP</li>
                <li>Laravel</li>
                <li>React</li>
                <li>Node.js</li>
                <li>Python</li>
              </ul>
            </div>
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
                  <th>Technology</th>
                  <th>Title</th>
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
                            <td>{{$row->technology_name}}</td>
                            <td>{{$row->title}}</td>
                            <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                            <td>
                                @if($row->status == 1)
                                    <span class="status active-s"><span>&#9679;</span> Active</span>
                                @else
                                    <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                  <a href="{{route('user_training.view',['id'=>$row->id])}}" class="act view"><i class="fa-regular fa-eye"></i></a>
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
