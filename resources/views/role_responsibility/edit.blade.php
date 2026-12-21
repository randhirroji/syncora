@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Responsibility</h2>
          <p>Update and manage responsibility details for roles within your organization.</p>
          <div class="breadcrumb">Dashboard / Roles & Responsibilities / Edit Responsibility</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('role_responsibility.update')}}" method="post" enctype="multipart/form-data" onsubmit="return formValidation();">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Responsibility Information</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="user_role_type_id">Role Categories <span class="req">*</span></label>
                        <input type="hidden" name="user_role_type_id" id="user_role_type_id" value="{{$details->user_role_type_id}}">
                        <div class="form-input" id="user_role_type_id_div" onclick="clickRoleCategory('user_role_type_id');">
                          @if(isset($details->user_role_type_name) && $details->user_role_type_name)
                            {{$details->user_role_type_name}}
                          @else
                            Select Role Category
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="name">Name <span class="req">*</span></label>
                        <input type="text" class="form-input" id="name" name="name" value="{{$details->name}}">
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-field">
                        <label for="responsibilities_id">Measurement Metrics <span class="req">*</span></label>
                        <div id="responsibilities_div">
                          @foreach($role_metric_list as $key => $value)
                            <div class="responsibility-row @if($key) mt-2 @endif" id="responsibility_row_{{$key}}">
                              <div class="responsibility-input-group">
                                <input class="form-input" id="responsibilities_id_{{$key}}" name="responsibilities_id[{{$key}}]" type="text" value="{{$value->name}}">
                                @if($key)
                                  <button type="button" class="btn-remove-row" onclick="$('#responsibility_row_{{$key}}').remove()" title="Remove">
                                    <i class="fa-solid fa-trash-can"></i>
                                  </button>
                                @else
                                  <button type="button" class="btn-add-row" onclick="addMoreResponsibilities();" title="Add More">
                                    <i class="fa-solid fa-plus"></i>
                                  </button>
                                @endif
                              </div>
                            </div>
                          @endforeach
                        </div>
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

    <!-- Role Category Modal -->
    <div class="modal fade" id="roleCategoryModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-layer-group"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Role Category</h4>
                <p class="app-modal-subtitle">Choose a role category from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search category..." name="roleCategorySearch" id="roleCategorySearch">
            </div>

            <input type="hidden" name="role_category_type" id="role_category_type" value="">

            <div class="app-modal-list">
              @foreach($user_role_type_list as $value)
                <label class="app-modal-item role-category-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="role_category_radio" id="rc_{{$value->id}}" value="{{$value->id}}" @if($details->user_role_type_id == $value->id) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectRoleCategory();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')

    <script type="text/javascript">
        var role_categories = <?php echo json_encode($user_role_type_list);?>;

        /* Role Category Modal JS */
        function selectRoleCategory() {
            var rc_type = document.getElementById('role_category_type').value;
            var selected = $('input[name="role_category_radio"]:checked');
            var rc = selected.val();
            var rc_details = role_categories.find(item => item.id == rc);

            if(rc_details){
              document.getElementById(rc_type+'_div').innerHTML = rc_details.name;
              document.getElementById(rc_type).value = rc_details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('roleCategoryModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select role category');
            }
        }

        function clickRoleCategory(index) {
            document.getElementById('role_category_type').value = index;
            let modalObj = new bootstrap.Modal(document.getElementById('roleCategoryModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#roleCategorySearch', function () {
            var value = $(this).val().toLowerCase();
            $('.role-category-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.role-category-item', function () {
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

        var indexM = {{count($role_metric_list)}};
        function addMoreResponsibilities(){
            var iHtml = `<div class="responsibility-row mt-2" id="responsibility_row_${indexM}">
                            <div class="responsibility-input-group">
                              <input class="form-input" id="responsibilities_id_${indexM}" name="responsibilities_id[${indexM}]" type="text">
                              <button type="button" class="btn-remove-row" onclick="$('#responsibility_row_${indexM}').remove()" title="Remove">
                                <i class="fa-solid fa-trash-can"></i>
                              </button>
                            </div>
                          </div>`;

            $('#responsibilities_div').append(iHtml);
            indexM = indexM + 1;
        }

        function formValidation() {
            isReturn = true;
            var user_role_type_id = document.getElementById('user_role_type_id').value;
            var name = document.getElementById('name').value;

            if(user_role_type_id){
                document.getElementById('user_role_type_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('user_role_type_id_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(name){
                document.getElementById('name').classList.remove('dangerBoader');
            }else{
                document.getElementById('name').classList.add('dangerBoader');
                isReturn = false;
            }

            var responsibilities = [];

            $('#responsibilities_div input[type="text"]').each(function () {
                var value = $(this).val();
                if (value) {
                    if (!responsibilities.includes(value)) {
                        responsibilities.push(value);
                        $(this).removeClass('dangerBoader');
                    } else {
                        $(this).addClass('dangerBoader');
                        isReturn = false; // duplicate value found
                    }
                } else {
                    $(this).addClass('dangerBoader');
                    isReturn = false; // empty selection
                }
            });
            return isReturn;
        }

        var description = "";
        ClassicEditor
            .create(document.querySelector('#description'))
            .then( editor => {
                description = editor;
            } )
            .catch(error => {
                console.error(error);
            });
    </script>
@endsection
