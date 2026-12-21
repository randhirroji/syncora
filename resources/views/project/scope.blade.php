@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
            <h2>Project Scope</h2>
            <p>Manage and track all project scope documents and versions.</p>
            <div class="breadcrumb">Dashboard / Project / Scope</div>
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
            <h3>All Scopes</h3>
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
        @include('partials.pagination_toolbar', ['placeholder' => 'Search scopes...'])
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox"></th>
                        <th>Version Name</th>
                        <th>User</th>
                        <th>Title</th>
                        <th>File</th>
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
                                <td>{{$row->project_user_type_name}}</td>
                                <td>{{$row->title}}</td>
                                <td>
                                    @if($row->file)
                                        <a href="{{asset('')}}/uploads/scopes/{{$row->file}}" target="_blank" class="status open-s">
                                            <i class="fa-solid fa-file-arrow-up"></i> Open
                                        </a>
                                    @endif
                                </td>
                                <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                                <td>
                                    <a href="{{route('project.scope.change',['id'=>$row->id,'project_id'=>$project_id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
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
                <i class="fa-solid fa-layer-group"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modal-title">Add Scope</h4>
                <p class="app-modal-subtitle">Create a new project scope entry</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('project.scope.save')}}" enctype="multipart/form-data" onsubmit="return formValidation();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="project_id" id="project_id" value="{{$project_id}}">
                <input type="hidden" name="id" id="id" value="">
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="version_id">Version <span class="req">*</span></label>
                  <select class="form-input" id="version_id" name="version_id" onchange="changeVersion();">
                      <option value="">Select Version</option>
                      @foreach($version_list as $value)
                        <option value="{{$value->id}}">{{$value->version_name}}</option>
                      @endforeach
                  </select>
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="user_type_id">Users <span class="req">*</span></label>
                  <select class="form-input" id="user_type_id" name="user_type_id">
                      <option value="">Select User Type</option>
                      @foreach($user_type_list as $value)
                        <option value="{{$value->id}}">{{$value->name}}</option>
                      @endforeach
                  </select>
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="title">Title <span class="req">*</span></label>
                  <input class="form-input" id="title" type="text" name="title" placeholder="Enter scope title" />
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="description">Description</label>
                  <textarea class="form-input" id="description" name="description" style="height: auto; min-height: 80px;"></textarea>
                </div>
                <div class="form-field">
                  <label for="file">File</label>
                  <input class="form-input" id="file" type="file" name="file" style="padding: 6px 14px;" />
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Scope
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

@endsection


@section('js_after')

    <script type="text/javascript">

        function changeVersion(){

            var data = {};
            data.version_id = document.getElementById('version_id').value;

            $.get("{{route('common.user_type')}}", data)
              .done(function( response ) {
                response = JSON.parse(response);
                
                var role_modal_body = `<option value="">Select User Type</option>`;
                response.result.forEach(function(val){
                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+val.name+`
                  </option>`
                });
                document.getElementById('user_type_id').innerHTML = role_modal_body;
              });
        }

        var default_version_id = "{{$default_version_id}}";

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
            var user_type_id = document.getElementById('user_type_id').value;

            if(user_type_id){
                document.getElementById('user_type_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('user_type_id').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }

        function openAddModel(){
            document.getElementById('title').classList.remove('dangerBoader');
            document.getElementById('version_id').classList.remove('dangerBoader');
            
            document.getElementById('id').value = ""
            document.getElementById('version_id').value = default_version_id;
            document.getElementById('title').value = "";
            document.getElementById('description').innerHTML = "";
            description.setData("");

            document.getElementById('modal-title').textContent = "Add Scope";

            changeVersion();

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){
            document.getElementById('title').classList.remove('dangerBoader');
            document.getElementById('version_id').classList.remove('dangerBoader');
            
            document.getElementById('id').value = data.id;
            document.getElementById('version_id').value = data.version_id;
            document.getElementById('title').value = data.title;

            if(data.description){
                document.getElementById('description').innerHTML = data.description;
                description.setData(data.description);
            }else{
                document.getElementById('description').innerHTML = '';
                description.setData('');
            }

            document.getElementById('modal-title').textContent = "Edit Scope";

            var data1 = {};
            data1.version_id = data.version_id;

            $.get("{{route('common.user_type')}}", data1)
              .done(function( response ) {
                response = JSON.parse(response);
                
                var role_modal_body = `<option value="">Select User Type</option>`;
                var selected = "";
                response.result.forEach(function(val){
                    selected = (val.id == data.user_type_id)?'selected':'';
                    role_modal_body = role_modal_body + `<option value="`+val.id+`" `+selected+`>
                        `+val.name+`
                    </option>`
                });
                document.getElementById('user_type_id').innerHTML = role_modal_body;
              });

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();

        }

        var description = "";
        ClassicEditor
                .create(document.querySelector('#description'))
                .then( editor => {
                    description = editor;
                } )
                .catch(error => {
                    console.error(error);
                });
    </script>
@endsection
