@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
            <h2>Project Third Party</h2>
            <p>Manage third party integrations and links for project modules.</p>
            <div class="breadcrumb">Dashboard / Project / Third Party</div>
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
            <h3>All Third Party Entries</h3>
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
        @include('partials.pagination_toolbar', ['placeholder' => 'Search third party...'])
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox"></th>
                        <th>Version Name</th>
                        <th>Modules Name</th>
                        <th>Title</th>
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
                                <td>{{$row->title}}</td>
                                <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                                <td>
                                    <a href="{{route('project.third_party.change',['id'=>$row->id,'project_id'=>$project_id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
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
                <i class="fa-solid fa-link"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modal-title">Add Third Party</h4>
                <p class="app-modal-subtitle">Enter third party integration details</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('project.third_party.save')}}" enctype="multipart/form-data" onsubmit="return formValidation();">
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
                  <label for="module_id">Modules <span class="req">*</span></label>
                  <select class="form-input" id="module_id" name="module_id">
                    <option value="">Select Module</option>
                  </select>
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="title">Title <span class="req">*</span></label>
                  <input class="form-input" id="title" type="text" name="title" placeholder="Enter title" />
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="description">Description <span class="req">*</span></label>
                  <textarea class="form-input" id="description" name="description" rows="3" placeholder="Enter description" style="height: auto;"></textarea>
                </div>
                <div class="form-field">
                  <label for="link">Link <span class="req">*</span></label>
                  <input class="form-input" id="link" type="text" name="link" placeholder="Enter link URL" />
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
            document.getElementById('link').value = "";
            document.getElementById('modal-title').textContent = "Add Third Party";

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
            document.getElementById('link').value = data.link;
            document.getElementById('modal-title').textContent = "Edit Third Party";

            var data1 = {};
            data1.version_id = data.version_id;
            data1.project_id = {{$project_id}};

            $.get("{{route('common.modules_list')}}", data1)
            .done(function( response ) {
              console.log(response);
              response = JSON.parse(response);
              var role_modal_body = `<option value="">Select Module</option>`;
              var selected = "";
              response.result.forEach(function(val){
                selected = (data.module_id == val.id)?'selected':'';
                role_modal_body = role_modal_body + `<option value="`+val.id+`" `+selected+`>`+val.name+`</option>`;
              });
              document.getElementById('module_id').innerHTML = role_modal_body;
            });

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();

        }
    </script>
@endsection
