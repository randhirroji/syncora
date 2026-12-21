@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Suggestion</h2>
          <p>Edit and update suggestion details for your organization.</p>
          <div class="breadcrumb">Dashboard / Suggestion / Edit Suggestion</div>
        </div>
    </section>

    <section class="company-profile-content">
        <form action="{{route('suggestion.update')}}" method="post" onsubmit="return formValidation();">
            @csrf
            <input type="hidden" name="id" value="{{$details->id}}">
            <div class="row g-4">
                <div class="col-xl-12">
                    <div class="s-card form-card">
                        <h3>Suggestion Details</h3>
                        <div class="form-grid">
                            <div class="row g-4">
                                @if(session()->get('pmz_user_type') == 'super_admin')
                                    <div class="col-md-6">
                                        <div class="form-field">
                                            <label for="company_id">Company </label>
                                            <select class="form-input" id="company_id" name="company_id" onchange="changeCompany();">
                                                <option value="">Select</option>
                                                @foreach($company_list as $value)
                                                    <option value="{{$value->id}}" @if($value->id == $details->company_id) selected @endif>{{$value->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-field">
                                            <label for="user_id">User </label>
                                            <select class="form-input" id="user_id" name="user_id">
                                                <option value="">Select</option>
                                                @foreach($user_list as $value)
                                                    <option value="{{$value->id}}" @if($value->id == $details->user_id) selected @endif>
                                                        @if(strtolower($value->title) != "other")
                                                            {{$value->title}} 
                                                        @endif
                                                        {{$value->first_name}} {{$value->middle_name}} {{$value->last_name}}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                @endif
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="title">Name <span class="req">*</span></label>
                                        <input type="text" class="form-input" id="title" name="title" value="{{$details->title}}" placeholder="Enter suggestion name">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="link">Video / Image Link</label>
                                        <input type="text" class="form-input" id="link" name="link" value="{{$details->link}}" placeholder="Enter video or image link">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-field">
                                        <label for="description">Description</label>
                                        <textarea class="form-input" id="description" name="description" rows="4">{{$details->description}}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-12">
                    <div class="s-card form-card">
                        <h3>Status</h3>
                        <div class="form-grid">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label>Status</label>
                                        <div class="status-radio-group">
                                            <label class="status-radio-item form-input @if($details->status == 1) active @endif" for="status_active">
                                                <input type="radio" id="status_active" name="status" value="1" @if($details->status == 1) checked @endif>
                                                <span class="status-radio-circle green"></span>
                                                <span class="status-radio-label">Active</span>
                                            </label>
                                            <label class="status-radio-item form-input @if($details->status == 0) active @endif" for="status_inactive">
                                                <input type="radio" id="status_inactive" name="status" value="0" @if($details->status == 0) checked @endif>
                                                <span class="status-radio-circle red"></span>
                                                <span class="status-radio-label">Inactive</span>
                                            </label>
                                        </div>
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

        document.querySelectorAll('.status-radio-item input[type="radio"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.status-radio-item').forEach(function(item) {
                    item.classList.remove('active');
                });
                this.closest('.status-radio-item').classList.add('active');
            });
        });

        function changeCompany() {
            var data = {};
            data.company_id = document.getElementById('company_id').value;

            $.get("{{route('common.user')}}", data)
              .done(function( response ) {
                console.log(response);
                response = JSON.parse(response);
                
                var role_modal_body = `<option value="">Select</option>`;
                response.result.forEach(function(val){
                    var user_full_name = "";

                    user_full_name += (val.title.toLowerCase() == 'other')?'':val.title;
                    user_full_name += (val.first_name)?' '+val.first_name:'';
                    user_full_name += (val.middle_name)?' '+val.middle_name:'';
                    user_full_name += (val.last_name)?' '+val.last_name:'';

                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+user_full_name+`
                  </option>`
                });
                document.getElementById('user_id').innerHTML = role_modal_body;
              });
        }

        function formValidation() {
            isReturn = true;
            var title = document.getElementById('title').value;

            if(title){
                document.getElementById('title').classList.remove('dangerBoader');
            }else{
                document.getElementById('title').classList.add('dangerBoader');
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
