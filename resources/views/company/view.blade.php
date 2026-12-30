@extends('layouts.backend')


@section('css_after')
@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>View Company</h2>
          <p>View complete company profile and details.</p>
          <div class="breadcrumb">Dashboard / Company Management / View Company</div>
        </div>
    </section>

    <section class="company-profile-tabs">
        <div class="tabs">
            <a href="{{route('companies.view', ['id' => $details->id,'type' => 'official'])}}" class="tab @if($type =='' || $type == 'official') active @endif">Official</a>
            <a href="{{route('companies.view', ['id' => $details->id,'type' => 'identification'])}}" class="tab @if($type == 'identification') active @endif">Identification</a>
            <a href="{{route('companies.view', ['id' => $details->id,'type' => 'verification'])}}" class="tab @if($type == 'verification') active @endif">Verification</a>
            <a href="{{route('companies.view', ['id' => $details->id,'type' => 'branch'])}}" class="tab @if($type == 'branch') active @endif">Branch</a>
            <a href="{{route('companies.view', ['id' => $details->id,'type' => 'communication'])}}" class="tab @if($type == 'communication') active @endif">Communication</a>
        </div>
    </section>
    
    <section class="company-profile-content">
        {{-- Official Tab --}}
        @if($type =='' || $type == 'official')
            <div class="row g-4">
                <div class="col-xl-4 custom-col">
                    @php
                        $hasCompanyLogo = !empty($details->logo) && file_exists(public_path('uploads/company/' . $details->logo));
                        $companyLogoSrc = $hasCompanyLogo ? asset('uploads/company/' . $details->logo) : asset('uploads/avatar1.png');
                    @endphp
                    <div class="s-card company-card">
                        <div class="company-cover">
                            <div class="company-building" style="overflow: hidden;">
                                <img src="{{ $companyLogoSrc }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 16px;" alt="Business Logo">
                            </div>
                        </div>
                        <div class="company-info">
                            <h3 style="flex-wrap: wrap;">
                                <span>{{$details->name}}</span>
                                @if($details->date_of_incorporation)
                                    @if(($details->is_verified ?? 0) == 1)
                                        <span class="status verified-s">Verified</span>
                                    @else
                                        <span class="status unverified-s">Not Verified</span>
                                    @endif
                                @else
                                    <span class="status inactive-s">Pending</span>
                                @endif
                            </h3>
                            <p>Building innovative solutions for a better tomorrow.</p>
                            <div class="company-details">
                                <div class="detail-row">
                                    <span>Company ID</span>
                                    <strong>CMP-{{ str_pad((string) $details->id, 4, '0', STR_PAD_LEFT) }}</strong>
                                </div>
                                <div class="detail-row">
                                    <span>Company Type</span>
                                    <strong>{{$details->business_type_name ?: '-'}}</strong>
                                </div>
                                <div class="detail-row">
                                    <span>Industry</span>
                                    <strong>{{$details->industry ?: '-'}}</strong>
                                </div>
                                <div class="detail-row">
                                    <span>Employees</span>
                                    <strong>{{$details->number_of_employees ?: '-'}}</strong>
                                </div>
                                <div class="detail-row">
                                    <span>Website</span>
                                    @if(!empty($details->website))
                                        <a href="{{ preg_match('#^https?://#i', trim((string) $details->website)) ? $details->website : 'https://' . $details->website }}" target="_blank" rel="noopener noreferrer" style="word-break: break-all; text-align: right;">{{$details->website}}</a>
                                    @else
                                        <strong>-</strong>
                                    @endif
                                </div>
                                <div class="detail-row">
                                    <span>Status</span>
                                    @if($details->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @endif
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
                                        <div class="form-input">{{$details->name}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6 custom-col">
                                    <div class="form-field">
                                        <label for="valid_till">Valid Till</label>
                                        <div class="form-input"><i class="fa-regular fa-calendar"></i> {{$details->valid_till}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6 custom-col">
                                    <div class="form-field">
                                        <label for="email">Company Email</label>
                                        <div class="form-input">{{$details->email}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6 custom-col">
                                    <div class="form-field">
                                        <label for="alt_email">Alternative Email</label>
                                        <div class="form-input">{{$details->alt_email}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6 custom-col">
                                    <div class="form-merge">
                                        <div class="form-field">
                                            <label for="country_phonecode">Country</label>
                                            <div class="form-input">
                                                @if($details->country_phonecode)
                                                    +{{$details->country_phonecode}}
                                                @endif &nbsp;
                                            </div>
                                        </div>
                                        <div class="form-field">
                                            <label for="contact">Contact Number</label>
                                            <div class="form-input">{{$details->contact}} &nbsp;</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 custom-col">
                                    <div class="form-merge">
                                        <div class="form-field">
                                            <label for="alt_country_phonecode">Country</label>
                                            <div class="form-input">
                                                @if($details->alt_country_phonecode)
                                                    +{{$details->alt_country_phonecode}}
                                                @endif &nbsp;
                                            </div>
                                        </div>
                                        <div class="form-field">
                                            <label for="alt_contact">Alt Contact Number</label>
                                            <div class="form-input">{{$details->alt_contact}} &nbsp;</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 custom-col">
                                    <div class="row g-4 align-items-end">
                                        <div class="col-md-6">
                                            <div class="form-field">
                                                <label for="person_title">Contact Person Title</label>
                                                <div class="form-input">{{$details->person_title}} &nbsp;</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-field">
                                                <label for="person_first_name">First Name</label>
                                                <div class="form-input">{{$details->person_first_name}} &nbsp;</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 custom-col">
                                    <div class="row g-4 align-items-end">
                                        <div class="col-md-6">
                                            <div class="form-field">
                                                <label for="person_middle_name">Middle Name</label>
                                                <div class="form-input">{{$details->person_middle_name}} &nbsp;</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-field">
                                                <label for="person_last_name">Last Name</label>
                                                <div class="form-input">{{$details->person_last_name}} &nbsp;</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 custom-col">
                                    <div class="form-field">
                                        <label for="person_role">Contact Person Role</label>
                                        <div class="form-input">{{$details->role_name}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6 custom-col">
                                    <div class="form-field">
                                        <label for="created_at">Created Date</label>
                                        <div class="form-input"><i class="fa-regular fa-calendar"></i> {{ $details->created_at ? date('dS M, Y', strtotime($details->created_at)) : '' }} &nbsp;</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Identification Tab --}}
        @if($type == 'identification')
            <div class="row g-4">
                <div class="col-xl-12">
                    <div class="s-card form-card">
                        <h3>Business Information</h3>
                        <div class="form-grid">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="logo">Business Logo</label>
                                        <div class="logo-upload-wrapper">
                                            <div class="logo-preview">
                                                <img src="<?php echo ($details->logo)?asset('').'uploads/company/'.$details->logo : asset('').'uploads/avatar1.png'; ?>" alt="Business Logo">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="date_of_incorporation">Date of Incorporation</label>
                                        <div class="date-input-wrapper">
                                            <i class="fa-regular fa-calendar"></i>
                                            <div class="form-input">{{$details->date_of_incorporation}} &nbsp;</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="business_type_id">Business Type</label>
                                        <div class="form-input">{{$details->business_type_name}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="website">Website</label>
                                        <div class="form-input">
                                          @if($details->website && preg_match('#^https?://#i', trim((string) $details->website)))
                                            <a href="{{ $details->website }}" target="_blank" rel="noopener noreferrer" class="table-link">{{ $details->website }}</a>
                                          @else
                                            {{$details->website}}
                                          @endif
                                          &nbsp;
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="number_of_employees">Number of Employees</label>
                                        <div class="form-input">{{$details->number_of_employees ?? ''}} &nbsp;</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="industry">Industry</label>
                                        <div class="form-input">{{$details->industry ?? ''}} &nbsp;</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @include('partials.social_media_view_card', [
                    'socialMediaItems' => $company_social_media_platforms ?? collect(),
                    'legacyDetails' => $details,
                ])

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
                            <p>View uploaded verification documents for this company.</p>
                        </div>
                        <div class="docs-card">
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
                                    <a href="{{asset('')}}uploads/company_assets/{{$details->pan_card_file}}" target="_blank" class="btn btn-preview">
                                        <i class="fa-regular fa-eye"></i> Preview
                                    </a>
                                @endif
                            </div>

                            <div class="doc-row">
                                <div class="doc-info">
                                    <div class="doc-icon green"><i class="fa-solid fa-id-card"></i></div>
                                    <div>
                                        <strong>GSTIN No</strong>
                                        <p>{{$details->gstin_no}}</p>
                                    </div>
                                </div>
                                <div class="verification-status">
                                    @if($details->gstin_no_file)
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
                                @if($details->gstin_no_file)
                                    <a href="{{asset('')}}uploads/company_assets/{{$details->gstin_no_file}}" target="_blank" class="btn btn-preview">
                                        <i class="fa-regular fa-eye"></i> Preview
                                    </a>
                                @endif
                            </div>

                            <div class="doc-row">
                                <div class="doc-info">
                                    <div class="doc-icon blue"><i class="fa-solid fa-file-contract"></i></div>
                                    <div>
                                        <strong>Licence No</strong>
                                        <p>{{$details->licence_no}}</p>
                                    </div>
                                </div>
                                <div class="verification-status">
                                    @if($details->licence_no_file)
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
                                @if($details->licence_no_file)
                                    <a href="{{asset('')}}uploads/company_assets/{{$details->licence_no_file}}" target="_blank" class="btn btn-preview">
                                        <i class="fa-regular fa-eye"></i> Preview
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Branch Tab --}}
        @if($type == 'branch')
            <div class="row g-4">
                <div class="col-xl-12">
                    <div class="s-card table-card">
                        <div class="table-head">
                            <h3>Branch Information</h3>
                        </div>
                        <div class="table-wrap">
                            <table id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox"></th>
                                        <th>Branch Name</th>
                                        <th>Email</th>
                                        <th>Contact Person Name</th>
                                        <th>Contact Number</th>
                                        <th>Created</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(count($branch_list)>0)
                                        @foreach ($branch_list as $key=>$row)
                                            <tr>
                                                <td><input type="checkbox"></td>
                                                <td>{{$row->name}}</td>
                                                <td>{{$row->email}}</td>
                                                <td>{{$row->person_title}} {{$row->person_first_name}} {{$row->person_middle_name}} {{$row->person_last_name}}</td>
                                                <td>{{$row->contact}}</td>
                                                <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                                                <td>
                                                    @if($row->status == 1)
                                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                                    @else
                                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="actions">
                                                        <a href="javascript:void(0);" onclick='openBranchView(<?php echo json_encode($row); ?>);' class="act view"><i class="fa-regular fa-eye"></i></a>
                                                    </div>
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
                                        @if($value->user_type == "superadmin")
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
                                    <form action="{{route('company.add_communication')}}" method="get" onsubmit="return sendMessageValidation();">
                                        <input type="hidden" name="company_id" id="company_id" value="{{$details->id}}">
                                        <input type="hidden" name="user_type" id="user_type" value="superadmin">
                                        <div class="d-flex gap-2">
                                            <input type="text" class="form-input chat-input" id="message" name="message" placeholder="Type a message...">
                                            <a href="{{route('companies.notify')}}?id={{$details->id}}" class="btn" style="background: #fff2df; color: var(--orange); border: 1px solid #fff2df;" onclick="return confirm('Do you really want to notify?');"><i class="fa-solid fa-bell"></i> Notify</a>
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

    <div class="modal fade" tabindex="-1" id="branch_modal" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-building"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Branch Details</h4>
                <p class="app-modal-subtitle">View complete branch information</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <div class="app-modal-body">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="form-field">
                        <label class="form-label">Company Name</label>
                        <div id="modal_company_name" class="form-input"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-field">
                        <label class="form-label">Branch Name</label>
                        <div id="modal_name" class="form-input"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-field">
                        <label class="form-label">Contact Person Title</label>
                        <div id="modal_person_title" class="form-input"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-field">
                        <label class="form-label">Contact Person First Name</label>
                        <div id="modal_person_first_name" class="form-input"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-field">
                        <label class="form-label">Contact Person Middle Name</label>
                        <div id="modal_person_middle_name" class="form-input"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-field">
                        <label class="form-label">Contact Person Last Name</label>
                        <div id="modal_person_last_name" class="form-input"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-field">
                        <label class="form-label">Contact Person Role</label>
                        <div id="modal_person_role" class="form-input"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-field">
                        <label class="form-label">Branch Email</label>
                        <div id="modal_email" class="form-input"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-field">
                        <label class="form-label">Alternative Email</label>
                        <div id="modal_alt_email" class="form-input"></div>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-field">
                        <label class="form-label">Country</label>
                        <div id="modal_country_id" class="form-input"></div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-field">
                        <label class="form-label">Contact Number</label>
                        <div id="modal_contact" class="form-input"></div>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="form-field">
                        <label class="form-label">Country</label>
                        <div id="modal_alt_country_id" class="form-input"></div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-field">
                        <label class="form-label">Alternative Contact</label>
                        <div id="modal_alt_contact" class="form-input"></div>
                    </div>
                </div>
                <div class="col-12">
                    <h4 style="margin-top: 10px; margin-bottom: 15px; font-size: 16px; font-weight: 700;">Social Media</h4>
                </div>
                <div class="col-12">
                    <div class="row g-3" id="modal_social_media_container"></div>
                </div>
                
                <div class="col-12">
                    <h4 style="margin-top: 10px; margin-bottom: 15px; font-size: 16px; font-weight: 700;">Permanent Address</h4>
                </div>
                <div class="col-lg-6">
                    <div class="form-field">
                        <label class="form-label">Country</label>
                        <div id="modal_p_country" class="form-input"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-field">
                        <label class="form-label">State</label>
                        <div id="modal_p_state" class="form-input"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-field">
                        <label class="form-label">City</label>
                        <div id="modal_p_city" class="form-input"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-field">
                        <label class="form-label">Postal Address</label>
                        <div id="modal_p_postal_address" class="form-input"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-field">
                        <label class="form-label">Zipcode</label>
                        <div id="modal_p_zip" class="form-input"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="form-field">
                        <label class="form-label">Nearest Landmark</label>
                        <div id="modal_p_nearest_landmark" class="form-input"></div>
                    </div>
                </div>

                <div class="col-12" id="modal_same_as1">
                    <h4 style="margin-top: 10px; margin-bottom: 15px; font-size: 16px; font-weight: 700;">Current Address</h4>
                    <div class="form-field">
                        <label class="off-day-item off-day-item-content form-input">
                            <input type="checkbox" checked disabled>
                            Same as permanent address.
                        </label>
                    </div>
                </div>

                <div id="modal_same_as2" style="display: none;">
                    <div class="col-12">
                        <h4 style="margin-top: 10px; margin-bottom: 15px; font-size: 16px; font-weight: 700;">Current Address</h4>
                    </div>
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="form-field">
                                <label class="form-label">Country</label>
                                <div id="modal_c_country" class="form-input"></div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-field">
                                <label class="form-label">State</label>
                                <div id="modal_c_state" class="form-input"></div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-field">
                                <label class="form-label">City</label>
                                <div id="modal_c_city" class="form-input"></div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-field">
                                <label class="form-label">Postal Address</label>
                                <div id="modal_c_postal_address" class="form-input"></div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-field">
                                <label class="form-label">Zipcode</label>
                                <div id="modal_c_zip" class="form-input"></div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-field">
                                <label class="form-label">Nearest Landmark</label>
                                <div id="modal_c_nearest_landmark" class="form-input"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
          </div>
          <div class="app-modal-footer">
            <button type="button" class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Close</button>
          </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
  <script type="text/javascript">

        function openBranchView(data){
            console.log(data);

            document.getElementById('modal_company_name').innerHTML = (data.company_name)?data.company_name:"&nbsp;";
            document.getElementById('modal_name').innerHTML = (data.name)?data.name:"&nbsp;";
            document.getElementById('modal_person_title').innerHTML = (data.person_title)?data.person_title:"&nbsp;";
            document.getElementById('modal_person_first_name').innerHTML = (data.person_first_name)?data.person_first_name:"&nbsp;";
            document.getElementById('modal_person_middle_name').innerHTML = (data.person_middle_name)?data.person_middle_name:"&nbsp;";
            document.getElementById('modal_person_last_name').innerHTML = (data.person_last_name)?data.person_last_name:"&nbsp;";
            document.getElementById('modal_person_role').innerHTML = (data.role_name)?data.role_name:"&nbsp;";
            document.getElementById('modal_email').innerHTML = (data.email)?data.email:"&nbsp;";
            document.getElementById('modal_alt_email').innerHTML = (data.alt_email)?data.alt_email:"&nbsp;";
            document.getElementById('modal_country_id').innerHTML = (data.country_id)?data.country_id:"&nbsp;";
            document.getElementById('modal_contact').innerHTML = (data.contact)?data.contact:"&nbsp;";
            document.getElementById('modal_alt_country_id').innerHTML = (data.alt_country_id)?data.alt_country_id:"&nbsp;";
            document.getElementById('modal_alt_contact').innerHTML = (data.alt_contact)?data.alt_contact:"&nbsp;";

            var socialContainer = document.getElementById('modal_social_media_container');
            if (socialContainer) {
                socialContainer.innerHTML = '';
                var socialItems = Array.isArray(data.social_media_platforms) ? data.social_media_platforms.map(function (item) {
                    var label = (item.social_media_platform_id === 'Other' && item.platform_name)
                        ? item.platform_name
                        : (item.social_media_platform_name || item.platform_name || 'Social Media');
                    return { platform: label, link: item.link || '' };
                }).filter(function (item) {
                    return String(item.link).trim() !== '';
                }) : [];

                if (socialItems.length === 0) {
                    [['Facebook', data.facebook_link], ['LinkedIn', data.linkedin_link], ['Twitter (X)', data.twitter_link], ['Website', data.website]].forEach(function (pair) {
                        if (pair[1] && String(pair[1]).trim() !== '') {
                            socialItems.push({ platform: pair[0], link: pair[1] });
                        }
                    });
                }

                if (socialItems.length === 0) {
                    socialContainer.innerHTML = '<div class="col-12"><div class="form-input text-muted">No social media profiles added.</div></div>';
                } else {
                    socialItems.forEach(function (item) {
                        var colPlatform = document.createElement('div');
                        colPlatform.className = 'col-lg-6';
                        var ffPlatform = document.createElement('div');
                        ffPlatform.className = 'form-field';
                        var lblPlatform = document.createElement('label');
                        lblPlatform.className = 'form-label';
                        lblPlatform.textContent = 'Social Media Platform';
                        var valPlatform = document.createElement('div');
                        valPlatform.className = 'form-input';
                        valPlatform.textContent = item.platform;
                        ffPlatform.appendChild(lblPlatform);
                        ffPlatform.appendChild(valPlatform);
                        colPlatform.appendChild(ffPlatform);

                        var colLink = document.createElement('div');
                        colLink.className = 'col-lg-6';
                        var ffLink = document.createElement('div');
                        ffLink.className = 'form-field';
                        var lblLink = document.createElement('label');
                        lblLink.className = 'form-label';
                        lblLink.textContent = 'Profile URL / Username / Handle';
                        var valLink = document.createElement('div');
                        valLink.className = 'form-input';
                        if (/^https?:\/\//i.test(String(item.link).trim())) {
                            var anchor = document.createElement('a');
                            anchor.href = item.link;
                            anchor.target = '_blank';
                            anchor.rel = 'noopener noreferrer';
                            anchor.className = 'table-link';
                            anchor.textContent = item.link;
                            valLink.appendChild(anchor);
                        } else {
                            valLink.textContent = item.link;
                        }
                        ffLink.appendChild(lblLink);
                        ffLink.appendChild(valLink);
                        colLink.appendChild(ffLink);

                        socialContainer.appendChild(colPlatform);
                        socialContainer.appendChild(colLink);
                    });
                }
            }

            document.getElementById('modal_p_country').innerHTML = (data.p_country)?data.p_country:"&nbsp;";
            document.getElementById('modal_p_state').innerHTML = (data.p_state)?data.p_state:"&nbsp;";
            document.getElementById('modal_p_postal_address').innerHTML = (data.p_postal_address)?data.p_postal_address:"&nbsp;";
            document.getElementById('modal_p_city').innerHTML = (data.p_city)?data.p_city:"&nbsp;";
            document.getElementById('modal_p_zip').innerHTML = (data.p_zip)?data.p_zip:"&nbsp;";
            document.getElementById('modal_p_nearest_landmark').innerHTML = (data.p_nearest_landmark)?data.p_nearest_landmark:"&nbsp;";
            document.getElementById('modal_c_country').innerHTML = (data.c_country)?data.c_country:"&nbsp;";
            document.getElementById('modal_c_state').innerHTML = (data.c_state)?data.c_state:"&nbsp;";
            document.getElementById('modal_c_postal_address').innerHTML = (data.c_postal_address)?data.c_postal_address:"&nbsp;";
            document.getElementById('modal_c_city').innerHTML = (data.c_city)?data.c_city:"&nbsp;";
            document.getElementById('modal_c_zip').innerHTML = (data.c_zip)?data.c_zip:"&nbsp;";
            document.getElementById('modal_c_nearest_landmark').innerHTML = (data.c_nearest_landmark)?data.c_nearest_landmark:"&nbsp;";

            if(data.same_as == 1){
                document.getElementById('modal_same_as1').style.display = "block";
                document.getElementById('modal_same_as2').style.display = "none";
            }else{
                document.getElementById('modal_same_as1').style.display = "none";
                document.getElementById('modal_same_as2').style.display = "block";
            }

            let modal = new bootstrap.Modal(document.getElementById('branch_modal'));
            modal.show();
        }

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

@endsection
