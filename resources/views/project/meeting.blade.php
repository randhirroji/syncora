@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
            <h2>Project Meeting</h2>
            <p>Manage and track all project meetings, schedules and participant assignments.</p>
            <div class="breadcrumb">Dashboard / Project / Meeting</div>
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
            <h3>All Meetings</h3>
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
        @include('partials.pagination_toolbar', ['placeholder' => 'Search meetings...'])
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox"></th>
                        <th>Version Name</th>
                        <th>Name</th>
                        <th>Start Date</th>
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
                                <td>{{$row->name}}</td>
                                <td>{{$row->start_date}} {{ \Carbon\Carbon::parse($row->start_time)->format('h:i A') }}</td>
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
                                    <a href="{{route('project.meeting.change',['id'=>$row->id,'project_id'=>$project_id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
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
                <i class="fa-solid fa-calendar-check"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modal-title">Add Meeting</h4>
                <p class="app-modal-subtitle">Create a new meeting entry</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('project.meeting.save')}}" onsubmit="return formValidation();">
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
                  <label for="name">Name <span class="req">*</span></label>
                  <input class="form-input" id="name" type="text" name="name" placeholder="Enter meeting name" />
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="link">Link</label>
                  <input class="form-input" id="link" type="text" name="link" placeholder="Enter meeting link" />
                </div>
                <div class="row g-3">
                  <div class="col-md-6">
                    <div class="form-field" style="margin-bottom: 16px;">
                      <label for="start_date">Start Date <span class="req">*</span></label>
                      <div class="date-input-wrapper">
                        <i class="fa-regular fa-calendar"></i>
                        <input class="form-input" id="start_date" type="text" name="start_date" placeholder="Select date" />
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-field" style="margin-bottom: 16px;">
                      <label for="start_time">Start Time <span class="req">*</span></label>
                      <div class="time-input-wrapper">
                        <i class="fa-regular fa-clock"></i>
                        <input class="form-input" id="start_time" type="time" name="start_time" />
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-field">
                  <label for="description">Description</label>
                  <textarea class="form-input" id="description" name="description" rows="3" placeholder="Enter meeting description"></textarea>
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Meeting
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
                <p class="app-modal-subtitle">Select employees or freelancers for this meeting</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="get" action="{{route('project.meeting.assign_user')}}">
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
              <input type="hidden" name="project_meeting_id" id="project_meeting_id" value="">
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
            var version_id = document.getElementById('version_id').value;
            var name = document.getElementById('name').value;
            var start_date = document.getElementById('start_date').value;
            var start_time = document.getElementById('start_time').value;

            if(version_id){
                document.getElementById('version_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('version_id').classList.add('dangerBoader');
                isReturn = false;
            }

            if(name){
                document.getElementById('name').classList.remove('dangerBoader');
            }else{
                document.getElementById('name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(start_date){
                document.getElementById('start_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('start_date').classList.add('dangerBoader');
                isReturn = false;
            }

            if(start_time){
                document.getElementById('start_time').classList.remove('dangerBoader');
            }else{
                document.getElementById('start_time').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }
        
        function openAddModel(){
            document.getElementById('version_id').classList.remove('dangerBoader');
            document.getElementById('name').classList.remove('dangerBoader');
            document.getElementById('start_date').classList.remove('dangerBoader');
            document.getElementById('start_time').classList.remove('dangerBoader');

            document.getElementById('id').value = ""
            document.getElementById('version_id').value = default_version_id;
            document.getElementById('name').value = "";
            document.getElementById('start_date').value = "";
            document.getElementById('start_time').value = "";
            document.getElementById('link').value = "";
            document.getElementById('description').value = "";
            document.getElementById('modal-title').textContent = "Add Meeting";
            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){
            document.getElementById('version_id').classList.remove('dangerBoader');
            document.getElementById('name').classList.remove('dangerBoader');
            document.getElementById('start_date').classList.remove('dangerBoader');
            document.getElementById('start_time').classList.remove('dangerBoader');
            
            document.getElementById('id').value = data.id;
            document.getElementById('version_id').value = data.version_id;
            document.getElementById('name').value = data.name;
            document.getElementById('start_date').value = data.start_date;
            document.getElementById('start_time').value = data.start_time;
            document.getElementById('link').value = data.link;
            document.getElementById('description').value = data.description;
            document.getElementById('modal-title').textContent = "Edit Meeting";
            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();

        }

        var globalData = {
          "user_list":<?php echo json_encode($user_list); ?>,
          "freelancer_list" : <?php echo json_encode($freelancer_user); ?>,
          "baseUrl":"{{asset('')}}"
        }

        function openAssignUserModal(data) {
          document.getElementById("project_meeting_id").value = data.id;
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
                htmlData = htmlData + `<div class="col-sm-12" style="padding: 12px 0; border-bottom: 1px solid #f0f2f8;">
                    <div class="d-flex align-items-center gap-3">
                      <div class="mini-avatar">
                        <img src="`+profile_image+`">
                      </div>
                      <div class="flex-grow-1">
                        <label for="assign_emp_`+val.id+`" style="font-size: 13px; font-weight: 700; cursor: pointer; display: block; width: 100%; margin: 0;">`+user_full_name+`</label>
                      </div>
                      <div>
                        <input type="checkbox" id="assign_emp_`+val.id+`" name="user__`+val.id+`" value="`+val.id+`" style="cursor: pointer;" `+checked+`>
                      </div>
                    </div>
                </div>`;
              });
            }else{
              htmlData = `<div class="col-sm-12 text-center" style="padding: 24px 0; color: var(--muted);">
                <i class="fa-solid fa-users" style="font-size: 24px; margin-bottom: 8px; display: block;"></i>
                <span style="font-size: 13px;">No employees found</span>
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
                htmlDataFreelancer = htmlDataFreelancer + `<div class="col-sm-12" style="padding: 12px 0; border-bottom: 1px solid #f0f2f8;">
                    <div class="d-flex align-items-center gap-3">
                      <div class="mini-avatar">
                        <img src="`+profile_image+`">
                      </div>
                      <div class="flex-grow-1">
                        <label for="assign_freelancer_`+val.id+`" style="font-size: 13px; font-weight: 700; cursor: pointer; display: block; width: 100%; margin: 0;">`+val.name+`</label>
                      </div>
                      <div>
                        <input type="checkbox" id="assign_freelancer_`+val.id+`" name="user__`+val.id+`" value="`+val.id+`" style="cursor: pointer;" `+checked+`>
                      </div>
                    </div>
                </div>`;
              });
            }else{
              htmlDataFreelancer = `<div class="col-sm-12 text-center" style="padding: 24px 0; color: var(--muted);">
                <i class="fa-solid fa-user" style="font-size: 24px; margin-bottom: 8px; display: block;"></i>
                <span style="font-size: 13px;">No freelancers found</span>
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

        $('#start_date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });
    </script>
@endsection
