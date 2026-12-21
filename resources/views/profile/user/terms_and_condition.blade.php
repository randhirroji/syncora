@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    
    <section class="page-header">
        <div>
          <h2>Profile</h2>
          <p>Manage terms and condition.</p>
          <div class="breadcrumb">Dashboard / Profile / Terms And Condition</div>
        </div>
        <div class="page-actions">
          <!-- <button class="btn"><i class="fa-regular fa-eye"></i> Company Preview</button> -->
        </div>
    </section>
    
    @include('profile.user.common')
    
    <section class="company-profile-content">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Terms And Condition</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-sm-12">
                        <h3>{{$team_and_condition->title}}</h3>
                    </div>
                    <div class="col-sm-12 mt-4">
                        {!!$team_and_condition->description!!}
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
                <a href="{{route('user.official')}}" class="btn">Back</a>
                @if($team_and_condition_accept)
                    <a href="{{route('user.responsibilities')}}" class="btn btn-primary">Next <i class="fa-solid fa-arrow-right"></i></a>
                @else
                    <a href="{{route('user.terms_and_condition.accept',['team_and_condition_id'=>$team_and_condition->id])}}" class="btn btn-primary">Accept <i class="fa-solid fa-arrow-right"></i></a>
                @endif
            </div>
          </div>
          <div class="mb-5">&nbsp;</div>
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