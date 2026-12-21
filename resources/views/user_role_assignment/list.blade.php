@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4" style="display:flex;">
            <div class="" style="width: calc(100% - 50px);">
                <h1 class="page-header mb-0">User Role Assignment</h1>
            </div>
            <div>
                
                @if(isUserPermitted('user-role-type-list', 'add'))
                    <a href="{{route('user_role_assignment.add')}}" class=""  style="display: flex;font-size: 20px;text-decoration: none !important;">
                        <i class="material-icons">add</i> 
                        Add
                    </a>
                @endif
            </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search user name, role type, or percentage...'])
        <div class="table-wrap">
            <table>
            <thead>
                <tr>
                    <th>User Name</th>
                    <th>User role type</th>
                    <th>Percentage</th>
                    <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                            <td>
                                @if(strtolower($row->title) != "other")
                                    {{$row->title}} 
                                @endif
                                {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                            </td>
                            <td>{{$row->user_role_type_name}}</td>
                            <td>{{$row->percentage}}</td>
                            <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                            <td>
                                <a href="{{route('user_role_assignment.change',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="btn btn-success btn-sm">Active</span>
                                    @else
                                        <span class="btn btn-danger btn-sm">Inactive</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                @if(isUserPermitted('user-role-type-list', 'edit'))
                                    <a href="{{route('user_role_assignment.edit',['id'=>$row->id])}}" class="btn btn-primary btn-sm mr-1"><i class="material-icons">edit</i></a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
        </div>
        @include('partials.pagination_footer', ['list' => $list])
    </div>

    <div class="modal fade" id="exportModal" role="dialog"  data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
            <h4 class="modal-title" style="font-size: 20px; color:#fff;">Import CSV</h4>
          </div>
          <form method="post" action="{{route('branch_role.import')}}"   enctype="multipart/form-data"  onsubmit="return exportFormValidation();">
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

@endsection


@section('js_after')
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