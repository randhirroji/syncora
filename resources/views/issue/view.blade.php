@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')

    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4 align-items-center">
            <h1 class="page-header mb-0">View Employee</h1>
        </div>
        <div class="row gx-5">
            <div class="col-lg-12">
                <form action="{{route('employee.update')}}" method="post">
                    @csrf
                    <input type="hidden" name="id" value="{{$details->id}}">
                    <div class="row">
                        <div class="col-sm-6">
                            <label class="form-label" for="name">Role</label>
                            <select class="form-control" id="role_id" name="role_id">
                                <option>Select</option>
                                @foreach($role_list as $key => $value)
                                    <option value="{{$value->id}}" @if($value->id == $details->work_sector) selected @endif>{{$value->role_name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="first_name">First Name</label>
                            <input class="form-control" id="first_name" type="text" name="first_name" placeholder=""  value="{{$details->first_name}}" />
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="last_name">Last Name</label>
                            <input class="form-control" id="last_name" type="text" name="last_name" placeholder=""  value="{{$details->last_name}}" />
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="emp_id">Employee ID</label>
                            <input class="form-control" id="emp_id" type="text" name="emp_id" placeholder=""  value="{{$details->emp_id}}" />
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="machine_id">Machine Id</label>
                            <input class="form-control" id="machine_id" type="text" name="machine_id" placeholder=""  value="{{$details->machine_id}}" />
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="email">Email (Official)</label>
                            <input class="form-control" id="email" type="text" name="email" placeholder=""  value="{{$details->email}}" />
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="skype_id">Skype (Official)</label>
                            <input class="form-control" id="skype_id" type="text" name="skype_id" placeholder=""  value="{{$details->skype_id}}" />
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="name">Work Sector</label>
                            <select class="form-control" id="work_sector" name="work_sector">
                                <option>Select</option>
                                @foreach($work_sector_list as $key => $value)
                                    <option value="{{$value->id}}" @if($value->id == $details->work_sector) selected @endif>{{$value->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="join_date">Join Date</label>
                            <input class="form-control" id="join_date" type="text" name="join_date" placeholder=""  value="{{$details->join_date}}" />
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="exampleFormControlInput">Status</label>
                            <div class="form-check">
                                <input class="form-check-input" id="status_active" type="radio" name="status" checked value="1" />
                                <label class="form-check-label" for="status_active">Active</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" id="status_inactive" type="radio" name="status" value="0" />
                                <label class="form-check-label" for="status_inactive">Inactive</label>
                            </div>
                        </div>

                        
                        <div class="col-lg-12 mt-5">
                            <button class="btn btn-primary" type="submit">Submit</button>
                        </div>
                        <div class="mb-5">
                            &nbsp;
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection


@section('js_after')

@endsection