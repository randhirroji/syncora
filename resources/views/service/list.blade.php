@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')

    <section class="page-header">
        <div>
          <h2>Services Catalog</h2>
          <p>Manage and organize your service offerings.</p>
          <div class="breadcrumb">Dashboard / Services / Services Catalog</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          @if(isUserPermitted('service-list', 'add'))
            <a href="{{route('service.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
          @endif
        </div>
      </section>
      
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-book"></i></div>
              <div>
                <h3>Total Services</h3><strong>{{$total_count}}</strong>
                <p>Current catalog entries</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-circle-check"></i></div>
              <div>
                <h3>Active Services</h3><strong>{{$active_count}}</strong>
                <p>@if($total_count) {{(int) ($active_count/$total_count*100)}} @endif% active</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-solid fa-pause-circle"></i></div>
              <div>
                <h3>Inactive Services</h3><strong>{{$total_count - $active_count}}</strong>
                <p>No inactive services</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-calendar-plus"></i></div>
              <div>
                <h3>Added This Month</h3><strong>{{$recently_added}}</strong>
                <p>New entries</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="s-card table-card">
        <div class="table-head">
          <h3>All Services</h3>
          <div class="filters">
            @php
              $selectedType = collect($service_type_list ?? [])->firstWhere('id', $service_type_id ?? null);
            @endphp
            <form method="get" action="{{route('service')}}" id="serviceFilterForm" class="filters-form" style="display: inline-flex; align-items: center; gap: 10px;">
              <input type="hidden" name="service_type_id" id="filter_service_type_id" value="{{ $service_type_id ?? '' }}">
              <div class="filter-dropdown" data-dropdown>
                <button type="button" class="select"><span class="filter-text">{{ $selectedType ? $selectedType->name : 'Type' }}</span> <i class="fa-solid fa-chevron-down chev"></i></button>
                <ul class="filter-menu">
                  <li class="{{ empty($service_type_id) ? 'active' : '' }}" onclick="filterByServiceType('')">All Types</li>
                  @foreach(($service_type_list ?? []) as $st)
                    <li class="{{ (string)($service_type_id ?? '') === (string)$st->id ? 'active' : '' }}" onclick="filterByServiceType('{{ $st->id }}')">{{ $st->name }}</li>
                  @endforeach
                </ul>
              </div>
              @include('partials.status_filter', ['formId' => 'serviceFilterForm'])
            </form>
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search services...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Name</th>
                  <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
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
                          <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                          <td>
                                <a href="{{route('service.change',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @endif
                                </a>
                          </td>
                          <td>
                            <div class="actions">
                                @if(isUserPermitted('service-list', 'edit'))
                                    <a href="{{route('service.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
                                @endif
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
        function filterByServiceType(serviceTypeId) {
            document.getElementById('filter_service_type_id').value = serviceTypeId;
            document.getElementById('serviceFilterForm').submit();
        }
    </script>
@endsection