@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Company Profile</h2>
          <p>Manage and update your company information.</p>
          <div class="breadcrumb">Dashboard / Company Profile / Verification</div>
        </div>
    </section>
    
    @include('profile.company.common')
    
    <section class="company-profile-content">
        <form action="{{route('profile_company.update_verification')}}" method="post" enctype="multipart/form-data" onsubmit="return formValidationVerification();">
          @csrf
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card verification-section">
                <div class="section-title">
                  <h3>Document Verification</h3>
                  <p>Upload and verify mandatory documents for your company.</p>
                </div>
                <div class="docs-card">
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
                    <div class="verification-status" style="margin-top: 20px; flex-direction: column; align-items: flex-start; gap: 6px;">
                        <input type="file" id="pan_card_file" name="pan_card_file" class="d-none">
                        <label for="pan_card_file" class="btn btn-upload mb-0">
                            <i class="fa-solid fa-cloud-arrow-up"></i> Upload Document <span class="req">*</span>
                        </label>
                        <small id="pan_card_file_name" data-saved="{{ $details->pan_card_file ?? '' }}" class="text-muted" style="font-size: 12px; word-break: break-all;">{{ $details->pan_card_file ?? '' }}</small>
                    </div>
                    @if($details->pan_card_file)
                        <a href="{{asset('')}}uploads/company_assets/{{$details->pan_card_file}}"
                           target="_blank"
                           class="btn btn-preview" style="margin-top: 20px;">
                            <i class="fa-regular fa-eye"></i> Preview
                        </a>
                    @endif
                  </div>
                  <div class="doc-row">
                    <div class="doc-info">
                      <div class="doc-icon blue"><i class="fa-solid fa-file-invoice"></i></div>
                      <div style="width: 100%;">
                        <div class="form-field">
                            <label for="gstin_no">GSTIN</label>
                            <input class="form-input" id="gstin_no" type="text" name="gstin_no" placeholder="Enter GSTIN"  value="{{$details->gstin_no}}" />
                        </div>
                      </div>
                    </div>
                    <div class="verification-status" style="margin-top: 20px; flex-direction: column; align-items: flex-start; gap: 6px;">
                        <input type="file" id="gstin_no_file" name="gstin_no_file" class="d-none">
                        <label for="gstin_no_file" class="btn btn-upload mb-0">
                            <i class="fa-solid fa-cloud-arrow-up"></i> Upload Document
                        </label>
                        <small id="gstin_no_file_name" data-saved="{{ $details->gstin_no_file ?? '' }}" class="text-muted" style="font-size: 12px; word-break: break-all;">{{ $details->gstin_no_file ?? '' }}</small>
                    </div>
                    @if($details->gstin_no_file)
                        <a href="{{asset('')}}uploads/company_assets/{{$details->gstin_no_file}}"
                           target="_blank"
                           class="btn btn-preview" style="margin-top: 20px;">
                            <i class="fa-regular fa-eye"></i> Preview
                        </a>
                    @endif
                  </div>
                  <div class="doc-row">
                    <div class="doc-info">
                      <div class="doc-icon orange"><i class="fa-solid fa-file-lines"></i></div>
                      <div style="width: 100%;">
                        <div class="form-field">
                            <label for="licence_no">Business License</label>
                            <input class="form-input" id="licence_no" type="text" name="licence_no" placeholder="Enter Business License"  value="{{$details->licence_no}}" />
                        </div>
                      </div>
                    </div>
                    <div class="verification-status" style="margin-top: 20px; flex-direction: column; align-items: flex-start; gap: 6px;">
                        <input type="file" id="licence_no_file" name="licence_no_file" class="d-none">
                        <label for="licence_no_file" class="btn btn-upload mb-0">
                            <i class="fa-solid fa-cloud-arrow-up"></i> Upload Document
                        </label>
                        <small id="licence_no_file_name" data-saved="{{ $details->licence_no_file ?? '' }}" class="text-muted" style="font-size: 12px; word-break: break-all;">{{ $details->licence_no_file ?? '' }}</small>
                    </div>
                    @if($details->licence_no_file)
                        <a href="{{asset('')}}uploads/company_assets/{{$details->licence_no_file}}"
                           target="_blank"
                           class="btn btn-preview" style="margin-top: 20px;">
                            <i class="fa-regular fa-eye"></i> Preview
                        </a>
                    @endif
                  </div>
                </div>
                <div>
                    <small style="font-size: 12px;color: red;" id="error_message_div"></small>
                    <small style="font-size: 12px;color: red;" id="pan_card_file_error"></small>
                    <small style="font-size: 12px;color: red;" id="gstin_no_file_error"></small>
                    <small style="font-size: 12px;color: red;" id="licence_no_file_error"></small>
                </div>
              </div>
            </div>
          </div>

          <div class="company-profile-footer">
            <div class="s-card security-notice">
              <i class="fa-solid fa-shield-halved"></i> Your information is secure and encrypted.
            </div>
            <div class="company-actions">
              <a href="{{route('company.identification')}}" class="btn">Back</a>
              <button type="submit" class="btn btn-primary">Next <i class="fa-solid fa-arrow-right"></i></button>
            </div>
          </div>

          <div class="mb-5">&nbsp;</div>
        </form>
    </section>
    
    

@endsection


@section('js_after')
    <script type="text/javascript">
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



        ['pan_card_file', 'gstin_no_file', 'licence_no_file'].forEach(function (fieldId) {
            var input = document.getElementById(fieldId);
            if (!input) return;
            input.addEventListener('change', function () {
                var nameEl = document.getElementById(fieldId + '_name');
                var errorEl = document.getElementById(fieldId + '_error');
                if (errorEl) {
                    errorEl.innerHTML = '';
                }
                if (nameEl) {
                    var selectedName = (this.files && this.files.length > 0)
                        ? this.files[0].name
                        : (nameEl.getAttribute('data-saved') || '');
                    nameEl.textContent = selectedName;
                }
            });
        });

        function formValidationVerification(){
            document.getElementById('pan_card_file_error').innerHTML = "";
            document.getElementById('gstin_no_file_error').innerHTML = "";
            document.getElementById('licence_no_file_error').innerHTML = "";

            isReturn = true;
            var pan_card = document.getElementById('pan_card').value;

            if(pan_card){
                document.getElementById('pan_card').classList.remove('dangerBoader');
            }else{
                document.getElementById('pan_card').classList.add('dangerBoader');
                isReturn = false;
            }

            @if(!$details->pan_card_file)
                var exam_logo = document.getElementById("pan_card_file");
                var file = exam_logo.files[0];

                if(!file){
                    document.getElementById('pan_card_file_error').innerHTML = "PAN card File required";
                    isReturn = false;
                }
            @endif
            
            var gstin_no = document.getElementById('gstin_no').value;
            var licence_no = document.getElementById('licence_no').value;

            if(gstin_no || licence_no){
                document.getElementById('error_message_div').innerHTML = "";
            }else{
                document.getElementById('error_message_div').innerHTML = "Please provide either a GSTIN No or a Licence No.";
                isReturn = false;
            }

            if(gstin_no){
                @if(!$details->gstin_no_file)
                    var exam_logo = document.getElementById("gstin_no_file");
                    var file = exam_logo.files[0];

                    if(!file){
                        document.getElementById('gstin_no_file_error').innerHTML = "GSTIN File required";
                        isReturn = false;
                    }
                @endif
            }

            if(licence_no){
                @if(!$details->licence_no_file)
                    var exam_logo = document.getElementById("licence_no_file");
                    var file = exam_logo.files[0];

                    if(!file){
                        document.getElementById('licence_no_file_error').innerHTML = "Business license file required";
                        isReturn = false;
                    }
                @endif
            }
            return isReturn;

        }
    </script>
@endsection