@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
            <h2>Users Role History</h2>
            <p>Track and manage role assignments and changes for users.</p>
            <div class="breadcrumb">Dashboard / Users Management / Role History</div>
        </div>
        <div class="page-actions">
            <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
            <a href="javascript:void(0);" onclick="openAllModal();" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
        </div>
    </section>
    <section class="s-card table-card">
        <div class="table-head">
            <h3>All Role History</h3>
            <div class="filters">
                <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
            </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search role history...'])
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox"></th>
                        <th>Role Name</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($list)>0)
                        @foreach ($list as $key=>$row)
                            <tr>
                                <td><input type="checkbox"></td>
                                <td>{{$row->role_name}}</td>
                                <td>@if($row->start_date) {{date('dS M, Y', strtotime($row->start_date))}} @endif</td>
                                <td>@if($row->end_date) {{date('dS M, Y', strtotime($row->end_date))}} @endif</td>
                                <td>@if($row->created_at) {{date('dS M, Y', strtotime($row->created_at))}} @endif</td>
                                <td>
                                    <div class="actions">
                                        <!-- Action buttons can be added here -->
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
        @include('partials.pagination_footer', ['list' => $list])
    </section>


    <div class="modal fade" id="addModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content app-modal">
                <div class="app-modal-header">
                    <div class="app-modal-header-left">
                        <div class="app-modal-icon">
                            <i class="fa-solid fa-user-plus"></i>
                        </div>
                        <div>
                            <h4 class="app-modal-title">Add User Role</h4>
                            <p class="app-modal-subtitle">Assign a new role to the user</p>
                        </div>
                    </div>
                    <button type="button" class="app-modal-close" data-bs-dismiss="modal">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <form action="{{route('employee.change_role')}}" method="post" onsubmit="return formValidation();">
                    @csrf
                    <input type="hidden" name="user_id" id="user_id" value="{{$user_id}}">
                    <div class="app-modal-body" id="page_1">
                        <div class="form-field">
                            <label for="user_role_id">Role <span class="req">*</span></label>
                            <select class="form-input" id="user_role_id" type="text" name="user_role_id">
                                <option value="">Select</option>
                                @foreach($role_list as $value)
                                    <option value="{{$value->id}}">{{$value->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="app-modal-body" id="page_2" style="display:none;">
                        <div id="responsibilities_div"></div>
                    </div>
                    <div class="app-modal-footer" id="page_1_footer">
                        <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn-primary" onclick="clickNextButton();">Next <i class="fa-solid fa-arrow-right"></i></button>
                    </div>
                    <div class="app-modal-footer" id="page_2_footer" style="display:none;">
                        <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-primary"><i class="fa-solid fa-check"></i> Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection


@section('js_after')
    <script>

        function formValidation() {
            var isReturn = true;
            var responsibilities_div = document.getElementById('responsibilities_div');
            var numberInputs = responsibilities_div.querySelectorAll('input.percentage');

            console.log(numberInputs);

            numberInputs.forEach(function(input) {
                if(input.value){
                    input.classList.remove('dangerBoader');
                }else{
                    input.classList.add('dangerBoader');
                    isReturn = false;
                }
            });
            var numberInputs = responsibilities_div.querySelectorAll('input.measurement_metrics');

            console.log(numberInputs);

            var total_measurement_metrics = 0;
            numberInputs.forEach(function(input) {
                if(input.value){
                    total_measurement_metrics = total_measurement_metrics + parseInt(input.value);
                    input.classList.remove('dangerBoader');
                }else{
                    input.classList.add('dangerBoader');
                    isReturn = false;
                }
            });

            if(total_measurement_metrics != 100){
                alert("Measurement metrics is 100%");
                isReturn = false;
            }
            return isReturn;
        }

        function openAllModal(){
            document.getElementById('page_1').style.display = 'block';
            document.getElementById('page_2').style.display = 'none';
            document.getElementById('page_1_footer').style.display = 'flex';
            document.getElementById('page_2_footer').style.display = 'none';

            let modal = new bootstrap.Modal(document.getElementById('addModal'));
            modal.show();
        }


        function clickNextButton(){
            isReturn = true;
            var user_role_id = document.getElementById('user_role_id').value;

            if(user_role_id){
                document.getElementById('user_role_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('user_role_id').classList.add('dangerBoader');
                isReturn = false;
            }
            

            if(isReturn){
                document.getElementById('page_1').style.display = 'none';
                document.getElementById('page_2').style.display = 'block';
                document.getElementById('page_1_footer').style.display = 'none';
                document.getElementById('page_2_footer').style.display = 'flex';

                var data = {};
                data.role_id = user_role_id;

                $.get("{{route('common.user_role_responsibilities_list')}}", data)
                  .done(function( response ) {
                    response = typeof response === 'string' ? JSON.parse(response) : response;

                    var escapeHtml = function(str) {
                        if (str === null || str === undefined) {
                            return '';
                        }
                        return $('<div/>').text(String(str)).html();
                    };

                    var renderRichHtml = function(str) {
                        if (str === null || str === undefined) {
                            return '';
                        }
                        return String(str);
                    };

                    var userRole = response && response.user_role ? response.user_role : {};
                    var roleTypes = response && Array.isArray(response.user_role_user_role_type) ? response.user_role_user_role_type : [];
                    var roleMetrics = response && Array.isArray(response.role_metric) ? response.role_metric : [];

                    var iHtml = ``;
                    var mHtml = ``;
                    var subHtml = ``;

                    roleMetrics.forEach((value) => {
                        mHtml = mHtml+`<div class="form-field" style="margin-bottom: 16px;">
                                    <label class="form-label" for="measurement_metrics">`+escapeHtml(value.name)+` <span class="req">*</span></label>
                                    <input type="number" class="form-input measurement_metrics" name="measurement_metrics[`+value.id+`]" id="measurement_metrics_`+value.id+`">
                                </div>`;
                    });

                    roleTypes.forEach((value)=>{
                        subHtml = ``;
                        var responsibilities = Array.isArray(value.responsibility) ? value.responsibility : [];
                        responsibilities.forEach((val)=>{
                            subHtml = subHtml+`<div style="margin-bottom: 20px;">
                                        <div style="font-size: 14px;font-weight: 700; margin-bottom: 4px;">
                                            `+escapeHtml(val.name)+`
                                        </div>
                                        <div style="font-size: 12px; color: var(--muted); margin-bottom: 12px;">
                                            `+renderRichHtml(val.description)+`
                                        </div>
                                        <div class="form-field">
                                            <label class="form-label" for="percentage">Percentage <span class="req">*</span></label>
                                            <input type="number" class="form-input percentage" name="percentage[`+val.id+`]" id="percentage_`+val.id+`">
                                        </div>
                                    </div>`;
                        });
                        iHtml = iHtml+`<tr>
                            <td style="font-weight: 700; font-size: 13px;">`+escapeHtml(value.user_role_type_name)+`</td>
                            <td>
                                `+subHtml+`
                            </td>
                        </tr>`
                    });
                    
                    var role_modal_body = `
                        <div class="table-wrap" style="margin-bottom: 20px;">
                            <table class="table table-bordered" style="width: 100%; border-collapse: collapse;">
                                <tbody>
                                    <tr>
                                        <td style="width:30%; font-weight: 700; font-size: 13px; padding: 12px; background: #f8f9fc;">Designation</td>
                                        <td style="padding: 12px; font-size: 13px;">`+escapeHtml(userRole.name)+`</td>
                                    </tr>
                                    <tr>
                                        <td style="font-weight: 700; font-size: 13px; padding: 12px; background: #f8f9fc;">Role Definition</td>
                                        <td style="padding: 12px; font-size: 13px;">`+renderRichHtml(userRole.description)+`</td>
                                    </tr>
                                    `+iHtml+`
                                    <tr>
                                        <td style="font-weight: 700; font-size: 13px; padding: 12px; background: #f8f9fc;">Measurement Metrics</td>
                                        <td style="padding: 12px;">
                                            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px;">
                                                `+mHtml+`
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    `;
                    document.getElementById('responsibilities_div').innerHTML = role_modal_body;
                  });
            }
        }
    </script>
@endsection