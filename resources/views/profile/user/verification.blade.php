@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Company Profile</h2>
          <p>Manage and update your user information.</p>
          <div class="breadcrumb">Dashboard / Company Profile / Verification</div>
        </div>
    </section>
    
    @include('profile.user.common')
    
    <section class="company-profile-content">
        <form action="{{route('profile.update_verification')}}" method="post" enctype="multipart/form-data" onsubmit="return formValidationVerification();">
          @csrf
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
                            <label for="adhar_card">Adhar Card <span class="req">*</span></label>
                            <input class="form-input" id="adhar_card" type="text" name="adhar_card" placeholder="Enter Adhar Card"  value="{{$details->adhar_card}}" />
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
                            <label for="voter_card">Voter Card <span class="req">*</span></label>
                            <input class="form-input" id="voter_card" type="text" name="voter_card" placeholder="Enter Voter Card"  value="{{$details->voter_card}}" />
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
                            <label for="pan_card">PAN Card <span class="req">*</span></label>
                            <input class="form-input" id="pan_card" type="text" name="pan_card" placeholder="Enter PAN Card"  value="{{$details->pan_card}}" />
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
                            <label for="blood_group_report">Blood Group Report <span class="req">*</span></label>
                            <input class="form-input" id="blood_group_report" type="text" name="blood_group_report" placeholder="Enter Blood Group"  value="{{$details->blood_group_report}}" />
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
              <a href="{{route('user.personal')}}" class="btn">Back</a>
              <button type="submit" class="btn btn-primary">Next <i class="fa-solid fa-arrow-right"></i></button>
            </div>
          </div>

          <div class="mb-5">&nbsp;</div>
        </form>
    </section>
    
    

@endsection


@section('js_after')
    <script type="text/javascript">
        
        function formValidationVerification(){
            isReturn = true;
            var adhar_card = document.getElementById('adhar_card').value;
            var voter_card = document.getElementById('voter_card').value;
            var pan_card = document.getElementById('pan_card').value;
            var blood_group_report = document.getElementById('blood_group_report').value;

            if(adhar_card){
                document.getElementById('adhar_card').classList.remove('dangerBoader');
            }else{
                document.getElementById('adhar_card').classList.add('dangerBoader');
                isReturn = false;
            }

            if(voter_card){
                document.getElementById('voter_card').classList.remove('dangerBoader');
            }else{
                document.getElementById('voter_card').classList.add('dangerBoader');
                isReturn = false;
            }

            if(pan_card){
                document.getElementById('pan_card').classList.remove('dangerBoader');
            }else{
                document.getElementById('pan_card').classList.add('dangerBoader');
                isReturn = false;
            }

            if(blood_group_report){
                document.getElementById('blood_group_report').classList.remove('dangerBoader');
            }else{
                document.getElementById('blood_group_report').classList.add('dangerBoader');
                isReturn = false;
            }

            @if(!$details->adhar_card_file)
                var adhar_card_files = document.getElementById("adhar_card_file");
                var adhar_card_file = adhar_card_files.files[0];
                if(adhar_card_file){
                    document.getElementById('adhar_card_file').classList.remove('dangerBoader');
                }else{
                    document.getElementById('adhar_card_file').classList.add('dangerBoader');
                    isReturn = false;
                }
            @endif


            @if(!$details->blood_group_report_file)
                var blood_group_report_files = document.getElementById("blood_group_report_file");
                var blood_group_report_file = blood_group_report_files.files[0];
                if(blood_group_report_file){
                    document.getElementById('blood_group_report_file').classList.remove('dangerBoader');
                }else{
                    document.getElementById('blood_group_report_file').classList.add('dangerBoader');
                    isReturn = false;
                }
            @endif


            @if(!$details->voter_card_file)
                var voter_card_files = document.getElementById("voter_card_file");
                var voter_card_file = voter_card_files.files[0];
                if(voter_card_file){
                    document.getElementById('voter_card_file').classList.remove('dangerBoader');
                }else{
                    document.getElementById('voter_card_file').classList.add('dangerBoader');
                    isReturn = false;
                }
            @endif

            @if(!$details->offer_letter_file)
                var offer_letter_files = document.getElementById("offer_letter_file");
                var offer_letter_file = offer_letter_files.files[0];
                if(offer_letter_file){
                    document.getElementById('offer_letter_file').classList.remove('dangerBoader');
                }else{
                    document.getElementById('offer_letter_file').classList.add('dangerBoader');
                    isReturn = false;
                }
            @endif

            return isReturn;
        }
    </script>
@endsection