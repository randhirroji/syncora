@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
            <h2>Project Assets</h2>
            <p>Manage and organize project assets, links and resources.</p>
            <div class="breadcrumb">Dashboard / Project / Assets</div>
        </div>
        <div class="page-actions">
            <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
            @if(isUserProjectPermitted('general-information',$role_id, 'add'))
                <button type="button" class="btn btn-primary" onclick="openAddModel();"><i class="fa-solid fa-plus"></i> Add</button>
            @endif
        </div>
    </section>

    <div class="row gx-5">
        <div class="col-lg-12">
            @include('project.common')
        </div>
    </div>

    <section class="s-card table-card">
        <div class="table-head">
            <h3>All Assets</h3>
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
        @include('partials.pagination_toolbar', ['placeholder' => 'Search assets...'])
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox"></th>
                        <th>Version Name</th>
                        <th>Title</th>
                        <th>Info</th>
                        <th>Link</th>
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
                                <td>{{$row->title}}</td>
                                <td>{{$row->info}}</td>
                                <td>{{$row->link}}</td>
                                <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                                <td>
                                    <a href="{{route('project.assets.change',['id'=>$row->id,'project_id'=>$project_id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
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
                <i class="fa-solid fa-box-archive"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modal-title">Add Assets</h4>
                <p class="app-modal-subtitle">Enter project asset details and link</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('project.assets.save')}}" onsubmit="return formValidation();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="project_id" id="project_id" value="{{$project_id}}">
                <input type="hidden" name="id" id="id">
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="version_id">Version <span class="req">*</span></label>
                  <select class="form-input" id="version_id" type="text" name="version_id">
                      <option value="">Select Version</option>
                      @foreach($version_list as $value)
                        <option value="{{$value->id}}">{{$value->version_name}}</option>
                      @endforeach
                  </select>
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="title">Title <span class="req">*</span></label>
                  <input class="form-input" id="title" type="text" name="title" placeholder="Enter title" />
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="info">Info <span class="req">*</span></label>
                  <input class="form-input" id="info" type="text" name="info" placeholder="Enter info" />
                </div>
                <div class="form-field">
                  <label for="link">Link <span class="req">*</span></label>
                  <input class="form-input" id="link" type="text" name="link" placeholder="Enter link URL" />
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save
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
            var title = document.getElementById('title').value;
            var info = document.getElementById('info').value;
            var link = document.getElementById('link').value;

            if(version_id){
                document.getElementById('version_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('version_id').classList.add('dangerBoader');
                isReturn = false;
            }

            if(title){
                document.getElementById('title').classList.remove('dangerBoader');
            }else{
                document.getElementById('title').classList.add('dangerBoader');
                isReturn = false;
            }

            if(info){
                document.getElementById('info').classList.remove('dangerBoader');
            }else{
                document.getElementById('info').classList.add('dangerBoader');
                isReturn = false;
            }

            if(link){
                document.getElementById('link').classList.remove('dangerBoader');
            }else{
                document.getElementById('link').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }

        function openAddModel(){
            document.getElementById('version_id').classList.remove('dangerBoader');
            document.getElementById('title').classList.remove('dangerBoader');
            document.getElementById('info').classList.remove('dangerBoader');
            document.getElementById('link').classList.remove('dangerBoader');

            document.getElementById('id').value = ""
            document.getElementById('version_id').value = default_version_id;
            document.getElementById('title').value = "";
            document.getElementById('info').value = "";
            document.getElementById('link').value = "";

            document.getElementById('modal-title').textContent = "Add Assets";

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){
            document.getElementById('version_id').classList.remove('dangerBoader');
            document.getElementById('title').classList.remove('dangerBoader');
            document.getElementById('info').classList.remove('dangerBoader');
            document.getElementById('link').classList.remove('dangerBoader');

            document.getElementById('id').value = data.id;
            document.getElementById('version_id').value = data.version_id;
            document.getElementById('title').value = data.title;
            document.getElementById('info').value = data.info;
            document.getElementById('link').value = data.link;

            document.getElementById('modal-title').textContent = "Edit Assets";

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }
    </script>
@endsection
