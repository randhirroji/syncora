@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Project Users</h2>
          <p>Manage and track all users assigned to this project.</p>
          <div class="breadcrumb">Dashboard / Projects / Users</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          <button type="button" class="btn btn-primary" onclick="openAddModel();"><i class="fa-solid fa-plus"></i> Add</button>
        </div>
    </section>

    @include('project.common')

    <section class="s-card table-card">
        <div class="table-head">
          <h3>All Users</h3>
          <div class="filters">
            @include('partials.status_filter')
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search users...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Version Name</th>
                  <th>Name</th>
                  <th>Deployment Target</th>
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
                            <td>{{$row->deployment_target_name}}</td>
                            <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                            <td>
                                <a href="{{route('project.user.change',['id'=>$row->id,'project_id'=>$project_id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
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
                <i class="fa-solid fa-user-plus"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modalTitle">Add User</h4>
                <p class="app-modal-subtitle">Assign a new user to this project</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('project.user.save')}}" onsubmit="return formValidation();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="project_id" id="project_id" value="{{$project_id}}">
                <input type="hidden" name="nda_id" id="nda_id">
                <div class="row g-3">
                    <div class="col-md-12">
                        <div class="form-field">
                            <label for="version_id">Version <span class="req">*</span></label>
                            <select class="form-input" id="version_id" name="version_id">
                                <option value="">Select version</option>
                                @foreach($version_list as $value)
                                  <option value="{{$value->id}}">{{$value->version_name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-field">
                            <label for="nda_name">Name <span class="req">*</span></label>
                            <input class="form-input" id="nda_name" type="text" name="nda_name" placeholder="Enter user name" />
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-field">
                            <label for="deploymant_target_id">Deployment Target <span class="req">*</span></label>
                            <select class="form-input" id="deploymant_target_id" name="deploymant_target_id">
                                <option value="">Select deployment target</option>
                                @foreach($deployment_target_list as $value)
                                  <option value="{{$value->id}}">{{$value->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="app-modal-footer login-location-actions">
              <button type="button" class="login-error-btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save User
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

@endsection


@section('js_after')

    <script type="text/javascript">

        function formValidation(){
            isReturn = true;
            var version_id = document.getElementById('version_id').value;
            var nda_name = document.getElementById('nda_name').value;
            var deploymant_target_id = document.getElementById('deploymant_target_id').value;

            if(version_id){
                document.getElementById('version_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('version_id').classList.add('dangerBoader');
                isReturn = false;
            }

            if(nda_name){
                document.getElementById('nda_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('nda_name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(deploymant_target_id){
                document.getElementById('deploymant_target_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('deploymant_target_id').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }

        function openAddModel(){
            document.getElementById('nda_name').classList.remove('dangerBoader');
            document.getElementById('deploymant_target_id').classList.remove('dangerBoader');
            document.getElementById('version_id').classList.remove('dangerBoader');

            document.getElementById('nda_id').value = "";
            document.getElementById('nda_name').value = "";
            document.getElementById('version_id').value = "";
            document.getElementById('deploymant_target_id').value = "";
            document.getElementById('modalTitle').textContent = "Add User";
            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){
            document.getElementById('nda_name').classList.remove('dangerBoader');
            document.getElementById('deploymant_target_id').classList.remove('dangerBoader');
            document.getElementById('version_id').classList.remove('dangerBoader');

            document.getElementById('nda_id').value = data.id;
            document.getElementById('nda_name').value = data.name;
            document.getElementById('version_id').value = data.version_id;
            document.getElementById('deploymant_target_id').value = data.deploymant_target_id;
            document.getElementById('modalTitle').textContent = "Edit User";

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }
    </script>
@endsection