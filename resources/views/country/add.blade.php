@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Add Country</h2>
          <p>Add and configure new country for your organization.</p>
          <div class="breadcrumb">Dashboard / CMS / Country / Add</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('country.save')}}" method="post" onsubmit="return formValidation();">
          @csrf
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Add Country</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="name">Name <span class="req">*</span></label>
                        <input type="text" class="form-input" id="name" name="name" value="">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="sortname">Sort Name <span class="req">*</span></label>
                        <input type="text" class="form-input" id="sortname" name="sortname" value="">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="phonecode">Phone Code <span class="req">*</span></label>
                        <input type="text" class="form-input" id="phonecode" name="phonecode" value="">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="currency_code">Currency Code </label>
                        <input type="text" class="form-input" id="currency_code" name="currency_code" value="">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="currency_name">Currency Name </label>
                        <input type="text" class="form-input" id="currency_name" name="currency_name" value="">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="currency_symbol">Currency Symbol </label>
                        <input type="text" class="form-input" id="currency_symbol" name="currency_symbol" value="">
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

        function formValidation(){
            var data = {};
            var successFlag = true;

            data.name = document.getElementById('name').value;
            if(data.name){
                document.getElementById('name').classList.remove('dangerBoader');
            }else{
                document.getElementById('name').classList.add('dangerBoader');
                successFlag = false;
            }

            data.sortname = document.getElementById('sortname').value;
            if(data.sortname){
                document.getElementById('sortname').classList.remove('dangerBoader');
            }else{
                document.getElementById('sortname').classList.add('dangerBoader');
                successFlag = false;
            }

            data.phonecode = document.getElementById('phonecode').value;
            if(data.phonecode){
                document.getElementById('phonecode').classList.remove('dangerBoader');
            }else{
                document.getElementById('phonecode').classList.add('dangerBoader');
                successFlag = false;
            }

            console.log(data);

            return successFlag;
        }
    </script>

@endsection