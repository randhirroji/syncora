@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4 align-items-center">
            <h1 class="page-header mb-0">Approved Leaves</h1>
        </div>
        <!-- Simple DataTables example-->
        <table id="datatablesSimple">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Reason</th>
                    <th>From Date</th>
                    <th>To Date</th>
                    <th>Admin Comment</th>
                    <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                    <th>Status</th>
                    @if(session()->get('pmz_user_type') == 'company')
                        <th>Action</th>
                    @endif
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
                            <td>{{$row->leave_reason}}</td>
                            <td>{{$row->from_date}}</td>
                            <td>{{$row->to_date}}</td>
                            <td>{{$row->accept_comment}}</td>
                            <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                            <td>
                                @if($row->status == 1)
                                    <span class="btn btn-success btn-sm">Approved</span>
                                @elseif($row->status == 2)
                                    <span class="btn btn-warning btn-sm">In Review</span>
                                @else
                                    <span class="btn btn-danger btn-sm">Rejected</span>
                                @endif
                            </td>
                            @if(session()->get('pmz_user_type') == 'company')
                                <td>
                                    <a href="{{route('leave.edit',['id'=>$row->id])}}" class="btn btn-primary btn-sm mr-1"><i class="material-icons">edit</i></a>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

@endsection


@section('js_after')

@endsection