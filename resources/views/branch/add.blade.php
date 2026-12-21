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
        border-color: #7b3ff2;
    }

    .add-btn:active{
        background-color:#7b3ff2 !important;
        color:#fff !important;
        border-color: #7b3ff2 !important;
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
          <h2>Add Branch</h2>
          <p>Add and configure new branch locations for your organization.</p>
          <div class="breadcrumb">Dashboard / Branch / Add Branch</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('branch.save')}}" method="post"  enctype="multipart/form-data" onsubmit="return formValidation();">
          @csrf
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Add Branch</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="logo">Company Name</label>
                        <div  class="form-input">
                            @if($company_details)
                                {{$company_details->name}} 
                            @endif
                            &nbsp;
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="date_of_incorporation">Branch Name <span class="req">*</span></label>
                        <input type="text" class="form-input" id="name" name="name" value="">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="row g-4">
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="person_title">Contact Person Title <span class="req">*</span></label>
                            <input type="hidden" name="person_title" id="person_title" value="">
                            <div class="form-input" id="person_title_div" onclick="clickTitle('person_title');">
                              Select
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="person_first_name">First Name <span class="req">*</span></label>
                            <input type="text" id="person_first_name" name="person_first_name" class="form-input" value="">
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="row g-4">
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="person_middle_name">Middle Name</label>
                            <input type="text" id="person_middle_name" name="person_middle_name" class="form-input" value="">
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="person_last_name">Last Name <span class="req">*</span></label>
                            <input type="text" id="person_last_name" name="person_last_name" class="form-input" value="">
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="person_role">Contact Person Role</label>
                        <input type="hidden" name="person_role" id="person_role" value="">
                        <div class="form-input" id="person_role_div" onclick="clickContactPersonRole('person_role');">
                          Select
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="email">Branch Email <span class="req">*</span></label>
                        <input type="text" id="email" name="email" class="form-input" value="">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="alt_email">Alternative Email</label>
                        <input type="text" id="alt_email" name="alt_email" class="form-input" value="">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="row g-4">
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="country_id">Country <span class="req">*</span></label>
                            <input type="hidden" name="country_id" id="country_id" value="">
                            <div class="form-input" id="country_id_div" onclick="clickPhoneCountry('country_id');">
                              Select Country
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="contact">Contact Number <span class="req">*</span></label>
                            <input type="text" id="contact" name="contact" class="form-input" value="">
                            <small style="font-size: 12px;color: red;" id="contact_error"></small>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="row g-4">
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="alt_country_id">Country </label>
                            <input type="hidden" name="alt_country_id" id="alt_country_id" value="">
                            <div class="form-input" id="alt_country_id_div" onclick="clickPhoneCountry('alt_country_id');">
                              Select Country
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="alt_contact">Alternative Contact Number</label>
                            <input type="text" id="alt_contact" name="alt_contact" class="form-input" value="">
                            <small style="font-size: 12px;color: red;" id="alt_contact_error"></small>
                          </div>
                        </div>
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
                        <input type="hidden" name="p_country" id="p_country" value="">
                        <div class="form-input" id="p_country_div" onclick="clickCountry('p_country');">
                          Select Country
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="p_state">State <span class="req">*</span></label>
                        <input type="hidden" name="p_state" id="p_state" value="">
                        <div class="form-input" id="p_state_div" onclick="clickState('p_state');">
                          Select State
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="p_city">City <span class="req">*</span></label>
                        <input type="hidden" name="p_city" id="p_city" value="">
                        <div class="form-input" id="p_city_div" onclick="clickCity('p_city');">
                          Select City
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="p_postal_address">Postal Address <span class="req">*</span></label>
                        <input type="text" id="p_postal_address" name="p_postal_address" class="form-input" value="">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="p_zip">Zipcode <span class="req">*</span></label>
                        <input type="text" id="p_zip" name="p_zip" class="form-input" value="">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="p_nearest_landmark">Nearest Landmark</label>
                        <input type="text" id="p_nearest_landmark" name="p_nearest_landmark" class="form-input" value="">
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
                    <input type="checkbox" name="same_as" id="same_as" onchange="openAndHideCurrentAddress(this)" >
                    Same as permanent address.
                  </label>
                </div>
                
                <div class="form-grid">
                    <div class="row g-4 mt-0" id="current_address_div" >
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="c_country">Country <span class="req">*</span></label>
                            <input type="hidden" name="c_country" id="c_country" value="">
                            <div class="form-input" id="c_country_div" onclick="clickCountry('c_country');">
                              Select Country
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="c_state">State <span class="req">*</span></label>
                            <input type="hidden" name="c_state" id="c_state" value="">
                            <div class="form-input" id="c_state_div" onclick="clickState('c_state');">
                              Select State
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="c_city">City <span class="req">*</span></label>
                            <input type="hidden" name="c_city" id="c_city" value="">
                            <div class="form-input" id="c_city_div" onclick="clickCity('c_city');">
                              Select City
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="c_postal_address">Postal Address <span class="req">*</span></label>
                            <input type="text" id="c_postal_address" name="c_postal_address" class="form-input" value="">
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="c_zip">Zipcode <span class="req">*</span></label>
                            <input type="text" id="c_zip" name="c_zip" class="form-input" value="">
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="c_nearest_landmark">Nearest Landmark</label>
                            <input type="text" id="c_nearest_landmark" name="c_nearest_landmark" class="form-input" value="">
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
                          <label class="status-radio-item form-input active" for="status_active">
                            <input type="radio" id="status_active" name="status" value="1" checked>
                            <span class="status-radio-circle green"></span>
                            <span class="status-radio-label">Active</span>
                          </label>
                          <label class="status-radio-item form-input " for="status_inactive">
                            <input type="radio" id="status_inactive" name="status" value="0" >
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
              <!-- <a href="{{route('company.official')}}" class="btn">Back</a> -->
              <button type="submit" class="btn btn-primary">Submit <i class="fa-solid fa-arrow-right"></i></button>
            </div>
          </div>

          <div class="mb-5">&nbsp;</div>
        </form>
    </section>

    <div class="modal fade" id="openGoalModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-user-plus"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Add New Role</h4>
                <p class="app-modal-subtitle">Create a new contact person role</p>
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
                <label for="goal_name">Role Name <span class="req">*</span></label>
                <input class="form-input" id="goal_name" type="text" name="name" placeholder="Enter role name" />
              </div>
              <div class="app-modal-error" id="goal_modal_error"></div>
            </div>
            <div class="app-modal-footer login-location-actions">
              <button type="button" class="login-error-btn-outline" onclick="closeGoalModal();">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Role
              </button>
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

    <div class="modal fade" id="titleModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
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
              <input type="text" class="form-input" placeholder="Search title..." name="titleSearch" id="titleSearch">
            </div>

            <input type="hidden" name="title_type" id="title_type" value="">

            <div class="app-modal-list">
              @foreach($title_list as $value)
                <label class="app-modal-item title-item">
                  <span class="app-modal-item-name">{{$value['name']}}</span>
                  <input type="radio" name="title" id="title_{{$value['id']}}" value="{{$value['id']}}">
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectTitle();"><i class="fa-solid fa-check"></i> Select</button>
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
              @foreach($branch_role_list as $value)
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
    <!-- Modal -->
    <div class="modal fade" id="phoneCountryModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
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
              <input type="text" class="form-input" placeholder="Search country..." name="phoneCountrySearch" id="phoneCountrySearch">
            </div>

            <input type="hidden" name="phone_country_type" id="phone_country_type" value="">

            <div class="app-modal-list">
              @foreach($country_list as $value)
                <label class="app-modal-item phone-country-item">
                  <img src="https://flagcdn.com/w40/{{strtolower($value->sortname)}}.png" class="app-modal-flag">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="phone_country" id="phone_country_{{$value->id}}" value="{{$value->id}}">
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectPhoneCountry();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
    <script type="text/javascript">
        var countries = <?php echo json_encode($country_list);?>;
        function selectPhoneCountry() {
            var phone_country_type = document.getElementById('phone_country_type').value;
            console.log(phone_country_type);
            var selected = $('input[name="phone_country"]:checked');
            var country = selected.val();
            var country_details = countries.find(item => item.id == country);

            console.log(country_details);
            if(country_details){
              document.getElementById(phone_country_type+'_div').innerHTML = country_details.name;
              document.getElementById(phone_country_type).value = country_details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('phoneCountryModal'));
              modal.hide();
              
            }else{
              alert('Please select country');
            }
            
          }

          function clickPhoneCountry(index) {
            document.getElementById('phone_country_type').value = index;
            modalGoal = new bootstrap.Modal(document.getElementById('phoneCountryModal'));
            modalGoal.show();
          }

          $('#phoneCountrySearch').on('keyup', function () {

              var value = $(this).val().toLowerCase();

              $('.phone-country-item').each(function () {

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
        var company_role_list = <?php echo json_encode($branch_role_list);?>;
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
        var titles = <?php echo json_encode($title_list);?>;
        function selectTitle() {
            var title_type = document.getElementById('title_type').value;
            console.log(title_type);
            var selected = $('input[name="title"]:checked');
            var country = selected.val();
            var country_details = titles.find(item => item.id == country);

            console.log(country_details);
            if(country_details){
              document.getElementById(title_type+'_div').innerHTML = country_details.name;
              document.getElementById(title_type).value = country_details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('titleModal'));
              modal.hide();
              
            }else{
              alert('Please select title');
            }
            
          }

          function clickTitle(index) {
            document.getElementById('title_type').value = index;
            modalGoal = new bootstrap.Modal(document.getElementById('titleModal'));
            modalGoal.show();
          }

          $('#titleSearch').on('keyup', function () {

              var value = $(this).val().toLowerCase();

              $('.title-item').each(function () {

                  var title = $(this).find('span').text().toLowerCase();

                  $(this).toggle(title.indexOf(value) > -1);

              });

          });

          document.querySelectorAll('.title-item').forEach(item => {
            item.addEventListener('click', function () {
              this.querySelector('input[type="radio"]').checked = true;
            });
          });
    </script>
    
    <script type="text/javascript">
        document.addEventListener("change",function(e){

          if(e.target.classList.contains("socialSelect")){

            let row=e.target.closest(".row");
            let box=row.querySelector(".platform-name");

            if(e.target.value=="Other"){
              box.style.display="block";
            }
            else{
              box.style.display="none";
            }

          }

        });

        var indexM = 0;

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
        
        var phoneLengths = {};
        var countries = <?php echo json_encode($country_list);?>;

        fetch('{{ url("public/admin/js/phoneLengths.json") }}')
            .then(response => response.json())
            .then(data => {
                phoneLengths = data;
            })
            .catch(err => console.error(err));

        function validatePhone(country_id, phone,contact_error) {

            // Remove spaces, dashes, etc.
            phone = phone.replace(/\D/g, '');

            if (!phoneLengths[country_id]) {
                document.getElementById(contact_error).innerHTML = "Country validation not available.";
                return false;
            }

            // Get allowed lengths
            var allowedLengths = phoneLengths[country_id];
            console.log(allowedLengths);
            console.log(allowedLengths.includes(phone.length));
            if (!allowedLengths.includes(phone.length)) {
                document.getElementById(contact_error).innerHTML = `Phone number must contain ${allowedLengths.join(' or ')} digits.`;
                return false;
            }

            return true;
        }

        document.getElementById('contact').addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        document.getElementById('alt_contact').addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        function closeGoalModal(){
            document.getElementById('person_role').value = "";
            $('#openGoalModal').modal('hide');
        }

        function changeGoal(){
            var person_role = document.getElementById('person_role').value;

            if(person_role == 0){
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
                $.post("{{route('api.branch_role.add')}}", {
                    company_id: company_id,
                    name: goal_name
                }, function(response, status) {
                    if (status === "success") {
                        response = JSON.parse(response);
                        if(response.status == 200){
                            let iHtml = '<option value="">Select</option>';
                            response.data.forEach(val => {
                                let selected = (val.id == response.latest_data.id) ? 'selected' : '';
                                iHtml += `<option value="${val.id}" ${selected}>${val.name}</option>`;
                            });
                            iHtml += '<option value="0">Add New</option>';
                            $('#person_role').html(iHtml);
                            $('#openGoalModal').modal('hide');
                        }else{
                            $('#goal_modal_error').html(response.message);
                        }
                    }
                });
            }
            return false;
        }
        
        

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

        function openAndHideCurrentAddress(checkbox){
            console.log(checkbox);
            if(checkbox.checked == true){
                document.getElementById('current_address_div').style.display = 'none';
            }else{
                document.getElementById('current_address_div').style.display = 'flex';
           }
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

        function formValidation() {
            document.getElementById("contact_error").innerHTML = "";
            document.getElementById("alt_contact_error").innerHTML = "";
            isReturn = true;
            var name = document.getElementById('name').value;
            var person_title = document.getElementById('person_title').value;
            var person_first_name = document.getElementById('person_first_name').value;
            var person_last_name = document.getElementById('person_last_name').value;
            var email = document.getElementById('email').value;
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
            var country_id = $('#country_id').val();
            var alt_country_id = $('#alt_country_id').val();
            var contact = document.getElementById('contact').value;
            var alt_contact = document.getElementById('alt_contact').value;

            if (!validateSocialMedia()) {
              isReturn = false;
            }

            if(name){
                document.getElementById('name').classList.remove('dangerBoader');
            }else{
                document.getElementById('name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(person_title){
                document.getElementById('person_title_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('person_title_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(person_first_name){
                document.getElementById('person_first_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('person_first_name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(person_last_name){
                document.getElementById('person_last_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('person_last_name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(email){
                document.getElementById('email').classList.remove('dangerBoader');
            }else{
                document.getElementById('email').classList.add('dangerBoader');
                isReturn = false;
            }

            if(country_id){
                document.getElementById('country_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('country_id').classList.add('dangerBoader');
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

            if(contact){
                var country_details = countries.find(item => item.id == country_id);
                var contact_flag = false;
                if(country_details){
                    contact_flag = validatePhone(country_details.sortname,contact,'contact_error');
                }
                if (contact_flag) {
                    document.getElementById('contact').classList.remove('dangerBoader');
                }else{
                    document.getElementById('contact').classList.add('dangerBoader');
                    isReturn = false;
                }
            }else{
                document.getElementById('contact').classList.add('dangerBoader');
                isReturn = false;
            }


            if(alt_contact){
                var country_details = countries.find(item => item.id == alt_country_id);
                var contact_flag = false;
                if(country_details){
                    contact_flag = validatePhone(country_details.sortname,alt_contact,'alt_contact_error');
                }
                if (contact_flag) {
                    document.getElementById('alt_contact').classList.remove('dangerBoader');
                }else{
                    document.getElementById('alt_contact').classList.add('dangerBoader');
                    isReturn = false;
                }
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

@endsection