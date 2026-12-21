@extends('layouts.backend')


@section('css_after')
    <style type="text/css">
        
    </style>

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Activity</h2>
          <p>Edit and update activity details for your organization.</p>
          <div class="breadcrumb">Dashboard / Activity / Activity / Edit</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('activity.update')}}" method="post" enctype="multipart/form-data" onsubmit="return formValidation();">
          @csrf
            <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Edit Activity</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="type">Type <span class="req">*</span></label>
                        <input type="hidden" name="type" id="type" value="{{$details->type}}">
                        <div class="form-input" id="type_div" onclick="clickActivityType('type');">
                          @if(isset($details->type) && $details->type)
                            {{$details->type}}
                          @else
                            Select Type
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6" id="project_id_div" style="display:@if($details->type == 'PROJECT') block @else none @endif;">
                      <div class="form-field">
                        <label for="name">Project <span class="req">*</span></label>
                        <input type="hidden" name="type_id1" id="type_id1" value="@if($details->type == 'PROJECT') {{$details->type_id}} @endif">
                        <div class="form-input" id="type_id1_btn_div" onclick="clickProject('type_id1');">
                          @if(isset($details->type_name1) && $details->type_name1)
                            {{$details->type_name1}}
                          @else
                            Select Project
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6" id="product_id_div" style="display:@if($details->type == 'PRODUCT') block @else none @endif;">
                      <div class="form-field">
                        <label for="type_id2">Product <span class="req">*</span></label>
                        <input type="hidden" name="type_id2" id="type_id2" value="@if($details->type == 'PRODUCT') {{$details->type_id}} @endif">
                        <div class="form-input" id="type_id2_btn_div" onclick="clickProduct('type_id2');">
                          @if(isset($details->type_name2) && $details->type_name2)
                            {{$details->type_name2}}
                          @else
                            Select Product
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6" id="rnd_id_div" style="display:@if($details->type == 'RND') block @else none @endif;">
                      <div class="form-field">
                        <label for="type_id3">RND <span class="req">*</span></label>
                        <input type="hidden" name="type_id3" id="type_id3" value="@if($details->type == 'RND') {{$details->type_id}} @endif">
                        <div class="form-input" id="type_id3_btn_div" onclick="clickRnd('type_id3');">
                          @if(isset($details->type_name3) && $details->type_name3)
                            {{$details->type_name3}}
                          @else
                            Select RND
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6" id="estimation_id_div" style="display:@if($details->type == 'ESTIMATION') block @else none @endif;">
                      <div class="form-field">
                        <label for="type_id4">Estimation <span class="req">*</span></label>
                        <input type="hidden" name="type_id4" id="type_id4" value="@if($details->type == 'ESTIMATION') {{$details->type_id}} @endif">
                        <div class="form-input" id="type_id4_btn_div" onclick="clickEstimation('type_id4');">
                          @if(isset($details->type_name4) && $details->type_name4)
                            {{$details->type_name4}}
                          @else
                            Select Estimation
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6" id="hosting_id_div" style="display:@if($details->type == 'HOSTING') block @else none @endif;">
                      <div class="form-field">
                        <label for="type_id5">Hosting <span class="req">*</span></label>
                        <input type="hidden" name="type_id5" id="type_id5" value="@if($details->type == 'HOSTING') {{$details->type_id}} @endif">
                        <div class="form-input" id="type_id5_btn_div" onclick="clickHosting('type_id5');">
                          @if(isset($details->type_name5) && $details->type_name5)
                            {{$details->type_name5}}
                          @else
                            Select Hosting
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6" id="marketing_id_div" style="display:@if($details->type == 'MARKETING') block @else none @endif;">
                      <div class="form-field">
                        <label for="type_id6">Lead <span class="req">*</span></label>
                        <input type="hidden" name="type_id6" id="type_id6" value="@if($details->type == 'MARKETING') {{$details->type_id}} @endif">
                        <div class="form-input" id="type_id6_btn_div" onclick="clickLead('type_id6');">
                          @if(isset($details->type_name6) && $details->type_name6)
                            {{$details->type_name6}}
                          @else
                            Select Lead
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="title">Title <span class="req">*</span></label>
                        <input class="form-input" id="title" name="title" type="text" placeholder="" value="{{$details->title}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="date">Activity Date <span class="req">*</span></label>
                        <input class="form-input" id="date" name="date" type="text" placeholder="" value="{{$details->date}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="time">Activity Time <span class="req">*</span></label>
                        <input class="form-input" id="time" name="time" type="time" placeholder="" value="{{$details->time}}" />
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-field">
                        <label for="description">Description</label>
                        <textarea class="form-input" id="description" name="description" rows="4">{{$details->description}}</textarea>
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

    <!-- Activity Type Modal -->
    <div class="modal fade" id="activityTypeModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-list-check"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Activity Type</h4>
                <p class="app-modal-subtitle">Choose an activity type from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search type..." name="actTypeSearch" id="actTypeSearch">
            </div>

            <input type="hidden" name="activity_type_target" id="activity_type_target" value="">

            <div class="app-modal-list">
              <label class="app-modal-item act-type-item">
                <span class="app-modal-item-name">MARKETING</span>
                <input type="radio" name="act_type_radio" id="at_m" value="MARKETING" @if($details->type == 'MARKETING') checked @endif>
              </label>
              <label class="app-modal-item act-type-item">
                <span class="app-modal-item-name">PROJECT</span>
                <input type="radio" name="act_type_radio" id="at_p" value="PROJECT" @if($details->type == 'PROJECT') checked @endif>
              </label>
              <label class="app-modal-item act-type-item">
                <span class="app-modal-item-name">PRODUCT</span>
                <input type="radio" name="act_type_radio" id="at_pr" value="PRODUCT" @if($details->type == 'PRODUCT') checked @endif>
              </label>
              <label class="app-modal-item act-type-item">
                <span class="app-modal-item-name">ESTIMATION</span>
                <input type="radio" name="act_type_radio" id="at_e" value="ESTIMATION" @if($details->type == 'ESTIMATION') checked @endif>
              </label>
              <label class="app-modal-item act-type-item">
                <span class="app-modal-item-name">HOSTING</span>
                <input type="radio" name="act_type_radio" id="at_h" value="HOSTING" @if($details->type == 'HOSTING') checked @endif>
              </label>
              <label class="app-modal-item act-type-item">
                <span class="app-modal-item-name">RND</span>
                <input type="radio" name="act_type_radio" id="at_r" value="RND" @if($details->type == 'RND') checked @endif>
              </label>
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectActivityType();"><i class="fa-solid fa-check"></i> Select</button>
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
                <label class="app-modal-item project-item">
                  <span class="app-modal-item-name">{{$value->project_name}}</span>
                  <input type="radio" name="project_radio" id="p_{{$value->id}}" value="{{$value->id}}" @if($details->type == 'PROJECT' && $details->type_id == $value->id) checked @endif>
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
                <label class="app-modal-item product-item">
                  <span class="app-modal-item-name">{{$value->product_name}}</span>
                  <input type="radio" name="product_radio" id="prod_{{$value->id}}" value="{{$value->id}}" @if($details->type == 'PRODUCT' && $details->type_id == $value->id) checked @endif>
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
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="rnd_radio" id="rnd_{{$value->id}}" value="{{$value->id}}" @if($details->type == 'RND' && $details->type_id == $value->id) checked @endif>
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

    <!-- Estimation Modal -->
    <div class="modal fade" id="estimationModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-calculator"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Estimation</h4>
                <p class="app-modal-subtitle">Choose an estimation from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search estimation..." name="estSearch" id="estSearch">
            </div>

            <input type="hidden" name="est_target" id="est_target" value="">

            <div class="app-modal-list">
              @foreach($estimation_list as $value)
                <label class="app-modal-item est-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="est_radio" id="est_{{$value->id}}" value="{{$value->id}}" @if($details->type == 'ESTIMATION' && $details->type_id == $value->id) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectEstimation();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Hosting Modal -->
    <div class="modal fade" id="hostingModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-server"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Hosting</h4>
                <p class="app-modal-subtitle">Choose a hosting item from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search hosting..." name="hostSearch" id="hostSearch">
            </div>

            <input type="hidden" name="host_target" id="host_target" value="">

            <div class="app-modal-list">
              @foreach($hosting_list as $value)
                <label class="app-modal-item host-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="host_radio" id="host_{{$value->id}}" value="{{$value->id}}" @if($details->type == 'HOSTING' && $details->type_id == $value->id) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectHosting();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Lead Modal -->
    <div class="modal fade" id="leadModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-bullhorn"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Lead</h4>
                <p class="app-modal-subtitle">Choose a lead from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search lead..." name="leadSearch" id="leadSearch">
            </div>

            <input type="hidden" name="lead_target" id="lead_target" value="">

            <div class="app-modal-list">
              @foreach($lead_list as $value)
                <label class="app-modal-item lead-item">
                  <span class="app-modal-item-name">{{$value->client_name}}</span>
                  <input type="radio" name="lead_radio" id="lead_{{$value->id}}" value="{{$value->id}}" @if($details->type == 'MARKETING' && $details->type_id == $value->id) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectLead();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
    <script type="text/javascript">
        var project_list = <?php echo json_encode($project_list);?>;
        var product_list = <?php echo json_encode($product_list);?>;
        var rnd_list = <?php echo json_encode($rnd_list);?>;
        var estimation_list = <?php echo json_encode($estimation_list);?>;
        var hosting_list = <?php echo json_encode($hosting_list);?>;
        var lead_list = <?php echo json_encode($lead_list);?>;

        /* Activity Type Modal JS */
        function selectActivityType() {
            var target = document.getElementById('activity_type_target').value;
            var selected = $('input[name="act_type_radio"]:checked');
            var val = selected.val();

            if(val){
              document.getElementById(target+'_div').innerHTML = val;
              document.getElementById(target).value = val;
              changeType();

              var modal = bootstrap.Modal.getInstance(document.getElementById('activityTypeModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select type');
            }
        }

        function clickActivityType(index) {
            document.getElementById('activity_type_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="act_type_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('activityTypeModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#actTypeSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.act-type-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.act-type-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Project Modal JS */
        function selectProject() {
            var target = document.getElementById('project_target').value;
            var selected = $('input[name="project_radio"]:checked');
            var val = selected.val();
            var details = project_list.find(item => item.id == val);

            if(details){
              document.getElementById(target+'_btn_div').innerHTML = details.project_name;
              document.getElementById(target).value = details.id;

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
              document.getElementById(target+'_btn_div').innerHTML = details.product_name;
              document.getElementById(target).value = details.id;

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

        /* RND Modal JS */
        function selectRnd() {
            var target = document.getElementById('rnd_target').value;
            var selected = $('input[name="rnd_radio"]:checked');
            var val = selected.val();
            var details = rnd_list.find(item => item.id == val);

            if(details){
              document.getElementById(target+'_btn_div').innerHTML = details.name;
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

        /* Estimation Modal JS */
        function selectEstimation() {
            var target = document.getElementById('est_target').value;
            var selected = $('input[name="est_radio"]:checked');
            var val = selected.val();
            var details = estimation_list.find(item => item.id == val);

            if(details){
              document.getElementById(target+'_btn_div').innerHTML = details.name;
              document.getElementById(target).value = details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('estimationModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select estimation');
            }
        }

        function clickEstimation(index) {
            document.getElementById('est_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="est_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('estimationModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#estSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.est-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.est-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Hosting Modal JS */
        function selectHosting() {
            var target = document.getElementById('host_target').value;
            var selected = $('input[name="host_radio"]:checked');
            var val = selected.val();
            var details = hosting_list.find(item => item.id == val);

            if(details){
              document.getElementById(target+'_btn_div').innerHTML = details.name;
              document.getElementById(target).value = details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('hostingModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select hosting');
            }
        }

        function clickHosting(index) {
            document.getElementById('host_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="host_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('hostingModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#hostSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.host-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.host-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Lead Modal JS */
        function selectLead() {
            var target = document.getElementById('lead_target').value;
            var selected = $('input[name="lead_radio"]:checked');
            var val = selected.val();
            var details = lead_list.find(item => item.id == val);

            if(details){
              document.getElementById(target+'_btn_div').innerHTML = details.client_name;
              document.getElementById(target).value = details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('leadModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select lead');
            }
        }

        function clickLead(index) {
            document.getElementById('lead_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="lead_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('leadModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#leadSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.lead-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.lead-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        function changeType(){
            var type = $('#type').val();
            if(type == "PROJECT"){
                $('#project_id_div').show();
                $('#product_id_div').hide();
                $('#rnd_id_div').hide();
                $('#estimation_id_div').hide();
                $('#hosting_id_div').hide();
                $('#marketing_id_div').hide();
            }else if(type == "PRODUCT"){
                $('#product_id_div').show();
                $('#project_id_div').hide();
                $('#rnd_id_div').hide();
                $('#estimation_id_div').hide();
                $('#hosting_id_div').hide();
                $('#marketing_id_div').hide();
            }else if(type == "RND"){
                $('#rnd_id_div').show();
                $('#project_id_div').hide();
                $('#product_id_div').hide();
                $('#estimation_id_div').hide();
                $('#hosting_id_div').hide();
                $('#marketing_id_div').hide();
            }else if(type == "ESTIMATION"){
                $('#estimation_id_div').show();
                $('#project_id_div').hide();
                $('#product_id_div').hide();
                $('#rnd_id_div').hide();
                $('#hosting_id_div').hide();
                $('#marketing_id_div').hide();
            }else if(type == "HOSTING"){
                $('#hosting_id_div').show();
                $('#project_id_div').hide();
                $('#product_id_div').hide();
                $('#rnd_id_div').hide();
                $('#estimation_id_div').hide();
                $('#marketing_id_div').hide();
            }else if(type == "MARKETING"){
                $('#marketing_id_div').show();
                $('#project_id_div').hide();
                $('#product_id_div').hide();
                $('#rnd_id_div').hide();
                $('#estimation_id_div').hide();
                $('#hosting_id_div').hide();
            }else{
                $('#project_id_div').hide();
                $('#product_id_div').hide();
                $('#rnd_id_div').hide();
                $('#estimation_id_div').hide();
                $('#hosting_id_div').hide();
                $('#marketing_id_div').hide();
            }
        }

        $('#date').datepicker({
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

        function formValidation() {
            isReturn = true;
            var type = document.getElementById('type').value;
            var title = document.getElementById('title').value;
            var date = document.getElementById('date').value;

            if(type){
                document.getElementById('type_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('type_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(type == "PROJECT"){
                var type_id1 = document.getElementById('type_id1').value;
                if(type_id1){
                    document.getElementById('type_id1_btn_div').classList.remove('dangerBoader');
                }else{
                    document.getElementById('type_id1_btn_div').classList.add('dangerBoader');
                    isReturn = false;
                }
            }else if(type == "PRODUCT"){
                var type_id2 = document.getElementById('type_id2').value;
                if(type_id2){
                    document.getElementById('type_id2_btn_div').classList.remove('dangerBoader');
                }else{
                    document.getElementById('type_id2_btn_div').classList.add('dangerBoader');
                    isReturn = false;
                }
            }else if(type == "RND"){
                var type_id3 = document.getElementById('type_id3').value;
                if(type_id3){
                    document.getElementById('type_id3_btn_div').classList.remove('dangerBoader');
                }else{
                    document.getElementById('type_id3_btn_div').classList.add('dangerBoader');
                    isReturn = false;
                }
            }else if(type == "ESTIMATION"){
                var type_id4 = document.getElementById('type_id4').value;
                if(type_id4){
                    document.getElementById('type_id4_btn_div').classList.remove('dangerBoader');
                }else{
                    document.getElementById('type_id4_btn_div').classList.add('dangerBoader');
                    isReturn = false;
                }
            }else if(type == "HOSTING"){
                var type_id5 = document.getElementById('type_id5').value;
                if(type_id5){
                    document.getElementById('type_id5_btn_div').classList.remove('dangerBoader');
                }else{
                    document.getElementById('type_id5_btn_div').classList.add('dangerBoader');
                    isReturn = false;
                }
            }else if(type == "MARKETING"){
                var type_id6 = document.getElementById('type_id6').value;
                if(type_id6){
                    document.getElementById('type_id6_btn_div').classList.remove('dangerBoader');
                }else{
                    document.getElementById('type_id6_btn_div').classList.add('dangerBoader');
                    isReturn = false;
                }
            }

            if(title){
                document.getElementById('title').classList.remove('dangerBoader');
            }else{
                document.getElementById('title').classList.add('dangerBoader');
                isReturn = false;
            }

            if(date){
                document.getElementById('date').classList.remove('dangerBoader');
            }else{
                document.getElementById('date').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }
    </script>
@endsection