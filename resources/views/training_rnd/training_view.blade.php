@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')

    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4 align-items-center">
            <h1 class="page-header mb-0">View Training</h1>
        </div>
        <div class="row gx-5">
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-sm-6">
                        <label class="form-label" for="first_name">Technology</label>
                        <div class="form-control">
                            {{$details->technology_name}}&nbsp;
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="first_name">Title</label>
                        <div class="form-control">
                            {{$details->title}}&nbsp;
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <label class="form-label" for="first_name">Description</label>
                        <div class="form-control">
                            {!!$details->description!!}&nbsp;
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="first_name">Link</label>
                        <div class="form-control">
                            {{$details->text}}&nbsp;
                        </div>
                    </div>

                    <div class="col-sm-12 mt-5">
                        

                        <div class="row">
                            <div class="col-sm-8">
                                <h5>Training Log</h5>
                            </div>
                            <div class="col-sm-4" style="text-align: right;">
                                <button type="button" class="btn btn-primary btn-sm" onclick="openAddModel();">Add New Log</button>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-sm-12">
                                
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Description</th>
                                            <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(count($training_log)>0)
                                            @foreach ($training_log as $key=>$row)
                                                <tr>
                                                    <td>{{$row->title}}</td>
                                                    <td>{!!$row->description!!}</td>
                                                    <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                                                    <td>
                                                        <a href="javascript:void(0);" onclick='openEditModel(<?php echo json_encode($row); ?>);'  class="btn btn-primary btn-sm mr-1"><i class="material-icons">edit</i></a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @if(session()->get('pmz_user_type') == 'user')
                        
                    @endif
                    <div class="col-sm-12 mt-5" style="text-align:center;">
                        @if($training_user_detail->is_completed)
                            <a href="{{route('user_training.completed',['id'=>$training_user_detail->id])}}" class="btn btn-danger" onclick="return confirm('Are you sure?');">Uncomplete Training</a>
                        @else
                            <a href="{{route('user_training.completed',['id'=>$training_user_detail->id])}}" class="btn btn-success" onclick="return confirm('Are you sure?');">Complete Training</a>
                        @endif
                    </div>
                    <div class="mb-5">
                        &nbsp;
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="openModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-clipboard-list"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modal-title">Add Training Log</h4>
                <p class="app-modal-subtitle" id="modal-subtitle">Create a new training log entry</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('user_training.log_save')}}" enctype="multipart/form-data" onsubmit="return formValidation();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="training_id" id="training_id" value="{{$training_id}}">
                <input type="hidden" name="id" id="id" value="">
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="title">Title <span class="req">*</span></label>
                  <input class="form-input" id="title" type="text" name="title" placeholder="Enter log title" />
                </div>
                <div class="form-field">
                  <label for="description">Description</label>
                  <textarea class="form-input" id="description" name="description"></textarea>
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Log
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

            if(title){
                document.getElementById('title').classList.remove('dangerBoader');
            }else{
                document.getElementById('title').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }

        function openAddModel(){
            document.getElementById('title').classList.remove('dangerBoader');

            document.getElementById('modal-title').textContent = "Add Training Log";
            document.getElementById('modal-subtitle').textContent = "Create a new training log entry";

            document.getElementById('id').value = ""
            document.getElementById('title').value = "";
            document.getElementById('description').innerHTML = "";
            if (description && typeof description.setData === 'function') {
                description.setData("");
            }

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){
            document.getElementById('title').classList.remove('dangerBoader');

            document.getElementById('modal-title').textContent = "Edit Training Log";
            document.getElementById('modal-subtitle').textContent = "Update existing training log details";

            document.getElementById('id').value = data.id;
            document.getElementById('title').value = data.title;
            document.getElementById('description').innerHTML = data.description ?? "";
            if (description && typeof description.setData === 'function') {
                description.setData(data.description ?? "");
            }

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();

        }

        var description = "";
        ClassicEditor
                .create(document.querySelector('#description'))
                .then( editor => {
                    description = editor;
                } )
                .catch(error => {
                    console.error(error);
                });
    </script>
@endsection