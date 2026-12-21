@extends('layouts.backend')

@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
            <h2>Edit Role</h2>
            <p>Update and configure role details and permissions for your organization.</p>
            <div class="breadcrumb">Dashboard / User Role / Edit Role</div>
        </div>
    </section>

    <section class="company-profile-content">
        <form action="{{ route('user_role.update') }}" method="post" onsubmit="return formValidation();">
            @csrf
            <input type="hidden" name="id" id="id" value="{{$role->id}}">
            <div class="row g-4">
                <div class="col-xl-12">
                    <div class="s-card form-card">
                        <h3>Role Information</h3>
                        <div class="form-grid">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="name">Role Name <span class="req">*</span></label>
                                        <input type="text" class="form-input" id="name" name="name" value="{{ $role->name }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="user_role_type_id">Role Categories <span class="req">*</span></label>
                                        <select class="form-input js-example-basic-multiple" multiple="multiple" id="user_role_type_id" name="user_role_type_id[]" onchange="changeRoleCategories();">
                                            @foreach($user_role_type_list as $value)
                                                <option value="{{$value->id}}" {{$value->selected}}>{{$value->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-field">
                                        <label for="responsibilities_id">Responsibilities <span class="req">*</span></label>
                                        <div id="responsibilities_div">
                                            @foreach($user_role_user_role_type_list as $key=>$value)
                                                @php
                                                    $selected_resp_name = $value->user_role_detail_name ? $value->user_role_detail_name : 'Select Responsibility';
                                                @endphp
                                                <div class="responsibility-row @if($key) mt-2 @endif" id="responsibility_row_{{$key}}">
                                                    <div class="responsibility-input-group d-flex gap-2 align-items-center">
                                                        <input type="hidden" name="responsibilities_id[{{$key}}]" id="responsibilities_id_{{$key}}" value="{{$value->user_role_detail_id}}">
                                                        <div class="form-input flex-grow-1" id="responsibilities_id_{{$key}}_div" onclick="clickResponsibility('responsibilities_id_{{$key}}');">
                                                            {{$selected_resp_name}}
                                                        </div>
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
                                        <textarea class="form-input" id="description" name="description" rows="4">{{ $role->description }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-12">
                    <div class="s-card form-card">
                        <h3>Permission List</h3>
                        <div class="form-grid">
                            <div class="row g-4">
                                <div class="col-md-12">
                                    @foreach($list as $result)
                                        <div class="permission-category">
                                            <div class="permission-category-header">
                                                <input class="menucheck" type="checkbox" name="permission[{{ $result->id }}]" id="permission_{{ $result->id }}" value="{{ $result->id }}" {{ isset($permissions[$result->id]) ? 'checked' : '' }}>
                                                <label for="permission_{{ $result->id }}">{{ $result->name }}</label>
                                            </div>
                                            <div class="permission-items" id="div_list_{{$result->id}}">
                                                @foreach($result->list as $value)
                                                    <div class="permission-item">
                                                        <div class="permission-item-name">{{ $value->name }}</div>
                                                        <div class="permission-item-actions" id="submenu_{{ $result->id }}">
                                                            @if($value->is_list)
                                                            <div class="permission-checkbox">
                                                                <input type="checkbox" name="permission_list[{{ $value->id }}]" id="permission_list_{{ $value->id }}" value="{{ $value->id }}" {{ isset($permissions[$value->id]) && $permissions[$value->id]->is_list ? 'checked' : '' }}>
                                                                <label for="permission_list_{{ $value->id }}">List</label>
                                                            </div>
                                                            @endif
                                                            @if($value->is_add)
                                                            <div class="permission-checkbox">
                                                                <input type="checkbox" name="permission_add[{{ $value->id }}]" id="permission_add_{{ $value->id }}" value="{{ $value->id }}" {{ isset($permissions[$value->id]) && $permissions[$value->id]->is_add ? 'checked' : '' }}>
                                                                <label for="permission_add_{{ $value->id }}">Add</label>
                                                            </div>
                                                            @endif
                                                            @if($value->is_edit)
                                                            <div class="permission-checkbox">
                                                                <input type="checkbox" name="permission_edit[{{ $value->id }}]" id="permission_edit_{{ $value->id }}" value="{{ $value->id }}" {{ isset($permissions[$value->id]) && $permissions[$value->id]->is_edit ? 'checked' : '' }}>
                                                                <label for="permission_edit_{{ $value->id }}">Edit</label>
                                                            </div>
                                                            @endif
                                                            @if($value->is_delete)
                                                            <div class="permission-checkbox">
                                                                <input type="checkbox" name="permission_delete[{{ $value->id }}]" id="permission_delete_{{ $value->id }}" value="{{ $value->id }}" {{ isset($permissions[$value->id]) && $permissions[$value->id]->is_delete ? 'checked' : '' }}>
                                                                <label for="permission_delete_{{ $value->id }}">Delete</label>
                                                            </div>
                                                            @endif
                                                            @if($value->is_export)
                                                            <div class="permission-checkbox">
                                                                <input type="checkbox" name="permission_export[{{ $value->id }}]" id="permission_export_{{ $value->id }}" value="{{ $value->id }}" {{ isset($permissions[$value->id]) && $permissions[$value->id]->is_export ? 'checked' : '' }}>
                                                                <label for="permission_export_{{ $value->id }}">Export</label>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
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

    <!-- Responsibility Modal -->
    <div class="modal fade" id="responsibilityModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-list-check"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Responsibility</h4>
                <p class="app-modal-subtitle">Choose a responsibility from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search responsibility..." name="respSearch" id="respSearch">
            </div>

            <input type="hidden" name="resp_target" id="resp_target" value="">

            <div class="app-modal-list" id="responsibility_list_container">
              @foreach($user_role_detail_list as $val)
                <label class="app-modal-item resp-item">
                  <span class="app-modal-item-name">{{$val->name}}</span>
                  <input type="radio" name="resp_radio" id="res_{{$val->id}}" value="{{$val->id}}">
                </label>
              @endforeach
            </div>
            <!-- Add New Option -->
            <div class="add-option" id="addNewResponsibilityOption" onclick="openAddResponsibilityModal();">
                <div class="add-option-icon">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <div>
                    <div class="add-option-title">
                        Add New Option
                    </div>
                    <div class="add-option-text">
                        Create a new responsibility
                    </div>
                </div>
            </div>
          </div>

          <div class="app-modal-footer">
            <button type="button" class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button type="button" class="btn-primary" onclick="selectResponsibility();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    @include('user_role.partials.responsibility_add_modal')

@endsection

@section('js_after')
    <script type="text/javascript">
        var responsibilities_data = <?php echo json_encode($user_role_detail_list);?>;
        var indexM = {{count($user_role_user_role_type_list)}};

        $(document).ready(function() {
            $('.js-example-basic-multiple').select2({
                placeholder: "Select options",
                allowClear: true
            });

            $('.menucheck').on('change', function() {
                var submenuId = $(this).attr('id').replace('permission_', '');
                var permission = $(this).prop('checked');
                var checkboxes = $('#div_list_'+submenuId).find('input[type="checkbox"]');
                checkboxes.each(function() {
                    if(permission){
                        $(this).prop('checked', true);
                    }else{
                        $(this).prop('checked', false);
                    }
                });
            });
        });

        function addMoreResponsibilities(){
            var iHtml = `<div class="responsibility-row mt-2" id="responsibility_row_${indexM}">
                            <div class="responsibility-input-group d-flex gap-2 align-items-center">
                                <input type="hidden" name="responsibilities_id[${indexM}]" id="responsibilities_id_${indexM}" value="">
                                <div class="form-input flex-grow-1" id="responsibilities_id_${indexM}_div" onclick="clickResponsibility('responsibilities_id_${indexM}');">
                                    Select Responsibility
                                </div>
                                <button type="button" class="btn-remove-row" onclick="$('#responsibility_row_${indexM}').remove()" title="Remove">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        </div>`;

            $('#responsibilities_div').append(iHtml);
            indexM = indexM + 1;
        }

        function changeRoleCategories(){
            var selectedValues = $('#user_role_type_id').val();
            if(!selectedValues || selectedValues.length == 0){
                responsibilities_data = [];
                $('#responsibility_list_container').html('<div class="p-3 text-muted">Please select Role Categories first.</div>');
                return;
            }
            
            var data = {};
            data.user_role_type_id = selectedValues.join(", ");
            $.get("{{route('common.user_role_detail_list')}}", data)
              .done(function( response ) {
                response = JSON.parse(response);
                responsibilities_data = response.result;
                
                var rHtml = '';
                response.result.forEach(function(val){
                    rHtml += `<label class="app-modal-item resp-item">
                        <span class="app-modal-item-name">${val.name}</span>
                        <input type="radio" name="resp_radio" id="res_${val.id}" value="${val.id}">
                      </label>`;
                });
                if(!rHtml) rHtml = '<div class="p-3 text-muted">No responsibilities found.</div>';
                $('#responsibility_list_container').html(rHtml);
              });
        }

        /* Responsibility Modal JS */
        function selectResponsibility() {
            var target = document.getElementById('resp_target').value;
            var selected = $('input[name="resp_radio"]:checked');
            var val = selected.val();
            var details = responsibilities_data.find(item => item.id == val);

            if(details){
              document.getElementById(target+'_div').innerHTML = details.name;
              document.getElementById(target).value = details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('responsibilityModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select responsibility');
            }
        }

        function clickResponsibility(index) {
            var selectedValues = $('#user_role_type_id').val();
            if(!selectedValues || selectedValues.length == 0){
                alert("Please select Role Categories first");
                return;
            }
            document.getElementById('resp_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="resp_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('responsibilityModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#respSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.resp-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.resp-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        function formValidation() {
            isReturn = true;
            var name = document.getElementById('name').value;

            if(name){
                document.getElementById('name').classList.remove('dangerBoader');
            }else{
                document.getElementById('name').classList.add('dangerBoader');
                isReturn = false;
            }
            var user_role_type_id = $('#user_role_type_id').val();

            if(user_role_type_id && user_role_type_id.length > 0){
                document.getElementById('user_role_type_id').parentElement.querySelector('.select2-selection--multiple').classList.remove('dangerBoader');
            }else{
                document.getElementById('user_role_type_id').parentElement.querySelector('.select2-selection--multiple').classList.add('dangerBoader');
                isReturn = false;
            }
            
            var responsibilities = [];

            $('#responsibilities_div input[type="hidden"]').each(function () {
                var value = $(this).val();
                var divId = $(this).attr('id') + '_div';
                if (value) {
                    if (!responsibilities.includes(value)) {
                        responsibilities.push(value);
                        $('#' + divId).removeClass('dangerBoader');
                    } else {
                        $('#' + divId).addClass('dangerBoader');
                        isReturn = false; // duplicate value found
                    }
                } else {
                    $('#' + divId).addClass('dangerBoader');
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
    @include('user_role.partials.responsibility_add_js')
@endsection