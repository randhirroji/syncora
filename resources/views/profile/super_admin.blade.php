@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Super Admin Profile</h2>
          <p>Manage and update your personal account information.</p>
          <div class="breadcrumb">Dashboard / Super Admin Profile</div>
        </div>
    </section>

    <section class="company-profile-content">
        <form action="{{route('update_profile')}}" method="post" onsubmit="return formValidation();">
            @csrf
            <div class="row g-4">
                <div class="col-xl-12">
                    <div class="s-card form-card">
                        <h3>Personal Information</h3>
                        <div class="form-grid">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="user_name">Name <span class="req">*</span></label>
                                        <input type="text" class="form-input @if ($errors->has('user_name')) borderDanger @endif" id="user_name" name="user_name" value="{{$details->user_name}}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="login_email">Email <span class="req">*</span></label>
                                        <input type="email" class="form-input @if ($errors->has('login_email')) borderDanger @endif" id="login_email" name="login_email" value="{{$details->login_email}}">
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
        function formValidation() {
            var isReturn = true;
            var user_name = document.getElementById('user_name').value;
            var login_email = document.getElementById('login_email').value;

            if(user_name){
                document.getElementById('user_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('user_name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(login_email){
                document.getElementById('login_email').classList.remove('dangerBoader');
            }else{
                document.getElementById('login_email').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }
    </script>

@endsection