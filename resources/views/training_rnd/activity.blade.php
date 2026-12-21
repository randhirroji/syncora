@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Activity</h2>
          <p>Track and manage all user activities and completion status.</p>
          <div class="breadcrumb">Dashboard / Activity</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
        </div>
      </section>
      
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-bolt"></i></div>
              <div>
                <h3>Total Activities</h3><strong>0</strong>
                <p>All activities</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-circle-check"></i></div>
              <div>
                <h3>Completed</h3><strong>0</strong>
                <p>Finished activities</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-solid fa-clock"></i></div>
              <div>
                <h3>Pending</h3><strong>0</strong>
                <p>Yet to complete</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-calendar-plus"></i></div>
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
          <h3>All Activities</h3>
          <div class="filters">
            <div class="filter-dropdown" data-dropdown>
              <button class="select"><span class="filter-text">Type</span> <i
                  class="fa-solid fa-chevron-down chev"></i></button>
              <ul class="filter-menu">
                <li class="active">All Types</li>
                <li>Training</li>
                <li>RND</li>
                <li>Goal</li>
              </ul>
            </div>
            @include('partials.status_filter', ['options' => ['' => 'All Status', '1' => 'Completed', '0' => 'Pending']])
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search ...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Type</th>
                  <th>Name</th>
                  <th>Title</th>
                  <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                  <th>Is Completed</th>
                </tr>
              </thead>
              <tbody>
                @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                            <td><input type="checkbox"></td>
                            <td>{{$row->type}}</td>
                            <td>{{$row->type_name}}</td>
                            <td>{{$row->title}}</td>
                            <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                            <td>
                                <a href="{{route('user_activity.completed',['id'=>$row->activity_user_id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to completed?');">
                                    @if($row->is_completed == 1)
                                        <span class="status verified-s">Yes</span>
                                    @else
                                        <span class="status unverified-s">No</span>
                                    @endif
                                </a>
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
