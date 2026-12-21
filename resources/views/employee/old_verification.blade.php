@extends('layouts.backend')


@section('css_after')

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
        <form action="{{route('employee.old_verification_save')}}" method="post" >
            @csrf
            <input type="hidden" name="id" value="{{$details->id}}">
            <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card verification-section">
                <div class="section-title">
                  <h3>Document Verification</h3>
                  <p>Upload and verify mandatory documents for your user.</p>
                </div>
                <div class="docs-card">
                  <div class="doc-row">
                    <div class="doc-info">
                      <div class="doc-icon green"><i class="fa-solid fa-id-card"></i></div>
                      <div style="width: 100%;">
                        <div class="form-field">
                            <label for="adhar_card">Adhar Card </label>
                            <input class="form-input" id="adhar_card" type="text" name="adhar_card" placeholder=""  value="{{$details->adhar_card}}" />
                        </div>
                      </div>
                    </div>
                    <div class="verification-status">
                        <input type="file" id="adhar_card_file" name="adhar_card_file" class="d-none">
                        <label for="adhar_card_file" class="btn btn-upload mb-0">
                            <i class="fa-solid fa-cloud-arrow-up"></i> Upload Document
                        </label>
                    </div>
                    @if($details->adhar_card_file)
                        <a href="{{asset('')}}uploads/user_assets/{{$details->adhar_card_file}}"
                           target="_blank"
                           class="btn btn-preview">
                            <i class="fa-regular fa-eye"></i> Preview
                        </a>
                    @endif
                  </div>
                  <div class="doc-row">
                    <div class="doc-info">
                      <div class="doc-icon green"><i class="fa-solid fa-id-card"></i></div>
                      <div style="width: 100%;">
                        <div class="form-field">
                            <label for="voter_card">Voter Card </label>
                            <input class="form-input" id="voter_card" type="text" name="voter_card" placeholder=""  value="{{$details->voter_card}}" />
                        </div>
                      </div>
                    </div>
                    <div class="verification-status">
                        <input type="file" id="voter_card_file" name="voter_card_file" class="d-none">
                        <label for="voter_card_file" class="btn btn-upload mb-0">
                            <i class="fa-solid fa-cloud-arrow-up"></i> Upload Document
                        </label>
                    </div>
                    @if($details->voter_card_file)
                        <a href="{{asset('')}}uploads/user_assets/{{$details->voter_card_file}}"
                           target="_blank"
                           class="btn btn-preview">
                            <i class="fa-regular fa-eye"></i> Preview
                        </a>
                    @endif
                  </div>
                  <div class="doc-row">
                    <div class="doc-info">
                      <div class="doc-icon green"><i class="fa-solid fa-id-card"></i></div>
                      <div style="width: 100%;">
                        <div class="form-field">
                            <label for="pan_card">PAN Card </label>
                            <input class="form-input" id="pan_card" type="text" name="pan_card" placeholder=""  value="{{$details->pan_card}}" />
                        </div>
                      </div>
                    </div>
                    <div class="verification-status">
                        <input type="file" id="pan_card_file" name="pan_card_file" class="d-none">
                        <label for="pan_card_file" class="btn btn-upload mb-0">
                            <i class="fa-solid fa-cloud-arrow-up"></i> Upload Document
                        </label>
                    </div>
                    @if($details->pan_card_file)
                        <a href="{{asset('')}}uploads/user_assets/{{$details->pan_card_file}}"
                           target="_blank"
                           class="btn btn-preview">
                            <i class="fa-regular fa-eye"></i> Preview
                        </a>
                    @endif
                  </div>
                  <div class="doc-row">
                    <div class="doc-info">
                      <div class="doc-icon blue"><i class="fa-solid fa-file-invoice"></i></div>
                      <div style="width: 100%;">
                        <div class="form-field">
                            <label for="blood_group_report">Blood Group Report </label>
                            <input class="form-input" id="blood_group_report" type="text" name="blood_group_report" placeholder=""  value="{{$details->blood_group_report}}" />
                        </div>
                      </div>
                    </div>
                    <div class="verification-status">
                        <input type="file" id="blood_group_report_file" name="blood_group_report_file" class="d-none">
                        <label for="blood_group_report_file" class="btn btn-upload mb-0">
                            <i class="fa-solid fa-cloud-arrow-up"></i> Upload Document
                        </label>
                    </div>
                    @if($details->blood_group_report_file)
                        <a href="{{asset('')}}uploads/user_assets/{{$details->blood_group_report_file}}"
                           target="_blank"
                           class="btn btn-preview">
                            <i class="fa-regular fa-eye"></i> Preview
                        </a>
                    @endif
                  </div>
                  <div class="doc-row">
                    <div class="doc-info">
                      <div class="doc-icon orange"><i class="fa-solid fa-file-lines"></i></div>
                      <div>
                        <strong>Offer Letter</strong>
                        <p>{{$details->licence_no}}</p>
                      </div>
                    </div>
                    <div class="verification-status">
                        <input type="file" id="offer_letter_file" name="offer_letter_file" class="d-none">
                        <label for="offer_letter_file" class="btn btn-upload mb-0">
                            <i class="fa-solid fa-cloud-arrow-up"></i> Upload Document
                        </label>
                    </div>
                    @if($details->offer_letter_file)
                        <a href="{{asset('')}}uploads/user_assets/{{$details->offer_letter_file}}"
                           target="_blank"
                           class="btn btn-preview">
                            <i class="fa-regular fa-eye"></i> Preview
                        </a>
                    @endif
                  </div>
                </div>
                <div>
                    <small class="text-danger" id="error_message_div"></small>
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

@endsection


@section('js_after')
    
   
@endsection