@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Setting</h2>
          <p>Update system setting configuration details.</p>
          <div class="breadcrumb">Dashboard / Settings / Edit Setting</div>
        </div>
    </section>

    <section class="company-profile-content">
        <form action="{{route('updateSetting')}}" method="post" onsubmit="return formValidation();">
            @csrf
            <input type="hidden" name="id" value="{{$details->id}}">
            <div class="row g-4">
                <div class="col-xl-12">
                    <div class="s-card form-card">
                        <h3>Setting Information</h3>
                        <div class="form-grid">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="name">Name <span class="req">*</span></label>
                                        <input type="text" class="form-input" id="name" name="name" value="{{$details->name}}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="value">Value <span class="req">*</span></label>
                                        <input type="text" class="form-input" id="value" name="value" value="{{$details->value}}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="company-profile-footer">
                <div class="s-card security-notice">
                    <i class="fa-solid fa-shield-halved"></i> Your information is secure and encrypted.
                </div>
                <div class="company-actions">
                    <button type="submit" class="btn btn-primary">Submit <i class="fa-solid fa-arrow-right"></i></button>
                </div>
            </div>

            <div class="mb-5">&nbsp;</div>
        </form>
    </section>

@endsection


@section('js_after')
    <script type="text/javascript">
        function formValidation() {
            var isReturn = true;
            var name = document.getElementById('name').value;
            var value = document.getElementById('value').value;

            if(name){
                document.getElementById('name').classList.remove('dangerBoader');
            }else{
                document.getElementById('name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(value){
                document.getElementById('value').classList.remove('dangerBoader');
            }else{
                document.getElementById('value').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }
    </script>

@endsection