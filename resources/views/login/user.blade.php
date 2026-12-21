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
                    <i class="fa-solid fa-user"></i>
                </div>
                <h2>Welcome Back</h2>
                <p class="login-desc">Sign in to continue to your account</p>
            </div>

            <form class="login-form" action="{{route('user.dologin')}}" method="post" onsubmit="return formValidation();">
                @csrf
                <input type="hidden" name="accuracy" id="accuracy" value="">
                <input type="hidden" name="latitude" id="latitude" value="">
                <input type="hidden" name="longitude" id="longitude" value="">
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
                        <button type="button" class="password-toggle" onclick="changePassworrdType();">
                            <i class="fa-regular fa-eye" id="eye_off"></i>
                            <i class="fa-regular fa-eye-slash" id="eye_on" style="display:none;"></i>
                        </button>
                    </div>
                </div>
                <div class="login-options">
                    <label class="login-remember">
                        <input type="checkbox" name="remember" id="remember" checked> Remember me
                    </label>
                    <a class="login-forgot" href="{{route('user.forgot_password')}}">Forgot Password?</a>
                </div>
                <button class="login-submit" type="submit">
                    Sign In
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <!-- <div class="login-divider">
                <span>or continue with</span>
            </div>

            <div class="login-social">
                <a href="#" type="button" class="login-social-btn">
                    <svg width="18" height="18" viewBox="0 0 18 18" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844c-.209 1.125-.843 2.078-1.796 2.717v2.258h2.908c1.702-1.567 2.684-3.874 2.684-6.615z" fill="#4285F4"/>
                        <path d="M9 18c2.43 0 4.467-.806 5.956-2.18l-2.908-2.259c-.806.54-1.837.86-3.048.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332C2.438 15.983 5.482 18 9 18z" fill="#34A853"/>
                        <path d="M3.964 10.71c-.18-.54-.282-1.117-.282-1.71s.102-1.17.282-1.71V4.958H.957C.347 6.173 0 7.548 0 9s.348 2.827.957 4.042l3.007-2.332z" fill="#FBBC05"/>
                        <path d="M9 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.463.891 11.426 0 9 0 5.482 0 2.438 2.017.957 4.958L3.964 7.29C4.672 5.163 6.656 3.58 9 3.58z" fill="#EA4335"/>
                    </svg>
                    Continue with Google
                </a>
                <a href="#" class="login-social-btn">
                    <svg width="18" height="18" viewBox="0 0 18 18" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0 0h8.5v8.5H0V0z" fill="#F25022"/>
                        <path d="M9.5 0H18v8.5H9.5V0z" fill="#7FBA00"/>
                        <path d="M0 9.5h8.5V18H0V9.5z" fill="#00A4EF"/>
                        <path d="M9.5 9.5H18V18H9.5V9.5z" fill="#FFB900"/>
                    </svg>
                    Continue with Microsoft
                </a>
            </div> -->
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

<!-- Modals -->
<div class="modal fade" id="locationErrorAlert" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content login-error-modal" style="max-width: 480px;">
            <div class="login-error-modal-body" style="padding-bottom: 28px;">
                <div class="login-error-icon-wrap" style="width: 100px; height: 100px;">
                    <div class="login-error-sparkles">
                        <span class="sparkle sparkle-1" style="color: var(--primary);">✦</span>
                        <span class="sparkle sparkle-2" style="color: var(--primary);">✦</span>
                        <span class="sparkle sparkle-3" style="color: var(--primary);">✧</span>
                        <span class="sparkle sparkle-4" style="color: var(--primary);">✦</span>
                        <span class="sparkle sparkle-5" style="color: var(--primary);">✧</span>
                    </div>
                    <div class="login-error-icon login-location-icon">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                </div>
                <h3 class="login-error-title">Location Access Needed!</h3>
                <p class="login-desc mb-4">We use your location to verify attendance, enable shift check-in and ensure accurate workforce tracking.</p>

                <div class="login-location-features">
                    <div class="login-location-feature">
                        <div class="login-location-feature-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <h4>Secure & Private</h4>
                        <p>Your location is safe and encrypted.</p>
                    </div>
                    <div class="login-location-feature">
                        <div class="login-location-feature-icon">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <h4>Accurate Attendance</h4>
                        <p>Verify your check-in from your location.</p>
                    </div>
                    <div class="login-location-feature">
                        <div class="login-location-feature-icon">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <h4>Compliance Ready</h4>
                        <p>Helps maintain policy and compliance.</p>
                    </div>
                </div>

                <div class="login-location-actions">
                    <button type="button" class="login-error-btn-outline" data-bs-dismiss="modal">
                        <i class="fa-regular fa-clock"></i>
                        Not Now
                    </button>
                    <button type="button" class="login-submit" onclick="getLocation();">
                        <i class="fa-solid fa-location-dot"></i>
                        Allow Location Access
                    </button>
                </div>

                <div class="login-location-footer">
                    <i class="fa-solid fa-lock"></i>
                    You can change this later in your browser settings.
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="expiredErrorModal" tabindex="-1" aria-labelledby="expiredModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content login-error-modal">
            <div class="login-error-modal-body">
                <div class="login-error-icon-wrap">
                    <div class="login-error-sparkles">
                        <span class="sparkle sparkle-1">✦</span>
                        <span class="sparkle sparkle-2">✦</span>
                        <span class="sparkle sparkle-3">✧</span>
                        <span class="sparkle sparkle-4">✦</span>
                        <span class="sparkle sparkle-5">✧</span>
                    </div>
                    <div class="login-error-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                </div>
                <h3 class="login-error-title">Incorrect Login Credentials!</h3>
                <p class="login-desc mb-4">The email or password you entered is incorrect. Please try again.</p>
                <div class="login-error-divider"></div>
                <button class="login-submit mb-3" data-bs-dismiss="modal">
                    <i class="fa-solid fa-rotate-right"></i>
                    Try Again
                </button>
                <a href="{{route('user.forgot_password')}}" class="login-error-forgot">
                    <i class="fa-solid fa-lock"></i>
                    Forgot Password?
                </a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="notApprovedErrorModal" tabindex="-1" aria-labelledby="notApprovedModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content login-error-modal login-info-modal">
            <div class="login-error-modal-body">
                <div class="login-error-icon-wrap">
                    <div class="login-error-sparkles">
                        <span class="sparkle sparkle-1" style="color: var(--blue);">✦</span>
                        <span class="sparkle sparkle-2" style="color: var(--blue);">✦</span>
                        <span class="sparkle sparkle-3" style="color: var(--blue);">✧</span>
                        <span class="sparkle sparkle-4" style="color: var(--blue);">✦</span>
                        <span class="sparkle sparkle-5" style="color: var(--blue);">✧</span>
                    </div>
                    <div class="login-error-icon login-info-icon">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                </div>
                <h3 class="login-error-title">Registration Successful!</h3>
                <p class="login-desc mb-4">Thank you for creating a profile with us. We will get back to you soon via email.</p>
                <div class="login-error-divider"></div>
                <button class="login-submit" data-bs-dismiss="modal">
                    <i class="fa-solid fa-check"></i>
                    OK
                </button>
            </div>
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
            var latitude = document.getElementById('latitude').value;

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

            if(latitude){

            }else{
                alert("Please add location");
                isReturn = false;
            }
            return isReturn;
        }

        function showPosition(position) {
            var data = {
                "accuracy" : position.coords.accuracy,
                "latitude" : position.coords.latitude,
                "longitude" : position.coords.longitude
            }
            $('#locationErrorAlert').modal('hide');

            document.getElementById('accuracy').value = data.accuracy;
            document.getElementById('latitude').value = data.latitude;
            document.getElementById('longitude').value = data.longitude;
        }

        function errorFunction(){
            $('#locationErrorAlert').modal('show');
        }

        function getLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(showPosition,errorFunction);
            } else {
                alert("Geolocation is not supported by this browser.");
            }
        }

        $(document).ready(function(){
            getLocation();
        });

        @if (session('type') == 1)
            let modal = new bootstrap.Modal(document.getElementById('expiredErrorModal'));
            modal.show();
        @elseif (session('type') == 2)
            let modal = new bootstrap.Modal(document.getElementById('notApprovedErrorModal'));
            modal.show();
        @endif
    </script>
@endsection