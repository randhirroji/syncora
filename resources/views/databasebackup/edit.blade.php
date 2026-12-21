@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')

    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4 align-items-center">
            <h1 class="page-header mb-0">Edit Delivery Department</h1>
        </div>
        <div class="row gx-5">
            <div class="col-lg-12">
                <form action="{{route('delivery_department.update')}}" method="post" onsubmit="return formValidation();">
                    @csrf
                    <input type="hidden" name="id" value="{{$details->id}}">
                    <div id="material-textfield">
                        <div class="row">
                            <div class="col-lg-6">
                                <label class="form-label" for="name">Name <span class="text-danger">*</span></label>
                                <input class="form-control" id="name" name="name" type="text" placeholder=""  value="{{$details->name}}" />
                            </div>
                            <div class="col-lg-12">
                                <label class="form-label" for="description">Description</label>
                                <textarea class="form-control" id="description" name="description">{{$details->description}}</textarea>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="exampleFormControlInput">Status</label>
                            <div class="form-check">
                                <input class="form-check-input" id="status_active" type="radio" name="status" value="1" @if($details->status == 1) checked  @endif  />
                                <label class="form-check-label" for="status_active">Active</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" id="status_inactive" type="radio" name="status" value="0"  @if($details->status == 0) checked  @endif />
                                <label class="form-check-label" for="status_inactive">Inactive</label>
                            </div>
                        </div>

                        <button class="btn btn-primary" type="submit">Submit</button>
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