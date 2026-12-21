@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Profile</h2>
          <p>Manage and update your change password.</p>
          <div class="breadcrumb">Dashboard / Change Password</div>
        </div>
    </section>
    
    <section class="company-profile-content">
        <form action="{{route('updatePassword')}}" method="post"  enctype="multipart/form-data" onsubmit="return formValidation();">
          @csrf
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Change Password</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6">
                      <div class="form-field" style="position: relative;">
                        <label for="current_password">Current password <span class="req">*</span></label>
                        <input type="password" class="form-input" name="current_password" id="current_password" value="" placeholder="Current password">
                        <button type="button" class="password-toggle" style="right: 11px;top: 44px;" onclick="togglePassword('current_password')">
                            <i class="fa-regular fa-eye" id="current_password_eye_off"></i>
                            <i class="fa-regular fa-eye-slash" id="current_password_eye_on" style="display:none;"></i>
                        </button>
                      </div>
                    </div>
                    <div class="col-md-6">
                    </div>
                    <div class="col-md-6" style="position: relative;">
                      <div class="form-field">
                        <label for="password">New password <span class="req">*</span></label>
                        <input type="password" class="form-input" name="password" id="password" value="" placeholder="New password">
                        <button type="button" class="password-toggle" style="right: 20px;top: 44px;" onclick="togglePassword('password')">
                            <i class="fa-regular fa-eye" id="password_eye_off"></i>
                            <i class="fa-regular fa-eye-slash" id="password_eye_on" style="display:none;"></i>
                        </button>
                      </div>
                    </div>
                    <div class="col-md-6" style="position: relative;">
                      <div class="form-field">
                        <label for="confirmed">Confirm password <span class="req">*</span></label>
                        <input type="password" class="form-input" name="confirmed" id="confirmed" value="" placeholder="Confirm password">
                        <button type="button" class="password-toggle" style="right: 20px;top: 44px;" onclick="togglePassword('confirmed')">
                            <i class="fa-regular fa-eye" id="confirmed_eye_off"></i>
                            <i class="fa-regular fa-eye-slash" id="confirmed_eye_on" style="display:none;"></i>
                        </button>
                      </div>
                    </div>
                    <div class="col-md-12">
                        <small class="text-danger" id="password_msg"></small>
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

    function formValidation(){
        var returnData = true;
        document.getElementById('password_msg').innerHTML = "";
        var current_password = document.getElementById('current_password').value;

        if(current_password){
            document.getElementById('current_password').classList.remove('dangerBoader');
        }else{
            document.getElementById('current_password').classList.add('dangerBoader');
            returnData = false;
        }
        var password = document.getElementById('password').value;

        if(password){
            document.getElementById('password').classList.remove('dangerBoader');
        }else{
            document.getElementById('password').classList.add('dangerBoader');
            returnData = false;
        }

        var confirmed = document.getElementById('confirmed').value;

        if(confirmed){
            document.getElementById('confirmed').classList.remove('dangerBoader');
        }else{
            document.getElementById('confirmed').classList.add('dangerBoader');
            returnData = false;
        }

        if(password != confirmed){
            document.getElementById('password_msg').innerHTML = "Password and confirm password not matched.";
            returnData = false;
        }

        return returnData;
    }
</script>
@endsection