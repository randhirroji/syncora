@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
            <h2>Project Issues</h2>
            <p>Track, manage and resolve all project issues efficiently.</p>
            <div class="breadcrumb">Dashboard / Project / Issues</div>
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
            <h3>All Issues</h3>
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
        @include('partials.pagination_toolbar', ['placeholder' => 'Search issues...'])
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox"></th>
                        <th>Version Name</th>
                        <th>Modules Name</th>
                        <th>Test Case Name</th>
                        <th>Deployment Target</th>
                        <th>Title</th>
                        <th>Assign Users</th>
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
                                <td>{{$row->test_case_name}}</td>
                                <td>{{$row->name}}</td>
                                <td>{{$row->title}}</td>
                                <td>
                                    @if(strtolower($row->title) != "other")
                                        {{$row->title}} 
                                    @endif
                                    {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                                </td>
                                <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                                <td>
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @elseif($row->status == 2)
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @elseif($row->status == 3)
                                        <span class="status verified-s"><span>&#9679;</span> Completed</span>
                                    @elseif($row->status == 4)
                                        <span class="status unverified-s"><span>&#9679;</span> Review</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Not</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="javascript:void(0);" onclick='openEditModel(<?php echo json_encode($row); ?>);' class="act edit"><i class="fa-solid fa-pen"></i></a>
                                        <a href="javascript:void(0);" onclick='openChangeModel(<?php echo json_encode($row); ?>);' class="act view"><i class="fa-regular fa-eye"></i></a>
                                        <a href="javascript:void(0);" onclick='openViewModel(<?php echo json_encode($row); ?>);' class="act view"><i class="fa-solid fa-list"></i></a>
                                        <a href="javascript:void(0);" onclick='openMoveModel(<?php echo json_encode($row); ?>);' class="act edit"><i class="fa-solid fa-arrow-right-arrow-left"></i></a>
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
                <i class="fa-solid fa-bug"></i>
              </div>
              <div>
                <h4 class="app-modal-title"><span id="modal_header_id">Add</span> Issue</h4>
                <p class="app-modal-subtitle">Create or update a project issue</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('project.issues.save')}}" enctype="multipart/form-data" onsubmit="return formValidation();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="project_id" id="project_id" value="{{$project_id}}">
                <input type="hidden" name="id" id="id">
                <div class="row g-3">
                  <div class="col-md-6">
                    <div class="form-field" style="margin-bottom: 16px;">
                      <label for="version_id">Version <span class="req">*</span></label>
                      <select class="form-input" id="version_id" name="version_id" onchange="changeVersion();">
                          <option value="">Select Version</option>
                          @foreach($version_list as $value)
                            <option value="{{$value->id}}">{{$value->version_name}}</option>
                          @endforeach
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-field" style="margin-bottom: 16px;">
                      <label for="modules_id">Modules <span class="req">*</span></label>
                      <select class="form-input" id="modules_id" name="modules_id" onchange="changeModules();">
                          <option value="">Select Module</option>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="row g-3">
                  <div class="col-md-6">
                    <div class="form-field" style="margin-bottom: 16px;">
                      <label for="test_case_id">Test Case <span class="req">*</span></label>
                      <select class="form-input" id="test_case_id" name="test_case_id">
                          <option value="">Select Test Case</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-field" style="margin-bottom: 16px;">
                      <label for="deployment_target_id">Target Platform <span class="req">*</span></label>
                      <select class="form-input" id="deployment_target_id" name="deployment_target_id">
                        <option value="">Select Platform</option>
                        @foreach($deployment_target_list as $value)
                          <option value="{{$value->id}}">{{$value->name}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="title">Issue Title <span class="req">*</span></label>
                  <input class="form-input" id="title" type="text" name="title" placeholder="Enter issue title" />
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="details">Issue Description <span class="req">*</span></label>
                  <textarea class="form-input" id="details" name="details" rows="3" placeholder="Describe the issue"></textarea>
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="steps">Steps to Reproduce</label>
                  <textarea class="form-input" id="steps" rows="2" name="steps" placeholder="Steps to reproduce the issue"></textarea>
                </div>
                <div class="row g-3">
                  <div class="col-md-6">
                    <div class="form-field" style="margin-bottom: 16px;">
                      <label for="priority">Priority <span class="req">*</span></label>
                      <select id="priority" class="form-input" name="priority">
                        <option value="">Select Priority</option>
                        <option value="Low">Low</option>
                        <option value="Medium">Medium</option>
                        <option value="High">High</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-field" style="margin-bottom: 16px;">
                      <label for="assign_user_id">Users <span class="req">*</span></label>
                      <select class="form-input" id="assign_user_id" name="assign_user_id">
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
                </div>
                <div class="form-field">
                  <label for="image_link">Image/Video Link</label>
                  <input class="form-input" id="image_link" type="text" name="image_link" placeholder="Enter image or video URL" />
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Issue
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade" id="changeModel" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-user-check"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Assign Issue</h4>
                <p class="app-modal-subtitle">Assign this issue to a team member</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('project.issues.assign')}}" enctype="multipart/form-data" onsubmit="return formValidationComment();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="project_id" id="project_id" value="{{$project_id}}">
                <input type="hidden" name="issue_id" id="issue_id">
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="comment">Comment <span class="req">*</span></label>
                  <input class="form-input" id="comment" type="text" name="comment" placeholder="Enter your comment" />
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="comment_user_id">Assigned To <span class="req">*</span></label>
                  <select class="form-input" id="comment_user_id" name="comment_user_id">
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
                <div class="form-field">
                  <label for="comment_status">Status <span class="req">*</span></label>
                  <select class="form-input" id="comment_status" name="comment_status">
                    <option value="">Select Status</option>
                    <option value="1">Active</option>
                    <option value="2">Inactive</option>
                    <option value="3">Completed</option>
                    <option value="4">Review</option>
                  </select>
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Assignment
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
                <i class="fa-solid fa-list-check"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Assign Issue List</h4>
                <p class="app-modal-subtitle">View all assignments for this issue</p>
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
                      <th>Assigned To</th>
                      <th>Comment</th>
                      <th>Status</th>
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

    <div class="modal fade" id="moveModel" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-arrow-right-arrow-left"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Move to Change Request</h4>
                <p class="app-modal-subtitle">Convert this issue into a change request</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('project.issues.move')}}" enctype="multipart/form-data" onsubmit="return formValidationChangeRequest();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="move_project_id" id="move_project_id" value="{{$project_id}}">
                <input type="hidden" name="move_issue_id" id="move_issue_id">
                <div class="form-field" style="margin-bottom: 16px;">
                  <label>Consumed By <span class="req">*</span></label>
                  <div class="status-radio-group">
                    <label class="status-radio-item form-input active">
                      <input type="radio" name="consumed_by" value="1" id="consumed_by_client" checked style="display: none;">
                      <span class="status-radio-circle green"></span>
                      <span class="status-radio-label">Client</span>
                    </label>
                    <label class="status-radio-item form-input">
                      <input type="radio" name="consumed_by" value="2" id="consumed_by_business" style="display: none;">
                      <span class="status-radio-circle red"></span>
                      <span class="status-radio-label">Business</span>
                    </label>
                  </div>
                </div>
                <div class="form-field">
                  <label for="hours">Hours <span class="req">*</span></label>
                  <input class="form-input" id="hours" type="text" name="hours" placeholder="Enter hours" />
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Move to CR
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

        function formValidationChangeRequest(){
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

        function openMoveModel(data){

            document.getElementById('move_issue_id').value = data.id;

            document.getElementById('hours').classList.remove('dangerBoader');

            document.getElementById('hours').value = "";

            document.getElementById('consumed_by_client').checked = true;

            let modal = new bootstrap.Modal(document.getElementById('moveModel'));
            modal.show();
        }

        function changeVersion(){
            var data = {};
            data.version_id = document.getElementById('version_id').value;
            data.project_id = {{$project_id}};

            $.get("{{route('common.modules_list')}}", data)
            .done(function( response ) {
              response = JSON.parse(response);
              var role_modal_body = `<option value="">Select Module</option>`;
              response.result.forEach(function(val){
                role_modal_body = role_modal_body + `<option value="`+val.id+`">
                            `+val.name+`
                        </option>`;
              });
              document.getElementById('modules_id').innerHTML = role_modal_body;
            });
        }

        function changeModules(){
            var data = {};
            data.version_id = document.getElementById('version_id').value;
            data.modules_id = document.getElementById('modules_id').value;
            data.project_id = {{$project_id}};

            $.get("{{route('common.test_case_list')}}", data)
            .done(function( response ) {
              response = JSON.parse(response);
              var role_modal_body = `<option value="">Select Test Case</option>`;
              response.result.forEach(function(val){
                role_modal_body = role_modal_body + `<option value="`+val.id+`">
                            `+val.title+`
                        </option>`;
              });
              document.getElementById('test_case_id').innerHTML = role_modal_body;
            });
        }

        function formValidationComment(){
            isReturn = true;
            var comment = document.getElementById('comment').value;
            var comment_user_id = document.getElementById('comment_user_id').value;
            var comment_status = document.getElementById('comment_status').value;

            if(comment){
                document.getElementById('comment').classList.remove('dangerBoader');
            }else{
                document.getElementById('comment').classList.add('dangerBoader');
                isReturn = false;
            }

            if(comment_user_id){
                document.getElementById('comment_user_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('comment_user_id').classList.add('dangerBoader');
                isReturn = false;
            }

            if(comment_status){
                document.getElementById('comment_status').classList.remove('dangerBoader');
            }else{
                document.getElementById('comment_status').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }

        function formValidation(){
            isReturn = true;
            var title = document.getElementById('title').value;
            var details = document.getElementById('details').value;
            var deployment_target_id = document.getElementById('deployment_target_id').value;
            var priority = document.getElementById('priority').value;
            var assign_user_id = document.getElementById('assign_user_id').value;
            var version_id = document.getElementById('version_id').value;
            var modules_id = document.getElementById('modules_id').value;
            var test_case_id = document.getElementById('test_case_id').value;

            if(version_id){
                document.getElementById('version_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('version_id').classList.add('dangerBoader');
                isReturn = false;
            }

            if(modules_id){
                document.getElementById('modules_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('modules_id').classList.add('dangerBoader');
                isReturn = false;
            }

            if(test_case_id){
                document.getElementById('test_case_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('test_case_id').classList.add('dangerBoader');
                isReturn = false;
            }

            if(title){
                document.getElementById('title').classList.remove('dangerBoader');
            }else{
                document.getElementById('title').classList.add('dangerBoader');
                isReturn = false;
            }

            if(details){
                document.getElementById('details').classList.remove('dangerBoader');
            }else{
                document.getElementById('details').classList.add('dangerBoader');
                isReturn = false;
            }

            if(deployment_target_id){
                document.getElementById('deployment_target_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('deployment_target_id').classList.add('dangerBoader');
                isReturn = false;
            }

            if(priority){
                document.getElementById('priority').classList.remove('dangerBoader');
            }else{
                document.getElementById('priority').classList.add('dangerBoader');
                isReturn = false;
            }

            if(assign_user_id){
                document.getElementById('assign_user_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('assign_user_id').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }
        
        function openAddModel(){
            document.getElementById('version_id').classList.remove('dangerBoader');
            document.getElementById('modules_id').classList.remove('dangerBoader');
            document.getElementById('test_case_id').classList.remove('dangerBoader');
            document.getElementById('title').classList.remove('dangerBoader');
            document.getElementById('details').classList.remove('dangerBoader');
            document.getElementById('steps').classList.remove('dangerBoader');
            document.getElementById('priority').classList.remove('dangerBoader');
            document.getElementById('deployment_target_id').classList.remove('dangerBoader');
            document.getElementById('assign_user_id').classList.remove('dangerBoader');

            document.getElementById('modules_id').innerHTML = "";
            document.getElementById('test_case_id').innerHTML = "";

            document.getElementById('modal_header_id').innerHTML = "Add";
            document.getElementById('id').value = ""
            document.getElementById('version_id').value = default_version_id;
            document.getElementById('modules_id').value = "";
            document.getElementById('test_case_id').value = "";
            document.getElementById('title').value = "";
            document.getElementById('details').value = "";
            document.getElementById('steps').value = "";
            document.getElementById('priority').value = "";
            document.getElementById('image_link').value = "";
            document.getElementById('deployment_target_id').value = "";
            document.getElementById('assign_user_id').value = "";

            changeVersion();
            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){
            document.getElementById('version_id').classList.remove('dangerBoader');
            document.getElementById('modules_id').classList.remove('dangerBoader');
            document.getElementById('test_case_id').classList.remove('dangerBoader');
            document.getElementById('title').classList.remove('dangerBoader');
            document.getElementById('details').classList.remove('dangerBoader');
            document.getElementById('steps').classList.remove('dangerBoader');
            document.getElementById('priority').classList.remove('dangerBoader');
            document.getElementById('deployment_target_id').classList.remove('dangerBoader');
            document.getElementById('assign_user_id').classList.remove('dangerBoader');
            
            document.getElementById('modal_header_id').innerHTML = "Edit";
            document.getElementById('id').value = data.id;
            document.getElementById('version_id').value = data.version_id;
            document.getElementById('title').value = data.title;
            document.getElementById('details').value = data.details;
            document.getElementById('steps').value = data.steps;
            document.getElementById('priority').value = data.priority;
            document.getElementById('image_link').value = data.image_link;
            document.getElementById('deployment_target_id').value = data.deployment_target_id;
            document.getElementById('assign_user_id').value = data.assign_user_id;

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
                role_modal_body = role_modal_body + `<option value="`+val.id+`" `+selected+`>
                            `+val.name+`
                        </option>`;
              });
              document.getElementById('modules_id').innerHTML = role_modal_body;
            });

            var data1 = {};
            data1.version_id = data.version_id;
            data1.modules_id = data.modules_id;
            data1.project_id = {{$project_id}};

            $.get("{{route('common.test_case_list')}}", data1)
            .done(function( response ) {
              response = JSON.parse(response);
              var role_modal_body = `<option value="">Select Test Case</option>`;
              var selected = "";
              response.result.forEach(function(val){
                selected = (data.test_case_id == val.id)?'selected':'';
                role_modal_body = role_modal_body + `<option value="`+val.id+`" `+selected+`>
                            `+val.title+`
                        </option>`;
              });
              document.getElementById('test_case_id').innerHTML = role_modal_body;
            });

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();

        }

        function openChangeModel(data){
            document.getElementById('comment').classList.remove('dangerBoader');
            document.getElementById('comment_user_id').classList.remove('dangerBoader');
            document.getElementById('comment_status').classList.remove('dangerBoader');

            document.getElementById('comment').value = "";
            document.getElementById('comment_user_id').value = "";
            document.getElementById('issue_id').value = data.id;
            let modal = new bootstrap.Modal(document.getElementById('changeModel'));
            modal.show();
        }

        function getStatusName(status){
          var returnStatus = "";
          if(status ==1){
            returnStatus = "<span class='status active-s'><span>&#9679;</span> Active</span>";
          }else if(status ==2){
            returnStatus = "<span class='status inactive-s'><span>&#9679;</span> Inactive</span>";
          }else if(status ==3){
            returnStatus = "<span class='status verified-s'><span>&#9679;</span> Completed</span>";
          }else if(status ==4){
            returnStatus = "<span class='status unverified-s'><span>&#9679;</span> Review</span>";
          }
          return returnStatus;
        }

        function openViewModel(data1){
          var data = {};
          data.issue_id = data1.id;
          let modal = new bootstrap.Modal(document.getElementById('modelList'));
          modal.show();

          $.get("{{route('project.issues.assign_list')}}", data)
            .done(function( response ) {
              response = JSON.parse(response);
              var indexM = 1;
              var role_modal_body = ``;
              response.result.forEach(function(val){
                var datee = new Date(val.created_at);
                role_modal_body = role_modal_body + `<tr>
                    <td>`+indexM+`</td>
                    <td>`+val.first_name+` `+val.last_name+`</td>
                    <td>`+val.description+`</td>
                    <td>`+getStatusName(val.status)+`</td>
                    <td>`+datee.toLocaleDateString()+`</td>
                  </tr>`;
                  indexM = indexM+1;
              });
              document.getElementById('modelList_tbody').innerHTML = role_modal_body;
            });
        }

        // Status radio toggle for move modal
        document.querySelectorAll('.status-radio-item').forEach(function(item) {
            item.addEventListener('click', function() {
                this.closest('.status-radio-group').querySelectorAll('.status-radio-item').forEach(function(el) {
                    el.classList.remove('active');
                });
                this.classList.add('active');
                this.querySelector('input[type="radio"]').checked = true;
            });
        });
    </script>
@endsection