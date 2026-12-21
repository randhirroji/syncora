@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Technology Stack</h2>
          <p>Manage and organize all technology stacks used across projects.</p>
          <div class="breadcrumb">Dashboard / Settings / Technology Stack</div>
        </div>
        <div class="page-actions">
          <!-- <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button> -->
          @if(isUserPermitted('technology-list', 'add'))
            <a href="{{route('technology.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
          @endif
        </div>
    </section>
    
    <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-layer-group"></i></div>
              <div>
                <h3>Total Technologies</h3><strong>{{$total_count}}</strong>
                <p>+{{$recently_added}} added this quarter</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-check-circle"></i></div>
              <div>
                <h3>In Use</h3><strong>{{$in_use}}</strong>
                <p>Across {{$active_count}} active projects</p>
              </div>
            </div>
          </div>
         <!--  <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-code-branch"></i></div>
              <div>
                <h3>Categories</h3><strong>6</strong>
                <p>Is live</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-solid fa-arrow-trend-up"></i></div>
              <div>
                <h3>Deprecated</h3><strong>8</strong>
                <p>Pending migration review</p>
              </div>
            </div>
          </div> -->
        </div>
    </section>
    
    <section class="s-card table-card">
        <div class="table-head">
          <h3>All Technologies</h3>
          <div class="filters">
            @include('partials.status_filter')
            @if(isUserPermitted('technology-list', 'export'))
            <a href="javascript:void(0);" onclick="openExportModal();" class="select"><i class="fa-solid fa-file-import"></i> Import CSV</a>
            @endif
            <a href="{{asset('')}}sample_csv/technology.csv" download="technology.csv" class="select" onclick="return confirm('Are you sure?');"><i class="fa-solid fa-download"></i> Download Sample CSV</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search ...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Name</th>
                  <th>User Name</th>
                  <th>Total User</th>
                  <th>Best Rate</th>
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
                          <td>
                              @if($row->title)
                                {{$row->title}} {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                              @else
                                Company
                              @endif
                          </td>
                          <td>{{count($row->user_list)}}</td>
                          <td>
                            @if($row->best_rating)
                                {{$row->best_rating->rate}}
                            @endif
                          </td>
                          <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                          <td>
                            <a href="{{route('technology.change',['id'=>$row->id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
                                @if($row->status == 1)
                                    <span class="status active-s"><span>&#9679;</span> Active</span>
                                @else
                                    <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                @endif
                            </a>
                          </td>
                          <td>
                            <div class="actions">
                              @if(isUserPermitted('technology-list', 'edit'))
                                <a href="{{route('technology.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
                              @endif
                              <a href="javascript:void(0);" class="act view" onclick='viewDetails(<?php echo json_encode($row); ?>);'><i class="fa-regular fa-eye"></i></a>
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
                <p class="app-modal-subtitle">Upload a CSV file to import technologies</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('technology.import')}}" enctype="multipart/form-data" onsubmit="return exportFormValidation();">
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


    <div class="modal fade" id="openTechnologyModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-users"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Employee List</h4>
                <p class="app-modal-subtitle">Users associated with this technology</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <div class="app-modal-body">
            <div class="table-wrap">
              <table id="datatablesSimple">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Employee Name</th>
                    <th>Rate</th>
                  </tr>
                </thead>
                <tbody id="technology_tbody">
                </tbody>
              </table>
            </div>
          </div>
          <div class="app-modal-footer">
            <button type="button" class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Close</button>
          </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
    <script type="text/javascript">
        function viewDetails(result) {
            console.log(result);
            var iHtml = ``;
            index = 0;
            result.user_list.forEach((val)=>{
                index = index + 1;
                iHtml = iHtml + `
                    <tr>
                      <td scope="row">`+index+`</td>
                      <td>`+val.first_name+` `+val.last_name+`</td>
                      <td>`+val.rate+`</td>
                    </tr>`;
            });

            document.getElementById('technology_tbody').innerHTML = iHtml;
            let modal = new bootstrap.Modal(document.getElementById('openTechnologyModal'));
            modal.show();
        }
    </script>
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