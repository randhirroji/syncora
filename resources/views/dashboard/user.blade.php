@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card" onclick="openProjectModal();">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-briefcase"></i></div>
              <div>
                <h3>Projects To Accept</h3><strong>
                    <?php
                        $projectCount = count($pending_project_list);
                        if($projectCount <10){
                            $projectCount = "0".$projectCount;
                        }
                        echo $projectCount;
                    ?>
                </strong>
                <p>Active Projects</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-folder-open"></i></div>
              <div>
                <h3>Allocated Projects</h3><strong>
                    <?php
                        $projectCount = count($project_list);
                        if($projectCount <10){
                            $projectCount = "0".$projectCount;
                        }
                        echo $projectCount;
                    ?>
                </strong>
                <p>This Month</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-red"><i class="fa-solid fa-circle-exclamation"></i></div>
              <div>
                <h3>Issues</h3><strong>
                    <?php
                        $issueCount = count($issue_list);
                        if($issueCount <10){
                            $issueCount = "0".$issueCount;
                        }
                        echo $issueCount;
                    ?>
                </strong>
                <p>Open Issues</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-bullhorn"></i></div>
              <div>
                <h3>Announcements</h3><strong>03</strong>
                <p>New Today</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="project-view">
        <div class="row g-4">
          <div class="col-xl-7 custom-gap custom-col">
            <div class="s-card overview-panel">
              <div class="section-title">My Overview</div>
              <div class="row g-3">
                <div class="col-md-3">
                  <div class="overview-card holiday">
                    <div class="overview-head">
                      <span class="overview-label">HOLIDAY</span>
                      <span class="overview-badge">{{count($holiday_list)}}</span>
                    </div>
                    <span class="overview-sub">Upcoming</span>
                    @if($holiday_list->count())
                        <ul class="overview-list">
                            @foreach($holiday_list as $value)
                                <li>
                                    <span>{{ $value->title }}</span>
                                    <span>{{ date('d M', strtotime($value->t_start)) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="overview-empty">
                            <i class="fa-solid fa-umbrella-beach"></i>
                            <p>No data found</p>
                        </div>
                    @endif
                    <a class="overview-action" href="{{ route('holiday') }}">View All <i class="fa-solid fa-chevron-right"></i></a>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="overview-card leaves">
                    <div class="overview-head">
                      <span class="overview-label">LEAVES</span>
                      <span class="overview-badge">
                          <?php
                            $leaveCount = count($leave_list);
                            if($leaveCount <10){
                                $leaveCount = $leaveCount;
                            }
                            echo $leaveCount;
                          ?>
                      </span>
                    </div>
                    <span class="overview-sub">Remaining</span>
                    <?php if(count($leave_list)){ ?>
                        <ul class="overview-list">
                            <?php foreach ($leave_list as $value){ ?>
                                <li>
                                    <span><?php echo date('d M, Y', strtotime($value->to_date)); ?></span>
                                    <span><?php echo $value->leave_reason; ?></span>
                                </li>
                            <?php } ?>
                        </ul>
                    <?php } else { ?>
                        <div class="overview-empty">
                            <i class="fa-regular fa-calendar"></i>
                            <p>No data found</p>
                        </div>
                    <?php } ?>
                    <a class="overview-action" href="{{ route('leave.add') }}">Apply Leave <i class="fa-solid fa-chevron-right"></i></a>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="overview-card hr-policy">
                    <div class="overview-head">
                      <span class="overview-label">HR POLICY</span>
                    </div>
                    <span class="overview-sub">Documents</span>
                    <div class="overview-empty">
                      <i class="fa-regular fa-file-lines"></i>
                      <p>No data found</p>
                    </div>
                    <a class="overview-action" href="#">Download <i class="fa-solid fa-chevron-right"></i></a>
                  </div>
                </div>
                <div class="col-md-3">
                    <div class="overview-card timesheets">
                        <div class="overview-head">
                            <span class="overview-label">TIMESHEETS</span>
                        </div>
                
                        <span class="overview-sub">This Month</span>
                
                        <div class="overview-dropdown" data-dropdown>
                            <span class="overview-dropdown-text">{{ date('M') }}</span>
                            <i class="fa-solid fa-chevron-down chev"></i>
                
                            <ul class="overview-dropdown-menu">
                                @for($i = 1; $i <= 12; $i++)
                                    <li value="{{ $i }}">{{ date('M', mktime(0, 0, 0, $i, 1)) }}</li>
                                @endfor
                            </ul>
                        </div>
                
                        <?php if(count($timesheet_detial)){ ?>
                            <ul class="overview-list">
                                <?php foreach ($timesheet_detial as $key => $value) { ?>
                                    <li>
                                        <span><?php echo date('d M, Y', strtotime($value->sheet_date));?></span>
                                        <span>{{$value->hours}} {{$value->minute}}</span>
                                    </li>
                                <?php } ?>
                            </ul>
                        <?php } else { ?>
                            <div class="overview-empty">
                                <i class="fa-regular fa-clock"></i>
                                <p>No data found</p>
                            </div>
                        <?php } ?>
                
                        <a class="overview-action" href="{{ route('user_time_sheet') }}">
                            View Timesheet
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    </div>
                </div>
              </div>
            </div>

            <div class="s-card attendance-trend">
              <div class="section-title">Attendance Trend (Monthly)
                <div class="date-pill" data-dropdown style="height:34px;font-size:12px;box-shadow:none">
                  <span class="date-pill-text">This Year</span>
                  <i class="fa-solid fa-chevron-down chev"></i>
                  <ul class="date-pill-menu">
                    <li>This Year</li>
                    <li>Last Year</li>
                    <li>2024</li>
                    <li>2023</li>
                    <li>2022</li>
                  </ul>
                </div>
              </div>
              <div class="chart-area">
                <canvas id="attendanceChart1"></canvas>

              </div>
            </div>

            <div class="s-card project-panel">
              <div class="section-title">Recent Projects <a class="view-link" href="{{route('project')}}">View All</a></div>
              @foreach($project_list as $row)
                  @php 
                    if($row->project_type == "Project"){
                      $str = trim($row->project_name);
                    }else{
                      $str = trim($row->product_name);
                    }
                    

                    $words = preg_split('/\s+/', $str);

                    $initials = $words[0][0];

                    if (count($words) > 1) {
                        $initials .= $words[count($words) - 1][0];
                    }
                  @endphp
                  <div class="project-row">
                    <div class="project-avatar" style="background:var(--primary)">{{strtoupper($initials)}}</div>
                    <div class="project-info">
                      <strong>
                        @if($row->project_type == "Project")
                          {{$row->project_name}}
                        @else
                          {{$row->product_name}}
                        @endif
                      </strong>
                      <small>Due: {{$row->created_at}}</small>
                    </div>
                    <div class="progress-info-bar">
                      <div class="bar"><span style="width:75%;background:var(--primary)"></span></div>
                      <b>75%</b>
                    </div>
                  </div>
                @endforeach
            </div>

          </div>
          <div class="col-xl-5 custom-gap custom-col">
            <div class="s-card attendance">
                <div class="section-title">
                    Attendance Analytics
                    <div class="date-pill" data-dropdown style="height:34px;font-size:12px;box-shadow:none">
                        <span class="date-pill-text">This Year</span>
                        <i class="fa-solid fa-chevron-down chev"></i>
                        <ul class="date-pill-menu">
                            <li>This Year</li>
                            <li>Last Year</li>
                            <li>2024</li>
                            <li>2023</li>
                            <li>2022</li>
                        </ul>
                    </div>
                </div>
            
                <div class="attendance-chart">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-7">
                            <div class="chart-wrapper">
                                <canvas id="attendanceChart"></canvas>

                                <div class="chart-center">
                                    <h1>89%</h1>
                                    <p>Attendance Rate</p>
                                </div>
                            </div>
                        </div>
            
                        <div class="col-md-5">
                            <div class="legend">
                                <div class="legend-row">
                                    <span class="dot" style="background:var(--green)"></span>
                                    Present <b>23</b>
                                </div>
            
                                <div class="legend-row">
                                    <span class="dot" style="background:var(--orange)"></span>
                                    Half Day <b>2</b>
                                </div>
            
                                <div class="legend-row">
                                    <span class="dot" style="background:var(--red)"></span>
                                    Absent <b>1</b>
                                </div>
            
                                <div class="legend-row">
                                    <span class="dot" style="background:var(--primary)"></span>
                                    Leave <b>2</b>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            
                <div class="mini-grid" style="grid-template-columns: repeat(3, 1fr)">
            
                    <div class="mini-box soft-green">
                        <div class="ico">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <small>Working Hours</small>
                        <strong>{{$total_day * 10}} h</strong>
                    </div>
            
                    <div class="mini-box soft-blue">
                        <div class="ico">
                            <i class="fa-solid fa-square-check"></i>
                        </div>
                        <small>Hours to Work</small>
                        <strong>{{$total_hour}} h</strong>
                    </div>
            
                    <div class="mini-box soft-orange">
                        <div class="ico">
                            <i class="fa-regular fa-calendar"></i>
                        </div>
                        <small>Allowed Leave</small>
                        <strong>{{($total_holiday + $total_weekend) * 10}} h</strong>
                    </div>
            
                    <div class="mini-box soft-pink">
                        <div class="ico">
                            <i class="fa-regular fa-calendar-check"></i>
                        </div>
                        <small>Leave Taken</small>
                        <strong>{{$total_leave_hour}} h</strong>
                    </div>
            
                    <div class="mini-box soft-purple">
                        <div class="ico">
                            <i class="fa-solid fa-umbrella-beach"></i>
                        </div>
                        <small>Holidays</small>
                        <strong>{{$total_holiday}} Days</strong>
                    </div>
            
                    <!--<div class="mini-box soft-teal">-->
                    <!--    <div class="ico">-->
                    <!--        <i class="fa-solid fa-chart-pie"></i>-->
                    <!--    </div>-->
                    <!--    <small>Attendance Rate</small>-->
                    <!--    <strong>N/A</strong>-->
                    <!--</div>-->
                    
                    <div class="mini-box soft-teal">
                        <div class="ico">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <small>Total Leave</small>
                        <strong>290 h</strong>
                    </div>
            
                </div>
            </div>

            <div class="s-card quick-panel">
              <div class="section-title">Quick Actions</div>
              <div class="quick-block">
                <div class="row g-4">
                    <div class="col-md-3">
                      <a href="{{route('project.add')}}">
                        <div class="quick-icon soft-purple"><i class="fa-solid fa-briefcase"></i></div>Add Project
                      </a>
                    </div>
                    <div class="col-md-3">
                      <a href="{{route('employee.add')}}">
                        <div class="quick-icon soft-blue"><i class="fa-solid fa-user-plus"></i></div>Add User
                      </a>
                    </div>
                    <div class="col-md-3">
                      <a href="{{route('estimation.add')}}">
                        <div class="quick-icon soft-green"><i class="fa-solid fa-file-invoice"></i></div>Create
                        Estimation
                      </a>
                    </div>
                    <div class="col-md-3">
                        <div class="quick-icon soft-orange"><i class="fa-solid fa-chart-column"></i></div>View Reports
                    </div>
                </div>
              </div>
            </div>

            <div class="s-card notification-panel">
              <div class="section-title">Notifications <a class="view-link" href="#">View All</a></div>
              <div class="notification-list">
                <div class="notification-item">
                  <span class="dot" style="background:var(--blue)"></span>
                  <div>
                    <p>Project "TEST DATA" has a new update.</p>
                    <small>10 min ago</small>
                  </div>
                </div>
                <div class="notification-item">
                  <span class="dot" style="background:var(--green)"></span>
                  <div>
                    <p>Your leave request has been approved.</p>
                    <small>1 hour ago</small>
                  </div>
                </div>
                <div class="notification-item">
                  <span class="dot" style="background:var(--orange)"></span>
                  <div>
                    <p>New announcement from HR Policy.</p>
                    <small>3 hours ago</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="s-card activity-feed">
        <div class="section-title">Activity Feed <a class="view-link" href="{{route('activity')}}">View All</a></div>
        <div class="feed-block">
          <div class="row g-4">
            @foreach($user_activity as $value)
                <div class="col-md-4">
                  <div class="feed-item">
                    <div class="feed-dot soft-green"><i class="fa-solid fa-right-to-bracket"></i></div>
                    <div>
                      <p>{{$value->name}}</p>
                      <small>{{$value->created_at}}</small>
                    </div>
                  </div>
                </div>
            @endforeach
            <!-- <div class="col-md-4">
              <div class="feed-item">
                <div class="feed-dot soft-blue"><i class="fa-regular fa-clock"></i></div>
                <div>
                  <p>Time sheet submitted for 27 May 2025</p>
                  <small>Yesterday, 06:45 PM</small>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="feed-item">
                <div class="feed-dot soft-orange"><i class="fa-solid fa-folder-open"></i></div>
                <div>
                  <p>Project "TEST DATA" updated</p>
                  <small>Yesterday, 11:20 AM</small>
                </div>
              </div>
            </div> -->
          </div>
        </div>
      </section>





    <div class="modal fade" id="locationErrorAlert" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered selectOption">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-location-dot"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Add Location</h4>
                <p class="app-modal-subtitle">Save your current coordinates as a location</p>
              </div>
            </div>
          </div>
          <form method="post" action="{{route('user.add_location')}}" onsubmit="return formValidationAddLocation();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="location_id" id="location_id">
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="location_address">Address</label>
                  <div class="form-input" id="location_address">
                        {{session()->get('pmz_user_latitude')}}, {{session()->get('pmz_user_longitude')}}
                  </div>
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="location_name">Location Name <span class="req">*</span></label>
                  <input class="form-input" id="location_name" type="text" name="location_name" placeholder="Enter location name" />
                </div>
                <div class="form-field">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" value="1" id="is_primary" name="is_primary">
                      <label class="form-check-label" for="is_primary">
                        Is Primary
                      </label>
                    </div>
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Add Location
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade" id="openModal" role="dialog">
      <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
          <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
            <h4 class="modal-title" style="font-size: 20px; color:#fff;">Project Details</h4>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label for="link">Project Logo </label>
              <div class="form-control" id="modal_project_logo"></div>
            </div>
            <div class="form-group">
              <label for="name">Project Name  <span class="text-danger">*</span></label>
              <div class="form-control" id="modal_project_name"></div>
            </div>
            <div class="form-group">
              <label for="description">Target Audience </label>
              <div class="form-control" id="modal_project_target_audience"></div>
            </div>
            <div class="form-group">
              <label for="description">Client Name </label>
              <div class="form-control" id="modal_project_client_name"></div>
            </div>
            <div class="form-group">
              <label for="description">Country </label>
              <div class="form-control" id="modal_project_country"></div>
            </div>
            <div class="form-group">
              <label for="description">Start Date </label>
              <div class="form-control" id="modal_project_start_date"></div>
            </div>
            <div class="form-group">
              <label for="description">Deployment Target </label>
              <div class="form-control" id="modal_project_deployment_target"></div>
            </div>
            <div class="form-group">
              <label for="description">Brief Description </label>
              <div class="form-control" id="modal_project_brief_description"></div>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-info">
            Save
          </button>
        </div>
        </div>
      </div>
    </div>
@endsection

@section('js_after')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    <script>


        var ctx = document.getElementById('attendanceChart1').getContext('2d');

        const gradient = ctx.createLinearGradient(0, 0, 0, 350);
        gradient.addColorStop(0, 'rgba(111,44,255,0.25)');
        gradient.addColorStop(1, 'rgba(111,44,255,0.02)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($labels),
                datasets: [{
                    label: 'Attendance',
                    data: @json($values),
                    borderColor: '#6F2CFF',
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,

                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#6F2CFF',
                    pointBorderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + '%';
                            }
                        }
                    }
                },

                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        border: {
                            display: false
                        }
                    },
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            callback: function(value) {
                                return value + '%';
                            }
                        },
                        border: {
                            display: false
                        },
                        grid: {
                            color: '#E5E7EB',
                            borderDash: [5, 5]
                        }
                    }
                }
            }
        });

        new Chart(document.getElementById('attendanceChart'), {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [23, 2, 1, 2],
                    backgroundColor: [
                        '#37C66A',
                        '#F39C12',
                        '#FF1F5A',
                        '#6F2CFF'
                    ],
                    borderWidth:0
                }]
            },
            options: {
                cutout: '75%',
                plugins:{
                    legend:{
                        display:false
                    }
                }
            }
        });
    </script>
    <script type="text/javascript">

        var asset_url = "{{asset('')}}";

        $(document).ready(function(){
            @if($latitude)
                $('#locationErrorAlert').modal('show');
            @endif
        });

        function openProjectModal(result){
            console.log(result);
            var project_icon = "";
            var project_name = "";

            if(result.project_type == "Project"){
                project_name = result.project_name;
                if(result.project_icon){
                    project_icon = `<img  class="circle-img1" src="`+asset_url+`uploads/project/`+result.project_icon+`" alt="" />`;
                }else{
                    project_icon = `<img class="circle-img1" src="`+asset_url+`no_image/product.jpg" alt="" />`;
                }
            }else{
                project_name = result.product_name;
                if(result.product_icon){
                    project_icon = `<img  class="circle-img1" src="`+asset_url+`uploads/product/`+result.product_icon+`" alt="" />`;
                }else{
                    project_icon = `<img class="circle-img1" src="`+asset_url+`no_image/product.jpg" alt="" />`;
                }
            }

            var client_name = "";
            client_name += (result.client_title.toLowerCase() == 'other')?'':result.client_title;
            client_name += (result.client_first_name)?' '+result.client_first_name:'';
            client_name += (result.client_middle_name)?' '+result.client_middle_name:'';
            client_name += (result.client_last_name)?' '+result.client_last_name:'';

            var launch_country = ``;
            result.launch_country.forEach((val) => {
                if(launch_country){
                    launch_country += `, `+val.name;
                }else{
                    launch_country = val.name;
                }
            });

            var deployment_target = ``;
            result.deployment_target.forEach((val) => {
                if(deployment_target){
                    deployment_target += `, `+`<span>`+val.name+`</span>`;
                }else{
                    deployment_target = `<span>`+val.name+`</span>`;
                }
            });

            document.getElementById('modal_project_name').innerHTML = project_name;
            document.getElementById('modal_project_logo').innerHTML = project_icon;
            document.getElementById('modal_project_target_audience').innerHTML = result.project_target_audience;
            document.getElementById('modal_project_client_name').innerHTML = client_name;
            document.getElementById('modal_project_country').innerHTML = launch_country;
            document.getElementById('modal_project_start_date').innerHTML = result.start_date;
            document.getElementById('modal_project_deployment_target').innerHTML = deployment_target;
            document.getElementById('modal_project_brief_description').innerHTML = result.description;

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function formValidationAddLocation(){
            isReturn = true;
            var location_name = document.getElementById('location_name').value;

            if(location_name){
                document.getElementById('location_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('location_name').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }
        
    </script>
@endsection