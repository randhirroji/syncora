@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Project Related Access</h2>
          <p>Edit and update project related access details for your organization.</p>
          <div class="breadcrumb">Dashboard / Projects / Project Related Access / Edit</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('user_access.update')}}" method="post" onsubmit="return formValidation();">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Edit Project Related Access</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="user_id">User <span class="req">*</span></label>
                        <input type="hidden" name="user_id" id="user_id" value="{{$details->user_id}}">
                        <div class="form-input" id="user_id_div" onclick="clickUser('user_id');">
                          @if(isset($details->user_name) && $details->user_name)
                            {{$details->user_name}}
                          @else
                            Select User
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="project_id">Project <span class="req">*</span></label>
                        <input type="hidden" name="project_id" id="project_id" value="{{$details->project_id}}">
                        <div class="form-input" id="project_id_div" onclick="clickProject('project_id');">
                          @if(isset($details->project_name) && $details->project_name)
                            {{$details->project_name}}
                          @else
                            Select Project
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="name">Name <span class="req">*</span></label>
                        <input class="form-input" id="name" name="name" type="text" placeholder="" value="{{$details->name}}" />
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="date">Access Date <span class="req">*</span></label>
                        <input class="form-input" id="date" name="date" type="text" placeholder="" value="{{$details->date}}" />
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="access_link">Access Link</label>
                        <input class="form-input" id="access_link" name="access_link" type="text" placeholder="" value="{{$details->access_link}}" />
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="access_user_id">Access User Id</label>
                        <input class="form-input" id="access_user_id" name="access_user_id" type="text" placeholder="" value="{{$details->access_user_id}}" />
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="access_password">Access Password</label>
                        <input class="form-input" id="access_password" name="access_password" type="text" placeholder="" value="{{$details->access_password}}" />
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="assigned_by">Assigned By</label>
                        <input type="hidden" name="assigned_by" id="assigned_by" value="{{$details->assigned_by}}">
                        <div class="form-input" id="assigned_by_div" onclick="clickUser('assigned_by');">
                          @if(isset($details->assigned_by_name) && $details->assigned_by_name)
                            {{$details->assigned_by_name}}
                          @else
                            Select User
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-12">
                      <div class="form-field">
                        <label for="access_details">Description</label>
                        <textarea class="form-input" id="access_details" name="access_details" rows="4">{{$details->access_details}}</textarea>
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

    <!-- User Modal -->
    <div class="modal fade" id="userModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-user"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select User</h4>
                <p class="app-modal-subtitle">Choose a user from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search user..." name="userSearch" id="userSearch">
            </div>

            <input type="hidden" name="user_target" id="user_target" value="">

            <div class="app-modal-list">
              <label class="app-modal-item user-item">
                <span class="app-modal-item-name">None (Unassigned)</span>
                <input type="radio" name="user_radio" id="u_none" value="">
              </label>
              @foreach($user_list as $val)
                @php
                  $uName = (strtolower($val->title) != "other" && $val->title ? $val->title . ' ' : '') . $val->first_name . ' ' . $val->middle_name . ' ' . $val->last_name;
                @endphp
                <label class="app-modal-item user-item">
                  <span class="app-modal-item-name">{{trim($uName)}}</span>
                  <input type="radio" name="user_radio" id="u_{{$val->id}}" value="{{$val->id}}">
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectUser();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Project Modal -->
    <div class="modal fade" id="projectModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-diagram-project"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Project</h4>
                <p class="app-modal-subtitle">Choose a project from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search project..." name="projectSearch" id="projectSearch">
            </div>

            <input type="hidden" name="project_target" id="project_target" value="">

            <div class="app-modal-list">
              @foreach($project_list as $value)
                <label class="app-modal-item project-item">
                  <span class="app-modal-item-name">{{$value->project_name}}</span>
                  <input type="radio" name="project_radio" id="p_{{$value->id}}" value="{{$value->id}}" @if($details->project_id == $value->id) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectProject();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
    <script type="text/javascript">
        var users = <?php echo json_encode($user_list);?>;
        var projects = <?php echo json_encode($project_list);?>;

        /* User Modal JS */
        function selectUser() {
            var target = document.getElementById('user_target').value;
            var selected = $('input[name="user_radio"]:checked');
            var val = selected.val();

            if(val){
              var details = users.find(item => item.id == val);
              var u_title = (details.title && details.title.toLowerCase() != 'other') ? details.title + ' ' : '';
              var u_name = u_title + (details.first_name || '') + ' ' + (details.middle_name || '') + ' ' + (details.last_name || '');
              document.getElementById(target+'_div').innerHTML = u_name.trim();
              document.getElementById(target).value = details.id;
            }else{
              document.getElementById(target+'_div').innerHTML = 'Select User';
              document.getElementById(target).value = '';
            }

            var modal = bootstrap.Modal.getInstance(document.getElementById('userModal'));
            if(modal) modal.hide();
        }

        function clickUser(index) {
            document.getElementById('user_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="user_radio"][value="'+currentVal+'"]').prop('checked', true);
            }else{
                $('#u_none').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('userModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#userSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.user-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.user-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Project Modal JS */
        function selectProject() {
            var target = document.getElementById('project_target').value;
            var selected = $('input[name="project_radio"]:checked');
            var val = selected.val();
            var details = projects.find(item => item.id == val);

            if(details){
              document.getElementById(target+'_div').innerHTML = details.project_name;
              document.getElementById(target).value = details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('projectModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select project');
            }
        }

        function clickProject(index) {
            document.getElementById('project_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="project_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('projectModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#projectSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.project-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.project-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        $('#date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });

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
            var user_id = document.getElementById('user_id').value;
            var project_id = document.getElementById('project_id').value;
            var name = document.getElementById('name').value;
            var date = document.getElementById('date').value;

            if(user_id){
                document.getElementById('user_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('user_id_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(project_id){
                document.getElementById('project_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('project_id_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(name){
                document.getElementById('name').classList.remove('dangerBoader');
            }else{
                document.getElementById('name').classList.add('dangerBoader');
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
    </script>
@endsection