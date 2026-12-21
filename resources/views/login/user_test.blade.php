
@extends('layouts.login')

<div class="row justify-content-center">
    <div class="col-xxl-4 col-xl-5 col-lg-6 col-md-8">
        <div class="card card-raised shadow-10 mt-2 mt-xl-5 mb-2">
            <div class="card-body p-5">
                <!-- Auth header with logo image-->
                <div class="text-center">
                    <img class="mb-3" src="{{asset('image/logo-user.png')}}" alt="..." style="height: 100px" />
                    <h1 class="display-5 mb-0">User Login</h1>
                    <div class="subheading-1 mb-5">to continue to app</div>
                </div>
                <!-- Login submission form-->
                <form action="{{route('user.dologin_test')}}" method="post" onsubmit="return formValidation();">
                    @csrf
                    <input type="hidden" name="accuracy" id="accuracy" value="">
                    <input type="hidden" name="latitude" id="latitude" value="">
                    <input type="hidden" name="longitude" id="longitude" value="">
                    <div class="mb-3">
                        <label class="form-label" for="email">Email </label>
                        <input class="form-control" type="text" label="Email" name="email" id="email" value="">
                    </div>
                    <div class="mb-3" style="position: relative;">
                        <label class="form-label" for="email">Password </label>
                        <input class="form-control" type="password" label="Password" name="password" id="password" value="">
                        <a href="javascript:void(0);" onclick="changePassworrdType();">
                            <span id="password_visibility_on" style="position: absolute;top: 25px;right: 10px;padding: 5px;display:none;">
                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M480-320q75 0 127.5-52.5T660-500q0-75-52.5-127.5T480-680q-75 0-127.5 52.5T300-500q0 75 52.5 127.5T480-320Zm0-72q-45 0-76.5-31.5T372-500q0-45 31.5-76.5T480-608q45 0 76.5 31.5T588-500q0 45-31.5 76.5T480-392Zm0 192q-146 0-266-81.5T40-500q54-137 174-218.5T480-800q146 0 266 81.5T920-500q-54 137-174 218.5T480-200Zm0-300Zm0 220q113 0 207.5-59.5T832-500q-50-101-144.5-160.5T480-720q-113 0-207.5 59.5T128-500q50 101 144.5 160.5T480-280Z"/></svg>
                            </span>
                            <span id="password_visibility_off" style="position: absolute;top: 25px;right: 10px;padding: 5px;display:block;">
                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="m644-428-58-58q9-47-27-88t-93-32l-58-58q17-8 34.5-12t37.5-4q75 0 127.5 52.5T660-500q0 20-4 37.5T644-428Zm128 126-58-56q38-29 67.5-63.5T832-500q-50-101-143.5-160.5T480-720q-29 0-57 4t-55 12l-62-62q41-17 84-25.5t90-8.5q151 0 269 83.5T920-500q-23 59-60.5 109.5T772-302Zm20 246L624-222q-35 11-70.5 16.5T480-200q-151 0-269-83.5T40-500q21-53 53-98.5t73-81.5L56-792l56-56 736 736-56 56ZM222-624q-29 26-53 57t-41 67q50 101 143.5 160.5T480-280q20 0 39-2.5t39-5.5l-36-38q-11 3-21 4.5t-21 1.5q-75 0-127.5-52.5T300-500q0-11 1.5-21t4.5-21l-84-82Zm319 93Zm-151 75Z"/></svg>
                            </span>
                        </a>
                    </div>
                    <div class="d-flex align-items-center">
                        <mwc-formfield label="Remember password"><mwc-checkbox></mwc-checkbox></mwc-formfield>
                    </div>
                    <div class="form-group d-flex align-items-center justify-content-between mt-4 mb-0">
                        <a class="small fw-500 text-decoration-none" href="{{route('user.forgot_password')}}">Forgot Password?</a>
                        <button class="btn btn-primary" type="submit">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="locationErrorAlert" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered selectOption">
      <div class="modal-content" style="border: none; border-radius: 12px; overflow: hidden;">
        <div class="modal-body text-right modal-popup-border" style="padding: 0px;">
          <div style="padding: 10px;background-color: #0c6bab; color: #fff; text-align: center;">
            Location Permission
          </div>
          <div style="padding: 20px;padding-bottom: 0px;">
            <div class="form-group text-left text-center" style="font-weight: 500; margin-bottom: 0;">
                <img src="{{asset('')}}image/location_icon.png" alt="">
            </div>
          </div>
        </div>
        <!-- Modal footer -->
        <div class="modal-footer modal-double-btn mt-0" style="border: none;">
          <button type="button" class="btn bluebtton"  style="margin: 0 auto; margin-top: 6px;margin-bottom: 6px;" onclick="getLocation();">
            Change Permission
          </button>
        </div>
      </div>
    </div>
</div>

@section('js_after')

    <script type="text/javascript">
        function changePassworrdType() {
            
            var password_type = $('#password').prop('type');

            if(password_type == "password"){
                $('#password').prop('type','text');
                $("#password_visibility_off").css("display", "none");
                $("#password_visibility_on").css("display", "block");
            }else{
                $('#password').prop('type','password');
                $("#password_visibility_on").css("display", "none");
                $("#password_visibility_off").css("display", "block");
            }
        }

    </script>

    <script type="text/javascript">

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
            console.log(email);
            return isReturn;
        }
    </script>
@endsection