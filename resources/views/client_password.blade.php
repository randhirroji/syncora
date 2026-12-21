<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Client Access</title>
    <link href="{{asset('')}}image/favicon.png" rel="shortcut icon" type="image/x-icon" />
    <link href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Two+Tone|Material+Icons+Round|Material+Icons+Sharp" rel="stylesheet" /> 
    <link href="{{asset('')}}admin/css/bootstrap.min.css" rel="stylesheet" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('')}}admin/css/all.css">

    <link rel="stylesheet" href="{{asset('')}}admin/css/style-new.css">

    <style>
        body {
            background: #eaf1fb;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .otp-container {
            width: 100%;
            max-width: 480px;
            padding: 20px;
        }

        .otp-card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 17px;
            box-shadow: var(--shadow);
            backdrop-filter: blur(12px);
            padding: 32px;
        }

        .otp-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .otp-icon {
            width: 72px;
            height: 72px;
            background: linear-gradient(145deg, #efe7ff, #ddd0ff);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 30px;
            color: var(--primary);
        }

        .otp-header h2 {
            margin: 0 0 8px;
            font-size: 22px;
            font-weight: 900;
            color: var(--text);
        }

        .otp-header p {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
            font-weight: 500;
        }

        .otp-form .form-field {
            margin-bottom: 20px;
        }

        .otp-form .form-field label {
            display: flex;
            font-size: 12px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 6px;
        }

        .otp-form .form-field label .req {
            color: var(--red);
        }

        .otp-form .form-input {
            padding: 10px 14px;
            border: 1px solid var(--line);
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            color: var(--text);
            background: var(--white);
            width: 100%;
            height: 46px;
            text-align: center;
            letter-spacing: 8px;
        }

        .otp-form .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.12);
        }

        .otp-form .btn-primary {
            width: 100%;
            height: 46px;
            font-size: 14px;
            font-weight: 700;
            border-radius: 12px;
            margin-top: 8px;
        }

        .otp-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--line);
        }

        .otp-footer p {
            margin: 0;
            font-size: 12px;
            color: var(--muted);
            font-weight: 500;
        }

        .otp-footer i {
            color: var(--primary);
            margin-right: 6px;
        }
    </style>
</head>
<body>

<div class="otp-container">
    <div class="otp-card">
        <div class="otp-header">
            <div class="otp-icon">
                <i class="fa-solid fa-key"></i>
            </div>
            <h2>Client Access</h2>
            <p>Enter your OTP to view project details</p>
        </div>

        <form class="otp-form" action="{{route('client_project_password.save')}}" method="post" onsubmit="return formValidation();">
            @csrf
            <input type="hidden" name="id" value="{{$id}}">
            
            <div class="form-field">
                <label for="otp">OTP <span class="req">*</span></label>
                <input class="form-input" id="otp" name="otp" type="text" placeholder="Enter Your OTP" value="" maxlength="6" />
            </div>

            <button class="btn btn-primary" type="submit">
                <i class="fa-solid fa-arrow-right"></i> Submit
            </button>
        </form>

        <div class="otp-footer">
            <p><i class="fa-solid fa-circle-info"></i> Contact admin if you haven't received the OTP</p>
        </div>
    </div>
</div>

</body>
</html>
