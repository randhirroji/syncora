<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project List</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />

    <style>
       
    </style>
</head>
<body>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Project Details</h2>

        <!-- <button class="btn btn-primary btn-custom">
            + Add Project
        </button> -->
    </div>

    <div class="row g-4">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <a href="{{route('client_project_details', ['id' => $project_id,'type' => 'project-details'])}}" class="nav-link @if($type =='' || $type == 'project-details') active @endif">Project Details</a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="{{route('client_project_details', ['id' => $project_id,'type' => 'time-acquired'])}}" class="nav-link @if($type == 'time-acquired') active @endif">Time Acquired</a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="{{route('client_project_details', ['id' => $project_id,'type' => 'time-taken'])}}" class="nav-link @if($type == 'time-taken') active @endif">Time Taken</a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="{{route('client_project_details', ['id' => $project_id,'type' => 'maintenance-status'])}}" class="nav-link @if($type == 'maintenance-status') active @endif">Maintenance Status</a>
            </li>
        </ul>
    </div>
    
    <div class="tab-content mt-5" id="myTabContent">
      <div class="tab-pane fade  @if($type =='' || $type == 'project-details') show active @endif" id="project-details" role="tabpanel" aria-labelledby="project-details-tab">
        <div class="row">
            <div class="col-sm-6">
                <label class="form-label" for="first_name">Project Logo</label>
                <div class="form-control">
                    &nbsp;
                    @if($project_detail->project_type == "Project")
                        @if($project_detail->project_icon)
                            <img src="{{asset('')}}uploads/project/{{$project_detail->project_icon}}"  class="circle-img1">
                        @else
                            <img class="circle-img1" src="{{asset('')}}no_image/product.jpg" alt="" />
                        @endif
                    @else
                        @if($project_detail->product_icon)
                            <img src="{{asset('')}}uploads/product/{{$project_detail->product_icon}}"  class="circle-img1">
                        @else
                            <img class="circle-img1" src="{{asset('')}}no_image/product.jpg" alt="" />
                        @endif
                    @endif
                </div>
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="valid_till">Project Name</label>
                <div class="form-control">
                    &nbsp;
                    @if($project_detail->project_type == "Project")
                        {{$project_detail->project_name}}
                    @else
                        {{$project_detail->product_name}}
                    @endif
                </div>
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="email">Target Audience</label>
                <div class="form-control">
                    &nbsp;{{$project_detail->project_target_audience}}
                </div>
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="alt_email">Client Name</label>
                <div class="form-control">
                    &nbsp;
                    @if(strtolower($project_detail->client_title) != "other")
                        {{$project_detail->client_title}} 
                    @endif
                    {{$project_detail->client_first_name}} {{$project_detail->client_middle_name}} {{$project_detail->client_last_name}}
                </div>
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="country_phonecode">Country</label>
                <div class="form-control">
                    &nbsp;
                    @foreach($launch_country as $value)
                        <span  style="
                            background-color: #e4e4e4;
                            border: 1px solid #aaa;
                            border-radius: 4px;
                            box-sizing: border-box;
                            display: inline-block;
                            position: relative;
                            max-width: 100%;
                            overflow: hidden;
                            text-overflow: ellipsis;
                            vertical-align: bottom;
                            white-space: nowrap;
                            padding-left: 2px;
                            padding-right: 5px;
                        ">{{$value->name}}</span>
                    @endforeach 
                </div>
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="contact">Start Date</label>
                <div class="form-control">
                    &nbsp;{{$project_detail->start_date}}
                </div>
            </div>
            <div class="col-sm-6">
                <label class="form-label" for="contact">Deployment Target</label>
                <div class="form-control">
                    &nbsp;

                    @foreach($deployment_target as $value)
                        <span  style="
                            background-color: #e4e4e4;
                            border: 1px solid #aaa;
                            border-radius: 4px;
                            box-sizing: border-box;
                            display: inline-block;
                            position: relative;
                            max-width: 100%;
                            overflow: hidden;
                            text-overflow: ellipsis;
                            vertical-align: bottom;
                            white-space: nowrap;
                            padding-left: 2px;
                            padding-right: 5px;
                        ">{{$value->name}}</span>
                    @endforeach 
                </div>
            </div>
            <div class="col-sm-12">
                <label class="form-label" for="contact">Brief Description</label>
                <div class="form-control">
                    &nbsp;{!!$project_detail->description!!}
                </div>
            </div>

            
            <div class="col-lg-12 mt-5">
                <!-- <button class="btn btn-primary" type="submit">Submit</button> -->
            </div>
            <div class="mb-5">
                &nbsp;
            </div>
        </div>
      </div>
      <div class="tab-pane fade  @if($type == 'time-acquired') show active @endif" id="time-acquired" role="tabpanel" aria-labelledby="time-acquired-tab">
          
        <div class="row" style="margin-top: 30px;">
            
            <table id="datatablesAsset">
                <thead>
                    <tr>
                        <th>Version Name</th>
                        <th>Module Name</th>
                        <th>Time</th>
                        <th>Create Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($time_acquired)>0)
                        @foreach ($time_acquired as $key=>$row)
                            <tr>
                                <td>{{$row->version_name}}</td>
                                <td>{{$row->modules_name}}</td>
                                <td>{{$row->time}}</td>
                                <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                                <td>
                                    @if($row->status == 1)
                                        <span class="btn btn-success btn-sm">Active</span>
                                    @else
                                        <span class="btn btn-danger btn-sm">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
      </div>
      <div class="tab-pane fade  @if($type == 'time-taken') show active @endif" id="time-taken" role="tabpanel" aria-labelledby="time-taken-tab">
          
        <div class="row" style="margin-top: 30px;">
            <table id="datatablesSimple">
                <thead>
                    <tr>
                        <th>User Name</th>
                        <th>Project</th>
                        <th>Title</th>
                        <th>Sheet Date</th>
                        <th>Time</th>
                        <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($time_taken)>0)
                        @foreach ($time_taken as $key=>$row)
                            <tr>
                                <td>
                                    @if(strtolower($row->user_title) != "other")
                                            {{$row->user_title}} 
                                        @endif {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                                </td>
                                <td>
                                    @if($row->project_type == "Project")
                                        {{$row->project_name}}
                                    @else
                                        {{$row->product_name}}
                                    @endif
                                </td>
                                <td>{{$row->title}}</td>
                                <td>{{date('Y/m/d', strtotime($row->sheet_date))}}</td>
                                <td>{{$row->hours}} : {{$row->minutes}}</td>
                                <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                                <td>
                                    @if($row->status == 1)
                                        <span class="btn btn-success btn-sm">Active</span>
                                    @else
                                        <span class="btn btn-danger btn-sm">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
      </div>
      <div class="tab-pane fade  @if($type == 'maintenance-status') show active @endif" id="maintenance-status" role="tabpanel" aria-labelledby="maintenance-status-tab">
          
        <div class="row" style="margin-top: 30px;">
            
            <table id="datatablesTechnology">
                <thead>
                    <tr>
                        <th>Technology</th>
                        <th>Rate</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($maintenance_status)>0)
                        @foreach ($maintenance_status as $key=>$row)
                            <tr>
                                <td>{{$row->name}}</td>
                                <td>{{$row->rate}}</td>
                                <td>
                                    @if($row->status == 1)
                                        <span class="btn btn-success btn-sm">Active</span>
                                    @else
                                        <span class="btn btn-danger btn-sm">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
      </div>
    </div>
</div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script type="text/javascript">
            
        </script>
        <script type="text/javascript">
            window.addEventListener('DOMContentLoaded', event => {

                const datatablesTechnology = document.getElementById('datatablesTechnology');
                if (datatablesTechnology) {
                    new simpleDatatables.DataTable(datatablesTechnology);
                }

                const datatablesSimple = document.getElementById('datatablesSimple');
                if (datatablesSimple) {
                    new simpleDatatables.DataTable(datatablesSimple);
                }

                const datatablesAsset = document.getElementById('datatablesAsset');
                if (datatablesAsset) {
                    new simpleDatatables.DataTable(datatablesAsset);
                }
            });
        </script>
</body>
</html>