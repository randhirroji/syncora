@extends('layouts.backend')

@section('content')
    <section class="page-header">
        <div>
          <h2>Communication</h2>
          <p>View and send messages for this company profile.</p>
          <div class="breadcrumb">Dashboard / Company Profile / Communication</div>
        </div>
    </section>

    @include('profile.company.common')

    <section class="company-profile-content">
        <div class="row g-4">
            <div class="col-xl-12">
                <div class="s-card form-card">
                    <h3>Messages</h3>
                    <div class="row">
                        <div class="col-md-12 col-lg-12 d-flex flex-column p-0">
                            <div class="flex-grow-1 p-3 overflow-auto chat-body">
                                @foreach($communication_list as $value)
                                    @if($value->user_type == "company")
                                        <div class="d-flex justify-content-end mb-3">
                                            <div class="chat-msg sent">
                                                <div class="chat-msg-text">{{$value->message}}</div>
                                                <div class="chat-msg-time">{{date('Y/m/d h:i A', strtotime($value->created_at))}}</div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="d-flex mb-3">
                                            <div class="chat-msg received">
                                                <div class="chat-msg-text">{{$value->message}}</div>
                                                <div class="chat-msg-time">{{date('Y/m/d h:i A', strtotime($value->created_at))}}</div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            <div class="chat-input-area">
                                <form action="{{route('company.add_communication')}}" method="get" onsubmit="return sendMessageValidation();">
                                    <input type="hidden" name="company_id" id="company_id" value="{{session()->get('pmz_user_company_id')}}">
                                    <input type="hidden" name="user_type" id="user_type" value="company">
                                    <div class="d-flex gap-2">
                                        <input type="text" class="form-input chat-input" id="message" name="message" placeholder="Type a message...">
                                        <button class="btn btn-primary" type="submit"><i class="fa-solid fa-paper-plane"></i> Send</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="company-profile-footer">
        <div class="s-card security-notice">
          <i class="fa-solid fa-shield-halved"></i> Your information is secure and encrypted.
        </div>
        <div class="company-actions">
            <a href="{{route('company.branch')}}" class="btn">Back</a>
            @if($details->is_verified == 0)
                <a href="javascript:void(0);" class="btn btn-primary" onclick="openPendingModal();">Done<i class="fa-solid fa-arrow-right"></i></a>
            @else
                <a href="{{route('company.official')}}" class="btn btn-primary">Done <i class="fa-solid fa-arrow-right"></i></a>
            @endif
        </div>
    </div>

    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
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
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                    </div>
                    <h3 class="login-error-title">Profile Submitted Successfully!</h3>
                    <p class="login-desc mb-4">Thank you for creating a profile with us. We will get back to you soon via email.</p>
                    <div class="login-error-divider"></div>
                    <a href="{{route('company.official')}}" class="login-submit">
                        <i class="fa-solid fa-check"></i>
                        OK
                    </a>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('js_after')
    <script type="text/javascript">
        function sendMessageValidation(){
            var message = document.getElementById('message').value;

            if(message.trim()){
                document.getElementById('message').classList.remove('dangerBoader');
                return true;
            }else{
                document.getElementById('message').classList.add('dangerBoader');
                return false;
            }
        }

        function openPendingModal(){
            let modal = new bootstrap.Modal(document.getElementById('successModal'));
            modal.show();
        }
    </script>
@endsection
