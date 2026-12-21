@extends('layouts.backend')


@section('css_after')
    <style>
    .chat-body {
      background: #f8f9fa;
    }

    .chat-msg {
      max-width: 70%;
      padding: 10px 14px;
      border-radius: 12px;
      font-size: 14px;
    }

    .chat-msg.received {
      background: #ffffff;
      border: 1px solid #dee2e6;
    }

    .chat-msg.sent {
      background: #0d6efd;
    }

    .list-group-item.active {
      background-color: #0d6efd;
      border-color: #0d6efd;
    }
    </style>

@endsection

@section('content')

    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4 align-items-center">
            <h1 class="page-header mb-0">View Project</h1> 
        </div>
        <div class="row gx-5">
            <div class="col-lg-12">
                
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                  <li class="nav-item" role="presentation">
                    <a href="{{route('dashboard.project', ['project_id' => $project_detail->id,'type' => 'project'])}}" class="nav-link @if($type =='' || $type == 'project') active @endif">Project</a>
                  </li>
                  <li class="nav-item" role="presentation">
                    <a href="{{route('dashboard.project', ['project_id' => $project_detail->id,'type' => 'nda'])}}" class="nav-link @if($type == 'nda') active @endif">NDA</a>
                  </li>
                  <li class="nav-item" role="presentation">
                    <a href="{{route('dashboard.project', ['project_id' => $project_detail->id,'type' => 'scope'])}}" class="nav-link @if($type == 'scope') active @endif">Scope</a>
                  </li>
                  <li class="nav-item" role="presentation">
                    <a href="{{route('dashboard.project', ['project_id' => $project_detail->id,'type' => 'modules'])}}" class="nav-link @if($type == 'modules') active @endif">Modules</a>
                  </li>
                  <li class="nav-item" role="presentation">
                    <a href="{{route('dashboard.project', ['project_id' => $project_detail->id,'type' => 'faq'])}}" class="nav-link @if($type == 'faq') active @endif">Faq</a>
                  </li>
                </ul>

                <div class="tab-content" id="myTabContent">
                  <div class="tab-pane fade @if($type =='' || $type == 'project') show active @endif" id="project" role="tabpanel" aria-labelledby="project-tab">
                    <div class="row mt-4">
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
                        
                        
                            
                        <div class="col-lg-12 mt-5 mb-5">
                            <div class="row">
                                <div class="col-sm-6">
                                    
                                </div>
                                <div class="col-sm-6" style="text-align: right;">
                                    <a href="{{route('dashboard.project', ['project_id' => $project_detail->id,'type' => 'nda'])}}" class="btn btn-primary">Next</a>
                                </div>
                            </div>
                        </div>
                        <div class="mb-5">
                            &nbsp;
                        </div>
                    </div>
                  </div>
                  <div class="tab-pane fade  @if($type == 'nda') show active @endif" id="nda" role="tabpanel" aria-labelledby="nda-tab">
                      
                        <div class="row mt-4">
                            @if($project_nda)
                                <div class="col-sm-12">
                                    <label class="form-label" for="twitter_link">NDA Name</label>
                                    <div class="form-control">
                                        &nbsp;{{$project_nda->nda_name}}
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <label class="form-label" for="description">Description</label>
                                    <div class="form-control">
                                        &nbsp;{!!$project_nda->description!!}
                                    </div>
                                </div>
                            @else
                                <div class="col-sm-12">
                                    No Nda
                                </div>

                            @endif
                            
                            <div class="col-lg-12 mt-5 mb-5">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <a href="{{route('dashboard.project', ['project_id' => $project_detail->id,'type' => 'project'])}}" class="btn btn-primary">Back</a>
                                    </div>
                                    <div class="col-sm-6" style="text-align: right;">
                                        <a href="{{route('dashboard.project', ['project_id' => $project_detail->id,'type' => 'scope'])}}" class="btn btn-primary">Next</a>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="mb-5">
                                &nbsp;
                            </div>
                        </div>
                  </div>
                  <div class="tab-pane fade @if($type == 'scope') show active @endif" id="scope" role="tabpanel" aria-labelledby="scope-tab">
                      
                        <div class="row mt-4">
                            <table id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th>Version Name</th>
                                        <th>User</th>
                                        <th>Title</th>
                                        <th>File</th>
                                        <th>Created</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(count($scope_list)>0)
                                        @foreach ($scope_list as $key=>$row)
                                            <tr>
                                                <td>{{$row->version_name}}</td>
                                                <td>{{$row->project_user_type_name}}</td>
                                                <td>{{$row->title}}</td>
                                                <td>
                                                    @if($row->file)
                                                        <a href="{{asset('')}}/uploads/scopes/{{$row->file}}" target="_blank">
                                                            Open
                                                        </a>
                                                    @endif
                                                </td>
                                                <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                                                <td>
                                                    @if($row->status == 1)
                                                        <span class="btn btn-success btn-sm">Active</span>
                                                    @else
                                                        <span class="btn btn-danger btn-sm">Inactive</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a  href="javascript:void(0);" onclick='openScopeView(<?php echo json_encode($row); ?>);' class="btn btn-primary btn-sm mr-1"><i class="material-icons">visibility</i></a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>

                            
                            <div class="col-lg-12 mt-5 mb-5">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <a href="{{route('dashboard.project', ['project_id' => $project_detail->id,'type' => 'nda'])}}" class="btn btn-primary">Back</a>
                                    </div>
                                    <div class="col-sm-6" style="text-align: right;">
                                        <a href="{{route('dashboard.project', ['project_id' => $project_detail->id,'type' => 'modules'])}}" class="btn btn-primary">Next</a>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="mb-5">
                                &nbsp;
                            </div>
                        </div>
                  </div>
                  <div class="tab-pane fade @if($type == 'modules') show active @endif" id="modules" role="tabpanel" aria-labelledby="modules-tab">
                      
                        <div class="row mt-4">
                            <table id="datatablesSimple1">
                                <thead>
                                    <tr>
                                        <th>Version Name</th>
                                        <th>Module Name</th>
                                        <th>Users</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Created</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(count($module_list)>0)
                                        @foreach ($module_list as $key=>$row)
                                            <tr>
                                                <td>{{$row->version_name}}</td>
                                                <td>{{$row->project_user_type_name}}</td>
                                                <td>{{$row->name}}</td>
                                                <td>{{date('dS M, Y', strtotime($row->start_date))}}</td>
                                                <td>{{date('dS M, Y', strtotime($row->end_date))}}</td>
                                                <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                                                <td>
                                                    @if($row->status == 1)
                                                        <span class="btn btn-success btn-sm">Active</span>
                                                    @else
                                                        <span class="btn btn-danger btn-sm">Inactive</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a  href="javascript:void(0);" onclick='openModuleView(<?php echo json_encode($row); ?>);' class="btn btn-primary btn-sm mr-1"><i class="material-icons">visibility</i></a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>

                            
                            <div class="col-lg-12 mt-5 mb-5">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <a href="{{route('dashboard.project', ['project_id' => $project_detail->id,'type' => 'scope'])}}" class="btn btn-primary">Back</a>
                                    </div>
                                    <div class="col-sm-6" style="text-align: right;">
                                        <a href="{{route('dashboard.project', ['project_id' => $project_detail->id,'type' => 'faq'])}}" class="btn btn-primary">Next</a>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="mb-5">
                                &nbsp;
                            </div>
                        </div>
                  </div>
                  <div class="tab-pane fade @if($type == 'faq') show active @endif" id="faq" role="tabpanel" aria-labelledby="faq-tab">
                      
                        <div class="row mt-4">
                            <div class="col-sm-12" style="text-align: right;">
                                <button type="button" class="btn btn-primary btn-sm" onclick="openAddModel();">Add New</button>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <table id="datatablesSimple2">
                                <thead>
                                    <tr>
                                        <th>Version Name</th>
                                        <th>Question</th>
                                        <th>Answer</th>
                                        <th>Created</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(count($faq_list)>0)
                                        @foreach ($faq_list as $key=>$row)
                                            <tr>
                                                <td>{{$row->version_name}}</td>
                                                <td>{{$row->question}}</td>
                                                <td>{{$row->answer}}</td>
                                                <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                                                <td>
                                                    @if($row->status == 1)
                                                        <span class="btn btn-success btn-sm">Active</span>
                                                    @else
                                                        <span class="btn btn-danger btn-sm">Inactive</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a  href="javascript:void(0);" onclick='openFaqView(<?php echo json_encode($row); ?>);' class="btn btn-primary btn-sm mr-1"><i class="material-icons">visibility</i></a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>

                            
                            <div class="col-lg-12 mt-5 mb-5">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <a href="{{route('dashboard.project', ['project_id' => $project_detail->id,'type' => 'modules'])}}" class="btn btn-primary">Back</a>
                                    </div>
                                    <div class="col-sm-6" style="text-align: right;">
                                        <a href="{{route('dashboard.project.accept', ['id' => $project_detail->project_user_id])}}" class="btn btn-primary">Accept</a>
                                    </div>
                                </div>
                            </div>

                            
                            <div class="mb-5">
                                &nbsp;
                            </div>
                        </div>
                  </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="openModal" role="dialog">
      <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
            <h4 class="modal-title" style="font-size: 20px; color:#fff;">Add Faq</h4>
          </div>
          <form method="post" action="{{route('project.faq.save')}}" onsubmit="return formValidation();">
            @csrf
            <div class="modal-body">
                <input type="hidden" name="project_id" id="project_id" value="{{$project_id}}">
                <input type="hidden" name="id" id="id">
                <div class="form-group">
                  <label for="version_id">Version <span class="text-danger">*</span></label>
                  <select class="form-control" id="version_id" type="text" name="version_id">
                      <option value="">Select</option>
                      @foreach($version_list as $value)
                        <option value="{{$value->id}}">{{$value->version_name}}</option>
                      @endforeach
                  </select>
                </div>
                <div class="form-group">
                  <label for="question">Question  <span class="text-danger">*</span></label>
                  <input class="form-control" id="question" type="text" name="question"/>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-info">
                Save
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal" tabindex="-1" id="scope_modal">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Scope View</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row">
        
                <div class="col-lg-6">
                    <label class="form-label">Version</label>
                    <div id="modal_scope_version" class="form-control"></div>
                </div>
                <div class="col-lg-6">
                    <label class="form-label">Users</label>
                    <div id="modal_scope_users" class="form-control"></div>
                </div>
                <div class="col-lg-6">
                    <label class="form-label">Title</label>
                    <div id="modal_scope_title" class="form-control"></div>
                </div>
                <div class="col-lg-6">
                    <label class="form-label">Description</label>
                    <div id="modal_scope_description" class="form-control"></div>
                </div>
                <div class="col-lg-6">
                    <label class="form-label">File</label>
                    <div id="modal_scope_file" class="form-control"></div>
                </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <div class="modal" tabindex="-1" id="modules_modal">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Modules View</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row">
        
                <div class="col-lg-6">
                    <label class="form-label">Version</label>
                    <div id="modal_modules_version" class="form-control"></div>
                </div>
                <div class="col-lg-6">
                    <label class="form-label">Users</label>
                    <div id="modal_modules_users" class="form-control"></div>
                </div>
                <div class="col-lg-6">
                    <label class="form-label">Modules Name</label>
                    <div id="modal_modules_modules_name" class="form-control"></div>
                </div>
                <div class="col-lg-6">
                    <label class="form-label">Start Date</label>
                    <div id="modal_modules_start_date" class="form-control"></div>
                </div>
                <div class="col-lg-6">
                    <label class="form-label">End Date</label>
                    <div id="modal_modules_end_date" class="form-control"></div>
                </div>
                <div class="col-lg-6">
                    <label class="form-label">Duration</label>
                    <div id="modal_modules_duration" class="form-control"></div>
                </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <div class="modal" tabindex="-1" id="faq_modal">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Faq View</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row">
        
                <div class="col-lg-6">
                    <label class="form-label">Version</label>
                    <div id="modal_faq_version" class="form-control"></div>
                </div>
                <div class="col-lg-6">
                    <label class="form-label">Question</label>
                    <div id="modal_faq_question" class="form-control"></div>
                </div>
                <div class="col-lg-6">
                    <label class="form-label">Answer</label>
                    <div id="modal_faq_answer" class="form-control"></div>
                </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
  <script type="text/javascript">

        function openScopeView(data) {
            document.getElementById('modal_scope_version').innerHTML = (data.version_name)?data.version_name:"&nbsp;";
            document.getElementById('modal_scope_users').innerHTML = (data.project_user_type_name)?data.project_user_type_name:"&nbsp;";
            document.getElementById('modal_scope_title').innerHTML = (data.title)?data.title:"&nbsp;";
            document.getElementById('modal_scope_description').innerHTML = (data.description)?data.description:"&nbsp;";
            document.getElementById('modal_scope_file').innerHTML = (data.file)?data.file:"&nbsp;";

            let modal = new bootstrap.Modal(document.getElementById('scope_modal'));
            modal.show();
        }

        function openModuleView(data) {
            document.getElementById('modal_modules_version').innerHTML = (data.version_name)?data.version_name:"&nbsp;";
            document.getElementById('modal_modules_users').innerHTML = (data.project_user_type_name)?data.project_user_type_name:"&nbsp;";
            document.getElementById('modal_modules_modules_name').innerHTML = (data.company_name)?data.company_name:"&nbsp;";
            document.getElementById('modal_modules_start_date').innerHTML = (data.start_date)?data.start_date:"&nbsp;";
            document.getElementById('modal_modules_end_date').innerHTML = (data.end_date)?data.end_date:"&nbsp;";
            document.getElementById('modal_modules_duration').innerHTML = (data.total_hours)?data.total_hours:"&nbsp;";

            let modal = new bootstrap.Modal(document.getElementById('modules_modal'));
            modal.show();
        }

        function openFaqView(data) {
            document.getElementById('modal_faq_version').innerHTML = (data.version_name)?data.version_name:"&nbsp;";
            document.getElementById('modal_faq_question').innerHTML = (data.question)?data.question:"&nbsp;";
            document.getElementById('modal_faq_answer').innerHTML = (data.answer)?data.answer:"&nbsp;";

            let modal = new bootstrap.Modal(document.getElementById('faq_modal'));
            modal.show();
        }


        function sendMessageValidation(){
            var message = document.getElementById('message').value;

            if(message.trim()){
                document.getElementById('message').classList.remove('dangerBoader');
                return true;
            }else{
                document.getElementById('message').classList.add('dangerBoader');
                return false;
            }
        }

        var default_version_id = "{{$default_version_id}}";

        function formValidation(){
            isReturn = true;
            var version_id = document.getElementById('version_id').value;
            var question = document.getElementById('question').value;

            if(version_id){
                document.getElementById('version_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('version_id').classList.add('dangerBoader');
                isReturn = false;
            }

            if(question){
                document.getElementById('question').classList.remove('dangerBoader');
            }else{
                document.getElementById('question').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }
        
        function openAddModel(){
            document.getElementById('version_id').classList.remove('dangerBoader');
            document.getElementById('question').classList.remove('dangerBoader');

            document.getElementById('id').value = ""
            document.getElementById('version_id').value = default_version_id;
            document.getElementById('question').value = "";
            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        window.addEventListener('DOMContentLoaded', event => {
            // Simple-DataTables
            // https://github.com/fiduswriter/Simple-DataTables/wiki

            const datatablesSimple1 = document.getElementById('datatablesSimple1');
            if (datatablesSimple1) {
                new simpleDatatables.DataTable(datatablesSimple1);
            }

            const datatablesSimple2 = document.getElementById('datatablesSimple2');
            if (datatablesSimple2) {
                new simpleDatatables.DataTable(datatablesSimple2);
            }
        });
        
  </script>

@endsection