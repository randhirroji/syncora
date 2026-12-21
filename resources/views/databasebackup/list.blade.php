@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Database Backup</h2>
          <p>Manage and organize all database backup.</p>
          <div class="breadcrumb">Dashboard/ Database Backup / Database Backup</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          <a href="{{route('databasebackup.now')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Backup Now</a>
        </div>
    </section>
    
    <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-briefcase"></i></div>
              <div>
                <h3>Total Database Backup</h3><strong>{{$total_count}}</strong>
                <p>All database backup</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-shield-halved"></i></div>
              <div>
                <h3>Active Database Backup</h3><strong>{{$active_count}}</strong>
                <p>@if($total_count) {{(int) ($active_count/$total_count*100)}} @else 0 @endif% active</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-red"><i class="fa-solid fa-shield-halved"></i></div>
              <div>
                <h3>Inactive Database Backup</h3><strong>{{$total_count-$active_count}}</strong>
                <p>@if($total_count) {{(int) (($total_count - $active_count)/$total_count*100)}} @else 0 @endif% inactive</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-circle-plus"></i></div>
              <div>
                <h3>Recently Added</h3><strong>{{$recently_added}}</strong>
                <p>This month</p>
              </div>
            </div>
          </div>
        </div>
    </section>
    
    <section class="s-card table-card">
        <div class="table-head">
          <h3>All Database Backup</h3>
          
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
                            <a href="{{route('databasebackup.change',['id'=>$row->id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
                                @if($row->status == 1)
                                    <span class="status active-s"><span>&#9679;</span> Active</span>
                                @else
                                    <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                @endif
                            </a>
                          </td>
                          <td>
                            <div class="actions">
                                <a href="{{route('databasebackup.delete',['id'=>$row->id])}}" onclick="return confirm('Do you really want to delete?');" class="act delete-icon"><i class="fa-solid fa-trash"></i></a>
                                <a href="{{asset('uploads/backup/')}}/{{$row->name}}" target="_blank" class="act edit"><i class="fa-solid fa-download"></i></a>
                            </div>
                          </td>
                        </tr>
                    @endforeach
                  @endif
              </tbody>
            </table>
          </div>
          @include('partials.pagination_footer', ['list' => $list])
        </div>
      </section>

@endsection


@section('js_after')
    <script type="text/javascript">
        
       


    </script>

@endsection