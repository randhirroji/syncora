@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
            <h2>Asset Maintenance</h2>
            <p>Track and manage maintenance records for your assets.</p>
            <div class="breadcrumb">Dashboard / Assets / Maintenance</div>
        </div>
        <div class="page-actions">
            <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
            <a href="javascript:void(0);" onclick="openAddModel();" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
        </div>
    </section>
    <section class="s-card table-card">
        <div class="table-head">
            <h3>All Maintenance Records</h3>
            <div class="filters">
                @include('partials.status_filter')
                <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
            </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search maintenance...'])
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox"></th>
                        <th>Asset</th>
                        <th>Title</th>
                        <th>Date</th>
                        <th>Amount</th>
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
                                <td>{{$row->user_asset_name}}</td>
                                <td>{{$row->title}}</td>
                                <td>{{date('dS M, Y', strtotime($row->date))}}</td>
                                <td>{{$row->amount}}</td>
                                <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                                <td>
                                    <a href="{{route('asset.change',['id'=>$row->id])}}" title="Click to change status" onclick="return confirm('Do you realy want to change status?');">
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
                <i class="fa-solid fa-wrench"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modalTitle">Add Asset Maintenance</h4>
                <p class="app-modal-subtitle">Enter maintenance details</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('asset.maintenance.save')}}" onsubmit="return formValidation();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="user_asset_id" id="user_asset_id" value="{{$user_asset_id}}">
                <input type="hidden" name="id" id="id">
                <div class="form-field" style="margin-bottom:16px">
                  <label for="date">Date <span class="req">*</span></label>
                  <div class="date-input-wrapper">
                    <i class="fa-regular fa-calendar"></i>
                    <input class="form-input" id="date" type="text" name="date" placeholder="Select date" />
                  </div>
                </div>
                <div class="form-field" style="margin-bottom:16px">
                  <label for="title">Title <span class="req">*</span></label>
                  <input class="form-input" id="title" type="text" name="title" placeholder="Enter title" />
                </div>
                <div class="form-field" style="margin-bottom:16px">
                  <label for="amount">Amount <span class="req">*</span></label>
                  <input class="form-input" id="amount" type="number" name="amount" placeholder="Enter amount" />
                </div>
                <div class="form-field">
                  <label for="description">Description</label>
                  <textarea class="form-input" id="description" rows="3" name="description" placeholder="Enter description"></textarea>
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary" id="modalSubmitBtn">
                <i class="fa-solid fa-check"></i> Save
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>


@endsection


@section('js_after')
    <script type="text/javascript">
        
        
        function formValidation(){
            isReturn = true;
            var date = document.getElementById('date').value;
            var title = document.getElementById('title').value;
            var amount = document.getElementById('amount').value;

            if(date){
                document.getElementById('date').classList.remove('dangerBoader');
            }else{
                document.getElementById('date').classList.add('dangerBoader');
                isReturn = false;
            }

            if(title){
                document.getElementById('title').classList.remove('dangerBoader');
            }else{
                document.getElementById('title').classList.add('dangerBoader');
                isReturn = false;
            }

            if(amount){
                document.getElementById('amount').classList.remove('dangerBoader');
            }else{
                document.getElementById('amount').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }
        
        function openAddModel(){
            document.getElementById('date').classList.remove('dangerBoader');
            document.getElementById('title').classList.remove('dangerBoader');
            document.getElementById('amount').classList.remove('dangerBoader');

            document.getElementById('id').value = ""
            document.getElementById('date').value = "";
            document.getElementById('title').value = "";
            document.getElementById('amount').value = "";
            document.getElementById('description').value = "";
            
            document.getElementById('modalTitle').textContent = "Add Asset Maintenance";
            document.getElementById('modalSubmitBtn').innerHTML = '<i class="fa-solid fa-check"></i> Save';

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){
            document.getElementById('date').classList.remove('dangerBoader');
            document.getElementById('title').classList.remove('dangerBoader');
            document.getElementById('amount').classList.remove('dangerBoader');
            
            document.getElementById('id').value = data.id;
            document.getElementById('date').value = data.date;
            document.getElementById('title').value = data.title;
            document.getElementById('amount').value = data.amount;
            document.getElementById('description').value = data.description;
            
            document.getElementById('modalTitle').textContent = "Edit Asset Maintenance";
            document.getElementById('modalSubmitBtn').innerHTML = '<i class="fa-solid fa-check"></i> Update';

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();

        }
        $('#date').datepicker({
            autoclose: true,
            format: "yyyy-mm-dd"
        });

    </script>

@endsection