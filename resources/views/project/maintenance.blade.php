@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
            <h2>Project Maintenance</h2>
            <p>Track and manage all project maintenance tasks, hours and status.</p>
            <div class="breadcrumb">Dashboard / Project / Maintenance</div>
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
            <h3>All Maintenance Tasks</h3>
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
        @include('partials.pagination_toolbar', ['placeholder' => 'Search maintenance...'])
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox"></th>
                        <th>Version Name</th>
                        <th>Title</th>
                        <th>Hours</th>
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
                                <td>{{$row->hours}}</td>
                                <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                                <td>
                                    <a href="{{route('project.maintenance.change',['id'=>$row->id,'project_id'=>$project_id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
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
                                        <a href="javascript:void(0);" onclick='openChangeModel(<?php echo json_encode($row); ?>);' class="act view" title="Add Hours"><i class="fa-solid fa-clock"></i></a>
                                        <a href="javascript:void(0);" onclick='openViewModel(<?php echo json_encode($row); ?>);' class="act view" title="View Hours"><i class="fa-regular fa-eye"></i></a>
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
                <i class="fa-solid fa-wrench"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modal-title">Add Maintenance</h4>
                <p class="app-modal-subtitle">Create a new maintenance task entry</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('project.maintenance.save')}}" onsubmit="return formValidation();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="project_id" id="project_id" value="{{$project_id}}">
                <input type="hidden" name="id" id="id" value="">
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="version_id">Version <span class="req">*</span></label>
                  <select class="form-input" id="version_id" name="version_id">
                      <option value="">Select Version</option>
                      @foreach($version_list as $value)
                        <option value="{{$value->id}}" @if($default_version_id == $value->id) selected @endif>{{$value->version_name}}</option>
                      @endforeach
                  </select>
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="name">Title <span class="req">*</span></label>
                  <input class="form-input" id="name" type="text" name="name" placeholder="Enter title" />
                </div>
                <div class="form-field" style="margin-bottom: 0;">
                  <label for="description">Description <span class="req">*</span></label>
                  <textarea class="form-input" id="description" name="description" rows="4" placeholder="Enter description"></textarea>
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade" id="changeModel" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal" style="max-width: 480px;">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-clock"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Add Hours</h4>
                <p class="app-modal-subtitle">Log hours for this maintenance task</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('project.maintenance.add_hours')}}" onsubmit="return formValidationComment();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="project_id" id="project_id" value="{{$project_id}}">
                <input type="hidden" name="project_maintenance_id" id="project_maintenance_id">
                <div class="form-field">
                  <label for="hours">Hours <span class="req">*</span></label>
                  <input class="form-input" id="hours" type="number" name="hours" placeholder="Enter hours" oninput="this.value = this.value.replace(/[^0-9]/g, '')"/>
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Add Hours
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade" id="modelList" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-list"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Hours List</h4>
                <p class="app-modal-subtitle">View all logged hours for this task</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <div class="app-modal-body">
            <div class="table-wrap">
              <table id="datatablesSimple">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Hours</th>
                    <th>Created Date</th>
                  </tr>
                </thead>
                <tbody id="modelList_tbody">
                </tbody>
              </table>
            </div>
          </div>
          <div class="app-modal-footer">
            <button type="button" class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Close</button>
          </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')

    <script type="text/javascript">

        var default_version_id = "{{$default_version_id}}";

        function openViewModel(data1){
          var data = {};
          data.project_maintenance_id = data1.id;
            let modal = new bootstrap.Modal(document.getElementById('modelList'));
            modal.show();

          $.get("{{route('project.maintenance.hours_list')}}", data)
            .done(function( response ) {
              console.log(response);
              response = JSON.parse(response);
              var indexM = 1;
              var role_modal_body = ``;
              response.result.forEach(function(val){
                var datee = new Date(val.created_at);
                role_modal_body = role_modal_body + `<tr>
                    <th scope="row">`+indexM+`</th>
                    <td>`+val.hours+`</td>
                    <td>`+datee.toLocaleDateString()+`</td>
                  </tr>`;
                  indexM = indexM+1;
              });
              document.getElementById('modelList_tbody').innerHTML = role_modal_body;
            });
        }

        function formValidationComment() {
            isReturn = true;
            var hours = document.getElementById('hours').value;

            if(hours){
                document.getElementById('hours').classList.remove('dangerBoader');
            }else{
                document.getElementById('hours').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }

        function openChangeModel(data){
            document.getElementById('hours').classList.remove('dangerBoader');

            document.getElementById('hours').value = "";
            document.getElementById('project_maintenance_id').value = data.id;
            let modal = new bootstrap.Modal(document.getElementById('changeModel'));
            modal.show();
        }

        function formValidation(){
            isReturn = true;
            var version_id = document.getElementById('version_id').value;
            var name = document.getElementById('name').value;
            var description = document.getElementById('description').value;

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

            if(description){
                document.getElementById('description').classList.remove('dangerBoader');
            }else{
                document.getElementById('description').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }
        

        function openAddModel(){

            document.getElementById('version_id').classList.remove('dangerBoader');
            document.getElementById('name').classList.remove('dangerBoader');
            document.getElementById('description').classList.remove('dangerBoader');

            document.getElementById('id').value = ""
            document.getElementById('version_id').value = default_version_id;
            document.getElementById('name').value = "";
            document.getElementById('description').value = "";
            document.getElementById('modal-title').textContent = "Add Maintenance";
            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){

            document.getElementById('version_id').classList.remove('dangerBoader');
            document.getElementById('name').classList.remove('dangerBoader');
            document.getElementById('description').classList.remove('dangerBoader');

            document.getElementById('id').value = data.id;
            document.getElementById('version_id').value = data.version_id;
            document.getElementById('name').value = data.name;
            document.getElementById('description').value = data.description;
            document.getElementById('modal-title').textContent = "Edit Maintenance";
            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();

        }

        $('#date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });
        
    </script>
@endsection
