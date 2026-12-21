@extends('layouts.backend')


@section('css_after')
    <style type="text/css">
        
    </style>

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Add Role Category</h2>
          <p>Create and configure new role categories for your organization.</p>
          <div class="breadcrumb">Dashboard / Role Categories / Add Role Category</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('role_category.save')}}" method="post"  enctype="multipart/form-data" onsubmit="return formValidation();">
          @csrf
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Add Role Categories</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="name">Name <span class="req">*</span></label>
                        <input type="text" class="form-input" id="name" name="name" value="">
                      </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-field">
                            <label for="description">Description</label>
                            <textarea class="form-input" id="description" name="description" rows="4"></textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-field">
                            <label>Status</label>
                            <div class="status-radio-group">
                                <label class="status-radio-item form-input active" for="status_active">
                                    <input type="radio" id="status_active" name="status" value="1" checked>
                                    <span class="status-radio-circle green"></span>
                                    <span class="status-radio-label">Active</span>
                                </label>
                                <label class="status-radio-item form-input" for="status_inactive">
                                    <input type="radio" id="status_inactive" name="status" value="0">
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