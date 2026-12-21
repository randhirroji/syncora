@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4" style="display:flex;">
            <div class="" style="width: calc(100% - 50px);">
                <h1 class="page-header mb-0">Time Sheet Download</h1>
            </div>
        </div>


        <div class="row" style="padding-bottom: 20px;">
          <div class="col-sm-12">
            <form method="get" action="{{route('client_time_sheet.download_post')}}">
              <div class="row">
                <div class="col-sm-3">
                    <label class="form-label" for="project_id">Project</label>
                    <select class="form-control" id="project_id" name="project_id">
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
                <div class="col-sm-3">
                    <label class="form-label" for="start_date">Start Date <span class="text-danger">*</span></label>
                    <input class="form-control" id="start_date" type="text" name="start_date" placeholder=""  value="" />
                </div>
                <div class="col-sm-3">
                    <label class="form-label" for="end_date">End Date <span class="text-danger">*</span></label>
                    <input class="form-control" id="end_date" type="text" name="end_date" placeholder=""  value="" />
                </div>
                <div class="col-sm-3">
                  <button class="btn btn-primary" type="submit" style="margin-top: 25px;">Search</button>
                </div>
              </div>
            </form>
          </div>
        </div>



    </div>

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