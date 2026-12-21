@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Company Assets</h2>
          <p>Manage, track and monitor organizational assets and allocations.</p>
          <div class="breadcrumb">Dashboard / Asset / Company Assets</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          @if(isUserPermitted('asset-list', 'add'))
            <a href="{{route('asset.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
          @endif
        </div>
    </section>
    
    <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-briefcase"></i></div>
              <div>
                <h3>Total Assets</h3><strong>{{ $total_count }}</strong>
                <p>All company assets</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-regular fa-user"></i></div>
              <div>
                <h3>Allocated Assets</h3><strong>{{ $allocated_count }}</strong>
                <p>Currently allocated</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-solid fa-wrench"></i></div>
              <div>
                <h3>Under Maintenance</h3><strong>{{ $maintenance_count }}</strong>
                <p>In maintenance</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-regular fa-circle-check"></i></div>
              <div>
                <h3>Available Assets</h3><strong>{{ $available_count }}</strong>
                <p>Ready to allocate</p>
              </div>
            </div>
          </div>
        </div>
    </section>
    
    <section class="s-card table-card">
        <div class="table-head">
          <h3>Company Asset List</h3>
          <div class="filters">
            <div class="filter-dropdown" data-dropdown>
              <button class="select"><span class="filter-text">Asset Type</span> <i
                  class="fa-solid fa-chevron-down chev"></i></button>
              <ul class="filter-menu">
                <li class="active">All Types</li>
                <li>Laptop</li>
                <li>Mobile</li>
                <li>Monitor</li>
                <li>Printer</li>
                <li>Furniture</li>
              </ul>
            </div>
            @include('partials.status_filter', ['options' => ['' => 'All Status', '1' => 'Active', '0' => 'Inactive', '2' => 'Revoke', '3' => 'Service']])
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search assets...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Asset Type</th>
                  <th>Brand</th>
                  <th>Assigned To</th>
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
                          <td>
                            <div class="user-cell">
                              <div class="mini-avatar">&#x1F4BB;</div>
                              <div><b>{{$row->user_asset_type_name}}</b><span>AST-2026-001</span></div>
                            </div>
                          </td>
                          <td>{{$row->name}}</td>
                          <td>
                            @if($row->user_id)
                                <a href="{{route('employee.view',['id'=>$row->id])}}" class="user-cell">
                                  <div class="mini-avatar">PR</div>
                                  <div><b>
                                        @if(strtolower($row->title) != "other")
                                            {{$row->title}} 
                                        @endif 
                                        {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                                  </b><span>UI/UX Designer</span></div>
                                </a>
                            @endif
                          </td>
                          <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                          <td>
                              <a href="{{route('asset.change',['id'=>$row->id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
                                  @if($row->status == 1)
                                      <span class="status active-s"><span>&#9679;</span> Active</span>
                                  @elseif($row->status == 2)
                                      <span class="status inactive-s"><span>&#9679;</span> Revoke</span>
                                  @elseif($row->status == 3)
                                      <span class="status inactive-s"><span>&#9679;</span> Service</span>
                                  @else
                                      <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                  @endif
                              </a>
                          </td>
                          <td>
                            <div class="actions">
                                @if(isUserPermitted('asset-list', 'edit'))
                                    <a href="{{route('asset.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
                                @endif
                              <a href="{{route('asset.maintenance',['id'=>$row->id])}}" class="act view"><i class="fa-solid fa-wrench"></i></a>
                              <a href="{{route('asset.history',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-clock-rotate-left"></i></a>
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
    
    

    <div class="modal fade" id="exportModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-file-import"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Import CSV</h4>
                <p class="app-modal-subtitle">Upload a CSV file to import assets</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('asset_type.import')}}" enctype="multipart/form-data" onsubmit="return exportFormValidation();">
            @csrf
            <input type="hidden" name="company_id" id="company_id" value="{{session()->get('pmz_user_company_id')}}"> 
            <div class="app-modal-body">
              <div class="form-field">
                <label for="csv_file">CSV File <span class="req">*</span></label>
                <input class="form-input" id="csv_file" type="file" name="csv_file" />
              </div>
              <div class="app-modal-error" id="goal_modal_error"></div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn-primary"><i class="fa-solid fa-upload"></i> Import</button>
            </div>
          </form>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
    <script type="text/javascript">
        
        function openExportModal() {
            let modal = new bootstrap.Modal(document.getElementById('exportModal'));
            modal.show();
        }

        function exportFormValidation() {
            isReturn = true;
            var exam_logo = document.getElementById("csv_file");
            var file = exam_logo.files[0];
            if(file){
                document.getElementById('csv_file').classList.remove('dangerBoader');
            }else{
                document.getElementById('csv_file').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }


    </script>

@endsection