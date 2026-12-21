@extends('layouts.backend')


@section('css_after')
    <style type="text/css">
        
    </style>

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Ideabox</h2>
          <p>Edit and update ideabox details for your organization.</p>
          <div class="breadcrumb">Dashboard / Project / Ideabox / Edit</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('ideabox.update')}}" method="post"  enctype="multipart/form-data" onsubmit="return formValidation();">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Edit Ideabox</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="title">Title <span class="req">*</span></label>
                        <input type="text" class="form-input" id="title" name="title" value="{{$details->title}}">
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-field">
                        <label for="description">Description </label>
                        <textarea class="form-input" id="description" name="description" rows="4">{!!$details->description!!}</textarea>
                      </div>
                    </div>
                    <div class="col-md-12" style="text-align: right;">
                        <button type="button" class="btn btn-primary" onclick="openTagModal();"><i class="fa-solid fa-plus"></i> Add Tag</button>
                    </div>
                    <div class="col-md-12">
                      <div class="form-field">
                        <label for="tags">Tags</label>
                        <div id="tags">
                          @foreach($tag_list as $lc_id)
                            <input type="hidden" name="tag_id[]" value="{{$lc_id}}">
                          @endforeach
                        </div>
                        <div class="form-input" id="tags_div" onclick="clickLaunchCountries('tags');">
                          @if($details->tag_name)
                            {{$details->tag_name}}
                          @else
                            Select Tags
                          @endif
                        </div>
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