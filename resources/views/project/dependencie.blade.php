@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
            <h2>Project Dependency</h2>
            <p>Manage and track all project dependencies, completion status and timelines.</p>
            <div class="breadcrumb">Dashboard / Project / Dependency</div>
        </div>
        <div class="page-actions">
            <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
            <button type="button" class="btn btn-primary" onclick="openAddModel();"><i class="fa-solid fa-plus"></i> Add</button>
        </div>
    </section>

    <div class="row gx-5">
        <div class="col-lg-12">
            @include('project.common')
        </div>
    </div>

    <section class="s-card table-card">
        <div class="table-head">
            <h3>All Dependencies</h3>
            <div class="filters">
                <form action="" method="get" class="d-flex align-items-center gap-2">
                    <input type="hidden" name="project_id" id="s_project_id" value="{{$project_id}}">
                    <select class="form-input" id="s_version_id" name="version_id" style="width: 200px; height: 40px;">
                        <option value="">All Versions</option>
                        @foreach($version_list as $value)
                            <option value="{{$value->id}}" @if($version_id == $value->id) selected @endif>{{$value->version_name}}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary" style="height: 40px;"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
                </form>
            </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search dependencies...'])
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox"></th>
                        <th>Version Name</th>
                        <th>Name</th>
                        <th>Link</th>
                        <th>Is Completed</th>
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
                                <td>{{$row->name}}</td>
                                <td>
                                    @if($row->link)
                                        <a href="{{$row->link}}" target="_blank" class="table-link">{{$row->link}}</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($row->is_completed)
                                        <a href="{{route('project.dependencie.uncompleted',['id'=>$row->id,'project_id'=>$project_id])}}" onclick="return confirm('Are you sure?')">
                                            <span class="status active-s"><span>&#9679;</span> Yes</span>
                                        </a>
                                    @else
                                        <a href="javascript:void(0);" onclick='openAnswerModel(<?php echo json_encode($row); ?>);'>
                                            <span class="status inactive-s"><span>&#9679;</span> No</span>
                                        </a>
                                    @endif
                                </td>
                                <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                                <td>
                                    <a href="{{route('project.dependencie.change',['id'=>$row->id,'project_id'=>$project_id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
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
                <i class="fa-solid fa-link"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modal-title">Add Dependency</h4>
                <p class="app-modal-subtitle">Create a new dependency entry</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('project.dependencie.save')}}" onsubmit="return formValidation();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="project_id" id="project_id" value="{{$project_id}}">
                <input type="hidden" name="id" id="id">
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="version_id">Version <span class="req">*</span></label>
                  <select class="form-input" id="version_id" name="version_id">
                      <option value="">Select Version</option>
                      @foreach($version_list as $value)
                        <option value="{{$value->id}}">{{$value->version_name}}</option>
                      @endforeach
                  </select>
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="name">Name <span class="req">*</span></label>
                  <input class="form-input" id="name" type="text" name="name" placeholder="Enter dependency name" />
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="link">Link</label>
                  <input class="form-input" id="link" type="text" name="link" placeholder="Enter link (optional)" />
                </div>
                <div class="form-field">
                  <label for="description">Description</label>
                  <textarea class="form-input" id="description" name="description" rows="3" placeholder="Enter description (optional)"></textarea>
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Dependency
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade" id="answerModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-circle-check"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Mark as Completed</h4>
                <p class="app-modal-subtitle">Set the completion date for this dependency</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('project.dependencie.completed')}}" onsubmit="return formValidationAnswer();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="project_id" id="dependencie_project_id" value="{{$project_id}}">
                <input type="hidden" name="id" id="dependencie_id" value="">
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="question_div">Dependency Name</label>
                  <div class="form-input" id="question_div" style="background: #f8f9fc;"></div>
                </div>
                <div class="form-field">
                  <label for="completed_date">Completed Date <span class="req">*</span></label>
                  <div class="date-input-wrapper">
                    <i class="fa-regular fa-calendar"></i>
                    <input class="form-input" id="completed_date" type="text" name="completed_date" placeholder="Select date" />
                  </div>
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Completion
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

@endsection


@section('js_after')

    <script type="text/javascript">
        var default_version_id = "{{$default_version_id}}";

        function formValidation(){
            isReturn = true;
            var version_id = document.getElementById('version_id').value;
            var name = document.getElementById('name').value;

            if(version_id){
                document.getElementById('version_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('version_id').classList.add('dangerBoader');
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
        
        function openAddModel(){
            document.getElementById('version_id').classList.remove('dangerBoader');
            document.getElementById('name').classList.remove('dangerBoader');

            document.getElementById('id').value = ""
            document.getElementById('version_id').value = default_version_id;
            document.getElementById('name').value = "";
            document.getElementById('link').value = "";
            document.getElementById('description').value = "";
            document.getElementById('modal-title').textContent = "Add Dependency";
            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){
            document.getElementById('version_id').classList.remove('dangerBoader');
            document.getElementById('name').classList.remove('dangerBoader');
            
            document.getElementById('id').value = data.id;
            document.getElementById('version_id').value = data.version_id;
            document.getElementById('name').value = data.name;
            document.getElementById('link').value = data.link;
            document.getElementById('description').value = data.description;
            document.getElementById('modal-title').textContent = "Edit Dependency";
            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();

        }

        function openAnswerModel(data){
            document.getElementById('dependencie_id').value = data.id;
            $('#completed_date').datepicker('setDate', new Date());
            document.getElementById('question_div').innerHTML = data.name;
            let modal = new bootstrap.Modal(document.getElementById('answerModal'));
            modal.show();
        }

        function formValidationAnswer(){
            isReturn = true;
            var completed_date = document.getElementById('completed_date').value;

            if(completed_date){
                document.getElementById('completed_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('completed_date').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }

        $(document).ready(function () {
            $('#completed_date').datepicker({
                orientation: "bottom auto",
                autoclose: true,
                format: "yyyy-mm-dd"
            });
        });
    </script>
@endsection
