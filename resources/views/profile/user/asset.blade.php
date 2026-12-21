@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Profile</h2>
          <p>Manage, monitor and control all platform asset.</p>
          <div class="breadcrumb">Dashboard / Profile / Asset</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          <a href="javascript:void(0);" onclick="openAddModel();" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
        </div>
      </section>
      @include('profile.user.common')
      <section class="s-card table-card">
        <div class="table-head">
          <h3>Asset</h3>
        </div>
        <div class="table-wrap">
            <table id="datatablesSimple">
              <thead>
                <tr>
                    <th>Asset Type</th>
                    <th>ID / Serial No</th>
                    <th>Brand</th>
                    <th>Asset Description</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @if(count($asset_list)>0)
                    @foreach ($asset_list as $key=>$row)
                        <tr>
                            <td>{{$row->asset_type_name}}</td>
                            <td>{{$row->type}}</td>
                            <td>{{$row->name}}</td>
                            <td>{{$row->description}}</td>
                            <td>
                                <a href="{{route('profile.change_status_asset',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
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

          <div class="company-profile-footer">
            <div class="s-card security-notice">
              <i class="fa-solid fa-shield-halved"></i> Your information is secure and encrypted.
            </div>
            <div class="company-actions">
                <a href="{{route('user.verification')}}" class="btn">Back</a>
                @if(count($asset_list)>0)
                    <a class="btn btn-primary" href="{{route('user.bank')}}" class="btn">Next <i class="fa-solid fa-arrow-right"></i></a>
                @else
                    <a class="btn btn-primary" href="javascript:void(0);" onclick="openBranchModal();" class="btn">Next <i class="fa-solid fa-arrow-right"></i></a>
                @endif
            </div>
          </div>

          <div class="mb-5">&nbsp;</div>
      </section>

    <div class="modal fade" id="openModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-laptop"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modal-title">Add Asset</h4>
                <p class="app-modal-subtitle" id="modal-subtitle">Create a new asset entry</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('profile.update_asset')}}" onsubmit="return formValidationBank();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="id" id="id">
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="asset_type_id">Asset Type <span class="req">*</span></label>
                  <select class="form-input" id="asset_type_id" name="asset_type_id" onchange="changeGoal();">
                        <option value="">Select</option>
                        @foreach($asset_type_list as $value)
                            <option value="{{$value->id}}">{{$value->name}}</option>
                        @endforeach
                        <option value="0">Add New</option>
                  </select>
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="name">Brand <span class="req">*</span></label>
                  <input class="form-input" id="name" type="text" name="name" placeholder="Enter brand name" />
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="description">Asset Description</label>
                  <textarea class="form-input" id="description" name="description" rows="3" placeholder="Enter asset description"></textarea>
                </div>
                <div class="form-field">
                  <label for="type">ID / Serial No</label>
                  <input class="form-input" id="type" type="text" name="type" placeholder="Enter ID or serial number" />
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Asset
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal show" id="errorModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h2 class="modal-title" id="successModalLabel">Error</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-1 mt-4" style="text-align: center;font-size: 20px;">Please add at least one asset.</p>
                </div>
                <div class="modal-footer mb-4" style="justify-content: center;">
                    <a href="javascript:void(0);" class="btn btn-success" data-bs-dismiss="modal">OK</a>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="openGoalModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-tags"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Add New Asset Type</h4>
                <p class="app-modal-subtitle">Create a new asset type option</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" onclick="closeGoalModal();">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form onsubmit="return goalFormValidation();">
            @csrf
            <div class="app-modal-body">
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="goal_name">Name <span class="req">*</span></label>
                  <input class="form-input" id="goal_name" type="text" name="name" placeholder="Enter asset type name" />
                </div>
                <div class="form-field" style="margin-bottom: 8px;">
                  <label for="goal_description">Description</label>
                  <input class="form-input" id="goal_description" type="text" name="description" placeholder="Enter description" />
                </div>

                <div>
                    <small class="text-danger" id="goal_modal_error"></small>
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" onclick="closeGoalModal();">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Asset Type
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

@endsection


@section('js_after')

  <script type="text/javascript">
        var modalGoal;
        function closeGoalModal(){
            document.getElementById('asset_type_id').value = "";
            modalGoal.hide();
        }

        function changeGoal(){
            var asset_type_id = document.getElementById('asset_type_id').value;

            if(asset_type_id == 0){
                modalGoal = new bootstrap.Modal(document.getElementById('openGoalModal'));
                modalGoal.show();
            }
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
                $.post("{{route('api.user_asset.add')}}", {
                    company_id: company_id,
                    user_id: user_id,
                    goal_name: goal_name,
                    goal_description: goal_description
                }, function(response, status) {
                    if (status === "success") {
                        response = JSON.parse(response);
                        if(response.status == 200){
                            let iHtml = '<option value="">Select</option>';
                            response.data.forEach(val => {
                                let selected = (val.id == response.latest_data.id) ? 'selected' : '';
                                iHtml += `<option value="${val.id}" ${selected}>${val.name}</option>`;
                            });
                            iHtml += '<option value="0">Add New</option>';
                            $('#asset_type_id').html(iHtml);
                            modalGoal.hide();
                        }else{
                            $('#goal_modal_error').html(response.message);
                        }
                    }
                });
            }
            return false;
        }

        function openBranchModal(){
            let modal = new bootstrap.Modal(document.getElementById('errorModal'));
            modal.show();
        }

        function openAddModel(){
            document.getElementById('asset_type_id').classList.remove('dangerBoader');
            document.getElementById('name').classList.remove('dangerBoader');

            document.getElementById('modal-title').textContent = "Add Asset";
            document.getElementById('modal-subtitle').textContent = "Create a new asset entry";

            document.getElementById('id').value = ""
            document.getElementById('asset_type_id').value = "";
            document.getElementById('name').value = "";
            document.getElementById('description').value = "";
            document.getElementById('type').value = "";

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){
            document.getElementById('asset_type_id').classList.remove('dangerBoader');
            document.getElementById('name').classList.remove('dangerBoader');

            document.getElementById('modal-title').textContent = "Edit Asset";
            document.getElementById('modal-subtitle').textContent = "Update existing asset details";

            document.getElementById('id').value = data.id;
            document.getElementById('asset_type_id').value = data.asset_type_id;
            document.getElementById('name').value = data.name;
            document.getElementById('description').value = data.description ?? "";
            document.getElementById('type').value = data.type ?? "";

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();

        }
        function formValidationBank(){
            isReturn = true;
            var asset_type_id = document.getElementById('asset_type_id').value;
            var name = document.getElementById('name').value;

            if(asset_type_id){
                document.getElementById('asset_type_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('asset_type_id').classList.add('dangerBoader');
                isReturn = false;
            }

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
