@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4 align-items-center">
            <h1 class="page-header mb-0">Pending Approvals</h1>
        </div>
        <!-- Simple DataTables example-->
        <table id="datatablesSimple">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Emp ID</th>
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
                            <td>{{$row->email}}</td>
                            <td>{{$row->role_name}}</td>
                            <td>{{$row->emp_id}}</td>
                            <td>
                                @if($row->status == 1)
                                    <span class="btn btn-success btn-sm">Active</span>
                                @else
                                    <span class="btn btn-danger btn-sm">Inactive</span>
                                @endif
                            </td>
                            <td>
                                @if(isUserPermitted('user-list', 'edit'))
                                    <a href="{{route('employee.edit',['id'=>$row->id])}}" class="btn btn-primary btn-sm mr-1"><i class="material-icons">edit</i></a>
                                @endif
                                <a href="{{route('employee.view',['id'=>$row->id])}}" class="btn btn-success btn-sm mr-1"><i class="material-icons">visibility</i></a>
                                <a href="{{route('employee.view',['id'=>$row->id,'type' => 'communication'])}}" class="btn btn-success btn-sm mr-1"><i class="material-icons">add_comment</i> {{$row->communication}}</a>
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