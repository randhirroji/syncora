@extends('layouts.backend')


@section('css_after')
@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Profile</h2>
          <p>Manage and update your personal information.</p>
          <div class="breadcrumb">Dashboard / Profile / Personal</div>
        </div>
    </section>
    
    @include('profile.user.common')
    
    <section class="company-profile-content">
        <form action="{{route('profile.update_personal')}}" method="post"  enctype="multipart/form-data" onsubmit="return formValidationPersonal();">
          @csrf
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Personal Information</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-3">
                      <div class="form-field">
                        <label for="title">Title <span class="req">*</span></label>
                        <input type="text" class="form-input" name="title" id="title" value="{{$details->title}}" readonly>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-field">
                        <label for="first_name">First Name <span class="req">*</span></label>
                        <input type="text" class="form-input" name="first_name" id="first_name" value="{{$details->first_name}}" readonly>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-field">
                        <label for="middle_name">Middle Name <span class="req">*</span></label>
                        <input type="text" class="form-input" name="middle_name" id="middle_name" value="{{$details->middle_name}}" readonly>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-field">
                        <label for="last_name">Last Name <span class="req">*</span></label>
                        <input type="text" class="form-input" name="last_name" id="last_name" value="{{$details->last_name}}" readonly>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="dob">Birthday <span class="req">*</span></label>
                        <div class="date-input-wrapper">
                          <i class="fa-regular fa-calendar"></i>
                          <input type="text" class="form-input" name="dob" id="dob" value="{{$details->dob}}">
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="email_personal">Email (Personal) <span class="text-danger">*</span></label>
                        <div class="row">
                            <div class="col-sm-10">
                                <input class="form-input" id="email_personal" type="text" name="email_personal" placeholder=""  value="{{$details->email_personal}}" />
                            </div>
                            <div class="col-sm-2" id="is_verify_view">
                                @if($details->email_personal_verify == 0)
                                    <a href="javascript:void(0);" onclick="openVerifyModal(1);">
                                        <span class="btn btn-success btn-sm">Verify</span>
                                    </a>
                                @else
                                    <span class="btn btn-success btn-sm"> Verified</span>
                                @endif
                            </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-2">
                      <div class="form-field">
                        <label for="country_id">Country <span class="text-danger">*</span></label>
                        <select id="country_id" name="country_id"  class="form-input">
                            <option value="">Select Country</option>
                            @foreach($country_list as $c)
                                <option 
                                    value="{{ $c->id }}"
                                    data-flag="{{ strtolower($c->sortname) }}"
                                    data-code="+{{ $c->phonecode }}" 
                                    @if($details->country_id == $c->id) selected @endif>
                                    {{ $c->name }} (+{{ $c->phonecode }})
                                </option>
                            @endforeach
                        </select>
                      </div>
                    </div>
                    <div class="col-sm-4">
                      <div class="form-field">
                        <label for="contact_no">Contact No <span class="text-danger">*</span></label>
                        <input class="form-input" id="contact_no" type="text" name="contact_no" placeholder=""  value="{{$details->contact_no}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="whats_app">Whatsapp</label>
                        <input type="text" id="whats_app" name="whats_app" class="form-input" value="{{$details->whats_app}}">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="linkedin">LinkedIn</label>
                        <input type="text" class="form-input" id="linkedin" name="linkedin" value="{{$details->linkedin}}">
                      </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="row">
                            <div class="col-sm-8">
                                <div class="form-field">  
                                    <label for="profile_image">Profile Image <span class="text-danger">*</span></label>
                                    <input type="file" class="form-input" name="profile_image" id="profile_image" accept=".jpg,.jpeg,.png,.gif,.bmp,image/jpeg,image/png,image/gif,image/bmp">
                                    <small class="text-muted d-block mt-1">Allowed formats: JPG, PNG, GIF, BMP</small>
                                    <small id="profile_image_error" class="text-danger d-none mt-1"></small>
                                </div>
                            </div>
                            <div class="col-sm-4 text-right">
                                <img class="img-circle avatar" style="margin-top=20px;" src="<?php echo ($details->profile_image)?asset('').'/uploads/user_images/'.$details->profile_image : asset('').'image/avatar1.png'; ?>" width="80" height="80">
                            </div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Permanent Address</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="p_country">Country <span class="req">*</span></label>
                        <input type="hidden" name="p_country" id="p_country" value="{{$details->p_country}}">
                        <div class="form-input" id="p_country_div" onclick="clickCountry('p_country');">
                          @if($details->p_country_name)
                            {{$details->p_country_name}}
                          @else  
                            Select Country
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="p_state">State <span class="req">*</span></label>
                        <input type="hidden" name="p_state" id="p_state" value="{{$details->p_state}}">
                        <div class="form-input" id="p_state_div" onclick="clickState('p_state');">
                          @if($details->p_state_name)
                            {{$details->p_state_name}}
                          @else  
                            Select State
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="p_city">City <span class="req">*</span></label>
                        <input type="hidden" name="p_city" id="p_city" value="{{$details->p_city}}">
                        <div class="form-input" id="p_city_div" onclick="clickCity('p_city');">
                          @if($details->p_city_name)
                            {{$details->p_city_name}}
                          @else  
                            Select City
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="p_postal_address">Postal Address <span class="req">*</span></label>
                        <input type="text" id="p_postal_address" name="p_postal_address" class="form-input" value="{{$details->p_postal_address}}">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="p_zip">Zipcode <span class="req">*</span></label>
                        <input type="text" id="p_zip" name="p_zip" class="form-input" value="{{$details->p_zip}}">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="p_nearest_landmark">Nearest Landmark</label>
                        <input type="text" id="p_nearest_landmark" name="p_nearest_landmark" class="form-input" value="{{$details->p_nearest_landmark}}">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Current Address</h3>
                <div class="form-field">
                  <label class="off-day-item off-day-item-content form-input">
                    <input type="checkbox" name="same_as" id="same_as" onchange="openAndHideCurrentAddress(this)" @if($details->same_as == 1) checked @endif>
                    Same as permanent address.
                  </label>
                </div>
                
                <div class="form-grid">
                    <div class="row g-4 mt-0" id="current_address_div" style="@if($details->same_as == 1) display:none; @endif">
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="c_country">Country <span class="req">*</span></label>
                            <input type="hidden" name="c_country" id="c_country" value="{{$details->c_country}}">
                            <div class="form-input" id="c_country_div" onclick="clickCountry('c_country');">
                              @if($details->c_country_name)
                                {{$details->c_country_name}}
                              @else  
                                Select Country
                              @endif
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="c_state">State <span class="req">*</span></label>
                            <input type="hidden" name="c_state" id="c_state" value="{{$details->c_state}}">
                            <div class="form-input" id="c_state_div" onclick="clickState('c_state');">
                              @if($details->c_state_name)
                                {{$details->c_state_name}}
                              @else  
                                Select State
                              @endif
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="c_city">City <span class="req">*</span></label>
                            <input type="hidden" name="c_city" id="c_city" value="{{$details->c_city}}">
                            <div class="form-input" id="c_city_div" onclick="clickCity('c_city');">
                              @if($details->c_city_name)
                                {{$details->c_city_name}}
                              @else  
                                Select City
                              @endif
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="c_postal_address">Postal Address <span class="req">*</span></label>
                            <input type="text" id="c_postal_address" name="c_postal_address" class="form-input" value="{{$details->c_postal_address}}">
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="c_zip">Zipcode <span class="req">*</span></label>
                            <input type="text" id="c_zip" name="c_zip" class="form-input" value="{{$details->c_zip}}">
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="c_nearest_landmark">Nearest Landmark</label>
                            <input type="text" id="c_nearest_landmark" name="c_nearest_landmark" class="form-input" value="{{$details->c_nearest_landmark}}">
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
              <a href="{{route('user.role')}}" class="btn">Back</a>
              <button type="submit" class="btn btn-primary">Next <i class="fa-solid fa-arrow-right"></i></button>
            </div>
          </div>

          <div class="mb-5">&nbsp;</div>
        </form>
    </section>

    <div class="modal fade" id="verifyModal" role="dialog">
      <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
            <h4 class="modal-title" style="font-size: 20px; color:#fff;">Email Verify</h4>
          </div>
          <form method="get" onsubmit="return formValidationEmailVerify();">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                  <small class="text-success" id="email_personal_verify_success"></small>
                </div>
                <input type="hidden" name="id" id="dependencie_id" value="">
                <div class="form-group">
                  <label for="version_id">Email</label>
                  <div class="form-control" id="question_div">
                      
                  </div>
                </div>
                <div class="form-group">
                  <label for="verification_code">Verification Code  <span class="text-danger">*</span></label>
                  <input class="form-control" id="verification_code" type="text" name="verification_code" />
                </div>
                <div class="form-group">
                  <small class="text-danger" id="email_personal_verify_div"></small>
                </div>
            </div>
            <div class="" style="padding: 15px;">
              <div class="row">
                  <div class="col-sm-6">
                      <a href="javascript:void(0);" onclick="openVerifyModal(2);">
                          Resend verification email 
                      </a>
                  </div>
                  <div class="col-sm-6" style="text-align: right;">
                      <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                      <button type="submit" class="btn btn-info">
                        Verify
                      </button>
                  </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>    

    <!-- Modal -->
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
            <button type="button" class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button type="button" class="btn-primary" onclick="selectCountry();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="stateModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-map-location-dot"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select State</h4>
                <p class="app-modal-subtitle">Choose a state from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search state..." name="stateSearch" id="stateSearch">
            </div>

            <input type="hidden" name="state_type" id="state_type" value="">

            <div class="app-modal-list" id="state_list">
              @foreach($state_list as $value)
                <label class="app-modal-item state-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="state" id="state_{{$value->id}}" value="{{$value->id}}">
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button type="button" class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button type="button" class="btn-primary" onclick="selectState();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="cityModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-city"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select City</h4>
                <p class="app-modal-subtitle">Choose a city from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search city..." name="citySearch" id="citySearch">
            </div>

            <input type="hidden" name="city_type" id="city_type" value="">

            <div class="app-modal-list" id="city_list">
              @foreach($city_list as $value)
                <label class="app-modal-item city-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="city" id="city_{{$value->id}}" value="{{$value->id}}">
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button type="button" class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button type="button" class="btn-primary" onclick="selectCity();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')

    <script type="text/javascript">
        var countries = <?php echo json_encode($country_list);?>;
        function selectCountry() {
            var country_type = document.getElementById('country_type').value;
            console.log(country_type);
            var selected = $('input[name="country"]:checked');
            var country = selected.val();
            var country_details = countries.find(item => item.id == country);

            console.log(country_details);
            if(country_details){
              document.getElementById(country_type+'_div').innerHTML = country_details.name;
              document.getElementById(country_type).value = country_details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('countryModal'));
              modal.hide();

              if(country_type == "c_country"){
                changeCurrentCountry();
                document.getElementById('c_state_div').innerHTML = "Select State";
                document.getElementById('c_state').value = "";
                document.getElementById('c_city_div').innerHTML = "Select City";
                document.getElementById('c_city').value = "";
              }else{
                changeCountry();
                document.getElementById('p_state_div').innerHTML = "Select State";
                document.getElementById('p_state').value = "";
                document.getElementById('p_city_div').innerHTML = "Select City";
                document.getElementById('p_city').value = "";
              }
              
            }else{
              alert('Please select country');
            }
            
          }

          function clickCountry(index) {
            document.getElementById('country_type').value = index;
            $('#countrySearch').val('');
            $('.country-item').show();
            modalGoal = new bootstrap.Modal(document.getElementById('countryModal'));
            modalGoal.show();
          }

          $(document).on('input keyup', '#countrySearch', function () {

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
    <script type="text/javascript">
        var states = <?php echo json_encode($state_list);?>;
        function selectState() {
            var state_type = document.getElementById('state_type').value;
            console.log(state_type);
            console.log(states);
            var selected = $('input[name="state"]:checked');
            var state = selected.val();
            console.log(state);
            var state_details = states.find(item => item.id == state);

            console.log(state_details);
            if(state_details){
              document.getElementById(state_type+'_div').innerHTML = state_details.name;
              document.getElementById(state_type).value = state_details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('stateModal'));
              modal.hide();

              if(state_type == "c_state"){
                changeCurrentState();
                document.getElementById('c_city_div').innerHTML = "Select City";
                document.getElementById('c_city').value = "";
              }else{
                changeState();
                document.getElementById('p_city_div').innerHTML = "Select City";
                document.getElementById('p_city').value = "";
              }
              
            }else{
              alert('Please select state');
            }
            
          }

          function clickState(index) {
            document.getElementById('state_type').value = index;
            $('#stateSearch').val('');
            $('.state-item').show();
            modalGoal = new bootstrap.Modal(document.getElementById('stateModal'));
            modalGoal.show();
          }

          $(document).on('input keyup', '#stateSearch', function () {

              var value = $(this).val().toLowerCase();

              $('.state-item').each(function () {

                  var state = $(this).find('span').text().toLowerCase();

                  $(this).toggle(state.indexOf(value) > -1);

              });

          });

          $(document).on('click', '.state-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
          });
    </script>
    <script type="text/javascript">
        var cities = <?php echo json_encode($city_list);?>;
        function selectCity() {
            var city_type = document.getElementById('city_type').value;
            console.log(city_type);
            var selected = $('input[name="city"]:checked');
            var city = selected.val();
            var city_details = cities.find(item => item.id == city);

            console.log(city_details);
            if(city_details){
              document.getElementById(city_type+'_div').innerHTML = city_details.name;
              document.getElementById(city_type).value = city_details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('cityModal'));
              modal.hide();
              
            }else{
              alert('Please select city');
            }
            
          }

          function clickCity(index) {
            document.getElementById('city_type').value = index;
            $('#citySearch').val('');
            $('.city-item').show();
            modalGoal = new bootstrap.Modal(document.getElementById('cityModal'));
            modalGoal.show();
          }

          $(document).on('input keyup', '#citySearch', function () {

              var value = $(this).val().toLowerCase();

              $('.city-item').each(function () {

                  var city = $(this).find('span').text().toLowerCase();

                  $(this).toggle(city.indexOf(value) > -1);

              });

          });

          $(document).on('click', '.city-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
          });
    </script>

    <script type="text/javascript">         

        var email_modal = new bootstrap.Modal(document.getElementById('verifyModal'));

        function formValidationEmailVerify(){
            var verification_code = document.getElementById('verification_code').value;

            if(verification_code){
                document.getElementById('verification_code').classList.remove('dangerBoader');
                var data = {};
                data.user_id = {{session()->get('pmz_user_id')}};
                data.verification_code = verification_code;

                $.get("{{route('employee.verify_email')}}", data)
                  .done(function( response ) {
                    console.log(response);
                    // response = JSON.parse(response);
                    
                    if(response == 1){
                        document.getElementById('is_verify_view').innerHTML = '<span class="btn btn-success btn-sm"> Verified</span>';
                        email_modal.hide();
                    }else{
                        document.getElementById('email_personal_verify_div').innerHTML = "Invalid verification code";
                    }

                  });
            }else{
                document.getElementById('verification_code').classList.add('dangerBoader');
            }

            return false;
        }

        function openVerifyModal(type){

            var email_personal = document.getElementById('email_personal').value;

            if(email_personal){
                var data = {};
                data.email_personal = email_personal;
                data.user_id = {{session()->get('pmz_user_id')}};

                $.get("{{route('employee.send_verify_email')}}", data)
                  .done(function( response ) {
                    // console.log(response);
                    response = JSON.parse(response);
                    
                    if(type == 1){
                        document.getElementById('email_personal_verify_success').innerHTML = "We sent a verification code to your email address.";
                    }else{
                        document.getElementById('email_personal_verify_success').innerHTML = "We have resent the verification code to your email address.";
                    }
                  });

                document.getElementById('question_div').innerHTML = email_personal
                document.getElementById('verification_code').value = "";
                document.getElementById('email_personal_verify_div').innerHTML = "";
                email_modal.show();
            }else{
                alert('Email required');
            }
            
        }

        document.getElementById('contact_no').addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
        
        function formatCountry(option) {
            if (!option.id) return option.text;

            const flag = $(option.element).data('flag');
            const code = $(option.element).data('code');

            if (!flag) return option.text;

            return $(
                `<span>
                    <img src="https://flagcdn.com/w20/${flag}.png" style="width:20px; margin-right:8px;">
                    ${option.text}
                </span>`
            );
        }

        $('#country_id').select2({
            templateResult: formatCountry,
            templateSelection: formatCountry,
            width: '100%'
        });

        $('#dob').datepicker({
            autoclose: true,
            endDate: new Date(),
            format: "yyyy-mm-dd"
        });

        function changeCountry(){
            var data = {};
            data.country_id = document.getElementById('p_country').value;

            $.get("{{route('common.state')}}", data)
              .done(function( response ) {
                // console.log(response);
                response = JSON.parse(response);
                states = response.result;
                var city_modal_body = ``;
                var role_modal_body = `<option value="">Select State</option>`;
                response.result.forEach(function(val){
                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+val.name+`
                  </option>`;

                  city_modal_body = city_modal_body+`<label class="app-modal-item state-item">
                        <span class="app-modal-item-name">`+val.name+`</span>
                        <input type="radio" name="state" id="state_`+val.id+`" value="`+val.id+`">
                      </label>`;
                });
                document.getElementById('p_state').innerHTML = role_modal_body;
                document.getElementById('state_list').innerHTML = city_modal_body;
              });
        }

        function changeState(){

            var data = {};
            data.state_id = document.getElementById('p_state').value;

            $.get("{{route('common.city')}}", data)
              .done(function( response ) {
                // console.log(response);
                response = JSON.parse(response);
                cities = response.result;
                var city_modal_body = ``;
                var role_modal_body = `<option value="">Select City</option>`;
                response.result.forEach(function(val){
                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+val.name+`
                  </option>`;

                  city_modal_body = city_modal_body+`<label class="app-modal-item city-item">
                        <span class="app-modal-item-name">`+val.name+`</span>
                        <input type="radio" name="city" id="city_`+val.id+`" value="`+val.id+`">
                      </label>`;
                });
                document.getElementById('p_city').innerHTML = role_modal_body;
                document.getElementById('city_list').innerHTML = city_modal_body;
              });
        }

        function changeCurrentCountry(){
            var data = {};
            data.country_id = document.getElementById('c_country').value;

            $.get("{{route('common.state')}}", data)
              .done(function( response ) {
                // console.log(response);
                response = JSON.parse(response);
                states = response.result;
                
                var city_modal_body = ``;
                var role_modal_body = `<option value="">Select State</option>`;
                response.result.forEach(function(val){
                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+val.name+`
                  </option>`;

                  city_modal_body = city_modal_body+`<label class="app-modal-item state-item">
                        <span class="app-modal-item-name">`+val.name+`</span>
                        <input type="radio" name="state" id="state_`+val.id+`" value="`+val.id+`">
                      </label>`;
                });
                document.getElementById('c_state').innerHTML = role_modal_body;
                document.getElementById('state_list').innerHTML = city_modal_body;
              });
        }

        function changeCurrentState(){

            var data = {};
            data.state_id = document.getElementById('c_state').value;

            $.get("{{route('common.city')}}", data)
              .done(function( response ) {
                // console.log(response);
                response = JSON.parse(response);
                cities = response.result;
                
                var city_modal_body = ``;
                var role_modal_body = `<option value="">Select City</option>`;
                response.result.forEach(function(val){
                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+val.name+`
                  </option>`;

                  city_modal_body = city_modal_body+`<label class="app-modal-item city-item">
                        <span class="app-modal-item-name">`+val.name+`</span>
                        <input type="radio" name="city" id="city_`+val.id+`" value="`+val.id+`">
                      </label>`;
                });
                document.getElementById('c_city').innerHTML = role_modal_body;
                document.getElementById('city_list').innerHTML = city_modal_body;
              });
        }

        function formValidationPersonal(){
            isReturn = true;
            var dob = document.getElementById('dob').value;
            var email_personal = document.getElementById('email_personal').value;
            var country_id = document.getElementById('country_id').value;
            var contact_no = document.getElementById('contact_no').value;
            var whats_app = document.getElementById('whats_app').value;
            var p_country = document.getElementById('p_country').value;
            var p_state = document.getElementById('p_state').value;
            var p_postal_address = document.getElementById('p_postal_address').value;
            var p_city = document.getElementById('p_city').value;
            var p_zip = document.getElementById('p_zip').value;
            var p_nearest_landmark = document.getElementById('p_nearest_landmark').value;
            var c_country = document.getElementById('c_country').value;
            var c_state = document.getElementById('c_state').value;
            var c_postal_address = document.getElementById('c_postal_address').value;
            var c_city = document.getElementById('c_city').value;
            var c_zip = document.getElementById('c_zip').value;
            var c_nearest_landmark = document.getElementById('c_nearest_landmark').value;

            if(dob){
                document.getElementById('dob').classList.remove('dangerBoader');
            }else{
                document.getElementById('dob').classList.add('dangerBoader');
                isReturn = false;
            }

            if(email_personal){
                document.getElementById('email_personal').classList.remove('dangerBoader');
            }else{
                document.getElementById('email_personal').classList.add('dangerBoader');
                isReturn = false;
            }

            var select2Box = $('#country_id')
                .next('.select2-container')
                .find('.select2-selection');

            if (country_id) {
                select2Box.removeClass('dangerBoader');
            } else {
                select2Box.addClass('dangerBoader');
                isReturn = false;
            }

            if(contact_no){
                if (contact_no.length < 6 || contact_no.length > 15) {
                    document.getElementById('contact_no').classList.add('dangerBoader');
                    isReturn = false;
                }else{
                    document.getElementById('contact_no').classList.remove('dangerBoader');
                }
            }else{
                document.getElementById('contact_no').classList.add('dangerBoader');
                isReturn = false;
            }

            // if(whats_app){
            //     document.getElementById('whats_app').classList.remove('dangerBoader');
            // }else{
            //     document.getElementById('whats_app').classList.add('dangerBoader');
            //     isReturn = false;
            // }

            

            @php($profileImageRequired = !$details->profile_image)
            if (!validateAllowedImageFile('profile_image', 'profile_image_error', true, {{ $profileImageRequired ? 'true' : 'false' }}, 'profile image')) {
                isReturn = false;
            }

            if(p_country){
                document.getElementById('p_country_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('p_country_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(p_state){
                document.getElementById('p_state_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('p_state_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(p_city){
                document.getElementById('p_city_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('p_city_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(p_postal_address){
                document.getElementById('p_postal_address').classList.remove('dangerBoader');
            }else{
                document.getElementById('p_postal_address').classList.add('dangerBoader');
                isReturn = false;
            }

            if(p_zip){
                document.getElementById('p_zip').classList.remove('dangerBoader');
            }else{
                document.getElementById('p_zip').classList.add('dangerBoader');
                isReturn = false;
            }

            // if(p_nearest_landmark){
            //     document.getElementById('p_nearest_landmark').classList.remove('dangerBoader');
            // }else{
            //     document.getElementById('p_nearest_landmark').classList.add('dangerBoader');
            //     isReturn = false;
            // }

            if (!document.getElementById('same_as').checked) {

                if(c_country){
                    document.getElementById('c_country_div').classList.remove('dangerBoader');
                }else{
                    document.getElementById('c_country_div').classList.add('dangerBoader');
                    isReturn = false;
                }

                if(c_state){
                    document.getElementById('c_state_div').classList.remove('dangerBoader');
                }else{
                    document.getElementById('c_state_div').classList.add('dangerBoader');
                    isReturn = false;
                }

                if(c_city){
                    document.getElementById('c_city_div').classList.remove('dangerBoader');
                }else{
                    document.getElementById('c_city_div').classList.add('dangerBoader');
                    isReturn = false;
                }

                if(c_postal_address){
                    document.getElementById('c_postal_address').classList.remove('dangerBoader');
                }else{
                    document.getElementById('c_postal_address').classList.add('dangerBoader');
                    isReturn = false;
                }

                if(c_zip){
                    document.getElementById('c_zip').classList.remove('dangerBoader');
                }else{
                    document.getElementById('c_zip').classList.add('dangerBoader');
                    isReturn = false;
                }

                // if(c_nearest_landmark){
                //     document.getElementById('c_nearest_landmark').classList.remove('dangerBoader');
                // }else{
                //     document.getElementById('c_nearest_landmark').classList.add('dangerBoader');
                //     isReturn = false;
                // }

            }

            return isReturn;
        }
        

        function openAndHideCurrentAddress(checkbox){
          console.log(checkbox);
            if(checkbox.checked == true){
                document.getElementById('current_address_div').style.display = 'none';
            }else{
                document.getElementById('current_address_div').style.display = 'flex';
           }
        }
    </script>
    @include('partials.company_icon_validation', [
        'iconInputId' => 'profile_image',
        'iconErrorId' => 'profile_image_error',
        'iconRequired' => !$details->profile_image,
        'iconLabel' => 'profile image',
    ])
@endsection