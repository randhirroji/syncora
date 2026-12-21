@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
            <h2>Project Completed</h2>
            <p>Manage and track all completed project deliverables and source code links.</p>
            <div class="breadcrumb">Dashboard / Project / Completed</div>
        </div>
        <div class="page-actions">
            <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
            @if($open_is_add)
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
            <h3>All Completed Items</h3>
            <div class="filters">
                @if(session()->get('pmz_user_type') == 'company')
                    @if($project_details->is_completed == 0)
                        <a href="{{route('project.completed.completed',['project_id'=>$project_id])}}" class="select btn btn-primary" onclick="return confirm('Are you sure?');">
                            <i class="fa-solid fa-circle-check"></i> Mark as Completed
                        </a>
                    @else
                        <a href="{{route('project.completed.completed',['project_id'=>$project_id])}}" class="select btn btn-primary" onclick="return confirm('Are you sure?');">
                            <i class="fa-solid fa-circle-xmark"></i> Mark as Uncompleted
                        </a>
                    @endif
                @endif
            </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search completed items...'])
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox"></th>
                        <th>User Name</th>
                        <th>Title</th>
                        <th>Source Code Link</th>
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
                                <td>
                                    @if(strtolower($row->user_title) != "other")
                                        {{$row->user_title}}
                                    @endif
                                    {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                                </td>
                                <td><b>{{$row->title}}</b></td>
                                <td>
                                    <a href="{{$row->link}}" target="_blank" title="{{$row->link}}" style="text-decoration: none; color: var(--primary);">
                                        {{ \Illuminate\Support\Str::limit($row->link, 40) }}
                                    </a>
                                </td>
                                <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                                <td>
                                    <a href="{{route('project.completed.change',['id'=>$row->id,'project_id'=>$project_id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
                                        @if($row->status == 1)
                                            <span class="status active-s"><span>&#9679;</span> Active</span>
                                        @else
                                            <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                        @endif
                                    </a>
                                </td>
                                <td>
                                    <div class="actions">
                                        @if($open_is_add)
                                            <a href="javascript:void(0);" onclick='openEditModel(<?php echo json_encode($row); ?>);' class="act edit"><i class="fa-solid fa-pen"></i></a>
                                        @endif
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
                <i class="fa-solid fa-circle-check"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modalTitle">Add Completed Item</h4>
                <p class="app-modal-subtitle">Create a new completed deliverable entry</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('project.completed.save')}}" onsubmit="return formValidation();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="project_id" id="project_id" value="{{$project_id}}">
                <input type="hidden" name="nda_id" id="nda_id">
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="title">Title <span class="req">*</span></label>
                  <input class="form-input" id="title" type="text" name="title" placeholder="Enter title" />
                </div>
                <div class="form-field">
                  <label for="link">Source Code Link <span class="req">*</span></label>
                  <input class="form-input" id="link" type="text" name="link" placeholder="Enter source code URL" />
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn-primary">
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

        function formValidation(){
            isReturn = true;
            var title = document.getElementById('title').value;
            var link = document.getElementById('link').value;

            if(title){
                document.getElementById('title').classList.remove('dangerBoader');
            }else{
                document.getElementById('title').classList.add('dangerBoader');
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
            document.getElementById('title').classList.remove('dangerBoader');
            document.getElementById('link').classList.remove('dangerBoader');

            document.getElementById('nda_id').value = ""
            document.getElementById('title').value = "";
            document.getElementById('link').value = "";
            document.getElementById('modalTitle').textContent = "Add Completed Item";

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){
            document.getElementById('title').classList.remove('dangerBoader');
            document.getElementById('link').classList.remove('dangerBoader');

            document.getElementById('nda_id').value = data.id;
            document.getElementById('title').value = data.title;
            document.getElementById('link').value = data.link;
            document.getElementById('modalTitle').textContent = "Edit Completed Item";

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();

        }

    </script>
@endsection
