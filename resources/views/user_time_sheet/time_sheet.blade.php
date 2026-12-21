@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4" style="display:flex;">
            <div class="" style="width: calc(100% - 50px);">
                <h1 class="page-header mb-0">Time sheet</h1>
            </div>
            <div>

            </div>
        </div>
        <div class="row" style="padding-bottom: 20px;">
          <div class="col-sm-6">
            <form method="get" action="">
              <div class="row">
                <div class="col-sm-6">
                  <select class="form-control" id="search_user_id" name="search_user_id">
                    <option value="">All</option>
                    @foreach($user_list as $value)
                        <option value="{{$value->id}}">{{$value->title}} {{$value->first_name}} {{$value->middle_name}} {{$value->last_name}}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-sm-6">
                  <button class="btn btn-primary" type="submit">Search</button>
                </div>
              </div>
            </form>
          </div>
          <div class="col-sm-6">
          </div>
        </div>
        <!-- Simple DataTables example-->
        <table id="datatablesSimple">
            <thead>
                <tr>
                    <th>User Name</th>
                    <th>Project</th>
                    <th>Title</th>
                    <th>Sheet Date</th>
                    <th>Time</th>
                    <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                            <td>{{$row->user_title}} {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}</td>
                            <td>{{$row->project_name}}</td>
                            <td>{{$row->title}}</td>
                            <td>{{date('Y/m/d', strtotime($row->sheet_date))}}</td>
                            <td>{{$row->hours}} : {{$row->minutes}}</td>
                            <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                            <td>
                                <a href="{{route('user_time_sheet.change',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="btn btn-success btn-sm">Active</span>
                                    @else
                                        <span class="btn btn-danger btn-sm">Inactive</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                <a href="{{route('user_time_sheet.edit',['id'=>$row->id])}}" class="btn btn-primary btn-sm mr-1"><i class="material-icons">edit</i></a>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

@endsection


@section('js_after')

@endsection