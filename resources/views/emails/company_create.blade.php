<!DOCTYPE html>
<html>
    <head>
    <title>User</title>
    </head>
    <body>
        <div style="max-width:100%;">
            <div style="height: 128px;background-color: #1e1e1e;text-align: center;">
                @if($email_content->logo)
                    <img src="{{asset('')}}uploads/email_content/{{$email_content->logo}}" style="padding: 10px;" />
                @endif
            </div>
            <div style="min-height: 350px;background-color:white;">
                <div class="container">
                    <p style="padding: 15px 23px; font-size: 14px;">Hi ,</p>
                    <p style="padding: 0px 19px; line-height: 30px; font-size: 14px;">
                        Welcome {{$name}} To Our Project Management System .<br>

                        We Are Really Privileged to Have you With Us .<br>

                        Please Verify your Email and Set password using the <a href="{{route('company.set_password')}}?remember_token={{ $verification_code }}" style="font-weight: bold;color: #0000EE;">Link</a> and Experience the system .<br>

                        Thanks for being a part of our Growing Family .
                    </p>
                </div>
                <br><br>
                <p style="padding: 0px 19px; font-size: 14px;">{{$email_content->footer_header}}</p>
                <p style="padding: 0px 19px; font-size: 14px;">{{$email_content->footer_body}}</p>
            </div>
            <div style="height: 100px;background-color:#1e1e1e;text-align: center;padding:0px 12px;color:white;font-size: 16px;">
                <p style="margin-top:0px;"><strong>{{$email_content->email}}      @if($email_content->phone_number && $email_content->email) | @endif      {{$email_content->phone_number}}</strong></p>
                @if($email_content->address)<p> <strong>{{$email_content->address}}</strong></p>@endif
                <p>
                    @if($email_content->facebook)
                        <a href="{{$email_content->facebook_link}}" style="color: white !important;text-decoration: none;padding-right:16px !important;">{{$email_content->facebook}}</a>
                    @endif
                    @if($email_content->linkedin)
                        <a href="{{$email_content->linkedin_link}}" style="color: white !important;text-decoration: none;padding-right:16px !important;">{{$email_content->linkedin}}            </a>
                    @endif
                    @if($email_content->twitter)
                        <a href="{{$email_content->twitter_link}}" style="color: white !important;text-decoration: none;">{{$email_content->twitter}}</a>
                    @endif
                </p>
            </div>
        </div>
    </body>
</html>