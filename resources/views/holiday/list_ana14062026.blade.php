@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4" style="display:flex;">
            <div class="" style="width: calc(100% - 50px);">
                <h1 class="page-header mb-0">Holidays</h1>
            </div>
            <div>
                @if(isUserPermitted('holiday-list', 'list'))
                    <a href="{{route('holiday.add')}}" class="add_btn_custom">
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
                    <th>Financial Year</th>
                    <th>Master Holiday</th>
                    <th>From Date</th>
                    <th>To Date</th>
                    <th>No of Holidays</th>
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
                            <td>{{$row->financial_year_title}}</td>
                            <td>{{$row->holiday_master_name}}</td>
                            <td>{{$row->t_start}}</td>
                            <td>{{$row->t_end}}</td>
                            <td>{{ \Carbon\Carbon::parse($row->t_end)->diffInDays(\Carbon\Carbon::parse($row->t_start)) + 1 }}</td>
                            <td>
                                @if($row->holiday_image)
                                    <img src="{{asset('')}}uploads/holiday_image/{{$row->holiday_image}}" width="40px;">
                                @else
                                    <img src="{{asset('')}}image/holiday_default.png" width="40px;">
                                @endif
                            </td>
                            <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                            <td>
                                @if(session()->get('pmz_user_type') == 'company')
                                    <a href="{{route('holiday.change',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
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
                                @if(isUserPermitted('holiday-list', 'edit'))
                                    <a href="{{route('holiday.edit',['id'=>$row->id])}}" class="btn btn-primary btn-sm mr-1"><i class="material-icons">edit</i></a>
                                @endif

                                @if(isUserPermitted('holiday-list', 'delete'))
                                    <a href="{{route('holiday.delete',['id'=>$row->id])}}" class="edit btn btn-danger btn-sm mr-1" onclick="javascript:return confirm('Do you really want to cancel booking?');"><i class="material-icons">close</i></a>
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