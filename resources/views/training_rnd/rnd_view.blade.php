@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')

    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4 align-items-center">
            <h1 class="page-header mb-0">View RND</h1>
        </div>
        <div class="row gx-5">
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-sm-6">
                        <label class="form-label" for="first_name">Type</label>
                        <div class="form-control">
                            {{$details->project_type}}
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="first_name">Type</label>
                        <div class="form-control">
                            {{$details->project_type}}
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="first_name">Title</label>
                        <div class="form-control">
                            {{$details->title}}
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="first_name">Description</label>
                        <div class="form-control">
                            {{$details->description}}
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="first_name">Keyword</label>
                        <div class="form-control">
                            @foreach($rnd_keyword as $value)
                                <span style="
                                    background-color: #e4e4e4;
                                    border: 1px solid #aaa;
                                    border-radius: 4px;
                                    box-sizing: border-box;
                                    display: inline-block;
                                    position: relative;
                                    max-width: 100%;
                                    overflow: hidden;
                                    text-overflow: ellipsis;
                                    vertical-align: bottom;
                                    white-space: nowrap;
                                    padding-left: 2px;
                                    padding-right: 5px;
                                ">{{$value->name}}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-sm-12 mt-5">
                        

                        <div class="row">
                            <div class="col-sm-8">
                                <h5>RND Log</h5>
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
                                            <th>Link</th>
                                            <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(count($rnd_log)>0)
                                            @foreach ($rnd_log as $key=>$row)
                                                <tr>
                                                    <td>{{$row->title}}</td>
                                                    <td>{!!$row->description!!}</td>
                                                    <td>{{$row->link}}</td>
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

                    
                    <div class="col-sm-12 mt-5" style="text-align:center;">
                        @if($rnd_user_detail->is_completed)
                            <a href="{{route('user_rnd.completed',['id'=>$rnd_user_detail->id])}}" class="btn btn-danger" onclick="return confirm('Are you sure?');">Uncomplete Training</a>
                        @else
                            <a href="{{route('user_rnd.completed',['id'=>$rnd_user_detail->id])}}" class="btn btn-success" onclick="return confirm('Are you sure?');">Complete Training</a>
                        @endif
                    </div>
                    <div class="mb-5">
                        &nbsp;
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="openModal" role="dialog">
      <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
            <h4 class="modal-title" style="font-size: 20px; color:#fff;">Add RND Log</h4>
          </div>
          <form method="post" action="{{route('user_rnd.log_save')}}"  enctype="multipart/form-data" onsubmit="return formValidation();">
            @csrf
            <div class="modal-body">
                <input type="hidden" name="rnd_id" id="rnd_id" value="{{$rnd_id}}">
                <input type="hidden" name="id" id="id" value="">
                <div class="form-group">
                  <label for="title">Title <span class="text-danger">*</span></label>
                  <input class="form-control" id="title" type="text" name="title" />
                </div>
                <div class="form-group">
                  <label for="description">Description</label>
                  <textarea  class="form-control" id="description" name="description" ></textarea>
                </div>
                <div class="form-group">
                  <label for="link">Link</label>
                  <input class="form-control" id="link" type="text" name="link" />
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
            
            document.getElementById('id').value = ""
            document.getElementById('link').value = "";
            document.getElementById('title').value = "";
            document.getElementById('description').innerHTML = "";
            description.setData("");

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){
            document.getElementById('title').classList.remove('dangerBoader');
            
            document.getElementById('id').value = data.id;
            document.getElementById('link').value = data.link;
            document.getElementById('title').value = data.title;
            document.getElementById('description').innerHTML = data.description;
            description.setData(data.description);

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