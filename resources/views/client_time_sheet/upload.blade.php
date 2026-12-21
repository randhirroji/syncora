@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Time Sheet Upload</h2>
          <p>Upload client timesheet CSV files to import data into the system.</p>
          <div class="breadcrumb">Dashboard / Clients / Upload Timesheet</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
        </div>
      </section>
      
      <section class="company-profile-content">
        <form method="post" action="{{route('client_time_sheet.upload_post')}}"  enctype="multipart/form-data" onsubmit="return formValidation();">
          @csrf
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Time Sheet Upload</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="project_id">Project</label>
                        <select class="form-input" id="project_id" name="project_id">
                          <option value="">Select</option>
                            @foreach($project_list as $value)
                                <option value="{{$value->id}}">
                                    @if($value->project_type == "Project")
                                        {{$value->project_name}}
                                    @else
                                        {{$value->product_name}}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="csv_file">CSV <span class="req">*</span></label>
                        <div class="logo-upload-wrapper">
                          <input type="file" class="form-input" name="csv_file" id="csv_file" accept=".csv">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="company-profile-footer">
              <div class="s-card security-notice">
                <i class="fa-solid fa-shield-halved"></i> Only CSV files are supported for timesheet upload.
              </div>
              <div class="company-actions">
                <button type="reset" class="btn">Reset</button>
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-upload"></i>
                  Upload</button>
              </div>
            </div>
          </div>

          <div class="mb-5">&nbsp;</div>
        </form>
      </section>

@endsection


@section('js_after')
    <script type="text/javascript">
       
    </script>

@endsection