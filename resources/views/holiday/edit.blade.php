@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Holiday</h2>
          <p>Update and configure holiday details for your organization.</p>
          <div class="breadcrumb">Dashboard / Holidays / Edit Holiday</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('holiday.update')}}" method="post" enctype="multipart/form-data" onsubmit="return formValidation();">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Holiday Details</h3>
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
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="holiday_master_id">Master Holiday <span class="req">*</span></label>
                        <input type="hidden" name="holiday_master_id" id="holiday_master_id" value="{{$details->holiday_master_id}}">
                        <div class="form-input" id="holiday_master_id_div" onclick="clickHolidayMaster('holiday_master_id');">
                          @if(isset($details->holiday_master_name) && $details->holiday_master_name)
                            {{$details->holiday_master_name}}
                          @else  
                            Select Master Holiday
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-field">
                            <label for="t_start">Start Date <span class="req">*</span></label>
                            <div class="date-input-wrapper">
                                <i class="fa-regular fa-calendar"></i>
                                <input class="form-input" id="t_start" name="t_start" type="text" placeholder="" value="{{$details->t_start}}" />
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-field">
                            <label for="t_end">End Date <span class="req">*</span></label>
                            <div class="date-input-wrapper">
                                <i class="fa-regular fa-calendar"></i>
                                <input class="form-input" id="t_end" name="t_end" type="text" placeholder="" value="{{$details->t_end}}" />
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-field">
                            <label for="description">Description</label>
                            <textarea class="form-input" id="description" name="description" rows="4">{{$details->description}}</textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-field">
                            <label for="holiday_image">Upload File</label>
                            <div class="d-flex align-items-center gap-2">
                                <input class="form-input flex-grow-1" id="holiday_image" type="file" name="holiday_image" accept=".jpg,.jpeg,.png,.gif,.bmp,image/jpeg,image/png,image/gif,image/bmp" />
                                @if($details->holiday_image)
                                    <a href="{{asset('')}}uploads/holiday_image/{{$details->holiday_image}}" target="_blank" class="btn btn-preview mb-0">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>
                                @endif
                            </div>
                            <small class="text-muted d-block mt-1">Allowed formats: JPG, PNG, GIF, BMP</small>
                            <small id="holiday_image_error" class="text-danger d-none mt-1"></small>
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

    <!-- Modal to Add New Holiday Master -->
    <div class="modal fade" id="openGoalModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-calendar-plus"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Add New Holiday</h4>
                <p class="app-modal-subtitle">Create a new master holiday entry</p>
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
                <label for="goal_country_id">Country <span class="req">*</span></label>
                <input type="hidden" name="goal_country_id" id="goal_country_id" value="">
                <div class="form-input" id="goal_country_id_div" onclick="clickCountry('goal_country_id');">
                  Select Country
                </div>
              </div>
              <div class="form-field mt-3">
                <label for="goal_name">Name <span class="req">*</span></label>
                <input class="form-input" id="goal_name" type="text" name="name" placeholder="Enter holiday name" />
              </div>
              <div class="form-field mt-3">
                <label for="goal_description">Description</label>
                <input class="form-input" id="goal_description" type="text" name="description" placeholder="Enter description (optional)" />
              </div>
              <div class="app-modal-error" id="goal_modal_error"></div>
            </div>
            <div class="app-modal-footer login-location-actions">
              <button type="button" class="login-error-btn-outline" onclick="closeGoalModal();">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Holiday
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
                  <input type="radio" name="financial_year_radio" id="fy_{{$value->id}}" value="{{$value->id}}" @if($details->financial_year_id == $value->id) checked @endif>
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

    <!-- Holiday Master Modal -->
    <div class="modal fade" id="holidayMasterModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-calendar-check"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Master Holiday</h4>
                <p class="app-modal-subtitle">Choose a master holiday from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search holiday..." name="holidayMasterSearch" id="holidayMasterSearch">
            </div>

            <input type="hidden" name="holiday_master_type" id="holiday_master_type" value="">

            <div class="app-modal-list" id="holiday_master_list_container">
              @foreach($holiday_master_list as $value)
                <label class="app-modal-item holiday-master-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="holiday_master_radio" id="hm_{{$value->id}}" value="{{$value->id}}" @if($details->holiday_master_id == $value->id) checked @endif>
                </label>
              @endforeach
              <label class="app-modal-item holiday-master-item" onclick="openAddNewHolidayMaster();" style="color: #6f2cff; font-weight: 600;">
                <span class="app-modal-item-name"><i class="fa-solid fa-plus" style="margin-right: 6px;"></i> Add New</span>
                <input type="radio" name="holiday_master_radio" id="hm_0" value="0">
              </label>
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectHolidayMaster();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Country Modal -->
    <div class="modal fade" id="countryModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-earth-americas"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Country</h4>
                <p class="app-modal-subtitle">Choose a country from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search country..." name="countrySearch" id="countrySearch">
            </div>

            <input type="hidden" name="country_type" id="country_type" value="">

            <div class="app-modal-list">
              @foreach($country_list as $value)
                <label class="app-modal-item country-item">
                  <img src="https://flagcdn.com/w40/{{strtolower($value->sortname)}}.png" class="app-modal-flag">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="country" id="country_{{$value->id}}" value="{{$value->id}}">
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

        function openAddNewHolidayMaster(){
            var modal = bootstrap.Modal.getInstance(document.getElementById('holidayMasterModal'));
            if(modal) modal.hide();
            $('#openGoalModal').modal('show');
        }

        function goalFormValidation() {
            $('#goal_modal_error').html("");
            var isReturn = true;
            var goal_country_id = document.getElementById('goal_country_id').value;
            var goal_name = document.getElementById('goal_name').value;
            var goal_description = document.getElementById('goal_description').value;
            var company_id = {{session()->get('pmz_user_company_id')}};

            if(goal_country_id){
                document.getElementById('goal_country_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('goal_country_id_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(goal_name){
                document.getElementById('goal_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('goal_name').classList.add('dangerBoader');
                isReturn = false;
            }
            
            if(isReturn){
                $.post("{{route('api.master_holiday.add')}}", {
                    goal_country_id: goal_country_id,
                    company_id: company_id,
                    goal_name: goal_name,
                    goal_description: goal_description
                }, function(response, status) {
                    if (status === "success") {
                        response = JSON.parse(response);
                        if(response.status == 200){
                            let iHtml = '';
                            response.data.forEach(val => {
                                let checked = (val.id == response.latest_data.id) ? 'checked' : '';
                                iHtml += `<label class="app-modal-item holiday-master-item">
                                    <span class="app-modal-item-name">${val.name}</span>
                                    <input type="radio" name="holiday_master_radio" id="hm_${val.id}" value="${val.id}" ${checked}>
                                  </label>`;
                            });
                            iHtml += `<label class="app-modal-item holiday-master-item" onclick="openAddNewHolidayMaster();" style="color: #6f2cff; font-weight: 600;">
                                <span class="app-modal-item-name"><i class="fa-solid fa-plus" style="margin-right: 6px;"></i> Add New</span>
                                <input type="radio" name="holiday_master_radio" id="hm_0" value="0">
                              </label>`;
                            $('#holiday_master_list_container').html(iHtml);
                            holiday_masters = response.data;
                            document.getElementById('holiday_master_id').value = response.latest_data.id;
                            document.getElementById('holiday_master_id_div').innerHTML = response.latest_data.name;
                            $('#openGoalModal').modal('hide');
                        }else{
                            $('#goal_modal_error').html(response.message);
                        }
                    }
                });
            }
            return false;
        }

        function formValidation() {
            isReturn = true;
            var financial_year_id = document.getElementById('financial_year_id').value;
            var holiday_master_id = document.getElementById('holiday_master_id').value;
            var t_start = document.getElementById('t_start').value;
            var t_end = document.getElementById('t_end').value;

            if(financial_year_id){
                document.getElementById('financial_year_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('financial_year_id_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(holiday_master_id){
                document.getElementById('holiday_master_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('holiday_master_id_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(t_start){
                document.getElementById('t_start').classList.remove('dangerBoader');
            }else{
                document.getElementById('t_start').classList.add('dangerBoader');
                isReturn = false;
            }

            if(t_end){
                document.getElementById('t_end').classList.remove('dangerBoader');
            }else{
                document.getElementById('t_end').classList.add('dangerBoader');
                isReturn = false;
            }

            if (!validateAllowedImageFile('holiday_image', 'holiday_image_error', true, false, 'holiday image')) {
                isReturn = false;
            }

            return isReturn;
        }
    </script>

    <script type="text/javascript">
        var financial_years = <?php echo json_encode($financial_year_list);?>;
        var holiday_masters = <?php echo json_encode($holiday_master_list);?>;
        var countries = <?php echo json_encode($country_list);?>;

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

        /* Holiday Master Modal JS */
        function selectHolidayMaster() {
            var hm_type = document.getElementById('holiday_master_type').value;
            var selected = $('input[name="holiday_master_radio"]:checked');
            var hm = selected.val();

            if(hm === "0" || hm === 0){
                openAddNewHolidayMaster();
                return;
            }

            var hm_details = holiday_masters.find(item => item.id == hm);

            if(hm_details){
              document.getElementById(hm_type+'_div').innerHTML = hm_details.name;
              document.getElementById(hm_type).value = hm_details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('holidayMasterModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select master holiday');
            }
        }

        function clickHolidayMaster(index) {
            document.getElementById('holiday_master_type').value = index;
            let modalObj = new bootstrap.Modal(document.getElementById('holidayMasterModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#holidayMasterSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.holiday-master-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.holiday-master-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Country Modal JS (for Goal/Master Holiday Modal) */
        function selectCountry() {
            var country_type = document.getElementById('country_type').value;
            var selected = $('input[name="country"]:checked');
            var country = selected.val();
            var country_details = countries.find(item => item.id == country);

            if(country_details){
              document.getElementById(country_type+'_div').innerHTML = country_details.name;
              document.getElementById(country_type).value = country_details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('countryModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select country');
            }
        }

        function clickCountry(index) {
            document.getElementById('country_type').value = index;
            let modalObj = new bootstrap.Modal(document.getElementById('countryModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#countrySearch', function () {
            var value = $(this).val().toLowerCase();
            $('.country-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.country-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Datepicker initialization */
        $('#t_start').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });
        $('#t_end').datepicker({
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
    @include('partials.company_icon_validation', [
        'iconInputId' => 'holiday_image',
        'iconErrorId' => 'holiday_image_error',
        'iconRequired' => false,
        'iconLabel' => 'holiday image',
    ])
@endsection