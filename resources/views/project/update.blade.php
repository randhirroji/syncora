@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4 align-items-center">
            <h1 class="page-header mb-0">Project Updates</h1>
        </div>
        <div class="row gx-5">
            <div class="col-lg-12">
                @include('project.common')
            </div>
            <div class="col-lg-12 mb-4">
                <div class="row">
                    <div class="col-sm-6">
                        <form action="" method="get">
                            <input type="hidden" name="project_id" id="s_project_id" value="{{$project_id}}">
                            <div class="row">
                                <div class="col-sm-6">
                                    <select class="form-control" id="s_version_id" name="version_id">
                                        <option value="">All</option>
                                        @foreach($version_list as $value)
                                            <option value="{{$value->id}}" @if($version_id == $value->id) selected @endif>{{$value->version_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <button type="submit" class="btn btn-success btn-sm" style="margin-top: 4px;">Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-sm-6" style="text-align: right;">
                        <!-- <button type="button" class="btn btn-primary btn-sm" onclick="openAddModel();">Add New</button> -->
                    </div>
                </div>
            </div>
        </div>

        @include('partials.pagination_toolbar', ['placeholder' => 'Search updates...'])
        <table>
            <thead>
                <tr>
                    <th>Version Name</th>
                    <th>Development Target</th>
                    <th>Module</th>
                    <th>Release Note</th>
                    <th>Url</th>
                    <th>Upload</th>
                    <th>Created Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                            <td>{{$row->version_name}}</td>
                            <td>{{$row->deployment_target_name}}</td>
                            <td>{{$row->module_name}}</td>
                            <td>{{$row->release_note}}</td>
                            <td>{{$row->url}}</td>
                            <td>{{$row->upload}}</td>
                            <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                            <td>
                                <a href="{{route('project.updates.change',['id'=>$row->id,'project_id'=>$project_id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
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
        @include('partials.pagination_footer', ['list' => $list])
        <div class="d-flex mt-10 mb-4 align-items-center"></div>
    </div>



    <div class="modal fade" id="openModal" role="dialog">
      <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
            <h4 class="modal-title" style="font-size: 20px; color:#fff;">Add Updates</h4>
          </div>
          <form method="post" action="{{route('project.update.save')}}" enctype="multipart/form-data" onsubmit="return formValidation();">
            @csrf
            <div id="update_data_div" style="display: block;">
                <div class="modal-body">
                    <input type="hidden" name="project_id" id="project_id" value="{{$project_id}}">
                    <input type="hidden" name="id" id="id">
                    <div class="form-group mt-2">
                      <label for="version_id">Version</label>
                      <div class="form-control" id="version_id"></div>
                    </div>
                    <div class="form-group">
                      <label for="deployment_target_id">Deployment Target</label>
                      <div class="form-control" id="deployment_target_id"></div>
                    </div>
                    <div class="form-group">
                      <label for="modules_id">Modules</label>
                      <div class="form-control" id="modules_id"></div>
                    </div>
                    <div class="form-group">
                      <label for="delivery_date">Delivery Date</label>
                      <div class="form-control" id="delivery_date"></div>
                    </div>
                    <div class="form-group">
                      <label for="release_note">Release Note <span class="text-danger">*</span></label>
                      <textarea class="form-control" id="release_note" name="release_note"></textarea>
                    </div>
                    <div class="form-group">
                      <label for="url">Url <span class="text-danger">*</span></label>
                      <input class="form-control" id="url" type="text" name="url" />
                    </div>
                    <div class="form-group">
                      <label for="upload">Files </label>
                      <input class="form-control" id="upload" type="file" name="upload"/>
                    </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                  <button type="button" class="btn btn-info" onclick="clickNextButton();">
                    Next
                  </button>
                </div>
            </div>
            <div id="update_check_list_div" style="display: none;">
                <div class="modal-body">
                    <div style="padding: 0px 10px;" id="check_list_checkbox">
                        @foreach($check_list as $key => $value)
                            <div>
                                <div class="form-check">
                                  <input class="form-check-input item" type="checkbox" id="is_default_{{$key}}" name="is_default">
                                  <label class="form-check-label" for="is_default_{{$key}}">
                                    {{$value->name}}
                                  </label>
                                </div>
                            </div>
                        @endforeach
                        <div id="">
                            <small class="text-danger" id="check_list_error"></small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-info">
                    Save
                  </button>
                </div>
            </div>
          </form>
        </div>
      </div>
    </div>

@endsection


@section('js_after')

    <script type="text/javascript">
        var default_version_id = "{{$default_version_id}}";

        function clickNextButton() {
            isReturn = true;
            var release_note = document.getElementById('release_note').value;
            var url = document.getElementById('url').value;

            if(release_note){
                document.getElementById('release_note').classList.remove('dangerBoader');
            }else{
                document.getElementById('release_note').classList.add('dangerBoader');
                isReturn = false;
            }

            if(url){
                document.getElementById('url').classList.remove('dangerBoader');
            }else{
                document.getElementById('url').classList.add('dangerBoader');
                isReturn = false;
            }
            
            if(isReturn){
                document.getElementById('update_data_div').style.display = "none";
                document.getElementById('update_check_list_div').style.display = "block";
            }
        }

        function formValidation(){
            
            isReturn = true;

            

            if ($('#check_list_checkbox .item:checked').length == $('#check_list_checkbox .item').length) {
                document.getElementById('check_list_error').innerHTML = "";
            }else{
                document.getElementById('check_list_error').innerHTML = "Please check all check list.";
                isReturn = false;
            }

            // var upload = document.getElementById("upload");
            // var filed = upload.files[0];
            // if(filed){
            //     document.getElementById('upload').classList.remove('dangerBoader');
            // }else{
            //     document.getElementById('upload').classList.add('dangerBoader');
            //     isReturn = false;
            // }

            return isReturn;
        }
        
        function openAddModel(){
            document.getElementById('release_note').classList.remove('dangerBoader');
            document.getElementById('url').classList.remove('dangerBoader');

            document.getElementById('id').value = ""
            document.getElementById('version_id').value = default_version_id;
            document.getElementById('deployment_target_id').value = "";
            document.getElementById('release_note').value = "";
            document.getElementById('url').value = "";
            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){
            document.getElementById('update_data_div').style.display = "block";
            document.getElementById('update_check_list_div').style.display = "none";

            console.log(data);
            document.getElementById('release_note').classList.remove('dangerBoader');
            document.getElementById('url').classList.remove('dangerBoader');

            document.getElementById('id').value = data.id;
            document.getElementById('version_id').innerHTML = data.version_name;
            document.getElementById('deployment_target_id').innerHTML = data.deployment_target_name;
            document.getElementById('modules_id').innerHTML = data.module_name;
            document.getElementById('delivery_date').innerHTML = data.delivery_date;
            document.getElementById('release_note').value = data.release_note;
            document.getElementById('url').value = data.url;
            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();

        }
    </script>
@endsection