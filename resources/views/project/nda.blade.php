@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Project NDA</h2>
          <p>Manage and track all Non-Disclosure Agreements for this project.</p>
          <div class="breadcrumb">Dashboard / Projects / Project / NDA</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          <button type="button" class="btn btn-primary" onclick="openAddModel();"><i class="fa-solid fa-plus"></i> Add</button>
        </div>
    </section>

    @include('project.common')

    <section class="s-card table-card">
        <div class="table-head">
          <h3>All NDAs</h3>
          <div class="filters">
            @include('partials.status_filter')
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search NDAs...'])
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th><input type="checkbox"></th>
                <th>NDA Name</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Create Date</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @if(count($list)>0)
                  @foreach ($list as $key=>$row)
                      <tr>
                          <td><input type="checkbox"></td>
                          <td><b>{{$row->nda_name}}</b></td>
                          <td>{{date('dS M, Y', strtotime($row->start_date))}}</td>
                          <td>{{date('dS M, Y', strtotime($row->end_date))}}</td>
                          <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                          <td>
                              <a href="{{route('project.nda.change',['id'=>$row->id,'project_id'=>$project_id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
                                  @if($row->status == 1)
                                      <span class="status active-s"><span>&#9679;</span> Active</span>
                                  @else
                                      <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                                  @endif
                              </a>
                          </td>
                          <td>
                              <div class="actions">
                                <a href="javascript:void(0);" onclick='openEditModel(<?php echo json_encode($row); ?>);' class="act edit"><i class="fa-solid fa-pen"></i></a>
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

    <div class="modal fade" id="openModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-file-shield"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modalTitle">Add NDA</h4>
                <p class="app-modal-subtitle">Create a new Non-Disclosure Agreement</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('project.nda.save')}}" onsubmit="return formValidation();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="project_id" id="project_id" value="{{$project_id}}">
                <input type="hidden" name="nda_id" id="nda_id">
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="nda_name">NDA Name <span class="req">*</span></label>
                  <input class="form-input" id="nda_name" type="text" name="nda_name" placeholder="Enter NDA name" />
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="start_date">Start Date <span class="req">*</span></label>
                  <div class="date-input-wrapper">
                    <i class="fa-regular fa-calendar"></i>
                    <input class="form-input" id="start_date" type="text" name="start_date" placeholder="yyyy-mm-dd" />
                  </div>
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="end_date">End Date <span class="req">*</span></label>
                  <div class="date-input-wrapper">
                    <i class="fa-regular fa-calendar"></i>
                    <input class="form-input" id="end_date" type="text" name="end_date" placeholder="yyyy-mm-dd" />
                  </div>
                </div>
                <div class="form-field">
                  <label for="description">Description</label>
                  <textarea class="form-input" id="description" name="description" rows="3" placeholder="Enter description (optional)"></textarea>
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn-primary">
                <i class="fa-solid fa-check"></i> Save NDA
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

@endsection


@section('js_after')

    <script type="text/javascript">

        document.querySelectorAll('.status-radio-item input[type="radio"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.status-radio-item').forEach(function(item) {
                    item.classList.remove('active');
                });
                this.closest('.status-radio-item').classList.add('active');
            });
        });

        function formValidation(){
            isReturn = true;
            var nda_name = document.getElementById('nda_name').value;
            var start_date = document.getElementById('start_date').value;
            var end_date = document.getElementById('end_date').value;

            if(nda_name){
                document.getElementById('nda_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('nda_name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(start_date){
                document.getElementById('start_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('start_date').classList.add('dangerBoader');
                isReturn = false;
            }

            if(end_date){
                document.getElementById('end_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('end_date').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }

        function openAddModel(){
            document.getElementById('nda_name').classList.remove('dangerBoader');
            document.getElementById('start_date').classList.remove('dangerBoader');
            document.getElementById('end_date').classList.remove('dangerBoader');

            document.getElementById('nda_id').value = "";
            document.getElementById('nda_name').value = "";
            document.getElementById('start_date').value = "";
            document.getElementById('end_date').value = "";
            document.getElementById('description').value = "";
            document.getElementById('modalTitle').textContent = "Add NDA";

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){
            document.getElementById('nda_name').classList.remove('dangerBoader');
            document.getElementById('start_date').classList.remove('dangerBoader');
            document.getElementById('end_date').classList.remove('dangerBoader');

            document.getElementById('nda_id').value = data.id;
            document.getElementById('nda_name').value = data.nda_name;
            document.getElementById('start_date').value = data.start_date;
            document.getElementById('end_date').value = data.end_date;
            document.getElementById('description').value = data.description;
            document.getElementById('modalTitle').textContent = "Edit NDA";

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }


        $('#start_date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });

        
        $('#end_date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });
    </script>
@endsection