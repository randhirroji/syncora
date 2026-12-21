@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Suggestions</h2>
          <p>Manage, review and track all user suggestions and feedback.</p>
          <div class="breadcrumb">Dashboard / Suggestions</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          <a href="{{route('suggestion.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
        </div>
    </section>

    <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-lightbulb"></i></div>
              <div>
                <h3>Total Suggestions</h3><strong>{{$total_count}}</strong>
                <p>All time submissions</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-circle-check"></i></div>
              <div>
                <h3>Active Suggestions</h3><strong>{{$active_count}}</strong>
                <p>Currently active</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-red"><i class="fa-solid fa-circle-xmark"></i></div>
              <div>
                <h3>Inactive Suggestions</h3><strong>{{$inactive_count}}</strong>
                <p>Currently inactive</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-clock"></i></div>
              <div>
                <h3>This Month</h3><strong>{{$this_month_count}}</strong>
                <p>Submitted this month</p>
              </div>
            </div>
          </div>
        </div>
    </section>

    <section class="s-card table-card">
        <div class="table-head">
          <h3>All Suggestions</h3>
          <div class="filters">
            @include('partials.status_filter')
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search suggestions...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  @if(session()->get('pmz_user_type') == 'super_admin')
                      <th>Company Name</th>
                      <th>User Name</th>
                  @endif
                  @if(session()->get('pmz_user_type') == 'company') <th>User Name</th> @endif
                  <th>Title</th>
                  <th>Description</th>
                  <th>Link</th>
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
                            @if(session()->get('pmz_user_type') == 'super_admin')
                                <td>
                                    @if($row->company_name)
                                        {{$row->company_name}}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($row->first_name)
                                        @if(strtolower($row->user_title) != "other")
                                            {{$row->user_title}}
                                        @endif
                                        {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                                    @else
                                        -
                                    @endif
                                </td>
                            @endif
                            @if(session()->get('pmz_user_type') == 'company')
                                <td>
                                    @if($row->first_name)
                                        @if(strtolower($row->user_title) != "other")
                                            {{$row->user_title}}
                                        @endif
                                        {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                                    @else
                                        -
                                    @endif
                                </td>
                            @endif
                            <td>{{$row->title}}</td>
                            <td>{!!$row->description!!}</td>
                            <td>
                                @if($row->link)
                                    <a href="{{$row->link}}" target="_blank" class="table-link">Open</a>
                                @endif
                            </td>
                            <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                            <td>
                                <a href="{{route('suggestion.change',['id'=>$row->id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{route('suggestion.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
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
