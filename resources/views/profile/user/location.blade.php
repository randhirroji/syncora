@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Profile</h2>
          <p>Manage, monitor and control all platform location.</p>
          <div class="breadcrumb">Dashboard / Profile / Location</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          <!-- <a href="javascript:void(0);" onclick="openBranchModal();" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a> -->
        </div>
      </section>
      @include('profile.user.common')
      <section class="s-card table-card">
        <div class="table-head">
          <h3>Location</h3>
        </div>
        <div class="table-wrap">
            <table id="datatablesSimple">
              <thead>
                <tr>
                    <th>Location Name</th>
                    <!-- <th>Address</th> -->
                    <th>Latitude</th>
                    <th>Longitude</th>
                    <th>Is Primary</th>
                    <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @if(count($location_list)>0)
                    @foreach ($location_list as $key=>$row)
                        <tr>
                            <td>{{$row->location_name}}</td>
                            <!-- <td>{{$row->address}}</td> -->
                            <td>{{$row->latitude}}</td>
                            <td>{{$row->longitude}}</td>
                            <td>
                                <a href="{{route('profile.change_status_location',['id'=>$row->id])}}" onclick="return confirm('Are you sure?');">
                                    @if($row->is_primary == 1)
                                        <span class="btn btn-success btn-sm">Yes</span>
                                    @else
                                        <span class="btn btn-danger btn-sm">No</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                <a  href="javascript:void(0);" onclick='openEditLocationModel(<?php echo json_encode($row); ?>);' class="btn btn-primary btn-sm mr-1"><i class="material-icons">edit</i></a>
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
                <a href="{{route('user.technology')}}" class="btn">Back</a>
                @if(session()->get('pmz_user_is_update') == 1 && session()->get('pmz_user_is_verified') == 1)
                    <a href="{{route('dashboard.user')}}" class="btn btn-primary">Next <i class="fa-solid fa-arrow-right"></i></a>
                @else
                    @if(count($location_list)>0)
                        @if($communication_count > 0)
                            <a href="{{route('user.communication')}}" class="btn btn-primary">Next <i class="fa-solid fa-arrow-right"></i></a>
                        @else
                            <a href="javascript:void(0);" class="btn btn-primary" onclick="openPendingModal();">Done <i class="fa-solid fa-arrow-right"></i></a>
                        @endif
                    @else
                        <a href="javascript:void(0);" class="btn btn-primary" onclick="openBranchModal();">Next <i class="fa-solid fa-arrow-right"></i></a>
                    @endif
                @endif
            </div>
          </div>

          <div class="mb-5">&nbsp;</div>
      </section>


    <div class="modal fade" id="openLocationModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-location-dot"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Change Location</h4>
                <p class="app-modal-subtitle">Update your location name and primary setting</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('profile.update_location')}}" onsubmit="return formValidationLocation();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="location_id" id="location_id">
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="location_name">Location Name <span class="req">*</span></label>
                  <input class="form-input" id="location_name" type="text" name="location_name" placeholder="Enter location name" />
                </div>
                <div class="form-field">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" value="1" id="is_primary_new" name="is_primary">
                      <label class="form-check-label" for="is_primary_new">
                        Is Primary
                      </label>
                    </div>
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Location
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade" id="locationErrorAlert" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered selectOption">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-location-dot"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Add Location</h4>
                <p class="app-modal-subtitle">Save your current coordinates as a location</p>
              </div>
            </div>
          </div>
          <form method="post" action="{{route('user.save_location')}}" onsubmit="return formValidationAddLocation();">
            @csrf
            <div class="app-modal-body">
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="location_address">Address</label>
                  <div class="form-input" id="location_address">
                        {{session()->get('pmz_user_latitude')}}, {{session()->get('pmz_user_longitude')}}
                  </div>
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="add_location_name">Location Name <span class="req">*</span></label>
                  <input class="form-input" id="add_location_name" type="text" name="location_name" placeholder="Enter location name" />
                </div>
                <div class="form-field">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" value="1" id="is_primary" name="is_primary">
                      <label class="form-check-label" for="is_primary">
                        Is Primary
                      </label>
                    </div>
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Add Location
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content app-modal">
                <div class="app-modal-header">
                    <div class="app-modal-header-left">
                        <div class="app-modal-icon" style="background: linear-gradient(145deg, #fee2e2, #fecaca); color: #dc2626;">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                        <div>
                            <h4 class="app-modal-title" id="errorModalLabel">Error</h4>
                            <p class="app-modal-subtitle">Action required before continuing</p>
                        </div>
                    </div>
                    <button type="button" class="app-modal-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div class="app-modal-body">
                    <p class="mb-0" style="font-size: 15px; color: var(--text); text-align: center;">Please add at least one branch</p>
                </div>
                <div class="app-modal-footer">
                    <button type="button" class="login-submit" data-bs-dismiss="modal">
                        <i class="fa-solid fa-check"></i> OK
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content app-modal">
                <div class="app-modal-header">
                    <div class="app-modal-header-left">
                        <div class="app-modal-icon" style="background: linear-gradient(145deg, #dcfce7, #bbf7d0); color: #16a34a;">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <div>
                            <h4 class="app-modal-title" id="successModalLabel">Success</h4>
                            <p class="app-modal-subtitle">Profile completed</p>
                        </div>
                    </div>
                    <button type="button" class="app-modal-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div class="app-modal-body">
                    <p class="mb-0" style="font-size: 15px; color: var(--text); text-align: center;">Thank you for creating a profile with us. We will get back to you soon via email.</p>
                </div>
                <div class="app-modal-footer">
                    <a href="{{route('logout')}}" class="login-submit" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none;">
                        <i class="fa-solid fa-check"></i> OK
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
        window.addEventListener('DOMContentLoaded', event => {

            const datatablesLocation = document.getElementById('datatablesLocation');
            if (datatablesLocation) {
                new simpleDatatables.DataTable(datatablesLocation);
            }
        });

        function openEditLocationModel(data){
            document.getElementById('location_id').value = data.id;
            document.getElementById('location_name').value = data.location_name;
            document.getElementById('is_primary_new').value = data.is_primary;

            if(data.is_primary == 1){
                document.getElementById("is_primary_new").checked = true;
            }else{
                document.getElementById("is_primary_new").checked = false;
            }
            let modal = new bootstrap.Modal(document.getElementById('openLocationModal'));
            modal.show();

        }

        function formValidationAddLocation(){
            isReturn = true;
            var add_location_name = document.getElementById('add_location_name').value;

            if(add_location_name){
                document.getElementById('add_location_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('add_location_name').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }

        function formValidationLocation(){
            isReturn = true;
            var location_name = document.getElementById('location_name').value;

            if(location_name){
                document.getElementById('location_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('location_name').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }
        $(document).ready(function(){
            @if(count($location_list)<1)
                let modal = new bootstrap.Modal(document.getElementById('locationErrorAlert'));
                modal.show();
            @endif
        });
    </script>

@endsection
