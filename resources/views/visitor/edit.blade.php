@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Visitor</h2>
          <p>Edit and update visitor profile for your organization.</p>
          <div class="breadcrumb">Dashboard / Visitor / Edit Visitor</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('visitor.update')}}" method="post" enctype="multipart/form-data" onsubmit="return formValidation();">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Personal Information</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-3">
                      <div class="form-field">
                        <label for="title">Title <span class="req">*</span></label>
                        <input type="hidden" name="title" id="title" value="{{$details->title}}">
                        <div class="form-input" id="title_div" onclick="clickTitle('title');">
                          @if(isset($details->title) && $details->title)
                            {{$details->title}}
                          @else
                            Select Title
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-field">
                        <label for="first_name">First Name <span class="req">*</span></label>
                        <input class="form-input" id="first_name" type="text" name="first_name" placeholder="" value="{{$details->first_name}}" />
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-field">
                        <label for="middle_name">Middle Name </label>
                        <input class="form-input" id="middle_name" type="text" name="middle_name" placeholder="" value="{{$details->middle_name}}" />
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-field">
                        <label for="last_name">Last Name <span class="req">*</span></label>
                        <input class="form-input" id="last_name" type="text" name="last_name" placeholder="" value="{{$details->last_name}}" />
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="company_name">Company Name </label>
                        <input class="form-input" id="company_name" type="text" name="company_name" placeholder="" value="{{$details->company_name}}" />
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="company_mobile">Mobile </label>
                        <input class="form-input" id="company_mobile" type="text" name="company_mobile" placeholder="" value="{{$details->company_mobile}}" />
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="company_email">Email</label>
                        <input class="form-input" id="company_email" type="email" name="company_email" placeholder="" value="{{$details->company_email}}" />
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="address">Address</label>
                        <input class="form-input" id="address" type="text" name="address" placeholder="" value="{{$details->address}}" />
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-field">
                        <label for="visit_date">Visit Date <span class="req">*</span></label>
                        <input class="form-input" id="visit_date" type="text" name="visit_date" autocomplete="off" placeholder="YYYY-MM-DD" value="{{ ($details->visit_date && $details->visit_date != '0000-00-00') ? $details->visit_date : '' }}" />
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-field">
                        <label for="check_in">Check In <span class="req">*</span></label>
                        <input class="form-input" id="check_in" type="time" name="check_in" placeholder="" value="{{$details->check_in}}" />
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-field">
                        <label for="check_out">Check Out <span class="req">*</span></label>
                        <input class="form-input" id="check_out" type="time" name="check_out" placeholder="" value="{{$details->check_out}}" />
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-field">
                        <label for="vehicle_number">Vehicle Number</label>
                        <input class="form-input" id="vehicle_number" type="text" name="vehicle_number" placeholder="" value="{{$details->vehicle_number}}" />
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-field">
                        <label for="purpose">Purpose <span class="req">*</span></label>
                        <textarea class="form-textarea" id="purpose" name="purpose" rows="4">{{$details->purpose}}</textarea>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Profile Logo</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-12">
                      <div class="form-field">
                        <label>Photo</label>
                        <div class="logo-upload-wrapper">
                          @if($details->photo)
                            <img src="{{ asset('uploads/visitor/'.$details->photo) }}" style="width: 50px; height: 50px; border-radius: 50%; margin-right: 10px;">
                          @endif
                          <input type="file" class="form-input" name="photo" id="photo" accept="image/*">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Status</h3>
                <div class="form-grid">
                  <div class="row g-4">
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

    <!-- Title Modal -->
    <div class="modal fade" id="titleModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-circle-user"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Title</h4>
                <p class="app-modal-subtitle">Choose a honorific title</p>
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
                <input type="radio" name="title_radio" id="t_mr" value="Mr" @if($details->title == 'Mr') checked @endif>
              </label>
              <label class="app-modal-item title-item">
                <span class="app-modal-item-name">Mrs</span>
                <input type="radio" name="title_radio" id="t_mrs" value="Mrs" @if($details->title == 'Mrs') checked @endif>
              </label>
              <label class="app-modal-item title-item">
                <span class="app-modal-item-name">Other</span>
                <input type="radio" name="title_radio" id="t_other" value="Other" @if($details->title == 'Other') checked @endif>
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
                  <input type="radio" name="country" id="country_{{$value->id}}" value="{{$value->id}}" @if(isset($details->country_id) && $value->id == $details->country_id) checked @endif>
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
        $('#visit_date').datepicker({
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
            var title = document.getElementById('title').value;
            var first_name = document.getElementById('first_name').value;
            var last_name = document.getElementById('last_name').value;
            var visit_date = document.getElementById('visit_date').value;
            var check_in = document.getElementById('check_in').value;
            var check_out = document.getElementById('check_out').value;
            var purpose = document.getElementById('purpose').value;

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

            if(visit_date){
                document.getElementById('visit_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('visit_date').classList.add('dangerBoader');
                isReturn = false;
            }

            if(check_in){
                document.getElementById('check_in').classList.remove('dangerBoader');
            }else{
                document.getElementById('check_in').classList.add('dangerBoader');
                isReturn = false;
            }

            if(check_out){
                document.getElementById('check_out').classList.remove('dangerBoader');
            }else{
                document.getElementById('check_out').classList.add('dangerBoader');
                isReturn = false;
            }

            if(purpose){
                document.getElementById('purpose').classList.remove('dangerBoader');
            }else{
                document.getElementById('purpose').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }
    </script>

    <script type="text/javascript">
        var countries = <?php echo json_encode($country_list);?>;

        /* Title Modal JS */
        function selectTitle() {
            var target = document.getElementById('title_target').value;
            var selected = $('input[name="title_radio"]:checked');
            var val = selected.val();

            if(val){
              document.getElementById(target+'_div').innerHTML = val;
              document.getElementById(target).value = val;

              var modal = bootstrap.Modal.getInstance(document.getElementById('titleModal'));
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
            let modalObj = new bootstrap.Modal(document.getElementById('titleModal'));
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

        /* Country Modal JS */
        function selectCountry() {
            var country_type = document.getElementById('country_type').value;
            var selected = $('input[name="country"]:checked');
            var country = selected.val();
            var country_details = countries.find(item => item.id == country);

            if(country_details){
              document.getElementById(country_type+'_div').innerHTML = country_details.name;
              document.getElementById(country_type).value = country_details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('countryModal'));
              modal.hide();
            }else{
              alert('Please select country');
            }
        }

        function clickCountry(index) {
            document.getElementById('country_type').value = index;
            modalGoal = new bootstrap.Modal(document.getElementById('countryModal'));
            modalGoal.show();
        }

        $(document).on('keyup', '#countrySearch', function () {
            var value = $(this).val().toLowerCase();
            $('.country-item').each(function () {
                var country = $(this).find('span').text().toLowerCase();
                $(this).toggle(country.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.country-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });
    </script>
@endsection