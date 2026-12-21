@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')

    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4 align-items-center">
            <h1 class="page-header mb-0">Add Role</h1>
        </div>
        <div class="row gx-5">
            <div class="col-lg-12">
                <form action="{{route('roles.save')}}" method="post">
                    @csrf
                    <input type="hidden" name="id" value="">
                    <div class="row">
                        <div class="col-lg-6">
                            <label class="form-label" for="name">Name</label>
                            <input class="form-control" id="name" name="name" type="text" placeholder=""  value="" />
                            @error('name')
                                <div class="invalid-feedback" role="alert" style="display:block;">
                                    <strong>{{ $errors->first('name') }}</strong>
                                </div>
                            @endif
                        </div>
                        
                        <div class="col-lg-6">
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
                            <div class="row">
                                @foreach($menus as $key=>$value)
                                    <div class="col-sm-4">
                                        <h5>{{$value->name}}</h5>
                                        @foreach($value->submenu as $k1 => $v1)
                                          <p><input type="checkbox" id="permissions_{{$value->id}}_{{$v1->id}}" name="permissions[{{$value->id}}][{{$v1->id}}]" checked>
                                          <label for="permissions_{{$value->id}}_{{$v1->id}}">{{$v1->name}}</label></p>
                                        @endforeach
                                    </div>
                                @endforeach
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