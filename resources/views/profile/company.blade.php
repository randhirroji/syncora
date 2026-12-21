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
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true">Official</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false" onclick="clickIdentification();">Identification</button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Verification</button>
                  </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                  <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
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
                                <label class="form-label" for="person_role">Create Person Role</label>
                                <div class="form-control">
                                    &nbsp;{{$details->person_role}}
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
                            <div class="col-sm-6">
                                <label class="form-label" for="contact">Contact Number</label>
                                <div class="form-control">
                                    &nbsp;{{$details->contact}}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="alt_contact">Alternative Contact Number</label>
                                <div class="form-control">
                                    &nbsp;{{$details->alt_contact}}
                                </div>
                            </div>

                            
                            <div class="col-lg-12 mt-5">
                                <!-- <button class="btn btn-primary" type="submit">Submit</button> -->
                            </div>
                            <div class="mb-5">
                                &nbsp;
                            </div>
                        </div>
                    </form>
                  </div>
                  <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                      
                    <form action="{{route('profile_company.update_identification')}}" method="post"  enctype="multipart/form-data">
                        @csrf
                        <div class="row mt-4">
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-8">
                                         <label class="form-label" for="profile_image">Business Logo</label>
                                         <input type="file" class="form-control" name="profile_image" id="profile_image" value="Logo">
                                    </div>
                                    <div class="col-sm-4 text-right">
                                        <img class="img-circle avatar" style="margin-top=20px;" src="<?php echo ($details->logo)?asset('').'uploads/company/'.$details->logo : asset('').'uploads/avatar1.png'; ?>" width="80" height="80">
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="date_of_incorporation">Date of Incorporation</label>
                                <input class="form-control" id="date_of_incorporation" type="text" name="date_of_incorporation" placeholder=""  value="{{$details->date_of_incorporation}}" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="business_type_id">Business Type</label>
                                <select class="form-control" id="business_type_id" name="business_type_id">
                                    <option>Select</option>
                                    @foreach($business_type as $value)
                                        <option value="{{$value->id}}" @if($details->business_type_id == $value->id) selected @endif>{{$value->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="facebook_link">Facebook Page</label>
                                <input class="form-control" id="facebook_link" type="text" name="facebook_link" placeholder=""  value="{{$details->facebook_link}}" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="linkedin_link">Linkedin Page</label>
                                <input class="form-control" id="linkedin_link" type="text" name="linkedin_link" placeholder=""  value="{{$details->linkedin_link}}" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="twitter_link">Twitter Page</label>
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
                                <label class="form-label" for="p_postal_address">Postal Address</label>
                                <input class="form-control" id="p_postal_address" type="text" name="p_postal_address" placeholder=""  value="{{$details->p_postal_address}}" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="p_city">City</label>
                                <input class="form-control" id="p_city" type="text" name="p_city" placeholder=""  value="{{$details->p_city}}" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="p_zip">Zipcode</label>
                                <input class="form-control" id="p_zip" type="text" name="p_zip" placeholder=""  value="{{$details->p_zip}}" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="p_nearest_landmark">Nearest Landmark</label>
                                <input class="form-control" id="p_nearest_landmark" type="text" name="p_nearest_landmark" placeholder=""  value="{{$details->p_nearest_landmark}}" />
                            </div>


                            <div class="clearfix"></div>
                            <div class="form-group col-sm-12 mt-3">
                               <input type="checkbox" name="same_as" id="same_as"  onchange="openAndHideCurrentAddress(this)"> <span for="same_as">Same as permanent address.</span>
                            </div>
                            <div class="row" id="current_address_div" style="">
                              <div class="clearfix"></div>
                              <div style="padding-bottom:10px;padding-top:10px; border-bottom:1px solid #ccc;border-top:1px solid #ccc;margin: 15px 0px;font-size: 20px;">
                               Current Addresss
                              </div>
                               <div class="clearfix"></div>
                               <div class="col-sm-6">
                                    <label class="form-label" for="c_postal_address">Postal Address</label>
                                    <input class="form-control" id="c_postal_address" type="text" name="c_postal_address" placeholder=""  value="{{$details->c_postal_address}}" />
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="c_city">City</label>
                                    <input class="form-control" id="c_city" type="text" name="c_city" placeholder=""  value="{{$details->c_city}}" />
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="c_zip">Zipcode</label>
                                    <input class="form-control" id="c_zip" type="text" name="c_zip" placeholder=""  value="{{$details->c_zip}}" />
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="c_nearest_landmark">Nearest Landmark</label>
                                    <input class="form-control" id="c_nearest_landmark" type="text" name="c_nearest_landmark" placeholder=""  value="{{$details->c_nearest_landmark}}" />
                                </div>
                           </div>

                            
                            <div class="col-lg-12 mt-5">
                                <button class="btn btn-primary" type="submit">Submit</button>
                            </div>
                            <div class="mb-5">
                                &nbsp;
                            </div>
                        </div>
                    </form>
                  </div>
                  <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                      
                    <form action="{{route('profile_company.update_verification')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row mt-4">
                            <div class="col-sm-6">
                                <label class="form-label" for="pan_card">Pan Card</label>
                                <input class="form-control" id="pan_card" type="text" name="pan_card" placeholder=""  value="{{$details->pan_card}}" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="gstin_no">GSTIN No</label>
                                <input class="form-control" id="gstin_no" type="text" name="gstin_no" placeholder=""  value="{{$details->gstin_no}}" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="licence_no">Licence No</label>
                                <input class="form-control" id="licence_no" type="text" name="licence_no" placeholder=""  value="{{$details->licence_no}}" />
                            </div>

                            
                            <div class="col-lg-12 mt-5">
                                <button class="btn btn-primary" type="submit">Submit</button>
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