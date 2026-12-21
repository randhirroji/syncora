@extends('layouts.backend')


@section('css_after')
    <style type="text/css">
        
    </style>

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Time sheet</h2>
          <p>Edit and update time sheet details for your organization.</p>
          <div class="breadcrumb">Dashboard / Timesheets / Time Sheet / Edit</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('user_time_sheet.update')}}" method="post"  enctype="multipart/form-data" onsubmit="return formValidation();">
          @csrf
                    <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Edit Time sheet</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    
                    <div class="col-sm-4">
                      <div class="form-field">
                        <label for="work_type_id">Work Type </label>
                        <select class="form-input " id="work_type_id" name="work_type_id" onchange="changeWorkType();">
                            <option value="">Select</option>
                            <option value="project" @if('project' == $details->work_type_id) selected @endif>Project</option>
                            <option value="product" @if('product' == $details->work_type_id) selected @endif>Product</option>
                            <option value="training" @if('training' == $details->work_type_id) selected @endif>Training</option>
                            <option value="rnd" @if('rnd' == $details->work_type_id) selected @endif>RND</option>
                            <option value="activity" @if('activity' == $details->work_type_id) selected @endif>Activity</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-sm-4" id="project_id_div" style="display: none;">
                      <div class="form-field">
                        <label for="project_id">Project</label>
                        <select class="form-input" id="project_id" name="project_id" onchange="changeProject();">
                            <option value="">Select</option>
                            @foreach($project_list as $key => $value)
                                <option value="{{$value->id}}"  @if($value->id == $details->project_id) selected @endif>
                                    @if($value->project_type == "Project")
                                        {{$value->project_name}}
                                    @else
                                        {{$value->product_name}}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                      </div>
                    </div>
                    <div class="col-sm-4" id="product_id_div" style="display: none;">
                      <div class="form-field">
                        <label for="product_id">Product</label>
                        <select class="form-input" id="product_id" name="product_id" onchange="changeProduct();">
                            <option value="">Select</option>
                            @foreach($product_list as $key => $value)
                                <option value="{{$value->id}}"  @if($value->id == $details->product_id) selected @endif>
                                    @if($value->project_type == "Project")
                                        {{$value->project_name}}
                                    @else
                                        {{$value->product_name}}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                      </div>
                    </div>
                    <div class="col-sm-4" id="project_version_id_div" style="display: none;">
                      <div class="form-field">
                        <label for="project_version_id">Version </label>
                        <select class="form-input " id="project_version_id" name="project_version_id" onchange="changeVersion();">
                            <option value="">Select</option>
                            @foreach($version_list as $key => $value)
                                <option value="{{$value->id}}"  @if($value->id == $details->project_version_id) selected @endif>{{$value->version_name}}</option>
                            @endforeach

                        </select>
                      </div>
                    </div>
                    <div class="col-sm-4" id="project_module_id_div" style="display: none;">
                      <div class="form-field">
                        <label for="project_module_id">Project module </label>
                        <select class="form-input " id="project_module_id" name="project_module_id" onchange="changeModule();">
                            <option value="">Select</option>
                            @foreach($modules_list as $key => $value)
                                <option value="{{$value->id}}"  @if($value->id == $details->project_module_id) selected @endif>{{$value->name}}</option>
                            @endforeach

                        </select>
                      </div>
                    </div>
                    <div class="col-sm-4" id="project_rnd_id_div" style="display: none;">
                      <div class="form-field">
                        <label for="project_rnd_id">Project Rnd </label>
                        <select class="form-input " id="project_rnd_id" name="project_rnd_id">
                            <option value="">Select</option>
                            @foreach($project_rnd_list as $key => $value)
                                <option value="{{$value->id}}"  @if($value->id == $details->project_rnd_id) selected @endif>{{$value->title}}</option>
                            @endforeach

                        </select>
                      </div>
                    </div>
                    <div class="col-sm-4" id="project_developent_id_div" style="display: none;">
                      <div class="form-field">
                        <label for="project_developent_id">Project Development </label>
                        <select class="form-input " id="project_developent_id" name="project_developent_id">
                            <option value="">Select</option>
                            @foreach($developent_list as $key => $value)
                                <option value="{{$value->id}}"  @if($value->id == $details->project_developent_id) selected @endif>{{$value->title}}</option>
                            @endforeach

                        </select>
                      </div>
                    </div>
                    <div class="col-sm-4" id="project_issue_id_div" style="display: none;">
                      <div class="form-field">
                        <label for="project_issue_id">Project Issue </label>
                        <select class="form-input " id="project_issue_id" name="project_issue_id">
                            <option value="">Select</option>
                            @foreach($project_issue_list as $key => $value)
                                <option value="{{$value->id}}"  @if($value->id == $details->project_issue_id) selected @endif>{{$value->title}}</option>
                            @endforeach

                        </select>
                      </div>
                    </div>
                    <div class="col-sm-4" id="project_change_request_id_div" style="display: none;">
                      <div class="form-field">
                        <label for="project_change_request_id">Project Change Request </label>
                        <select class="form-input " id="project_change_request_id" name="project_change_request_id">
                            <option value="">Select</option>
                            @foreach($project_change_request_list as $key => $value)
                                <option value="{{$value->id}}"  @if($value->id == $details->project_change_request_id) selected @endif>{{$value->title}}</option>
                            @endforeach

                        </select>
                      </div>
                    </div>
                    <div class="col-sm-4" id="training_id_div" style="display: none;">
                      <div class="form-field">
                        <label for="training_id">Training</label>
                        <select class="form-input" id="training_id" name="training_id">
                            <option value="">Select</option>
                            @foreach($training_list as $key => $value)
                                <option value="{{$value->id}}"  @if($value->id == $details->training_id) selected @endif>{{$value->title}}</option>
                            @endforeach
                        </select>
                      </div>
                    </div>
                    <div class="col-sm-4" id="rnd_id_div" style="display: none;">
                      <div class="form-field">
                        <label for="rnd_id">RND </label>
                        <select class="form-input" id="rnd_id" name="rnd_id">
                            <option value="">Select</option>
                            @foreach($rnd_list as $key => $value)
                                <option value="{{$value->id}}"  @if($value->id == $details->rnd_id) selected @endif>{{$value->title}}</option>
                            @endforeach
                        </select>
                      </div>
                    </div>
                    <div class="col-sm-4" id="activity_id_div" style="display: none;">
                      <div class="form-field">
                        <label for="activity_id">Activity</label>
                        <select class="form-input" id="activity_id" name="activity_id">
                            <option value="">Select</option>
                            @foreach($activity_list as $key => $value)
                                <option value="{{$value->id}}"  @if($value->id == $details->activity_id) selected @endif>{{$value->title}}</option>
                            @endforeach
                        </select>
                      </div>
                    </div>
                        <div class="w-100"></div>
                    <div class="col-sm-4">
                      <div class="form-field">
                        <label for="time_sheet_type_id">Type <span class="text-danger">*</span></label>
                        <select class="form-input" id="time_sheet_type_id" name="time_sheet_type_id">
                            <option value="">Select</option>
                            @foreach($time_sheet_type_list as $key => $value)
                                <option value="{{$value->id}}"  @if($value->id == $details->time_sheet_type_id) selected @endif>{{$value->name}}</option>
                            @endforeach
                        </select>
                      </div>
                    </div>
                    <div class="col-sm-4">
                      <div class="form-field">
                        <label for="sheet_date">Date <span class="text-danger">*</span></label>
                        <input class="form-input" id="sheet_date" type="text" name="sheet_date" placeholder=""  value="{{$details->sheet_date}}" />
                      </div>
                    </div>
                    <div class="col-sm-2">
                      <div class="form-field">
                        <label for="hours">Hours <span class="text-danger">*</span></label>
                        <select  class="form-input" id="hours" name="hours">
                            <option value="">Select</option>
                            @for($i=1;$i<=20;$i++)
                                <option value="{{$i}}"  @if($i == $details->hours) selected @endif>{{$i}}</option>
                            @endfor
                        </select>
                      </div>
                    </div>
                    <div class="col-sm-2">
                      <div class="form-field">
                        <label for="minutes">Minutes</label>
                        <select  class="form-input" id="minutes" name="minutes">
                            <option value="">Select</option>
                            @for($i=1;$i<=60;$i++)
                                <option value="{{$i}}"  @if($i == $details->minutes) selected @endif>{{$i}}</option>
                            @endfor
                        </select>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-field">
                        <label for="title">Title <span class="req">*</span></label>
                        <input type="text" class="form-input" id="title" name="title" value="{{$details->title}}">
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-field">
                        <label for="description">Description  <span class="req">*</span></label>
                        <textarea class="form-textarea" id="description" name="description" rows="4">{{$details->description}}</textarea>
                      </div>
                    </div>
                    
                    <div class="col-md-6">
                      <div class="form-field">
                        <label>Status</label>
                        <div class="status-radio-group">
                          <label class="status-radio-item form-input @if($details->status == 1) active @endif" for="status_active">
                            <input type="radio" id="status_active" name="status" value="1" @if($details->status == 1) checked @endif>
                            <span class="status-radio-circle green"></span>
                            <span class="status-radio-label">Active</span>
                          </label>
                          <label class="status-radio-item form-input @if($details->status == 0) active @endif" for="status_inactive">
                            <input type="radio" id="status_inactive" name="status" value="0" @if($details->status == 0) checked @endif>
                            <span class="status-radio-circle red"></span>
                            <span class="status-radio-label">Inactive</span>
                          </label>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>

          <div class="company-profile-footer">
            <div class="s-card security-notice">
              <i class="fa-solid fa-shield-halved"></i> Your information is secure and encrypted.
            </div>
            <div class="company-actions">
              <button type="submit" class="btn btn-primary">Submit <i class="fa-solid fa-arrow-right"></i></button>
            </div>
          </div>

          <div class="mb-5">&nbsp;</div>
        </form>
    </section>

@endsection


@section('js_after')
    
    <script type="text/javascript">
        document.querySelectorAll('.status-radio-item input[type="radio"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.status-radio-item').forEach(function(item) {
                    item.classList.remove('active');
                });
                this.closest('.status-radio-item').classList.add('active');
            });
        });
        function formValidation() {
            isReturn = true;
            var sheet_date = document.getElementById('sheet_date').value;
            var hours = document.getElementById('hours').value;
            var title = document.getElementById('title').value;
            var description = document.getElementById('description').value;

            if(sheet_date){
                document.getElementById('sheet_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('sheet_date').classList.add('dangerBoader');
                isReturn = false;
            }

            if(hours){
                document.getElementById('hours').classList.remove('dangerBoader');
            }else{
                document.getElementById('hours').classList.add('dangerBoader');
                isReturn = false;
            }

            if(title){
                document.getElementById('title').classList.remove('dangerBoader');
            }else{
                document.getElementById('title').classList.add('dangerBoader');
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
    </script>
    <script type="text/javascript">

        function changeWorkType(){
            var work_type_id = document.getElementById('work_type_id').value;
            console.log(work_type_id);
            document.getElementById('project_id_div').style.display = "none";
            document.getElementById('product_id_div').style.display = "none";
            document.getElementById('project_version_id_div').style.display = "none";
            document.getElementById('project_module_id_div').style.display = "none";
            document.getElementById('project_rnd_id_div').style.display = "none";
            document.getElementById('project_developent_id_div').style.display = "none";
            document.getElementById('project_issue_id_div').style.display = "none";
            document.getElementById('project_change_request_id_div').style.display = "none";
            document.getElementById('training_id_div').style.display = "none";
            document.getElementById('rnd_id_div').style.display = "none";
            document.getElementById('activity_id_div').style.display = "none";

            if(work_type_id == "project"){
                document.getElementById('project_id_div').style.display = "block";
                document.getElementById('project_version_id_div').style.display = "block";
                document.getElementById('project_module_id_div').style.display = "block";
                document.getElementById('project_rnd_id_div').style.display = "block";
                document.getElementById('project_developent_id_div').style.display = "block";
                document.getElementById('project_issue_id_div').style.display = "block";
                document.getElementById('project_change_request_id_div').style.display = "block";
            }else if(work_type_id == "product"){
                document.getElementById('product_id_div').style.display = "block";
                document.getElementById('project_version_id_div').style.display = "block";
                document.getElementById('project_module_id_div').style.display = "block";
                document.getElementById('project_rnd_id_div').style.display = "block";
                document.getElementById('project_developent_id_div').style.display = "block";
                document.getElementById('project_issue_id_div').style.display = "block";
                document.getElementById('project_change_request_id_div').style.display = "block";
                
            }else if(work_type_id == "training"){
                document.getElementById('training_id_div').style.display = "block";
            }else if(work_type_id == "rnd"){
                document.getElementById('rnd_id_div').style.display = "block";
            }else if(work_type_id == "activity"){
                document.getElementById('activity_id_div').style.display = "block";
            }
        }

        function changeProject() {
            var data = {};
            data.project_id = document.getElementById('project_id').value;

            $.get("{{route('common.version_list')}}", data)
              .done(function( response ) {
                console.log(response);
                response = JSON.parse(response);
                
                var role_modal_body = `<option value="">Select</option>`;
                response.result.forEach(function(val){
                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+val.version_name+`
                  </option>`
                });
                document.getElementById('project_version_id').innerHTML = role_modal_body;
              });
        }

        function changeProduct() {
            var data = {};
            data.project_id = document.getElementById('product_id').value;

            $.get("{{route('common.version_list')}}", data)
              .done(function( response ) {
                console.log(response);
                response = JSON.parse(response);
                
                var role_modal_body = `<option value="">Select</option>`;
                response.result.forEach(function(val){
                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+val.version_name+`
                  </option>`
                });
                document.getElementById('project_version_id').innerHTML = role_modal_body;
              });
        }

        function changeVersion() {
            var data = {};
            data.project_id = document.getElementById('product_id').value;
            data.version_id = document.getElementById('project_version_id').value;

            $.get("{{route('common.modules_list')}}", data)
              .done(function( response ) {
                console.log(response);
                response = JSON.parse(response);
                
                var role_modal_body = `<option value="">Select</option>`;
                response.result.forEach(function(val){
                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+val.name+`
                  </option>`
                });
                document.getElementById('project_module_id').innerHTML = role_modal_body;
              });
        }

        function changeModule() {
            var data = {};
            data.project_id = document.getElementById('product_id').value;
            data.version_id = document.getElementById('project_version_id').value;
            data.module_id = document.getElementById('project_module_id').value;

            $.get("{{route('common.project.rnd_list')}}", data)
              .done(function( response ) {
                console.log(response);
                response = JSON.parse(response);
                
                var role_modal_body = `<option value="">Select</option>`;
                response.result.forEach(function(val){
                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+val.title+`
                  </option>`
                });
                document.getElementById('project_rnd_id').innerHTML = role_modal_body;
              });

            $.get("{{route('common.project.issue_list')}}", data)
              .done(function( response ) {
                console.log(response);
                response = JSON.parse(response);
                
                var role_modal_body = `<option value="">Select</option>`;
                response.result.forEach(function(val){
                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+val.title+`
                  </option>`
                });
                document.getElementById('project_issue_id').innerHTML = role_modal_body;
              });

            $.get("{{route('common.project.change_request_list')}}", data)
              .done(function( response ) {
                console.log(response);
                response = JSON.parse(response);
                
                var role_modal_body = `<option value="">Select</option>`;
                response.result.forEach(function(val){
                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+val.title+`
                  </option>`
                });
                document.getElementById('project_change_request_id').innerHTML = role_modal_body;
              });

            // $.get("{{route('common.project.developent_list')}}", data)
            //   .done(function( response ) {
            //     console.log(response);
            //     response = JSON.parse(response);
                
            //     var role_modal_body = `<option value="">Select</option>`;
            //     response.result.forEach(function(val){
            //       role_modal_body = role_modal_body + `<option value="`+val.id+`">
            //         `+val.title+`
            //       </option>`
            //     });
            //     document.getElementById('project_rnd_id').innerHTML = role_modal_body;
            //   });
        }

        $(document).ready(function () {
    
            changeWorkType();
            
        });
    </script>

    <script type="text/javascript">
        
        $('#sheet_date').datepicker({
            autoclose: true,
            format: "yyyy-mm-dd"
        });

        $('#sheet_date').datepicker('setDate', 'now');
    </script>

@endsection