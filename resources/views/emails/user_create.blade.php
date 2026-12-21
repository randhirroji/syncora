<!DOCTYPE html>
<html>
    <head>
    <title>User</title>
    </head>
    <body>
		<div style="max-width:100%;">
    	<div style="height: 128px;background-color: #1e1e1e;text-align: center;">
    		<img src="{{asset('')}}image/pmz.png" style="padding: 10px;" />
    	</div>
    	<div style="min-height: 400px;background-color:white;">
    	<div class="container">
    		<p style="padding: 15px 23px; font-size: 14px;">Hi,</p>
    		<p style="padding: 0px 19px; line-height: 30px; font-size: 14px;">
					 Welcome {{$name}} To Our Project Management System .<br>

                       We Are Really Privileged to Have you With Us .<br>

                       Please Verify your Email and Set password using the <a href="{{route('user.set_password')}}?remember_token={{ $verification_code }}" style="font-weight: bold;color: #0000EE;">Link</a> and Experience the system .<br>

                       Thanks for being a part of our Growing Family .
				</p>
    		</div>
    		<br>
    		<p style="padding: 0px 19px; font-size: 14px;">Thanks &  Regards,</p>
    		<p style="padding: 0px 19px; font-size: 14px;">PMZ Teams</p>
    	</div>
    	<div style="height: 108px;background-color:#1e1e1e;text-align: center;padding:15px;color:white;font-size: 16px;">
    		<p><strong>hello@zabingo.com       |       033 4006 8289</strong></p>
    		<p> <strong>A-25/8, VIP Park,Kolkata, West Bengal 700101</strong></p>
    		<p>
	    		<a href="https://www.facebook.com/" style="color: white !important;text-decoration: none;padding-right:16px !important;">FACEBOOK</a>
	    		<a href="https://in.linkedin.com/" style="color: white !important;text-decoration: none;padding-right:16px !important;">LINKEDIN            </a>
	    		<a href="https://twitter.com/login" style="color: white !important;text-decoration: none;">TWITTER</a>
    		</p>
    	</div>
    	</div>
    </body>
</html>