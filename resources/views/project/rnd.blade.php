@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4 align-items-center">
            <h1 class="page-header mb-0">Project Rnd</h1>
        </div>
        <div class="row gx-5">
            <div class="col-lg-12">
                @include('project.common')
            </div>
            <div class="col-lg-12 mb-4">
                <div class="row">
                    <div class="col-sm-6">
                        <form action="" method="get">
                            <input type="hidden" name="project_id" id="s_project_id" value="{{$project_id}}">
                            <div class="row">
                                <div class="col-sm-6">
                                    <select class="form-control" id="s_version_id" name="version_id">
                                        <option value="">All</option>
                                        @foreach($version_list as $value)
                                            <option value="{{$value->id}}" @if($version_id == $value->id) selected @endif>{{$value->version_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <button type="submit" class="btn btn-success btn-sm" style="margin-top: 4px;">Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-sm-6" style="text-align: right;">
                        <button type="button" class="btn btn-primary btn-sm" onclick="openAddModel();">Add New</button>
                    </div>
                </div>
            </div>
        </div>

        @include('partials.pagination_toolbar', ['placeholder' => 'Search R&D...'])
        <table>
            <thead>
                <tr>
                    <th>Version Name</th>
                    <th>Modules Name</th>
                    <th>Title</th>
                    <th>Assign Users</th>
                    <th>Create Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                            <td>{{$row->version_name}}</td>
                            <td>{{$row->modules_name}}</td>
                            <td>{{$row->title}}</td>
                            <td>
                                @foreach($row->users as $value)
                                    @if($value->profile_image)
                                        <img style="border-radius: 15px;" width="30" height="30" src="{{asset('')}}uploads/user_images/thumbnail/{{$value->profile_image}}">
                                    @else
                                        <img style="border-radius: 15px;" width="30" height="30" src="{{asset('')}}image/avatar1.png">
                                    @endif
                                @endforeach
                                <a href="javascript:void(0);" onclick='openAssignUserModal(<?php echo json_encode($row);?>)'>
                                    <i class="material-icons" style="font-size: 20px;margin-left: 5px;margin-bottom: -4px;line-height: 15px;vertical-align: sub;">add</i>
                                </a>
                            </td>
                            <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                            <td>
                                <a href="{{route('project.rnd.change',['id'=>$row->id,'project_id'=>$project_id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="btn btn-success btn-sm">Active</span>
                                    @else
                                        <span class="btn btn-danger btn-sm">Inactive</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                <a  href="javascript:void(0);" onclick='openEditModel(<?php echo json_encode($row); ?>);' class="btn btn-primary btn-sm mr-1"><i class="material-icons">edit</i></a>
                                @if(session()->get('pmz_user_type') == 'user')
                                    <a  href="javascript:void(0);" onclick='openChangeModel(<?php echo json_encode($row); ?>);' class="btn btn-success btn-sm mr-1"><i class="material-icons">change_circle</i></a>
                                @endif
                                <a  href="javascript:void(0);" onclick='openViewModel(<?php echo json_encode($row); ?>);' class="btn btn-info btn-sm mr-1"><i class="material-icons">visibility</i></a>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
        @include('partials.pagination_footer', ['list' => $list])
        <div class="d-flex mt-10 mb-4 align-items-center"></div>
    </div>



    <div class="modal fade" id="openModal" role="dialog">
      <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
            <h4 class="modal-title" style="font-size: 20px; color:#fff;">Add Rnd</h4>
          </div>
          <form method="post" action="{{route('project.rnd.save')}}"  enctype="multipart/form-data" onsubmit="return formValidation();">
            @csrf
            <div class="modal-body">
                <input type="hidden" name="project_id" id="project_id" value="{{$project_id}}">
                <input type="hidden" name="id" id="id" value="">
                <div class="form-group">
                  <label for="version_id">Version <span class="text-danger">*</span></label>
                  <select class="form-control" id="version_id" type="text" name="version_id" onchange="changeVersion();">
                      <option value="">Select</option>
                      @foreach($version_list as $value)
                        <option value="{{$value->id}}">{{$value->version_name}}</option>
                      @endforeach
                  </select>
                </div>
                <div class="form-group">
                  <label for="module_id">Modules <span class="text-danger">*</span></label>
                  <select class="form-control" id="module_id" type="text" name="module_id">
                    <option value="">Select</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="title">Title <span class="text-danger">*</span></label>
                  <input class="form-control" id="title" type="text" name="title" />
                </div>
                <div class="form-group">
                  <label for="description">Description <span class="text-danger">*</span></label>
                  <textarea class="form-control" id="description" name="description" rows="4" ></textarea>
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

    <div class="modal fade" id="changeModel" role="dialog">
      <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
            <h4 class="modal-title" style="font-size: 20px; color:#fff;">Add Log</h4>
          </div>
          <form method="post" action="{{route('project.rnd.log')}}"  enctype="multipart/form-data" onsubmit="return formValidationComment();">
            @csrf
            <div class="modal-body">
                <input type="hidden" name="project_id" id="project_id" value="{{$project_id}}">
                <input type="hidden" name="project_rnd_id" id="project_rnd_id" value="">
                <input type="hidden" name="project_rnd_log_id" id="project_rnd_log_id">
                <div class="form-group">
                  <label for="log_title">Title <span class="text-danger">*</span></label>
                  <input class="form-control" id="log_title" type="text" name="title" />
                </div>
                <div class="form-group">
                  <label for="log_description">Description </label>
                  <textarea  class="form-control" id="log_description" rows="4" name="description"></textarea>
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

    <div class="modal fade" id="modelList" role="dialog">
      <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
            <h4 class="modal-title" style="font-size: 20px; color:#fff;">Assign Issue List</h4>
          </div>
          <div class="modal-body">
              <table class="table">
                <thead class="thead-light">
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">User Name</th>
                    <th scope="col">Title</th>
                    <th scope="col">Description</th>
                    <th scope="col">Created Date</th>
                    <!-- <th scope="col">Action</th> -->
                  </tr>
                </thead>
                <tbody id="modelList_tbody">
                  
                </tbody>
              </table>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="openAssignModalId" role="dialog">
      <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
            <h4 class="modal-title" style="font-size: 20px; color:#fff;">Assign</h4>
          </div>
          <form method="get" action="{{route('project.rnd.assign_user')}}">
            <div class="modal-body">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab_freelancer" type="button" onclick="changeMenuOfModal('employees');" role="tab" aria-controls="home" aria-selected="true">Employees</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab_employees" type="button" onclick="changeMenuOfModal('freelancer');" role="tab" aria-controls="profile" aria-selected="false">Freelancer</button>
                  </li>
                </ul>
              <input type="hidden" name="project_rnd_id" id="assign_project_rnd_id" value="">
              <div class="row" id="employees" style="display:none;">

              </div>
              <div class="row" id="freelancer" style="display:none;">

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


@endsection


@section('js_after')

    <script type="text/javascript">
        var default_version_id = "{{$default_version_id}}";

        function changeVersion(){
            var data = {};
            data.version_id = document.getElementById('version_id').value;
            data.project_id = {{$project_id}};

            $.get("{{route('common.modules_list')}}", data)
            .done(function( response ) {
              console.log(response);
              response = JSON.parse(response);
              var indexM = 1;
              var role_modal_body = `<option value="">Select</option>`;
              response.result.forEach(function(val){
                var datee = new Date(val.created_at);
                role_modal_body = role_modal_body + `<option value="`+val.id+`">
                            `+val.name+`
                        </option>`;
                  indexM = indexM+1;
              });
              document.getElementById('module_id').innerHTML = role_modal_body;
            });
        }

        function formValidation(){
            isReturn = true;
            var title = document.getElementById('title').value;

            if(title){
                document.getElementById('title').classList.remove('dangerBoader');
            }else{
                document.getElementById('title').classList.add('dangerBoader');
                isReturn = false;
            }
            var version_id = document.getElementById('version_id').value;

            if(version_id){
                document.getElementById('version_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('version_id').classList.add('dangerBoader');
                isReturn = false;
            }

            var module_id = document.getElementById('module_id').value;

            if(module_id){
                document.getElementById('module_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('module_id').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }

        function openAddModel(){
            document.getElementById('title').classList.remove('dangerBoader');
            document.getElementById('version_id').classList.remove('dangerBoader');
            document.getElementById('module_id').classList.remove('dangerBoader');
            
            document.getElementById('id').value = ""
            document.getElementById('version_id').value = default_version_id;
            document.getElementById('module_id').value = "";
            document.getElementById('title').value = "";
            document.getElementById('description').value = "";

            changeVersion();
            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){
            document.getElementById('title').classList.remove('dangerBoader');
            document.getElementById('version_id').classList.remove('dangerBoader');
            document.getElementById('module_id').classList.remove('dangerBoader');
            
            document.getElementById('id').value = data.id;
            document.getElementById('version_id').value = data.version_id;
            document.getElementById('module_id').value = data.module_id;
            document.getElementById('title').value = data.title;
            document.getElementById('description').value = data.description;

            var data1 = {};
            data1.version_id = data.version_id;
            data1.project_id = {{$project_id}};

            $.get("{{route('common.modules_list')}}", data1)
            .done(function( response ) {
              console.log(response);
              response = JSON.parse(response);
              var indexM = 1;
              var role_modal_body = `<option value="">Select</option>`;
              var selected = "";
              response.result.forEach(function(val){
                selected = (data.module_id == val.id)?'selected':'';
                role_modal_body = role_modal_body + `<option value="`+val.id+`" `+selected+`>
                            `+val.name+`
                        </option>`;
                  indexM = indexM+1;
              });
              document.getElementById('module_id').innerHTML = role_modal_body;
            });

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();

        }

        function formValidationComment() {
            isReturn = true;
            var log_title = document.getElementById('log_title').value;
            if(log_title){
                document.getElementById('log_title').classList.remove('dangerBoader');
            }else{
                document.getElementById('log_title').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }

        function openChangeModel(data){
            document.getElementById('log_title').classList.remove('dangerBoader');
            document.getElementById('project_rnd_id').value = data.id;

            document.getElementById('log_title').value = "";
            document.getElementById('log_description').value = "";
            // $('#changeModel').modal('show');
            let modal = new bootstrap.Modal(document.getElementById('changeModel'));
            modal.show();
        }

        function openViewModel(data1){
          var data = {};
          data.project_rnd_id = data1.id;
          // $('#modelList').modal('show');
            let modal = new bootstrap.Modal(document.getElementById('modelList'));
            modal.show();

          $.get("{{route('project.rnd.log_list')}}", data)
            .done(function( response ) {
              console.log(response);
              response = JSON.parse(response);
              var indexM = 1;
              var role_modal_body = ``;
              response.result.forEach(function(val){
                var user_full_name = "";

                user_full_name += (val.user_title.toLowerCase() == 'other')?'':val.user_title;
                user_full_name += (val.first_name)?' '+val.first_name:'';
                user_full_name += (val.middle_name)?' '+val.middle_name:'';
                user_full_name += (val.last_name)?' '+val.last_name:'';

                var datee = new Date(val.created_at);
                role_modal_body = role_modal_body + `<tr>
                    <th scope="row">`+indexM+`</th>
                    <td>`+user_full_name+`</td>
                    <td>`+val.title+`</td>
                    <td>`+val.description+`</td>
                    <td>`+datee.toLocaleDateString()+`</td>
                  </tr>`;
                  indexM = indexM+1;
              });
              document.getElementById('modelList_tbody').innerHTML = role_modal_body;
            });
        }

        var globalData = {
          "user_list":<?php echo json_encode($user_list); ?>,
          "freelancer_list" : <?php echo json_encode($freelancer_user); ?>,
          "baseUrl":"{{asset('')}}"
        }
        function openAssignUserModal(data) {
          document.getElementById("assign_project_rnd_id").value = data.id;
          console.log(data);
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

                user_full_name += (val.title && val.title.toLowerCase() != 'other') ? val.title : '';
                user_full_name += (val.first_name)?' '+val.first_name:'';
                user_full_name += (val.middle_name)?' '+val.middle_name:'';
                user_full_name += (val.last_name)?' '+val.last_name:'';
                
                htmlData = htmlData + `<div class="col-sm-12" style="height:50px; padding-top:14px;">
                    <div class="row">
                      <div class="col-sm-1">
                        <div><img class="" style="border-radius: 20px;" width="40" height="40" src="`+profile_image+`"></div>
                      </div>
                      <div class="col-sm-9" style="padding-left: 20px;">
                        <label for="assign_emp_`+val.id+`" style="font-size: 15px; cursor: pointer; display: block; width: 100%; margin: 0;">`+user_full_name+`</label>
                      </div>
                      <div class="col-sm-2">
                        <input type="checkbox" id="assign_emp_`+val.id+`" name="user__`+val.id+`" value="`+val.id+`" style="cursor: pointer;" `+checked+`>
                      </div>
                    </div>
                </div>`;
              });
            }else{
              htmlData = `<div class="col-sm-12 text-center text-danger" style="height:50px; padding-top:14px;">
                <span style="font-size: 15px;">No data found </span>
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
                  profile_image = globalData.baseUrl+'uploads/user_images/thumbnail/'+val.profile_image;
                }else{
                  profile_image = globalData.baseUrl+"assets/admin/images/noimage.jpg";
                }
                htmlDataFreelancer = htmlDataFreelancer + `<div class="col-sm-12" style="height:50px; padding-top:14px;">
                  <div class="col-sm-1">
                    <div><img class="img-circle avatar" width="40" height="40" src="`+profile_image+`"></div>
                  </div>
                  <div class="col-sm-9" style="padding-left: 20px;">
                    <label for="assign_freelancer_`+val.id+`" style="font-size: 15px; cursor: pointer; display: block; width: 100%; margin: 0;">`+val.name+`</label>
                  </div>
                  <div class="col-sm-2">
                    <input type="checkbox" id="assign_freelancer_`+val.id+`" name="user__`+val.id+`" value="`+val.id+`" style="cursor: pointer;" `+checked+`>
                  </div>
                </div>`;
              });
            }else{
              htmlDataFreelancer = `<div class="col-sm-12 text-center text-danger" style="height:50px; padding-top:14px;">
                <span style="font-size: 15px;">No data found </span>
              </div>`;
            }
            document.getElementById("employees").innerHTML = htmlData;
            document.getElementById("freelancer").innerHTML = htmlDataFreelancer;
            // $('#openAssignModalId').modal('show');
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
    </script>
@endsection