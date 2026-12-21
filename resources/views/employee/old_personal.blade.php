@extends('layouts.backend')


@section('css_after')


  <style type="text/css">
    .modal-modal {
      border-radius: 12px;
      overflow: hidden;
    }

    .modal-list {
      max-height: 400px;
      overflow-y: auto;
    }

    .modal-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 8px 5px;
      cursor: pointer;
    }

    .modal-item img {
      width: 22px;
      height: 16px;
      margin-right: 10px;
    }

    .modal-item span {
      flex: 1;
      margin-left: 8px;
    }

    .modal-item:hover {
      background: #f5f5f5;
      border-radius: 6px;
    }

    .modal-footer {
      padding: 12px 16px;
    }
  </style>
@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Old Users Management</h2>
          <p>Update and manage existing user accounts for your organization.</p>
          <div class="breadcrumb">Dashboard / Users / Edit Users</div>
        </div>
    </section>

    <section class="company-profile-content">
        <form action="{{route('employee.old_personal_save')}}" method="post">
            @csrf
            <input type="hidden" name="id" value="{{$details->id}}">
            <div class="row g-4">
                <div class="col-xl-12">
                    <div class="s-card form-card">
                        <h3>Personal Information</h3>
                        <div class="form-grid">
                            <div class="row g-4">
                                <div class="col-md-6">
                                  <div class="form-field">
                                    <label for="dob">Birthday </label>
                                    <div class="date-input-wrapper">
                                      <i class="fa-regular fa-calendar"></i>
                                      <input type="text" class="form-input" name="dob" id="dob" value="{{$details->dob}}">
                                    </div>
                                  </div>
                                </div>
                                <div class="col-sm-6">
                                  <div class="form-field">
                                    <label for="email_personal">Email (Personal) </label>
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <input class="form-input" id="email_personal" type="text" name="email_personal" placeholder=""  value="{{$details->email_personal}}" />
                                        </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="col-sm-2">
                                  <div class="form-field">
                                    <label for="country_id">Country </label>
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
                                    <label for="contact_no">Contact No </label>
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
                                                <label for="profile_image">Profile Image </label>
                                                <input type="file" class="form-input" name="profile_image" id="profile_image" value="Logo">
                                            </div>
                                        </div>
                                        <div class="col-sm-4 text-right">
                                            <img class="img-circle avatar" style="margin-top=20px;" src="<?php echo ($details->profile_image)?asset('').'/uploads/user_images/'.$details->profile_image : asset('').'image/avatar1.png'; ?>" width="80" height="80">
                                        </div>
                                    </div>
                                </div>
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
                            <label for="p_country">Country </label>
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
                            <label for="p_state">State </label>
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
                            <label for="p_city">City </label>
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
                            <label for="p_postal_address">Postal Address</label>
                            <input type="text" id="p_postal_address" name="p_postal_address" class="form-input" value="{{$details->p_postal_address}}">
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="p_zip">Zipcode </label>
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
                                <label for="c_country">Country </label>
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
                                <label for="c_state">State </label>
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
                                <label for="c_city">City </label>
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
                                <label for="c_postal_address">Postal Address </label>
                                <input type="text" id="c_postal_address" name="c_postal_address" class="form-input" value="{{$details->c_postal_address}}">
                              </div>
                            </div>
                            <div class="col-md-6">
                              <div class="form-field">
                                <label for="c_zip">Zipcode </label>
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
                    <button type="submit" class="btn btn-primary">Next <i class="fa-solid fa-arrow-right"></i></button>
                </div>
            </div>

            <div class="mb-5">
                &nbsp;
            </div>
        </form>
    </section>
    <!-- Modal -->
    <div class="modal fade" id="countryModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-modal">

          <!-- Header -->
          <div class="modal-header border-0">
            <h5 class="modal-title">Select Country</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <!-- Search -->
          <div class="px-3 pb-2">
            <input type="text" class="form-control" placeholder="Search country..." name="countrySearch" id="countrySearch">
          </div>

          <input type="hidden" name="country_type" id="country_type" value="">

          <!-- Body -->
          <div class="modal-body pt-0 modal-list">
            @foreach($country_list as $value)
              <div class="modal-item country-item">
                <img src="https://flagcdn.com/w40/{{strtolower($value->sortname)}}.png">
                <span>{{$value->name}}</span>
                <input type="radio" name="country" id="country_{{$value->id}}" value="{{$value->id}}">
              </div>
            @endforeach

          </div>

          <!-- Footer -->
          <div class="modal-footer border-0 justify-content-between">
            <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
            <button class="btn btn-primary" onclick="selectCountry();">Select</button>
          </div>

        </div>
      </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="stateModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-modal">

          <!-- Header -->
          <div class="modal-header border-0">
            <h5 class="modal-title">Select State</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <!-- Search -->
          <div class="px-3 pb-2">
            <input type="text" class="form-control" placeholder="Search state..." name="stateSearch" id="stateSearch">
          </div>

          <input type="hidden" name="state_type" id="state_type" value="">

          <!-- Body -->
          <div class="modal-body pt-0 modal-list" id="state_list">
            @foreach($state_list as $value)
              <div class="modal-item state-item">
                <span>{{$value->name}}</span>
                <input type="radio" name="state" id="state_{{$value->id}}" value="{{$value->id}}">
              </div>
            @endforeach

          </div>

          <!-- Footer -->
          <div class="modal-footer border-0 justify-content-between">
            <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
            <button class="btn btn-primary" onclick="selectState();">Select</button>
          </div>

        </div>
      </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="cityModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-modal">

          <!-- Header -->
          <div class="modal-header border-0">
            <h5 class="modal-title">Select City</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <!-- Search -->
          <div class="px-3 pb-2">
            <input type="text" class="form-control" placeholder="Search city..." name="citySearch" id="citySearch">
          </div>

          <input type="hidden" name="city_type" id="city_type" value="">

          <!-- Body -->
          <div class="modal-body pt-0 modal-list" id="city_list">
            @foreach($city_list as $value)
              <div class="modal-item city-item">
                <span>{{$value->name}}</span>
                <input type="radio" name="city" id="city_{{$value->id}}" value="{{$value->id}}">
              </div>
            @endforeach

          </div>

          <!-- Footer -->
          <div class="modal-footer border-0 justify-content-between">
            <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
            <button class="btn btn-primary" onclick="selectCity();">Select</button>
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
            modalGoal = new bootstrap.Modal(document.getElementById('stateModal'));
            modalGoal.show();
          }

          $('#stateSearch').on('keyup', function () {

              var value = $(this).val().toLowerCase();

              $('.state-item').each(function () {

                  var state = $(this).find('span').text().toLowerCase();

                  $(this).toggle(state.indexOf(value) > -1);

              });

          });

          document.querySelectorAll('.state-item').forEach(item => {
            item.addEventListener('click', function () {
              this.querySelector('input[type="radio"]').checked = true;
            });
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
            modalGoal = new bootstrap.Modal(document.getElementById('cityModal'));
            modalGoal.show();
          }

          $('#citySearch').on('keyup', function () {

              var value = $(this).val().toLowerCase();

              $('.city-item').each(function () {

                  var city = $(this).find('span').text().toLowerCase();

                  $(this).toggle(city.indexOf(value) > -1);

              });

          });

          document.querySelectorAll('.city-item').forEach(item => {
            item.addEventListener('click', function () {
              this.querySelector('input[type="radio"]').checked = true;
            });
          });
    </script>

    <script type="text/javascript">
        $('#dob').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            endDate: new Date(),
            format: "yyyy-mm-dd"
        });

        function openAndHideCurrentAddress(checkbox){
          console.log(checkbox);
            if(checkbox.checked == true){
                document.getElementById('current_address_div').style.display = 'none';
            }else{
                document.getElementById('current_address_div').style.display = 'flex';
           }
        }
    </script>
@endsection