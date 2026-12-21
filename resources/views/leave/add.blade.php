@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Apply Leave</h2>
          <p>Submit a new leave request for review.</p>
          <div class="breadcrumb">Dashboard / Leave / Apply</div>
        </div>
    </section>
    
    <section class="company-profile-content">
        <form action="{{route('leave.save')}}" method="post" onsubmit="return formValidation();">
            @csrf
            <input type="hidden" name="id" value="">
            <div class="row g-4">
                <div class="col-xl-12">
                    <div class="s-card form-card">
                        <h3>Leave Details</h3>
                        <div class="form-grid">
                            <div class="row g-4">
                                @if(session()->get('pmz_user_type') != 'user')
                                    <div class="col-md-6">
                                        <div class="form-field">
                                            <label for="user_id">User <span class="req">*</span></label>
                                            <select class="form-input" id="user_id" name="user_id">
                                                <option value="">Select User</option>
                                                @foreach(($user_list ?? []) as $u)
                                                    @php
                                                        $uName = trim(preg_replace('/\s+/', ' ', ((strtolower($u->title ?? '') != 'other' && !empty($u->title) ? $u->title . ' ' : '') . $u->first_name . ' ' . ($u->middle_name ?? '') . ' ' . $u->last_name)));
                                                    @endphp
                                                    <option value="{{ $u->id }}" {{ old('user_id') == $u->id ? 'selected' : '' }}>{{ $uName }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-field">
                                            <label for="leave_type">Leave Type <span class="req">*</span></label>
                                            <select class="form-input" id="leave_type" name="leave_type" onchange="changeLeaveType();">
                                                <option value="1">FULL Day</option>
                                                <option value="2">PARTIAL</option>
                                            </select>
                                        </div>
                                    </div>
                                @else
                                    <div class="col-md-12">
                                        <div class="form-field">
                                            <label for="leave_type">Leave Type <span class="req">*</span></label>
                                            <select class="form-input" id="leave_type" name="leave_type" onchange="changeLeaveType();">
                                                <option value="1">FULL Day</option>
                                                <option value="2">PARTIAL</option>
                                            </select>
                                        </div>
                                    </div>
                                @endif

                                <div class="col-md-12" id="pertial_div" style="display:none;">
                                    <div class="row g-4">
                                        <div class="col-md-4">
                                            <div class="form-field">
                                                <label for="leave_hours">Leave Hour <span class="req">*</span></label>
                                                <select class="form-input" id="leave_hours" name="leave_hours">
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                    <option value="6">6</option>
                                                    <option value="7">7</option>
                                                    <option value="8">8</option>
                                                    <option value="9">9</option>
                                                    <option value="10">10</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-field">
                                                <label for="from_time">From Time <span class="req">*</span></label>
                                                <div class="time-input-wrapper">
                                                    <i class="fa-regular fa-clock"></i>
                                                    <input class="form-input" id="from_time" name="from_time" type="time" placeholder=""  value="" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-field">
                                                <label for="to_time">To Time <span class="req">*</span></label>
                                                <div class="time-input-wrapper">
                                                    <i class="fa-regular fa-clock"></i>
                                                    <input class="form-input" id="to_time" name="to_time" type="time" placeholder=""  value="" />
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
                                            <input class="form-input" id="from_date" name="from_date" type="text" placeholder=""  value="" />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="to_date">To Date <span class="req">*</span></label>
                                        <div class="date-input-wrapper">
                                            <i class="fa-regular fa-calendar"></i>
                                            <input class="form-input" id="to_date" name="to_date" type="text" placeholder=""  value="" />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-field">
                                        <label for="leave_reason">Reasons <span class="req">*</span></label>
                                        <textarea class="form-input" id="leave_reason" name="leave_reason" rows="4"></textarea>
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
            var userEl = document.getElementById('user_id');
            if (userEl) {
                if (userEl.value) {
                    userEl.classList.remove('dangerBoader');
                } else {
                    userEl.classList.add('dangerBoader');
                    isReturn = false;
                }
            }
            var leave_type = document.getElementById('leave_type').value;
            var from_date = document.getElementById('from_date').value;
            var to_date = document.getElementById('to_date').value;
            var leave_reason = document.getElementById('leave_reason').value;

            if(leave_type == 2){
                var from_time = document.getElementById('from_time').value;
                if(from_time){
                    document.getElementById('from_time').classList.remove('dangerBoader');
                }else{
                    document.getElementById('from_time').classList.add('dangerBoader');
                    isReturn = false;
                }

                var to_time = document.getElementById('to_time').value;
                if(to_time){
                    document.getElementById('to_time').classList.remove('dangerBoader');
                }else{
                    document.getElementById('to_time').classList.add('dangerBoader');
                    isReturn = false;
                }
            }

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
            return isReturn;
        }
    </script>
@endsection
