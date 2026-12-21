@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')

    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4 align-items-center">
            <h1 class="page-header mb-0">Add User Role Assignment</h1>
        </div>
        <div class="row gx-5">
            <div class="col-lg-12">
                <form action="{{route('user_role_assignment.save')}}" method="post" onsubmit="return formValidation();">
                    @csrf
                    <input type="hidden" name="id" value="">
                    <div class="row">
                        <div class="col-lg-6">
                            <label class="form-label" for="user_id">User Name</label>
                            <select class="form-control" id="user_id" name="user_id" onchange="changeUser();">
                                <option value="">Select</option>
                                @foreach($user_list as $value)
                                    <option value="{{$value->id}}">
                                        @if(strtolower($value->title) != "other")
                                            {{$value->title}} 
                                        @endif
                                        {{$value->first_name}} {{$value->middle_name}} {{$value->last_name}}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-6">
                            <label class="form-label" for="user_role_type_id">User role type</label>
                            <select class="form-control" id="user_role_type_id" name="user_role_type_id">
                                <option value="">Select</option>
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="percentage">Percentage</label>
                            <input class="form-control" id="percentage" name="percentage" type="number" placeholder=""  value="" />
                        </div>
                        <div class="col-lg-12">
                            <label class="form-label" for="description">Description</label>
                            <textarea class="form-control" id="description" name="description"></textarea>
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

        function changeUser(){

            var data = {};
            data.user_id = document.getElementById('user_id').value;

            $.get("{{route('common.user_role_type_list')}}", data)
            .done(function( response ) {
              console.log(response);
              response = JSON.parse(response);
              var indexM = 1;
              var role_modal_body = `<option value="">Select</option>`;
              response.result.forEach(function(val){
                var datee = new Date(val.created_at);
                role_modal_body = role_modal_body + `<option value="`+val.id+`">
                            `+val.name+`
                        </option>`;
                  indexM = indexM+1;
              });
              document.getElementById('user_role_type_id').innerHTML = role_modal_body;
            });
        }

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

        var description = "";
        ClassicEditor
                .create(document.querySelector('#description'))
                .then( editor => {
                    description = editor;
                } )
                .catch(error => {
                    console.error(error);
                });
    </script>

@endsection