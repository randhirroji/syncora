
@extends('layouts.login')
<style type="text/css">
    .dangerBoader{
        border: 1px solid red !important;
    }
</style>
<div class="row justify-content-center">
    <div class="col-xxl-4 col-xl-5 col-lg-6 col-md-8">
        <div class="card card-raised shadow-10 mt-5 mt-xl-10 mb-4">
            <div class="card-body p-5">
                <!-- Auth header with logo image-->
                <div class="text-center">
                    <img class="mb-3" src="{{asset('admin/img/icons/background.svg')}}" alt="..." style="height: 48px" />
                    <h1 class="display-5 mb-0">Super Admin Reset Password</h1>
                    <div class="subheading-1 mb-5">to continue to app</div>
                </div>
                <!-- Login submission form-->

                @if($email)
                    <form action="{{route('super_admin.doreset_password')}}" method="post" onsubmit="return formValidation();">
                        @csrf
                        <input type="hidden" name="id" value="{{$remember_token}}" id="id">
                        <div class="">
                            <label class="form-label" for="first_name">Email</label>
                            <div class="form-control">
                                {{$email}}
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="form-label" for="password">Password</label>
                            <input class="form-control" id="password" type="password" name="password" placeholder=""  value="" />
                        </div>
                        <div class="mt-4">
                            <label class="form-label" for="confirm_password">Confirm Password</label>
                            <input class="form-control" id="confirm_password" type="password" name="confirm_password" placeholder=""  value="" />
                        </div>
                        <div class="mb-4">
                            <small class="text-danger" id="password_msg"></small>
                        </div>
                        <div class="form-group d-flex align-items-center justify-content-between mt-4 mb-0">
                            <a class="small fw-500 text-decoration-none" href="{{route('user.login')}}"> Login</a>
                            <button class="btn btn-primary" type="submit">Reset Password</button>
                        </div>
                    </form>
                @else
                    <div class="mb-4">
                        <h5>Link Expired</h5>
                    </div>
                    <div class="mb-4">
                        <a class="small fw-500 text-decoration-none" href="{{route('user.login')}}"> Login</a>
                    </div>

                @endif
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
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
</script>