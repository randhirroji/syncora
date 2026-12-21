@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Profile</h2>
          <p>Manage, monitor and control all bank information.</p>
          <div class="breadcrumb">Dashboard / Profile / Bank</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          <a href="javascript:void(0);" onclick="openAddModel();" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
        </div>
      </section>
      @include('profile.user.common')
      <section class="s-card table-card">
        <div class="table-head">
          <h3>Bank</h3>
        </div>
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

          <div class="company-profile-footer">
            <div class="s-card security-notice">
              <i class="fa-solid fa-shield-halved"></i> Your information is secure and encrypted.
            </div>
            <div class="company-actions">
                <a href="{{route('user.asset')}}" class="btn">Back</a>
                @if(count($account_list)>0)
                    <a class="btn btn-primary" href="{{route('user.technology')}}" class="btn">Next <i class="fa-solid fa-arrow-right"></i></a>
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
                <i class="fa-solid fa-building-columns"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modal-title">Add Bank</h4>
                <p class="app-modal-subtitle" id="modal-subtitle">Create a new bank account entry</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('profile.update_bank')}}" onsubmit="return formValidationBank();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="id" id="id">
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="bank_name">Bank Name <span class="req">*</span></label>
                  <select class="form-input" id="bank_name" name="bank_name">
                        <option value="">Select</option>
                        @foreach($bank_list as $value)
                            <option value="{{$value->id}}">{{$value->name}}</option>
                        @endforeach
                  </select>
                </div>
                <div class="row g-3">
                  <div class="col-md-6">
                    <div class="form-field" style="margin-bottom: 16px;">
                      <label for="account_type">Account Type <span class="req">*</span></label>
                      <select class="form-input" id="account_type" name="account_type">
                            <option value="">Select</option>
                            @foreach($account_type_list as $value)
                                <option value="{{$value->id}}">{{$value->name}}</option>
                            @endforeach
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-field" style="margin-bottom: 16px;">
                      <label for="account_holder_type">Account Holding Type <span class="req">*</span></label>
                      <select class="form-input" id="account_holder_type" name="account_holder_type">
                            <option value="">Select</option>
                            @foreach($holding_type_list as $value)
                                <option value="{{$value->id}}">{{$value->name}}</option>
                            @endforeach
                      </select>
                    </div>
                  </div>
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="account_name">Account Holder Name <span class="req">*</span></label>
                  <input class="form-input" id="account_name" type="text" name="account_name" placeholder="Enter account holder name" />
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="account_number">Account Number <span class="req">*</span></label>
                  <input class="form-input" id="account_number" type="text" name="account_number" placeholder="Enter account number" />
                </div>
                <div class="row g-3">
                  <div class="col-md-6">
                    <div class="form-field">
                      <label for="ifsc_code">IFSC Code <span class="req">*</span></label>
                      <input class="form-input" id="ifsc_code" type="text" name="ifsc_code" placeholder="Enter IFSC code" />
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-field">
                      <label for="mmid">MMID Code</label>
                      <input class="form-input" id="mmid" type="text" name="mmid" placeholder="Enter MMID code" />
                    </div>
                  </div>
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Bank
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
                    <p class="mb-1 mt-4" style="text-align: center;font-size: 20px;">Please add at least one bank.</p>
                </div>
                <div class="modal-footer mb-4" style="justify-content: center;">
                    <a href="javascript:void(0);" class="btn btn-success" data-bs-dismiss="modal">OK</a>
                </div>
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
            document.getElementById('modal-title').textContent = "Add Bank";
            document.getElementById('modal-subtitle').textContent = "Create a new bank account entry";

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
            document.getElementById('modal-title').textContent = "Edit Bank";
            document.getElementById('modal-subtitle').textContent = "Update existing bank account details";

            document.getElementById('id').value = data.id;
            document.getElementById('bank_name').value = data.bank_name;
            document.getElementById('account_type').value = data.account_type;
            document.getElementById('account_holder_type').value = data.account_holder_type;
            document.getElementById('account_name').value = data.account_name;
            document.getElementById('account_number').value = data.account_number;
            document.getElementById('ifsc_code').value = data.ifsc_code;
            document.getElementById('mmid').value = data.mmid ?? "";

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
