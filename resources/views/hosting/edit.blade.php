
@extends('layouts.backend')

@section('css_after')
@endsection

@section('content')
    <section class="page-header">
        <div>
            <h2>Edit Hosting</h2>
            <p>Edit and update hosting service details for your organization.</p>
            <div class="breadcrumb">Dashboard / Hosting / Edit Hosting</div>
        </div>
    </section>

    <section class="company-profile-content">
        <form action="{{ route('hosting.update') }}" method="post" onsubmit="return formValidation();">
            @csrf

            <input type="hidden" name="id" value="{{ $details->id }}">

            <div class="row g-4">
                <div class="col-xl-12">
                    <div class="s-card form-card">
                        <h3>Hosting Details</h3>
                        <div class="form-grid">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="name">
                                            Name <span class="req">*</span>
                                        </label>
                                        <input class="form-input" id="name" name="name" type="text" value="{{ $details->name }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="username">Username</label>
                                        <input class="form-input" id="username" name="username" type="text" value="{{ $details->username }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="password">Password</label>
                                        <input class="form-input" id="password" name="password" type="text" value="{{ $details->password }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="link">Link</label>
                                        <input class="form-input" id="link" name="link" type="text" value="{{ $details->link }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="start_date">
                                            Start Date <span class="req">*</span>
                                        </label>
                                        <div class="date-input-wrapper">
                                            <i class="fa-regular fa-calendar"></i>
                                            <input class="form-input" id="start_date" name="start_date" type="text" value="{{ $details->start_date }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="end_date">
                                            End Date <span class="req">*</span>
                                        </label>
                                        <div class="date-input-wrapper">
                                            <i class="fa-regular fa-calendar"></i>
                                            <input class="form-input" id="end_date" name="end_date" type="text" value="{{ $details->end_date }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-field">
                                        <label for="description">Description</label>
                                        <textarea class="form-input" id="description" name="description" rows="4">{{ $details->description }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-12">
                    <div class="s-card form-card">
                        <h3>Status</h3>
                        <div class="form-grid">
                            <div class="row g-4">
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

        function formValidation() {
            isReturn = true;
            var name = document.getElementById('name').value;
            var start_date = document.getElementById('start_date').value;
            var end_date = document.getElementById('end_date').value;

            if(name){
                document.getElementById('name').classList.remove('dangerBoader');
            }else{
                document.getElementById('name').classList.add('dangerBoader');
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
