@extends('layouts.backend')


@section('css_after')
    <style>
        .status-radio-circle.amber {
            border-color: #b0b9d3;
        }
        .status-radio-item.active .status-radio-circle.amber {
            border-color: #f59e0b;
            background: #f59e0b;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, .18);
        }
    </style>
@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Leave</h2>
          <p>Review and update leave request details.</p>
          <div class="breadcrumb">Dashboard / Leave / Edit</div>
        </div>
    </section>

    <section class="company-profile-content">
        <form action="{{route('leave.update')}}" method="post" onsubmit="return formValidation();">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Edit Leave Details</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="leave_type">Leave Type <span class="req">*</span></label>
                        <select class="form-input" id="leave_type" name="leave_type" onchange="changeLeaveType();">
                            <option value="1" @if($details->leave_type == 1) selected @endif>FULL Day</option>
                            <option value="2" @if($details->leave_type == 2) selected @endif>PARTIAL</option>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-12" id="pertial_div" style="display:@if($details->leave_type == 2) block @else none @endif;">
                      <div class="row g-4">
                        <div class="col-md-4">
                          <div class="form-field">
                            <label for="leave_hours">Leave Hour <span class="req">*</span></label>
                            <select class="form-input" id="leave_hours" name="leave_hours">
                                <option value="1" @if($details->leave_hours == 1) selected @endif>1</option>
                                <option value="2" @if($details->leave_hours == 2) selected @endif>2</option>
                                <option value="3" @if($details->leave_hours == 3) selected @endif>3</option>
                                <option value="4" @if($details->leave_hours == 4) selected @endif>4</option>
                                <option value="5" @if($details->leave_hours == 5) selected @endif>5</option>
                                <option value="6" @if($details->leave_hours == 6) selected @endif>6</option>
                                <option value="7" @if($details->leave_hours == 7) selected @endif>7</option>
                                <option value="8" @if($details->leave_hours == 8) selected @endif>8</option>
                                <option value="9" @if($details->leave_hours == 9) selected @endif>9</option>
                                <option value="10" @if($details->leave_hours == 10) selected @endif>10</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-field">
                            <label for="from_time">From Time <span class="req">*</span></label>
                            <div class="time-input-wrapper">
                              <i class="fa-regular fa-clock"></i>
                              <input class="form-input" id="from_time" name="from_time" type="time" placeholder="" value="{{$details->from_time}}" />
                            </div>
                          </div>
                        </div>
                        <div class="col-md-4">
                          <div class="form-field">
                            <label for="to_time">To Time <span class="req">*</span></label>
                            <div class="time-input-wrapper">
                              <i class="fa-regular fa-clock"></i>
                              <input class="form-input" id="to_time" name="to_time" type="time" placeholder="" value="{{$details->to_time}}" />
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="from_date">From Date <span class="req">*</span></label>
                        <div class="date-input-wrapper">
                          <i class="fa-regular fa-calendar"></i>
                          <input class="form-input" id="from_date" name="from_date" type="text" placeholder="" value="{{$details->from_date}}" />
                        </div>
                        @error('from_date')
                            <div class="invalid-feedback" role="alert" style="display:block;">
                                <strong>{{ $errors->first('from_date') }}</strong>
                            </div>
                        @endif
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="to_date">To Date <span class="req">*</span></label>
                        <div class="date-input-wrapper">
                          <i class="fa-regular fa-calendar"></i>
                          <input class="form-input" id="to_date" name="to_date" type="text" placeholder="" value="{{$details->to_date}}" />
                        </div>
                        @error('to_date')
                            <div class="invalid-feedback" role="alert" style="display:block;">
                                <strong>{{ $errors->first('to_date') }}</strong>
                            </div>
                        @endif
                      </div>
                    </div>

                    <div class="col-md-12">
                      <div class="form-field">
                        <label for="leave_reason">Reasons <span class="req">*</span></label>
                        <textarea class="form-input" id="leave_reason" name="leave_reason" rows="4">{{$details->leave_reason}}</textarea>
                        @error('leave_reason')
                            <div class="invalid-feedback" role="alert" style="display:block;">
                                <strong>{{ $errors->first('leave_reason') }}</strong>
                            </div>
                        @endif
                      </div>
                    </div>

                    <div class="col-md-12">
                      <div class="form-field">
                        <label for="accept_comment">Accept Comment <span class="req">*</span></label>
                        <textarea class="form-input" id="accept_comment" name="accept_comment" rows="4">{{$details->accept_comment}}</textarea>
                        @error('accept_comment')
                            <div class="invalid-feedback" role="alert" style="display:block;">
                                <strong>{{ $errors->first('accept_comment') }}</strong>
                            </div>
                        @endif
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
                    <div class="col-md-12">
                      <div class="form-field">
                        <label>Status</label>
                        <div class="status-radio-group">
                          <label class="status-radio-item form-input @if($details->status == 0) active @endif" for="status_reject">
                            <input type="radio" id="status_reject" name="status" @if($details->status == 0) checked @endif value="0">
                            <span class="status-radio-circle red"></span>
                            <span class="status-radio-label">Reject</span>
                          </label>
                          <label class="status-radio-item form-input @if($details->status == 1) active @endif" for="status_grant">
                            <input type="radio" id="status_grant" name="status" @if($details->status == 1) checked @endif value="1">
                            <span class="status-radio-circle green"></span>
                            <span class="status-radio-label">Grant</span>
                          </label>
                          <label class="status-radio-item form-input @if($details->status == 2) active @endif" for="status_review">
                            <input type="radio" id="status_review" name="status" @if($details->status == 2) checked @endif value="2">
                            <span class="status-radio-circle amber"></span>
                            <span class="status-radio-label">Review</span>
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

        function changeLeaveType(){
            var leave_type = document.getElementById('leave_type').value;

            if(leave_type == 1){
                document.getElementById('pertial_div').style.display = "none";
            }else{
                document.getElementById('pertial_div').style.display = "block";
            }
        }

        $('#from_date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });
        $('#to_date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });
        function formValidation() {
            isReturn = true;
            var from_date = document.getElementById('from_date').value;
            var to_date = document.getElementById('to_date').value;
            var leave_reason = document.getElementById('leave_reason').value;
            var accept_comment = document.getElementById('accept_comment').value;

            if(from_date){
                document.getElementById('from_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('from_date').classList.add('dangerBoader');
                isReturn = false;
            }

            if(to_date){
                document.getElementById('to_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('to_date').classList.add('dangerBoader');
                isReturn = false;
            }

            if(leave_reason){
                document.getElementById('leave_reason').classList.remove('dangerBoader');
            }else{
                document.getElementById('leave_reason').classList.add('dangerBoader');
                isReturn = false;
            }

            if(accept_comment){
                document.getElementById('accept_comment').classList.remove('dangerBoader');
            }else{
                document.getElementById('accept_comment').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }
    </script>
@endsection
