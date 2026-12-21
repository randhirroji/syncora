@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')

    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4 align-items-center">
            <h1 class="page-header mb-0">Add Email Content</h1>
        </div>
        <div class="row gx-5">
            <div class="col-lg-12">
                <form action="{{route('email_content.save')}}" method="post" enctype="multipart/form-data" onsubmit="return formValidation();">
                    @csrf
                    <div class="row">
                        <div class="col-lg-6">
                            <label class="form-label" for="name">Name</label>
                            <input class="form-control" id="name" name="name" type="text" placeholder=""  value="" />
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="key_name">Key Name</label>
                            <input class="form-control" id="key_name" name="key_name" type="text" placeholder=""  value="" />
                        </div>
                        <div class="col-lg-12">
                            <label class="form-label" for="description">Description</label>
                            <textarea class="form-control" id="description" name="description"></textarea>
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
    <script type="text/javascript">

        ClassicEditor
                .create(document.querySelector('#description'))
                .then( editor => {
                    description = editor;
                } )
                .catch(error => {
                    console.error(error);
                });
        function formValidation() {
            isReturn = true;
            var name = document.getElementById('name').value;

            if(name){
                document.getElementById('name').classList.remove('dangerBoader');
            }else{
                document.getElementById('name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(key_name){
                document.getElementById('key_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('key_name').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }
    </script>

@endsection