@extends('layouts.backend')


@section('css_after')
    <style type="text/css">
        
    </style>

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Add Ideabox</h2>
          <p>Add and configure new ideabox for your organization.</p>
          <div class="breadcrumb">Dashboard / Project / Ideabox / Add</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('ideabox.save')}}" method="post"  enctype="multipart/form-data" onsubmit="return formValidation();">
          @csrf
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Add Ideabox</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    
                    <div class="col-md-12">
                      <div class="form-field">
                        <label for="title">Title <span class="req">*</span></label>
                        <input type="text" class="form-input" id="title" name="title" value="">
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-field">
                        <label for="description">Description </label>
                        <textarea class="form-input" id="description" name="description" rows="4"></textarea>
                      </div>
                    </div>
                    <div class="col-md-12" style="text-align: right;">
                        <button type="button" class="btn btn-primary" onclick="openTagModal();"><i class="fa-solid fa-plus"></i> Add Tag</button>
                    </div>
                    <div class="col-md-12">
                      <div class="form-field">
                        <label for="tags">Tags </label>
                        <div id="tags"></div>
                        <div class="form-input" id="tags_div" onclick="clickLaunchCountries('tags');">
                          Select Tags
                        </div>
                      </div>
                    </div>

                    <div class="col-md-12">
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

    @include('ideabox.partials.tag_modals')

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
    @include('ideabox.partials.tag_modals_scripts')

@endsection