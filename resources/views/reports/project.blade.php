@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Project Report</h2>
          <p>View project-wise work allocation, time sheet logs and employee summary.</p>
          <div class="breadcrumb">Dashboard / Reports / Project Report</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
        </div>
      </section>
      
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-diagram-project"></i></div>
              <div>
                <h3>Total Projects</h3><strong>{{ $total_projects ?? count($list) }}</strong>
                <p>Active projects in report</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-clock"></i></div>
              <div>
                <h3>Total Work Hours</h3>
                <strong>
                  {{ $stat_sum_hour ?? 0 }}<span style="font-size:18px; font-weight:700;"></span>
                </strong>
                <p>Logged across all projects</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-users"></i></div>
              <div>
                <h3>Total Employees</h3>
                <strong>
                  {{ $stat_total_emp ?? 0 }}
                </strong>
                <p>Assigned to projects</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-solid fa-list-check"></i></div>
              <div>
                <h3>Reporting Period</h3><strong>{{ $financial_year_details ? ($financial_year_details->title ?: 'FY ' . $year) : 'FY ' . $year }}</strong>
                <p>{{ $start_date }} To {{ $end_date }}</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="s-card table-card">
        <div class="table-head">
          <h3>Project Report</h3>
          <div class="filters">
            <form action="{{route('report.project')}}" method="get" class="filters-form">
              <input type="hidden" id="financial_year_id" name="financial_year_id" value="{{$financial_year_id}}">
              <div class="filter-dropdown" data-dropdown>
                <button type="button" class="select"><span class="filter-text">
                  @if($financial_year_details)
                    {{$financial_year_details->start_date}} To {{$financial_year_details->end_date}}
                  @else
                    {{ $start_date }} To {{ $end_date }}
                  @endif
                </span> <i class="fa-solid fa-chevron-down chev"></i></button>
                <ul class="filter-menu">
                  @foreach(($financial_year_list ?? []) as $value)
                    <li data-value="{{$value->id}}" @if((string)$financial_year_id === (string)$value->id) class="active" @endif>
                        {{$value->start_date}} - {{$value->end_date}}
                    </li>
                  @endforeach
                </ul>
              </div>
              <button class="btn btn-primary" type="submit">Submit</button>
            </form>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search projects...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Project Name</th>
                  <th>Work Hour</th>
                  <th>Start Date</th>
                  <th>Total Emp</th>
                  <th>No Allocation</th>
                  <th>Delays</th>
                  <th>TSheet Log</th>
                </tr>
              </thead>
              <tbody>
                @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                          <td><input type="checkbox"></td>
                          <td>
                                @if($row->project_type == "Project")
                                    {{$row->project_name}}
                                @else
                                    {{$row->product_name}}
                                @endif
                            </td>
                            <td>{{$row->total_hours}}</td>
                            <td>{{$row->start_date}}</td>
                            <td>
                                <a href="javascript:void(0);" onclick='openModal(<?php echo json_encode($row); ?>);' class="table-link">
                                    {{count($row->user_list)}}
                                </a>
                            </td>
                            <td>{{$row->role_name}}</td>
                            <td>{{$row->role_name}}</td>
                            <td>{{$row->total_hour}} Hour @if($row->total_minute) {{$row->total_minute}} Min @endif</td>
                        </tr>
                    @endforeach
                @endif
              </tbody>
            </table>
        </div>
        @include('partials.pagination_footer', ['list' => $list])
      </section>

    <div class="modal fade" id="openAssignModalId" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-users"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Employee List</h4>
                <p class="app-modal-subtitle">Employees assigned to this project</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="get" action="">
            <div class="app-modal-body">
              <div class="row" id="employees"></div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Close</button>
            </div>
          </form>
        </div>
      </div>
    </div>
@endsection


@section('js_after')
    <script type="text/javascript">
        var globalData = {
          "baseUrl":"{{asset('')}}"
        }
        function openModal(result) {
            var htmlData = "";
            console.log(result);
            if(result.user_list.length>0){
              result.user_list.forEach(function(val){
                var profile_image;
                if(val.profile_image){
                  profile_image = globalData.baseUrl+'uploads/user_images/thumb/'+val.profile_image;
                }else{
                  profile_image = globalData.baseUrl+"assets/admin/images/noimage.jpg";
                }
                htmlData = htmlData + `<div class="col-sm-12" style="height:50px; padding-top:14px;">
                    <div class="row">
                      <div class="col-sm-1">
                        <div><img class="" style="border-radius: 20px;" width="40" height="40" src="`+profile_image+`"></div>
                      </div>
                      <div class="col-sm-9" style="padding-left: 20px;">
                        <span style="font-size: 15px;">`+val.first_name+` `+val.last_name+`</span>
                      </div>
                      <div class="col-sm-2">
                        
                      </div>
                    </div>
                </div>`;
              });
            }else{
              htmlData = `<div class="col-sm-12 text-center text-danger" style="height:50px; padding-top:14px;">
                <span style="font-size: 15px;">No data found </span>
              </div>`;
            }
            document.getElementById("employees").innerHTML = htmlData;
            $('#openAssignModalId').modal('show');
        }

        document.querySelectorAll('.filter-dropdown').forEach(function(drop){
            var items = drop.querySelectorAll('.filter-menu li');
            items.forEach(function(item){
                item.addEventListener('click', function(){
                    var value = item.getAttribute('data-value');
                    $('#financial_year_id').val(value || '');
                });
            });
        });
    </script>
@endsection
