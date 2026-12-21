<!DOCTYPE html>
<html>
    <head>
    <title>Forgot Password</title>
    </head>
   <body>
		<div style="max-width:100%;">
	    	<div style="height: 128px;background-color: #1e1e1e;text-align: center;padding: 10px;">
	    		<img src="{{asset('')}}image/pmz.png" style="padding: 10px;" />
	    	</div>
	    	<div style="min-height: 100px;background-color:#e4e7ec !important;">
	    		<div class="container">
    				<p style="padding: 16px 23px; font-size: 14px; margin-top:0px;margin-bottom:0px;">Hi {{$name}},</p>
		    		<p style="padding: 0px 19px; line-height: 28px; font-size: 14px;">
							Please reset your password using the following <a href="{{route('user.reset_password')}}?remember_token={{ $verification_code }}" style="font-weight: bold;color: #0000EE;"> Link </a>. 
							<br>
						</p>
					<p style="padding: 0px 19px; line-height: 28px; font-size: 14px;">Have a great day.</p><br>
    			</div>
	    		<br><br><br>
	    		<p style="padding: 0px 19px; font-size: 14px;">Thanks &  Regards</p>
	    		<p style="padding: 0px 19px; font-size: 14px;">PMZ Teams</p>
	    	</div>
           <div style="height: 100px;background-color:#1e1e1e;text-align: center;padding:0px 12px;color:white;font-size: 16px;">
	    		<p style="margin-top:0px;"><strong>hello@zabingo.com       |       033 4006 8289</strong></p>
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