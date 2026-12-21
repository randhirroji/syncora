@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Profile</h2>
          <p>Manage, monitor and control all platform technology.</p>
          <div class="breadcrumb">Dashboard / Profile / Technology</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          <a href="javascript:void(0);" onclick="openAddTechnologyModel();" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
        </div>
      </section>
      @include('profile.user.common')
      <section class="s-card table-card">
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

          <div class="company-profile-footer">
            <div class="s-card security-notice">
              <i class="fa-solid fa-shield-halved"></i> Your information is secure and encrypted.
            </div>
            <div class="company-actions">
                <a href="{{route('user.bank')}}" class="btn">Back</a>
                @if(count($user_technology_list)>0)
                    <a class="btn btn-primary" href="{{route('user.location')}}" class="btn">Next <i class="fa-solid fa-arrow-right"></i></a>
                @else
                    <a class="btn btn-primary" href="javascript:void(0);" onclick="openBranchModal();" class="btn">Next <i class="fa-solid fa-arrow-right"></i></a>
                @endif
            </div>
          </div>

          <div class="mb-5">&nbsp;</div>
      </section>

    <div class="modal fade" id="openTechnologyModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-microchip"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modal-title">Add Technology</h4>
                <p class="app-modal-subtitle" id="modal-subtitle">Add a technology skill and rating</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('profile.update_technology')}}" onsubmit="return formValidationTechnology();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="technology_id" id="technology_id">
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="technology_name">Technology Name <span class="req">*</span></label>
                  <select class="form-input" id="technology_name" name="technology_name" onchange="changeGoal();">
                        <option value="">Select</option>
                        @foreach($technology_list as $value)
                            <option value="{{$value->id}}">{{$value->name}}</option>
                        @endforeach
                        <option value="0">Add New</option>
                  </select>
                </div>
                <div class="form-field">
                  <label for="technology_rate">Rate <span class="req">*</span></label>
                  <select class="form-input" id="technology_rate" name="technology_rate">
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
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Technology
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
                    <p class="mb-1 mt-4" style="text-align: center;font-size: 20px;">Please add at least one technology.</p>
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
                <h4 class="app-modal-title">Add New Technology</h4>
                <p class="app-modal-subtitle">Create a new technology option</p>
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
                  <input class="form-input" id="goal_name" type="text" name="name" placeholder="Enter technology name" />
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
                <i class="fa-solid fa-check"></i> Save Technology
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
            document.getElementById('modal-title').textContent = "Add Technology";
            document.getElementById('modal-subtitle').textContent = "Add a technology skill and rating";

            document.getElementById('technology_id').value = ""
            document.getElementById('technology_name').value = "";
            document.getElementById('technology_rate').value = "";

            let modal = new bootstrap.Modal(document.getElementById('openTechnologyModal'));
            modal.show();
        }

        function openEditTechnologyModel(data){
            document.getElementById('modal-title').textContent = "Edit Technology";
            document.getElementById('modal-subtitle').textContent = "Update existing technology details";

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
