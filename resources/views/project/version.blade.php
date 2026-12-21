@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Project Version</h2>
          <p>Manage and track all versions of your project.</p>
          <div class="breadcrumb">Dashboard / Projects / Version</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          <button type="button" class="btn btn-primary" onclick="openAddModel();"><i class="fa-solid fa-plus"></i> Add</button>
        </div>
    </section>

    @include('project.common')

    <section class="s-card table-card">
        <div class="table-head">
          <h3>All Versions</h3>
          <div class="filters">
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search versions...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Version Name</th>
                  <th>Start Date</th>
                  <th>End Date</th>
                  <th>Is Default</th>
                  <th>Create Date</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                            <td><input type="checkbox"></td>
                            <td>{{$row->version_name}}</td>
                            <td>{{date('dS M, Y', strtotime($row->start_date))}}</td>
                            <td>{{date('dS M, Y', strtotime($row->end_date))}}</td>
                            <td>
                                @if($row->is_default == 1)
                                    <span class="status active-s"><span>&#9679;</span> Yes</span>
                                @else
                                    <span class="status inactive-s"><span>&#9679;</span> No</span>
                                @endif
                            </td>
                            <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                            <td>
                                <a href="{{route('project.version.change',['id'=>$row->id,'project_id'=>$project_id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                <div class="actions">
                                  <a href="javascript:void(0);" onclick='openEditModel(<?php echo json_encode($row); ?>);' class="act edit"><i class="fa-solid fa-pen"></i></a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @endif
              </tbody>
            </table>
        </div>
        @include('partials.pagination_footer', ['list' => $list])
    </section>

    <div class="modal fade" id="openModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-code-branch"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Add Version</h4>
                <p class="app-modal-subtitle">Create a new project version</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('project.version.save')}}" onsubmit="return formValidation();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="project_id" id="project_id" value="{{$project_id}}">
                <input type="hidden" name="version_id" id="version_id">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-field">
                            <label for="version_name">Name <span class="req">*</span></label>
                            <input class="form-input" id="version_name" type="text" name="version_name" placeholder="Enter version name" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-field">
                            <label for="hours_allocated">Hours Allocated <span class="req">*</span></label>
                            <input class="form-input" id="hours_allocated" type="text" name="hours_allocated" placeholder="Enter hours allocated" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-field">
                            <label for="start_date">Start Date <span class="req">*</span></label>
                            <div class="date-input-wrapper">
                                <i class="fa-regular fa-calendar"></i>
                                <input class="form-input" id="start_date" type="text" name="start_date" placeholder="Select start date" readonly />
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-field">
                            <label for="end_date">End Date <span class="req">*</span></label>
                            <div class="date-input-wrapper">
                                <i class="fa-regular fa-calendar"></i>
                                <input class="form-input" id="end_date" type="text" name="end_date" placeholder="Select end date" readonly />
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-field">
                            <label for="description">Description</label>
                            <textarea class="form-input" id="description" name="description" rows="3" placeholder="Enter version description"></textarea>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-field">
                            <label class="off-day-item off-day-item-content form-input">
                                <input type="checkbox" id="is_default" name="is_default">
                                Set as Default Version
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="app-modal-footer login-location-actions">
              <button type="button" class="login-error-btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Version
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

@endsection


@section('js_after')

    <script type="text/javascript">

        function formValidation(){
            isReturn = true;
            var version_name = document.getElementById('version_name').value;
            var start_date = document.getElementById('start_date').value;
            var end_date = document.getElementById('end_date').value;
            var hours_allocated = document.getElementById('hours_allocated').value;

            if(version_name){
                document.getElementById('version_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('version_name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(start_date){
                document.getElementById('start_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('start_date').classList.add('dangerBoader');
                isReturn = false;
            }

            if(end_date){
                document.getElementById('end_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('end_date').classList.add('dangerBoader');
                isReturn = false;
            }

            if(hours_allocated){
                document.getElementById('hours_allocated').classList.remove('dangerBoader');
            }else{
                document.getElementById('hours_allocated').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }

        function openAddModel(){
            document.getElementById('version_name').classList.remove('dangerBoader');
            document.getElementById('start_date').classList.remove('dangerBoader');
            document.getElementById('end_date').classList.remove('dangerBoader');
            document.getElementById('hours_allocated').classList.remove('dangerBoader');

            document.getElementById('version_id').value = ""
            document.getElementById('version_name').value = "";
            document.getElementById('start_date').value = "";
            document.getElementById('end_date').value = "";
            document.getElementById('hours_allocated').value = "";
            document.getElementById('description').value = "";
            document.getElementById("is_default").checked = false;
            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){
            document.getElementById('version_name').classList.remove('dangerBoader');
            document.getElementById('start_date').classList.remove('dangerBoader');
            document.getElementById('end_date').classList.remove('dangerBoader');
            document.getElementById('hours_allocated').classList.remove('dangerBoader');

            document.getElementById('version_id').value = data.id;
            document.getElementById('version_name').value = data.version_name;
            document.getElementById('hours_allocated').value = data.hours_allocated;
            document.getElementById('start_date').value = data.start_date;
            document.getElementById('end_date').value = data.end_date;
            document.getElementById('description').value = data.description;

            if(data.is_default == 1){
                document.getElementById("is_default").checked = true;
            }else{
                document.getElementById("is_default").checked = false;
            }
            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();

        }


        $('#start_date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });

        
        $('#end_date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });
    </script>
@endsection