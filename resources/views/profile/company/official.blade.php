@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    
    <section class="page-header">
        <div>
          <h2>Company Profile</h2>
          <p>Manage and update your company information.</p>
          <div class="breadcrumb">Dashboard / Company Profile</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-regular fa-eye"></i> Company Preview</button>
        </div>
    </section>
    
    @include('profile.company.common')
    
    <section class="company-profile-content">
        <form action="{{route('profile_company.update_oficial')}}" method="post">
          @csrf
          <div class="row g-4">
            <div class="col-xl-4 custom-col">
              <div class="s-card company-card">
                <div class="company-cover">
                  <div class="company-building">
                    <img src="<?php echo ($details->logo)?asset('').'uploads/company/'.$details->logo : asset('').'uploads/avatar1.png'; ?>" style="width: 100%;" alt="Business Logo">
                  </div>
                  <div class="company-edit" onclick="openEditModal();"><i class="fa-solid fa-pen"></i></div>
                </div>
                <div class="company-info">
                  <h3>{{$details->name}} <span class="status verified-s">Verified</span></h3>
                  <p>Building innovative solutions for a better tomorrow.</p>
                  <div class="company-details">
                    <div class="detail-row">
                      <span>Company ID</span>
                      <strong>CMP-{{ str_pad((string) $details->id, 4, '0', STR_PAD_LEFT) }}</strong>
                    </div>
                    <div class="detail-row">
                      <span>Company Type</span>
                      <strong>{{$details->business_type_name ?: '-'}}</strong>
                    </div>
                    <div class="detail-row">
                      <span>Industry</span>
                      <strong>{{$details->industry ?: '-'}}</strong>
                    </div>
                    <div class="detail-row">
                      <span>Employees</span>
                      <strong>{{$details->number_of_employees ?: '-'}}</strong>
                    </div>
                    <div class="detail-row">
                      <span>Website</span>
                      @if(!empty($details->website))
                          <a href="{{ preg_match('#^https?://#i', trim((string) $details->website)) ? $details->website : 'https://' . $details->website }}" target="_blank" rel="noopener noreferrer" style="word-break: break-all; text-align: right;">{{$details->website}}</a>
                      @else
                          <strong>-</strong>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xl-8 custom-col">
              <div class="s-card form-card">
                <h3>Company Information</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6 custom-col">
                      <div class="form-field">
                        <label for="first_name">Company Name <span class="req">*</span></label>
                        <div class="form-input">{{$details->name}}</div>
                      </div>
                    </div>
                    <div class="col-md-6 custom-col">
                      <div class="form-field">
                        <label for="valid_till">Valid Till <span class="req">*</span></label>
                        <div class="form-input"><i class="fa-regular fa-calendar"></i> {{$details->valid_till}}</div>
                      </div>
                    </div>
                    <div class="col-md-6 custom-col">
                      <div class="form-field">
                        <label for="email">Email <span class="req">*</span></label>
                        <div class="form-input">{{$details->email}}</div>
                      </div>
                    </div>
                    <div class="col-md-6 custom-col">
                      <div class="form-field">
                        <label for="alt_email">Alternative Email</label>
                        <div class="form-input">{{$details->alt_email}}</div>
                      </div>
                    </div>
                    <div class="col-md-6 custom-col">
                      <div class="form-merge">
                        <div class="form-field">
                          <label for="country_phonecode">Country <span class="req">*</span></label>
                          <div class="form-input">+ {{$details->country_phonecode}}</div>
                        </div>
                        <div class="form-field">
                          <label for="contact">Contact Number <span class="req">*</span></label>
                          <div class="form-input">{{$details->contact}}</div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6 custom-col">
                      <div class="form-merge">
                        <div class="form-field">
                          <label for="alt_country_phonecode">Country</label>
                          <div class="form-input">
                              @if($details->alt_country_phonecode)
                                + {{$details->alt_country_phonecode}}
                              @endif
                          </div>
                        </div>
                        <div class="form-field">
                          <label for="alt_contact">Alt Contact Number</label>
                          <div class="form-input">{{$details->alt_contact}}</div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6 custom-col">
                      <div class="row g-4">
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="person_title">Contact Person Title</label>
                            <div class="form-input">{{$details->person_title}}</div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="person_first_name">First Name <span class="req">*</span></label>
                            <div class="form-input">{{$details->person_first_name}}</div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6 custom-col">
                      <div class="row g-4">
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="person_middle_name">Middle Name</label>
                            <div class="form-input">{{$details->person_middle_name}}</div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="person_last_name">Last Name <span class="req">*</span></label>
                            <div class="form-input">{{$details->person_last_name}}</div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6 custom-col">
                      <div class="form-field">
                        <label for="person_role">Contact Person Role <span class="req">*</span></label>
                        <div class="form-input">{{$details->role_name}}</div>
                      </div>
                    </div>
                    <div class="col-md-6 custom-col">
                      <div class="form-field">
                        <label for="alt_contact">Created Date</label>
                        <div class="form-input"><i class="fa-regular fa-calendar"></i> {{date('dS M, Y', strtotime($details->created_at))}}</div>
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
              @if($details->logo)
                <a href="{{route('company.identification')}}" class="btn btn-primary">Next <i class="fa-solid fa-arrow-right"></i></a>
              @else
                <a href="javascript:void(0);" class="btn btn-primary" onclick="openModal();">Next <i class="fa-solid fa-arrow-right"></i></a>
              @endif
            </div>
          </div>
          <div class="mb-5">&nbsp;</div>
        </form>
    </section>

     <div class="modal fade" id="openModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-rocket"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modal-title">Comapny Icon</h4>
                <p class="app-modal-subtitle">Manage and update your company icon</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('profile_company.update_company_icon')}}" onsubmit="return formValidation();"  enctype="multipart/form-data">
            @csrf
            <div class="app-modal-body">                
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="logo">Icon <span class="req">*</span></label>
                  <input class="form-input" id="logo" type="file" name="logo" accept=".jpg,.jpeg,.png,.gif,.bmp,image/jpeg,image/png,image/gif,image/bmp" />
                  <small class="text-muted d-block mt-1">Allowed formats: JPG, PNG, GIF, BMP</small>
                  <small id="logoError" class="text-danger d-none mt-1"></small>
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save 
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

     <div class="modal fade" id="errorModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-rocket"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modal-title">Alert</h4>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <div class="app-modal-body">                
              <div class="form-field" style="margin-bottom: 16px;">
                Please upload profile icon
              </div>
          </div>
          <div class="app-modal-footer">
            <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="login-submit" data-bs-dismiss="modal">
              <i class="fa-solid fa-check"></i> Ok 
            </button>
          </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
    @include('partials.company_icon_validation', ['iconRequired' => true])
    <script type="text/javascript">
        function openEditModal(){
          let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function formValidation() {
          return validateCompanyIconFile(true, true);
        }

        function openModal(){
          let modal = new bootstrap.Modal(document.getElementById('errorModal'));
            modal.show();
        }
    </script>
@endsection