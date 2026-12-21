@extends('layouts.backend')

@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
            <h2>Edit Role</h2>
            <p>Update and configure role details and permissions for your organization.</p>
            <div class="breadcrumb">Dashboard / Projects / Edit Role</div>
        </div>
    </section>

    <section class="company-profile-content">
        <form action="{{ route('roles.update') }}" method="post" onsubmit="return formValidation();">
            @csrf
            <input type="hidden" name="id" id="id" value="{{$details->id}}">
            <div class="row g-4">
                <div class="col-xl-12">
                    <div class="s-card form-card">
                        <h3>Role Information</h3>
                        <div class="form-grid">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="name">Role Name <span class="req">*</span></label>
                                        <input type="text" class="form-input" id="name" name="name" value="{{ $details->role_name }}">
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
                                        <div class="permission-category">
                                            <div class="permission-category-header">
                                                <input class="menucheck" type="checkbox" name="permission" id="permission_1" value="1">
                                                <label for="permission_1">Project Permission</label>
                                            </div>
                                            <div class="permission-items" id="div_list_1">
                                                @foreach($list as $value)
                                                    <div class="permission-item">
                                                        <div class="permission-item-name">{{ $value->name }}</div>
                                                        <div class="permission-item-actions" id="submenu_1">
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
                                                            @if($value->is_reorder)
                                                            <div class="permission-checkbox">
                                                                <input type="checkbox" name="permission_reorder[{{ $value->id }}]" id="permission_reorder_{{ $value->id }}" value="{{ $value->id }}" {{ isset($permissions[$value->id]) && $permissions[$value->id]->is_reorder ? 'checked' : '' }}>
                                                                <label for="permission_reorder_{{ $value->id }}">Reorder</label>
                                                            </div>
                                                            @endif
                                                            @if($value->is_copy)
                                                            <div class="permission-checkbox">
                                                                <input type="checkbox" name="permission_copy[{{ $value->id }}]" id="permission_copy_{{ $value->id }}" value="{{ $value->id }}" {{ isset($permissions[$value->id]) && $permissions[$value->id]->is_copy ? 'checked' : '' }}>
                                                                <label for="permission_copy_{{ $value->id }}">Copy</label>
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
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-12">
                    <div class="s-card form-card">
                        <h3>Status</h3>
                        <div class="form-grid">
                            <div class="row g-4">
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
@endsection

@section('js_after')
    
    <script>

        document.querySelectorAll('.status-radio-item input[type="radio"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.status-radio-item').forEach(function(item) {
                    item.classList.remove('active');
                });
                this.closest('.status-radio-item').classList.add('active');
            });
        });
        $(document).ready(function() {

            $('.menucheck').on('change', function() {

                var submenuId = $(this).attr('id').replace('permission_', ''); // Extract submenu ID
                // alert(submenuId);
                //$('#submenu_' + submenuId + ' input[type="checkbox"]').prop('disabled', !this.checked);
                console.log();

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
    </script>
    <script type="text/javascript">
        function formValidation() {
            isReturn = true;
            var name = document.getElementById('name').value;

            if(name){
                document.getElementById('name').classList.remove('dangerBoader');
            }else{
                document.getElementById('name').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }
    </script>
@endsection