@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Vendors</h2>
          <p>Manage and monitor all platform vendors and suppliers.</p>
          <div class="breadcrumb">Dashboard / Vendors</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          @if(isUserPermitted('vendor-list', 'add'))
            <a href="{{route('vendors.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
          @endif
        </div>
      </section>
      
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-handshake"></i></div>
              <div>
                <h3>Total Vendors</h3><strong>{{ $total_count ?? count($list) }}</strong>
                <p>All registered vendors</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-circle-check"></i></div>
              <div>
                <h3>Active Vendors</h3><strong>{{ $active_count ?? 0 }}</strong>
                <p>Currently active</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-red"><i class="fa-solid fa-circle-xmark"></i></div>
              <div>
                <h3>Inactive Vendors</h3><strong>{{ ($total_count ?? 0) - ($active_count ?? 0) }}</strong>
                <p>Currently inactive</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-solid fa-calendar-plus"></i></div>
              <div>
                <h3>New This Month</h3><strong>{{ $recently_added ?? 0 }}</strong>
                <p>Added this month</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="s-card table-card">
        <div class="table-head">
          <h3>All Vendors</h3>
          <div class="filters">
            @php
              $selectedVendorType = collect($vendor_type_list ?? [])->firstWhere('id', $vendor_type_id ?? null);
            @endphp
            <form method="get" action="{{route('vendors')}}" id="vendorFilterForm" class="filters-form" style="display: inline-flex; align-items: center; gap: 10px;">
              <input type="hidden" name="vendor_type_id" id="filter_vendor_type_id" value="{{ $vendor_type_id ?? '' }}">
              <div class="filter-dropdown" data-dropdown>
                <button type="button" class="select"><span class="filter-text">{{ $selectedVendorType ? $selectedVendorType->type_name : 'Vendor Type' }}</span> <i
                    class="fa-solid fa-chevron-down chev"></i></button>
                <ul class="filter-menu">
                  <li class="{{ empty($vendor_type_id) ? 'active' : '' }}" onclick="filterByVendorType('')">All Types</li>
                  @foreach(($vendor_type_list ?? []) as $vt)
                    <li class="{{ (string)($vendor_type_id ?? '') === (string)$vt->id ? 'active' : '' }}" onclick="filterByVendorType('{{ $vt->id }}')">{{ $vt->type_name }}</li>
                  @endforeach
                </ul>
              </div>
              @include('partials.status_filter', ['formId' => 'vendorFilterForm'])
            </form>
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search vendors...'])
        <div class="table-wrap">
          
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Vendor Name</th>
                  <th>Vendor Type</th>
                  <th>Phone Number</th>
                  <th>Assign Users</th>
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
                            <td>{{$row->vendor_type_name}}</td>
                            <td>{{$row->phone}}</td>
                            <td>{{$row->email}}</td>
                            <td>
                                <a href="{{route('vendors.change',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                <div class="actions">
                                  @if(isUserPermitted('vendor-list', 'edit'))
                                    <a href="{{route('vendors.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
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
        function filterByVendorType(vendorTypeId) {
            document.getElementById('filter_vendor_type_id').value = vendorTypeId;
            document.getElementById('vendorFilterForm').submit();
        }
    </script>
@endsection
