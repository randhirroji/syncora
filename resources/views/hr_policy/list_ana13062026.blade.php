@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4" style="display:flex;">
            <div class="" style="width: calc(100% - 50px);">
                <h1 class="page-header mb-0">HR Policies</h1>
            </div>
            <div>
                @if(isUserPermitted('hr-policy-list', 'add'))
                    <a href="{{route('hr_policy.add')}}" class="add_btn_custom">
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
                    <th>Title</th>
                    <th>Date</th>
                    <th>Remark</th>
                    <th>Image</th>
                    <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                            <td>{{$row->title}}</td>
                            <td>{{$row->policy_date}}</td>
                            <td>{{$row->remark}}</td>
                            <td>
                                @if($row->upload_file)
                                    <a href="{{asset('')}}uploads/policy/{{$row->upload_file}}" target="_blank">
                                        Open
                                    </a>
                                @else

                                @endif
                            </td>
                            <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                            <td>
                                @if(session()->get('pmz_user_type') == 'company')
                                    <a href="{{route('hr_policy.change',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                        @if($row->status == 1)
                                            <span class="btn btn-success btn-sm">Active</span>
                                        @else
                                            <span class="btn btn-danger btn-sm">Inactive</span>
                                        @endif
                                    </a>
                                @else
                                    @if($row->status == 1)
                                        <span class="btn btn-success btn-sm">Active</span>
                                    @else
                                        <span class="btn btn-danger btn-sm">Inactive</span>
                                    @endif
                                @endif
                            </td>
                            
                            <td>
                                @if(isUserPermitted('hr-policy-list', 'edit'))
                                    <a href="{{route('hr_policy.edit',['id'=>$row->id])}}" class="btn btn-primary btn-sm mr-1"><i class="material-icons">edit</i></a>
                                @endif
                                @if(isUserPermitted('hr-policy-list', 'delete'))
                                    <a href="{{route('hr_policy.delete',['id'=>$row->id])}}" class="edit btn btn-danger btn-sm mr-1" onclick="javascript:return confirm('Do you really want to delete?');"><i class="material-icons">close</i></a>
                                @endif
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