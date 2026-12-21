@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Tasks Management</h2>
          <p>Track, manage and monitor tasks across goals and milestones.</p>
          <div class="breadcrumb">Dashboard / Tasks Management</div>
        </div>
        <div class="page-actions">
          <!-- <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button> -->
          @if(isUserPermitted('task-list', 'add'))
            <a href="{{route('task.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
          @endif
        </div>
      </section>
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-list-check"></i></div>
              <div>
                <h3>Total Tasks</h3><strong>{{$total_count}}</strong>
                <p>+03 this week</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-circle-check"></i></div>
              <div>
                <h3>Active Tasks</h3><strong>{{$active_count}}</strong>
                <p>@if($total_count)
                     {{(int) ($active_count/$total_count*100)}}
                  @else
                    0
                  @endif% of total tasks</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-check-double"></i></div>
              <div>
                <h3>Completed Tasks</h3><strong>{{$completed_count}}</strong>
                <p>@if($total_count)
                     {{(int) ($completed_count/$total_count*100)}}
                  @else
                    0
                  @endif% of total tasks</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-solid fa-spinner"></i></div>
              <div>
                <h3>In Progress</h3><strong>{{$progress_count}}</strong>
                <p>@if($total_count)
                     {{(int) ($progress_count/$total_count*100)}}
                  @else
                    0
                  @endif% of total tasks</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="s-card table-card">
        <div class="table-head">
          <h3>All Tasks</h3>
          <div class="filters">
            <form method="get" action="{{route('task')}}" id="taskFilterForm" class="filters-form" style="display: inline-flex; align-items: center; gap: 10px;">
              <input type="hidden" name="financial_year_id" id="filter_financial_year_id" value="{{ $financial_year_id ?? '' }}">
              <div class="filter-dropdown" data-dropdown>
                @php
                  $selectedFy = isset($financial_year_list) && !empty($financial_year_id)
                      ? $financial_year_list->where('id', $financial_year_id)->first()
                      : null;
                @endphp
                <button type="button" class="select"><span class="filter-text">{{ $selectedFy ? $selectedFy->title : 'All Years' }}</span> <i
                    class="fa-solid fa-chevron-down chev"></i></button>
                <ul class="filter-menu">
                  <li class="{{ empty($financial_year_id) ? 'active' : '' }}" data-value="" onclick="filterByFinancialYear('');">All Years</li>
                  @if(isset($financial_year_list))
                    @foreach($financial_year_list as $fy)
                      <li class="{{ ($financial_year_id == $fy->id) ? 'active' : '' }}" data-value="{{$fy->id}}" onclick="filterByFinancialYear('{{$fy->id}}');">{{$fy->title}}</li>
                    @endforeach
                  @endif
                </ul>
              </div>
              @include('partials.status_filter', ['formId' => 'taskFilterForm'])
            </form>
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search tasks...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox" onclick="completedAll();"></th>
                  <th>Financial Year</th>
                  <th>Goal</th>
                  <th>Sub Goal</th>
                  <th>Task</th>
                  <th>Users</th>
                  <th>Start Date</th>
                  <th>End Date</th>
                  <th>Is Completed</th>
                  <th>Created Date</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                  @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                          <td><input type="checkbox" name="checkbox1" id="checkbox_{{$row->id}}" value="{{$row->id}}"></td>
                          <td>{{$row->financial_year_title}}</td>
                            <td>{{$row->goal_name}}</td>
                            <td>{{$row->sub_goal_name}}</td>
                            <td>{{$row->task}}</td>
                          <td>
                                @foreach($row->users as $value)
                                    @if($value->profile_image)
                                        <img class="in-table-img" src="{{asset('')}}uploads/user_images/thumbnail/{{$value->profile_image}}">
                                    @else
                                        <img class="in-table-img" src="{{asset('')}}image/avatar1.png">
                                    @endif
                                @endforeach
                                <div class="actions">
                                  <a href="javascript:void(0);" class="act add" onclick='openAssignUserModal(<?php echo json_encode($row);?>)' title="Assign User"><i class="fa-solid fa-plus"></i></a>
                                </div>
                          </td>
                          <td>{{date('dS M, Y', strtotime($row->start_date))}}</td>
                            <td>{{date('dS M, Y', strtotime($row->end_date))}}</td>
                          <td>
                                <a href="{{route('task.change_status',['id'=>$row->id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change?');">
                                    @if($row->is_completed == 1)
                                        <span class="status active-s">Yes</span>
                                    @else
                                        <span class="status unverified-s">No</span>
                                    @endif
                                </a>
                          </td>
                          <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                          <td>
                                <a href="{{route('task.change',['id'=>$row->id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @endif
                                </a>
                            </td>
                          <td>
                            <div class="actions">
                              @if(isUserPermitted('task-list', 'edit'))
                                <a href="{{route('task.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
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
                <p class="app-modal-subtitle">Select employees or freelancers for this milestone</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="get" action="{{route('task.assign_user')}}">
            <div class="app-modal-body">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab_freelancer" type="button" onclick="changeMenuOfModal('employees');" role="tab" aria-controls="home" aria-selected="true">Employees</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab_employees" type="button" onclick="changeMenuOfModal('freelancer');" role="tab" aria-controls="profile" aria-selected="false">Freelancer</button>
                  </li>
                </ul>
              <input type="hidden" name="task_id" id="task_id" value="">
              <div class="row" id="employees" style="display:none;">

              </div>
              <div class="row" id="freelancer" style="display:none;">

              </div>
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
        function filterByFinancialYear(fyId) {
            document.getElementById('filter_financial_year_id').value = fyId || '';
            document.getElementById('taskFilterForm').submit();
        }
        
        function completedAll(){
            let ids = [];

            document.querySelectorAll('.checkbox:checked').forEach(function(el){
                ids.push(el.value);
            });

            if(ids.length === 0){
                alert("Please select at least one task.");
                return;
            }

            if(confirm("Do you really want to mark selected tasks as completed?")){
                // Redirect with IDs
                window.location.href = "{{ route('task.bulk_complete') }}?ids=" + ids.join(',');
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

        var globalData = {
          "user_list":<?php echo json_encode($user_list); ?>,
          "freelancer_list" : <?php echo json_encode($freelancer_user); ?>,
          "baseUrl":"{{asset('')}}"
        }
        console.log(globalData.user_list);
        function openAssignUserModal(data) {
          document.getElementById("task_id").value = data.id;
          console.log(data);
          if(data.users){
            var users = [];
            data.users.forEach(function(val){
              users.push(val.id);
            });
            var htmlData = "";
            if(globalData.user_list.length>0){
              globalData.user_list.forEach(function(val){
                console.log(val);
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
                  profile_image = globalData.baseUrl+'uploads/user_images/thumb/'+val.profile_image;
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
            
            let modal = new bootstrap.Modal(document.getElementById('openAssignModalId'));
            modal.show();
          }else{
            alert("Something is wrong, please reload the page");
          }
        }
    </script>

@endsection