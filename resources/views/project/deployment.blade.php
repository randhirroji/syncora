@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
            <h2>Project Deployment</h2>
            <p>Manage and track all project deployments, versions and assignments.</p>
            <div class="breadcrumb">Dashboard / Project / Deployment</div>
        </div>
        <div class="page-actions">
            <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
            <button type="button" class="btn btn-primary" onclick="openAddModel();"><i class="fa-solid fa-plus"></i> Add</button>
        </div>
    </section>

    <div class="row gx-5">
        <div class="col-lg-12">
            @include('project.common')
        </div>
    </div>

    <section class="s-card table-card">
        <div class="table-head">
            <h3>All Deployments</h3>
            <div class="filters">
                <form action="" method="get" class="d-flex align-items-center gap-2">
                    <input type="hidden" name="project_id" id="s_project_id" value="{{$project_id}}">
                    <select class="form-input" id="s_version_id" name="version_id" style="width: 200px; height: 40px;">
                        <option value="">All Versions</option>
                        @foreach($version_list as $value)
                            <option value="{{$value->id}}" @if($version_id == $value->id) selected @endif>{{$value->version_name}}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary" style="height: 40px;"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
                </form>
            </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search deployments...'])
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox"></th>
                        <th>Version Name</th>
                        <th>Title</th>
                        <th>Info</th>
                        <th>Users</th>
                        <th>Create Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($list)>0)
                        @foreach ($list as $key=>$row)
                            <tr>
                                <td><input type="checkbox"></td>
                                <td>{{$row->version_name}}</td>
                                <td>{{$row->title}}</td>
                                <td>{{$row->info}}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-1">
                                        @foreach($row->users as $value)
                                            @if($value->profile_image)
                                                <img class="in-table-img" width="30" height="30" src="{{asset('')}}uploads/user_images/thumbnail/{{$value->profile_image}}">
                                            @else
                                                <img class="in-table-img" width="30" height="30" src="{{asset('')}}image/avatar1.png">
                                            @endif
                                        @endforeach
                                        <a href="javascript:void(0);" onclick='openAssignUserModal(<?php echo json_encode($row);?>)' class="act edit" title="Assign User">
                                            <i class="fa-solid fa-plus"></i>
                                        </a>
                                    </div>
                                </td>
                                <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                                <td>
                                    <a href="{{route('project.deployment.change',['id'=>$row->id,'project_id'=>$project_id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
                                        @if($row->status == 1)
                                            <span class="status active-s"><span>&#9679;</span> Active</span>
                                        @else
                                            <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                        @endif
                                    </a>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="javascript:void(0);" onclick='openEditModel(<?php echo json_encode($row); ?>);' class="act edit"><i class="fa-solid fa-pen"></i></a>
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

    <div class="modal fade" id="openModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-rocket"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modal-title">Add Deployment</h4>
                <p class="app-modal-subtitle">Create a new deployment entry</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('project.deployment.save')}}" onsubmit="return formValidation();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="project_id" id="project_id" value="{{$project_id}}">
                <input type="hidden" name="id" id="id">
                
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="version_id">Version <span class="req">*</span></label>
                  <select class="form-input" id="version_id" name="version_id">
                      <option value="">Select Version</option>
                      @foreach($version_list as $value)
                        <option value="{{$value->id}}">{{$value->version_name}}</option>
                      @endforeach
                  </select>
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="title">Title <span class="req">*</span></label>
                  <input class="form-input" id="title" type="text" name="title" placeholder="Enter deployment title"/>
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="info">Info <span class="req">*</span></label>
                  <input class="form-input" id="info" type="text" name="info" placeholder="Enter deployment info" />
                </div>
                <div class="form-field" id="assign_user_div">
                  <label for="users">Assign User <span class="req">*</span></label>
                  <select class="form-input js-example-basic-multiple" name="users[]" multiple="multiple">
                      @foreach($user_list as $value)
                        <option value="{{$value->id}}">{{$value->first_name}} {{$value->last_name}}</option>
                      @endforeach
                  </select>
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Deployment
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade" id="openAssignModalId" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal" style="max-width: 560px;">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-user-plus"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Assign Users</h4>
                <p class="app-modal-subtitle">Select employees or freelancers for this deployment</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="get" action="{{route('project.modules.assign_user')}}">
            <div class="app-modal-body" style="padding-bottom: 0;">
                <ul class="nav nav-tabs" id="myTab" role="tablist" style="margin-bottom: 16px;">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab_freelancer" type="button" onclick="changeMenuOfModal('employees');" role="tab" aria-controls="home" aria-selected="true">Employees</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab_employees" type="button" onclick="changeMenuOfModal('freelancer');" role="tab" aria-controls="profile" aria-selected="false">Freelancer</button>
                  </li>
                </ul>
              <input type="hidden" name="project_id" id="project_id" value="{{$project_id}}">
              <input type="hidden" name="project_module_id" id="project_module_id" value="">
              <div class="table-wrap" style="max-height: 300px; overflow-y: auto;">
                <div class="row" id="employees" style="display:none;"></div>
                <div class="row" id="freelancer" style="display:none;"></div>
              </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Assignment
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

@endsection


@section('js_after')

    <script type="text/javascript">
        var default_version_id = "{{$default_version_id}}";

        function formValidation(){
            isReturn = true;
            var title = document.getElementById('title').value;
            var info = document.getElementById('info').value;
            var version_id = document.getElementById('version_id').value;

            if(version_id){
                document.getElementById('version_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('version_id').classList.add('dangerBoader');
                isReturn = false;
            }

            if(title){
                document.getElementById('title').classList.remove('dangerBoader');
            }else{
                document.getElementById('title').classList.add('dangerBoader');
                isReturn = false;
            }

            if(info){
                document.getElementById('info').classList.remove('dangerBoader');
            }else{
                document.getElementById('info').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }
        

        var globalData = {
          "user_list":<?php echo json_encode($user_list); ?>,
          "freelancer_list" : <?php echo json_encode($freelancer_user); ?>,
          "baseUrl":"{{asset('')}}"
        }

        function openAssignUserModal(data) {
          document.getElementById("project_module_id").value = data.id;

          if(data.users){
            var users = [];
            data.users.forEach(function(val){
              users.push(val.id);
            });
            var htmlData = "";
            if(globalData.user_list.length>0){
              globalData.user_list.forEach(function(val){
                var checked = "";
                if(users.includes(val.id)){
                  checked = "checked";
                }
                var profile_image;
                if(val.profile_image){
                  profile_image = globalData.baseUrl+'uploads/user_images/thumbnail/'+val.profile_image;
                }else{
                  profile_image = globalData.baseUrl+"image/avatar1.png";
                }

                var user_full_name = "";
                user_full_name += (val.title && val.title.toLowerCase() == 'other')?'':val.title;
                user_full_name += (val.first_name)?' '+val.first_name:'';
                user_full_name += (val.middle_name)?' '+val.middle_name:'';
                user_full_name += (val.last_name)?' '+val.last_name:'';
                htmlData = htmlData + `<div class="col-sm-12" style="height:50px; padding-top:14px;">
                    <div class="row align-items-center">
                      <div class="col-sm-1">
                        <div><img class="in-table-img" width="40" height="40" src="`+profile_image+`"></div>
                      </div>
                      <div class="col-sm-9" style="padding-left: 20px;">
                        <label for="assign_emp_`+val.id+`" style="font-size: 14px; font-weight: 600; cursor: pointer; display: block; width: 100%; margin: 0;">`+user_full_name+`</label>
                      </div>
                      <div class="col-sm-2">
                        <input type="checkbox" id="assign_emp_`+val.id+`" name="user__`+val.id+`" value="`+val.id+`" style="cursor: pointer;" `+checked+`>
                      </div>
                    </div>
                </div>`;
              });
            }else{
              htmlData = `<div class="col-sm-12 text-center" style="height:50px; padding-top:14px;">
                <span style="font-size: 14px; color: var(--muted);">No data found</span>
              </div>`;
            }
            var htmlDataFreelancer = "";
            if(globalData.freelancer_list.length>0){
              globalData.freelancer_list.forEach(function(val){
                var checked = "";
                if(users.includes(val.id)){
                  checked = "checked";
                }

                var profile_image;
                if(val.profile_image){
                  profile_image = globalData.baseUrl+'uploads/user_images/thumb/'+val.profile_image;
                }else{
                  profile_image = globalData.baseUrl+"image/avatar1.png";
                }
                htmlDataFreelancer = htmlDataFreelancer + `<div class="col-sm-12" style="height:50px; padding-top:14px;">
                  <div class="row align-items-center">
                    <div class="col-sm-1">
                      <div><img class="in-table-img" width="40" height="40" src="`+profile_image+`"></div>
                    </div>
                    <div class="col-sm-9" style="padding-left: 20px;">
                      <label for="assign_freelancer_`+val.id+`" style="font-size: 14px; font-weight: 600; cursor: pointer; display: block; width: 100%; margin: 0;">`+val.name+`</label>
                    </div>
                    <div class="col-sm-2">
                      <input type="checkbox" id="assign_freelancer_`+val.id+`" name="user__`+val.id+`" value="`+val.id+`" style="cursor: pointer;" `+checked+`>
                    </div>
                  </div>
                </div>`;
              });
            }else{
              htmlDataFreelancer = `<div class="col-sm-12 text-center" style="height:50px; padding-top:14px;">
                <span style="font-size: 14px; color: var(--muted);">No data found</span>
              </div>`;
            }
            document.getElementById("employees").innerHTML = htmlData;
            document.getElementById("freelancer").innerHTML = htmlDataFreelancer;
            let modal = new bootstrap.Modal(document.getElementById('openAssignModalId'));
            modal.show();
          }else{
            alert("Something is wrong, please reload the page");
          }
        }



        function changeMenuOfModal(tabName){
          document.getElementById("tab_employees").classList.remove("active");
          document.getElementById("tab_freelancer").classList.remove("active");

          document.getElementById("employees").style.display = "none";
          document.getElementById("freelancer").style.display = "none";

          document.getElementById(tabName).style.display = "block";
          document.getElementById("tab_"+tabName).classList.add("active");
        }

        changeMenuOfModal("employees");

        function openAddModel(){
            document.getElementById('version_id').classList.remove('dangerBoader');
            document.getElementById('title').classList.remove('dangerBoader');
            document.getElementById('info').classList.remove('dangerBoader');
            
            document.getElementById('id').value = ""
            document.getElementById('version_id').value = default_version_id;
            document.getElementById('title').value = "";
            document.getElementById('info').value = "";
            document.getElementById('assign_user_div').style.display = "block";
            document.getElementById('modal-title').textContent = "Add Deployment";
            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){
            document.getElementById('version_id').classList.remove('dangerBoader');
            document.getElementById('title').classList.remove('dangerBoader');
            document.getElementById('info').classList.remove('dangerBoader');
            
            document.getElementById('id').value = data.id;
            document.getElementById('version_id').value = data.version_id;
            document.getElementById('title').value = data.title;
            document.getElementById('info').value = data.info;
            document.getElementById('assign_user_div').style.display = "none";
            document.getElementById('modal-title').textContent = "Edit Deployment";
            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();

        }

        $(document).ready(function() {
            $('.js-example-basic-multiple').select2({
                placeholder: "Select users",
                allowClear: true,
                width: '100%'
            });
        });
        
    </script>
@endsection