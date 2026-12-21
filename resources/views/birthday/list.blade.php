@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    
    <section class="page-header">
        <div>
          <h2>Birthdays</h2>
          <p>Celebrate your team and make their day extra special.</p>
          <div class="breadcrumb">Dashboard / Team Members / Birthdays</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          <a href="#" class="btn btn-primary"><i class="fa-regular fa-paper-plane"></i> Send Wishes</a>
        </div>
    </section>
    
    <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-cake-candles"></i></div>
              <div>
                <h3>Today's Birthdays</h3><strong>{{$today_birthday_count}}</strong>
                <p>Make their day special</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-gift"></i></div>
              <div>
                <h3>This Week</h3><strong>{{$this_week_count}}</strong>
                <p>20% of total employees</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-pink"><i class="fa-regular fa-comment"></i></div>
              <div>
                <h3>This Month</h3><strong>{{$this_month_count}}</strong>
                <p>Celebrate together</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-regular fa-calendar-days"></i></div>
              <div>
                <h3>Upcoming</h3><strong>01</strong>
                <p>Next 30 days</p>
              </div>
            </div>
          </div>
        </div>
    </section>
    
    <section class="s-card birthday-panel">
        <div class="section-title">
          <div>Today's Birthdays <span class="pill-count">{{count($today_birthday)}}</span></div>
          <!-- <a class="view-link" href="#">View All</a> -->
        </div>
        <div class="birthday-blocks">
          <div class="row g-4">
            @foreach($today_birthday as $value)
              <div class="col-xl-4 col-md-6 custom-col">
                <div class="bday-card">
                  <div class="bday-photo">
                    <img src="https://randomuser.me/api/portraits/men/60.jpg" alt="">
                  </div>
                  <div class="bday-info">
                    <h4>
                      @if(strtolower($value->title) != "other")
                            {{$value->title}}
                        @endif
                        {{$value->first_name}} {{$value->middle_name}} {{$value->last_name}}
                        <span class="today-badge">Today</span>
                    </h4>
                    <p><i class="fa-solid fa-briefcase"></i> UI/UX Designer</p>
                    <p><i class="fa-solid fa-location-dot"></i> {{$value->branch_name}} Branch</p>
                    <a href="#" class="btn btn-primary"><i class="fa-regular fa-paper-plane"></i> Send Wishes</a>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
    </section>
    
    <section class="s-card table-card">
        <div class="table-head">
          <h3>Upcoming Birthdays</h3>
          <div class="filters">
            @php
              $periodOptions = [
                '' => 'All Periods',
                'next_30_days' => 'Next 30 Days',
                'next_7_days' => 'Next 7 Days',
                'this_month' => 'This Month',
                'next_month' => 'Next Month',
              ];
              $currentPeriod = $period ?? '';
              $currentPeriodLabel = $periodOptions[$currentPeriod] ?? 'Period';
              $selectedBranch = collect($branch_list ?? [])->firstWhere('id', $branch_id ?? null);
            @endphp
            <form method="get" action="{{ route('birthday') }}" id="birthdayFilterForm" class="filters-form" style="display: inline-flex; align-items: center; gap: 10px;">
              <input type="hidden" name="period" id="filter_birthday_period" value="{{ $currentPeriod }}">
              <input type="hidden" name="branch_id" id="filter_birthday_branch_id" value="{{ $branch_id ?? '' }}">
              <div class="filter-dropdown" data-dropdown>
                <button type="button" class="select"><span class="filter-text">{{ $currentPeriod !== '' ? $currentPeriodLabel : 'Period' }}</span> <i
                    class="fa-solid fa-chevron-down chev"></i></button>
                <ul class="filter-menu">
                  @foreach($periodOptions as $key => $label)
                    <li class="{{ (string)$currentPeriod === (string)$key ? 'active' : '' }}" onclick="filterByBirthdayPeriod('{{ $key }}')">{{ $label }}</li>
                  @endforeach
                </ul>
              </div>
              <div class="filter-dropdown" data-dropdown>
                <button type="button" class="select"><span class="filter-text">{{ $selectedBranch ? $selectedBranch->name : 'Branch' }}</span> <i
                    class="fa-solid fa-chevron-down chev"></i></button>
                <ul class="filter-menu">
                  <li class="{{ empty($branch_id) ? 'active' : '' }}" onclick="filterByBirthdayBranch('')">All Branches</li>
                  @foreach(($branch_list ?? []) as $branch)
                    <li class="{{ (string)($branch_id ?? '') === (string)$branch->id ? 'active' : '' }}" onclick="filterByBirthdayBranch('{{ $branch->id }}')">{{ $branch->name }}</li>
                  @endforeach
                </ul>
              </div>
            </form>
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        <div class="table-wrap">
            <table id="datatablesSimple">
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Employee</th>
                  <th>Department</th>
                  <th>Branch</th>
                  <th>Birthday</th>
                  <th>Days Left</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($birthday_list as $key => $value) { ?>
                    @php
                      $imageLink = asset('')."uploads/user_images/avatar1.png";
                      if($value->profile_image){
                          $imageLink = asset('')."uploads/user_images/".$value->profile_image;
                      }

                      $dob = \Carbon\Carbon::parse($value->dob);

                      $nextBirthday = \Carbon\Carbon::create(
                          now()->year,
                          $dob->month,
                          $dob->day
                      );

                      if ($nextBirthday->isPast()) {
                          $nextBirthday->addYear();
                      }

                      $daysRemaining = isset($value->days_remaining)
                          ? $value->days_remaining
                          : \Carbon\Carbon::today()->diffInDays($nextBirthday);
                    @endphp
                    <tr>
                      <td><input type="checkbox"></td>
          
                      <td>
                          <a href="{{route('employee.view',['id'=>$value->id])}}" title="Click to user detail" class="user-cell">
                              <div class="mini-avatar">
                                  <img src="<?php echo $imageLink ?>">
                                  <span class="online"></span>
                              </div>
          
                              <div>
                                  <b>
                                      @if(strtolower($value->title) != "other")
                                          {{$value->title}}
                                      @endif
                                      {{$value->first_name}} {{$value->middle_name}} {{$value->last_name}}
                                  </b>
                                  <!-- <span>UI/UX Designer</span> -->
                              </div>
                          </a>
                      </td>
          
                      <td></td>
                      <td>{{$value->branch_name}}</td>
          
                      <td>
                          {{date('dS M', strtotime($value->dob))}}
                      </td>
          
                      <td>
                          <!-- <span class="status active-s"><span>●</span> Today</span> -->
                          <span class="status inactive-s"><span>●</span> {{$daysRemaining}} Days</span>
                          <!--<span class="status inactive-s"><span>●</span> 7 Days</span>-->
                      </td>
          
                      <td>
                          <div class="actions">
                              <a href="#" class="act edit">
                                  <i class="fa-regular fa-paper-plane"></i>
                              </a>
                          </div>
                      </td>
                  </tr>
                
                <?php } ?>
              </tbody>
            </table>
        </div>
      </section>
      

@endsection


@section('js_after')
    <script type="text/javascript">
        function filterByBirthdayPeriod(period) {
            document.getElementById('filter_birthday_period').value = period;
            document.getElementById('birthdayFilterForm').submit();
        }
        function filterByBirthdayBranch(branchId) {
            document.getElementById('filter_birthday_branch_id').value = branchId;
            document.getElementById('birthdayFilterForm').submit();
        }
    </script>
@endsection