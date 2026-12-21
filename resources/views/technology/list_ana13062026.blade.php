@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4" style="display:flex;">
            <div class="" style="width: calc(100% - 400px);">
                <h1 class="page-header mb-0">Technology Stack</h1>
            </div>
            <div style="display: flex;">
                @if(isUserPermitted('technology-list', 'export'))
                    <a href="javascript:void(0);" onclick="openExportModal();" style="display: flex;font-size: 20px;text-decoration: none !important;margin-right: 20px;">
                        <i class="material-icons">import_export</i> 
                        Import CSV
                    </a>
                @endif
                <a href="{{asset('')}}sample_csv/technology.csv" class="" style="display: flex;font-size: 20px;text-decoration: none !important;margin-right: 20px;" onclick="return confirm('Are you sure?');">
                    <i class="material-icons">download</i> 
                    Download CSV
                </a>
                @if(isUserPermitted('technology-list', 'add'))
                    <a href="{{route('technology.add')}}"  style="display: flex;font-size: 20px;text-decoration: none !important;">
                        <i class="material-icons">add</i> 
                        Add
                    </a>
                @endif
            </div>
        </div>
        <!-- Simple DataTables example-->
        <table id="datatablesSimple">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>User Name</th>
                    <th>Total User</th>
                    <th>Best Rate</th>
                    <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                            <td>{{$row->name}}</td>
                            <td>
                                @if($row->title)
                                    {{$row->title}} {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                                @else
                                    Company
                                @endif
                            </td>
                            <td>{{count($row->user_list)}}</td>
                            <td>
                                @if($row->best_rating)
                                    {{$row->best_rating->rate}}
                                @endif
                            </td>
                            <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                            <td>
                                <a href="{{route('technology.change',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="btn btn-success btn-sm">Active</span>
                                    @else
                                        <span class="btn btn-danger btn-sm">Inactive</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                @if(isUserPermitted('technology-list', 'edit'))
                                    <a href="{{route('technology.edit',['id'=>$row->id])}}" class="btn btn-primary btn-sm mr-1"><i class="material-icons">edit</i></a>
                                @endif
                                <a href="javascript:void(0);" class="btn btn-success btn-sm mr-1" onclick='viewDetails(<?php echo json_encode($row); ?>);'><i class="material-icons">visibility</i></a>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

    <div class="modal fade" id="exportModal" role="dialog"  data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
            <h4 class="modal-title" style="font-size: 20px; color:#fff;">Import CSV</h4>
          </div>
          <form method="post" action="{{route('technology.import')}}"   enctype="multipart/form-data"  onsubmit="return exportFormValidation();">
            @csrf
            <input type="hidden" name="company_id" id="company_id" value="{{session()->get('pmz_user_company_id')}}"> 
            <div class="modal-body">

                <div class="form-group mt-5">
                  <label for="csv_file">CSV  <span class="text-danger">*</span></label>
                  <input class="form-control" id="csv_file" type="file" name="csv_file" />
                </div>

                <div>
                    <small class="text-danger" id="goal_modal_error"></small>
                </div>
            </div>
            <div class="modal-footer mb-5">
              <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-info">
                Save
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>


    <div class="modal fade" id="openTechnologyModal" role="dialog">
      <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
                <h4 class="modal-title" style="font-size: 20px; color:#fff;">Employee List</h4>
            </div>
            <div class="modal-body">
                <table class="table table-bordered" style="margin-top: 20px;">
                  <thead>
                    <tr>
                      <th scope="col">#</th>
                      <th scope="col">Employee Name</th>
                      <th scope="col">Rate</th>
                    </tr>
                  </thead>
                  <tbody id="technology_tbody">
                  </tbody>
                </table>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
    <script type="text/javascript">
        function viewDetails(result) {
            console.log(result);
            var iHtml = ``;
            index = 0;
            result.user_list.forEach((val)=>{
                index = index + 1;
                iHtml = iHtml + `
                    <tr>
                      <th scope="row">`+index+`</th>
                      <td>`+val.first_name+` `+val.last_name+`</td>
                      <td>`+val.rate+`</td>
                    </tr>`;
            });

            document.getElementById('technology_tbody').innerHTML = iHtml;
            let modal = new bootstrap.Modal(document.getElementById('openTechnologyModal'));
            modal.show();
        }
    </script>
    <script type="text/javascript">
        
        function openExportModal() {
            let modal = new bootstrap.Modal(document.getElementById('exportModal'));
            modal.show();
        }

        function exportFormValidation() {
            isReturn = true;
            var exam_logo = document.getElementById("csv_file");
            var file = exam_logo.files[0];
            if(file){
                document.getElementById('csv_file').classList.remove('dangerBoader');
            }else{
                document.getElementById('csv_file').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }


    </script>
@endsection