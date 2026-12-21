@extends('layouts.backend')


@section('css_after')
    <style type="text/css">
        
    </style>

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Time sheet</h2>
          <p>Edit and update timesheet details for your organization.</p>
          <div class="breadcrumb">Dashboard / Timesheets / Timesheet / Edit</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('company_time_sheet.update')}}" method="post" enctype="multipart/form-data" onsubmit="return formValidation();">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Edit Time sheet</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    
                    <div class="col-md-4">
                      <div class="form-field">
                        <label for="user_id">User <span class="req">*</span></label>
                        <input type="hidden" name="user_id" id="user_id" value="{{$details->user_id}}">
                        <div class="form-input" id="user_id_div" onclick="clickUser('user_id');">
                          @if(isset($details->user_name) && $details->user_name)
                            {{$details->user_name}}
                          @else
                            Select User
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-4">
                      <div class="form-field">
                        <label for="work_type_id">Work Type </label>
                        <input type="hidden" name="work_type_id" id="work_type_id" value="{{$details->work_type_id}}">
                        <div class="form-input" id="work_type_id_div" onclick="clickWorkType('work_type_id');">
                          @if(isset($details->work_type_id) && $details->work_type_id)
                            {{ucfirst($details->work_type_id)}}
                          @else
                            Select Work Type
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-4" id="project_id_div" style="display: @if($details->work_type_id == 'project') block @else none @endif;">
                      <div class="form-field">
                        <label for="project_id">Project</label>
                        <input type="hidden" name="project_id" id="project_id" value="{{$details->project_id}}">
                        <div class="form-input" id="project_id_btn_div" onclick="clickProject('project_id');">
                          Select Project
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-4" id="product_id_div" style="display: @if($details->work_type_id == 'product') block @else none @endif;">
                      <div class="form-field">
                        <label for="product_id">Product</label>
                        <input type="hidden" name="product_id" id="product_id" value="{{$details->project_id}}">
                        <div class="form-input" id="product_id_btn_div" onclick="clickProduct('product_id');">
                          Select Product
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-4" id="project_version_id_div" style="display: @if($details->work_type_id == 'project' || $details->work_type_id == 'product') block @else none @endif;">
                      <div class="form-field">
                        <label for="project_version_id">Version </label>
                        <select class="form-input" id="project_version_id" name="project_version_id" onchange="changeVersion();">
                            <option value="">Select</option>
                            @foreach($version_list as $value)
                              <option value="{{$value->id}}" @if($details->project_version_id == $value->id) selected @endif>{{$value->version_name}}</option>
                            @endforeach
                        </select>
                      </div>
                    </div>
                    <div class="col-sm-4" id="project_module_id_div" style="display: @if($details->work_type_id == 'project' || $details->work_type_id == 'product') block @else none @endif;">
                      <div class="form-field">
                        <label for="project_module_id">Project module </label>
                        <select class="form-input" id="project_module_id" name="project_module_id" onchange="changeModule();">
                            <option value="">Select</option>
                            @foreach($modules_list as $value)
                              <option value="{{$value->id}}" @if($details->project_module_id == $value->id) selected @endif>{{$value->name}}</option>
                            @endforeach
                        </select>
                      </div>
                    </div>
                    <div class="col-sm-4" id="project_rnd_id_div" style="display: @if($details->work_type_id == 'project' || $details->work_type_id == 'product') block @else none @endif;">
                      <div class="form-field">
                        <label for="project_rnd_id">Project Rnd </label>
                        <select class="form-input" id="project_rnd_id" name="project_rnd_id">
                            <option value="">Select</option>
                            @foreach($project_rnd_list as $value)
                              <option value="{{$value->id}}" @if($details->project_rnd_id == $value->id) selected @endif>{{$value->title}}</option>
                            @endforeach
                        </select>
                      </div>
                    </div>
                    <div class="col-sm-4" id="project_developent_id_div" style="display: @if($details->work_type_id == 'project' || $details->work_type_id == 'product') block @else none @endif;">
                      <div class="form-field">
                        <label for="project_developent_id">Project Development </label>
                        <select class="form-input" id="project_developent_id" name="project_developent_id">
                            <option value="">Select</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-sm-4" id="project_issue_id_div" style="display: @if($details->work_type_id == 'project' || $details->work_type_id == 'product') block @else none @endif;">
                      <div class="form-field">
                        <label for="project_issue_id">Project Issue </label>
                        <select class="form-input" id="project_issue_id" name="project_issue_id">
                            <option value="">Select</option>
                            @foreach($project_issue_list as $value)
                              <option value="{{$value->id}}" @if($details->project_issue_id == $value->id) selected @endif>{{$value->title}}</option>
                            @endforeach
                        </select>
                      </div>
                    </div>
                    <div class="col-sm-4" id="project_change_request_id_div" style="display: @if($details->work_type_id == 'project' || $details->work_type_id == 'product') block @else none @endif;">
                      <div class="form-field">
                        <label for="project_change_request_id">Project Change Request </label>
                        <select class="form-input" id="project_change_request_id" name="project_change_request_id">
                            <option value="">Select</option>
                            @foreach($project_change_request_list as $value)
                              <option value="{{$value->id}}" @if($details->project_change_request_id == $value->id) selected @endif>{{$value->title}}</option>
                            @endforeach
                        </select>
                      </div>
                    </div>
                    <div class="col-sm-4" id="training_id_div" style="display: @if($details->work_type_id == 'training') block @else none @endif;">
                      <div class="form-field">
                        <label for="training_id">Training</label>
                        <input type="hidden" name="training_id" id="training_id" value="{{$details->training_id}}">
                        <div class="form-input" id="training_id_btn_div" onclick="clickTraining('training_id');">
                          Select Training
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-4" id="rnd_id_div" style="display: @if($details->work_type_id == 'rnd') block @else none @endif;">
                      <div class="form-field">
                        <label for="rnd_id">RND </label>
                        <input type="hidden" name="rnd_id" id="rnd_id" value="{{$details->rnd_id}}">
                        <div class="form-input" id="rnd_id_btn_div" onclick="clickRnd('rnd_id');">
                          Select RND
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-4" id="activity_id_div" style="display: @if($details->work_type_id == 'activity') block @else none @endif;">
                      <div class="form-field">
                        <label for="activity_id">Activity</label>
                        <input type="hidden" name="activity_id" id="activity_id" value="{{$details->activity_id}}">
                        <div class="form-input" id="activity_id_btn_div" onclick="clickActivity('activity_id');">
                          Select Activity
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-4">
                      <div class="form-field">
                        <label for="time_sheet_type_id">Type <span class="text-danger">*</span></label>
                        <input type="hidden" name="time_sheet_type_id" id="time_sheet_type_id" value="{{$details->time_sheet_type_id}}">
                        <div class="form-input" id="time_sheet_type_id_div" onclick="clickTimeSheetType('time_sheet_type_id');">
                          @if(isset($details->time_sheet_type_name) && $details->time_sheet_type_name)
                            {{$details->time_sheet_type_name}}
                          @else
                            Select Type
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-4">
                      <div class="form-field">
                        <label for="sheet_date">Date <span class="text-danger">*</span></label>
                        <input class="form-input @if ($errors->has('sheet_date')) borderDanger @endif" id="sheet_date" type="text" name="sheet_date" placeholder="" value="{{$details->sheet_date}}" />
                      </div>
                    </div>
                    <div class="col-sm-2">
                      <div class="form-field">
                        <label for="hours">Hours <span class="text-danger">*</span></label>
                        <input type="hidden" name="hours" id="hours" value="{{$details->hours}}">
                        <div class="form-input" id="hours_div" onclick="clickHours('hours');">
                          @if(isset($details->hours) && $details->hours !== '')
                            {{ sprintf('%02d', $details->hours) }}
                          @else
                            Select Hours
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-2">
                      <div class="form-field">
                        <label for="minutes">Minutes <span class="text-danger">*</span></label>
                        <input type="hidden" name="minutes" id="minutes" value="{{$details->minutes}}">
                        <div class="form-input" id="minutes_div" onclick="clickMinutes('minutes');">
                          @if(isset($details->minutes) && $details->minutes !== '')
                            {{ sprintf('%02d', $details->minutes) }}
                          @else
                            Select Minutes
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="title">Title <span class="text-danger">*</span></label>
                        <input class="form-input @if ($errors->has('title')) borderDanger @endif" id="title" type="text" name="title" placeholder="" value="{{$details->title}}" />
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="description">Description <span class="text-danger">*</span></label>
                        <textarea class="form-input" id="description" name="description">{{$details->description}}</textarea>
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

    <!-- User Modal -->
    <div class="modal fade" id="userModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-user"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select User</h4>
                <p class="app-modal-subtitle">Choose a user from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search user..." name="userSearch" id="userSearch">
            </div>

            <input type="hidden" name="user_target" id="user_target" value="">

            <div class="app-modal-list">
              @foreach($user_list as $value)
                @php
                  $userName = (strtolower($value->title) != "other" && $value->title ? $value->title . ' ' : '') . $value->first_name . ' ' . $value->middle_name . ' ' . $value->last_name;
                @endphp
                <label class="app-modal-item user-item">
                  <span class="app-modal-item-name">{{trim($userName)}}</span>
                  <input type="radio" name="user_radio" id="u_{{$value->id}}" value="{{$value->id}}" @if($details->user_id == $value->id) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectUser();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Work Type Modal -->
    <div class="modal fade" id="workTypeModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-briefcase"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Work Type</h4>
                <p class="app-modal-subtitle">Choose a work type from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search work type..." name="wtSearch" id="wtSearch">
            </div>

            <input type="hidden" name="wt_target" id="wt_target" value="">

            <div class="app-modal-list">
              <label class="app-modal-item wt-item">
                <span class="app-modal-item-name">Project</span>
                <input type="radio" name="wt_radio" id="wt_project" value="project" data-label="Project" @if($details->work_type_id == 'project') checked @endif>
              </label>
              <label class="app-modal-item wt-item">
                <span class="app-modal-item-name">Product</span>
                <input type="radio" name="wt_radio" id="wt_product" value="product" data-label="Product" @if($details->work_type_id == 'product') checked @endif>
              </label>
              <label class="app-modal-item wt-item">
                <span class="app-modal-item-name">Training</span>
                <input type="radio" name="wt_radio" id="wt_training" value="training" data-label="Training" @if($details->work_type_id == 'training') checked @endif>
              </label>
              <label class="app-modal-item wt-item">
                <span class="app-modal-item-name">RND</span>
                <input type="radio" name="wt_radio" id="wt_rnd" value="rnd" data-label="RND" @if($details->work_type_id == 'rnd') checked @endif>
              </label>
              <label class="app-modal-item wt-item">
                <span class="app-modal-item-name">Activity</span>
                <input type="radio" name="wt_radio" id="wt_activity" value="activity" data-label="Activity" @if($details->work_type_id == 'activity') checked @endif>
              </label>
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectWorkType();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Project Modal -->
    <div class="modal fade" id="projectModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-diagram-project"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Project</h4>
                <p class="app-modal-subtitle">Choose a project from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search project..." name="projectSearch" id="projectSearch">
            </div>

            <input type="hidden" name="project_target" id="project_target" value="">

            <div class="app-modal-list">
              @foreach($project_list as $value)
                @php
                  $pName = ($value->project_type == "Project") ? $value->project_name : $value->product_name;
                @endphp
                <label class="app-modal-item project-item">
                  <span class="app-modal-item-name">{{$pName}}</span>
                  <input type="radio" name="project_radio" id="p_{{$value->id}}" value="{{$value->id}}" @if($details->project_id == $value->id) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectProject();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Product Modal -->
    <div class="modal fade" id="productModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-box"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Product</h4>
                <p class="app-modal-subtitle">Choose a product from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search product..." name="productSearch" id="productSearch">
            </div>

            <input type="hidden" name="product_target" id="product_target" value="">

            <div class="app-modal-list">
              @foreach($product_list as $value)
                @php
                  $prodName = ($value->project_type == "Project") ? $value->project_name : $value->product_name;
                @endphp
                <label class="app-modal-item product-item">
                  <span class="app-modal-item-name">{{$prodName}}</span>
                  <input type="radio" name="product_radio" id="prod_{{$value->id}}" value="{{$value->id}}" @if($details->project_id == $value->id) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectProduct();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Training Modal -->
    <div class="modal fade" id="trainingModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-graduation-cap"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Training</h4>
                <p class="app-modal-subtitle">Choose a training from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search training..." name="trSearch" id="trSearch">
            </div>

            <input type="hidden" name="tr_target" id="tr_target" value="">

            <div class="app-modal-list">
              @foreach($training_list as $value)
                <label class="app-modal-item tr-item">
                  <span class="app-modal-item-name">{{$value->title}}</span>
                  <input type="radio" name="tr_radio" id="tr_{{$value->id}}" value="{{$value->id}}" @if($details->training_id == $value->id) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectTraining();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- RND Modal -->
    <div class="modal fade" id="rndModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-flask"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select RND</h4>
                <p class="app-modal-subtitle">Choose an RND item from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search RND..." name="rndSearch" id="rndSearch">
            </div>

            <input type="hidden" name="rnd_target" id="rnd_target" value="">

            <div class="app-modal-list">
              @foreach($rnd_list as $value)
                <label class="app-modal-item rnd-item">
                  <span class="app-modal-item-name">{{$value->title}}</span>
                  <input type="radio" name="rnd_radio" id="rnd_{{$value->id}}" value="{{$value->id}}" @if($details->rnd_id == $value->id) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectRnd();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Activity Modal -->
    <div class="modal fade" id="activityModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-list-check"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Activity</h4>
                <p class="app-modal-subtitle">Choose an activity from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search activity..." name="actSearch" id="actSearch">
            </div>

            <input type="hidden" name="act_target" id="act_target" value="">

            <div class="app-modal-list">
              @foreach($activity_list as $value)
                <label class="app-modal-item act-item">
                  <span class="app-modal-item-name">{{$value->title}}</span>
                  <input type="radio" name="act_radio" id="act_{{$value->id}}" value="{{$value->id}}" @if($details->activity_id == $value->id) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectActivity();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Time Sheet Type Modal -->
    <div class="modal fade" id="timeSheetTypeModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-clock-rotate-left"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Type</h4>
                <p class="app-modal-subtitle">Choose a time sheet type from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search type..." name="tstSearch" id="tstSearch">
            </div>

            <input type="hidden" name="tst_target" id="tst_target" value="">

            <div class="app-modal-list">
              @foreach($time_sheet_type_list as $value)
                <label class="app-modal-item tst-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="tst_radio" id="tst_{{$value->id}}" value="{{$value->id}}" @if($details->time_sheet_type_id == $value->id) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectTimeSheetType();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Hours Modal -->
    <div class="modal fade" id="hoursModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-clock"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Hours</h4>
                <p class="app-modal-subtitle">Choose hours from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search hours..." name="hoursSearch" id="hoursSearch">
            </div>

            <input type="hidden" name="hours_target" id="hours_target" value="">

            <div class="app-modal-list">
              @for ($i = 0; $i <= 24; $i++)
                @php $hVal = sprintf('%02d', $i); @endphp
                <label class="app-modal-item hours-item">
                  <span class="app-modal-item-name">{{ $hVal }}</span>
                  <input type="radio" name="hours_radio" id="h_{{ $hVal }}" value="{{ $hVal }}" @if($details->hours == $hVal) checked @endif>
                </label>
              @endfor
            </div>
          </div>

          <div class="app-modal-footer">
            <button type="button" class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button type="button" class="btn-primary" onclick="selectHours();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Minutes Modal -->
    <div class="modal fade" id="minutesModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-clock"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Minutes</h4>
                <p class="app-modal-subtitle">Choose minutes from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search minutes..." name="minutesSearch" id="minutesSearch">
            </div>

            <input type="hidden" name="minutes_target" id="minutes_target" value="">

            <div class="app-modal-list">
              @for ($i = 0; $i <= 59; $i++)
                @php $mVal = sprintf('%02d', $i); @endphp
                <label class="app-modal-item minutes-item">
                  <span class="app-modal-item-name">{{ $mVal }}</span>
                  <input type="radio" name="minutes_radio" id="m_{{ $mVal }}" value="{{ $mVal }}" @if($details->minutes == $mVal) checked @endif>
                </label>
              @endfor
            </div>
          </div>

          <div class="app-modal-footer">
            <button type="button" class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button type="button" class="btn-primary" onclick="selectMinutes();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
    <script type="text/javascript">
        var user_list = <?php echo json_encode($user_list);?>;
        var project_list = <?php echo json_encode($project_list);?>;
        var product_list = <?php echo json_encode($product_list);?>;
        var training_list = <?php echo json_encode($training_list);?>;
        var rnd_list = <?php echo json_encode($rnd_list);?>;
        var activity_list = <?php echo json_encode($activity_list);?>;
        var time_sheet_type_list = <?php echo json_encode($time_sheet_type_list);?>;

        /* User Modal JS */
        function selectUser() {
            var target = document.getElementById('user_target').value;
            var selected = $('input[name="user_radio"]:checked');
            var val = selected.val();
            var details = user_list.find(item => item.id == val);

            if(details){
              var u_title = (details.title && details.title.toLowerCase() != 'other') ? details.title + ' ' : '';
              var u_name = u_title + (details.first_name || '') + ' ' + (details.middle_name || '') + ' ' + (details.last_name || '');
              document.getElementById(target+'_div').innerHTML = u_name.trim();
              document.getElementById(target).value = details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('userModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select user');
            }
        }

        function clickUser(index) {
            document.getElementById('user_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="user_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('userModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#userSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.user-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.user-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Work Type Modal JS */
        function selectWorkType() {
            var target = document.getElementById('wt_target').value;
            var selected = $('input[name="wt_radio"]:checked');
            var val = selected.val();
            var label = selected.data('label');

            if(val){
              document.getElementById(target+'_div').innerHTML = label;
              document.getElementById(target).value = val;
              changeWorkType();

              var modal = bootstrap.Modal.getInstance(document.getElementById('workTypeModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select work type');
            }
        }

        function clickWorkType(index) {
            document.getElementById('wt_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="wt_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('workTypeModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#wtSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.wt-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.wt-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Project Modal JS */
        function selectProject() {
            var target = document.getElementById('project_target').value;
            var selected = $('input[name="project_radio"]:checked');
            var val = selected.val();
            var details = project_list.find(item => item.id == val);

            if(details){
              var pName = (details.project_type == "Project") ? details.project_name : details.product_name;
              document.getElementById(target+'_btn_div').innerHTML = pName;
              document.getElementById(target).value = details.id;
              changeProject();

              var modal = bootstrap.Modal.getInstance(document.getElementById('projectModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select project');
            }
        }

        function clickProject(index) {
            document.getElementById('project_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="project_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('projectModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#projectSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.project-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.project-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Product Modal JS */
        function selectProduct() {
            var target = document.getElementById('product_target').value;
            var selected = $('input[name="product_radio"]:checked');
            var val = selected.val();
            var details = product_list.find(item => item.id == val);

            if(details){
              var prodName = (details.project_type == "Project") ? details.project_name : details.product_name;
              document.getElementById(target+'_btn_div').innerHTML = prodName;
              document.getElementById(target).value = details.id;
              changeProduct();

              var modal = bootstrap.Modal.getInstance(document.getElementById('productModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select product');
            }
        }

        function clickProduct(index) {
            document.getElementById('product_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="product_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('productModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#productSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.product-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.product-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Training Modal JS */
        function selectTraining() {
            var target = document.getElementById('tr_target').value;
            var selected = $('input[name="tr_radio"]:checked');
            var val = selected.val();
            var details = training_list.find(item => item.id == val);

            if(details){
              document.getElementById(target+'_btn_div').innerHTML = details.title;
              document.getElementById(target).value = details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('trainingModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select training');
            }
        }

        function clickTraining(index) {
            document.getElementById('tr_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="tr_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('trainingModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#trSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.tr-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.tr-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* RND Modal JS */
        function selectRnd() {
            var target = document.getElementById('rnd_target').value;
            var selected = $('input[name="rnd_radio"]:checked');
            var val = selected.val();
            var details = rnd_list.find(item => item.id == val);

            if(details){
              document.getElementById(target+'_btn_div').innerHTML = details.title;
              document.getElementById(target).value = details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('rndModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select RND');
            }
        }

        function clickRnd(index) {
            document.getElementById('rnd_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="rnd_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('rndModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#rndSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.rnd-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.rnd-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Activity Modal JS */
        function selectActivity() {
            var target = document.getElementById('act_target').value;
            var selected = $('input[name="act_radio"]:checked');
            var val = selected.val();
            var details = activity_list.find(item => item.id == val);

            if(details){
              document.getElementById(target+'_btn_div').innerHTML = details.title;
              document.getElementById(target).value = details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('activityModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select activity');
            }
        }

        function clickActivity(index) {
            document.getElementById('act_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="act_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('activityModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#actSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.act-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.act-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Time Sheet Type Modal JS */
        function selectTimeSheetType() {
            var target = document.getElementById('tst_target').value;
            var selected = $('input[name="tst_radio"]:checked');
            var val = selected.val();
            var details = time_sheet_type_list.find(item => item.id == val);

            if(details){
              document.getElementById(target+'_div').innerHTML = details.name;
              document.getElementById(target).value = details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('timeSheetTypeModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select type');
            }
        }

        function clickTimeSheetType(index) {
            document.getElementById('tst_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="tst_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('timeSheetTypeModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#tstSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.tst-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.tst-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        function changeWorkType(){
            var work_type_id = $('#work_type_id').val();
            $('#project_id_div').hide();
            $('#product_id_div').hide();
            $('#training_id_div').hide();
            $('#rnd_id_div').hide();
            $('#activity_id_div').hide();
            $('#project_version_id_div').hide();
            $('#project_module_id_div').hide();
            $('#project_rnd_id_div').hide();
            $('#project_developent_id_div').hide();
            $('#project_issue_id_div').hide();
            $('#project_change_request_id_div').hide();

            if(work_type_id == "project"){
                document.getElementById('project_id_div').style.display = "block";
                document.getElementById('project_version_id_div').style.display = "block";
                document.getElementById('project_module_id_div').style.display = "block";
                document.getElementById('project_rnd_id_div').style.display = "block";
                document.getElementById('project_developent_id_div').style.display = "block";
                document.getElementById('project_issue_id_div').style.display = "block";
                document.getElementById('project_change_request_id_div').style.display = "block";
            }else if(work_type_id == "product"){
                document.getElementById('product_id_div').style.display = "block";
                document.getElementById('project_version_id_div').style.display = "block";
                document.getElementById('project_module_id_div').style.display = "block";
                document.getElementById('project_rnd_id_div').style.display = "block";
                document.getElementById('project_developent_id_div').style.display = "block";
                document.getElementById('project_issue_id_div').style.display = "block";
                document.getElementById('project_change_request_id_div').style.display = "block";
            }else if(work_type_id == "training"){
                document.getElementById('training_id_div').style.display = "block";
            }else if(work_type_id == "rnd"){
                document.getElementById('rnd_id_div').style.display = "block";
            }else if(work_type_id == "activity"){
                document.getElementById('activity_id_div').style.display = "block";
            }
        }

        function changeProject() {
            var data = {};
            data.project_id = document.getElementById('project_id').value;

            $.get("{{route('common.version_list')}}", data)
              .done(function( response ) {
                response = JSON.parse(response);
                
                var role_modal_body = `<option value="">Select</option>`;
                response.result.forEach(function(val){
                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+val.version_name+`
                  </option>`
                });
                document.getElementById('project_version_id').innerHTML = role_modal_body;
              });
        }

        function changeProduct() {
            var data = {};
            data.project_id = document.getElementById('product_id').value;

            $.get("{{route('common.version_list')}}", data)
              .done(function( response ) {
                response = JSON.parse(response);
                
                var role_modal_body = `<option value="">Select</option>`;
                response.result.forEach(function(val){
                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+val.version_name+`
                  </option>`
                });
                document.getElementById('project_version_id').innerHTML = role_modal_body;
              });
        }

        function changeVersion() {
            var data = {};
            data.project_id = document.getElementById('product_id').value || document.getElementById('project_id').value;
            data.version_id = document.getElementById('project_version_id').value;

            $.get("{{route('common.modules_list')}}", data)
              .done(function( response ) {
                response = JSON.parse(response);
                
                var role_modal_body = `<option value="">Select</option>`;
                response.result.forEach(function(val){
                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+val.name+`
                  </option>`
                });
                document.getElementById('project_module_id').innerHTML = role_modal_body;
              });
        }

        function changeModule() {
            var data = {};
            data.project_id = document.getElementById('product_id').value || document.getElementById('project_id').value;
            data.version_id = document.getElementById('project_version_id').value;
            data.module_id = document.getElementById('project_module_id').value;

            $.get("{{route('common.project.rnd_list')}}", data)
              .done(function( response ) {
                response = JSON.parse(response);
                
                var role_modal_body = `<option value="">Select</option>`;
                response.result.forEach(function(val){
                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+val.title+`
                  </option>`
                });
                document.getElementById('project_rnd_id').innerHTML = role_modal_body;
              });

            $.get("{{route('common.project.issue_list')}}", data)
              .done(function( response ) {
                response = JSON.parse(response);
                
                var role_modal_body = `<option value="">Select</option>`;
                response.result.forEach(function(val){
                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+val.title+`
                  </option>`
                });
                document.getElementById('project_issue_id').innerHTML = role_modal_body;
              });

            $.get("{{route('common.project.change_request_list')}}", data)
              .done(function( response ) {
                response = JSON.parse(response);
                
                var role_modal_body = `<option value="">Select</option>`;
                response.result.forEach(function(val){
                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+val.title+`
                  </option>`
                });
                document.getElementById('project_change_request_id').innerHTML = role_modal_body;
              });
        }

        $('#sheet_date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });

        document.querySelectorAll('.status-radio-item input[type="radio"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.status-radio-item').forEach(function(item) {
                    item.classList.remove('active');
                });
                this.closest('.status-radio-item').classList.add('active');
            });
        });

        /* Hours Modal JS */
        function selectHours() {
            var target = document.getElementById('hours_target').value;
            var selected = $('input[name="hours_radio"]:checked');
            var val = selected.val();

            if(val !== undefined && val !== null && val !== ''){
              document.getElementById(target+'_div').innerHTML = val;
              document.getElementById(target).value = val;

              var modalEl = document.getElementById('hoursModal');
              var modal = bootstrap.Modal.getInstance(modalEl) || bootstrap.Modal.getOrCreateInstance(modalEl);
              if(modal) modal.hide();
            }else{
              alert('Please select hours');
            }
        }

        function clickHours(index) {
            document.getElementById('hours_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal !== undefined && currentVal !== null && currentVal !== ''){
                $('input[name="hours_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            var modalEl = document.getElementById('hoursModal');
            let modalObj = bootstrap.Modal.getOrCreateInstance(modalEl);
            modalObj.show();
        }

        $(document).on('keyup', '#hoursSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.hours-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.hours-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Minutes Modal JS */
        function selectMinutes() {
            var target = document.getElementById('minutes_target').value;
            var selected = $('input[name="minutes_radio"]:checked');
            var val = selected.val();

            if(val !== undefined && val !== null && val !== ''){
              document.getElementById(target+'_div').innerHTML = val;
              document.getElementById(target).value = val;

              var modalEl = document.getElementById('minutesModal');
              var modal = bootstrap.Modal.getInstance(modalEl) || bootstrap.Modal.getOrCreateInstance(modalEl);
              if(modal) modal.hide();
            }else{
              alert('Please select minutes');
            }
        }

        function clickMinutes(index) {
            document.getElementById('minutes_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal !== undefined && currentVal !== null && currentVal !== ''){
                $('input[name="minutes_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            var modalEl = document.getElementById('minutesModal');
            let modalObj = bootstrap.Modal.getOrCreateInstance(modalEl);
            modalObj.show();
        }

        $(document).on('keyup', '#minutesSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.minutes-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.minutes-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        function formValidation() {
            isReturn = true;
            var user_id = document.getElementById('user_id').value;
            var time_sheet_type_id = document.getElementById('time_sheet_type_id').value;
            var sheet_date = document.getElementById('sheet_date').value;
            var hours = document.getElementById('hours').value;
            var minutes = document.getElementById('minutes').value;
            var title = document.getElementById('title').value;

            if(user_id){
                document.getElementById('user_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('user_id_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(time_sheet_type_id){
                document.getElementById('time_sheet_type_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('time_sheet_type_id_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(sheet_date){
                document.getElementById('sheet_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('sheet_date').classList.add('dangerBoader');
                isReturn = false;
            }

            if(hours !== undefined && hours !== null && hours !== ''){
                document.getElementById('hours_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('hours_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(minutes !== undefined && minutes !== null && minutes !== ''){
                document.getElementById('minutes_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('minutes_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(title){
                document.getElementById('title').classList.remove('dangerBoader');
            }else{
                document.getElementById('title').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }
    </script>
@endsection