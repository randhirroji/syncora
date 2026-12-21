@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Business Setting</h2>
          <p>Configure company-wide business settings including off days, leaves and work hours.</p>
          <div class="breadcrumb">Dashboard / Company / Business Setting</div>
        </div>
    </section>

    <section class="company-profile-content">
        <form action="{{route('leave_setting.update')}}" method="post" onsubmit="return formValidation();">
            @csrf
            <input type="hidden" name="id" value="">
            <div class="row g-4">
                <div class="col-xl-12">
                    <div class="s-card form-card">
                        <h3>Off Days</h3>
                        <div class="form-grid">
                            <div class="row g-4">
                                <div class="col-md-12">
                                    <div class="form-field">
                                        <label>Select Weekly Off Days <span class="req">*</span></label>
                                        <div class="off-days-wrap">
                                            <label class="off-day-item form-input" for="is_sunday_off">
                                                <input type="checkbox" value="1" id="is_sunday_off" name="is_sunday_off" @if($is_sunday_off == 1) checked @endif>
                                                <span>Sunday</span>
                                            </label>
                                            <label class="off-day-item form-input" for="is_monday_off">
                                                <input type="checkbox" value="1" id="is_monday_off" name="is_monday_off" @if($is_monday_off == 1) checked @endif>
                                                <span>Monday</span>
                                            </label>
                                            <label class="off-day-item form-input" for="is_tuesday_off">
                                                <input type="checkbox" value="1" id="is_tuesday_off" name="is_tuesday_off" @if($is_tuesday_off == 1) checked @endif>
                                                <span>Tuesday</span>
                                            </label>
                                            <label class="off-day-item form-input" for="is_wednesday_off">
                                                <input type="checkbox" value="1" id="is_wednesday_off" name="is_wednesday_off" @if($is_wednesday_off == 1) checked @endif>
                                                <span>Wednesday</span>
                                            </label>
                                            <label class="off-day-item form-input" for="is_thursday_off">
                                                <input type="checkbox" value="1" id="is_thursday_off" name="is_thursday_off" @if($is_thursday_off == 1) checked @endif>
                                                <span>Thursday</span>
                                            </label>
                                            <label class="off-day-item form-input" for="is_friday_off">
                                                <input type="checkbox" value="1" id="is_friday_off" name="is_friday_off" @if($is_friday_off == 1) checked @endif>
                                                <span>Friday</span>
                                            </label>
                                            <label class="off-day-item form-input" for="is_saturday_off">
                                                <input type="checkbox" value="1" id="is_saturday_off" name="is_saturday_off" @if($is_saturday_off == 1) checked @endif>
                                                <span>Saturday</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-12">
                    <div class="s-card form-card">
                        <h3>Leave & Work Hours</h3>
                        <div class="form-grid">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="casual_leave">Casual Leave (No. of Days) <span class="req">*</span></label>
                                        <input class="form-input" id="casual_leave" name="casual_leave" type="text" placeholder="" value="{{$casual_leave}}" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="sick_leave">Sick Leave (No. of Days) <span class="req">*</span></label>
                                        <input class="form-input" id="sick_leave" type="text" name="sick_leave" placeholder="" value="{{$sick_leave}}" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="work_hour">Work Hours (Per Day) <span class="req">*</span></label>
                                        <input class="form-input" id="work_hour" type="text" name="work_hour" placeholder="" value="{{$work_hour}}" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-6">
                    <div class="s-card form-card">
                        <h3>Lunch Break</h3>
                        <div class="form-grid">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="lunch_start_time">Start Time</label>
                                        <div class="time-input-wrapper">
                                            <i class="fa-regular fa-clock" style="pointer-events: auto; cursor: pointer;" onclick="openTimePicker('lunch_start_time')"></i>
                                            <input class="form-input time-picker-input" id="lunch_start_time" name="lunch_start_time" type="time" placeholder="" value="{{$lunch_start_time}}" />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="lunch_end_time">End Time</label>
                                        <div class="time-input-wrapper">
                                            <i class="fa-regular fa-clock" style="pointer-events: auto; cursor: pointer;" onclick="openTimePicker('lunch_end_time')"></i>
                                            <input class="form-input time-picker-input" id="lunch_end_time" type="time" name="lunch_end_time" placeholder="" value="{{$lunch_end_time}}" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-xl-6">
                    <div class="s-card form-card">
                        <h3>Tea Break</h3>
                        <div class="form-grid">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="tea_start_time">Start Time</label>
                                        <div class="time-input-wrapper">
                                            <i class="fa-regular fa-clock" style="pointer-events: auto; cursor: pointer;" onclick="openTimePicker('tea_start_time')"></i>
                                            <input class="form-input time-picker-input" id="tea_start_time" name="tea_start_time" type="time" placeholder="" value="{{$tea_start_time}}" />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="tea_end_time">End Time</label>
                                        <div class="time-input-wrapper">
                                            <i class="fa-regular fa-clock" style="pointer-events: auto; cursor: pointer;" onclick="openTimePicker('tea_end_time')"></i>
                                            <input class="form-input time-picker-input" id="tea_end_time" type="time" name="tea_end_time" placeholder="" value="{{$tea_end_time}}" />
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
        function openTimePicker(id) {
            var input = document.getElementById(id);
            if (!input) return;
            input.focus();
            if (typeof input.showPicker === 'function') {
                try {
                    input.showPicker();
                } catch (e) {}
            }
        }

        document.querySelectorAll('.time-picker-input').forEach(function(input) {
            input.style.cursor = 'pointer';
            input.addEventListener('click', function() {
                if (typeof this.showPicker === 'function') {
                    try {
                        this.showPicker();
                    } catch (e) {}
                }
            });
        });

        function formValidation() {
            isReturn = true;
            var casual_leave = document.getElementById('casual_leave').value;
            var sick_leave = document.getElementById('sick_leave').value;
            var work_hour = document.getElementById('work_hour').value;

            if(sick_leave){
                document.getElementById('sick_leave').classList.remove('dangerBoader');
            }else{
                document.getElementById('sick_leave').classList.add('dangerBoader');
                isReturn = false;
            }

            if(casual_leave){
                document.getElementById('casual_leave').classList.remove('dangerBoader');
            }else{
                document.getElementById('casual_leave').classList.add('dangerBoader');
                isReturn = false;
            }

            if(work_hour){
                document.getElementById('work_hour').classList.remove('dangerBoader');
            }else{
                document.getElementById('work_hour').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }
    </script>

@endsection
