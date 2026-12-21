@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4" style="display:flex;">
            <div class="" style="width: calc(100% - 50px);">
                <h1 class="page-header mb-0">Role</h1>
            </div>
            <div>
                @if(isUserPermitted('user-role-list', 'add'))
                    <a href="{{route('user_role.add')}}" class="add_btn_custom">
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
                    <th>Role Name</th>
                    <th>Description</th>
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
                            <td>{!!$row->description!!}</td>
                            <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                            <td>
                                <a href="{{route('user_role.change',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="btn btn-success btn-sm">Active</span>
                                    @else
                                        <span class="btn btn-danger btn-sm">Inactive</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                @if(isUserPermitted('user-role-list', 'edit'))
                                    <a href="{{route('user_role.edit',['id'=>$row->id])}}" class="btn btn-primary btn-sm mr-1"><i class="material-icons">edit</i></a>
                                @endif

                                <!-- <a href="{{route('user_role.view',['id'=>$row->id])}}" class="btn btn-primary btn-sm mr-1"><i class="material-icons">visibility</i></a> -->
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