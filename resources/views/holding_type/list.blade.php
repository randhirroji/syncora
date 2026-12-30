@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Account Holding Types</h2>
          <p>Manage and control all account holding types.</p>
          <div class="breadcrumb">Dashboard / Settings / Account Holding Types</div>
        </div>
        <div class="page-actions">
          <!-- <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button> -->
            <a href="{{route('holding_type.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
        </div>
    </section>
    
    <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-landmark"></i></div>
              <div>
                <h3>Total Holding Types</h3><strong>{{$total_count}}</strong>
                <p>All registered banks</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-shield-halved"></i></div>
              <div>
                <h3>Active Holding Types</h3><strong>{{$active_count}}</strong>
                <p>@if($total_count) {{(int) ($active_count/$total_count*100)}} @else 0 @endif% active</p>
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
          <h3>All Account Holding Types</h3>
          <div class="filters">
            @if(session()->get('pmz_user_type') == 'super_admin')
                @include('partials.company_status_filter', ['action' => route('holding_type'), 'formId' => 'holdingTypeFilterForm'])
                <a href="javascript:void(0);" class="select" onclick="openExportModal();"><i class="fa-solid fa-file-import"></i> Import CSV</a>
                <a href="{{asset('')}}sample_csv/holding_type.csv" download="holding_type.csv" class="select" onclick="return confirm('Are you sure?');"><i class="fa-solid fa-download"></i> Download Sample CSV</a>
            @else
                @include('partials.status_filter')
            @endif
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search holding types...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  @if(session()->get('pmz_user_type') == 'super_admin')
                    <th>Company Name</th>
                  @endif
                  <th>Country Name</th>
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
                          @if(session()->get('pmz_user_type') == 'super_admin')
                            <td>{{$row->company_name ?: 'Syncora Admin'}}</td>
                          @endif
                          <td>{{$row->country_name}}</td>
                          <td>{{$row->name}}</td>
                          <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                          <td>
                                @if((session()->get('pmz_user_type') == 'super_admin') || ($row->company_id == session()->get('pmz_user_company_id')))
                                    <a href="{{route('holding_type.change',['id'=>$row->id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
                                        @if($row->status == 1)
                                            <span class="status active-s"><span>&#9679;</span> Active</span>
                                        @else
                                            <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                        @endif
                                    </a>
                                @else
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @endif
                                @endif
                            </td>
                          <td>
                            <div class="actions">
                              @if(session()->get('pmz_user_type') == 'super_admin')
                                <a href="{{route('holding_type.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
                              @elseif($row->company_id == session()->get('pmz_user_company_id'))
                                  <a href="{{route('holding_type.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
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
                <p class="app-modal-subtitle">Upload a CSV file to import account holding type</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('holding_type.import')}}" enctype="multipart/form-data" onsubmit="return exportFormValidation();">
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