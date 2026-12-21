@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
            <h2>Project Task</h2>
            <p>Track and manage all project tasks, time logs and deadlines.</p>
            <div class="breadcrumb">Dashboard / Project / Task</div>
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
            <h3>All Tasks</h3>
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
        @include('partials.pagination_toolbar', ['placeholder' => 'Search tasks...'])
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox"></th>
                        <th>Version Name</th>
                        <th>Module Name</th>
                        <th>Title</th>
                        <th>Time</th>
                        <th>Date</th>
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
                                <td>{{$row->module_name}}</td>
                                <td>{{$row->name}}</td>
                                <td>{{$row->hours}}:{{$row->minute}}</td>
                                <td>{{date('dS M, Y', strtotime($row->date))}}</td>
                                <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                                <td>
                                    <a href="{{route('project.task.change',['id'=>$row->id,'project_id'=>$project_id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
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
                                        <a href="{{route('project.task.delete',['id'=>$row->id,'project_id'=>$project_id])}}" onclick="return confirm('Do you realy want to delete?');" class="act view" title="Delete"><i class="fa-solid fa-trash-can"></i></a>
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
                <i class="fa-solid fa-list-check"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modal-title">Add Task</h4>
                <p class="app-modal-subtitle">Create a new task entry for this project</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('project.task.save')}}" onsubmit="return formValidation();">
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
                  <label for="project_module_id">Modules <span class="req">*</span></label>
                  <select class="form-input" id="project_module_id" name="project_module_id">
                      <option value="">Select Module</option>
                  </select>
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="name">Title <span class="req">*</span></label>
                  <input class="form-input" id="name" type="text" name="name" placeholder="Enter task title" />
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="description">Description <span class="req">*</span></label>
                  <input class="form-input" id="description" type="text" name="description" placeholder="Enter description" />
                </div>
                <div class="row g-3">
                  <div class="col-md-6">
                    <div class="form-field" style="margin-bottom: 16px;">
                      <label for="hours">Hours <span class="req">*</span></label>
                      <input class="form-input" id="hours" type="text" name="hours" placeholder="Enter hours" oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-field" style="margin-bottom: 16px;">
                      <label for="minute">Minute <span class="req">*</span></label>
                      <input class="form-input" id="minute" type="text" name="minute" placeholder="Enter minutes" oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
                    </div>
                  </div>
                </div>
                <div class="form-field">
                  <label for="date">Date <span class="req">*</span></label>
                  <div class="date-input-wrapper">
                    <i class="fa-regular fa-calendar"></i>
                    <input class="form-input" id="date" type="text" name="date" placeholder="Select date" />
                  </div>
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Task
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
              var role_modal_body = `<option value="">Select Module</option>`;
              response.result.forEach(function(val){
                var datee = new Date(val.created_at);
                role_modal_body = role_modal_body + `<option value="`+val.id+`">
                            `+val.name+`
                        </option>`;
                  indexM = indexM+1;
              });
              document.getElementById('project_module_id').innerHTML = role_modal_body;
            });
        }

        function formValidation(){
            isReturn = true;
            var project_module_id = document.getElementById('project_module_id').value;
            var version_id = document.getElementById('version_id').value;
            var name = document.getElementById('name').value;
            var description = document.getElementById('description').value;
            var hours = document.getElementById('hours').value;
            var minute = document.getElementById('minute').value;
            var date = document.getElementById('date').value;

            if(version_id){
                document.getElementById('version_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('version_id').classList.add('dangerBoader');
                isReturn = false;
            }

            if(project_module_id){
                document.getElementById('project_module_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('project_module_id').classList.add('dangerBoader');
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

            if(hours){
                document.getElementById('hours').classList.remove('dangerBoader');
            }else{
                document.getElementById('hours').classList.add('dangerBoader');
                isReturn = false;
            }

            if(minute){
                document.getElementById('minute').classList.remove('dangerBoader');
            }else{
                document.getElementById('minute').classList.add('dangerBoader');
                isReturn = false;
            }

            if(date){
                document.getElementById('date').classList.remove('dangerBoader');
            }else{
                document.getElementById('date').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }
        

        function openAddModel(){

            document.getElementById('version_id').classList.remove('dangerBoader');
            document.getElementById('project_module_id').classList.remove('dangerBoader');
            document.getElementById('name').classList.remove('dangerBoader');
            document.getElementById('description').classList.remove('dangerBoader');
            document.getElementById('hours').classList.remove('dangerBoader');
            document.getElementById('minute').classList.remove('dangerBoader');
            document.getElementById('date').classList.remove('dangerBoader');

            document.getElementById('id').value = ""
            document.getElementById('version_id').value = default_version_id;
            document.getElementById('project_module_id').value = "";
            document.getElementById('name').value = "";
            document.getElementById('description').value = "";
            document.getElementById('hours').value = "";
            document.getElementById('minute').value = "";
            document.getElementById('date').value = "";

            document.getElementById('modal-title').textContent = "Add Task";
            changeVersion();
            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){

            document.getElementById('version_id').classList.remove('dangerBoader');
            document.getElementById('project_module_id').classList.remove('dangerBoader');
            document.getElementById('name').classList.remove('dangerBoader');
            document.getElementById('description').classList.remove('dangerBoader');
            document.getElementById('hours').classList.remove('dangerBoader');
            document.getElementById('minute').classList.remove('dangerBoader');
            document.getElementById('date').classList.remove('dangerBoader');

            document.getElementById('id').value = data.id;
            document.getElementById('version_id').value = data.version_id;
            document.getElementById('name').value = data.name;
            document.getElementById('description').value = data.description;
            document.getElementById('hours').value = data.hours;
            document.getElementById('minute').value = data.minute;
            document.getElementById('date').value = data.date;

            document.getElementById('modal-title').textContent = "Edit Task";

            var data1 = {};
            data1.version_id = data.version_id;
            data1.project_id = {{$project_id}};

            $.get("{{route('common.modules_list')}}", data1)
            .done(function( response ) {
              console.log(response);
              response = JSON.parse(response);
              var indexM = 1;
              var role_modal_body = `<option value="">Select Module</option>`;
              var selected = "";
              response.result.forEach(function(val){
                selected = (data.project_module_id == val.id)?'selected':'';
                role_modal_body = role_modal_body + `<option value="`+val.id+`" `+selected+`>
                            `+val.name+`
                        </option>`;
                  indexM = indexM+1;
              });
              document.getElementById('project_module_id').innerHTML = role_modal_body;
            });
            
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
