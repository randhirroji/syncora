@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
            <h2>Project Roles</h2>
            <p>Manage and assign user roles across project versions.</p>
            <div class="breadcrumb">Dashboard / Project / Roles</div>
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
            <h3>All Roles</h3>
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
        @include('partials.pagination_toolbar', ['placeholder' => 'Search roles...'])
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox"></th>
                        <th>Version Name</th>
                        <th>Role Name</th>
                        <th>User Name</th>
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
                                <td>{{$row->role_name}}</td>
                                <td>
                                    @if(strtolower($row->title) != "other")
                                        {{$row->title}} 
                                    @endif
                                    {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                                </td>
                                <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                                <td>
                                    <a href="{{route('project.roles.change',['id'=>$row->id,'project_id'=>$project_id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
                                        @if($row->status == 1)
                                            <span class="status active-s"><span>&#9679;</span> Active</span>
                                        @else
                                            <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                        @endif
                                    </a>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="javascript:void(0);" onclick='openEditModel(<?php echo json_encode($row); ?>);' class="act edit" title="Edit"><i class="fa-solid fa-pen"></i></a>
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
        <div class="modal-content app-modal" style="max-width: 480px;">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-user-shield"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modal-title">Add Role</h4>
                <p class="app-modal-subtitle">Assign a role to a user for this project</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('project.roles.save')}}" onsubmit="return formValidation();">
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
                  <label for="role_id">Roles <span class="req">*</span></label>
                  <select class="form-input" id="role_id" name="role_id">
                      <option value="">Select Role</option>
                      @foreach($role_list as $value)
                        <option value="{{$value->id}}">{{$value->role_name}}</option>
                      @endforeach
                  </select>
                </div>
                <div class="form-field">
                  <label for="user_id">Users <span class="req">*</span></label>
                  <select class="form-input" id="user_id" name="user_id">
                      <option value="">Select User</option>
                      @foreach($user_list as $value)
                        <option value="{{$value->id}}">
                            @if(strtolower($value->title) != "other")
                                {{$value->title}} 
                            @endif
                            {{$value->first_name}} {{$value->middle_name}} {{$value->last_name}}
                        </option>
                      @endforeach
                  </select>
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Role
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
            var role_id = document.getElementById('role_id').value;
            var user_id = document.getElementById('user_id').value;
            var version_id = document.getElementById('version_id').value;

            if(role_id){
                document.getElementById('role_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('role_id').classList.add('dangerBoader');
                isReturn = false;
            }

            if(user_id){
                document.getElementById('user_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('user_id').classList.add('dangerBoader');
                isReturn = false;
            }

            if(version_id){
                document.getElementById('version_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('version_id').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }
        
        function openAddModel(){
            document.getElementById('role_id').classList.remove('dangerBoader');
            document.getElementById('user_id').classList.remove('dangerBoader');
            document.getElementById('version_id').classList.remove('dangerBoader');

            document.getElementById('id').value = ""
            document.getElementById('version_id').value = default_version_id;
            document.getElementById('role_id').value = "";
            document.getElementById('user_id').value = "";

            document.getElementById('modal-title').textContent = "Add Role";
            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){
            document.getElementById('role_id').classList.remove('dangerBoader');
            document.getElementById('user_id').classList.remove('dangerBoader');
            document.getElementById('version_id').classList.remove('dangerBoader');

            document.getElementById('id').value = data.id;
            document.getElementById('version_id').value = data.version_id;
            document.getElementById('role_id').value = data.role_id;
            document.getElementById('user_id').value = data.user_id;

            document.getElementById('modal-title').textContent = "Edit Role";
            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();

        }
    </script>
@endsection
