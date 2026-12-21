@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
            <h2>Asset History</h2>
            <p>Track user assignment history for this asset.</p>
            <div class="breadcrumb">Dashboard / Assets / History</div>
        </div>
        <div class="page-actions">
            <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
            <a href="javascript:void(0);" onclick="openAddModel();" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
        </div>
    </section>
    <section class="s-card table-card">
        <div class="table-head">
            <h3>All History Records</h3>
            <div class="filters">
                @include('partials.status_filter', ['options' => ['' => 'All Status', '1' => 'Current', '0' => 'Old']])
                <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
            </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search history...'])
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox"></th>
                        <th>User Name</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($list)>0)
                        @foreach ($list as $key=>$row)
                            <tr>
                                <td><input type="checkbox"></td>
                                <td>
                                    @if(strtolower($row->title) != "other")
                                        {{$row->title}} 
                                    @endif 
                                    {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                                </td>
                                <td>{{date('dS M, Y', strtotime($row->start_date))}}</td>
                                <td>@if($row->end_date) {{date('dS M, Y', strtotime($row->end_date))}} @else - @endif</td>
                                <td>{{date('dS M, Y', strtotime($row->created_at))}}</td>
                                <td>
                                    @if($row->status == 1)
                                        <span class="status active-s"><span>&#9679;</span> Current</span>
                                    @else
                                        <span class="status inactive-s"><span>&#9679;</span> Old</span>
                                    @endif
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
                <i class="fa-solid fa-user-plus"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="modalTitle">Assign Asset to User</h4>
                <p class="app-modal-subtitle">Select a user to assign this asset</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('asset.history.save')}}" onsubmit="return formValidation();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="user_asset_id" id="user_asset_id" value="{{$user_asset_id}}">
                <div class="form-field">
                  <label for="user_id">User <span class="req">*</span></label>
                  <select class="form-input" id="user_id" name="user_id">
                        <option value="">Select User</option>
                        @foreach($user_list as $value)
                            <option value="{{$value->id}}">
                                @if(strtolower($value->title) != "other")
                                    {{$value->title}} 
                                @endif
                                {{$value->first_name}} {{$value->middle_name}} {{$value->last_name}}
                            </option>
                        @endforeach
                  </select>
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn-primary" id="modalSubmitBtn">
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
            var user_id = document.getElementById('user_id').value;

            if(user_id){
                document.getElementById('user_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('user_id').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }
        
        function openAddModel(){
            document.getElementById('user_id').classList.remove('dangerBoader');

            document.getElementById('user_id').value = "";

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){
            document.getElementById('user_id').classList.remove('dangerBoader');
            
            document.getElementById('user_id').value = data.user_id;

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();

        }

    </script>

@endsection