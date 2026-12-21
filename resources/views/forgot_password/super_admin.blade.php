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
                    <i class="fa-solid fa-lock"></i>
                </div>
                <h2>Reset Your Password</h2>
                <p class="login-desc">Enter your registered email address and we'll send you a link to reset your password.</p>
            </div>

            <form class="login-form" action="{{route('super_admin.doforgot_password')}}" method="post">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <div class="login-input-group">
                        <i class="fa-regular fa-envelope input-icon"></i>
                        <input class="form-control" type="email" name="email" id="email" placeholder="Enter your email address" value="">
                    </div>
                </div>
                <button class="login-submit mt-4" type="submit">
                    <i class="fa-solid fa-paper-plane"></i>
                    Send Reset Link
                </button>
            </form>

            <div class="login-divider">
                <span>OR</span>
            </div>

            <div class="forgot-security-note">
                <div class="forgot-security-icon">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div class="forgot-security-text">
                    <h4>Secure & Private</h4>
                    <p>We will never share your email with anyone. Your account is 100% secure.</p>
                </div>
            </div>

            <div class="forgot-back-link">
                <a class="login-forgot" href="{{route('super_admin.login')}}">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to Login
                </a>
            </div>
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
    </script>
@endsection
