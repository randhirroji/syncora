@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Branches</h2>
          <p>Manage and control all company branches.</p>
          <div class="breadcrumb">Dashboard / Settings / Branches</div>
        </div>
        <div class="page-actions">
          <!-- <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button> -->
          @if(isUserPermitted('financial-year-list', 'add'))
            <a href="{{route('branch.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
          @endif
        </div>
    </section>
    
    <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-code-branch"></i></div>
              <div>
                <h3>Total Branches</h3><strong>{{$total_count}}</strong>
                <p>All registered branches</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-shield-halved"></i></div>
              <div>
                <h3>Active Branches</h3><strong>{{$active_count}}</strong>
                <p>@if($total_count)
                     {{(int) ($active_count/$total_count*100)}}
                  @else
                    0
                  @endif% active</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-globe"></i></div>
              <div>
                <h3>Countries</h3><strong>{{count($country_list)}}</strong>
                <p>
                  @foreach($country_list as $value)
                    {{$value->name}}, 
                  @endforeach
                </p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-solid fa-clock"></i></div>
              <div>
                <h3>Recent Added</h3><strong>{{$recently_added}}</strong>
                <p>This month</p>
              </div>
            </div>
          </div>
        </div>
    </section>
    
    <section class="s-card table-card">
        <div class="table-head">
          <h3>All Branches</h3>
          <div class="filters">
            @php
              $currentStatus = (string) ($status ?? '');
              $statusLabel = $currentStatus === '1' ? 'Active' : ($currentStatus === '0' ? 'Inactive' : 'Status');
            @endphp
            <form method="get" action="{{ route('branch') }}" id="branchFilterForm" class="filters-form" style="display: inline-flex; align-items: center; gap: 10px;">
              <input type="hidden" name="status" id="filter_branch_status" value="{{ $currentStatus }}">
              <div class="filter-dropdown" data-dropdown>
                <button type="button" class="select"><span class="filter-text">{{ $statusLabel }}</span> <i
                    class="fa-solid fa-chevron-down chev"></i></button>
                <ul class="filter-menu">
                  <li class="{{ $currentStatus === '' ? 'active' : '' }}" onclick="filterBranchByStatus('')">All Status</li>
                  <li class="{{ $currentStatus === '1' ? 'active' : '' }}" onclick="filterBranchByStatus('1')">Active</li>
                  <li class="{{ $currentStatus === '0' ? 'active' : '' }}" onclick="filterBranchByStatus('0')">Inactive</li>
                </ul>
              </div>
            </form>
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search branches...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Branch Name</th>
                  <th>Email</th>
                  <th>Contact Person</th>
                  <th>Contact Number</th>
                  <th>Currency</th>
                  <th>Created</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                          <td><input type="checkbox"></td>
                          <td>{{$row->name}}</td>
                          <td>{{$row->email}}</td>
                          <td>
                            <div class="user-cell">
                              <div class="mini-avatar">PR<span class="online"></span></div>
                              <div><b>
                                  @if(strtolower($row->person_title) != "other")
                                    {{$row->person_title}} 
                                @endif
                                {{$row->person_first_name}} {{$row->person_middle_name}} {{$row->person_last_name}}
                              </b><span>Partner</span></div>
                            </div>
                          </td>
                          <td>{{$row->contact}}</td>
                          <td>{{$row->currency_name}} ({{$row->currency_symbol}})</td>
                          <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                          <td>
                              <a href="{{route('branch.change',['id'=>$row->id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @endif
                                </a>
                          </td>
                          <td>
                            <div class="actions">
                              @if(isUserPermitted('branch-list', 'edit'))
                                <a href="{{route('branch.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
                              @endif
                              <a href="{{route('branch.view',['id'=>$row->id])}}" class="act view"><i class="fa-regular fa-eye"></i></a>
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

@endsection


@section('js_after')
    <script type="text/javascript">
        function filterBranchByStatus(statusVal) {
            document.getElementById('filter_branch_status').value = statusVal;
            document.getElementById('branchFilterForm').submit();
        }
    </script>
@endsection