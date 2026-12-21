<html>
	<head>
		<title>Password Reset</title>
	</head>
	<body>
	    <p>Dear {{$name}},</p>
	    <table>
			<tr>
				<td>
					Reset Password Link : 
					<a href="{{route('super_admin.reset_password')}}?remember_token={{ $verification_code }}">
						{{route('super_admin.reset_password')}}?remember_token={{ $verification_code }}
					</a>
				</td>
			</tr>
			<tr><td>&nbsp;</td></tr>
			<tr><td>Thanks & Regards,</td></tr>
			<tr><td>Team</td></tr>
	</body>
</html>