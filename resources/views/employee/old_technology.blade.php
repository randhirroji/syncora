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
          <a href="javascript:void(0);" onclick="openAddTechnologyModel();" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
        </div>
    </section>

    <section class="company-profile-content">
        <form action="{{route('employee.old_update')}}" method="post" onsubmit="return formValidation();">
            @csrf
            <input type="hidden" name="id" value="{{$details->id}}">
            <div class="row g-4">
                <div class="col-xl-12">
                    <div class="table-head">
                      <h3>Technology</h3>
                    </div>
                    <div class="table-wrap">
                        <table id="datatablesSimple">
                          <thead>
                            <tr>
                                <th>Technology</th>
                                <th>Rate</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            @if(count($user_technology_list)>0)
                                @foreach ($user_technology_list as $key=>$row)
                                    <tr>
                                        <td>{{$row->technology_name}}</td>
                                        <td>{{$row->rate}}</td>
                                        <td>
                                            <a href="{{route('profile.change_status_technology',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                                @if($row->status == 1)
                                                    <span class="btn btn-success btn-sm">Active</span>
                                                @else
                                                    <span class="btn btn-danger btn-sm">Inactive</span>
                                                @endif
                                            </a>
                                        </td>
                                        <td>
                                            <a  href="javascript:void(0);" onclick='openEditTechnologyModel(<?php echo json_encode($row); ?>);' class="btn btn-primary btn-sm mr-1"><i class="material-icons">edit</i></a>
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
                    <a href="{{route('employee.old')}}" class="btn btn-primary">Done <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="mb-5">
                &nbsp;
            </div>
        </form>
    </section>
    <div class="modal fade" id="openTechnologyModal" role="dialog">
      <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
            <h4 class="modal-title" style="font-size: 20px; color:#fff;">Add Technology</h4>
          </div>
          <form method="post" action="{{route('employee.old_technology_save')}}" onsubmit="return formValidationTechnology();">
            @csrf
            <div class="modal-body">
                <input type="hidden" name="technology_id" id="technology_id">
                <input type="hidden" name="user_id" id="user_id" value="{{$user_id}}">
                <div class="form-group">
                  <label for="technology_name">Technology Name  <span class="text-danger">*</span></label>
                  <select class="form-control" id="technology_name" name="technology_name"  onchange="changeGoal();" >
                        <option value="">Select</option>
                        @foreach($technology_list as $value)
                            <option value="{{$value->id}}">{{$value->name}}</option>
                        @endforeach
                        <option value="0">Add New</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="technology_rate">Rate  <span class="text-danger">*</span></label>
                  <select class="form-control" id="technology_rate" name="technology_rate" >
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                        <option value="7">7</option>
                        <option value="8">8</option>
                        <option value="9">9</option>
                        <option value="10">10</option>
                  </select>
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
            <h4 class="modal-title" style="font-size: 20px; color:#fff;">Add New Technology</h4>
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
            document.getElementById('technology_name').value = "";
            modalGoal.hide();
        }

        function changeGoal(){
            var technology_name = document.getElementById('technology_name').value;

            if(technology_name == 0){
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
                $.post("{{route('api.technology.add')}}", {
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
                            $('#technology_name').html(iHtml);
                            modalGoal.hide();
                        }else{
                            $('#goal_modal_error').html(response.message);
                        }
                    }
                });
            }
            return false;
        }
        window.addEventListener('DOMContentLoaded', event => {

            const datatablesTechnology = document.getElementById('datatablesTechnology');
            if (datatablesTechnology) {
                new simpleDatatables.DataTable(datatablesTechnology);
            }
        });

        function openBranchModal(){
            let modal = new bootstrap.Modal(document.getElementById('errorModal'));
            modal.show();
        }

        function openAddTechnologyModel(){
            document.getElementById('technology_id').value = ""
            document.getElementById('technology_name').value = "";
            document.getElementById('technology_rate').value = "";

            let modal = new bootstrap.Modal(document.getElementById('openTechnologyModal'));
            modal.show();
        }

        function openEditTechnologyModel(data){
            document.getElementById('technology_id').value = data.id;
            document.getElementById('technology_name').value = data.name;
            document.getElementById('technology_rate').value = data.rate;
            
            let modal = new bootstrap.Modal(document.getElementById('openTechnologyModal'));
            modal.show();

        }

        function formValidationTechnology(){
            isReturn = true;
            var technology_name = document.getElementById('technology_name').value;
            var technology_rate = document.getElementById('technology_rate').value;

            if(technology_name){
                document.getElementById('technology_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('technology_name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(technology_rate){
                document.getElementById('technology_rate').classList.remove('dangerBoader');
            }else{
                document.getElementById('technology_rate').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }
    </script>
    
@endsection