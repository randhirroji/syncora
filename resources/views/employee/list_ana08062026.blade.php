@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4" style="display:flex;">
            <div class="" style="width: calc(100% - 50px);">
                <h1 class="page-header mb-0">Users</h1>
            </div>
            <div>
                @if(isUserPermitted('user-list', 'add'))
                    <a href="{{route('employee.add')}}" class="add_btn_custom">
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
                    <!-- <th>Branch Name</th> -->
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Emp ID</th>
                    <th>DOB</th>
                    <th>Profile Image</th>
                    <th>Is Verified</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                            <!-- <td>{{$row->email}}</td> -->
                            <td>
                                @if(strtolower($row->title) != "other")
                                    {{$row->title}} 
                                @endif
                                {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                            </td>
                            <td>{{$row->email}}</td>
                            <td>{{$row->role_name}}</td>
                            <td>{{$row->emp_id}}</td>
                            <td> @if($row->dob) {{date('dS M, Y', strtotime($row->dob))}} @endif</td>
                            <td>
                                @if($row->profile_image)
                                    <img src="{{asset('')}}uploads/user_images/thumbnail/{{$row->profile_image}}" style="width:50px;">
                                @else 
                                    <img src="{{asset('')}}image/avatar1.png" style="width:50px;">
                                @endif
                            </td>
                            <td>
                                <a href="{{route('employee.is_verified',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->is_verified == 1)
                                        <span class="btn btn-success btn-sm">Yes</span>
                                    @else
                                        <span class="btn btn-danger btn-sm">No</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                <a href="{{route('employee.change',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="btn btn-success btn-sm">Active</span>
                                    @else
                                        <span class="btn btn-danger btn-sm">Inactive</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                @if(isUserPermitted('user-list', 'edit'))
                                    <a href="{{route('employee.edit',['id'=>$row->id])}}" class="btn btn-primary btn-sm mr-1"><i class="material-icons">edit</i></a>
                                @endif
                                <a href="{{route('employee.view',['id'=>$row->id])}}" class="btn btn-success btn-sm mr-1"><i class="material-icons">visibility</i></a>
                                <a href="{{route('employee.view',['id'=>$row->id,'type' => 'communication'])}}" class="btn btn-success btn-sm mr-1"><i class="material-icons">add_comment</i> {{$row->communication}}</a>
                                <a href="{{route('employee.role_history',['id'=>$row->id])}}" class="btn btn-warning btn-sm mr-1"><i class="material-icons">list_alt</i></a>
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