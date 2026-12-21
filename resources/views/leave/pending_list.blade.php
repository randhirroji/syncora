@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')

    <section class="page-header">
        <div>
          <h2>Leave Requests</h2>
          <p>Review and manage leave requests submitted by team members.</p>
          <div class="breadcrumb">Dashboard / Team Members / Leave Requests</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          <a href="{{route('leave.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
        </div>
      </section>
      
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-calendar-xmark"></i></div>
              <div>
                <h3>Total Requests</h3><strong>{{$total_count}}</strong>
                <p>All leave requests</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-solid fa-hourglass-half"></i></div>
              <div>
                <h3>Pending</h3><strong>{{$pending_count}}</strong>
                <p>Awaiting approval</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-circle-check"></i></div>
              <div>
                <h3>Approved</h3><strong>{{$approved_count}}</strong>
                <p>
                  @if($total_count)
                     {{(int) ($approved_count/$total_count*100)}}
                  @else
                    0
                  @endif
                  % approved
                </p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-circle-xmark"></i></div>
              <div>
                <h3>Rejected</h3><strong>{{$rejected_count}}</strong>
                <p>
                  @if($total_count)
                     {{(int) ($rejected_count/$total_count*100)}}
                  @else
                    0
                  @endif
                  % rejected
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="s-card table-card">
        <div class="table-head">
          <h3>Leave Requests</h3>
          <div class="filters">
            @include('leave.partials.filters', ['actionRoute' => route('leave.pending_list'), 'showMonth' => false])
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search pending leaves...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Name</th>
                  <th>Reason</th>
                  <th>From Date</th>
                  <th>To Date</th>
                  <th>Admin Comment</th>
                  <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                  <th>Status</th>
                  @if(session()->get('pmz_user_type') == 'company')
                    <th>Action</th>
                  @endif
                </tr>
              </thead>
              <tbody>
                  @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                          <td><input type="checkbox"></td>
                          <td>
                            <div class="user-cell">
                              @php
                                $leaveUserName = collect([
                                  (strtolower($row->title ?? '') != 'other') ? $row->title : null,
                                  $row->first_name ?? null,
                                  $row->middle_name ?? null,
                                  $row->last_name ?? null,
                                ])->map(fn($part) => trim((string) $part))->filter()->implode(' ');
                              @endphp
                              <div class="mini-avatar">
                                @if(!empty($row->profile_image))
                                  <img src="{{asset('')}}uploads/user_images/thumbnail/{{$row->profile_image}}" alt="{{ $leaveUserName }}">
                                @else
                                  <img src="{{asset('')}}image/avatar1.png" alt="{{ $leaveUserName }}">
                                @endif
                              </div>
                              <div>
                                @if(strtolower($row->title) != "other")
                                    {{$row->title}} 
                                @endif
                                {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                              </div>
                            </div>
                          </td>
                          <td>{{$row->leave_reason}}</td>
                          <td>{{$row->from_date}}</td>
                          <td>{{$row->to_date}}</td>
                          <td>{{$row->accept_comment}}</td>
                          <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                          <td>
                              @if($row->status == 1)
                                    <span class="status active-s"><span>&#9679;</span> Approved</span>
                                @elseif($row->status == 2)
                                    <span class="status unverified-s"><span>&#9679;</span> In Review</span>
                                @else
                                    <span class="status inactive-s"><span>&#9679;</span> Rejected</span>
                                @endif
                              </td>
                          @if(session()->get('pmz_user_type') == 'company')
                              <td>
                                <div class="actions">
                                  <a href="{{route('leave.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
                                </div>
                              </td>
                          @endif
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
    @include('leave.partials.filters_script')
@endsection