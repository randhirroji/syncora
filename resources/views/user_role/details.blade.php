@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4" style="display:flex;">
            <div class="" style="width: calc(100% - 50px);">
                <h1 class="page-header mb-0">Role View</h1>
            </div>
            <div>

            </div>
        </div>
        <!-- Simple DataTables example-->
        <table class="table  table-bordered">
            <tbody>
                <tr>
                    <td style="width:30%;">Designation</td>
                    <td style="width:70%;">{{$user_role->name}}</td>
                </tr>
                <tr>
                    <td>Role Definition</td>
                    <td>{!!$user_role->description!!}</td>
                </tr>
                @if(count($user_role_user_role_type)>0)
                    @foreach ($user_role_user_role_type as $key=>$row)
                        <tr>
                            <td>{{$row->user_role_type_name}}</td>
                            <td>
                                @if(count($row->responsibility)>0)
                                    @foreach ($row->responsibility as $value)
                                        <div style="margin-bottom: 20px;">
                                            <div style="font-size: 20px;font-weight: 500;">
                                                {{$value->name}}
                                            </div>
                                            <div>
                                                {!!$value->description!!}
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>

        <div class="row">
            <div class="col-sm-12 text-center">
                <a href="{{route('user_role')}}" class="btn btn-primary" type="submit">Submit</a>
            </div>
        </div>
        
        <div class="mb-5">
            &nbsp;
        </div>
    </div>

@endsection


@section('js_after')

@endsection