@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Old Users Management</h2>
          <p>Update and manage existing user accounts for your organization.</p>
          <div class="breadcrumb">Dashboard / Users / Edit Users</div>
        </div>
        <div class="page-actions">
          <a href="javascript:void(0);" onclick="openAddModel();" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
        </div>
    </section>

    <section class="company-profile-content">
        @csrf
        <input type="hidden" name="id" value="{{$details->id}}">
        <div class="row g-4">
            <div class="col-xl-12">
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
            </div>
        </div>

        <div class="company-profile-footer">
            <div class="s-card security-notice">
                <i class="fa-solid fa-shield-halved"></i> Your information is secure and encrypted.
            </div>
            <div class="company-actions">
                <a href="{{route('employee.old_technology',['id'=>$user_id])}}" class="btn btn-primary">Next <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>

        <div class="mb-5">
            &nbsp;
        </div>
    </section>

    <div class="modal fade" id="openModal" role="dialog">
      <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
            <h4 class="modal-title" style="font-size: 20px; color:#fff;">Add Asset</h4>
          </div>
          <form method="post" action="{{route('employee.old_asset_save')}}" onsubmit="return formValidationBank();">
            @csrf
            <div class="modal-body">
                <input type="hidden" name="id" id="id">
                <input type="hidden" name="user_id" id="user_id" value="{{$user_id}}">
                <div class="form-group">
                  <label for="asset_type_id">Asset Type  <span class="text-danger">*</span></label>
                  <select class="form-control" id="asset_type_id" name="asset_type_id"  onchange="changeGoal();">
                        <option value="">Select</option>
                        @foreach($asset_type_list as $value)
                            <option value="{{$value->id}}">{{$value->name}}</option>
                        @endforeach
                        <option value="0">Add New</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="name">Brand <span class="text-danger">*</span></label>
                  <input class="form-control" id="name" type="text" name="name" />
                </div>
                <div class="form-group">
                  <label for="description">Asset Description </label>
                  <textarea class="form-control" id="description" name="description"></textarea>
                </div>
                <div class="form-group">
                  <label for="type">ID / Serial No </label>
                  <input class="form-control" id="type" type="text" name="type" />
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-info">
                Save
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade" id="openGoalModal" role="dialog"  data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
            <h4 class="modal-title" style="font-size: 20px; color:#fff;">Add New Asset Type</h4>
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
            
            document.getElementById('id').value = data.id;
            document.getElementById('asset_type_id').value = data.asset_type_id;
            document.getElementById('name').value = data.name;
            document.getElementById('description').value = data.description;
            document.getElementById('type').value = data.type;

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