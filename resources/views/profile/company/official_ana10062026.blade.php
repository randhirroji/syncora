@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4 align-items-center">
            <h1 class="page-header mb-0">Company Profile</h1>
        </div>
        <div class="row gx-5">
            <div class="col-lg-12">
                @include('profile.company.common')
                <div class="">
                    <form action="{{route('profile_company.update_oficial')}}" method="post">
                        @csrf
                        <div class="row mt-4">
                            <div class="col-sm-6">
                                <label class="form-label" for="first_name">Company Name</label>
                                <div class="form-control">
                                    &nbsp;{{$details->name}}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="valid_till">Valid Till</label>
                                <div class="form-control">
                                    &nbsp;{{$details->valid_till}}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="email">Email</label>
                                <div class="form-control">
                                    &nbsp;{{$details->email}}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="alt_email">Alternative Email</label>
                                <div class="form-control">
                                    &nbsp;{{$details->alt_email}}
                                </div>
                            </div>
                            
                            <div class="col-sm-2">
                                <label class="form-label" for="country_phonecode">Country</label>
                                <div class="form-control">
                                    &nbsp;+ {{$details->country_phonecode}}
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label" for="contact">Contact Number</label>
                                <div class="form-control">
                                    &nbsp;{{$details->contact}}
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <label class="form-label" for="alt_country_phonecode">Country</label>
                                <div class="form-control">
                                    &nbsp;

                                    @if($details->alt_country_phonecode)
                                        + {{$details->alt_country_phonecode}}
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label" for="alt_contact">Alternative Contact Number</label>
                                <div class="form-control">
                                    &nbsp;{{$details->alt_contact}}
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <label class="form-label" for="person_title">Contact Person Title</label>
                                <div class="form-control">
                                    &nbsp;{{$details->person_title}}
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <label class="form-label" for="person_first_name">Contact Person First Name</label>
                                <div class="form-control">
                                    &nbsp;{{$details->person_first_name}}
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <label class="form-label" for="person_middle_name">Contact Person Middle Name</label>
                                <div class="form-control">
                                    &nbsp;{{$details->person_middle_name}}
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <label class="form-label" for="person_last_name">Contact Person Last Name</label>
                                <div class="form-control">
                                    &nbsp;{{$details->person_last_name}}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="person_role">Contact Person Role</label>
                                <div class="form-control">
                                    &nbsp;{{$details->role_name}}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="alt_contact">Created Date</label>
                                <div class="form-control">
                                    &nbsp;{{date('dS M, Y', strtotime($details->created_at))}}
                                </div>
                            </div>

                            
                            <div class="col-lg-12 mt-5 mb-5">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <!-- <a href="{{route('company.official')}}" class="btn btn-primary">Back</a> -->
                                    </div>
                                    <div class="col-sm-6" style="text-align: right;">
                                        <a href="{{route('company.identification')}}" class="btn btn-primary">Next</a>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-5">
                                &nbsp;
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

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