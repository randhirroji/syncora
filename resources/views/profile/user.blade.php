@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4 align-items-center">
            <h1 class="page-header mb-0">Profile</h1>
        </div>
        <div class="row">
          <?php if(isset($tempUser)){
            if($tempUser->status){ ?>
              <div class="alert alert-danger" role="alert">
                <p >Admin is reject your request.</p>
                <p>Comment : <?php echo $tempUser->comment; ?></p>
              </div>
            <?php }else{ ?>
              <div class="alert alert-danger" role="alert">
                Please Wait admin Will verify your account.
              </div>
            <?php }?>

           <?php }?>
        </div>
        <div class="row gx-5">
            <div class="col-lg-12">
                @include('profile.user.common')
                <div class="tab-content" id="myTabContent">
                  <div class="tab-pane fade show active" id="official" role="tabpanel" aria-labelledby="official-tab">
                    <form action="{{route('profile.update_official')}}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-sm-6">
                                <label class="form-label" for="first_name">Company Name</label>
                                <div class="form-control">
                                    &nbsp;{{$details->company_name}}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="valid_till">Role</label>
                                <div class="form-control">
                                    &nbsp;{{$details->role_name}}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="person_name">Employee Id</label>
                                <div class="form-control">
                                    &nbsp;{{$details->emp_id}}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="person_role">Machine Id</label>
                                <div class="form-control">
                                    &nbsp;{{$details->machine_id}}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="email">Email</label>
                                <div class="form-control">
                                    &nbsp;{{$details->email}}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="skype_id">Skype Id</label>
                                <div class="form-control">
                                    &nbsp;{{$details->skype_id}}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="contact">Work Sector</label>
                                <div class="form-control">
                                    &nbsp;{{$details->work_sector_name}}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="alt_contact">Join Date</label>
                                <div class="form-control">
                                    &nbsp;{{$details->join_date}}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="alt_contact">Created Date</label>
                                <div class="form-control">
                                    &nbsp;{{$details->created_at}}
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
                  <div class="tab-pane fade" id="personal" role="tabpanel" aria-labelledby="personal-tab">
                      
                    <form action="{{route('profile.update_personal')}}" method="post"  enctype="multipart/form-data" onsubmit="return formValidationPersonal();">
                        @csrf
                        <div class="row">
                            <div class="col-sm-3">
                                <label class="form-label" for="title">Title</label>
                                <input class="form-control" id="title" type="text" name="title" placeholder=""  value="{{$details->title}}" readonly />
                            </div>
                            <div class="col-sm-3">
                                <label class="form-label" for="first_name">First Name</label>
                                <input class="form-control" id="first_name" type="text" name="first_name" placeholder=""  value="{{$details->first_name}}" readonly />
                            </div>
                            <div class="col-sm-3">
                                <label class="form-label" for="middle_name">Middle Name</label>
                                <input class="form-control" id="middle_name" type="text" name="middle_name" placeholder=""  value="{{$details->middle_name}}" readonly />
                            </div>
                            <div class="col-sm-3">
                                <label class="form-label" for="last_name">Last Name</label>
                                <input class="form-control" id="last_name" type="text" name="last_name" placeholder=""  value="{{$details->last_name}}" readonly />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="dob">Birthday <span class="text-danger">*</span></label>
                                <input class="form-control" id="dob" type="text" name="dob" placeholder=""  value="{{$details->dob}}" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="email_personal">Email (Personal) <span class="text-danger">*</span></label>
                                <input class="form-control" id="email_personal" type="text" name="email_personal" placeholder=""  value="{{$details->email_personal}}" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="contact_no">Contact No <span class="text-danger">*</span></label>
                                <input class="form-control" id="contact_no" type="text" name="contact_no" placeholder=""  value="{{$details->contact_no}}" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="whats_app">Whatsapp <span class="text-danger">*</span></label>
                                <input class="form-control" id="whats_app" type="text" name="whats_app" placeholder=""  value="{{$details->whats_app}}" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="linkedin">Linkedin</label>
                                <input class="form-control" id="linkedin" type="text" name="linkedin" placeholder=""  value="{{$details->linkedin}}" />
                            </div>
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-8">
                                         <label class="form-label" for="profile_image">Profile Image</label>
                                         <input type="file" class="form-control" name="profile_image" id="profile_image" value="Logo">
                                    </div>
                                    <div class="col-sm-4 text-right">
                                        <img class="img-circle avatar" style="margin-top=20px;" src="<?php echo ($details->profile_image)?asset('').'/uploads/user_images/'.$details->profile_image : asset('').'image/avatar1.png'; ?>" width="80" height="80">
                                    </div>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                            <div style="padding-bottom:10px;padding-top:10px; border-bottom:1px solid #ccc;border-top:1px solid #ccc;margin: 15px 0px;font-size: 20px;">
                             Permanent Addresss
                            </div>
                            <div class="clearfix"></div>

                            <div class="col-sm-6">
                                <label class="form-label" for="p_country">Country</label>
                                <select class="form-control" id="p_country" name="p_country" onchange="changeCountry();">
                                    <option value="">Select Country</option>
                                    @foreach($country_list as $value)
                                        <option value="{{$value->id}}" @if($details->p_country == $value->id) selected @endif>{{$value->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="p_state">State</label>
                                <select class="form-control" id="p_state" name="p_state" onchange="changeState();">
                                    <option value="">Select State</option>
                                    @foreach($state_list as $value)
                                        <option value="{{$value->id}}" @if($details->p_state == $value->id) selected @endif>{{$value->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="p_city">City</label>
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
                                <label class="form-label" for="p_nearest_landmark">Nearest Landmark <span class="text-danger">*</span></label>
                                <input class="form-control" id="p_nearest_landmark" type="text" name="p_nearest_landmark" placeholder=""  value="{{$details->p_nearest_landmark}}" />
                            </div>


                            <div class="clearfix"></div>
                            <div class="form-group col-sm-12 mt-3">
                               <input type="checkbox" name="same_as" id="same_as"  onchange="openAndHideCurrentAddress(this)" @if($details->same_as == 1) checked @endif> <span for="same_as">Same as permanent address.</span>
                            </div>
                            <div class="row" id="current_address_div" style="@if($details->same_as == 1) display:none; @endif">
                              <div class="clearfix"></div>
                              <div style="padding-bottom:10px;padding-top:10px; border-bottom:1px solid #ccc;border-top:1px solid #ccc;margin: 15px 0px;font-size: 20px;">
                               Current Addresss
                              </div>
                               <div class="clearfix"></div>

                                <div class="col-sm-6">
                                    <label class="form-label" for="c_country">Country</label>
                                    <select class="form-control" id="c_country" name="c_country" onchange="changeCurrentCountry();">
                                        <option value="">Select Country</option>
                                        @foreach($country_list as $value)
                                            <option value="{{$value->id}}" @if($details->c_country == $value->id) selected @endif>{{$value->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="c_state">State</label>
                                    <select class="form-control" id="c_state" name="c_state" onchange="changeCurrentState();">
                                        <option value="">Select State</option>
                                        @foreach($c_state_list as $value)
                                            <option value="{{$value->id}}" @if($details->c_state == $value->id) selected @endif>{{$value->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="c_city">City</label>
                                    <select class="form-control" id="c_city" name="c_city">
                                        <option value="">Select City</option>
                                        @foreach($c_city_list as $value)
                                            <option value="{{$value->id}}" @if($details->c_city == $value->id) selected @endif>{{$value->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                               <div class="col-sm-6">
                                    <label class="form-label" for="c_postal_address">Postal Address </label>
                                    <input class="form-control" id="c_postal_address" type="text" name="c_postal_address" placeholder=""  value="{{$details->c_postal_address}}" />
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="c_zip">Zipcode </label>
                                    <input class="form-control" id="c_zip" type="text" name="c_zip" placeholder=""  value="{{$details->c_zip}}" />
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="c_nearest_landmark">Nearest Landmark </label>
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
                  <div class="tab-pane fade" id="verification" role="tabpanel" aria-labelledby="verification-tab">
                      
                    <form action="{{route('profile.update_verification')}}" method="post" enctype="multipart/form-data" onsubmit="return formValidationVerification();">
                        @csrf
                        <div class="row">
                            <div class="col-sm-6">
                                <label class="form-label" for="adhar_card">Adhar Card <span class="text-danger">*</span></label>
                                <input class="form-control" id="adhar_card" type="text" name="adhar_card" placeholder=""  value="{{$details->adhar_card}}" />
                            </div>
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-8">
                                         <label class="form-label" for="adhar_card_file">Adhar Card Image <span class="text-danger">*</span></label>
                                         <input class="form-control" id="adhar_card_file" type="file" name="adhar_card_file" placeholder=""  value="" />
                                    </div>
                                    <div class="col-sm-4 text-right" style="padding-top: 28px;">
                                        @if($details->adhar_card_file)
                                            <a href="{{asset('')}}user_assets/{{$details->adhar_card_file}}" target="_blank">Download Adhar Card</a>
                                        @else
                                            <button>Not Uploaded</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="voter_card">Voter Card <span class="text-danger">*</span></label>
                                <input class="form-control" id="voter_card" type="text" name="voter_card" placeholder=""  value="{{$details->voter_card}}" />
                            </div>
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-8">
                                         <label class="form-label" for="voter_card_file">Voter Card Image <span class="text-danger">*</span></label>
                                         <input class="form-control" id="voter_card_file" type="file" name="voter_card_file" placeholder=""  value="" />
                                    </div>
                                    <div class="col-sm-4 text-right" style="padding-top: 28px;">
                                        @if($details->voter_card_file)
                                            <a href="{{asset('')}}user_assets/{{$details->voter_card_file}}" target="_blank">Download Voter Card</a>
                                        @else
                                            <button>Not Uploaded</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="pan_card">Pan Card <span class="text-danger">*</span></label>
                                <input class="form-control" id="pan_card" type="text" name="pan_card" placeholder=""  value="{{$details->pan_card}}" />
                            </div>
                            <div class="col-sm-6">
                                
                                <div class="row">
                                    <div class="col-sm-8">
                                         <label class="form-label" for="pan_card_file">Pan Card Image</label>
                                         <input class="form-control" id="pan_card_file" type="file" name="pan_card_file" placeholder=""  value="" />
                                    </div>
                                    <div class="col-sm-4 text-right" style="padding-top: 28px;">
                                        @if($details->pan_card_file)
                                            <a href="{{asset('')}}user_assets/{{$details->pan_card_file}}" target="_blank">Download Pan Card</a>
                                        @else
                                            <button>Not Uploaded</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="blood_group_report">Blood Group Report <span class="text-danger">*</span></label>
                                <input class="form-control" id="blood_group_report" type="text" name="blood_group_report" placeholder=""  value="{{$details->blood_group_report}}" />
                            </div>
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-8">
                                         <label class="form-label" for="blood_group_report_file">Blood Group Report</label>
                                         <input class="form-control" id="blood_group_report_file" type="file" name="blood_group_report_file" placeholder=""  value="" />
                                    </div>
                                    <div class="col-sm-4 text-right" style="padding-top: 28px;">
                                        @if($details->blood_group_report_file)
                                            <a href="{{asset('')}}user_assets/{{$details->blood_group_report_file}}" target="_blank">Download Blood Group</a>
                                        @else
                                            <button>Not Uploaded</button>
                                        @endif
                                    </div>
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
                  <div class="tab-pane fade" id="bank" role="tabpanel" aria-labelledby="bank-tab">
                      
                    <div class="row" style="margin-top: 30px;">
                        <div class="col-sm-12 text-right">
                            <a href="javascript:void(0);" onclick="openAddModel();" style="display: flex;font-size: 20px;text-decoration: none !important;justify-content: right;">
                                <i class="material-icons">add</i> 
                                Add
                            </a>
                        </div>
                        <table id="datatablesSimple">
                            <thead>
                                <tr>
                                    <th>Bank Name</th>
                                    <th>Account Type</th>
                                    <th>Account Holding Type</th>
                                    <th>Account Name</th>
                                    <th>Account Number</th>
                                    <th>IFSC Code</th>
                                    <th>MMID (optional)</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($account_list)>0)
                                    @foreach ($account_list as $key=>$row)
                                        <tr>
                                            <td>{{$row->bank_name}}</td>
                                            <td>{{$row->account_type}}</td>
                                            <td>{{$row->account_holder_type}}</td>
                                            <td>{{$row->account_name}}</td>
                                            <td>{{$row->account_number}}</td>
                                            <td>{{$row->ifsc_code}}</td>
                                            <td>{{$row->mmid}}</td>
                                            <td>
                                                <a href="{{route('profile.change_status_bank',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                                    @if($row->status == 1)
                                                        <span class="btn btn-success btn-sm">Active</span>
                                                    @else
                                                        <span class="btn btn-danger btn-sm">Inactive</span>
                                                    @endif
                                                </a>
                                            </td>
                                            <td>
                                                <a  href="javascript:void(0);" onclick='openEditModel(<?php echo json_encode($row); ?>);' class="btn btn-primary btn-sm mr-1"><i class="material-icons">edit</i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="technology" role="tabpanel" aria-labelledby="technology-tab">
                      
                    <div class="row" style="margin-top: 30px;">
                        <div class="col-sm-12 text-right">
                            <a href="javascript:void(0);" onclick="openAddTechnologyModel();" style="display: flex;font-size: 20px;text-decoration: none !important;justify-content: right;">
                                <i class="material-icons">add</i> 
                                Add
                            </a>
                        </div>
                        <table id="datatablesTechnology">
                            <thead>
                                <tr>
                                    <th>Technology</th>
                                    <th>Rate</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($technology_list)>0)
                                    @foreach ($technology_list as $key=>$row)
                                        <tr>
                                            <td>{{$row->name}}</td>
                                            <td>{{$row->rate}}</td>
                                            <td>
                                                <a href="{{route('profile.change_status_technology',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                                    @if($row->status == 1)
                                                        <span class="btn btn-success btn-sm">Active</span>
                                                    @else
                                                        <span class="btn btn-danger btn-sm">Inactive</span>
                                                    @endif
                                                </a>
                                            </td>
                                            <td>
                                                <a  href="javascript:void(0);" onclick='openEditTechnologyModel(<?php echo json_encode($row); ?>);' class="btn btn-primary btn-sm mr-1"><i class="material-icons">edit</i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                  </div>
                  <div class="tab-pane fade" id="location" role="tabpanel" aria-labelledby="location-tab">
                      
                    <div class="row" style="margin-top: 30px;">
                        <div class="col-sm-12 text-right">
                            
                        </div>
                        <table id="datatablesLocation">
                            <thead>
                                <tr>
                                    <th>Location Name</th>
                                    <th>Latitude</th>
                                    <th>Longitude</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($location_list)>0)
                                    @foreach ($location_list as $key=>$row)
                                        <tr>
                                            <td>{{$row->location_name}}</td>
                                            <td>{{$row->latitude}}</td>
                                            <td>{{$row->longitude}}</td>
                                            <td>
                                                <a  href="javascript:void(0);" onclick='openEditLocationModel(<?php echo json_encode($row); ?>);' class="btn btn-primary btn-sm mr-1"><i class="material-icons">edit</i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                  </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="openModal" role="dialog">
      <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
            <h4 class="modal-title" style="font-size: 20px; color:#fff;">Add Bank</h4>
          </div>
          <form method="post" action="{{route('profile.update_bank')}}" onsubmit="return formValidationBank();">
            @csrf
            <div class="modal-body">
                <input type="hidden" name="id" id="id">
                <div class="form-group">
                  <label for="bank_name">Bank Name  <span class="text-danger">*</span></label>
                  <input class="form-control" id="bank_name" type="text" name="bank_name" />
                </div>
                <div class="form-group">
                  <label for="account_type">Account Type  <span class="text-danger">*</span></label>
                  <select class="form-control" id="account_type" name="account_type" >
                        <option value="Savings">Savings</option>
                        <option value="Current">Current</option>
                        <!-- <option value="CC">CC</option> -->
                  </select>
                </div>
                <div class="form-group">
                  <label for="account_holder_type">Account Holding Type  <span class="text-danger">*</span></label>
                  <select class="form-control" id="account_holder_type" name="account_holder_type" >
                        <option value="Salary">Salary</option>
                        <option value="Personal">Personal</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="account_name">Account Holder Name  <span class="text-danger">*</span></label>
                  <input class="form-control" id="account_name" type="text" name="account_name" />
                </div>
                <div class="form-group">
                  <label for="account_number">Account Number   <span class="text-danger">*</span></label>
                  <input class="form-control" id="account_number" type="text" name="account_number" />
                </div>
                <div class="form-group">
                  <label for="ifsc_code">IFSC Code  <span class="text-danger">*</span></label>
                  <input class="form-control" id="ifsc_code" type="text" name="ifsc_code" />
                </div>
                <div class="form-group">
                  <label for="mmid">MMID Code</label>
                  <input class="form-control" id="mmid" type="text" name="mmid"/>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-info">
                Save
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade" id="openTechnologyModal" role="dialog">
      <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
            <h4 class="modal-title" style="font-size: 20px; color:#fff;">Add Technology</h4>
          </div>
          <form method="post" action="{{route('profile.update_technology')}}" onsubmit="return formValidationTechnology();">
            @csrf
            <div class="modal-body">
                <input type="hidden" name="technology_id" id="technology_id">
                <div class="form-group">
                  <label for="technology_name">Technology Name  <span class="text-danger">*</span></label>
                  <input class="form-control" id="technology_name" type="text" name="technology_name" />
                </div>
                <div class="form-group">
                  <label for="technology_rate">Rate  <span class="text-danger">*</span></label>
                  <select class="form-control" id="technology_rate" name="technology_rate" >
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                        <option value="7">7</option>
                        <option value="8">8</option>
                        <option value="9">9</option>
                        <option value="10">10</option>
                  </select>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-info">
                Save
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade" id="openLocationModal" role="dialog">
      <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
            <h4 class="modal-title" style="font-size: 20px; color:#fff;">Change Location</h4>
          </div>
          <form method="post" action="{{route('profile.update_location')}}" onsubmit="return formValidationLocation();">
            @csrf
            <div class="modal-body">
                <input type="hidden" name="location_id" id="location_id">
                <div class="form-group">
                  <label for="location_name">Location Name  <span class="text-danger">*</span></label>
                  <input class="form-control" id="location_name" type="text" name="location_name" />
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-info">
                Save
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

@endsection


@section('js_after')

    <script type="text/javascript">
        
        $('#dob').datepicker({
            autoclose: true,
            format: "yyyy-mm-dd"
        });
    </script>
    <script type="text/javascript">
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

        function formValidationLocation(){
            isReturn = true;
            var location_name = document.getElementById('location_name').value;

            if(location_name){
                document.getElementById('location_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('location_name').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }

        function formValidationTechnology(){
            isReturn = true;
            var technology_name = document.getElementById('technology_name').value;
            var technology_rate = document.getElementById('technology_rate').value;

            if(technology_name){
                document.getElementById('technology_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('technology_name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(technology_rate){
                document.getElementById('technology_rate').classList.remove('dangerBoader');
            }else{
                document.getElementById('technology_rate').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }

        function formValidationBank(){
            isReturn = true;
            var bank_name = document.getElementById('bank_name').value;
            var account_type = document.getElementById('account_type').value;
            var account_holder_type = document.getElementById('account_holder_type').value;
            var account_name = document.getElementById('account_name').value;
            var account_number = document.getElementById('account_number').value;
            var ifsc_code = document.getElementById('ifsc_code').value;

            if(bank_name){
                document.getElementById('bank_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('bank_name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(account_type){
                document.getElementById('account_type').classList.remove('dangerBoader');
            }else{
                document.getElementById('account_type').classList.add('dangerBoader');
                isReturn = false;
            }

            if(account_holder_type){
                document.getElementById('account_holder_type').classList.remove('dangerBoader');
            }else{
                document.getElementById('account_holder_type').classList.add('dangerBoader');
                isReturn = false;
            }

            if(account_name){
                document.getElementById('account_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('account_name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(account_number){
                document.getElementById('account_number').classList.remove('dangerBoader');
            }else{
                document.getElementById('account_number').classList.add('dangerBoader');
                isReturn = false;
            }

            if(ifsc_code){
                document.getElementById('ifsc_code').classList.remove('dangerBoader');
            }else{
                document.getElementById('ifsc_code').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }

        function formValidationPersonal(){
            isReturn = true;
            var dob = document.getElementById('dob').value;
            var email_personal = document.getElementById('email_personal').value;
            var contact_no = document.getElementById('contact_no').value;
            var whats_app = document.getElementById('whats_app').value;
            var p_postal_address = document.getElementById('p_postal_address').value;
            var p_city = document.getElementById('p_city').value;
            var p_zip = document.getElementById('p_zip').value;
            var p_nearest_landmark = document.getElementById('p_nearest_landmark').value;

            if(dob){
                document.getElementById('dob').classList.remove('dangerBoader');
            }else{
                document.getElementById('dob').classList.add('dangerBoader');
                isReturn = false;
            }

            if(email_personal){
                document.getElementById('email_personal').classList.remove('dangerBoader');
            }else{
                document.getElementById('email_personal').classList.add('dangerBoader');
                isReturn = false;
            }

            if(contact_no){
                document.getElementById('contact_no').classList.remove('dangerBoader');
            }else{
                document.getElementById('contact_no').classList.add('dangerBoader');
                isReturn = false;
            }

            if(whats_app){
                document.getElementById('whats_app').classList.remove('dangerBoader');
            }else{
                document.getElementById('whats_app').classList.add('dangerBoader');
                isReturn = false;
            }

            if(p_postal_address){
                document.getElementById('p_postal_address').classList.remove('dangerBoader');
            }else{
                document.getElementById('p_postal_address').classList.add('dangerBoader');
                isReturn = false;
            }

            if(p_city){
                document.getElementById('p_city').classList.remove('dangerBoader');
            }else{
                document.getElementById('p_city').classList.add('dangerBoader');
                isReturn = false;
            }

            if(p_zip){
                document.getElementById('p_zip').classList.remove('dangerBoader');
            }else{
                document.getElementById('p_zip').classList.add('dangerBoader');
                isReturn = false;
            }

            if(p_nearest_landmark){
                document.getElementById('p_nearest_landmark').classList.remove('dangerBoader');
            }else{
                document.getElementById('p_nearest_landmark').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }

        function formValidationVerification(){
            isReturn = true;
            var adhar_card = document.getElementById('adhar_card').value;
            var voter_card = document.getElementById('voter_card').value;
            var pan_card = document.getElementById('pan_card').value;
            var blood_group_report = document.getElementById('blood_group_report').value;
            // var p_postal_address = document.getElementById('p_postal_address').value;
            // var p_city = document.getElementById('p_city').value;
            // var p_zip = document.getElementById('p_zip').value;
            // var p_nearest_landmark = document.getElementById('p_nearest_landmark').value;

            if(adhar_card){
                document.getElementById('adhar_card').classList.remove('dangerBoader');
            }else{
                document.getElementById('adhar_card').classList.add('dangerBoader');
                isReturn = false;
            }

            if(voter_card){
                document.getElementById('voter_card').classList.remove('dangerBoader');
            }else{
                document.getElementById('voter_card').classList.add('dangerBoader');
                isReturn = false;
            }

            if(pan_card){
                document.getElementById('pan_card').classList.remove('dangerBoader');
            }else{
                document.getElementById('pan_card').classList.add('dangerBoader');
                isReturn = false;
            }

            if(blood_group_report){
                document.getElementById('blood_group_report').classList.remove('dangerBoader');
            }else{
                document.getElementById('blood_group_report').classList.add('dangerBoader');
                isReturn = false;
            }

            // if(p_postal_address){
            //     document.getElementById('p_postal_address').classList.remove('dangerBoader');
            // }else{
            //     document.getElementById('p_postal_address').classList.add('dangerBoader');
            //     isReturn = false;
            // }

            // if(p_city){
            //     document.getElementById('p_city').classList.remove('dangerBoader');
            // }else{
            //     document.getElementById('p_city').classList.add('dangerBoader');
            //     isReturn = false;
            // }

            // if(p_zip){
            //     document.getElementById('p_zip').classList.remove('dangerBoader');
            // }else{
            //     document.getElementById('p_zip').classList.add('dangerBoader');
            //     isReturn = false;
            // }

            // if(p_nearest_landmark){
            //     document.getElementById('p_nearest_landmark').classList.remove('dangerBoader');
            // }else{
            //     document.getElementById('p_nearest_landmark').classList.add('dangerBoader');
            //     isReturn = false;
            // }

            return isReturn;
        }
        
        window.addEventListener('DOMContentLoaded', event => {

            const datatablesTechnology = document.getElementById('datatablesTechnology');
            if (datatablesTechnology) {
                new simpleDatatables.DataTable(datatablesTechnology);
            }

            const datatablesLocation = document.getElementById('datatablesLocation');
            if (datatablesLocation) {
                new simpleDatatables.DataTable(datatablesLocation);
            }
        });
        

        function openAndHideCurrentAddress(checkbox){
          console.log(checkbox);
            if(checkbox.checked == true){
                document.getElementById('current_address_div').style.display = 'none';
            }else{
                document.getElementById('current_address_div').style.display = 'flex';
           }
        }

        function openAddModel(){
            document.getElementById('id').value = ""
            document.getElementById('bank_name').value = "";
            document.getElementById('account_type').value = "";
            document.getElementById('account_holder_type').value = "";
            document.getElementById('account_name').value = "";
            document.getElementById('account_number').value = "";
            document.getElementById('ifsc_code').value = "";
            document.getElementById('mmid').value = "";
            $('#openModal').modal('show');
        }

        function openEditModel(data){
            document.getElementById('id').value = data.id;
            document.getElementById('bank_name').value = data.bank_name;
            document.getElementById('account_type').value = data.account_type;
            document.getElementById('account_holder_type').value = data.account_holder_type;
            document.getElementById('account_name').value = data.account_name;
            document.getElementById('account_number').value = data.account_number;
            document.getElementById('ifsc_code').value = data.ifsc_code;
            document.getElementById('mmid').value = data.mmid;
            $('#openModal').modal('show');

        }

        function openAddTechnologyModel(){
            document.getElementById('technology_id').value = ""
            document.getElementById('technology_name').value = "";
            document.getElementById('technology_rate').value = "";
            $('#openTechnologyModal').modal('show');
        }

        function openEditTechnologyModel(data){
            document.getElementById('technology_id').value = data.id;
            document.getElementById('technology_name').value = data.name;
            document.getElementById('technology_rate').value = data.rate;
            $('#openTechnologyModal').modal('show');

        }

        function openEditLocationModel(data){
            document.getElementById('location_id').value = data.id;
            document.getElementById('location_name').value = data.location_name;
            $('#openLocationModal').modal('show');

        }
    </script>
@endsection