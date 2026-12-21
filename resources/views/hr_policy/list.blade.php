@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>HR Policies</h2>
          <p>Manage and organize company HR policies and guidelines.</p>
          <div class="breadcrumb">Dashboard / HR Policies</div>
        </div>
        <div class="page-actions">
          <!-- <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button> -->
          @if(isUserPermitted('hr-policy-list', 'add'))
            <a href="{{route('hr_policy.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
          @endif
        </div>
      </section>
      
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-file-lines"></i></div>
              <div>
                <h3>Total Policies</h3><strong>{{$total_count}}</strong>
                <p>+{{$recently_added}} this month</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-check-circle"></i></div>
              <div>
                <h3>Active Policies</h3><strong>{{$active_count}}</strong>
                <p>@if($total_count) {{(int) ($active_count/$total_count*100)}} @else 0 @endif% of total policies</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-clock"></i></div>
              <div>
                <h3>Draft Policies</h3><strong>01</strong>
                <p>Pending review</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-solid fa-calendar-check"></i></div>
              <div>
                <h3>Updated This Month</h3><strong>{{$recently_updated}}</strong>
                <p>Recent changes</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="s-card table-card">
        <div class="table-head">
          <h3>All HR Policies</h3>
          <div class="filters">
            @include('partials.status_filter')
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search HR policies...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Title</th>
                  <th>Date</th>
                  <th>Remark</th>
                  <th>Image</th>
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
                          <td>{{$row->policy_date}}</td>
                          <td>{!!$row->remark!!}</td>
                          <td>
                              @if($row->upload_file)
                                <a href="{{asset('')}}uploads/policy/{{$row->upload_file}}" target="_blank" class="status open-s">Open</a>
                                @else

                                @endif
                          </td>
                          <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                          <td>
                              @if(session()->get('pmz_user_type') == 'company')
                                    <a href="{{route('hr_policy.change',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                        @if($row->status == 1)
                                            <span class="status active-s"><span>&#9679;</span> Active</span>
                                        @else
                                            <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                        @endif
                                    </a>
                                @else
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @endif
                                @endif
                          </td>
                          <td>
                            <div class="actions">
                                @if(isUserPermitted('hr-policy-list', 'edit'))
                                    <a href="{{route('hr_policy.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
                                @endif
                                @if(isUserPermitted('hr-policy-list', 'delete'))
                                    <a href="{{route('hr_policy.delete',['id'=>$row->id])}}" class="act delete-icon" onclick="javascript:return confirm('Do you really want to delete?');"><i class="fa-solid fa-trash"></i></a>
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