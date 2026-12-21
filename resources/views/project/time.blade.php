@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
            <h2>Project Time</h2>
            <p>Track and manage time entries for modules across project versions.</p>
            <div class="breadcrumb">Dashboard / Project / Time</div>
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
            <h3>All Time Entries</h3>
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
        @include('partials.pagination_toolbar', ['placeholder' => 'Search time entries...'])
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox"></th>
                        <th>Version Name</th>
                        <th>Module Name</th>
                        <th>Time</th>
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
                                <td>{{$row->modules_name}}</td>
                                <td>{{$row->time}} hrs</td>
                                <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                                <td>
                                    <a href="{{route('project.time.change',['id'=>$row->id,'project_id'=>$project_id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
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
                <i class="fa-regular fa-clock"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modal-title">Add Time</h4>
                <p class="app-modal-subtitle">Enter time details for the project module</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('project.time.save')}}" enctype="multipart/form-data" onsubmit="return formValidation();">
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
                    <label for="modules_id">Modules <span class="req">*</span></label>
                    <select class="form-input" id="modules_id" name="modules_id">
                        <option value="">Select Module</option>
                    </select>
                </div>
                <div style="margin-bottom: 8px;">
                    <label style="font-size: 12px; font-weight: 700; color: var(--text);">Delivery Departments <span class="req">*</span></label>
                </div>
                <div id="delivery_department_main_div">
                    <div class="responsibility-row" id="delivery_department_div_0">
                        <div class="responsibility-input-group">
                            <select class="form-input" id="delivery_department_id_0" name="delivery_department_id[0]">
                                <option value="">Select Department</option>
                                @foreach($delivery_department_list as $value)
                                    <option value="{{$value->id}}">{{$value->name}}</option>
                                @endforeach
                            </select>
                            <input class="form-input" id="time_0" type="number" name="time[0]" placeholder="Time (hrs)" style="max-width: 120px;" />
                            <button type="button" class="btn-add-row" onclick="addDeliveryDepartment();" title="Add More">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </div>
                    </div>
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

@endsection


@section('js_after')

    <script type="text/javascript">
        var default_version_id = "{{$default_version_id}}";
        var delivery_department_list = <?php echo json_encode($delivery_department_list); ?>;
        var indexM = 1;

        function removeDeliveryDepartment(index) {
            document.getElementById("delivery_department_div_"+index).remove();
        }

        function addDeliveryDepartment(){
            var iHtml = `<div class="responsibility-row" id="delivery_department_div_`+indexM+`">
                        <div class="responsibility-input-group">
                            <select class="form-input" id="delivery_department_id_`+indexM+`" name="delivery_department_id[`+indexM+`]">
                                <option value="">Select Department</option>
                                @foreach($delivery_department_list as $value)
                                    <option value="{{$value->id}}">{{$value->name}}</option>
                                @endforeach
                            </select>
                            <input class="form-input" id="time_`+indexM+`" type="number" name="time[`+indexM+`]" placeholder="Time (hrs)" style="max-width: 120px;" />
                            <button type="button" class="btn-remove-row" onclick="removeDeliveryDepartment(`+indexM+`);" title="Remove">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                    </div>`;

            $("#delivery_department_main_div").append(iHtml);

            indexM = indexM+1;
        }

        function changeVersion(){
            var data = {};
            data.version_id = document.getElementById('version_id').value;
            data.project_id = {{$project_id}};

            $.get("{{route('common.modules_list')}}", data)
            .done(function( response ) {
              console.log(response);
              response = JSON.parse(response);
              var role_modal_body = `<option value="">Select Module</option>`;
              response.result.forEach(function(val){
                role_modal_body = role_modal_body + `<option value="`+val.id+`">`+val.name+`</option>`;
              });
              document.getElementById('modules_id').innerHTML = role_modal_body;
            });
        }

        function formValidation(){
            isReturn = true;
            var modules_id = document.getElementById('modules_id').value;

            if(modules_id){
                document.getElementById('modules_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('modules_id').classList.add('dangerBoader');
                isReturn = false;
            }
            var version_id = document.getElementById('version_id').value;

            if(version_id){
                document.getElementById('version_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('version_id').classList.add('dangerBoader');
                isReturn = false;
            }

            var parent = document.getElementById("delivery_department_main_div");

            var rows = parent.querySelectorAll("select");

            rows.forEach((row) => {

                if(row.value){
                    document.getElementById(row.id).classList.remove('dangerBoader');
                }else{
                    document.getElementById(row.id).classList.add('dangerBoader');
                    isReturn = false;
                }
            });

            var rows = parent.querySelectorAll("input");

            rows.forEach((row) => {
                if(row.value){
                    document.getElementById(row.id).classList.remove('dangerBoader');
                }else{
                    document.getElementById(row.id).classList.add('dangerBoader');
                    isReturn = false;
                }
            });


            return isReturn;
        }

        function openAddModel(){
            document.getElementById('version_id').classList.remove('dangerBoader');
            document.getElementById('modules_id').classList.remove('dangerBoader');
            
            document.getElementById('id').value = ""
            document.getElementById('version_id').value = default_version_id;
            document.getElementById('modules_id').value = "";
            document.getElementById('modal-title').textContent = "Add Time";
            indexM = 0;
            document.getElementById('delivery_department_main_div').innerHTML = `<div class="responsibility-row" id="delivery_department_div_`+indexM+`">
                        <div class="responsibility-input-group">
                            <select class="form-input" id="delivery_department_id_`+indexM+`" name="delivery_department_id[`+indexM+`]">
                                <option value="">Select Department</option>
                                @foreach($delivery_department_list as $value)
                                    <option value="{{$value->id}}">{{$value->name}}</option>
                                @endforeach
                            </select>
                            <input class="form-input" id="time_`+indexM+`" type="number" name="time[`+indexM+`]" placeholder="Time (hrs)" style="max-width: 120px;" />
                            <button type="button" class="btn-add-row" onclick="addDeliveryDepartment();" title="Add More">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </div>
                    </div>`;
            indexM = indexM+1;
            changeVersion();

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){

            console.log(data);
            document.getElementById('version_id').classList.remove('dangerBoader');
            document.getElementById('modules_id').classList.remove('dangerBoader');
            
            document.getElementById('id').value = data.id;
            document.getElementById('version_id').value = data.version_id;
            document.getElementById('modules_id').value = data.modules_id;
            document.getElementById('modal-title').textContent = "Edit Time";
            indexM = 0;
            var iHtml = ``;
            var selected = ``;
            data.hours.forEach((val)=>{

                var delivery_department = `<option value="">Select Department</option>`;

                delivery_department_list.forEach((value)=>{
                    selected = (value.id == val.delivery_department_id)?'selected':'';
                    delivery_department = delivery_department + `<option value="`+value.id+`" `+selected+`>`+value.name+`</option>`;
                });
                iHtml = iHtml+`<div class="responsibility-row" id="delivery_department_div_`+indexM+`">
                        <div class="responsibility-input-group">
                            <select class="form-input" id="delivery_department_id_`+indexM+`" name="delivery_department_id[`+indexM+`]">
                                `+delivery_department+`
                            </select>
                            <input class="form-input" id="time_`+indexM+`" type="number" name="time[`+indexM+`]" value="`+val.time+`" placeholder="Time (hrs)" style="max-width: 120px;" />
                            <button type="button" class="btn-remove-row" onclick="removeDeliveryDepartment(`+indexM+`);" title="Remove">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                    </div>`;

                indexM = indexM+1;
            });

            document.getElementById('delivery_department_main_div').innerHTML = iHtml;

            var data1 = {};
            data1.version_id = data.version_id;
            data1.project_id = {{$project_id}};

            $.get("{{route('common.modules_list')}}", data1)
            .done(function( response ) {
              response = JSON.parse(response);
              var role_modal_body = `<option value="">Select Module</option>`;
              var selected = "";
              response.result.forEach(function(val){
                selected = (data.modules_id == val.id)?'selected':'';
                role_modal_body = role_modal_body + `<option value="`+val.id+`" `+selected+`>`+val.name+`</option>`;
              });
              document.getElementById('modules_id').innerHTML = role_modal_body;
            });

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();

        }
    </script>
@endsection
