@extends('layouts.backend')


@section('css_after')
    <style type="text/css">
         /* Add new option */
        .add-option {
            margin: 9px 0 12px;
            border: 1px dashed #b58cff;
            border-radius: 6px;
            padding: 10px 12px;
            background: #fcfaff;
            display: flex;
            align-items: center;
            cursor: pointer;
            transition: .2s;
        }

        .add-option:hover {
            background: #f5efff;
        }

        .add-option-icon {
            width: 29px;
            height: 29px;
            border: 2px solid var(--primary);
            border-radius: 50%;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-size: 15px;
        }

        .add-option-title {
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .add-option-text {
            color: #96919e;
            font-size: 10px;
        }
    </style>

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Vendor</h2>
          <p>Edit and update vender details for your organization.</p>
          <div class="breadcrumb">Dashboard / Vendor / Vendor / Edit</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('vendors.update')}}" method="post" enctype="multipart/form-data" onsubmit="return formValidation();">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Edit Vendor</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="name">Vendor Name <span class="req">*</span></label>
                        <input type="text" class="form-input" id="name" name="name" value="{{$details->name}}">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="vendor_type_id">Vendor Type <span class="req">*</span></label>
                        <input type="hidden" name="vendor_type_id" id="vendor_type_id" value="{{$details->vendor_type_id}}">
                        <div class="form-input" id="vendor_type_id_div" onclick="clickVendorType('vendor_type_id');">
                          @if(isset($details->vendor_type_name) && $details->vendor_type_name)
                            {{$details->vendor_type_name}}
                          @else
                            Select Vendor Type
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="email">Email <span class="req">*</span></label>
                        <input type="text" class="form-input" id="email" name="email" value="{{$details->email}}">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="row g-4">
                        @php
                          $selectedCountry = $country_list->firstWhere('id', $details->country_id);
                          $selectedAltCountry = $country_list->firstWhere('id', $details->alt_country_id);
                        @endphp
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="country_id">Country <span class="req">*</span></label>
                            <input type="hidden" name="country_id" id="country_id" value="{{$details->country_id}}">
                            <div class="form-input" id="country_id_div" onclick="clickCountry('country_id');">
                              {{ $selectedCountry ? $selectedCountry->name : 'Select Country' }}
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="phone">Phone  <span class="req">*</span></label>
                            <input type="text" id="phone" name="phone" class="form-input" value="{{$details->phone}}">
                          </div>
                        </div>
                      </div>
                    </div>
                    
                    <div class="col-md-6">
                      <div class="row g-4">
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="alt_country_id">Country</label>
                            <input type="hidden" name="alt_country_id" id="alt_country_id" value="{{$details->alt_country_id}}">
                            <div class="form-input" id="alt_country_id_div" onclick="clickCountry('alt_country_id');">
                              {{ $selectedAltCountry ? $selectedAltCountry->name : 'Select Country' }}
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-field">
                            <label for="alt_phone">Alternative Phone</label>
                            <input type="text" id="alt_phone" name="alt_phone" class="form-input" value="{{$details->alt_phone}}">
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="associated_for">Associated For <span class="req">*</span></label>
                        <input type="text" id="associated_for" name="associated_for" class="form-input" value="{{$details->associated_for}}">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="associated_for">Assing User</label>
                        @php
                          $user_ids = explode(',',$details->assigned_user);
                        @endphp
                        <select class="form-control js-example-basic-multiple" name="users[]" multiple="multiple" style="width:100% !important;">
                              @foreach($user_list as $value)
                                <option value="{{$value->id}}" @if(in_array($value->id,$user_ids)) selected @endif>{{$value->first_name}} {{$value->last_name}}</option>
                              @endforeach
                        </select>
                      </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-field">
                            <label class="form-label" for="notes">Notes</label>
                            <textarea class="form-control" id="notes" name="notes">{{$details->notes}}</textarea>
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

    <!-- Vendor Type Modal -->
    <div class="modal fade" id="vendorTypeModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-store"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Vendor Type</h4>
                <p class="app-modal-subtitle">Choose a vendor type from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search vendor type..." name="vtSearch" id="vtSearch">
            </div>

            <input type="hidden" name="vt_target" id="vt_target" value="">

            <div class="app-modal-list" id="vendor_type_modal_list">
              @foreach($vendor_type_list as $value)
                <label class="app-modal-item vt-item">
                  <span class="app-modal-item-name">{{$value->type_name}}</span>
                  <input type="radio" name="vt_radio" id="vt_{{$value->id}}" value="{{$value->id}}" @if($details->vendor_type_id == $value->id) checked @endif>
                </label>
              @endforeach
            </div>
            <!-- Add New Option -->
            <div class="add-option" id="addNewOption" onclick="openAddDeploymentTargetModal();">
                <div class="add-option-icon">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <div>
                    <div class="add-option-title">
                        Add New Option
                    </div>
                    <div class="add-option-text">
                        Create a new category
                    </div>
                </div>
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectVendorType();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Add New Vendor Type Modal -->
    <div class="modal fade" id="openGoalModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
            <h4 class="modal-title" style="font-size: 20px; color:#fff;">Add New Vendor Type</h4>
          </div>
          <form onsubmit="return goalFormValidation();">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                  <label for="goal_name">Name <span class="text-danger">*</span></label>
                  <input class="form-control" id="goal_name" type="text" name="name" />
                </div>
                <div class="form-group">
                  <label for="goal_description">Description </label>
                  <input class="form-control" id="goal_description" type="text" name="description" />
                </div>

                <div>
                    <small class="text-danger" id="goal_modal_error"></small>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default" onclick="closeGoalModal();">Close</button>
              <button type="submit" class="btn btn-info">
                Save
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    @include('vendors.partials.country_modal')

@endsection


@section('js_after')
    <script type="text/javascript">
        var vendor_type_list = <?php echo json_encode($vendor_type_list);?>;

        /* Vendor Type Modal JS */
        function selectVendorType() {
            var target = document.getElementById('vt_target').value;
            var selected = $('input[name="vt_radio"]:checked');
            var val = selected.val();

            if(val == "0"){
              var modal = bootstrap.Modal.getInstance(document.getElementById('vendorTypeModal'));
              if(modal) modal.hide();
              changeGoal();
              return;
            }

            var details = vendor_type_list.find(item => item.id == val);

            if(details){
              document.getElementById(target+'_div').innerHTML = details.type_name;
              document.getElementById(target).value = details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('vendorTypeModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select vendor type');
            }
        }

        function clickVendorType(index) {
            document.getElementById('vt_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="vt_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('vendorTypeModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#vtSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.vt-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.vt-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        document.querySelectorAll('.status-radio-item input[type="radio"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.status-radio-item').forEach(function(item) {
                    item.classList.remove('active');
                });
                this.closest('.status-radio-item').classList.add('active');
            });
        });

        document.getElementById('phone').addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        document.getElementById('alt_phone').addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        var modalGoal;
        function closeGoalModal(){
            document.getElementById('vendor_type_id').value = "";
            document.getElementById('vendor_type_id_div').innerHTML = "Select Vendor Type";
            if(modalGoal) modalGoal.hide();
        }

        function changeGoal(){
            modalGoal = new bootstrap.Modal(document.getElementById('openGoalModal'));
            modalGoal.show();
        }

        function goalFormValidation() {
            $('#goal_modal_error').html("");
            var isReturn = true;
            var goal_name = document.getElementById('goal_name').value;
            var goal_description = document.getElementById('goal_description').value;
            var company_id = {{session()->get('pmz_user_company_id')}};
            var user_id = {{session()->get('pmz_user_id')}};

            if(goal_name){
                document.getElementById('goal_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('goal_name').classList.add('dangerBoader');
                isReturn = false;
            }
            
            if(isReturn){
                $.post("{{route('api.vendor_type.add')}}", {
                    company_id: company_id,
                    user_id: user_id,
                    goal_name: goal_name,
                    goal_description: goal_description
                }, function(response, status) {
                    if (status === "success") {
                        response = JSON.parse(response);
                        if(response.status == 200){
                            vendor_type_list = response.data;
                            let iHtml = '';
                            response.data.forEach(val => {
                                let checked = (val.id == response.latest_data.id) ? 'checked' : '';
                                iHtml += `<label class="app-modal-item vt-item">
                                            <span class="app-modal-item-name">${val.type_name}</span>
                                            <input type="radio" name="vt_radio" id="vt_${val.id}" value="${val.id}" ${checked}>
                                          </label>`;
                            });
                            iHtml += `<label class="app-modal-item vt-item text-primary fw-bold">
                                        <span class="app-modal-item-name"><i class="fa-solid fa-plus me-1"></i> Add New</span>
                                        <input type="radio" name="vt_radio" id="vt_0" value="0">
                                      </label>`;
                            $('#vendor_type_modal_list').html(iHtml);

                            document.getElementById('vendor_type_id').value = response.latest_data.id;
                            document.getElementById('vendor_type_id_div').innerHTML = response.latest_data.type_name;

                            if(modalGoal) modalGoal.hide();
                        }else{
                            $('#goal_modal_error').html(response.message);
                        }
                    }
                });
            }
            return false;
        }

        function formValidation() {
            isReturn = true;
            var name = document.getElementById('name').value;
            var vendor_type_id = document.getElementById('vendor_type_id').value;
            var email = document.getElementById('email').value;
            var country_id = document.getElementById('country_id').value;
            var phone = document.getElementById('phone').value;
            var alt_phone = document.getElementById('alt_phone').value;
            var associated_for = document.getElementById('associated_for').value;

            if(name){
                document.getElementById('name').classList.remove('dangerBoader');
            }else{
                document.getElementById('name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(vendor_type_id){
                document.getElementById('vendor_type_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('vendor_type_id_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(email){
                document.getElementById('email').classList.remove('dangerBoader');
            }else{
                document.getElementById('email').classList.add('dangerBoader');
                isReturn = false;
            }

            if (country_id) {
                document.getElementById('country_id_div').classList.remove('dangerBoader');
            } else {
                document.getElementById('country_id_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(phone){
                if (phone.length < 6 || phone.length > 15) {
                    document.getElementById('phone').classList.add('dangerBoader');
                    isReturn = false;
                }else{
                    document.getElementById('phone').classList.remove('dangerBoader');
                }
            }else{
                document.getElementById('phone').classList.add('dangerBoader');
                isReturn = false;
            }

            if(alt_phone){
                if (alt_phone.length < 6 || alt_phone.length > 15) {
                    document.getElementById('alt_phone').classList.add('dangerBoader');
                    isReturn = false;
                }else{
                    document.getElementById('alt_phone').classList.remove('dangerBoader');
                }
            }

            if(associated_for){
                document.getElementById('associated_for').classList.remove('dangerBoader');
            }else{
                document.getElementById('associated_for').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }

        $(document).ready(function() {
            $('.js-example-basic-multiple').select2();
        });
    </script>
    @include('vendors.partials.country_modal_script')
@endsection