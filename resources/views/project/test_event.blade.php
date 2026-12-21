@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
            <h2>Project Test Event</h2>
            <p>Manage and track test event for project modules.</p>
            <div class="breadcrumb">Dashboard / Project / Test Event</div>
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
            <h3>All Test Cases</h3>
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
        @include('partials.pagination_toolbar', ['placeholder' => 'Search test events...'])
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox"></th>
                        <th>Version Name</th>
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
                                <td>{{$row->title}}</td>
                                <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                                <td>
                                    <a href="{{route('project.test_event.change',['id'=>$row->id,'project_id'=>$project_id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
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
                <i class="fa-solid fa-clipboard-check"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modal-title">Add Test Case</h4>
                <p class="app-modal-subtitle">Create a new test case entry</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('project.test_event.save')}}" enctype="multipart/form-data" onsubmit="return formValidation();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="project_id" id="project_id" value="{{$project_id}}">
                <input type="hidden" name="id" id="id" value="">
                <div id="page1">
                    <div class="form-field" style="margin-bottom: 16px;">
                      <label for="title">Title <span class="req">*</span></label>
                      <input class="form-input" id="title" type="text" name="title" placeholder="Enter test case title" value="123" />
                    </div>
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
                      <label for="type_id">Type <span class="req">*</span></label>
                      <select class="form-input" id="type_id" name="type_id">
                          <option value="">Select Type</option>
                          <option value="1">Full Test</option>
                          <option value="2" selected>Module Test</option>
                          <option value="3">Test Case</option>
                          <option value="4">Issues</option>
                      </select>
                    </div>
                    <div class="form-field" style="margin-bottom: 16px;">
                      <label for="platform_id">Platform <span class="req">*</span></label>
                      <select class="form-input" id="platform_id" name="platform_id">
                        <option value="">Select Platform</option>
                        @foreach($platform_list as $value)
                          <option value="{{$value->id}}" selected>{{$value->name}}</option>
                        @endforeach
                      </select>
                    </div>
                </div>
                <div id="page2" style="display: none;">
                    <div id="page2_body_id">
                        
                    </div>
                    <div class="form-field mt-4">
                      <label for="description">Description</label>
                      <textarea class="form-input" id="description" name="description" rows="3" placeholder="Enter description" style="height: auto;"></textarea>
                    </div>
                </div>
            </div>
            <div class="app-modal-footer" id="page_footer1">
                <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="login-submit" onclick="nextPage();">
                    <i class="fa-solid fa-check"></i> Next
                </button>
            </div>
            <div class="app-modal-footer" id="page_footer2" style="display: none;">
                <button type="button" class="btn-outline"  onclick="backPage();">Back</button>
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

        function backPage(){
            document.getElementById('page1').style.display = "block";
            document.getElementById('page2').style.display = "none";

            document.getElementById('page_footer1').style.display = "block";
            document.getElementById('page_footer2').style.display = "none";
        }

        function nextPage() {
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

            var type_id = document.getElementById('type_id').value;

            if(type_id){
                document.getElementById('type_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('type_id').classList.add('dangerBoader');
                isReturn = false;
            }

            var platform_id = document.getElementById('platform_id').value;

            if(platform_id){
                document.getElementById('platform_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('platform_id').classList.add('dangerBoader');
                isReturn = false;
            }

            if(isReturn){

                if(type_id == 1){

                }else if(type_id == 2){
                    getModuleList();
                }else if(type_id == 3){
                    getTestCaseList();
                }else if(type_id == 4){
                     getIssueList();
                }
                document.getElementById('page1').style.display = "none";
                document.getElementById('page2').style.display = "block";

                document.getElementById('page_footer1').style.display = "none";
                document.getElementById('page_footer2').style.display = "block";
            }
        }
    </script>

    <script type="text/javascript">
        var default_version_id = "{{$default_version_id}}";

        function getIssueList(){
            var data = {};
            data.version_id = document.getElementById('version_id').value;
            data.project_id = {{$project_id}};

            $.get("{{route('common.issue_version_list')}}", data)
            .done(function( response ) {
              console.log(response);
              response = JSON.parse(response);
              var role_modal_body = `<div style="">Issue List</div>`;
              response.result.forEach(function(val){
                role_modal_body = role_modal_body + `<label class="app-modal-item state-item">
                        <span class="app-modal-item-name">`+val.title+`</span>
                        <input type="checkbox" name="module[`+val.id+`]" id="module_`+val.id+`" value="`+val.id+`">
                      </label>`;
              });
              document.getElementById('page2_body_id').innerHTML = role_modal_body;
            });
        }

        function getTestCaseList(){
            var data = {};
            data.version_id = document.getElementById('version_id').value;
            data.project_id = {{$project_id}};

            $.get("{{route('common.test_case_version_list')}}", data)
            .done(function( response ) {
              console.log(response);
              response = JSON.parse(response);
              var role_modal_body = `<div style="">Test Case List</div>`;
              response.result.forEach(function(val){
                role_modal_body = role_modal_body + `<label class="app-modal-item state-item">
                        <span class="app-modal-item-name">`+val.title+`</span>
                        <input type="checkbox" name="module[`+val.id+`]" id="module_`+val.id+`" value="`+val.id+`">
                      </label>`;
              });
              document.getElementById('page2_body_id').innerHTML = role_modal_body;
            });
        }

        function getModuleList(){
            var data = {};
            data.version_id = document.getElementById('version_id').value;
            data.project_id = {{$project_id}};

            $.get("{{route('common.modules_list')}}", data)
            .done(function( response ) {
              console.log(response);
              response = JSON.parse(response);
              var role_modal_body = `<div style="">Module List</div>`;
              response.result.forEach(function(val){
                role_modal_body = role_modal_body + `<label class="app-modal-item state-item">
                        <span class="app-modal-item-name">`+val.name+`</span>
                        <input type="checkbox" name="module[`+val.id+`]" id="module_`+val.id+`" value="`+val.id+`">
                      </label>`;
              });
              document.getElementById('page2_body_id').innerHTML = role_modal_body;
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

            return isReturn;
        }

        function openAddModel(){
            document.getElementById('title').classList.remove('dangerBoader');
            document.getElementById('version_id').classList.remove('dangerBoader');
            
            document.getElementById('id').value = ""
            document.getElementById('version_id').value = default_version_id;
            document.getElementById('title').value = "";
            document.getElementById('type_id').value = "";
            document.getElementById('platform_id').value = "";
            document.getElementById('modal-title').textContent = "Add Test Event";

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){
            document.getElementById('title').classList.remove('dangerBoader');
            document.getElementById('version_id').classList.remove('dangerBoader');
            document.getElementById('type_id').classList.remove('dangerBoader');
            document.getElementById('platform_id').classList.remove('dangerBoader');
            document.getElementById('description').classList.remove('dangerBoader');
            
            document.getElementById('id').value = data.id;
            document.getElementById('version_id').value = data.version_id;
            document.getElementById('type_id').value = data.type_id;
            document.getElementById('platform_id').value = data.platform_id;
            document.getElementById('title').value = data.title;
            document.getElementById('modal-title').textContent = "Edit Test Event";

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();

        }
    </script>
@endsection
