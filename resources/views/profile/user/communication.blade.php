@extends('layouts.backend')


@section('css_after')
    <style>
    .chat-body {
      background: #f8f9fa;
    }

    .chat-msg {
      max-width: 70%;
      padding: 10px 14px;
      border-radius: 12px;
      font-size: 14px;
    }

    .chat-msg.received {
      background: #ffffff;
      border: 1px solid #dee2e6;
    }

    .chat-msg.sent {
      background: #0d6efd;
    }

    .list-group-item.active {
      background-color: #0d6efd;
      border-color: #0d6efd;
    }
    </style>

@endsection

@section('content')
    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4 align-items-center">
            <h1 class="page-header mb-0">Profile</h1>
        </div>
        <div class="row">
        </div>
        <div class="row gx-5">
            <div class="col-lg-12">
                @include('profile.user.common')
                <div class="mt-4">
                    <div class="row" style="margin-top: 30px;">
                        <div class="row ">

                            <div class="col-md-12 col-lg-12 d-flex flex-column p-0">

                              <!-- Messages -->
                              <div class="flex-grow-1 p-3 overflow-auto chat-body">
                                
                                @foreach($communication_list as $value)

                                    @if($value->user_type == "user")
                                        <!-- Sent -->
                                        <div class="d-flex justify-content-end mb-3">
                                          <div class="chat-msg sent text-white">
                                            {{$value->message}}
                                            <div class="small opacity-75 mt-1">{{date('Y/m/d h:m', strtotime($value->created_at))}}</div>
                                          </div>
                                        </div>
                                    @else
                                        <!-- Received -->
                                        <div class="d-flex mb-3">
                                          <div class="chat-msg received">
                                            {{$value->message}}
                                            <div class="text-muted small mt-1">{{date('Y/m/d h:m', strtotime($value->created_at))}}</div>
                                          </div>
                                        </div>
                                    @endif                                        

                                @endforeach

                              </div>

                              <!-- Message Input -->
                              <div class="border-top p-3">
                                <form action="{{route('user.add_communication')}}" method="get" onsubmit="return sendMessageValidation();">
                                    <input type="hidden" name="company_id" id="company_id" value="{{session()->get('pmz_user_company_id')}}">
                                    <input type="hidden" name="user_id" id="user_id" value="{{session()->get('pmz_user_id')}}">
                                    <input type="hidden" name="user_type" id="user_type" value="user">
                                    <div class="input-group">
                                      <input type="text" class="form-control" id="message" name="message" placeholder="Type a message">
                                      <button class="btn btn-primary" type="submit">Send</button>
                                    </div>
                                </form>
                              </div>

                            </div>
                        </div>
                            
                        <div class="col-lg-12 mt-5 mb-5">
                            <div class="row">
                                <div class="col-sm-6">
                                    <a href="{{route('user.location')}}" class="btn btn-primary">Back</a>
                                </div>
                                <div class="col-sm-6" style="text-align: right;">
                                    @if($details->is_verified == 0)
                                        <a href="javascript:void(0);" class="btn btn-primary" onclick="openPendingModal();">Done</a>
                                    @else
                                        <a href="{{route('dashboard.user')}}" class="btn btn-primary">Done</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


     <div class="modal show" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h2 class="modal-title" id="successModalLabel">Success</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-1 mt-2" style="text-align: center;font-size: 20px;">Thank you for creating a profile with us. We will get back to you soon via email.</p>
                </div>
                <div class="modal-footer">
                    <a href="{{route('logout')}}" class="btn btn-success">OK</a>
                    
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