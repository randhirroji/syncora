@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Old Users</h2>
          <p>View and manage users who are no longer active in the system.</p>
          <div class="breadcrumb">Dashboard / Team Members / Old Users</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          <a href="{{route('employee.old_add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
        </div>
      </section>

      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-user-group"></i></div>
              <div>
                <h3>Total Old Users</h3><strong>{{$total_count}}</strong>
                <p>All role categories</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-shield-halved"></i></div>
              <div>
                <h3>Active Old Users</h3><strong>{{$active_count}}</strong>
                @if($total_count)
                   <p>{{(int) ($active_count/$total_count*100)}}% active</p>
                @else
                  <p>0%</p>
                @endif
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-regular fa-clock"></i></div>
              <div>
                <h3>Inactive Old Users</h3><strong>{{$total_count-$active_count}}</strong>
                @if($total_count)
                  <p>{{(int) (($total_count - $active_count)/$total_count*100)}}% inactive</p>
                @else
                  <p>0%</p>
                @endif
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-user-plus"></i></div>
              <div>
                <h3>Recently Added</h3><strong>{{$recently_added}}</strong>
                <p>This month</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="s-card table-card">
        <div class="table-head">
          <h3>Old Users</h3>
          <div class="filters">
            @php
              $selectedRole = collect($role_list ?? [])->firstWhere('id', $role_id ?? null);
              $verifiedLabel = ($is_verified ?? 'all') === '1' ? 'Verified' : (($is_verified ?? 'all') === '0' ? 'Not Verified' : 'All');
            @endphp
            <form method="get" action="{{route('employee.old')}}" id="employeeFilterForm" class="filters-form" style="display: inline-flex; align-items: center; gap: 10px;">
              <input type="hidden" name="role_id" id="filter_role_id" value="{{ $role_id ?? '' }}">
              <input type="hidden" name="is_verified" id="filter_is_verified" value="{{ $is_verified ?? 'all' }}">
              <div class="filter-dropdown" data-dropdown>
                <button type="button" class="select"><span class="filter-text">{{ $selectedRole ? $selectedRole->name : 'Role' }}</span> <i
                    class="fa-solid fa-chevron-down chev"></i></button>
                <ul class="filter-menu">
                  <li class="{{ empty($role_id) ? 'active' : '' }}" onclick="filterByRole('')">All Roles</li>
                  @foreach(($role_list ?? []) as $role)
                    <li class="{{ (string)($role_id ?? '') === (string)$role->id ? 'active' : '' }}" onclick="filterByRole('{{ $role->id }}')">{{ $role->name }}</li>
                  @endforeach
                </ul>
              </div>
              @include('partials.status_filter', ['formId' => 'employeeFilterForm'])
              <div class="filter-dropdown" data-dropdown>
                <button type="button" class="select"><span class="filter-text">{{ $verifiedLabel }}</span> <i
                    class="fa-solid fa-chevron-down chev"></i></button>
                <ul class="filter-menu">
                  <li class="{{ ($is_verified ?? 'all') === 'all' ? 'active' : '' }}" onclick="filterByVerified('all')">All</li>
                  <li class="{{ ($is_verified ?? 'all') === '1' ? 'active' : '' }}" onclick="filterByVerified('1')">Verified</li>
                  <li class="{{ ($is_verified ?? 'all') === '0' ? 'active' : '' }}" onclick="filterByVerified('0')">Not Verified</li>
                </ul>
              </div>
            </form>
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search old employees...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Role</th>
                  <th>Employee ID</th>
                  <th>Join Date</th>
                  <th>Is Verified</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                  @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                          <td><input type="checkbox"></td>
                          <td>
                            <div class="user-cell">
                              <div class="mini-avatar">
                                    @if($row->profile_image)
                                        <img src="{{asset('')}}uploads/user_images/thumbnail/{{$row->profile_image}}">
                                    @else 
                                        <img src="{{asset('')}}image/avatar1.png">
                                    @endif
                              </div>
                              <div><b>
                                  @if(strtolower($row->title) != "other")
                                    {{$row->title}} 
                                  @endif
                                  {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                              </b><span>{{$row->role_name}}</span></div>
                            </div>
                          </td>
                          <td>{{$row->email}}</td>
                          <td>{{$row->role_name}}</td>
                          <td>{{$row->emp_id}}</td>
                          <td> @if($row->dob) {{date('dS M, Y', strtotime($row->dob))}} @endif</td>
                          <td>
                                <a href="{{route('employee.is_verified',['id'=>$row->id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->is_verified == 1)
                                        <span class="status verified-s">Yes</span>
                                    @else
                                        <span class="status unverified-s">No</span>
                                    @endif
                                </a>
                          </td>
                          <td>
                                <a href="{{route('employee.change',['id'=>$row->id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
                                    <span class="status inactive-s"><span>&#9679;</span> Move To Active</span>
                                </a>
                          </td>
                          <td>
                            <div class="actions">
                              @if(isUserPermitted('user-list', 'edit'))
                                <a href="{{route('employee.old_edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
                              @endif
                              <a href="{{route('employee.view',['id'=>$row->id])}}" class="act view"><i class="fa-regular fa-eye"></i></a>
                              <a href="{{route('employee.view',['id'=>$row->id,'type' => 'communication'])}}" class="act edit"><i class="fa-solid fa-comment"></i><span class="count-badge">{{$row->communication}}</span></a>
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
<script>
function filterByRole(roleId) {
  document.getElementById('filter_role_id').value = roleId;
  document.getElementById('employeeFilterForm').submit();
}
function filterByVerified(val) {
  document.getElementById('filter_is_verified').value = val;
  document.getElementById('employeeFilterForm').submit();
}
</script>
@endsection