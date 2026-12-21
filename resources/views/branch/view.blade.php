@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>View Branch</h2>
          <p>View branch location details for your organization.</p>
          <div class="breadcrumb">Dashboard / Branch / View Branch</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Business Information</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="logo">Company Name</label>
                        <div class="form-input">
                            @if($company_details)
                                {{$company_details->name}} 
                            @endif
                            &nbsp;
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="name">Branch Name</label>
                        <div class="form-input">
                            {{$details->name}}
                            &nbsp;
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="row g-4">
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="person_title">Contact Person Title</label>
                            <div class="form-input">
                                {{$details->person_title}} &nbsp;
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="person_first_name">First Name</label>
                            <div class="form-input">
                                {{$details->person_first_name}} &nbsp;
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="row g-4">
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="person_middle_name">Middle Name</label>
                            <div class="form-input">
                                {{$details->person_middle_name}} &nbsp;
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="person_last_name">Last Name</label>
                            <div class="form-input">
                                {{$details->person_last_name}} &nbsp;
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="person_role">Contact Person Role</label>
                        <div class="form-input">
                            {{$details->role_name}} &nbsp;
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="email">Branch Email</label>
                        <div class="form-input">
                            {{$details->email}} &nbsp;
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="alt_email">Alternative Email</label>
                        <div class="form-input">
                            {{$details->alt_email}} &nbsp;
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="row g-4">
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="country_phonecode">Country</label>
                            <div class="form-input">
                                &nbsp;+ {{$details->country_phonecode}}
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="contact">Contact Number</label>
                            <div class="form-input">
                                &nbsp;{{$details->contact}}
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="row g-4">
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="alt_country_phonecode">Country</label>
                            <div class="form-input">
                                &nbsp;
                                @if($details->alt_country_phonecode)
                                    + {{$details->alt_country_phonecode}}
                                @endif
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="alt_contact">Alternative Contact Number</label>
                            <div class="form-input">
                                &nbsp;{{$details->alt_contact}}
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            @include('partials.social_media_view_card', [
                'socialMediaItems' => $branch_social_media_platforms ?? collect(),
                'legacyDetails' => $details,
                'includeWebsiteFallback' => true,
            ])

            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Permanent Address</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="p_country">Country</label>
                        <div class="form-input">
                            &nbsp;{{$details->p_country}}
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="p_state">State</label>
                        <div class="form-input">
                            &nbsp;{{$details->p_state}}
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="p_city">City</label>
                        <div class="form-input">
                            &nbsp;{{$details->p_city}}
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="p_postal_address">Postal Address</label>
                        <div class="form-input">
                            {{$details->p_postal_address}} &nbsp;
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="p_zip">Zipcode</label>
                        <div class="form-input">
                            {{$details->p_zip}} &nbsp;
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="p_nearest_landmark">Nearest Landmark</label>
                        <div class="form-input">
                            {{$details->p_nearest_landmark}} &nbsp;
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Current Address</h3>
                @if($details->same_as == 1)
                    <div class="form-field">
                      <label class="off-day-item off-day-item-content form-input">
                        <input type="checkbox" checked disabled>
                        Same as permanent address.
                      </label>
                    </div>
                @else
                    <div class="form-grid">
                        <div class="row g-4">
                            <div class="col-md-6">
                              <div class="form-field">
                                <label for="c_country">Country</label>
                                <div class="form-input">
                                    &nbsp;{{$details->c_country}}
                                </div>
                              </div>
                            </div>
                            <div class="col-md-6">
                              <div class="form-field">
                                <label for="c_state">State</label>
                                <div class="form-input">
                                    &nbsp;{{$details->c_state}}
                                </div>
                              </div>
                            </div>
                            <div class="col-md-6">
                              <div class="form-field">
                                <label for="c_city">City</label>
                                <div class="form-input">
                                    &nbsp;{{$details->c_city}}
                                </div>
                              </div>
                            </div>
                            <div class="col-md-6">
                              <div class="form-field">
                                <label for="c_postal_address">Postal Address</label>
                                <div class="form-input">
                                    &nbsp;{{$details->c_postal_address}}
                                </div>
                              </div>
                            </div>
                            <div class="col-md-6">
                              <div class="form-field">
                                <label for="c_zip">Zipcode</label>
                                <div class="form-input">
                                    &nbsp;{{$details->c_zip}}
                                </div>
                              </div>
                            </div>
                            <div class="col-md-6">
                              <div class="form-field">
                                <label for="c_nearest_landmark">Nearest Landmark</label>
                                <div class="form-input">
                                    &nbsp;{{$details->c_nearest_landmark}}
                                </div>
                              </div>
                            </div>
                        </div>
                    </div>
                @endif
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
                            <input type="radio" id="status_active" name="status" value="1" @if($details->status == 1) checked @endif disabled>
                            <span class="status-radio-circle green"></span>
                            <span class="status-radio-label">Active</span>
                          </label>
                          <label class="status-radio-item form-input @if($details->status == 0) active @endif" for="status_inactive">
                            <input type="radio" id="status_inactive" name="status" value="0" @if($details->status == 0) checked @endif disabled>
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
              <a href="{{ route('branch') }}" class="btn btn-outline"><i class="fa-solid fa-xmark"></i> Cancel</a>
            </div>
        </div>

        <div class="mb-5">&nbsp;</div>
    </section>

@endsection


@section('js_after')

@endsection