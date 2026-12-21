@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')

    <section class="page-header">
        <div>
            <h2>View Activity</h2>
            <p>View activity details and participant progress.</p>
            <div class="breadcrumb">Dashboard / Activity / View Activity</div>
        </div>
    </section>

    <section class="company-profile-content">
        <div class="row g-4">
            <div class="col-xl-12">
                <div class="s-card form-card">
                    <h3>Activity Information</h3>
                    <div class="form-grid">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="form-field">
                                    <label for="type">Type</label>
                                    <div class="form-input">
                                        {{$details->type}}&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-field">
                                    <label for="type_name">{{$details->type}}</label>
                                    <div class="form-input">
                                        {{$details->type_name}}&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-field">
                                    <label for="title">Title</label>
                                    <div class="form-input">
                                        {{$details->title}}&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-field">
                                    <label for="description">Description</label>
                                    <div class="form-input" style="height: auto; min-height: 42px;">
                                        {!!$details->description!!}&nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-field">
                                    <label for="date">Date</label>
                                    <div class="date-input-wrapper">
                                        <i class="fa-regular fa-calendar"></i>
                                        <div class="form-input">
                                            {{$details->date}}&nbsp;
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-field">
                                    <label for="time">Time</label>
                                    <div class="time-input-wrapper">
                                        <i class="fa-regular fa-clock"></i>
                                        <div class="form-input">
                                            {{$details->time}}&nbsp;
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-12">
                <div class="s-card table-card">
                    <div class="table-head">
                        <h3>Activity Users</h3>
                    </div>
                    <div class="table-wrap">
                        <table id="datatablesSimple1">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Status</th>
                                    <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($user_list)>0)
                                    @foreach ($user_list as $key=>$row)
                                        <tr>
                                            <td>
                                                <div class="user-cell">
                                                    <div>
                                                        <b>
                                                            @if(strtolower($row->title) != "other")
                                                                {{$row->title}}
                                                            @endif
                                                            {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                                                        </b>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if($row->is_completed == 1)
                                                    <span class="goal-status-badge completed">Completed</span>
                                                @else
                                                    <span class="goal-status-badge in-progress">Working</span>
                                                @endif
                                            </td>
                                            <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="company-profile-footer">
            <div class="s-card security-notice">
                <i class="fa-solid fa-shield-halved"></i> Your information is secure and encrypted.
            </div>
        </div>

        <div class="mb-5">&nbsp;</div>
    </section>

@endsection


@section('js_after')
    <script type="text/javascript">

        window.addEventListener('DOMContentLoaded', event => {
            // Simple-DataTables
            // https://github.com/fiduswriter/Simple-DataTables/wiki

            const datatablesSimple1 = document.getElementById('datatablesSimple1');
            if (datatablesSimple1) {
                new simpleDatatables.DataTable(datatablesSimple1);
            }
        });
    </script>
@endsection
