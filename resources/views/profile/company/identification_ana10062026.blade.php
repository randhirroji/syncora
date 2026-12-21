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
                    <form action="{{route('profile_company.update_identification')}}" method="post"  enctype="multipart/form-data" onsubmit="return formValidationIdentification();">
                        @csrf
                        <div class="row mt-4">
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-8">
                                         <label class="form-label" for="logo">Business Logo</label>
                                         <input type="file" class="form-control" name="logo" id="logo" value="Logo">
                                    </div>
                                    <div class="col-sm-4 text-right">
                                        <img class="img-circle avatar" style="margin-top=20px;" src="<?php echo ($details->logo)?asset('').'uploads/company/'.$details->logo : asset('').'uploads/avatar1.png'; ?>" width="80" height="80">
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="date_of_incorporation">Date of Incorporation <span class="text-danger">*</span></label>
                                <input class="form-control" id="date_of_incorporation" type="text" name="date_of_incorporation" placeholder=""  value="{{$details->date_of_incorporation}}" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="business_type_id">Business Type <span class="text-danger">*</span></label>
                                <select class="form-control" id="business_type_id" name="business_type_id">
                                    <option>Select</option>
                                    @foreach($business_type as $value)
                                        <option value="{{$value->id}}" @if($details->business_type_id == $value->id) selected @endif>{{$value->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="facebook_link">Facebook Link</label>
                                <input class="form-control" id="facebook_link" type="text" name="facebook_link" placeholder=""  value="{{$details->facebook_link}}" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="linkedin_link">Linkedin Link</label>
                                <input class="form-control" id="linkedin_link" type="text" name="linkedin_link" placeholder=""  value="{{$details->linkedin_link}}" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="twitter_link">Twitter (X) Link</label>
                                <input class="form-control" id="twitter_link" type="text" name="twitter_link" placeholder=""  value="{{$details->twitter_link}}" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="website">Website Link</label>
                                <input class="form-control" id="website" type="text" name="website" placeholder=""  value="{{$details->website}}" />
                            </div>
                            <div class="clearfix"></div>
                            <div style="padding-bottom:10px;padding-top:10px; border-bottom:1px solid #ccc;border-top:1px solid #ccc;margin: 15px 0px;font-size: 20px;">
                             Permanent Addresss
                            </div>
                            <div class="clearfix"></div>

                            <div class="col-sm-6">
                                <label class="form-label" for="p_country">Country <span class="text-danger">*</span></label>
                                <select class="form-control" id="p_country" name="p_country" onchange="changeCountry();">
                                    <option value="">Select Country</option>
                                    @foreach($country_list as $value)
                                        <option value="{{$value->id}}" @if($details->p_country == $value->id) selected @endif>{{$value->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="p_state">State <span class="text-danger">*</span></label>
                                <select class="form-control" id="p_state" name="p_state" onchange="changeState();">
                                    <option value="">Select State</option>
                                    @foreach($state_list as $value)
                                        <option value="{{$value->id}}" @if($details->p_state == $value->id) selected @endif>{{$value->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="p_city">City <span class="text-danger">*</span></label>
                                <select class="form-control" id="p_city" name="p_city">
                                    <option value="">Select City</option>
                                    @foreach($city_list as $value)
                                        <option value="{{$value->id}}" @if($details->p_city == $value->id) selected @endif>{{$value->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="p_postal_address">Postal Address <span class="text-danger">*</span></label>
                                <input class="form-control" id="p_postal_address" type="text" name="p_postal_address" placeholder=""  value="{{$details->p_postal_address}}" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="p_zip">Zipcode <span class="text-danger">*</span></label>
                                <input class="form-control" id="p_zip" type="text" name="p_zip" placeholder=""  value="{{$details->p_zip}}" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="p_nearest_landmark">Nearest Landmark </label>
                                <input class="form-control" id="p_nearest_landmark" type="text" name="p_nearest_landmark" placeholder=""  value="{{$details->p_nearest_landmark}}" />
                            </div>


                            <div class="clearfix"></div>
                            
                            <div class="row">
                              <div class="clearfix"></div>
                              <div style="padding-bottom:10px;padding-top:10px; border-bottom:1px solid #ccc;border-top:1px solid #ccc;margin: 15px 0px;font-size: 20px;">
                               Current Addresss
                              </div>
                                <div class="form-group col-sm-12 mb-3">
                                   <input type="checkbox" name="same_as" id="same_as"  onchange="openAndHideCurrentAddress(this)" @if($details->same_as == 1) checked @endif> <span for="same_as">Same as permanent address.</span>
                                </div>
                               <div class="clearfix"></div>
                                <div class="row" id="current_address_div"  style="@if($details->same_as == 1) display:none; @endif">
                                    
                                    <div class="col-sm-6">
                                        <label class="form-label" for="c_country">Country <span class="text-danger">*</span></label>
                                        <select class="form-control" id="c_country" name="c_country" onchange="changeCurrentCountry();">
                                            <option value="">Select Country</option>
                                            @foreach($country_list as $value)
                                                <option value="{{$value->id}}" @if($details->c_country == $value->id) selected @endif>{{$value->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label" for="c_state">State <span class="text-danger">*</span></label>
                                        <select class="form-control" id="c_state" name="c_state" onchange="changeCurrentState();">
                                            <option value="">Select State</option>
                                            @foreach($c_state_list as $value)
                                                <option value="{{$value->id}}" @if($details->c_state == $value->id) selected @endif>{{$value->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label" for="c_city">City <span class="text-danger">*</span></label>
                                        <select class="form-control" id="c_city" name="c_city">
                                            <option value="">Select City</option>
                                            @foreach($c_city_list as $value)
                                                <option value="{{$value->id}}" @if($details->c_city == $value->id) selected @endif>{{$value->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label" for="c_postal_address">Postal Address  <span class="text-danger">*</span></label>
                                        <input class="form-control" id="c_postal_address" type="text" name="c_postal_address" placeholder=""  value="{{$details->c_postal_address}}" />
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label" for="c_zip">Zipcode  <span class="text-danger">*</span></label>
                                        <input class="form-control" id="c_zip" type="text" name="c_zip" placeholder=""  value="{{$details->c_zip}}" />
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label" for="c_nearest_landmark">Nearest Landmark </label>
                                        <input class="form-control" id="c_nearest_landmark" type="text" name="c_nearest_landmark" placeholder=""  value="{{$details->c_nearest_landmark}}" />
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-lg-12 mt-5 mb-5">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <a href="{{route('company.official')}}" class="btn btn-primary">Back</a>
                                    </div>
                                    <div class="col-sm-6" style="text-align: right;">
                                        <button type="submit" class="btn btn-primary">Next</button>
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

        $('#date_of_incorporation').datepicker({
            autoclose: true,
            endDate: new Date(),
            format: "yyyy-mm-dd"
        });

        function changeCountry(){
            var data = {};
            data.country_id = document.getElementById('p_country').value;

            $.get("{{route('common.state')}}", data)
              .done(function( response ) {
                // console.log(response);
                response = JSON.parse(response);
                
                var role_modal_body = `<option value="">Select State</option>`;
                response.result.forEach(function(val){
                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+val.name+`
                  </option>`
                });
                document.getElementById('p_state').innerHTML = role_modal_body;
              });
        }

        function changeState(){

            var data = {};
            data.state_id = document.getElementById('p_state').value;

            $.get("{{route('common.city')}}", data)
              .done(function( response ) {
                // console.log(response);
                response = JSON.parse(response);
                
                var role_modal_body = `<option value="">Select City</option>`;
                response.result.forEach(function(val){
                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+val.name+`
                  </option>`
                });
                document.getElementById('p_city').innerHTML = role_modal_body;
              });
        }

        function changeCurrentCountry(){
            var data = {};
            data.country_id = document.getElementById('c_country').value;

            $.get("{{route('common.state')}}", data)
              .done(function( response ) {
                // console.log(response);
                response = JSON.parse(response);
                
                var role_modal_body = `<option value="">Select State</option>`;
                response.result.forEach(function(val){
                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+val.name+`
                  </option>`
                });
                document.getElementById('c_state').innerHTML = role_modal_body;
              });
        }

        function changeCurrentState(){

            var data = {};
            data.state_id = document.getElementById('c_state').value;

            $.get("{{route('common.city')}}", data)
              .done(function( response ) {
                // console.log(response);
                response = JSON.parse(response);
                
                var role_modal_body = `<option value="">Select City</option>`;
                response.result.forEach(function(val){
                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+val.name+`
                  </option>`
                });
                document.getElementById('c_city').innerHTML = role_modal_body;
              });
        }

        function formValidationIdentification() {
            isReturn = true;
            var date_of_incorporation = document.getElementById('date_of_incorporation').value;
            var business_type_id = document.getElementById('business_type_id').value;
            var p_country = document.getElementById('p_country').value;
            var p_state = document.getElementById('p_state').value;
            var p_postal_address = document.getElementById('p_postal_address').value;
            var p_city = document.getElementById('p_city').value;
            var p_zip = document.getElementById('p_zip').value;
            var p_nearest_landmark = document.getElementById('p_nearest_landmark').value;
            var c_country = document.getElementById('c_country').value;
            var c_state = document.getElementById('c_state').value;
            var c_postal_address = document.getElementById('c_postal_address').value;
            var c_city = document.getElementById('c_city').value;
            var c_zip = document.getElementById('c_zip').value;
            var c_nearest_landmark = document.getElementById('c_nearest_landmark').value;

            if(date_of_incorporation){
                document.getElementById('date_of_incorporation').classList.remove('dangerBoader');
            }else{
                document.getElementById('date_of_incorporation').classList.add('dangerBoader');
                isReturn = false;
            }

            if(business_type_id){
                document.getElementById('business_type_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('business_type_id').classList.add('dangerBoader');
                isReturn = false;
            }

            if(p_country){
                document.getElementById('p_country').classList.remove('dangerBoader');
            }else{
                document.getElementById('p_country').classList.add('dangerBoader');
                isReturn = false;
            }

            if(p_state){
                document.getElementById('p_state').classList.remove('dangerBoader');
            }else{
                document.getElementById('p_state').classList.add('dangerBoader');
                isReturn = false;
            }

            if(p_city){
                document.getElementById('p_city').classList.remove('dangerBoader');
            }else{
                document.getElementById('p_city').classList.add('dangerBoader');
                isReturn = false;
            }

            if(p_postal_address){
                document.getElementById('p_postal_address').classList.remove('dangerBoader');
            }else{
                document.getElementById('p_postal_address').classList.add('dangerBoader');
                isReturn = false;
            }

            if(p_zip){
                document.getElementById('p_zip').classList.remove('dangerBoader');
            }else{
                document.getElementById('p_zip').classList.add('dangerBoader');
                isReturn = false;
            }

            // if(p_nearest_landmark){
            //     document.getElementById('p_nearest_landmark').classList.remove('dangerBoader');
            // }else{
            //     document.getElementById('p_nearest_landmark').classList.add('dangerBoader');
            //     isReturn = false;
            // }

            if (!document.getElementById('same_as').checked) {

                if(c_country){
                    document.getElementById('c_country').classList.remove('dangerBoader');
                }else{
                    document.getElementById('c_country').classList.add('dangerBoader');
                    isReturn = false;
                }

                if(c_state){
                    document.getElementById('c_state').classList.remove('dangerBoader');
                }else{
                    document.getElementById('c_state').classList.add('dangerBoader');
                    isReturn = false;
                }

                if(c_city){
                    document.getElementById('c_city').classList.remove('dangerBoader');
                }else{
                    document.getElementById('c_city').classList.add('dangerBoader');
                    isReturn = false;
                }

                if(c_postal_address){
                    document.getElementById('c_postal_address').classList.remove('dangerBoader');
                }else{
                    document.getElementById('c_postal_address').classList.add('dangerBoader');
                    isReturn = false;
                }

                if(c_zip){
                    document.getElementById('c_zip').classList.remove('dangerBoader');
                }else{
                    document.getElementById('c_zip').classList.add('dangerBoader');
                    isReturn = false;
                }

                // if(c_nearest_landmark){
                //     document.getElementById('c_nearest_landmark').classList.remove('dangerBoader');
                // }else{
                //     document.getElementById('c_nearest_landmark').classList.add('dangerBoader');
                //     isReturn = false;
                // }

            }

            return isReturn;
        }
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