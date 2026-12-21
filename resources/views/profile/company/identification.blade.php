@extends('layouts.backend')


@section('css_after')
  <style type="text/css">
    .card-box{
        background:#fff;
        border-radius:12px;
        border:1px solid #e8e8e8;
        padding:25px;
        margin-top:30px;
    }

    .section-title{
        font-size:24px;
        font-weight:600;
    }

    .section-subtitle{
        color:#777;
        margin-bottom:20px;
    }

    .table-header{
        font-weight:600;
    }

    .social-row{
        margin-bottom:15px;
    }

    .url-box{
        position:relative;
    }

    .valid-icon{
        position:absolute;
        right:15px;
        top:50%;
        transform:translateY(-50%);
        color:#17a34a;
        font-size:20px;
    }

    .delete-btn{
        width:48px;
        height:48px;
        border:1px solid #ddd;
        border-radius:8px;
        background:#fff;
        color:#dc3545;
    }

    .delete-btn:hover{
        background:#dc3545;
        color:#fff;
    }

    .add-btn{
        border:2px dashed #7b3ff2;
        background:#7b3ff2;
        color:#fff;
        font-weight:600;
    }

    .add-btn:hover{
        background:#7b3ff2;
        color:#fff;
    }

    .note-box{
        background:#f7f0ff;
        border-radius:8px;
        padding:12px 15px;
        color:#555;
        margin-top:20px;
    }

    .footer-btns{
        margin-top:30px;
    }

    .btn-next{
        background:#6f2cff;
        color:#fff;
        min-width:130px;
    }

    .btn-next:hover{
        background:#5a20d6;
        color:#fff;
    }

    .platform-name{
        display:none;
    }
  </style>
@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Company Profile</h2>
          <p>Manage and update your company information.</p>
          <div class="breadcrumb">Dashboard / Company Profile / Identification</div>
        </div>
    </section>
    
    @include('profile.company.common')
    
    <section class="company-profile-content">
        <form action="{{route('profile_company.update_identification')}}" method="post"  enctype="multipart/form-data" onsubmit="return formValidationIdentification();">
          @csrf
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Business Information</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="date_of_incorporation">Date of Incorporation <span class="req">*</span></label>
                        <div class="date-input-wrapper">
                          <i class="fa-regular fa-calendar"></i>
                          <input type="text" class="form-input" name="date_of_incorporation" id="date_of_incorporation" value="{{$details->date_of_incorporation}}">
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="business_type_id">Business Type </label>
                        <input type="hidden" name="business_type_id" id="business_type_id" value="{{$details->business_type_id}}">
                        <div class="form-input" id="business_type_id_div" onclick="clickContactPersonRole('business_type_id');">
                          @if($details->business_type_name)
                            {{$details->business_type_name}}
                          @else  
                            Select
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="website">Website </label>
                        <input type="text" class="form-input" name="website" id="website" value="{{$details->website}}">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="number_of_employees">Number of Employees</label>
                        <input type="number" class="form-input" name="number_of_employees" id="number_of_employees" value="{{$details->number_of_employees}}">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="industry">Industry </label>
                        <input type="text" class="form-input" name="industry" id="industry" value="{{$details->industry}}">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Social Media</h3>
                <div class="form-grid">
                  <div class="row g-4">
                      <p class="section-subtitle">
                      Add your social media profiles. You can add as many as you want.
                      </p>

                      <div class="row table-header">
                        <div class="col-lg-5">
                          Social Media Platform <span class="text-danger">*</span>
                        </div>

                        <div class="col-lg-6">
                          Profile URL / Username / Handle <span class="text-danger">*</span>
                        </div>
                      </div>

                      <div id="socialContainer">
                        @if(count($branch_social_media_platform))
                          @foreach($branch_social_media_platform as $key => $value)
                            <div class="row social-row align-items-center" id="social_media_row_{{$key}}">

                              <div class="col-lg-5">

                                <div class="row">

                                  <div class="col-md-5">
                                    <select class="form-input socialSelect" id="social_media_id_{{$key}}" name="social_media_id[{{$key}}]">
                                      <option value="">Select</option>
                                      @foreach($social_media_list as $val)
                                        <option value="{{$val->id}}" @if($val->id == $value->social_media_platform_id) selected @endif>{{$val->name}}</option>
                                      @endforeach
                                      <option value="Other" @if('Other' == $value->social_media_platform_id) selected @endif>Other</option>
                                    </select>
                                  </div>

                                  <div class="col-md-7 platform-name" @if($value->social_media_platform_id != 'Other' && $value->platform_name == '') style="display:none;" @endif>
                                    <input type="text" class="form-input" placeholder="Platform Name"  id="social_media_name_{{$key}}" name="social_media_name[{{$key}}]"  value="{{$value->platform_name}}">
                                  </div>

                                </div>

                              </div>

                              <div class="col-lg-6">

                                <div class="url-box">

                                  <input
                                  type="text"
                                  id="social_media_link_{{$key}}" name="social_media_link[{{$key}}]"
                                  class="form-input" value="{{$value->link}}"
                                  placeholder="Enter Profile URL / Username / Handle">

                                  <i class="fa-regular fa-circle-check valid-icon"></i>

                                </div>

                              </div>

                              <div class="col-lg-1 text-center">
                                @if($key)
                                  <button class="delete-btn" type="button"  onclick="$('#social_media_row_{{$key}}').remove()">
                                  <i class="fa-solid fa-trash"></i>
                                  </button>
                                @endif
                              </div>

                            </div>
                          @endforeach
                        @else
                          <div class="row social-row align-items-center" id="social_media_row_0">

                            <div class="col-lg-5">

                              <div class="row">

                                <div class="col-md-5">
                                  <select class="form-input socialSelect" id="social_media_id_0" name="social_media_id[0]">
                                    <option value="">Select</option>
                                    @foreach($social_media_list as $value)
                                      <option value="{{$value->id}}">{{$value->name}}</option>
                                    @endforeach
                                    <option value="Other">Other</option>
                                  </select>
                                </div>

                                <div class="col-md-7 platform-name">
                                  <input type="text" class="form-input" placeholder="Platform Name"  id="social_media_name_0" name="social_media_name[0]">
                                </div>

                              </div>

                            </div>

                            <div class="col-lg-6">

                              <div class="url-box">

                                <input
                                type="text"
                                id="social_media_link_0" name="social_media_link[0]"
                                class="form-input"
                                placeholder="Enter Profile URL / Username / Handle">

                                <i class="fa-regular fa-circle-check valid-icon"></i>

                              </div>

                            </div>

                            <div class="col-lg-1 text-center">

                              <!-- <button class="delete-btn" type="button"  onclick="$('#social_media_row_0').remove()">
                              <i class="fa-solid fa-trash"></i>
                              </button> -->

                            </div>

                          </div>
                        @endif
                      </div>
                      <div class="row">
                        <div class="col-md-12">
                          <button class="btn add-btn mt-2" type="button" onclick="addSocialMedia();">
                            <i class="fa-solid fa-plus"></i>
                            Add Another Social Media
                          </button>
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
              <a href="{{route('company.official')}}" class="btn">Back</a>
              <button type="submit" class="btn btn-primary">Next <i class="fa-solid fa-arrow-right"></i></button>
            </div>
          </div>

          <div class="mb-5">&nbsp;</div>
        </form>
    </section>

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
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectCountry();"><i class="fa-solid fa-check"></i> Select</button>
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
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectState();"><i class="fa-solid fa-check"></i> Select</button>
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
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectCity();"><i class="fa-solid fa-check"></i> Select</button>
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
              <input type="text" class="form-input" placeholder="Search role..." name="person_roleSearch" id="person_roleSearch">
            </div>

            <input type="hidden" name="person_role_type" id="person_role_type" value="">

            <div class="app-modal-list">
              @foreach($business_type as $value)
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
        var company_role_list = <?php echo json_encode($business_type);?>;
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
    <script type="text/javascript">
      document.addEventListener("change",function(e){

          if(e.target.classList.contains("socialSelect")){

            let row=e.target.closest(".row");
            let box=row ? row.querySelector(".platform-name") : null;

            if(box){
              if(e.target.value=="Other"){
                box.style.display="block";
              }
              else{
                box.style.display="none";
              }
            }

          }

        });

        var indexM = {{ max(count($branch_social_media_platform), 1) }};

        function  deleteSocialMedia(){

        }

        function addSocialMedia(){
          let iHtml= `<div class="row social-row align-items-center" id="social_media_row_${indexM}">

                      <div class="col-lg-5">

                        <div class="row">

                          <div class="col-md-5">
                            <select class="form-input socialSelect"  id="social_media_id_${indexM}" name="social_media_id[${indexM}]">
                              <option value="">Select</option>
                              @foreach($social_media_list as $value)
                                <option value="{{$value->id}}">{{$value->name}}</option>
                              @endforeach
                              <option value="Other">Other</option>
                            </select>
                          </div>

                          <div class="col-md-7 platform-name">
                            <input type="text" class="form-input" placeholder="Platform Name" id="social_media_name_${indexM}" name="social_media_name[${indexM}]">
                          </div>
                        </div>
                      </div>

                      <div class="col-lg-6">
                        <div class="url-box">
                          <input type="text" id="social_media_link_${indexM}" name="social_media_link[${indexM}]" class="form-input" placeholder="Enter Profile URL / Username / Handle">
                          <i class="fa-regular fa-circle-check valid-icon"></i>
                        </div>

                      </div>

                      <div class="col-lg-1 text-center">

                        <button class="delete-btn" type="button" onclick="$('#social_media_row_${indexM}').remove()">
                        <i class="fa-solid fa-trash"></i>
                        </button>

                      </div>

                    </div>`;

            $('#socialContainer').append(iHtml);

            indexM = indexM+1;
        }
    </script>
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

        $('#date_of_incorporation').datepicker({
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

        function validateSocialMedia() {
            let isValid = true;

            $('#socialContainer .social-row').each(function () {

                let row = $(this);

                let platform = row.find('.socialSelect').val();
                let platformName = row.find('input[name^="social_media_name"]').val();
                let profileUrl = row.find('input[name^="social_media_link"]').val();

                let platformSelect = row.find('.socialSelect');
                let platformNameInput = row.find('input[name^="social_media_name"]');
                let profileUrlInput = row.find('input[name^="social_media_link"]');

                // Reset errors
                platformSelect.removeClass('dangerBoader');
                platformNameInput.removeClass('dangerBoader');
                profileUrlInput.removeClass('dangerBoader');

                // Platform required
                if (!platform) {
                    platformSelect.addClass('dangerBoader');
                    isValid = false;
                }

                // Platform name required when Other is selected
                if (platform === 'Other') {
                    if (!platformName || !platformName.trim()) {
                        platformNameInput.addClass('dangerBoader');
                        isValid = false;
                    }
                }

                // Profile URL / username / handle required
                if (!profileUrl || !profileUrl.trim()) {
                    profileUrlInput.addClass('dangerBoader');
                    isValid = false;
                }
            });

            return isValid;
        }

        function formValidationIdentification() {
            isReturn = true;
            var date_of_incorporation = document.getElementById('date_of_incorporation').value;
            var business_type_id = document.getElementById('business_type_id').value;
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
            
            if (!validateSocialMedia()) {
              isReturn = false;
            }

            if(date_of_incorporation){
                document.getElementById('date_of_incorporation').classList.remove('dangerBoader');
            }else{
                document.getElementById('date_of_incorporation').classList.add('dangerBoader');
                isReturn = false;
            }

            if(business_type_id){
                document.getElementById('business_type_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('business_type_id').classList.add('dangerBoader');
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
        function clickIdentification() {
            $('#date_of_incorporation').datepicker({
                autoclose: true,
                format: "yyyy-mm-dd"
            });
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
@endsection