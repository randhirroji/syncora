@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4 align-items-center">
            <h1 class="page-header mb-0">Technology</h1>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search technologies...'])
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Technology Name</th>
                        <th>Total User</th>
                        <th>Best Rate</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($list)>0)
                        @foreach ($list as $key=>$row)
                            <tr>
                                <td>{{$row->name}}</td>
                                <td>{{$row->total_count}}</td>
                                <td>{{$row->best_rating->rate}}</td>
                                <td>
                                    <a href="javascript:void(0);" class="btn btn-success btn-sm mr-1" onclick='viewDetails(<?php echo json_encode($row); ?>);'><i class="material-icons">visibility</i></a>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
        @include('partials.pagination_footer', ['list' => $list])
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
            $('#openTechnologyModal').modal('show');
        }
    </script>
@endsection