@extends('layouts.backend')


@section('css_after')
    <style type="text/css">
         /* Add new option */
        .add-option {
            margin: 9px 0 12px;
            border: 1px dashed #b58cff;
            border-radius: 6px;
            padding: 10px 12px;
            background: #fcfaff;
            display: flex;
            align-items: center;
            cursor: pointer;
            transition: .2s;
        }

        .add-option:hover {
            background: #f5efff;
        }

        .add-option-icon {
            width: 29px;
            height: 29px;
            border: 2px solid var(--primary);
            border-radius: 50%;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-size: 15px;
        }

        .add-option-title {
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .add-option-text {
            color: #96919e;
            font-size: 10px;
        }
    </style>

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Task</h2>
          <p>Edit and update task details for your organization.</p>
          <div class="breadcrumb">Dashboard / Organization / Task / Edit </div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('task.update')}}" method="post" enctype="multipart/form-data" onsubmit="return formValidation();">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Edit Task</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="financial_year_id">Financial Year <span class="req">*</span></label>
                        <input type="hidden" name="financial_year_id" id="financial_year_id" value="{{$details->financial_year_id}}">
                        <div class="form-input" id="financial_year_id_div" onclick="clickFinancialYear('financial_year_id');">
                          @if(isset($details->financial_year_title) && $details->financial_year_title)
                            {{$details->financial_year_title}}
                          @else  
                            Select Financial Year
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="goal_id">Goal <span class="req">*</span></label>
                        <input type="hidden" name="goal_id" id="goal_id" value="{{$details->goal_id}}">
                        <div class="form-input" id="goal_id_div" onclick="clickGoal('goal_id');">
                          @if(isset($details->goal_name) && $details->goal_name)
                            {{$details->goal_name}}
                          @else  
                            Select Goal
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="sub_goal_id">Sub Goal <span class="req">*</span></label>
                        <input type="hidden" name="sub_goal_id" id="sub_goal_id" value="{{$details->sub_goal_id}}">
                        <div class="form-input" id="sub_goal_id_div" onclick="clickSubGoal('sub_goal_id');">
                          @if(isset($details->sub_goal_name) && $details->sub_goal_name)
                            {{$details->sub_goal_name}}
                          @else  
                            Select Sub Goal
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="task">Task <span class="req">*</span></label>
                        <input class="form-input" id="task" type="text" name="task" placeholder="" value="{{$details->task}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="start_date">Start Date <span class="req">*</span></label>
                        <div class="date-input-wrapper">
                          <i class="fa-regular fa-calendar"></i>
                          <input class="form-input" id="start_date" name="start_date" type="text" placeholder="" value="{{$details->start_date}}" />
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="end_date">End Date <span class="req">*</span></label>
                        <div class="date-input-wrapper">
                          <i class="fa-regular fa-calendar"></i>
                          <input class="form-input" id="end_date" name="end_date" type="text" placeholder="" value="{{$details->end_date}}" />
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-field">
                        <label for="description">Description</label>
                        <textarea class="form-input" rows="4" id="description" name="description">{{$details->description}}</textarea>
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

    <!-- Modal to Add New Goal -->
    <div class="modal fade" id="openGoalModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-bullseye"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Add New Goal</h4>
                <p class="app-modal-subtitle">Create a new goal for the selected financial year</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" onclick="closeGoalModal();">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form onsubmit="return goalFormValidation();">
            @csrf
            <div class="app-modal-body">
              <div class="form-field">
                <label for="goal_name">Goal Name <span class="req">*</span></label>
                <input class="form-input" id="goal_name" type="text" name="name" placeholder="Enter goal name" />
              </div>
              <div class="form-field mt-3">
                <label for="goal_description">Description</label>
                <input class="form-input" id="goal_description" type="text" name="description" placeholder="Enter description" />
              </div>
              <div class="form-field mt-3">
                <label for="goal_start_date">Start Date <span class="req">*</span></label>
                <div class="date-input-wrapper">
                  <i class="fa-regular fa-calendar"></i>
                  <input class="form-input" id="goal_start_date" type="text" name="start_date" />
                </div>
              </div>
              <div class="form-field mt-3">
                <label for="goal_end_date">End Date <span class="req">*</span></label>
                <div class="date-input-wrapper">
                  <i class="fa-regular fa-calendar"></i>
                  <input class="form-input" id="goal_end_date" type="text" name="end_date" />
                </div>
              </div>
              <div class="app-modal-error" id="goal_modal_error"></div>
            </div>
            <div class="app-modal-footer login-location-actions">
              <button type="button" class="login-error-btn-outline" onclick="closeGoalModal();">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Goal
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal to Add New Sub Goal -->
    <div class="modal fade" id="openSubGoalModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-list-check"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Add New Sub Goal</h4>
                <p class="app-modal-subtitle">Create a new sub goal entry</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" onclick="closeSubGoalModal();">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form onsubmit="return goalSubFormValidation();">
            @csrf
            <div class="app-modal-body">
              <div class="form-field">
                <label for="sub_goal_name">Name <span class="req">*</span></label>
                <input class="form-input" id="sub_goal_name" type="text" name="sub_goal_name" placeholder="Enter sub goal name" />
              </div>
              <div class="form-field mt-3">
                <label for="sub_goal_description">Description</label>
                <input class="form-input" id="sub_goal_description" type="text" name="sub_goal_description" placeholder="Enter description" />
              </div>
              <div class="form-field mt-3">
                <label for="sub_goal_start_date">Start Date <span class="req">*</span></label>
                <div class="date-input-wrapper">
                  <i class="fa-regular fa-calendar"></i>
                  <input class="form-input" id="sub_goal_start_date" type="text" name="sub_goal_start_date" />
                </div>
              </div>
              <div class="form-field mt-3">
                <label for="sub_goal_end_date">End Date <span class="req">*</span></label>
                <div class="date-input-wrapper">
                  <i class="fa-regular fa-calendar"></i>
                  <input class="form-input" id="sub_goal_end_date" type="text" name="sub_goal_end_date" />
                </div>
              </div>
              <div class="app-modal-error" id="sub_goal_modal_error"></div>
            </div>
            <div class="app-modal-footer login-location-actions">
              <button type="button" class="login-error-btn-outline" onclick="closeSubGoalModal();">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Sub Goal
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Financial Year Modal -->
    <div class="modal fade" id="financialYearModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-calendar-days"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Financial Year</h4>
                <p class="app-modal-subtitle">Choose a financial year from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search financial year..." name="financialYearSearch" id="financialYearSearch">
            </div>

            <input type="hidden" name="financial_year_type" id="financial_year_type" value="">

            <div class="app-modal-list">
              @foreach($financial_year_list as $value)
                <label class="app-modal-item financial-year-item">
                  <span class="app-modal-item-name">{{$value->title}}</span>
                  <input type="radio" name="financial_year_radio" id="fy_{{$value->id}}" value="{{$value->id}}" @if($value->id == $details->financial_year_id) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectFinancialYear();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Goal Modal -->
    <div class="modal fade" id="goalModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-bullseye"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Goal</h4>
                <p class="app-modal-subtitle">Choose a goal from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search goal..." name="goalSearch" id="goalSearch">
            </div>

            <input type="hidden" name="goal_type" id="goal_type" value="">

            <div class="app-modal-list" id="goal_list_container">
              @foreach($goal_list as $value)
                <label class="app-modal-item goal-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="goal_radio" id="g_{{$value->id}}" value="{{$value->id}}" @if($value->id == $details->goal_id) checked @endif>
                </label>
              @endforeach
            </div>
            <!-- Add New Option -->
            <div class="add-option" id="addNewOption" onclick="openAddNewGoal();">
                <div class="add-option-icon">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <div>
                    <div class="add-option-title">
                        Add New Option
                    </div>
                    <div class="add-option-text">
                        Create a new goal
                    </div>
                </div>
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectGoal();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Sub Goal Modal -->
    <div class="modal fade" id="subGoalModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-list-check"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Sub Goal</h4>
                <p class="app-modal-subtitle">Choose a sub goal from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search sub goal..." name="subGoalSearch" id="subGoalSearch">
            </div>

            <input type="hidden" name="sub_goal_type" id="sub_goal_type" value="">

            <div class="app-modal-list" id="sub_goal_list_container">
              @foreach($sub_goal_list as $value)
                <label class="app-modal-item sub-goal-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="sub_goal_radio" id="sg_{{$value->id}}" value="{{$value->id}}" @if($value->id == $details->sub_goal_id) checked @endif>
                </label>
              @endforeach
            </div>
            <!-- Add New Option -->
            <div class="add-option" id="addNewOption" onclick="openAddNewSubGoal();">
                <div class="add-option-icon">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <div>
                    <div class="add-option-title">
                        Add New Option
                    </div>
                    <div class="add-option-text">
                        Create a new goal
                    </div>
                </div>
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectSubGoal();"><i class="fa-solid fa-check"></i> Select</button>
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

        function closeGoalModal(){
            $('#openGoalModal').modal('hide');
        }

        function closeSubGoalModal(){
            $('#openSubGoalModal').modal('hide');
        }

        function openAddNewGoal(){
            var financial_year_id = document.getElementById('financial_year_id').value;
            if(!financial_year_id){
                alert("Please select financial year first");
                return;
            }
            var modal = bootstrap.Modal.getInstance(document.getElementById('goalModal'));
            if(modal) modal.hide();
            $('#openGoalModal').modal('show');
        }

        function openAddNewSubGoal(){
            var goal_id = document.getElementById('goal_id').value;
            if(!goal_id){
                alert("Please select goal first");
                return;
            }
            var modal = bootstrap.Modal.getInstance(document.getElementById('subGoalModal'));
            if(modal) modal.hide();
            $('#openSubGoalModal').modal('show');
        }

        function goalFormValidation() {
            $('#goal_modal_error').html("");
            var isReturn = true;
            var financial_year_id = document.getElementById('financial_year_id').value;
            var goal_name = document.getElementById('goal_name').value;
            var goal_description = document.getElementById('goal_description').value;
            var goal_start_date = document.getElementById('goal_start_date').value;
            var goal_end_date = document.getElementById('goal_end_date').value;
            var company_id = {{session()->get('pmz_user_company_id')}};

            if(goal_name){
                document.getElementById('goal_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('goal_name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(goal_start_date){
                document.getElementById('goal_start_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('goal_start_date').classList.add('dangerBoader');
                isReturn = false;
            }

            if(goal_end_date){
                document.getElementById('goal_end_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('goal_end_date').classList.add('dangerBoader');
                isReturn = false;
            }
            
            if(isReturn){
                $.post("{{route('api.goal.add')}}", {
                    financial_year_id: financial_year_id,
                    company_id: company_id,
                    goal_name: goal_name,
                    goal_description: goal_description,
                    goal_start_date: goal_start_date,
                    goal_end_date: goal_end_date
                }, function(response, status) {
                    if (status === "success") {
                        response = JSON.parse(response);
                        if(response.status == 200){
                            let iHtml = '';
                            response.data.forEach(val => {
                                let checked = (val.id == response.latest_data.id) ? 'checked' : '';
                                iHtml += `<label class="app-modal-item goal-item">
                                    <span class="app-modal-item-name">${val.name}</span>
                                    <input type="radio" name="goal_radio" id="g_${val.id}" value="${val.id}" ${checked}>
                                  </label>`;
                            });
                            $('#goal_list_container').html(iHtml);
                            goals = response.data;
                            document.getElementById('goal_id').value = response.latest_data.id;
                            document.getElementById('goal_id_div').innerHTML = response.latest_data.name;
                            $('#openGoalModal').modal('hide');
                        }else{
                            $('#goal_modal_error').html(response.message);
                        }
                    }
                });
            }
            return false;
        }

        function goalSubFormValidation() {
            $('#sub_goal_modal_error').html("");
            var isReturn = true;
            var financial_year_id = document.getElementById('financial_year_id').value;
            var goal_id = document.getElementById('goal_id').value;
            var sub_goal_name = document.getElementById('sub_goal_name').value;
            var sub_goal_description = document.getElementById('sub_goal_description').value;
            var sub_goal_start_date = document.getElementById('sub_goal_start_date').value;
            var sub_goal_end_date = document.getElementById('sub_goal_end_date').value;
            var company_id = {{session()->get('pmz_user_company_id')}};

            if(sub_goal_name){
                document.getElementById('sub_goal_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('sub_goal_name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(sub_goal_start_date){
                document.getElementById('sub_goal_start_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('sub_goal_start_date').classList.add('dangerBoader');
                isReturn = false;
            }

            if(sub_goal_end_date){
                document.getElementById('sub_goal_end_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('sub_goal_end_date').classList.add('dangerBoader');
                isReturn = false;
            }
            
            if(isReturn){
                $.post("{{route('api.sub_goal.add')}}", {
                    financial_year_id: financial_year_id,
                    goal_id: goal_id,
                    company_id: company_id,
                    sub_goal_name: sub_goal_name,
                    sub_goal_description: sub_goal_description,
                    sub_goal_start_date: sub_goal_start_date,
                    sub_goal_end_date: sub_goal_end_date
                }, function(response, status) {
                    if (status === "success") {
                        response = JSON.parse(response);
                        if(response.status == 200){
                            let iHtml = '';
                            response.data.forEach(val => {
                                let checked = (val.id == response.latest_data.id) ? 'checked' : '';
                                iHtml += `<label class="app-modal-item sub-goal-item">
                                    <span class="app-modal-item-name">${val.name}</span>
                                    <input type="radio" name="sub_goal_radio" id="sg_${val.id}" value="${val.id}" ${checked}>
                                  </label>`;
                            });
                            $('#sub_goal_list_container').html(iHtml);
                            sub_goals = response.data;
                            document.getElementById('sub_goal_id').value = response.latest_data.id;
                            document.getElementById('sub_goal_id_div').innerHTML = response.latest_data.name;
                            $('#openSubGoalModal').modal('hide');
                        }else{
                            $('#sub_goal_modal_error').html(response.message);
                        }
                    }
                });
            }
            return false;
        }

        function formValidation() {
            isReturn = true;
            var financial_year_id = document.getElementById('financial_year_id').value;
            var goal_id = document.getElementById('goal_id').value;
            var sub_goal_id = document.getElementById('sub_goal_id').value;
            var task = document.getElementById('task').value;
            var start_date = document.getElementById('start_date').value;
            var end_date = document.getElementById('end_date').value;

            if(financial_year_id){
                document.getElementById('financial_year_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('financial_year_id_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(goal_id){
                document.getElementById('goal_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('goal_id_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(sub_goal_id){
                document.getElementById('sub_goal_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('sub_goal_id_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(task){
                document.getElementById('task').classList.remove('dangerBoader');
            }else{
                document.getElementById('task').classList.add('dangerBoader');
                isReturn = false;
            }

            if(start_date){
                document.getElementById('start_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('start_date').classList.add('dangerBoader');
                isReturn = false;
            }

            if(end_date){
                document.getElementById('end_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('end_date').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }
    </script>
    <script type="text/javascript">
        var financial_years = <?php echo json_encode($financial_year_list);?>;
        var goals = <?php echo json_encode($goal_list);?>;
        var sub_goals = <?php echo json_encode($sub_goal_list);?>;

        function changeFinancialYear(){
            var data = {};
            data.financial_year_id = document.getElementById('financial_year_id').value;

            $.get("{{route('common.goal_list')}}", data)
              .done(function( response ) {
                response = JSON.parse(response);
                goals = response.result;
                var goal_modal_body = ``;
                response.result.forEach(function(val){
                  goal_modal_body += `<label class="app-modal-item goal-item">
                        <span class="app-modal-item-name">${val.name}</span>
                        <input type="radio" name="goal_radio" id="g_${val.id}" value="${val.id}">
                      </label>`;
                });
                document.getElementById('goal_list_container').innerHTML = goal_modal_body;
              });
        }

        function changeGoal(){
            var data = {};
            data.goal_id = document.getElementById('goal_id').value;

            $.get("{{route('common.sub_goal_list')}}", data)
              .done(function( response ) {
                response = JSON.parse(response);
                sub_goals = response.result;
                var sub_goal_modal_body = ``;
                response.result.forEach(function(val){
                  sub_goal_modal_body += `<label class="app-modal-item sub-goal-item">
                        <span class="app-modal-item-name">${val.name}</span>
                        <input type="radio" name="sub_goal_radio" id="sg_${val.id}" value="${val.id}">
                      </label>`;
                });
                document.getElementById('sub_goal_list_container').innerHTML = sub_goal_modal_body;
              });
        }

        /* Financial Year Modal JS */
        function selectFinancialYear() {
            var fy_type = document.getElementById('financial_year_type').value;
            var selected = $('input[name="financial_year_radio"]:checked');
            var fy = selected.val();
            var fy_details = financial_years.find(item => item.id == fy);

            if(fy_details){
              document.getElementById(fy_type+'_div').innerHTML = fy_details.title;
              document.getElementById(fy_type).value = fy_details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('financialYearModal'));
              if(modal) modal.hide();

              changeFinancialYear();
              document.getElementById('goal_id_div').innerHTML = "Select Goal";
              document.getElementById('goal_id').value = "";
              document.getElementById('sub_goal_id_div').innerHTML = "Select Sub Goal";
              document.getElementById('sub_goal_id').value = "";
            }else{
              alert('Please select financial year');
            }
        }

        function clickFinancialYear(index) {
            document.getElementById('financial_year_type').value = index;
            let modalObj = new bootstrap.Modal(document.getElementById('financialYearModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#financialYearSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.financial-year-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.financial-year-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Goal Modal JS */
        function selectGoal() {
            var g_type = document.getElementById('goal_type').value;
            var selected = $('input[name="goal_radio"]:checked');
            var g = selected.val();

            if(g === "0" || g === 0){
                openAddNewGoal();
                return;
            }

            var g_details = goals.find(item => item.id == g);

            if(g_details){
              document.getElementById(g_type+'_div').innerHTML = g_details.name;
              document.getElementById(g_type).value = g_details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('goalModal'));
              if(modal) modal.hide();

              changeGoal();
              document.getElementById('sub_goal_id_div').innerHTML = "Select Sub Goal";
              document.getElementById('sub_goal_id').value = "";
            }else{
              alert('Please select goal');
            }
        }

        function clickGoal(index) {
            var financial_year_id = document.getElementById('financial_year_id').value;
            if(!financial_year_id){
                alert("Please select financial year first");
                return;
            }
            document.getElementById('goal_type').value = index;
            let modalObj = new bootstrap.Modal(document.getElementById('goalModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#goalSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.goal-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.goal-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Sub Goal Modal JS */
        function selectSubGoal() {
            var sg_type = document.getElementById('sub_goal_type').value;
            var selected = $('input[name="sub_goal_radio"]:checked');
            var sg = selected.val();

            if(sg === "0" || sg === 0){
                openAddNewSubGoal();
                return;
            }

            var sg_details = sub_goals.find(item => item.id == sg);

            if(sg_details){
              document.getElementById(sg_type+'_div').innerHTML = sg_details.name;
              document.getElementById(sg_type).value = sg_details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('subGoalModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select sub goal');
            }
        }

        function clickSubGoal(index) {
            var goal_id = document.getElementById('goal_id').value;
            if(!goal_id){
                alert("Please select goal first");
                return;
            }
            document.getElementById('sub_goal_type').value = index;
            let modalObj = new bootstrap.Modal(document.getElementById('subGoalModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#subGoalSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.sub-goal-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.sub-goal-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        $('#start_date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });
        $('#end_date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });
        $('#goal_start_date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });
        $('#goal_end_date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });
        $('#sub_goal_start_date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });
        $('#sub_goal_end_date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });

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