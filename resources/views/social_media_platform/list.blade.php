@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Social Media Platforms</h2>
          <p>Manage and organize all social media platforms available across the company.</p>
          <div class="breadcrumb">Dashboard / Organization / Social Media Platforms</div>
        </div>
        <div class="page-actions">
          <!-- <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button> -->
          @if(isUserPermitted('work-sector-list', 'add') || session()->get('pmz_user_type') == 'super_admin')
            <a href="{{route('social_media_platform.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
          @endif
        </div>
      </section>

      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-share-nodes"></i></div>
              <div>
                <h3>Total Platforms</h3><strong>{{$total_count}}</strong>
                <p>All registered platforms</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-circle-check"></i></div>
              <div>
                <h3>Active Platforms</h3><strong>{{$active_count}}</strong>
                <p>Currently in use</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-red"><i class="fa-solid fa-circle-xmark"></i></div>
              <div>
                <h3>Inactive Platforms</h3><strong>{{$inactive_count}}</strong>
                <p>Disabled platforms</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-calendar-plus"></i></div>
              <div>
                <h3>New This Month</h3><strong>{{$new_this_month}}</strong>
                <p>Added recently</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="s-card table-card">
        <div class="table-head">
          <h3>All Social Media Platforms</h3>
          <div class="filters">
            @include('partials.status_filter')
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search platforms...'])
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
                                <a href="{{route('social_media_platform.change',['id'=>$row->id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                <div class="actions">
                                  @if(session()->get('pmz_user_type') == 'super_admin')
                                    <a href="{{route('social_media_platform.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
                                  @else
                                    @if(isUserPermitted('work-sector-list', 'edit'))
                                      <a href="{{route('social_media_platform.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
                                    @endif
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



    </script>

@endsection
