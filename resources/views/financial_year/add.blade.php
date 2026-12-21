@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Add Fiscal Year</h2>
          <p>Create a new fiscal year for your organization.</p>
          <div class="breadcrumb">Dashboard / Financial Year / Add</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('financial_year.save')}}" method="post" onsubmit="return formValidation();">
          @csrf
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Add Fiscal Year Details</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="title">Title <span class="req">*</span></label>
                        <input type="text" class="form-input" id="title" name="title" value="">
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
                        <label for="start_date">Start Date <span class="req">*</span></label>
                        <div class="date-input-wrapper">
                          <i class="fa-regular fa-calendar"></i>
                          <input class="form-input" id="start_date" name="start_date" type="text" placeholder="" value="" />
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="end_date">End Date <span class="req">*</span></label>
                        <div class="date-input-wrapper">
                          <i class="fa-regular fa-calendar"></i>
                          <input class="form-input" id="end_date" name="end_date" type="text" placeholder="" value="" />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Settings</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6">
                      <div class="form-field">
                        <label>Is Default</label>
                        <div class="status-radio-group">
                          <label class="status-radio-item form-input active" for="is_default_active">
                            <input type="radio" id="is_default_active" name="is_default" checked value="1">
                            <span class="status-radio-circle green"></span>
                            <span class="status-radio-label">Yes</span>
                          </label>
                          <label class="status-radio-item form-input" for="is_default_inactive">
                            <input type="radio" id="is_default_inactive" name="is_default" value="0">
                            <span class="status-radio-circle red"></span>
                            <span class="status-radio-label">No</span>
                          </label>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label>Status</label>
                        <div class="status-radio-group">
                          <label class="status-radio-item form-input active" for="status_active">
                            <input type="radio" id="status_active" name="status" checked value="1">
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
                var group = this.closest('.status-radio-group');
                group.querySelectorAll('.status-radio-item').forEach(function(item) {
                    item.classList.remove('active');
                });
                this.closest('.status-radio-item').classList.add('active');
            });
        });

        function formValidation() {
            isReturn = true;
            var title = document.getElementById('title').value;
            var start_date = document.getElementById('start_date').value;
            var end_date = document.getElementById('end_date').value;

            if(title){
                document.getElementById('title').classList.remove('dangerBoader');
            }else{
                document.getElementById('title').classList.add('dangerBoader');
                isReturn = false;
            }

            if(start_date){
                document.getElementById('start_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('start_date').classList.add('dangerBoader');
                isReturn = false;
            }

            if(end_date){
                document.getElementById('end_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('end_date').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }

        $('#start_date').datepicker({
            autoclose: true,
            format: "yyyy-mm-dd"
        });
        $('#end_date').datepicker({
            autoclose: true,
            format: "yyyy-mm-dd"
        });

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