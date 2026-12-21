@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4 align-items-center">
            <h1 class="page-header mb-0">Employee</h1>
        </div>
        <!-- Simple DataTables example-->
        <table id="datatablesSimple">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Emp ID</th>
                    <th>DOB</th>
                    <th>Icon</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                            <td>{{$row->first_name}} {{$row->last_name}}</td>
                            <td>{{$row->email}}</td>
                            <td>{{$row->role_id}}</td>
                            <td>{{$row->emp_id}}</td>
                            <td>{{date('dS M, Y', strtotime($row->dob))}}</td>
                            <td>
                                @if($row->profile_image)
                                    <img src="{{url('')}}/uploads/user_images/thumb/{{$row->profile_image}}" style="width:50px;">
                                @else 

                                @endif
                            </td>
                            <td>{{$row->status}}</td>
                            <td>
                                <a href="{{route('employee.edit',['id'=>$row->id])}}" class="btn btn-primary btn-sm mr-1"><i class="material-icons">edit</i></a>
                                <a href="{{route('employee.view',['id'=>$row->id])}}" class="btn btn-success btn-sm mr-1"><i class="material-icons">visibility</i></a>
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