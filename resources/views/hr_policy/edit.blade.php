@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit HR Policies</h2>
          <p>Update and manage your company's HR policy documents.</p>
          <div class="breadcrumb">Dashboard / HR Policy / Edit</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('hr_policy.update')}}" method="post"  enctype="multipart/form-data" onsubmit="return formValidation();">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Edit HR Policies</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="title">Title <span class="req">*</span></label>
                        <input type="text" class="form-input" id="title" name="title" value="{{$details->title}}">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="policy_date">Date <span class="req">*</span></label>
                        <div class="date-input-wrapper">
                          <i class="fa-regular fa-calendar"></i>
                          <input class="form-input" id="policy_date" name="policy_date" type="text" placeholder=""  value="{{$details->policy_date}}" />
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="upload_file">Upload File</label>
                        <div class="d-flex align-items-center gap-2">
                          <input class="form-input flex-grow-1" id="upload_file" type="file" name="upload_file" placeholder="" />
                          @if($details->upload_file)
                            <a href="{{asset('')}}uploads/policy/{{$details->upload_file}}" target="_blank" class="btn btn-preview mb-0">
                              <i class="fa-regular fa-eye"></i> Preview
                            </a>
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-field">
                        <label for="remark">Remark <span class="req">*</span></label>
                        <textarea class="form-input" id="remark" name="remark" rows="4">{{$details->remark}}</textarea>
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
    </script>
    <script type="text/javascript">
        function formValidation() {
            isReturn = true;
            var title = document.getElementById('title').value;
            var policy_date = document.getElementById('policy_date').value;
            var remark = document.getElementById('remark').value;

            if(title){
                document.getElementById('title').classList.remove('dangerBoader');
            }else{
                document.getElementById('title').classList.add('dangerBoader');
                isReturn = false;
            }

            if(policy_date){
                document.getElementById('policy_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('policy_date').classList.add('dangerBoader');
                isReturn = false;
            }

            if(remark){
                document.getElementById('remark').classList.remove('dangerBoader');
            }else{
                document.getElementById('remark').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }
    </script>
    <script type="text/javascript">
        $('#policy_date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });

        var remark = "";
        ClassicEditor
            .create(document.querySelector('#remark'))
            .then( editor => {
                remark = editor;
            } )
            .catch(error => {
                console.error(error);
            });
    </script>

@endsection