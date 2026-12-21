@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Email Data</h2>
          <p>Edit and update email data details for your organization.</p>
          <div class="breadcrumb">Dashboard / User Reach Us / Email Data / Edit</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('email_footer.update')}}" method="post" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Edit Email Data</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="name">Logo (100px X 40px)</label>
                        <div class="logo-upload-wrapper">
                          <input class="form-input" id="logo" name="logo" type="file" placeholder=""  value="" />
                          <div class="logo-preview">
                            @if($details->logo)
                                <img src="{{asset('')}}uploads/email_content/thumbnail/{{$details->logo}}" style="object-fit: contain;">
                            @endif
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="email">Email</label>
                        <input class="form-input" id="email" name="email" type="text" placeholder=""  value="{{$details->email}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="phone_number">Phone Number</label>
                        <input class="form-input" id="phone_number" name="phone_number" type="text" placeholder=""  value="{{$details->phone_number}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="address">Address</label>
                        <input class="form-input" id="address" name="address" type="text" placeholder=""  value="{{$details->address}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="facebook">Facebook</label>
                        <input class="form-input" id="facebook" name="facebook" type="text" placeholder=""  value="{{$details->facebook}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="facebook_link">Facebook Link</label>
                        <input class="form-input" id="facebook_link" name="facebook_link" type="text" placeholder=""  value="{{$details->facebook_link}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="linkedin">Linkedin</label>
                        <input class="form-input" id="linkedin" name="linkedin" type="text" placeholder=""  value="{{$details->linkedin}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="linkedin_link">Linkedin Link</label>
                        <input class="form-input" id="linkedin_link" name="linkedin_link" type="text" placeholder=""  value="{{$details->linkedin_link}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="twitter">Twitter</label>
                        <input class="form-input" id="twitter" name="twitter" type="text" placeholder=""  value="{{$details->twitter}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="twitter_link">Twitter Link</label>
                        <input class="form-input" id="twitter_link" name="twitter_link" type="text" placeholder=""  value="{{$details->twitter_link}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="footer_header">Footer Header</label>
                        <input class="form-input" id="footer_header" name="footer_header" type="text" placeholder=""  value="{{$details->footer_header}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="footer_body">Footer Body</label>
                        <input class="form-input" id="footer_body" name="footer_body" type="text" placeholder=""  value="{{$details->footer_body}}" />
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

@endsection


@section('js_after')
    
    <script type="text/javascript">
        ClassicEditor
                .create(document.querySelector('#description'))
                .then( editor => {
                    description = editor;
                } )
                .catch(error => {
                    console.error(error);
                });
        document.querySelectorAll('.status-radio-item input[type="radio"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.status-radio-item').forEach(function(item) {
                    item.classList.remove('active');
                });
                this.closest('.status-radio-item').classList.add('active');
            });
        });
    </script>

@endsection