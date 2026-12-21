@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    
    <section class="page-header">
        <div>
          <h2>Profile</h2>
          <p>Manage and update your profile information.</p>
          <div class="breadcrumb">Dashboard / Profile</div>
        </div>
        <div class="page-actions">
          <!-- <button class="btn"><i class="fa-regular fa-eye"></i> Company Preview</button> -->
        </div>
    </section>
    
    @include('profile.user.common')
    
    <section class="company-profile-content">
        <form action="{{route('profile.update_official')}}" method="post">
          @csrf
          <div class="row g-4">
            <div class="col-xl-4 custom-col">
              <div class="s-card company-card">
                <div class="company-cover">
                  <div class="company-building">
                    @if($details->profile_image)
                      <img src="{{asset('uploads/user_images/')}}/{{$details->profile_image}}" style="border-radius: 50%; width: 120px;">
                    @else
                      <i class="fa-solid fa-building"></i>
                    @endif
                  </div>
                  <!-- <div class="company-edit"><i class="fa-solid fa-pen"></i></div> -->
                </div>
                <div class="company-info">
                  <h3>{{$details->name}} <span class="status verified-s">Verified</span></h3>
                  <p>Building innovative solutions for a better tomorrow.</p>
                  <div class="company-details">
                    <div class="detail-row">
                      <span>Company Name</span>
                      <strong>{{$details->company_name}}</strong>
                    </div>
                    <div class="detail-row">
                      <span>User Name</span>
                      <strong>
                        @if(strtolower($details->title) != "other")
                            {{$details->title}} 
                        @endif
                        {{$details->first_name}} {{$details->middle_name}} {{$details->last_name}}
                      </strong>
                    </div>
                    <div class="detail-row">
                      <span>Role</span>
                      <strong>{{$details->role_name}}</strong>
                    </div>
                    <div class="detail-row">
                      <span>Employee Id</span>
                      <strong>{{$details->emp_id}}</strong>
                    </div>
                    <div class="detail-row">
                      <span>Email</span>
                      <strong>{{$details->email}}</strong>
                    </div>
                    <!-- <div class="detail-row">
                      <span>Employees</span>
                      <strong>50 - 100</strong>
                    </div>
                    <div class="detail-row">
                      <span>Website</span>
                      <a href="#">https://nextsolutions.com</a>
                    </div> -->
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xl-8 custom-col">
              <div class="s-card form-card">
                <h3>User Information</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6 custom-col">
                      <div class="form-field">
                        <label for="first_name">Company Name </label>
                        <div class="form-input">{{$details->company_name}}</div>
                      </div>
                    </div>
                    <div class="col-md-6 custom-col">
                      <div class="form-field">
                        <label for="role_name">Role </label>
                        <div class="form-input">{{$details->role_name}}</div>
                      </div>
                    </div>
                    <div class="col-md-6 custom-col">
                      <div class="form-field">
                        <label for="emp_id">Employee Id </label>
                        <div class="form-input">{{$details->emp_id}}</div>
                      </div>
                    </div>
                    <div class="col-md-6 custom-col">
                      <div class="form-field">
                        <label for="machine_id">Machine Id </label>
                        <div class="form-input">{{$details->machine_id}}</div>
                      </div>
                    </div>
                    <div class="col-md-6 custom-col">
                      <div class="form-field">
                        <label for="email">Email</label>
                        <div class="form-input">{{$details->email}}</div>
                      </div>
                    </div>
                    <div class="col-md-6 custom-col">
                      <div class="form-field">
                        <label for="skype_id">Teams Id</label>
                        <div class="form-input">{{$details->skype_id}}</div>
                      </div>
                    </div>
                    <div class="col-md-6 custom-col">
                      <div class="form-field">
                        <label for="work_sector_name">Business Verticals</label>
                        <div class="form-input">{{$details->work_sector_name}}</div>
                      </div>
                    </div>
                    <div class="col-md-6 custom-col">
                      <div class="form-field">
                        <label for="work_sector_name">User Type</label>
                        <div class="form-input">{{$details->user_type_name}}</div>
                      </div>
                    </div>
                    <div class="col-md-6 custom-col">
                      <div class="form-field">
                        <label for="join_date">Join Date</label>
                        <div class="form-input">&nbsp;{{date('dS M, Y', strtotime($details->join_date))}}</div>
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
              <a href="{{route('user.terms_and_condition')}}" class="btn btn-primary">Next <i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </div>
          <div class="mb-5">&nbsp;</div>
        </form>
    </section>

@endsection


@section('js_after')
    <script type="text/javascript">
        function clickIdentification() {
            $('#date_of_incorporation').datepicker({
                autoclose: true,
                format: "yyyy-mm-dd"
            });
        }
        function openAndHideCurrentAddress(checkbox){
            console.log(checkbox);
            if(checkbox.checked == true){
                document.getElementById('current_address_div').style.display = 'none';
            }else{
                document.getElementById('current_address_div').style.display = 'flex';
           }
        }
    </script>
@endsection