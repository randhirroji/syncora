@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>R&D</h2>
          <p>Manage, monitor and control all R&D projects.</p>
          <div class="breadcrumb">Dashboard / R&D</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          @if(isUserPermitted('rnd-list', 'add'))
            <a href="{{route('rnd.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
          @endif
        </div>
      </section>
      
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-flask"></i></div>
              <div>
                <h3>Total R&D</h3><strong>{{ $total_count }}</strong>
                <p>All R&D projects</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-circle-check"></i></div>
              <div>
                <h3>Active R&D</h3><strong>{{ $active_count }}</strong>
                <p>Currently active</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-red"><i class="fa-solid fa-circle-xmark"></i></div>
              <div>
                <h3>Inactive R&D</h3><strong>{{ $inactive_count }}</strong>
                <p>Currently inactive</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-solid fa-calendar-plus"></i></div>
              <div>
                <h3>New This Month</h3><strong>{{ $new_this_month_count }}</strong>
                <p>Added this month</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="s-card table-card">
        <div class="table-head">
          <h3>All R&D Projects</h3>
          <div class="filters">
            <div class="filter-dropdown" data-dropdown>
              <button class="select"><span class="filter-text">Type</span> <i
                  class="fa-solid fa-chevron-down chev"></i></button>
              <ul class="filter-menu">
                <li class="active">All Types</li>
                <li>Active</li>
                <li>Inactive</li>
              </ul>
            </div>
            @include('partials.status_filter')
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search ...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Type</th>
                  <th>Title</th>
                  <th>Assign Users</th>
                  <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                  <th>Status</th>
                  <!-- <th>Is Completed</th> -->
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                          <td><input type="checkbox"></td>
                          <td>{{$row->project_type}}</td>
                          <td>{{$row->title}}</td>
                          @php
                            $assignedUserNames = $row->users
                              ->map(function ($u) {
                                return trim(($u->first_name ?? '') . ' ' . ($u->last_name ?? ''));
                              })
                              ->filter()
                              ->implode(', ');
                          @endphp
                          <td data-export="{{ $assignedUserNames }}">
                            <div class="assign-users">
                              @foreach($row->users as $value)
                                @php
                                  $assignedUserName = trim(($value->first_name ?? '') . ' ' . ($value->last_name ?? ''));
                                @endphp
                                @if($value->profile_image)
                                  <img class="in-table-img" src="{{asset('')}}uploads/user_images/thumbnail/{{$value->profile_image}}" alt="{{ $assignedUserName }}" title="{{ $assignedUserName }}">
                                @else
                                  <img class="in-table-img" src="{{asset('')}}image/avatar1.png" alt="{{ $assignedUserName }}" title="{{ $assignedUserName }}">
                                @endif
                              @endforeach
                              <a href="javascript:void(0);" onclick='openAssignUserModal(<?php echo json_encode($row);?>)' class="act add"><i class="fa-solid fa-plus"></i></a>
                            </div>
                          </td>
                          <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                          <td>
                            <a href="{{route('rnd.change',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                              @if($row->status == 1)
                                <span class="status active-s"><span>&#9679;</span> Active</span>
                              @else
                                <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                              @endif
                            </a>
                          </td>
                          <!-- <td>
                              <a href="{{route('rnd.completed',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to completed?');">
                                  @if($row->is_completed == 1)
                                      <span class="btn btn-success btn-sm">Yes</span>
                                  @else
                                      <span class="btn btn-danger btn-sm">No</span>
                                  @endif
                              </a>
                          </td> -->
                          <td>
                            <div class="actions">
                              @if(isUserPermitted('rnd-list', 'edit'))
                                <a href="{{route('rnd.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
                              @endif
                              <a href="{{route('rnd.view',['id'=>$row->id])}}" class="act view"><i class="fa-regular fa-eye"></i></a>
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

    <div class="modal fade" id="openAssignModalId" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-user-plus"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Assign Users</h4>
                <p class="app-modal-subtitle">Select employees or freelancers to assign to this R&D project</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="get" action="{{route('rnd.assign_user')}}">
            <div class="app-modal-body">
              <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="tab_freelancer" type="button" onclick="changeMenuOfModal('employees');" role="tab" aria-controls="home" aria-selected="true">Employees</button>
                </li>
                <li class="nav-item" role="presentation">
                  <button class="nav-link" id="tab_employees" type="button" onclick="changeMenuOfModal('freelancer');" role="tab" aria-controls="profile" aria-selected="false">Freelancer</button>
                </li>
              </ul>
              <input type="hidden" name="rnd_id" id="rnd_id" value="">
              <div class="row" id="employees" style="display:none;"></div>
              <div class="row" id="freelancer" style="display:none;"></div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn-primary"><i class="fa-solid fa-check"></i> Save</button>
            </div>
          </form>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
    <script type="text/javascript">

        var globalData = {
          "user_list":<?php echo json_encode($user_list); ?>,
          "freelancer_list" : <?php echo json_encode($freelancer_user); ?>,
          "baseUrl":"{{asset('')}}"
        }
        function openAssignUserModal(data) {
          document.getElementById("rnd_id").value = data.id;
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
