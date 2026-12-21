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
          <h2>Add Users Management</h2>
          <p>Create and configure new user accounts for your organization.</p>
          <div class="breadcrumb">Dashboard / Users / Add Users</div>
        </div>
    </section>

    <section class="company-profile-content">
        <form action="{{route('employee.save')}}" method="post" onsubmit="return formValidation();">
            @csrf
            <div id="page_1">
                <div class="row g-4">
                    <div class="col-xl-12">
                        <div class="s-card form-card">
                            <h3>Personal Information</h3>
                            <div class="form-grid">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="form-field">
                                            <label for="role_id">Role <span class="req">*</span></label>
                                            <input type="hidden" name="role_id" id="role_id" value="">
                                            <div class="form-input" id="role_id_div" onclick="clickRole('role_id');">
                                                Select Role
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-field">
                                            <label for="branch_id">Branch <span class="req">*</span></label>
                                            <input type="hidden" name="branch_id" id="branch_id" value="">
                                            <div class="form-input" id="branch_id_div" onclick="clickBranch('branch_id');">
                                                Select Branch
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-field">
                                            <label for="title">Title <span class="req">*</span></label>
                                            <input type="hidden" name="title" id="title" value="">
                                            <div class="form-input" id="title_div" onclick="clickTitle('title');">
                                                Select Title
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-field">
                                            <label for="first_name">First Name <span class="req">*</span></label>
                                            <input type="text" class="form-input" id="first_name" name="first_name" value="">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-field">
                                            <label for="middle_name">Middle Name</label>
                                            <input type="text" class="form-input" id="middle_name" name="middle_name" value="">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-field">
                                            <label for="last_name">Last Name <span class="req">*</span></label>
                                            <input type="text" class="form-input" id="last_name" name="last_name" value="">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-field">
                                            <label for="emp_id">Employee ID <span class="req">*</span></label>
                                            <input type="text" class="form-input" id="emp_id" name="emp_id" value="" onkeyup="changeEmployeeId();">
                                            <small class="text-danger" id="emp_id_error"></small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-field">
                                            <label for="machine_id">Machine Id</label>
                                            <input type="text" class="form-input" id="machine_id" name="machine_id" value="">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-field">
                                            <label for="email">Email (Official) <span class="req">*</span></label>
                                            <input type="text" class="form-input" id="email" name="email" value="" onkeyup="changeEmailId();">
                                            <small class="text-danger" id="email_error"></small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-field">
                                            <label for="skype_id">Teams (Official)</label>
                                            <input type="text" class="form-input" id="skype_id" name="skype_id" value="">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-field">
                                            <label for="work_sector">Business Verticals <span class="req">*</span></label>
                                            <input type="hidden" name="work_sector" id="work_sector" value="">
                                            <div class="form-input" id="work_sector_div" onclick="clickCountry('work_sector');">
                                                Select Business Verticals
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-field">
                                            <label for="user_type">User Type <span class="req">*</span></label>
                                            <input type="hidden" name="user_type" id="user_type" value="">
                                            <div class="form-input" id="user_type_div" onclick="clickUser_type('user_type');">
                                                Select User Type
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-field">
                                            <label for="join_date">Join Date <span class="req">*</span></label>
                                            <div class="date-input-wrapper">
                                                <i class="fa-regular fa-calendar"></i>
                                                <input type="text" class="form-input" id="join_date" name="join_date" value="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-field">
                                            <label>Status</label>
                                            <div class="status-radio-group">
                                                <label class="status-radio-item form-input active" for="status_active">
                                                    <input type="radio" id="status_active" name="status" value="1" checked>
                                                    <span class="status-radio-circle green"></span>
                                                    <span class="status-radio-label">Active</span>
                                                </label>
                                                <label class="status-radio-item form-input" for="status_inactive">
                                                    <input type="radio" id="status_inactive" name="status" value="0">
                                                    <span class="status-radio-circle red"></span>
                                                    <span class="status-radio-label">Inactive</span>
                                                </label>
                                                <label class="status-radio-item form-input" for="status_old">
                                                    <input type="radio" id="status_old" name="status" value="2">
                                                    <span class="status-radio-circle green"></span>
                                                    <span class="status-radio-label">Old</span>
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
                        <button class="btn btn-primary" type="button" onclick="clickNextButton();">Next <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>


            <div id="page_2" style="display:none;">
                <div class="row g-4">
                    <div class="col-xl-12">
                        <div class="s-card form-card">
                            <h3>Role Responsibilities</h3>
                            <div class="form-grid">
                                <div id="responsibilities_div">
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
                        <!-- <button type="button" class="btn btn-primary" onclick="dfsdfs();">Back <i class="fa-solid fa-arrow-right"></i></button> -->
                    </div>
                </div>
            </div>
            <div class="mb-5">
                &nbsp;
            </div>
        </form>
    </section>

    <div class="modal fade" id="adduser_typeModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-layer-group"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Add New User Type</h4>
                <p class="app-modal-subtitle">Create a new user type</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" onclick="closeuser_typeModal();">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form onsubmit="return user_typeFormValidation();">
            @csrf
            <div class="app-modal-body">
              <div class="form-field">
                <label for="user_type_name">Name <span class="req">*</span></label>
                <input class="form-input" id="user_type_name" type="text" name="name" placeholder="Enter user type name" />
              </div>
              <div class="app-modal-error" id="user_type_modal_error"></div>
            </div>
            <div class="app-modal-footer login-location-actions">
              <button type="button" class="login-error-btn-outline" onclick="closeuser_typeModal();">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade" id="openGoalModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-layer-group"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Add New Work Sector</h4>
                <p class="app-modal-subtitle">Create a new business vertical</p>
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
                <label for="goal_name">Name <span class="req">*</span></label>
                <input class="form-input" id="goal_name" type="text" name="name" placeholder="Enter work sector name" />
              </div>
              <div class="app-modal-error" id="goal_modal_error"></div>
            </div>
            <div class="app-modal-footer login-location-actions">
              <button type="button" class="login-error-btn-outline" onclick="closeGoalModal();">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Role Modal -->
    <div class="modal fade" id="roleModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-user-shield"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Role</h4>
                <p class="app-modal-subtitle">Choose a role from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search role..." name="roleSearch" id="roleSearch">
            </div>

            <input type="hidden" name="role_target" id="role_target" value="">

            <div class="app-modal-list">
              @foreach($role_list as $value)
                <label class="app-modal-item role-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="role_radio" id="role_{{$value->id}}" value="{{$value->id}}">
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button type="button" class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button type="button" class="btn-primary" onclick="selectRole();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Role Modal -->
    <div class="modal fade" id="user_typeModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-user-shield"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select User Type</h4>
                <p class="app-modal-subtitle">Choose a user type from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search user type..." name="user_typeSearch" id="user_typeSearch">
            </div>

            <input type="hidden" name="user_type_target" id="user_type_target" value="">

            <div class="app-modal-list" id="user_type_modal_list">
              @foreach($user_type_list as $value)
                <label class="app-modal-item user_type-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="user_type_radio" id="user_type_{{$value->id}}" value="{{$value->id}}">
                </label>
              @endforeach
            </div>
            <!-- Add New Option -->
            <div class="add-option" id="addNewOption" onclick="openAddVendorTypeModal();">
                <div class="add-option-icon">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <div>
                    <div class="add-option-title">
                        Add New Option
                    </div>
                    <div class="add-option-text">
                        Create a new category
                    </div>
                </div>
            </div>
          </div>

          <div class="app-modal-footer">
            <button type="button" class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button type="button" class="btn-primary" onclick="selectUser_type();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Branch Modal -->
    <div class="modal fade" id="branchModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-building"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Branch</h4>
                <p class="app-modal-subtitle">Choose a branch from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search branch..." name="branchSearch" id="branchSearch">
            </div>

            <input type="hidden" name="branch_target" id="branch_target" value="">

            <div class="app-modal-list">
              @foreach($branch_list as $value)
                <label class="app-modal-item branch-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="branch_radio" id="branch_{{$value->id}}" value="{{$value->id}}">
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button type="button" class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button type="button" class="btn-primary" onclick="selectBranch();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Title Modal -->
    <div class="modal fade" id="titleModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-user"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Title</h4>
                <p class="app-modal-subtitle">Choose a title from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search title..." name="titleSearch" id="titleSearch">
            </div>

            <input type="hidden" name="title_target" id="title_target" value="">

            <div class="app-modal-list">
              <label class="app-modal-item title-item">
                <span class="app-modal-item-name">Mr</span>
                <input type="radio" name="title_radio" id="t_Mr" value="Mr">
              </label>
              <label class="app-modal-item title-item">
                <span class="app-modal-item-name">Mrs</span>
                <input type="radio" name="title_radio" id="t_Mrs" value="Mrs">
              </label>
              <label class="app-modal-item title-item">
                <span class="app-modal-item-name">Other</span>
                <input type="radio" name="title_radio" id="t_Other" value="Other">
              </label>
            </div>
          </div>

          <div class="app-modal-footer">
            <button type="button" class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button type="button" class="btn-primary" onclick="selectTitle();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="countryModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-earth-americas"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Business Verticals</h4>
                <p class="app-modal-subtitle">Choose a business verticals from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search business verticals..." name="countrySearch" id="countrySearch">
            </div>

            <input type="hidden" name="country_type" id="country_type" value="">

            <div class="app-modal-list" id="country-modal-list">
              @foreach($work_sector_list as $value)
                <label class="app-modal-item country-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="checkbox" name="country[]" id="country_{{$value->id}}" value="{{$value->id}}">
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectCountry();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
    
    
    <script type="text/javascript">
        var countries = <?php echo json_encode($work_sector_list);?>;
        function selectCountry() {
            var country_type = document.getElementById('country_type').value;
            
            var selectedIds = [];
            var selectedNames = [];
            var iHtml = ``;

            $('input[name="country[]"]:checked').each(function () {

                var id = $(this).val();

                selectedIds.push(id);

                var country_details = countries.find(item => item.id == id);

                if (country_details) {
                    iHtml = iHtml+`<span style="background: #efe7ff;
                                border: 1px solid var(--primary);
                                border-radius: 6px;
                                padding: 2px 8px;
                                margin: 3px 4px 3px 0;
                                font-size: 12px;
                                font-weight: 700;
                                color: var(--primary);
                                display: flex;
                                align-items: center;
                                gap: 6px;">`+country_details.name+`</span>`;
                    selectedNames.push(country_details.name);
                }
            });

            if (selectedIds.length === 0) {
                alert('Please select at least one business verticals.');
                return;
            }
            $('#' + country_type + '_div').html(iHtml);

            // Store selected IDs (comma separated)
            $('#' + country_type).val(selectedIds.join(','));

            // Hide modal
            var modal = bootstrap.Modal.getInstance(document.getElementById('countryModal'));
            if (modal) {
                modal.hide();
            }

          }

          function clickCountry(index) {
            document.getElementById('country_type').value = index;
            modalGoal = new bootstrap.Modal(document.getElementById('countryModal'));
            modalGoal.show();
          }

          $('#countrySearch').on('keyup', function () {

              var value = $(this).val().toLowerCase();

              $('.country-item').each(function () {

                  var country = $(this).find('span').text().toLowerCase();

                  $(this).toggle(country.indexOf(value) > -1);

              });

          });

          document.querySelectorAll('.country-item').forEach(item => {
            item.addEventListener('click', function () {
              this.querySelector('input[type="radio"]').checked = true;
            });
          });
    </script>

    <script type="text/javascript">

        function user_typeFormValidation(){
            $('#user_type_modal_error').html("");
            var isReturn = true;
            var user_type_name = document.getElementById('user_type_name').value;
            var company_id = {{session()->get('pmz_user_company_id')}};

            if(user_type_name){
                document.getElementById('user_type_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('user_type_name').classList.add('dangerBoader');
                isReturn = false;
            }
            
            if(isReturn){
                $.post("{{route('api.user_type.add')}}", {
                    company_id: company_id,
                    name: user_type_name
                }, function(response, status) {
                    if (status === "success") {
                        response = JSON.parse(response);
                        if(response.status == 200){
                            user_type_list = response.data;
                            let iHtml = '';
                            response.data.forEach(val => {
                                let checked = (val.id == response.latest_data.id) ? 'checked' : '';
                                iHtml += `<label class="app-modal-item user_type-item">
                                              <span class="app-modal-item-name">${val.name}</span>
                                              <input type="radio" name="user_type_radio" id="user_type_${val.id}" value="${val.id}" ${checked}>
                                            </label>`;
                            });
                            $('#user_type_modal_list').html(iHtml);

                            // document.getElementById('user_type_id').value = response.latest_data.id;
                            // document.getElementById('user_type_div').innerHTML = response.latest_data.type_name;

                            const modalElement = document.getElementById('adduser_typeModal');

                            const modal = bootstrap.Modal.getInstance(modalElement);

                            if (modal) {
                                modal.hide();
                            }

                            var modalEl = document.getElementById('user_typeModal');
                            let modalObj = bootstrap.Modal.getOrCreateInstance(modalEl);
                            modalObj.show();
                        }else{
                            $('#user_type_modal_error').html(response.message);
                        }
                    }
                });
            }
            return false;
        }


        function closeuser_typeModal(){
            const modalElement = document.getElementById('adduser_typeModal');

            const modal = bootstrap.Modal.getInstance(modalElement);

            if (modal) {
                modal.hide();
            }
        }
        
        function openAddVendorTypeModal(){
            $('#user_type_modal_error').html('');
            document.getElementById('user_type_name').classList.remove('dangerBoader');
            document.getElementById('user_type_name').value = "";
            const modalElement = document.getElementById('user_typeModal');

            const modal = bootstrap.Modal.getInstance(modalElement);

            if (modal) {
                modal.hide();
            }

            let modalObj1 = new bootstrap.Modal(document.getElementById('adduser_typeModal'));
            modalObj1.show();
        }
        var user_type_list = <?php echo json_encode($user_type_list);?>;

        /* Role Modal JS */
        function selectUser_type() {
            var target = document.getElementById('user_type_target').value;
            var selected = $('input[name="user_type_radio"]:checked');
            var val = selected.val();
            var details = user_type_list.find(item => item.id == val);

            if(details){
              document.getElementById(target+'_div').innerHTML = details.name;
              document.getElementById(target).value = details.id;

              var modalEl = document.getElementById('user_typeModal');
              var modal = bootstrap.Modal.getInstance(modalEl) || bootstrap.Modal.getOrCreateInstance(modalEl);
              if(modal) modal.hide();
            }else{
              alert('Please select user type');
            }
        }

        function clickUser_type(index) {
            document.getElementById('user_type_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="user_type_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            var modalEl = document.getElementById('user_typeModal');
            let modalObj = bootstrap.Modal.getOrCreateInstance(modalEl);
            modalObj.show();
        }

        $(document).on('keyup', '#user_typeSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.user_type-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.user_type-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });
    </script>
    <script type="text/javascript">
        var role_list = <?php echo json_encode($role_list);?>;
        var branch_list = <?php echo json_encode($branch_list);?>;

        /* Role Modal JS */
        function selectRole() {
            var target = document.getElementById('role_target').value;
            var selected = $('input[name="role_radio"]:checked');
            var val = selected.val();
            var details = role_list.find(item => item.id == val);

            if(details){
              document.getElementById(target+'_div').innerHTML = details.name;
              document.getElementById(target).value = details.id;

              var modalEl = document.getElementById('roleModal');
              var modal = bootstrap.Modal.getInstance(modalEl) || bootstrap.Modal.getOrCreateInstance(modalEl);
              if(modal) modal.hide();
            }else{
              alert('Please select role');
            }
        }

        function clickRole(index) {
            document.getElementById('role_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="role_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            var modalEl = document.getElementById('roleModal');
            let modalObj = bootstrap.Modal.getOrCreateInstance(modalEl);
            modalObj.show();
        }

        $(document).on('keyup', '#roleSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.role-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.role-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Branch Modal JS */
        function selectBranch() {
            var target = document.getElementById('branch_target').value;
            var selected = $('input[name="branch_radio"]:checked');
            var val = selected.val();
            var details = branch_list.find(item => item.id == val);

            if(details){
              document.getElementById(target+'_div').innerHTML = details.name;
              document.getElementById(target).value = details.id;

              var modalEl = document.getElementById('branchModal');
              var modal = bootstrap.Modal.getInstance(modalEl) || bootstrap.Modal.getOrCreateInstance(modalEl);
              if(modal) modal.hide();
            }else{
              alert('Please select branch');
            }
        }

        function clickBranch(index) {
            document.getElementById('branch_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="branch_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            var modalEl = document.getElementById('branchModal');
            let modalObj = bootstrap.Modal.getOrCreateInstance(modalEl);
            modalObj.show();
        }

        $(document).on('keyup', '#branchSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.branch-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.branch-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Title Modal JS */
        function selectTitle() {
            var target = document.getElementById('title_target').value;
            var selected = $('input[name="title_radio"]:checked');
            var val = selected.val();

            if(val){
              document.getElementById(target+'_div').innerHTML = val;
              document.getElementById(target).value = val;

              var modalEl = document.getElementById('titleModal');
              var modal = bootstrap.Modal.getInstance(modalEl) || bootstrap.Modal.getOrCreateInstance(modalEl);
              if(modal) modal.hide();
            }else{
              alert('Please select title');
            }
        }

        function clickTitle(index) {
            document.getElementById('title_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="title_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            var modalEl = document.getElementById('titleModal');
            let modalObj = bootstrap.Modal.getOrCreateInstance(modalEl);
            modalObj.show();
        }

        $(document).on('keyup', '#titleSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.title-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.title-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        var emp_id_status = false;
        var email_status = false;

        function dfsdfs(){
            document.getElementById('page_1').style.display =  'block';
            document.getElementById('page_2').style.display =  'none';
        }
        function clickNextButton(){
            isReturn = true;
            var role_id = document.getElementById('role_id').value;
            var branch_id = document.getElementById('branch_id').value;
            var title = document.getElementById('title').value;
            var first_name = document.getElementById('first_name').value;
            var last_name = document.getElementById('last_name').value;
            var emp_id = document.getElementById('emp_id').value;
            var machine_id = document.getElementById('machine_id').value;
            var email = document.getElementById('email').value;
            var skype_id = document.getElementById('skype_id').value;
            var work_sector = document.getElementById('work_sector').value;
            var join_date = document.getElementById('join_date').value;
            var user_type = document.getElementById('user_type').value;

            if(role_id){
                document.getElementById('role_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('role_id_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(branch_id){
                document.getElementById('branch_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('branch_id_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(title){
                document.getElementById('title_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('title_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(first_name){
                document.getElementById('first_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('first_name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(last_name){
                document.getElementById('last_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('last_name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(emp_id && emp_id_status){
                document.getElementById('emp_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('emp_id').classList.add('dangerBoader');
                isReturn = false;
            }

            if(email && email_status){
                document.getElementById('email').classList.remove('dangerBoader');
            }else{
                document.getElementById('email').classList.add('dangerBoader');
                isReturn = false;
            }

            if(work_sector){
                document.getElementById('work_sector_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('work_sector_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(join_date){
                document.getElementById('join_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('join_date').classList.add('dangerBoader');
                isReturn = false;
            }

            if(user_type){
                document.getElementById('user_type_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('user_type_div').classList.add('dangerBoader');
                isReturn = false;
            }


            if(isReturn){
                document.getElementById('page_1').style.display =  'none';
                document.getElementById('page_2').style.display =  'block';

                var data = {};
                data.role_id = document.getElementById('role_id').value;

                $.get("{{route('common.user_role_responsibilities_list')}}", data)
                  .done(function( response ) {
                    response = typeof response === 'string' ? JSON.parse(response) : response;

                    var escapeHtml = function(str) {
                        if (str === null || str === undefined) {
                            return '';
                        }
                        return $('<div/>').text(String(str)).html();
                    };

                    var renderRichHtml = function(str) {
                        if (str === null || str === undefined) {
                            return '';
                        }
                        return String(str);
                    };

                    var userRole = response && response.user_role ? response.user_role : {};
                    var roleTypes = response && Array.isArray(response.user_role_user_role_type) ? response.user_role_user_role_type : [];
                    var roleMetrics = response && Array.isArray(response.role_metric) ? response.role_metric : [];

                    var iHtml = ``;
                    var mHtml = ``;
                    var subHtml = ``;

                    roleTypes.forEach((value)=>{
                        subHtml = ``;
                        var responsibilities = Array.isArray(value.responsibility) ? value.responsibility : [];
                        responsibilities.forEach((val)=>{
                            subHtml = subHtml+`<div style="margin-bottom: 20px;">
                                        <div style="font-size: 20px;font-weight: 500;">
                                            `+escapeHtml(val.name)+`
                                        </div>
                                        <div>
                                            `+renderRichHtml(val.description)+`
                                        </div>
                                        <div>
                                            <label class="form-label" for="percentage">Percentage</label>
                                            <input type="number"  class="form-control" name="percentage[`+val.id+`]" id="percentage_`+val.id+`">
                                        </div>
                                    </div>`;
                        });
                        iHtml = iHtml+`<tr>
                            <td>`+escapeHtml(value.user_role_type_name)+`</td>
                            <td>
                                `+subHtml+`
                            </td>
                        </tr>`
                    });

                    roleMetrics.forEach((value) => {
                        mHtml = mHtml+`<div>
                                    <label class="form-label" for="measurement_metrics">`+escapeHtml(value.name)+`</label>
                                    <input type="number"  class="form-control measurement_metrics" name="measurement_metrics[`+value.id+`]" id="measurement_metrics_`+value.id+`">
                                </div>`;
                    });

                    var role_modal_body = `
                        <table class="table  table-bordered">
                            <tbody>
                                <tr>
                                    <td style="width:30%;">Designation</td>
                                    <td style="width:70%;">`+escapeHtml(userRole.name)+`</td>
                                </tr>
                                <tr>
                                    <td>Date</td>
                                    <td><input class="form-control" id="incorporation_date" type="text" name="incorporation_date"></td>
                                </tr>
                                <tr>
                                    <td>Role Definition</td>
                                    <td>`+renderRichHtml(userRole.description)+`</td>
                                </tr>
                                `+iHtml+`
                                <tr>
                                    <td>Measurement Metrics</td>
                                    <td>
                                        <div style="margin-bottom: 20px;">
                                            `+mHtml+`
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    `;

                    document.getElementById('responsibilities_div').innerHTML = role_modal_body;

                     $('#incorporation_date').datepicker({
                        autoclose: true,
                        format: "yyyy-mm-dd"
                    });
                  });
            }
        }

        function closeGoalModal(){
            document.getElementById('work_sector').value = "";
            $('#openGoalModal').modal('hide');
        }

        function changeGoal(){
            var work_sector = document.getElementById('work_sector').value;

            if(work_sector === 0 || work_sector === "0"){
                $('#openGoalModal').modal('show');
            }
        }

        function goalFormValidation() {
            $('#goal_modal_error').html("");
            var isReturn = true;
            var goal_name = document.getElementById('goal_name').value;
            var company_id = {{session()->get('pmz_user_company_id')}};

            if(goal_name){
                document.getElementById('goal_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('goal_name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(isReturn){
                $.post("{{route('api.work_sector.add')}}", {
                    company_id: company_id,
                    name: goal_name
                }, function(response, status) {
                    if (status === "success") {
                        response = JSON.parse(response);
                        if(response.status == 200){
                            let iHtml = '';
                            response.data.forEach(val => {
                                let selected = (val.id == response.latest_data.id) ? 'selected' : '';
                                iHtml += `<option value="${val.id}" ${selected}>${val.name}</option>`;
                            });
                            iHtml += '<option value="0">Add New</option>';
                            $('#work_sector').html(iHtml);
                            $('#openGoalModal').modal('hide');
                        }else{
                            $('#goal_modal_error').html(response.message);
                        }
                    }
                });
            }
            return false;
        }

        const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

        function changeEmailId() {
            var email = document.getElementById('email').value;

            console.log(emailRegex.test(email));
            if(emailRegex.test(email)){
                var data = {};
                data.email = email;

                $.get("{{route('employee.check_email')}}", data)
                  .done(function( response ) {
                    console.log(response);
                    if(response){
                        email_status = false;
                        document.getElementById('email_error').innerHTML = "Email Id already exist";
                    }else{
                        document.getElementById('email_error').innerHTML = "";
                        email_status = true;
                    }
                  });
            }else{
                email_status = false;
            }
        }

        function changeEmployeeId() {
            var emp_id = document.getElementById('emp_id').value;

            if(emp_id){
                var data = {};
                data.emp_id = emp_id;

                $.get("{{route('employee.check_emp_id')}}", data)
                  .done(function( response ) {
                    console.log(response);
                    if(response){
                        emp_id_status = false;
                        document.getElementById('emp_id_error').innerHTML = "Employee Id already exist";
                    }else{
                        document.getElementById('emp_id_error').innerHTML = "";
                        emp_id_status = true;
                    }
                  });
            }else{
                emp_id_status = false;
            }
        }

        function formValidation() {
            var isReturn = true;
            var responsibilities_div = document.getElementById('responsibilities_div');
            var numberInputs = responsibilities_div.querySelectorAll('input[type="number"]');

            console.log(numberInputs);

            numberInputs.forEach(function(input) {
                if(input.value){
                    input.classList.remove('dangerBoader');
                }else{
                    input.classList.add('dangerBoader');
                    isReturn = false;
                }
            });

            var incorporation_date = document.getElementById('incorporation_date').value;

            if(incorporation_date){
                document.getElementById('incorporation_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('incorporation_date').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }
    </script>
    <script type="text/javascript">

      $('#join_date').datepicker({
            autoclose: true,
            format: "yyyy-mm-dd"
        });
      $('#incorporation_date').datepicker({
            autoclose: true,
            format: "yyyy-mm-dd"
        });

        $(document).ready(function() {
            

            document.querySelectorAll('.status-radio-item input[type="radio"]').forEach(function(radio) {
                radio.addEventListener('change', function() {
                    document.querySelectorAll('.status-radio-item').forEach(function(item) {
                        item.classList.remove('active');
                    });
                    this.closest('.status-radio-item').classList.add('active');
                });
            });
        });
    </script>
@endsection