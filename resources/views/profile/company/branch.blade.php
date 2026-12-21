@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Branches</h2>
          <p>Manage and control all company branches.</p>
          <div class="breadcrumb">Dashboard / Company Profile / Branches</div>
        </div>
        <div class="page-actions">
          <!--<button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>-->
          <a href="{{route('company.branch.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
        </div>
    </section>
   @include('profile.company.common')
    
    <section class="s-card table-card">
        <div class="table-head">
          <h3>All Branches</h3>
          <div class="filters">
          </div>
        </div>
        <div class="table-wrap">
            <table id="branchTable">
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Branch Name</th>
                  <th>Email</th>
                  <th>Contact Person</th>
                  <th>Contact Number</th>
                  <!--<th>Currency</th>-->
                  <th>Created</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @if(count($branch_list)>0)
                    @foreach ($branch_list as $key=>$row)
                        <tr>
                          <td><input type="checkbox"></td>
                          <td>{{$row->name}}</td>
                          <td>{{$row->email}}</td>
                          <td>
                            <div class="user-cell">
                              <div class="mini-avatar">PR<span class="online"></span></div>
                              <div><b>
                                  @if(strtolower($row->person_title) != "other")
                                    {{$row->person_title}} 
                                @endif
                                {{$row->person_first_name}} {{$row->person_middle_name}} {{$row->person_last_name}}
                              </b><span>Partner</span></div>
                            </div>
                          </td>
                          <td>{{$row->contact}}</td>
                          <!--<td>{{$row->currency_name}} ({{$row->currency_symbol}})</td>-->
                          <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                          <td>
                              @if($row->status == 1)
                                    <span class="status active-s"><span>&#9679;</span> Active</span>
                                @else
                                    <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                @endif
                          </td>
                          <td>
                            <div class="actions">
                                <a href="{{route('company.branch.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
                                <!--<a href="{{route('branch.view',['id'=>$row->id])}}" class="act view"><i class="fa-regular fa-eye"></i></a>-->
                            </div>
                          </td>
                        </tr>
                    @endforeach
                @endif
              </tbody>
            </table>
        </div>
    </section>

      <div class="company-profile-footer">
        <div class="s-card security-notice">
          <i class="fa-solid fa-shield-halved"></i> Your information is secure and encrypted.
        </div>
        <div class="company-actions">
            <a href="{{route('company.verification')}}" class="btn">Back</a>
                @if(session()->get('pmz_user_is_update') == 1 && session()->get('pmz_user_is_verified') == 1)
                    <a href="{{route('company.communication')}}" class="btn btn-primary">Next <i class="fa-solid fa-arrow-right"></i></a>
                @else
                    @if(count($branch_list)>0)
                        @if($communication_count > 0)
                            <a href="{{route('company.communication')}}" class="btn btn-primary">Next</a>
                        @else
                            <a href="javascript:void(0);" class="btn btn-primary" onclick="openPendingModal();">Done</a>
                        @endif
                    @else
                        <a href="javascript:void(0);" class="btn btn-primary" onclick="openBranchModal();">Next</a>
                    @endif
                @endif
        </div>
      </div>
    <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content login-error-modal">
                <div class="login-error-modal-body">
                    <div class="login-error-icon-wrap">
                        <div class="login-error-sparkles">
                            <span class="sparkle sparkle-1">✦</span>
                            <span class="sparkle sparkle-2">✦</span>
                            <span class="sparkle sparkle-3">✧</span>
                            <span class="sparkle sparkle-4">✦</span>
                            <span class="sparkle sparkle-5">✧</span>
                        </div>
                        <div class="login-error-icon">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                    </div>
                    <h3 class="login-error-title">Branch Required!</h3>
                    <p class="login-desc mb-4">Please add at least one branch to continue.</p>
                    <div class="login-error-divider"></div>
                    <button class="login-submit" data-bs-dismiss="modal">
                        <i class="fa-solid fa-check"></i>
                        OK
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content login-error-modal login-info-modal">
                <div class="login-error-modal-body">
                    <div class="login-error-icon-wrap">
                        <div class="login-error-sparkles">
                            <span class="sparkle sparkle-1" style="color: var(--blue);">✦</span>
                            <span class="sparkle sparkle-2" style="color: var(--blue);">✦</span>
                            <span class="sparkle sparkle-3" style="color: var(--blue);">✧</span>
                            <span class="sparkle sparkle-4" style="color: var(--blue);">✦</span>
                            <span class="sparkle sparkle-5" style="color: var(--blue);">✧</span>
                        </div>
                        <div class="login-error-icon login-info-icon">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                    </div>
                    <h3 class="login-error-title">Profile Submitted Successfully!</h3>
                    <p class="login-desc mb-4">Thank you for creating a profile with us. We will get back to you soon via email.</p>
                    <div class="login-error-divider"></div>
                    <a href="{{route('logout')}}" class="login-submit">
                        <i class="fa-solid fa-check"></i>
                        OK
                    </a>
                </div>
            </div>
        </div>
    </div>

@endsection


@section('js_after')
    <script type="text/javascript">
        function openPendingModal(){
            let modal = new bootstrap.Modal(document.getElementById('successModal'));
            modal.show();
        }
        function openBranchModal(){
            let modal = new bootstrap.Modal(document.getElementById('errorModal'));
            modal.show();
        }
    </script>
@endsection