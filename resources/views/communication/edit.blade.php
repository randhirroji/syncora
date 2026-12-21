@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Communication</h2>
          <p>Edit and update communication details for your organization.</p>
          <div class="breadcrumb">Dashboard / Communication / Communication / Edit</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('communication.update')}}" method="post" onsubmit="return formValidation();">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Edit Communication</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="project_id">Project <span class="req">*</span></label>
                        <input type="hidden" name="project_id" id="project_id" value="{{$details->project_id}}">
                        <div class="form-input" id="project_id_div" onclick="clickProject('project_id');">
                                
                            @if($details->project_type)
                                @if($details->project_type == "Project")
                                  {{$details->project_name}}
                                @else
                                  {{$details->product_name}}
                                @endif
                            @else  
                              Select
                            @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="date">Date <span class="req">*</span></label>
                        <input class="form-input" id="date" name="date" type="text" placeholder=""  value="{{$details->date}}" />
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-field">
                        <label for="description">Description <span class="req">*</span></label>
                        <textarea class="form-textarea" id="description" name="description" rows="4">{{$details->description}}</textarea>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="communication_type_id">Type <span class="req">*</span></label>
                        <input type="hidden" name="communication_type_id" id="communication_type_id" value="{{$details->communication_type_id}}">
                        <div class="form-input" id="communication_type_id_div" onclick="clickContactPersonRole('communication_type_id');">
                            @if($details->communication_type_name)
                              {{$details->communication_type_name}}
                            @else  
                              Select
                            @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="flag">Flag <span class="req">*</span></label>
                        <input class="form-input" id="flag" name="flag" type="text" placeholder=""  value="{{$details->flag}}" />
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
    
    <!-- Modal -->
    <div class="modal fade" id="projectModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-earth-americas"></i>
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

            <input type="hidden" name="project_type" id="project_type" value="">

            <div class="app-modal-list">
              @foreach($project_list as $value)
                <label class="app-modal-item phone-country-item">
                  <span class="app-modal-item-name">
                    @if($value->project_type == "Project")
                      {{$value->project_name}}
                    @else
                      {{$value->product_name}}
                    @endif
                  </span>
                  <input type="radio" name="project" id="project_{{$value->id}}" value="{{$value->id}}">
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

    <div class="modal fade" id="company_roleModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-earth-americas"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select</h4>
                <p class="app-modal-subtitle">Choose from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search type..." name="person_roleSearch" id="person_roleSearch">
            </div>

            <input type="hidden" name="person_role_type" id="person_role_type" value="">

            <div class="app-modal-list">
              @foreach($communication_type_list as $value)
                <label class="app-modal-item person_role-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="person_role" id="person_role_{{$value->id}}" value="{{$value->id}}">
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectContactPersonRole();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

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
            var project_id = document.getElementById('project_id').value;
            var date = document.getElementById('date').value;
            var flag = document.getElementById('flag').value;
            var description = document.getElementById('description').value;
            var communication_type_id = document.getElementById('communication_type_id').value;

            if(project_id){
                document.getElementById('project_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('project_id_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(date){
                document.getElementById('date').classList.remove('dangerBoader');
            }else{
                document.getElementById('date').classList.add('dangerBoader');
                isReturn = false;
            }

            if(flag){
                document.getElementById('flag').classList.remove('dangerBoader');
            }else{
                document.getElementById('flag').classList.add('dangerBoader');
                isReturn = false;
            }

            if(description){
                document.getElementById('description').classList.remove('dangerBoader');
            }else{
                document.getElementById('description').classList.add('dangerBoader');
                isReturn = false;
            }

            if(communication_type_id){
                document.getElementById('communication_type_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('communication_type_id_div').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }
    </script>

    
    <script type="text/javascript">
        var projects = <?php echo json_encode($project_list);?>;
        function selectProject() {
            var project_type = document.getElementById('project_type').value;
            console.log(project_type);
            var selected = $('input[name="project"]:checked');
            var project = selected.val();
            var country_details = projects.find(item => item.id == project);

            console.log(country_details);
            if(country_details){

              var project_name = "";
              if(country_details.project_type == "Project"){
                  project_name = country_details.project_name;
              }else{
                  project_name = country_details.product_name;
              }
              document.getElementById(project_type+'_div').innerHTML = project_name;
              document.getElementById(project_type).value = country_details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('projectModal'));
              modal.hide();
              
            }else{
              alert('Please select project');
            }
            
          }

          function clickProject(index) {
            document.getElementById('project_type').value = index;
            modalGoal = new bootstrap.Modal(document.getElementById('projectModal'));
            modalGoal.show();
          }

          $('#projectSearch').on('keyup', function () {

              var value = $(this).val().toLowerCase();

              $('.project-item').each(function () {

                  var project = $(this).find('span').text().toLowerCase();

                  $(this).toggle(project.indexOf(value) > -1);

              });

          });

          document.querySelectorAll('.project-item').forEach(item => {
            item.addEventListener('click', function () {
              this.querySelector('input[type="radio"]').checked = true;
            });
          });
    </script>
    <script type="text/javascript">
        var company_role_list = <?php echo json_encode($communication_type_list);?>;
        function selectContactPersonRole() {
            var person_role_type = document.getElementById('person_role_type').value;
            console.log(person_role);
            var selected = $('input[name="person_role"]:checked');
            var person_role = selected.val();
            console.log(person_role);
            var company_role_details = company_role_list.find(item => item.id == person_role);

            console.log(company_role_details);
            if(company_role_details){
                console.log(person_role_type+'_div');
              document.getElementById(person_role_type+'_div').innerHTML = company_role_details.name;
              document.getElementById(person_role_type).value = company_role_details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('company_roleModal'));
              modal.hide();
              
            }else{
              alert('Please select role');
            }
            
          }

          function clickContactPersonRole(index) {
            document.getElementById('person_role_type').value = index;
            modalGoal = new bootstrap.Modal(document.getElementById('company_roleModal'));
            modalGoal.show();
          }

          $('#person_roleSearch').on('keyup', function () {

              var value = $(this).val().toLowerCase();

              $('.person_role-item').each(function () {

                  var person_role = $(this).find('span').text().toLowerCase();

                  $(this).toggle(person_role.indexOf(value) > -1);

              });

          });

          document.querySelectorAll('.person_role-item').forEach(item => {
            item.addEventListener('click', function () {
              this.querySelector('input[type="radio"]').checked = true;
            });
          });
    </script>

@endsection