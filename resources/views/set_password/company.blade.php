
@extends('layouts.login')

@section('content')
<div class="login-split">
    <!-- Left Panel -->
    <div class="login-left">
        <div class="login-brand">
            <img src="{{asset('admin/img/logo-login.png')}}" alt="Company Workforce" class="login-brand-logo">
        </div>

        <div class="login-left-content">
            <h2>Workforce<br>Management<br><span>Platform</span></h2>
            <p class="login-left-desc">Manage Agencies, Compliance, Shifts & Workers from one intelligent dashboard.</p>

            <div class="login-features">
                <div class="login-feature">
                    <div class="login-feature-icon">
                        <i class="fa-solid fa-building"></i>
                    </div>
                    <div class="login-feature-text">
                        <h4>Agency Management</h4>
                        <p>Onboard and manage agencies seamlessly</p>
                    </div>
                </div>
                <div class="login-feature">
                    <div class="login-feature-icon">
                        <i class="fa-solid fa-user-group"></i>
                    </div>
                    <div class="login-feature-text">
                        <h4>Worker Allocation</h4>
                        <p>Assign the right people to the right shifts</p>
                    </div>
                </div>
                <div class="login-feature">
                    <div class="login-feature-icon">
                        <i class="fa-regular fa-clock"></i>
                    </div>
                    <div class="login-feature-text">
                        <h4>Attendance Tracking</h4>
                        <p>Real-time attendance and shift monitoring</p>
                    </div>
                </div>
                <div class="login-feature">
                    <div class="login-feature-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div class="login-feature-text">
                        <h4>Compliance Monitoring</h4>
                        <p>Ensure policies and compliance, always</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Workers Illustration -->
        <div class="login-illustration">
            <img src="{{asset('admin/img/login-img.jpg')}}" alt="Workforce Illustration">
        </div>
    </div>

    <!-- Right Panel -->
    <div class="login-right">
        <div class="login-form-wrapper">
            @if($email)
                <div class="login-form-header">
                    <div class="login-form-icon">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <h2>Set Your Password</h2>
                    <p class="login-desc">Create a strong password to secure your account and get started.</p>
                </div>
                
                <form class="login-form" action="{{route('company.doset_password')}}" method="post" onsubmit="return formValidation();">
                    @csrf
                    <input type="hidden" name="id" value="{{$remember_token}}" id="id">
                    <div class="form-group">
                        <div class="form-field">
                            <label for="password">Email Address <span class="req">*</span></label>
                            <div class="form-input">
                                {{$email}}
                            </div>
                          </div>
                    </div>
                    <div class="form-group mt-4">
                        <div class="form-field" style="position: relative;">
                            <label for="password">Password <span class="req">*</span></label>
                            <input type="password" class="form-input" name="password" id="password" value="" placeholder="New password">
                            <button type="button" class="password-toggle" style="right: 20px;top: 44px;" onclick="togglePassword('password')">
                                <i class="fa-regular fa-eye" id="password_eye_off"></i>
                                <i class="fa-regular fa-eye-slash" id="password_eye_on" style="display:none;"></i>
                            </button>
                          </div>
                    </div>
                    <div class="form-group mt-4">
                        <div class="form-field"  style="position: relative;">
                            <label for="confirm_password">Confirm password <span class="req">*</span></label>
                            <input type="password" class="form-input" name="confirm_password" id="confirm_password" value="" placeholder="Confirm password">
                            <button type="button" class="password-toggle" style="right: 20px;top: 44px;" onclick="togglePassword('confirm_password')">
                                <i class="fa-regular fa-eye" id="confirmed_eye_off"></i>
                                <i class="fa-regular fa-eye-slash" id="confirmed_eye_on" style="display:none;"></i>
                            </button>
                          </div>
                    </div>
                    <div class="mb-3">
                        <small class="text-danger" id="password_msg"></small>
                    </div>
                    <button class="login-submit mt-2" type="submit">
                        <i class="fa-solid fa-check-circle"></i>
                        Set Password
                    </button>
                </form>

                <div class="forgot-back-link mt-4">
                    <a class="login-forgot" href="{{route('company.login')}}">
                        <i class="fa-solid fa-arrow-left"></i>
                        Back to Login
                    </a>
                </div>
            @else
                <div class="login-form-header">
                    <div class="login-form-icon" style="background: linear-gradient(145deg, #ffe0e0, #ffc5c5);">
                        <i class="fa-solid fa-link-slash" style="color: #dc3545;"></i>
                    </div>
                    <h2>Link Expired</h2>
                    <p class="login-desc">This password reset link has expired. Please request a new one.</p>
                </div>

                <div class="forgot-back-link mt-3">
                    <a class="login-forgot" href="{{route('company.login')}}">
                        <i class="fa-solid fa-arrow-left"></i>
                        Back to Login
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Footer -->
<div class="login-footer">
    <div class="login-footer-inner">
        <div class="login-footer-badge">
            <i class="fa-solid fa-shield-halved"></i>
            <span>Secure <span class="dot">•</span> Reliable <span class="dot">•</span> Scalable</span>
        </div>
        <div class="login-footer-center">
            © Copyright {{ date('Y') }} Syncora, All Rights Reserved.
        </div>
        <div class="login-footer-links">
            <span>Version 1.0.0</span>
            <span class="sep">|</span>
            <a href="mailto:support@syncora.com">support@syncora.com</a>
            <span class="sep">|</span>
            <a href="#">Privacy Policy</a>
        </div>
    </div>
</div>
@endsection

@section('js_after')
    <script type="text/javascript">
        document.body.classList.add('login-page');

        function formValidation(){
            var returnData = true;
            document.getElementById('password_msg').innerHTML = "";
            var password = document.getElementById('password').value;

            if(password){
                document.getElementById('password').classList.remove('dangerBoader');
            }else{
                document.getElementById('password').classList.add('dangerBoader');
                returnData = false;
            }

            var confirm_password = document.getElementById('confirm_password').value;

            if(confirm_password){
                document.getElementById('confirm_password').classList.remove('dangerBoader');
            }else{
                document.getElementById('confirm_password').classList.add('dangerBoader');
                returnData = false;
            }

            if(password != confirm_password){
                document.getElementById('password_msg').innerHTML = "Password and confirm password not matched.";
                returnData = false;
            }

            return returnData;
        }

        function togglePassword(type) {
            var password_type = $('#'+type).prop('type');
            if(password_type == "password"){
                $('#'+type).prop('type','text');
                $("#"+type+"_eye_off").css("display", "none");
                $("#"+type+"_eye_on").css("display", "block");
            }else{
                $('#'+type).prop('type','password');
                $("#"+type+"_eye_on").css("display", "none");
                $("#"+type+"_eye_off").css("display", "block");
            }
        }
    </script>
@endsection
