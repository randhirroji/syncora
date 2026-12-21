@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Leave</h2>
          <p>Manage, review and process all employee leave requests.</p>
          <div class="breadcrumb">Dashboard / Leave</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
        </div>
      </section>
      
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-calendar-days"></i></div>
              <div>
                <h3>Total Leaves</h3><strong>0</strong>
                <p>All leave requests</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-circle-check"></i></div>
              <div>
                <h3>Approved</h3><strong>0</strong>
                <p>Approved leaves</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-solid fa-clock"></i></div>
              <div>
                <h3>In Review</h3><strong>0</strong>
                <p>Pending requests</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-red"><i class="fa-solid fa-circle-xmark"></i></div>
              <div>
                <h3>Rejected</h3><strong>0</strong>
                <p>Rejected leaves</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="s-card table-card">
        <div class="table-head">
          <h3>All Leave Requests</h3>
          <div class="filters">
            @include('partials.status_filter', ['options' => ['' => 'All Status', '1' => 'Approved', '2' => 'In Review', '0' => 'Rejected']])
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search leaves...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Reason</th>
                  <th>From Date</th>
                  <th>To Date</th>
                  <th>Admin Comment</th>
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
                            <td>{{$row->leave_reason}}</td>
                            <td>{{$row->from_date}}</td>
                            <td>{{$row->to_date}}</td>
                            <td>{{$row->accept_comment}}</td>
                            <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                            <td>
                                @if($row->status == 1)
                                    <span class="status active-s"><span>&#9679;</span> Approved</span>
                                @elseif($row->status == 2)
                                    <span class="status open-s"><span>&#9679;</span> In Review</span>
                                @else
                                    <span class="status inactive-s"><span>&#9679;</span> Rejected</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                  @if(session()->get('pmz_user_type') == 'company')
                                      <a href="{{route('leave.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
                                  @endif
                                  @if($row->status == 2 || session()->get('pmz_user_type') == 'company')
                                      <a href="{{route('leave.delete',['id'=>$row->id])}}" class="act delete-icon" onclick="return confirm('Are you sure?');">
                                          <i class="fa-solid fa-trash"></i>
                                      </a>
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
