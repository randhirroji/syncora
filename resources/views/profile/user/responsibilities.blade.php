@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    
    <section class="page-header">
        <div>
          <h2>Profile</h2>
          <p>Manage responsibilities.</p>
          <div class="breadcrumb">Dashboard / Profile / Responsibilities</div>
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
                <h3>Responsibilities</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <table class="table  table-bordered">
                        <tbody>
                            <tr>
                                <td style="width:30%;">Designation</td>
                                <td style="width:70%;">{{$user_role->name}}</td>
                            </tr>
                            <tr>
                                <td style="width:30%;">Incorporation Date</td>
                                <td style="width:70%;">{{$user_details->incorporation_date}}</td>
                            </tr>
                            <tr>
                                <td>Role Definition</td>
                                <td>{!!$user_role->description!!}</td>
                            </tr>

                            @foreach($user_role_user_role_type as $value)
                                <tr>
                                    <td>{{$value->user_role_type_name}}</td>
                                    <td>
                                        @foreach($value->responsibility as $val)
                                            <div style="margin-bottom: 20px;">
                                                <div style="font-size: 20px;font-weight: 500;">
                                                    {{$val->name}}
                                                </div>
                                                <div>
                                                    {!!$val->description!!}
                                                </div>
                                                <div>
                                                    Percentage : {{$val->percentage}}
                                                </div>
                                            </div>
                                        @endforeach
                                    </td>
                                </tr>
                            @endforeach
                            <tr>
                                <td>Time Breakup Planning</td>
                                <td>
                                    @foreach($user_role_user_role_type as $value)
                                        @foreach($value->responsibility as $val)
                                            <div style="margin-bottom: 20px;">
                                                {{$val->name}} - {{$val->percentage}} %
                                            </div>
                                        @endforeach
                                    @endforeach
                                </td>
                            </tr>
                            <tr>
                                <td>Measurement Metrics</td>
                                <td>
                                    @foreach($user_role_metric as $value)
                                        <div style="margin-bottom: 20px;">
                                            {{$value->name}} - {{$value->value}} %
                                        </div>
                                    @endforeach
                                </td>
                            </tr>
                        </tbody>
                    </table>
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
                <a href="{{route('user.terms_and_condition')}}" class="btn">Back</a>
                @if($user_role_accept)
                    <a href="{{route('user.role')}}" class="btn btn-primary">Next <i class="fa-solid fa-arrow-right"></i></a>
                @else
                    <a href="{{route('user.role.accept',['user_role_id'=>$user_details->role_id])}}" class="btn btn-primary">Accept <i class="fa-solid fa-arrow-right"></i></a>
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