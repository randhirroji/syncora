@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Posting Calendars</h2>
          <p>Manage, schedule and track all posting calendar entries.</p>
          <div class="breadcrumb">Dashboard / Marketing / Posting Calendars</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          @if(isUserPermitted('work-sector-list', 'add'))
            <a href="{{route('posting_calendars.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
          @endif
        </div>
      </section>

      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-calendar-days"></i></div>
              <div>
                <h3>Total Postings</h3><strong>{{$total_count}}</strong>
                <p>All scheduled posts</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-circle-check"></i></div>
              <div>
                <h3>Done</h3><strong>{{$done_count}}</strong>
                <p>Successfully posted</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-solid fa-clock"></i></div>
              <div>
                <h3>Pending</h3><strong>{{$pending_count}}</strong>
                <p>Awaiting to be posted</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-red"><i class="fa-solid fa-circle-xmark"></i></div>
              <div>
                <h3>Not Posted</h3><strong>{{$not_posted_count}}</strong>
                <p>Failed or skipped</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="s-card table-card">
        <div class="table-head">
          <h3>All Posting Calendars</h3>
          <form action="" method="get" id="postingCalendarFilterForm" class="filters">
              <input type="hidden" name="posting_status" id="posting_status" value="{{$posting_status}}">
              <input type="hidden" name="client_id" id="client_id" value="{{$client_id}}">
              <div class="filter-dropdown" data-dropdown>
                <button type="button" class="select"><span class="filter-text">Posting Status</span> <i
                    class="fa-solid fa-chevron-down chev"></i></button>
                <ul class="filter-menu">
                  <li class="{{('' == $posting_status)?'active':''}}" onclick="changePostingStatus('');">All Status</li>
                  <li class="{{(1 == $posting_status)?'active':''}}" onclick="changePostingStatus(1);">Posted</li>
                  <li class="{{(2 == $posting_status)?'active':''}}" onclick="changePostingStatus(2);">Idea</li>
                  <li class="{{(3 == $posting_status)?'active':''}}" onclick="changePostingStatus(3);">Draft</li>
                  <li class="{{(4 == $posting_status)?'active':''}}" onclick="changePostingStatus(4);">In Design</li>
                  <li class="{{(5 == $posting_status)?'active':''}}" onclick="changePostingStatus(5);">In Review</li>
                  <li class="{{(6 == $posting_status)?'active':''}}" onclick="changePostingStatus(6);">Approved</li>
                  <li class="{{(7 == $posting_status)?'active':''}}" onclick="changePostingStatus(7);">Scheduled</li>
                  <li class="{{(8 == $posting_status)?'active':''}}" onclick="changePostingStatus(8);">Published</li>
                </ul>
              </div>
              <div class="filter-dropdown" data-dropdown>
                <button type="button" class="select"><span class="filter-text">All Client</span> <i
                    class="fa-solid fa-chevron-down chev"></i></button>
                <ul class="filter-menu">
                  <li class="{{('' == $client_id)?'active':''}}" onclick="changeClient('');">All Client</li>
                  @foreach($client_list as $value)
                    @php
                      $clientName = (strtolower($value->title) != "other" && $value->title ? $value->title . ' ' : '') . $value->first_name . ' ' . $value->middle_name . ' ' . $value->last_name;
                    @endphp
                    <li class="{{($value->id == $client_id)?'active':''}}" onclick="changeClient({{$value->id}});">{{trim($clientName)}}</li>
                  @endforeach
                </ul>
              </div>
              @include('partials.status_filter', ['formId' => 'postingCalendarFilterForm'])
              <button href="#" class="select"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
          </form>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search posting calendars...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Posting Date</th>
                  <th>Posting</th>
                  <th>Posting Status</th>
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
                            <td>{{date('d/m/Y', strtotime($row->post_date))}}</td>
                            <td>{!!$row->post!!}</td>
                            <td>
                                @if($row->posting_status==1)
                                    <span class="status active-s"><span>&#9679;</span> Done</span>
                                @elseif($row->posting_status==2)
                                    <span class="status unverified-s"><span>&#9679;</span> Pending</span>
                                @else
                                    <span class="status inactive-s"><span>&#9679;</span> Not Posted</span>
                                @endif
                            </td>
                            <td>{{date('d/m/Y', strtotime($row->created_at))}}</td>
                            <td>
                                <a href="{{route('posting_calendars.change',['id'=>$row->id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                <div class="actions">
                                  @if(isUserPermitted('work-sector-list', 'edit'))
                                    <a href="{{route('posting_calendars.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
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
    <script type="text/javascript">

      function changeClient(client_id) {
        document.getElementById('client_id').value = client_id;
      }
      function changePostingStatus(posting_status) {
        document.getElementById('posting_status').value = posting_status;
      }

    </script>

@endsection
