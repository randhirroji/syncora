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
          <h2>Edit Business Document</h2>
          <p>Edit and update business document report details for your organization.</p>
          <div class="breadcrumb">Dashboard / Business Document / Edit Business Document</div>
        </div>
    </section>

    <section class="company-profile-content">
        <form action="{{route('business_document.update')}}" method="post" onsubmit="return formValidation();">
            @csrf
            <input type="hidden" name="id" value="{{$details->id}}">
            <div class="row g-4">
                <div class="col-xl-12">
                    <div class="s-card form-card">
                        <h3>Business Document Details</h3>
                        <div class="form-grid">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="title">Title <span class="req">*</span></label>
                                        <input type="text" class="form-input" id="title" name="title" value="{{$details->title}}" placeholder="Enter business document title">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                  <div class="form-field">
                                      <label for="category">Category </label>
                                      <div id="category_inputs">
                                        @foreach($dt_ids as $catId)
                                          @if($catId)
                                            <input type="hidden" name="categorys[]" value="{{$catId}}">
                                          @endif
                                        @endforeach
                                      </div>
                                      <div class="form-input" id="category_div" style="cursor: pointer;" onclick="clickDeploymentTarget('category');">
                                        @if(isset($details->category_names) && $details->category_names)
                                          {{$details->category_names}}
                                        @else
                                          Select Category
                                        @endif
                                      </div>
                                  </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-field">
                                        <label for="link">Document Link</label>
                                        <input type="text" class="form-input" id="link" name="link" value="{{$details->link}}" placeholder="Enter document link">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-field">
                                        <label for="description">Description</label>
                                        <textarea class="form-input" id="description" name="description" rows="4">{{$details->description}}</textarea>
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

    <!-- Deployment Target Modal -->
    <div class="modal fade" id="deploymentTargetModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-server"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Category</h4>
                <p class="app-modal-subtitle">Choose category from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search category..." name="dtSearch" id="dtSearch">
            </div>

            <div class="app-modal-list" id="dt_modal_list">
              @foreach($business_document_category_list as $value)
                <label class="app-modal-item dt-item d-flex justify-content-between align-items-center">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="checkbox" class="form-check-input dt-chk" value="{{$value->id}}" data-name="{{$value->name}}"  @if(in_array($value->id, $dt_ids)) checked @endif>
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
                        Create a new country/option
                    </div>

                </div>

            </div>
          </div>

          <div class="app-modal-footer">
            <button type="button" class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button type="button" class="btn-primary" onclick="selectDeploymentTarget();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div><!-- Modal to Add New Goal -->
    <div class="modal fade" id="addDeploymentTargetModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-bullseye"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Add New Category</h4>
                <p class="app-modal-subtitle">Create a new category.</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" onclick="closeGoalModal();">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form onsubmit="return goalFormValidation();">
            @csrf
            <div class="app-modal-body">
              <div class="form-field">
                <label for="name">Name <span class="req">*</span></label>
                <input class="form-input" id="name" type="text" name="name" placeholder="Enter name" />
              </div>
              <div class="app-modal-error" id="goal_modal_error"></div>
            </div>
            <div class="app-modal-footer login-location-actions">
              <button type="button" class="login-error-btn-outline" onclick="closeGoalModal();">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
    
    <script type="text/javascript">
        function openAddDeploymentTargetModal() {
            $('#goal_modal_error').html('');
            document.getElementById('name').classList.remove('dangerBoader');
            document.getElementById('name').value = "";
            const modalElement = document.getElementById('deploymentTargetModal');
            const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
            modal.hide();

            const modalObj1 = bootstrap.Modal.getOrCreateInstance(document.getElementById('addDeploymentTargetModal'));
            modalObj1.show();
        }
        function closeGoalModal() {
            const modalElement = document.getElementById('addDeploymentTargetModal');
            const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
            modal.hide();

            const modalObj1 = bootstrap.Modal.getOrCreateInstance(document.getElementById('deploymentTargetModal'));
            modalObj1.show();
        }

        function goalFormValidation(){
            var isReturn = true;
            var name = document.getElementById('name').value.trim();
            var company_id = {{ session()->get('pmz_user_company_id') ?: 'null' }};
            if(name){
                document.getElementById('name').classList.remove('dangerBoader');
            }else{
                document.getElementById('name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(isReturn){
                var checkedIds = [];
                $('.dt-chk:checked').each(function() {
                    checkedIds.push(String($(this).val()));
                });

                $.post("{{route('api.business_document_category.add')}}", {
                    _token: "{{ csrf_token() }}",
                    name: name,
                    company_id: company_id
                }, function(response, status) {
                    if (status === "success") {
                        response = typeof response === 'string' ? JSON.parse(response) : response;
                        if(response.status == 200){
                            if (response.latest_data && response.latest_data.id) {
                                checkedIds.push(String(response.latest_data.id));
                            }
                            var listEl = $('#dt_modal_list').empty();
                            response.data.forEach(val => {
                                var isChecked = checkedIds.indexOf(String(val.id)) !== -1;
                                var label = $('<label class="app-modal-item dt-item d-flex justify-content-between align-items-center"></label>');
                                $('<span class="app-modal-item-name"></span>').text(val.name).appendTo(label);
                                $('<input type="checkbox" class="form-check-input dt-chk">')
                                    .val(val.id)
                                    .attr('data-name', val.name)
                                    .prop('checked', isChecked)
                                    .appendTo(label);
                                listEl.append(label);
                            });
                            bootstrap.Modal.getOrCreateInstance(document.getElementById('addDeploymentTargetModal')).hide();
                            bootstrap.Modal.getOrCreateInstance(document.getElementById('deploymentTargetModal')).show();
                        }else{
                            $('#goal_modal_error').html(response.message);
                        }
                    }
                }).fail(function() {
                    $('#goal_modal_error').html('Failed to save category. Please try again.');
                });
            }

            return false;
        }

        /* Deployment Target Modal JS */
        function selectDeploymentTarget() {
            var selectedNames = [];
            var inputsHtml = '';

            $('.dt-chk:checked').each(function() {
                var id = $(this).val();
                var name = $(this).attr('data-name') || $(this).closest('.dt-item').find('.app-modal-item-name').text().trim();
                selectedNames.push(name);
                inputsHtml += `<input type="hidden" name="categorys[]" value="${id}">`;
            });

            $('#category_inputs').html(inputsHtml);

            if(selectedNames.length > 0){
                $('#category_div').text(selectedNames.join(', '));
            }else{
                $('#category_div').text('Select Category');
            }

            var modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('deploymentTargetModal'));
            modal.hide();
        }

        function clickDeploymentTarget(index) {
            let modalObj = bootstrap.Modal.getOrCreateInstance(document.getElementById('deploymentTargetModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#dtSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.dt-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });
    </script>
    <script type="text/javascript">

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
            var title = document.getElementById('title').value;
            var link = document.getElementById('link').value;

            if(title){
                document.getElementById('title').classList.remove('dangerBoader');
            }else{
                document.getElementById('title').classList.add('dangerBoader');
                isReturn = false;
            }
            if(link){
                document.getElementById('link').classList.remove('dangerBoader');
            }else{
                document.getElementById('link').classList.add('dangerBoader');
                isReturn = false;
            }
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
