@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Company</h2>
          <p>Manage and organize all company.</p>
          <div class="breadcrumb">Dashboard/ Company / Company</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          <a href="{{route('companies.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
        </div>
    </section>
    
    <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-briefcase"></i></div>
              <div>
                <h3>Total Company</h3><strong>{{$total_count}}</strong>
                <p>All business verticals</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-shield-halved"></i></div>
              <div>
                <h3>Active Company</h3><strong>{{$active_count}}</strong>
                <p>@if($total_count) {{(int) ($active_count/$total_count*100)}} @else 0 @endif% active</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-red"><i class="fa-solid fa-shield-halved"></i></div>
              <div>
                <h3>Inactive Company</h3><strong>{{$total_count-$active_count}}</strong>
                <p>@if($total_count) {{(int) (($total_count - $active_count)/$total_count*100)}} @else 0 @endif% inactive</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-blue"><i class="fa-solid fa-circle-plus"></i></div>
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
          <h3>All Company</h3>
          <div class="filters">
              @if(isUserPermitted('branch-role-list', 'export'))
                <a href="javascript:void(0);" onclick="openExportModal();" class="select"><i class="fa-solid fa-file-import"></i> Import CSV</a>
              @endif
            <a href="{{route('companies.download_csv')}}" class="select" onclick="return confirm('Are you sure?');"><i class="fa-solid fa-download"></i> Download CSV</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search company name, email, or contact person...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                    <th>Company Name</th>
                    <th>Company Email</th>
                    <th>Contact Person Name</th>
                    <!--<th>Contact Number</th>-->
                    <th>Valid Till</th>
                    <th>Is Verified</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
              </thead>
              <tbody>
                  @if(count($list)>0)
                    @foreach ($list as $key=>$row)
                        <tr>
                            <td>{{$row->name}}</td>
                            <td>{{$row->email}}</td>
                            <td>
                                @if(strtolower($row->person_title) != "other")
                                    {{$row->person_title}} 
                                @endif
                                {{$row->person_first_name}} {{$row->person_middle_name}} {{$row->person_last_name}}
                            </td>
                            <!--<td>{{$row->contact}}</td>-->
                            <td>{{date('dS M, Y', strtotime($row->valid_till))}}</td>
                            <td>
                                <a href="{{route('companies.is_verified',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->is_verified == 1)
                                        <span class="status active-s">Yes</span>
                                    @else
                                        <span class="status inactive-s">No</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                <a href="{{route('companies.change',['id'=>$row->id,'type'=>1])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Active</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                    @endif
                                </a>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{route('companies.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
                                    <a href="{{route('companies.view',['id'=>$row->id])}}" class="act view"><i class="fa-regular fa-eye"></i></a>
                                      <div class="more-wrap">
                                        <button class="act more-btn"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                                        <div class="more-menu">
                                          <!-- <a href="{{route('companies.sendMail',['id'=>$row->id,'type'=>1])}}" class="more-action" onclick="return confirm('Are you sure?');"><i class="fa-solid fa-arrows-rotate"></i></a> -->
                                          <a href="{{route('companies.view',['id'=>$row->id,'type' => 'communication'])}}" class="more-action"><i class="fa-solid fa-comment"></i><span class="count-badge">{{$row->communication}}</span></a>
                                        </div>
                                      </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                  @endif
              </tbody>
            </table>
          </div>
        @include('partials.pagination_footer', ['list' => $list])
        </div>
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
                <p class="app-modal-subtitle">Upload a CSV file to import work sectors</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('work_sector.import')}}" enctype="multipart/form-data" onsubmit="return exportFormValidation();">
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