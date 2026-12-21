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
            <div class="login-form-header">
                <div class="login-form-icon">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
                <h2>Welcome Back</h2>
                <p class="login-desc">Sign in to continue to your account</p>
            </div>

            <form class="login-form" action="{{route('super_admin.dologin')}}" method="post" onsubmit="return formValidation();">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <div class="login-input-group">
                        <i class="fa-regular fa-envelope input-icon"></i>
                        <input class="form-control" type="text" name="email" id="email" placeholder="Enter your email" value="">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="login-input-group">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input class="form-control" type="password" name="password" id="password" placeholder="Enter your password" value="">
                        <button type="button" class="password-toggle" onclick="changePassworrdType()">
                            <i class="fa-regular fa-eye" id="eye_off"></i>
                            <i class="fa-regular fa-eye-slash" id="eye_on" style="display:none;"></i>
                        </button>
                    </div>
                </div>
                <div class="login-options">
                    <label class="login-remember">
                        <input type="checkbox" name="remember" checked> Remember me
                    </label>
                    <a class="login-forgot" href="{{route('super_admin.forgot_password')}}">Forgot Password?</a>
                </div>
                <button class="login-submit" type="submit">
                    Sign In
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>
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

        function changePassworrdType() {
            var password_type = $('#password').prop('type');
            if(password_type == "password"){
                $('#password').prop('type','text');
                $("#eye_off").css("display", "none");
                $("#eye_on").css("display", "block");
            }else{
                $('#password').prop('type','password');
                $("#eye_on").css("display", "none");
                $("#eye_off").css("display", "block");
            }
        }

        function formValidation() {
            isReturn = true;
            var email = document.getElementById('email').value;
            var password = document.getElementById('password').value;

            if(email){
                document.getElementById('email').classList.remove('dangerBoader');
            }else{
                document.getElementById('email').classList.add('dangerBoader');
                isReturn = false;
            }

            if(password){
                document.getElementById('password').classList.remove('dangerBoader');
            }else{
                document.getElementById('password').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }
    </script>
@endsection
