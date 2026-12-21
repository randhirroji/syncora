@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Pending Approvals</h2>
          <p>Review and manage pending user approval requests.</p>
          <div class="breadcrumb">Dashboard / Team Members / Pending Approvals</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          <!-- <a href="#" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a> -->
        </div>
      </section>
      
      
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-user-group"></i></div>
              <div>
                <h3>Total Pending</h3><strong>{{$total_count}}</strong>
                <p>All role categories</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-shield-halved"></i></div>
              <div>
                <h3>Active Pending</h3><strong>{{$active_count}}</strong>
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
                <h3>Inactive Pending</h3><strong>{{$total_count-$active_count}}</strong>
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
          <h3>Pending Approvals</h3>
          <div class="filters">
            @php
              $selectedRole = collect($role_list ?? [])->firstWhere('id', $role_id ?? null);
            @endphp
            <form method="get" action="{{route('employee.pending')}}" id="employeeFilterForm" class="filters-form" style="display: inline-flex; align-items: center; gap: 10px;">
              <input type="hidden" name="role_id" id="filter_role_id" value="{{ $role_id ?? '' }}">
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
            </form>
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search pending employees...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Role</th>
                  <th>Employee ID</th>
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
                              <div class="mini-avatar">PR</div>
                              <div>
                                    @if(strtolower($row->title) != "other")
                                        {{$row->title}} 
                                    @endif
                                    {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                                  </div>
                            </div>
                          </td>
                          <td>{{$row->email}}</td>
                          <td>{{$row->role_name}}</td>
                          <td>{{$row->emp_id}}</td>
                          <td>
                                @if($row->status == 1)
                                    <span class="status active-s"><span>&#9679;</span> Active</span>
                                @else
                                    <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                @endif
                          </td>
                          <td>
                            <div class="actions">
                              @if(isUserPermitted('user-list', 'edit'))
                                <a href="{{route('employee.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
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
</script>
@endsection