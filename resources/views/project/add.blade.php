@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Add Project</h2>
          <p>Add and configure new project for your organization.</p>
          <div class="breadcrumb">Dashboard / Projects / Project / Add</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('project.save')}}" method="post" enctype="multipart/form-data" onsubmit="return formValidation();">
          @csrf
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Add Project</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="project_type">Project Type <span class="req">*</span></label>
                        <input type="hidden" name="project_type" id="project_type" value="">
                        <div class="form-input" id="project_type_div" onclick="clickProjectType('project_type');">
                          Select Project Type
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6" id="project_name_div" style="display:none;">
                      <div class="form-field">
                        <label for="project_name">Project Name <span class="req">*</span></label>
                        <input class="form-input" id="project_name" type="text" name="project_name" placeholder="" value="" />
                      </div>
                    </div>
                    <div class="col-md-6" id="product_id_div" style="display:none;">
                      <div class="form-field">
                        <label for="product_id">Product <span class="req">*</span></label>
                        <input type="hidden" name="product_id" id="product_id" value="">
                        <div class="form-input" id="product_id_btn_div" onclick="clickProduct('product_id');">
                          Select Product
                        </div>
                      </div>
                    </div>

                    <div class="col-md-6" style="display: none;" id="project_icon_div">
                      <div class="form-field">
                        <label for="project_icon">Project Logo <span class="req">*</span></label>
                        <input class="form-input" id="project_icon" type="file" name="project_icon" placeholder="" value="" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="project_timezone">Project Timezone <span class="req">*</span></label>
                        <input type="hidden" name="project_timezone" id="project_timezone" value="">
                        <div class="form-input" id="project_timezone_div" onclick="clickTimezone('project_timezone');">
                          Select Timezone
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="project_target_audience">Project Target Audience <span class="req">*</span></label>
                        <input class="form-input" id="project_target_audience" type="text" name="project_target_audience" placeholder="" value="" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="project_client_name">Project Client Name <span class="req">*</span></label>
                        <input type="hidden" name="project_client_name" id="project_client_name" value="">
                        <div class="form-input" id="project_client_name_div" onclick="clickClient('project_client_name');">
                          Select Client
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="project_launch_countries">Target Launch Countries</label>
                        <div id="project_launch_countries_inputs"></div>
                        <div class="form-input" id="project_launch_countries_div" onclick="clickLaunchCountries('project_launch_countries');">
                          Select Target Launch Countries
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="start_date">Start Date (enter date format like (yyyy-mm-dd)) <span class="req">*</span></label>
                        <input class="form-input" id="start_date" type="text" name="start_date" placeholder="" value="" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="total_hours">Total Hours (Billing)<span class="req">*</span></label>
                        <input class="form-input" id="total_hours" type="text" name="total_hours" placeholder="" value="" />
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-field">
                          <label for="users">Deployment Target </label>
                          <div id="deployment_target_inputs"></div>
                          <div class="form-input" id="deployment_target_div" onclick="clickDeploymentTarget('deployment_target');">
                            Select Deployment Target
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

    <!-- Project Type Modal -->
    <div class="modal fade" id="projectTypeModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-layer-group"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Project Type</h4>
                <p class="app-modal-subtitle">Choose Project or Product</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search project type..." name="ptSearch" id="ptSearch">
            </div>

            <input type="hidden" name="project_type_target" id="project_type_target" value="">

            <div class="app-modal-list">
              <label class="app-modal-item pt-item">
                <span class="app-modal-item-name">Project</span>
                <input type="radio" name="project_type_radio" id="pt_project" value="Project">
              </label>
              <label class="app-modal-item pt-item">
                <span class="app-modal-item-name">Product</span>
                <input type="radio" name="project_type_radio" id="pt_product" value="Product">
              </label>
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectProjectType();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Product Modal -->
    <div class="modal fade" id="productModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-box"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Product</h4>
                <p class="app-modal-subtitle">Choose a product from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search product..." name="productSearch" id="productSearch">
            </div>

            <input type="hidden" name="product_target" id="product_target" value="">

            <div class="app-modal-list">
              @foreach($product_list as $value)
                <label class="app-modal-item product-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="product_radio" id="prod_{{$value->id}}" value="{{$value->id}}">
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectProduct();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Timezone Modal -->
    <div class="modal fade" id="timezoneModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-clock"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Timezone</h4>
                <p class="app-modal-subtitle">Choose a timezone from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search timezone..." name="tzSearch" id="tzSearch">
            </div>

            <input type="hidden" name="tz_target" id="tz_target" value="">

            <div class="app-modal-list">
              @foreach($timezone_list as $key => $value)
                <label class="app-modal-item tz-item">
                  <span class="app-modal-item-name">{{$value}}</span>
                  <input type="radio" name="tz_radio" id="tz_{{$key}}" value="{{$value}}">
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectTimezone();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Client Modal -->
    <div class="modal fade" id="clientModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-handshake"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Client</h4>
                <p class="app-modal-subtitle">Choose a client from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search client..." name="clientSearch" id="clientSearch">
            </div>

            <input type="hidden" name="client_target" id="client_target" value="">

            <div class="app-modal-list">
              @foreach($client_list as $value)
                @php
                  $clientName = (strtolower($value->title) != "other" && $value->title ? $value->title . ' ' : '') . $value->first_name . ' ' . $value->middle_name . ' ' . $value->last_name;
                @endphp
                <label class="app-modal-item client-item">
                  <span class="app-modal-item-name">{{trim($clientName)}}</span>
                  <input type="radio" name="client_radio" id="c_{{$value->id}}" value="{{$value->id}}">
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectClient();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Launch Countries Modal -->
    <div class="modal fade" id="launchCountriesModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-earth-americas"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Target Launch Countries</h4>
                <p class="app-modal-subtitle">Choose countries from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search country..." name="lcSearch" id="lcSearch">
            </div>

            <div class="app-modal-list">
              @foreach($country_list as $value)
                <label class="app-modal-item lc-item justify-content-between align-items-center">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="checkbox" class="form-check-input lc-chk" value="{{$value->id}}" data-name="{{$value->name}}">
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button type="button" class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button type="button" class="btn-primary" onclick="selectLaunchCountries();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Deployment Target Modal -->
    <div class="modal fade" id="deploymentTargetModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-server"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Deployment Target</h4>
                <p class="app-modal-subtitle">Choose deployment targets from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search target..." name="dtSearch" id="dtSearch">
            </div>

            <div class="app-modal-list" id="deployment_target_modal_list">
              @foreach($deployment_target as $value)
                <label class="app-modal-item dt-item justify-content-between align-items-center">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="checkbox" class="form-check-input dt-chk" value="{{$value->id}}" data-name="{{$value->name}}">
                </label>
              @endforeach
            </div>
            <!-- Add New Option -->
            <div class="add-option" id="addNewDeploymentTargetOption" onclick="openAddDeploymentTargetModal();">
                <div class="add-option-icon">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <div>
                    <div class="add-option-title">
                        Add New Option
                    </div>
                    <div class="add-option-text">
                        Create a new deployment target
                    </div>
                </div>
            </div>
          </div>

          <div class="app-modal-footer">
            <button type="button" class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button type="button" class="btn-primary" onclick="selectDeploymentTarget();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    @include('project.partials.deployment_target_add_modal')

@endsection


@section('js_after')
    <script type="text/javascript">
        var product_list = <?php echo json_encode($product_list);?>;
        var timezone_list = <?php echo json_encode($timezone_list);?>;
        var client_list = <?php echo json_encode($client_list);?>;

        /* Project Type Modal JS */
        function selectProjectType() {
            var target = document.getElementById('project_type_target').value;
            var selected = $('input[name="project_type_radio"]:checked');
            var val = selected.val();

            if(val){
              document.getElementById(target+'_div').innerHTML = val;
              document.getElementById(target).value = val;
              changeProjectType();

              var modal = bootstrap.Modal.getInstance(document.getElementById('projectTypeModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select project type');
            }
        }

        function clickProjectType(index) {
            document.getElementById('project_type_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="project_type_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('projectTypeModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#ptSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.pt-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.pt-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Product Modal JS */
        function selectProduct() {
            var target = document.getElementById('product_target').value;
            var selected = $('input[name="product_radio"]:checked');
            var val = selected.val();
            var details = product_list.find(item => item.id == val);

            if(details){
              document.getElementById(target+'_btn_div').innerHTML = details.name;
              document.getElementById(target).value = details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('productModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select product');
            }
        }

        function clickProduct(index) {
            document.getElementById('product_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="product_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('productModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#productSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.product-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.product-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Timezone Modal JS */
        function selectTimezone() {
            var target = document.getElementById('tz_target').value;
            var selected = $('input[name="tz_radio"]:checked');
            var val = selected.val();

            if(val){
              document.getElementById(target+'_div').innerHTML = val;
              document.getElementById(target).value = val;

              var modal = bootstrap.Modal.getInstance(document.getElementById('timezoneModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select timezone');
            }
        }

        function clickTimezone(index) {
            document.getElementById('tz_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="tz_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('timezoneModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#tzSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.tz-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.tz-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Client Modal JS */
        function selectClient() {
            var target = document.getElementById('client_target').value;
            var selected = $('input[name="client_radio"]:checked');
            var val = selected.val();
            var details = client_list.find(item => item.id == val);

            if(details){
              var c_title = (details.title && details.title.toLowerCase() != 'other') ? details.title + ' ' : '';
              var c_name = c_title + (details.first_name || '') + ' ' + (details.middle_name || '') + ' ' + (details.last_name || '');
              document.getElementById(target+'_div').innerHTML = c_name.trim();
              document.getElementById(target).value = details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('clientModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select client');
            }
        }

        function clickClient(index) {
            document.getElementById('client_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="client_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('clientModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#clientSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.client-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.client-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Launch Countries Modal JS */
        function selectLaunchCountries() {
            var selectedNames = [];
            var inputsHtml = '';

            $('.lc-chk:checked').each(function() {
                var id = $(this).val();
                var name = $(this).data('name');
                selectedNames.push(name);
                inputsHtml += `<input type="hidden" name="project_launch_countries[]" value="${id}">`;
            });

            $('#project_launch_countries_inputs').html(inputsHtml);

            if(selectedNames.length > 0){
                $('#project_launch_countries_div').html(selectedNames.join(', '));
            }else{
                $('#project_launch_countries_div').html('Select Target Launch Countries');
            }

            var modal = bootstrap.Modal.getInstance(document.getElementById('launchCountriesModal'));
            if(modal) modal.hide();
        }

        function clickLaunchCountries(index) {
            let modalObj = new bootstrap.Modal(document.getElementById('launchCountriesModal'));
            modalObj.show();
        }

        $(document).on('keyup input', '#lcSearch', function () {
            var value = $(this).val().toLowerCase().trim();
            $('.lc-item').each(function () {
                var text = $(this).find('.app-modal-item-name').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        /* Deployment Target Modal JS */
        function selectDeploymentTarget() {
            var selectedNames = [];
            var inputsHtml = '';

            $('.dt-chk:checked').each(function() {
                var id = $(this).val();
                var name = $(this).data('name');
                selectedNames.push(name);
                inputsHtml += `<input type="hidden" name="users[]" value="${id}">`;
            });

            $('#deployment_target_inputs').html(inputsHtml);

            if(selectedNames.length > 0){
                $('#deployment_target_div').html(selectedNames.join(', '));
            }else{
                $('#deployment_target_div').html('Select Deployment Target');
            }

            var modal = bootstrap.Modal.getInstance(document.getElementById('deploymentTargetModal'));
            if(modal) modal.hide();
        }

        function clickDeploymentTarget(index) {
            let modalObj = new bootstrap.Modal(document.getElementById('deploymentTargetModal'));
            modalObj.show();
        }

        $(document).on('keyup input', '#dtSearch', function () {
            var value = $(this).val().toLowerCase().trim();
            $('.dt-item').each(function () {
                var text = $(this).find('.app-modal-item-name').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        function changeProjectType(){
            var project_type = $('#project_type').val();
            if(project_type == "Project"){
                $('#project_name_div').show();
                $('#project_icon_div').show();
                $('#product_id_div').hide();
            }else if(project_type == "Product"){
                $('#product_id_div').show();
                $('#project_name_div').hide();
                $('#project_icon_div').hide();
            }else{
                $('#project_name_div').hide();
                $('#project_icon_div').hide();
                $('#product_id_div').hide();
            }
        }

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

        $('#start_date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });

        function formValidation() {
            isReturn = true;
            var project_type = document.getElementById('project_type').value;
            var project_timezone = document.getElementById('project_timezone').value;
            var project_target_audience = document.getElementById('project_target_audience').value;
            var project_client_name = document.getElementById('project_client_name').value;
            var start_date = document.getElementById('start_date').value;
            var total_hours = document.getElementById('total_hours').value;

            if(project_type){
                document.getElementById('project_type_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('project_type_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(project_type == "Project"){
                var project_name = document.getElementById('project_name').value;
                if(project_name){
                    document.getElementById('project_name').classList.remove('dangerBoader');
                }else{
                    document.getElementById('project_name').classList.add('dangerBoader');
                    isReturn = false;
                }
            }else if(project_type == "Product"){
                var product_id = document.getElementById('product_id').value;
                if(product_id){
                    document.getElementById('product_id_btn_div').classList.remove('dangerBoader');
                }else{
                    document.getElementById('product_id_btn_div').classList.add('dangerBoader');
                    isReturn = false;
                }
            }

            if(project_timezone){
                document.getElementById('project_timezone_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('project_timezone_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(project_target_audience){
                document.getElementById('project_target_audience').classList.remove('dangerBoader');
            }else{
                document.getElementById('project_target_audience').classList.add('dangerBoader');
                isReturn = false;
            }

            if(project_client_name){
                document.getElementById('project_client_name_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('project_client_name_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(start_date){
                document.getElementById('start_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('start_date').classList.add('dangerBoader');
                isReturn = false;
            }

            if(total_hours){
                document.getElementById('total_hours').classList.remove('dangerBoader');
            }else{
                document.getElementById('total_hours').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }
    </script>
    @include('project.partials.deployment_target_add_js')
@endsection