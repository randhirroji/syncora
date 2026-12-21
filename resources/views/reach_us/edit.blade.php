@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit User Reach Us</h2>
          <p>Edit and update user reach us details for your organization.</p>
          <div class="breadcrumb">Dashboard / User Reach Us / User Reach Us / Edit</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('user_reach_us.update')}}" method="post" onsubmit="return formValidation();">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Edit User Reach Us</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="email">Email <span class="req">*</span></label>
                        <input class="form-input" id="email" name="email" type="text" placeholder=""  value="{{$details->email}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="phone">Phone <span class="req">*</span></label>
                        <input class="form-input" id="phone" name="phone" type="text" placeholder=""  value="{{$details->phone}}" />
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-field">
                        <label for="message">Message <span class="req">*</span></label>
                        <!-- <input class="form-input" id="message" name="message" type="text" placeholder=""  value="{{$details->message}}" /> -->
                        <textarea class="form-textarea" id="message" name="message" rows="4">{{$details->message}}</textarea>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label>Status</label>
                        <div class="status-radio-group">
                          <label class="status-radio-item form-input @if($details->status == 1) active @endif" for="status_active">
                            <input type="radio" id="status_active" name="status" value="1" @if($details->status == 1) checked @endif>
                            <span class="status-radio-circle green"></span>
                            <span class="status-radio-label">Active</span>
                          </label>
                          <label class="status-radio-item form-input @if($details->status == 0) active @endif" for="status_inactive">
                            <input type="radio" id="status_inactive" name="status" value="0" @if($details->status == 0) checked @endif>
                            <span class="status-radio-circle red"></span>
                            <span class="status-radio-label">Inactive</span>
                          </label>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>

          <div class="company-profile-footer">
            <div class="s-card security-notice">
              <i class="fa-solid fa-shield-halved"></i> Your information is secure and encrypted.
            </div>
            <div class="company-actions">
              <button type="submit" class="btn btn-primary">Submit <i class="fa-solid fa-arrow-right"></i></button>
            </div>
          </div>

          <div class="mb-5">&nbsp;</div>
        </form>
    </section>

@endsection


@section('js_after')
    
    <script type="text/javascript">

        document.querySelectorAll('.status-radio-item input[type="radio"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.status-radio-item').forEach(function(item) {
                    item.classList.remove('active');
                });
                this.closest('.status-radio-item').classList.add('active');
            });
        });

        function formValidation() {
            isReturn = true;
            var email = document.getElementById('email').value;
            var phone = document.getElementById('phone').value;
            var message = document.getElementById('message').value;

            if(email){
                document.getElementById('email').classList.remove('dangerBoader');
            }else{
                document.getElementById('email').classList.add('dangerBoader');
                isReturn = false;
            }

            if(phone){
                document.getElementById('phone').classList.remove('dangerBoader');
            }else{
                document.getElementById('phone').classList.add('dangerBoader');
                isReturn = false;
            }

            if(message){
                document.getElementById('message').classList.remove('dangerBoader');
            }else{
                document.getElementById('message').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }
    </script>

@endsection