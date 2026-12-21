@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Time Sheet Download</h2>
          <p>Generate and download client timesheet reports for a date range.</p>
          <div class="breadcrumb">Dashboard / Clients / Download Timesheet</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
        </div>
      </section>
      
      <section class="company-profile-content">
        <form method="get" action="{{route('client_time_sheet.download_post')}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Time Sheet Download</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-4">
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
                    <div class="col-md-4">
                      <div class="form-field">
                        <label for="start_date">Start Date <span class="req">*</span></label>
                        <div class="date-input-wrapper">
                          <i class="fa-regular fa-calendar"></i>
                          <input type="text" class="form-input" id="start_date" name="start_date"  value=""
                            placeholder="Select start date">
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="form-field">
                        <label for="end_date">End Date <span class="req">*</span></label>
                        <div class="date-input-wrapper">
                          <i class="fa-regular fa-calendar"></i>
                          <input type="text" class="form-input" id="end_date" type="text" name="end_date"  value=""
                            placeholder="Select end date">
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
              <i class="fa-solid fa-shield-halved"></i> Reports are generated securely for the selected range.
            </div>
            <div class="company-actions">
              <button type="reset" class="btn">Reset</button>
              <button type="submit" class="btn btn-primary"><i class="fa-solid fa-download"></i>
                Download</button>
            </div>
          </div>

          <div class="mb-5">&nbsp;</div>
        </form>
      </section>

@endsection


@section('js_after')
    <script type="text/javascript">
        $('#start_date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });
       
        $('#end_date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });
    </script>

@endsection