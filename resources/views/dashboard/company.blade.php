@extends('layouts.backend')


@section('css_after')

@endsection
@section('js_after')

@endsection

@section('content')

    <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-briefcase"></i></div>
              <div>
                <h3>Projects</h3><strong>{{$total_project}}</strong>
                <p>Total Projects</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-users"></i></div>
              <div>
                <h3>Users</h3><strong>{{$total_users}}</strong>
                <p>Total Users</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-code-branch"></i></div>
              <div>
                <h3>Branchs</h3><strong>{{$total_branch}}</strong>
                <p>Total Branchs</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-red"><i class="fa-solid fa-calendar-days"></i></div>
              <div>
                <h3>Pending Leaves</h3><strong>{{$pending_leave_application}}</strong>
                <p>Total Pending Leaves</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="project-metric">
        <div class="row g-4">
          <div class="col-xl-4 col-md-6 custom-col">
            <div class="metric-card users">
              <h3>Total Users</h3><strong>{{$total_users}}</strong><small>↑ 100% vs last month</small>
            </div>
          </div>
          <div class="col-xl-4 col-md-6 custom-col">
            <div class="metric-card nonverify">
              <h3>Non Verified Users</h3><strong>{{$number_of_non_verified_user}}</strong><small>— No change</small>
            </div>
          </div>
          <div class="col-xl-4 col-md-6 custom-col">
            <div class="metric-card pending">
              <h3>Pending Leave Applications</h3><strong>{{$pending_leave_application}}</strong><small>— No change</small>
            </div>
          </div>
          <div class="col-xl-4 col-md-6 custom-col">
            <div class="metric-card branch">
              <h3>Total Branch</h3><strong>{{$total_branch}}</strong><small>— No change</small>
            </div>
          </div>
        </div>
      </section>
      
      <section class="project-content">
        <div class="row g-4">
          <div class="col-xl-5 custom-col">
            <div class="s-card attendance">
              <div class="section-title">Attendance Overview <div class="date-pill" data-dropdown
                  style="height:34px;font-size:12px;box-shadow:none">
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
                    <div class="donut">
                      <div class="donut-inner">
                        <div><strong>89%</strong>Attendance Rate</div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-5">
                    <div class="legend">
                      <div class="legend-row"><span class="dot" style="background:var(--green)"></span>Present <b>23</b>
                      </div>
                      <div class="legend-row"><span class="dot" style="background:var(--orange)"></span>Half Day
                        <b>2</b>
                      </div>
                      <div class="legend-row"><span class="dot" style="background:var(--red)"></span>Absent <b>1</b>
                      </div>
                      <div class="legend-row"><span class="dot" style="background:var(--primary)"></span>Leave <b>2</b>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="mini-grid">
                <div class="mini-box soft-green">
                  <div class="ico"><i class="fa-regular fa-clock"></i></div><small>Working Hours</small><strong>{{$total_works}}
                    h</strong>
                </div>
                <div class="mini-box soft-blue">
                  <div class="ico"><i class="fa-solid fa-square-check"></i></div><small>Hours to
                    Work</small><strong>{{$total_hour}}
                    h</strong>
                </div>
                <div class="mini-box soft-orange">
                  <div class="ico"><i class="fa-regular fa-calendar"></i></div><small>Allowed Leave</small><strong>{{$total_holiday}}
                    h</strong>
                </div>
                <div class="mini-box soft-pink">
                  <div class="ico"><i class="fa-regular fa-calendar-check"></i></div><small>Leave
                    Taken</small><strong>{{$total_holiday}}
                    h</strong>
                </div>
                <div class="mini-box soft-purple">
                  <div class="ico"><i class="fa-solid fa-umbrella-beach"></i></div><small>Holidays</small><strong>{{$total_holiday}}
                    Days</strong>
                </div>
              </div>
              <div class="progress-pair">
                <div>Leave Utilization <span style="float:right">27.9% (290 / 1040 h)</span>
                  <div class="thin-bar"><span style="width:28%;background:var(--orange)"></span></div>
                </div>
                <div>Productive Hours <span style="float:right">63.3% (2306 / 3640 h)</span>
                  <div class="thin-bar"><span style="width:63%;background:var(--green)"></span></div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-7 custom-col">
            <div class="row g-4">
              <div class="col-md-6">
                <div class="project-action">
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
                          <div class="bar"><span style="width:0%;background:var(--primary)"></span></div>
                          <b>--</b>
                        </div>
                      </div>
                    @endforeach
                    <!-- <div class="project-row">
                      <div class="project-avatar" style="background:var(--blue)">D2</div>
                      <div class="project-info">
                        <strong>DATA 2</strong>
                        <small>Due: 18 Jun 2025</small>
                      </div>
                      <div class="progress-info-bar">
                        <div class="bar"><span style="width:40%;background:var(--blue)"></span></div>
                        <b>40%</b>
                      </div>
                    </div> -->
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
                          <a href="{{route('report.month')}}">
                            <div class="quick-icon soft-orange"><i class="fa-solid fa-chart-column"></i></div>View Reports
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="s-card activity-panel">
                  <div class="section-title">Recent Activity <a class="view-link" href="{{route('activity')}}">View All</a></div>
                  <div class="timeline">
                    @foreach($company_activity as $value)
                      <div class="activity-row"><span class="dot" style="background:var(--green)"></span>
                        <div class="activity-icon soft-green"><i class="fa-solid fa-folder-open"></i></div>
                        <p>{{$value->name}}</p><small>{{$value->created_at}}</small>
                      </div>
                    @endforeach
                    <!-- <div class="activity-row"><span class="dot" style="background:var(--blue)"></span>
                      <div class="activity-icon soft-blue"><i class="fa-solid fa-file-lines"></i></div>
                      <p>Your leave request has been approved.</p><small>1 hour ago</small>
                    </div>
                    <div class="activity-row"><span class="dot" style="background:var(--orange)"></span>
                      <div class="activity-icon soft-orange"><i class="fa-solid fa-bullhorn"></i></div>
                      <p>New announcement from HR Policy.</p><small>3 hours ago</small>
                    </div>
                    <div class="activity-row"><span class="dot" style="background:var(--primary)"></span>
                      <div class="activity-icon soft-purple"><i class="fa-solid fa-user-plus"></i></div>
                      <p>New user Partha Roy has been added.</p><small>5 hours ago</small>
                    </div>
                    <div class="activity-row"><span class="dot" style="background:var(--red)"></span>
                      <div class="activity-icon soft-pink"><i class="fa-solid fa-file-lines"></i></div>
                      <p>Quarterly report generated.</p><small>Yesterday, 10:20 AM</small>
                    </div> -->
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>


    
@endsection