\@extends('layouts.backend')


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
        <form action="{{route('employee.old_update')}}" method="post" onsubmit="return formValidation();">
            @csrf
            <input type="hidden" name="id" value="{{$details->id}}">
            <div class="row g-4">
                <div class="col-xl-12">

			        <div class="table-wrap">
			            <table id="datatablesSimple">
			              <thead>
			                <tr>
			                    <th>Bank Name</th>
			                    <th>Account Type</th>
			                    <th>Account Holding Type</th>
			                    <th>Account Name</th>
			                    <th>Account Number</th>
			                    <th>IFSC Code</th>
			                    <th>MMID (optional)</th>
			                    <th>Status</th>
			                    <th>Action</th>
			                </tr>
			              </thead>
			              <tbody>
			                @if(count($account_list)>0)
			                    @foreach ($account_list as $key=>$row)
			                        <tr>
			                            <td>{{$row->bank_name}}</td>
			                            <td>{{$row->account_type}}</td>
			                            <td>{{$row->account_holder_type}}</td>
			                            <td>{{$row->account_name}}</td>
			                            <td>{{$row->account_number}}</td>
			                            <td>{{$row->ifsc_code}}</td>
			                            <td>{{$row->mmid}}</td>
			                            <td>
			                                <a href="{{route('profile.change_status_bank',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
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
                    <a href="{{route('employee.old_asset',['id'=>$user_id])}}" class="btn btn-primary">Next <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="mb-5">
                &nbsp;
            </div>
        </form>
    </section>

    <div class="modal fade" id="openModal" role="dialog">
      <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
            <h4 class="modal-title" style="font-size: 20px; color:#fff;">Add Bank</h4>
          </div>
          <form method="post" action="{{route('employee.old_bank_save')}}" onsubmit="return formValidationBank();">
            @csrf
            <div class="modal-body">
                <input type="hidden" name="id" id="id">
                <input type="hidden" name="user_id" id="user_id" value="{{$user_id}}">
                <div class="form-group">
                  <label for="bank_name">Bank Name  <span class="text-danger">*</span></label>
                  <select class="form-control" id="bank_name" name="bank_name" >
                        <option value="">Select</option>
                        @foreach($bank_list as $value)
                            <option value="{{$value->id}}">{{$value->name}}</option>
                        @endforeach
                  </select>
                </div>
                <div class="form-group">
                  <label for="account_type">Account Type  <span class="text-danger">*</span></label>
                  <select class="form-control" id="account_type" name="account_type" >
                        <option value="">Select</option>
                        @foreach($account_type_list as $value)
                            <option value="{{$value->id}}">{{$value->name}}</option>
                        @endforeach
                  </select>
                </div>
                <div class="form-group">
                  <label for="account_holder_type">Account Holding Type  <span class="text-danger">*</span></label>
                  <select class="form-control" id="account_holder_type" name="account_holder_type" >
                        <option value="">Select</option>
                        @foreach($holding_type_list as $value)
                            <option value="{{$value->id}}">{{$value->name}}</option>
                        @endforeach
                  </select>
                </div>
                <div class="form-group">
                  <label for="account_name">Account Holder Name  <span class="text-danger">*</span></label>
                  <input class="form-control" id="account_name" type="text" name="account_name" />
                </div>
                <div class="form-group">
                  <label for="account_number">Account Number   <span class="text-danger">*</span></label>
                  <input class="form-control" id="account_number" type="text" name="account_number" />
                </div>
                <div class="form-group">
                  <label for="ifsc_code">IFSC Code  <span class="text-danger">*</span></label>
                  <input class="form-control" id="ifsc_code" type="text" name="ifsc_code" />
                </div>
                <div class="form-group">
                  <label for="mmid">MMID Code</label>
                  <input class="form-control" id="mmid" type="text" name="mmid"/>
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

@endsection


@section('js_after')
    
  <script type="text/javascript">

        function openBranchModal(){
            let modal = new bootstrap.Modal(document.getElementById('errorModal'));
            modal.show();
        }

        function openAddModel(){
            document.getElementById('id').value = ""
            document.getElementById('bank_name').value = "";
            document.getElementById('account_type').value = "";
            document.getElementById('account_holder_type').value = "";
            document.getElementById('account_name').value = "";
            document.getElementById('account_number').value = "";
            document.getElementById('ifsc_code').value = "";
            document.getElementById('mmid').value = "";

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){
        	console.log(data);
            document.getElementById('id').value = data.id;
            document.getElementById('bank_name').value = data.bank_id;
            document.getElementById('account_type').value = data.account_type_id;
            document.getElementById('account_holder_type').value = data.account_holder_type_id;
            document.getElementById('account_name').value = data.account_name;
            document.getElementById('account_number').value = data.account_number;
            document.getElementById('ifsc_code').value = data.ifsc_code;
            document.getElementById('mmid').value = data.mmid;

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();

        }
        function formValidationBank(){
            isReturn = true;
            var bank_name = document.getElementById('bank_name').value;
            var account_type = document.getElementById('account_type').value;
            var account_holder_type = document.getElementById('account_holder_type').value;
            var account_name = document.getElementById('account_name').value;
            var account_number = document.getElementById('account_number').value;
            var ifsc_code = document.getElementById('ifsc_code').value;

            if(bank_name){
                document.getElementById('bank_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('bank_name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(account_type){
                document.getElementById('account_type').classList.remove('dangerBoader');
            }else{
                document.getElementById('account_type').classList.add('dangerBoader');
                isReturn = false;
            }

            if(account_holder_type){
                document.getElementById('account_holder_type').classList.remove('dangerBoader');
            }else{
                document.getElementById('account_holder_type').classList.add('dangerBoader');
                isReturn = false;
            }

            if(account_name){
                document.getElementById('account_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('account_name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(account_number){
                document.getElementById('account_number').classList.remove('dangerBoader');
            }else{
                document.getElementById('account_number').classList.add('dangerBoader');
                isReturn = false;
            }

            if(ifsc_code){
                document.getElementById('ifsc_code').classList.remove('dangerBoader');
            }else{
                document.getElementById('ifsc_code').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }
  </script>
    
@endsection