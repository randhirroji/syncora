@extends('layouts.backend')


@section('css_after')
    <style>
        .responsibilities-card .goal-item:hover {
            transform: none;
            border-color: var(--line);
            background: #f9fafc;
        }
        .role-definition-field {
            height: auto; 
            min-height: 42px;
            flex-wrap: wrap;
            padding: 5px 14px;
        }
        .role-definition-field p {
            background: #efe7ff;
            border: 1px solid var(--primary);
            border-radius: 6px;
            padding: 2px 8px;
            margin: 3px 4px 3px 0;
            font-size: 12px;
            font-weight: 700;
            color: var(--primary);
        }
        .goal-item.goal-item-role {
            cursor: default;
            border-color: var(--line);
        }
        .goal-item-role-desc {
            margin-top: 12px;
            font-size: 13px;
            color: var(--muted);
            line-height: 1.6;
        }
        .goal-item-role-desc ul {
            margin-bottom: 0px;
        }
    </style>
@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>View Employee</h2>
          <p>View complete employee profile and details.</p>
          <div class="breadcrumb">Dashboard / Users Management / View Employee</div>
        </div>
    </section>

    <section class="company-profile-tabs">
        <div class="tabs">
            <a href="{{route('employee.view', ['id' => $details->id,'type' => 'official'])}}" class="tab @if($type =='' || $type == 'official') active @endif">Official</a>
            <a href="{{route('employee.view', ['id' => $details->id,'type' => 'personal'])}}" class="tab @if($type == 'personal') active @endif">Personal</a>
            <a href="{{route('employee.view', ['id' => $details->id,'type' => 'verification'])}}" class="tab @if($type == 'verification') active @endif">Verification</a>
            <a href="{{route('employee.view', ['id' => $details->id,'type' => 'responsibilities'])}}" class="tab @if($type == 'responsibilities') active @endif">Responsibilities</a>
            <a href="{{route('employee.view', ['id' => $details->id,'type' => 'asset'])}}" class="tab @if($type == 'asset') active @endif">Asset</a>
            <a href="{{route('employee.view', ['id' => $details->id,'type' => 'bank'])}}" class="tab @if($type == 'bank') active @endif">Bank</a>
            <a href="{{route('employee.view', ['id' => $details->id,'type' => 'technology'])}}" class="tab @if($type == 'technology') active @endif">Technology</a>
            <a href="{{route('employee.view', ['id' => $details->id,'type' => 'location'])}}" class="tab @if($type == 'location') active @endif">Location</a>
            <a href="{{route('employee.view', ['id' => $details->id,'type' => 'communication'])}}" class="tab @if($type == 'communication') active @endif">Communication</a>
        </div>
    </section>
    
    <section class="company-profile-content">
        {{-- Official Tab --}}
        @if($type =='' || $type == 'official')
            <div class="row g-4">
                <div class="col-xl-4 custom-col">
                    <div class="s-card company-card">
                        <div class="company-cover">
                            <div class="company-building">
                                @if($details->profile_image)
                                  <img src="{{asset('uploads/user_images/')}}/{{$details->profile_image}}" style="border-radius: 50%; width: 120px;">
                                @else
                                  <img src="{{asset('no_image/user.png')}}" style="border-radius: 50%; width: 120px;">
                                @endif
                            </div>
                        </div>
                        <div class="company-info">
                            <h3>
                                @if(strtolower($details->title) != "other")
                                    {{$details->title}} 
                                @endif
                                {{$details->first_name}} {{$details->middle_name}} {{$details->last_name}}
                                @if($details->status == 1)
                                    <span class="status active-s"><span>&#9679;</span> Active</span>
                                @else
                                    <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                @endif
                            </h3>
                            <p>{{$details->role_name}}</p>
                            <div class="company-details">
                                <div class="detail-row">
                                    <span>Employee ID</span>
                                    <strong>{{$details->emp_id}}</strong>
                                </div>
                                <div class="detail-row">
                                    <span>Company</span>
                                    <strong>{{$details->company_name}}</strong>
                                </div>
                                <div class="detail-row">
                                    <span>Machine ID</span>
                                    <strong>{{$details->machine_id}}</strong>
                                </div>
                                <div class="detail-row">
                                    <span>Join Date</span>
                                    <strong>{{date('dS M, Y', strtotime($details->join_date))}}</strong>
                                </div>
                                <div class="detail-row">
                                    <span>Email</span>
                                    <a href="mailto:{{$details->email}}">{{$details->email}}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8 custom-col">
                    <div class="s-card form-card">
                        <h3>Official Information</h3>
                        <div class="form-grid">
                            <div class="row g-4">
                                <div class="col-md-6 custom-col">
                                    <div class="form-field">
                                        <label for="company_name">Company Name</label>
                                        <div class="form-input">{{$details->company_name}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6 custom-col">
                                    <div class="form-field">
                                        <label for="role_name">Role</label>
                                        <div class="form-input">{{$details->role_name}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6 custom-col">
                                    <div class="form-field">
                                        <label for="emp_id">Employee ID</label>
                                        <div class="form-input">{{$details->emp_id}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6 custom-col">
                                    <div class="form-field">
                                        <label for="machine_id">Machine ID</label>
                                        <div class="form-input">{{$details->machine_id}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6 custom-col">
                                    <div class="form-field">
                                        <label for="email">Email</label>
                                        <div class="form-input">{{$details->email}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6 custom-col">
                                    <div class="form-field">
                                        <label for="skype_id">Teams ID</label>
                                        <div class="form-input">{{$details->skype_id}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6 custom-col">
                                    <div class="form-field">
                                        <label for="work_sector">Business Verticals</label>
                                        <div class="form-input">{{$details->work_sector_name}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6 custom-col">
                                    <div class="form-field">
                                        <label for="work_sector">User Type</label>
                                        <div class="form-input">{{$details->user_type_name}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6 custom-col">
                                    <div class="form-field">
                                        <label for="join_date">Join Date</label>
                                        <div class="form-input"><i class="fa-regular fa-calendar"></i> {{date('dS M, Y', strtotime($details->join_date))}}</div>
                                    </div>
                                </div>
                                <div class="col-md-6 custom-col">
                                    <div class="form-field">
                                        <label for="created_at">Created Date</label>
                                        <div class="form-input"><i class="fa-regular fa-calendar"></i> {{date('dS M, Y', strtotime($details->created_at))}}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Personal Tab --}}
        @if($type == 'personal')
            <div class="row g-4">
                <div class="col-xl-12">
                    <div class="s-card form-card">
                        <h3>Personal Information</h3>
                        <div class="form-grid">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="logo">Profile Image</label>
                                        <div class="logo-upload-wrapper">
                                            <div class="logo-preview">
                                                @if($details->profile_image)
                                                    <img src="{{asset('')}}uploads/user_images/{{$details->profile_image}}" alt="Profile">
                                                @else
                                                    <img src="{{asset('no_image/user.png')}}" alt="Profile">
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="title">Title</label>
                                        <div class="form-input">{{$details->title}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="first_name">First Name</label>
                                        <div class="form-input">{{$details->first_name}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="middle_name">Middle Name</label>
                                        <div class="form-input">{{$details->middle_name}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="last_name">Last Name</label>
                                        <div class="form-input">{{$details->last_name}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="dob">Birthday</label>
                                        <div class="date-input-wrapper">
                                            <i class="fa-regular fa-calendar"></i>
                                            <div class="form-input">{{$details->dob}} &nbsp;</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="email_personal">Email (Personal)</label>
                                        <div class="form-input">{{$details->email_personal}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="contact_no">Contact No</label>
                                        <div class="form-input">{{$details->contact_no}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="whats_app">WhatsApp</label>
                                        <div class="form-input">{{$details->whats_app}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="linkedin">LinkedIn</label>
                                        <div class="form-input">{{$details->linkedin}} &nbsp;</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-12">
                    <div class="s-card form-card">
                        <h3>Permanent Address</h3>
                        <div class="form-grid">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="p_country">Country</label>
                                        <div class="form-input">{{$details->p_country}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="p_state">State</label>
                                        <div class="form-input">{{$details->p_state}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="p_city">City</label>
                                        <div class="form-input">{{$details->p_city}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="p_postal_address">Postal Address</label>
                                        <div class="form-input">{{$details->p_postal_address}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="p_zip">Zipcode</label>
                                        <div class="form-input">{{$details->p_zip}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="p_nearest_landmark">Nearest Landmark</label>
                                        <div class="form-input">{{$details->p_nearest_landmark}} &nbsp;</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-12">
                    <div class="s-card form-card">
                        <h3>Current Address</h3>
                        @if($details->same_as == 1)
                            <div class="form-field">
                                <label class="off-day-item off-day-item-content form-input">
                                    <input type="checkbox" checked disabled>
                                    Same as permanent address.
                                </label>
                            </div>
                        @else
                            <div class="form-grid">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="form-field">
                                            <label for="c_country">Country</label>
                                            <div class="form-input">{{$details->c_country}} &nbsp;</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-field">
                                            <label for="c_state">State</label>
                                            <div class="form-input">{{$details->c_state}} &nbsp;</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-field">
                                            <label for="c_city">City</label>
                                            <div class="form-input">{{$details->c_city}} &nbsp;</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-field">
                                            <label for="c_postal_address">Postal Address</label>
                                            <div class="form-input">{{$details->c_postal_address}} &nbsp;</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-field">
                                            <label for="c_zip">Zipcode</label>
                                            <div class="form-input">{{$details->c_zip}} &nbsp;</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-field">
                                            <label for="c_nearest_landmark">Nearest Landmark</label>
                                            <div class="form-input">{{$details->c_nearest_landmark}} &nbsp;</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- Verification Tab --}}
        @if($type == 'verification')
            <div class="row g-4">
                <div class="col-xl-12">
                    <div class="s-card verification-section">
                        <div class="section-title">
                            <h3>Document Verification</h3>
                            <p>View uploaded verification documents for this employee.</p>
                        </div>
                        <div class="docs-card">
                            <div class="doc-row">
                                <div class="doc-info">
                                    <div class="doc-icon green"><i class="fa-solid fa-id-card"></i></div>
                                    <div>
                                        <strong>Aadhar Card</strong>
                                        <p>{{$details->adhar_card}}</p>
                                    </div>
                                </div>
                                <div class="verification-status">
                                    @if($details->adhar_card_file)
                                        <div class="check"><i class="fa-solid fa-circle-check"></i></div>
                                        <div>
                                            <strong>Uploaded</strong>
                                            <p>Document available</p>
                                        </div>
                                    @else
                                        <div class="clock"><i class="fa-regular fa-clock"></i></div>
                                        <div>
                                            <strong>Not Uploaded</strong>
                                            <p>Pending upload</p>
                                        </div>
                                    @endif
                                </div>
                                @if($details->adhar_card_file)
                                    <a href="{{asset('')}}uploads/user_assets/{{$details->adhar_card_file}}" target="_blank" class="btn btn-preview">
                                        <i class="fa-regular fa-eye"></i> Preview
                                    </a>
                                @endif
                            </div>

                            <div class="doc-row">
                                <div class="doc-info">
                                    <div class="doc-icon blue"><i class="fa-solid fa-file-lines"></i></div>
                                    <div>
                                        <strong>Voter Card</strong>
                                        <p>{{$details->voter_card}}</p>
                                    </div>
                                </div>
                                <div class="verification-status">
                                    @if($details->voter_card_file)
                                        <div class="check"><i class="fa-solid fa-circle-check"></i></div>
                                        <div>
                                            <strong>Uploaded</strong>
                                            <p>Document available</p>
                                        </div>
                                    @else
                                        <div class="clock"><i class="fa-regular fa-clock"></i></div>
                                        <div>
                                            <strong>Not Uploaded</strong>
                                            <p>Pending upload</p>
                                        </div>
                                    @endif
                                </div>
                                @if($details->voter_card_file)
                                    <a href="{{asset('')}}uploads/user_assets/{{$details->voter_card_file}}" target="_blank" class="btn btn-preview">
                                        <i class="fa-regular fa-eye"></i> Preview
                                    </a>
                                @endif
                            </div>

                            <div class="doc-row">
                                <div class="doc-info">
                                    <div class="doc-icon orange"><i class="fa-solid fa-file-invoice"></i></div>
                                    <div>
                                        <strong>PAN Card</strong>
                                        <p>{{$details->pan_card}}</p>
                                    </div>
                                </div>
                                <div class="verification-status">
                                    @if($details->pan_card_file)
                                        <div class="check"><i class="fa-solid fa-circle-check"></i></div>
                                        <div>
                                            <strong>Uploaded</strong>
                                            <p>Document available</p>
                                        </div>
                                    @else
                                        <div class="clock"><i class="fa-regular fa-clock"></i></div>
                                        <div>
                                            <strong>Not Uploaded</strong>
                                            <p>Pending upload</p>
                                        </div>
                                    @endif
                                </div>
                                @if($details->pan_card_file)
                                    <a href="{{asset('')}}uploads/user_assets/{{$details->pan_card_file}}" target="_blank" class="btn btn-preview">
                                        <i class="fa-regular fa-eye"></i> Preview
                                    </a>
                                @endif
                            </div>

                            <div class="doc-row">
                                <div class="doc-info">
                                    <div class="doc-icon green"><i class="fa-solid fa-droplet"></i></div>
                                    <div>
                                        <strong>Blood Group Report</strong>
                                        <p>{{$details->blood_group_report}}</p>
                                    </div>
                                </div>
                                <div class="verification-status">
                                    @if($details->blood_group_report_file)
                                        <div class="check"><i class="fa-solid fa-circle-check"></i></div>
                                        <div>
                                            <strong>Uploaded</strong>
                                            <p>Document available</p>
                                        </div>
                                    @else
                                        <div class="clock"><i class="fa-regular fa-clock"></i></div>
                                        <div>
                                            <strong>Not Uploaded</strong>
                                            <p>Pending upload</p>
                                        </div>
                                    @endif
                                </div>
                                @if($details->blood_group_report_file)
                                    <a href="{{asset('')}}uploads/user_assets/{{$details->blood_group_report_file}}" target="_blank" class="btn btn-preview">
                                        <i class="fa-regular fa-eye"></i> Preview
                                    </a>
                                @endif
                            </div>

                            <div class="doc-row">
                                <div class="doc-info">
                                    <div class="doc-icon blue"><i class="fa-solid fa-file-contract"></i></div>
                                    <div>
                                        <strong>Offer Letter</strong>
                                        <p>Employment offer letter</p>
                                    </div>
                                </div>
                                <div class="verification-status">
                                    @if($details->offer_letter_file)
                                        <div class="check"><i class="fa-solid fa-circle-check"></i></div>
                                        <div>
                                            <strong>Uploaded</strong>
                                            <p>Document available</p>
                                        </div>
                                    @else
                                        <div class="clock"><i class="fa-regular fa-clock"></i></div>
                                        <div>
                                            <strong>Not Uploaded</strong>
                                            <p>Pending upload</p>
                                        </div>
                                    @endif
                                </div>
                                @if($details->offer_letter_file)
                                    <a href="{{asset('')}}uploads/user_assets/{{$details->offer_letter_file}}" target="_blank" class="btn btn-preview">
                                        <i class="fa-regular fa-eye"></i> Preview
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Responsibilities Tab --}}
        @if($type == 'responsibilities')
            <div class="row g-4">
                <div class="col-xl-12">
                    <div class="s-card form-card">
                        <h3>Role Details</h3>
                        <div class="form-grid">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label>Designation</label>
                                        <div class="form-input">{{$user_role->name}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label>Incorporation Date</label>
                                        <div class="form-input"><i class="fa-regular fa-calendar"></i> {{$details->incorporation_date}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-field">
                                        <label>Role Definition</label>
                                        <div class="form-input role-definition-field">{!!$user_role->description!!}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @foreach($user_role_user_role_type as $value)
                    <div class="col-xl-12">
                        <div class="s-card form-card responsibilities-card">
                            <h3>{{$value->user_role_type_name}}</h3>
                            <div class="row g-4">
                                @foreach($value->responsibility as $val)
                                    <div class="col-md-6">
                                        <div class="goal-item goal-item-role">
                                            <div class="goal-item-header">
                                                <div class="w-100 d-flex align-items-center justify-content-between" style="gap: 10px;">
                                                    <strong>{{$val->name}}</strong>
                                                    <span class="goal-status-badge in-progress">{{$val->percentage}}%</span>
                                                </div>
                                            </div>
                                            <div class="goal-item-role-desc">{!!$val->description!!}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="col-xl-6">
                    <div class="s-card form-card h-100">
                        <h3>Time Breakup Planning</h3>
                        <div class="company-details">
                            @foreach($user_role_user_role_type as $value)
                                @foreach($value->responsibility as $val)
                                    <div class="detail-row">
                                        <span>{{$val->name}}</span>
                                        <span class="goal-status-badge in-progress">{{$val->percentage}}%</span>
                                    </div>
                                @endforeach
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="col-xl-6">
                    <div class="s-card form-card h-100">
                        <h3>Measurement Metrics</h3>
                        <div class="company-details">
                            @foreach($user_role_metric as $value)
                                <div class="detail-row">
                                    <span>{{$value->name}}</span>
                                    <span class="goal-status-badge in-progress">{{$value->value}}%</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Asset Tab --}}
        @if($type == 'asset')
            <div class="row g-4">
                <div class="col-xl-12">
                    <div class="s-card table-card">
                        <div class="table-head">
                            <h3>Asset Information</h3>
                        </div>
                        <div class="table-wrap">
                            <table id="datatablesAsset">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox"></th>
                                        <th>Asset Type</th>
                                        <th>Type</th>
                                        <th>Asset Name</th>
                                        <th>Asset Description</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(count($asset_list)>0)
                                        @foreach ($asset_list as $key=>$row)
                                            <tr>
                                                <td><input type="checkbox"></td>
                                                <td>{{$row->asset_type_name}}</td>
                                                <td>{{$row->type}}</td>
                                                <td>{{$row->name}}</td>
                                                <td>{{$row->description}}</td>
                                                <td>
                                                    @if($row->status == 1)
                                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                                    @else
                                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                                    @endif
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
        @endif

        {{-- Bank Tab --}}
        @if($type == 'bank')
            <div class="row g-4">
                <div class="col-xl-12">
                    <div class="s-card table-card">
                        <div class="table-head">
                            <h3>Bank Information</h3>
                        </div>
                        <div class="table-wrap">
                            <table id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox"></th>
                                        <th>Bank Name</th>
                                        <th>Account Type</th>
                                        <th>Account Holding Type</th>
                                        <th>Account Name</th>
                                        <th>Account Number</th>
                                        <th>IFSC Code</th>
                                        <th>MMID (optional)</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(count($account_list)>0)
                                        @foreach ($account_list as $key=>$row)
                                            <tr>
                                                <td><input type="checkbox"></td>
                                                <td>{{$row->bank_name}}</td>
                                                <td>{{$row->account_type}}</td>
                                                <td>{{$row->account_holder_type}}</td>
                                                <td>{{$row->account_name}}</td>
                                                <td>{{$row->account_number}}</td>
                                                <td>{{$row->ifsc_code}}</td>
                                                <td>{{$row->mmid}}</td>
                                                <td>
                                                    @if($row->status == 1)
                                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                                    @else
                                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                                    @endif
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
        @endif

        {{-- Technology Tab --}}
        @if($type == 'technology')
            <div class="row g-4">
                <div class="col-xl-12">
                    <div class="s-card table-card">
                        <div class="table-head">
                            <h3>Technology Skills</h3>
                        </div>
                        <div class="table-wrap">
                            <table id="datatablesTechnology">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox"></th>
                                        <th>Technology</th>
                                        <th>Rate</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(count($technology_list)>0)
                                        @foreach ($technology_list as $key=>$row)
                                            <tr>
                                                <td><input type="checkbox"></td>
                                                <td>{{ $row->technology_name ?: $row->name }}</td>
                                                <td>{{$row->rate}}</td>
                                                <td>
                                                    @if($row->status == 1)
                                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                                    @else
                                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                                    @endif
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
        @endif

        {{-- Location Tab --}}
        @if($type == 'location')
            <div class="row g-4">
                <div class="col-xl-12">
                    <div class="s-card table-card">
                        <div class="table-head">
                            <h3>Location History</h3>
                        </div>
                        <div class="table-wrap">
                            <table id="datatablesLocation">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox"></th>
                                        <th>Location Name</th>
                                        <th>Latitude</th>
                                        <th>Longitude</th>
                                        <th>Is Primary</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(count($location_list)>0)
                                        @foreach ($location_list as $key=>$row)
                                            <tr>
                                                <td><input type="checkbox"></td>
                                                <td>{{$row->location_name}}</td>
                                                <td>{{$row->latitude}}</td>
                                                <td>{{$row->longitude}}</td>
                                                <td>
                                                    @if($row->is_primary == 1)
                                                        <span class="status active-s"><span>&#9679;</span> Yes</span>
                                                    @else
                                                        <span class="status inactive-s"><span>&#9679;</span> No</span>
                                                    @endif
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
        @endif

        {{-- Communication Tab --}}
        @if($type == 'communication')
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
                                    <form action="{{route('user.add_communication')}}" method="get" onsubmit="return sendMessageValidation();">
                                        <input type="hidden" name="company_id" id="company_id" value="{{$details->company_id}}">
                                        <input type="hidden" name="user_id" id="user_id" value="{{$details->id}}">
                                        <input type="hidden" name="user_type" id="user_type" value="company">
                                        <div class="d-flex gap-2">
                                            <input type="text" class="form-input chat-input" id="message" name="message" placeholder="Type a message...">
                                            <a href="{{route('employee.notify')}}?id={{$details->id}}" class="btn" style="background: #fff2df; color: var(--orange); border: 1px solid #fff2df;" onclick="return confirm('Do you really want to notify?');"><i class="fa-solid fa-bell"></i> Notify</a>
                                            <button class="btn btn-primary" type="submit"><i class="fa-solid fa-paper-plane"></i> Send</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="mb-5">&nbsp;</div>
    </section>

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
  </script>
    <script type="text/javascript">
        window.addEventListener('DOMContentLoaded', event => {

            const datatablesTechnology = document.getElementById('datatablesTechnology');
            if (datatablesTechnology) {
                new simpleDatatables.DataTable(datatablesTechnology);
            }

            const datatablesLocation = document.getElementById('datatablesLocation');
            if (datatablesLocation) {
                new simpleDatatables.DataTable(datatablesLocation);
            }

            const datatablesAsset = document.getElementById('datatablesAsset');
            if (datatablesAsset) {
                new simpleDatatables.DataTable(datatablesAsset);
            }
        });
    </script>
@endsection