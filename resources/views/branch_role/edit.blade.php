@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')

    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4 align-items-center">
            <h1 class="page-header mb-0">Edit Branch Role</h1>
        </div>
        <div class="row gx-5">
            <div class="col-lg-12">
                <form action="{{route('branch_role.update')}}" method="post" onsubmit="return formValidation();">
                    @csrf
                    <input type="hidden" name="id" value="{{$details->id}}">
                    <div class="row">
                        <div class="col-lg-6">
                            <label class="form-label" for="name">Name</label>
                            <input class="form-control" id="name" name="name" type="text" placeholder=""  value="{{$details->name}}" />
                            @error('name')
                                <div class="invalid-feedback" role="alert" style="display:block;">
                                    <strong>{{ $errors->first('name') }}</strong>
                                </div>
                            @endif
                        </div>
                        
                        <div class="col-lg-6">
                            <label class="form-label" for="exampleFormControlInput">Status</label>
                            <div style="display: flex;">
                                <div class="form-check">
                                    <input class="form-check-input" id="status_active" type="radio" name="status" @if($details->status == 1) checked  @endif value="1" />
                                    <label class="form-check-label" for="status_active">Active</label>
                                </div>
                                <div class="form-check" style="margin-left: 20px;">
                                    <input class="form-check-input" id="status_inactive" type="radio" name="status" @if($details->status == 0) checked  @endif value="0" />
                                    <label class="form-check-label" for="status_inactive">Inactive</label>
                                </div>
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
    <script type="text/javascript">
        function formValidation() {
            isReturn = true;
            var name = document.getElementById('name').value;

            if(name){
                document.getElementById('name').classList.remove('dangerBoader');
            }else{
                document.getElementById('name').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }
    </script>

@endsection