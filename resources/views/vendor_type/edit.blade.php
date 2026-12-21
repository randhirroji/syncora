@extends('layouts.backend')


@section('css_after')
    <style type="text/css">
        
    </style>

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Vendor Type</h2>
          <p>Edit and update vender type details for your organization.</p>
          <div class="breadcrumb">Dashboard / Vendor / Vendor Type / Edit</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('vendor_type.update')}}" method="post"  enctype="multipart/form-data" onsubmit="return formValidation();">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Edit Vendor Type</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="type_name">Name <span class="req">*</span></label>
                        <input type="text" class="form-input" id="type_name" name="type_name" value="{{$details->type_name}}">
                      </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-field">
                            <label class="form-label" for="type_description">Description</label>
                            <textarea class="form-control" id="type_description" name="type_description">{{$details->type_description}}</textarea>
                        </div>
                    </div>
                    
                    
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
        
        function formValidation() {
            isReturn = true;
            var type_name = document.getElementById('type_name').value;

            if(type_name){
                document.getElementById('type_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('type_name').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }
    </script>

@endsection