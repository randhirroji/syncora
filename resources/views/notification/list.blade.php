@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
      <section class="page-header">
        <div>
          <h2>Notification</h2>
          <p>Manage, monitor and control all notifications.</p>
          <div class="breadcrumb">Dashboard / Notification</div>
        </div>
        <div class="page-actions">
          <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
          @if(isUserPermitted('notification-list', 'add'))
            <a href="{{route('notification.add')}}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a>
          @endif
        </div>
      </section>
      
      <section class="project-stat">
        <div class="row g-4">
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-purple"><i class="fa-solid fa-bell"></i></div>
              <div>
                <h3>Total Notifications</h3><strong>{{ $total_count }}</strong>
                <p>All notifications</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-green"><i class="fa-solid fa-circle-check"></i></div>
              <div>
                <h3>Active Notifications</h3><strong>{{ $active_count }}</strong>
                <p>Currently active</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-red"><i class="fa-solid fa-circle-xmark"></i></div>
              <div>
                <h3>Inactive Notifications</h3><strong>{{ $inactive_count }}</strong>
                <p>Currently inactive</p>
              </div>
            </div>
          </div>
          <div class="col-xl-3 col-md-6 custom-col">
            <div class="s-card stat-card">
              <div class="stat-icon soft-orange"><i class="fa-solid fa-calendar-plus"></i></div>
              <div>
                <h3>New This Month</h3><strong>{{ $new_this_month_count }}</strong>
                <p>Added this month</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      
      <section class="s-card table-card">
        <div class="table-head">
          <h3>All Notifications</h3>
          <div class="filters">
            @php
              $selectedNotificationType = collect($notification_type_list ?? [])->firstWhere('id', $notification_type_id ?? null);
            @endphp
            <form method="get" action="{{route('notification')}}" id="notificationFilterForm" class="filters-form" style="display: inline-flex; align-items: center; gap: 10px;">
              @if(request('search') !== null && request('search') !== '')
                <input type="hidden" name="search" value="{{ request('search') }}">
              @endif
              @if(request('per_page') !== null && request('per_page') !== '')
                <input type="hidden" name="per_page" value="{{ request('per_page') }}">
              @endif
              <input type="hidden" name="notification_type_id" id="filter_notification_type_id" value="{{ $notification_type_id ?? '' }}">
              <div class="filter-dropdown" data-dropdown>
                <button type="button" class="select"><span class="filter-text">{{ $selectedNotificationType ? $selectedNotificationType->name : 'Notification Type' }}</span> <i
                    class="fa-solid fa-chevron-down chev"></i></button>
                <ul class="filter-menu">
                  <li class="{{ empty($notification_type_id) ? 'active' : '' }}" onclick="filterByNotificationType('')">All Types</li>
                  @foreach(($notification_type_list ?? []) as $nt)
                    <li class="{{ (string)($notification_type_id ?? '') === (string)$nt->id ? 'active' : '' }}" onclick="filterByNotificationType('{{ $nt->id }}')">{{ $nt->name }}</li>
                  @endforeach
                </ul>
              </div>
              @include('partials.status_filter', ['formId' => 'notificationFilterForm'])
            </form>
            <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
          </div>
        </div>
        @include('partials.pagination_toolbar', ['placeholder' => 'Search ...'])
        <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th><input type="checkbox"></th>
                  <th>Notification Type</th>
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
                          <td>{{$row->notification_type_name}}</td>
                          <td>{{$row->name}}</td>
                          <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                          <td>
                            <a href="{{route('notification.change',['id'=>$row->id])}}" title="Click to change status" style="text-decoration: none;" onclick="return confirm('Do you realy want to change status?');">
                              @if($row->status == 1)
                                <span class="status active-s"><span>&#9679;</span> Active</span>
                              @else
                                <span class="status inactive-s"><span>&#9679;</span> Inactive</span>
                              @endif
                            </a>
                          </td>
                          <td>
                            <div class="actions">
                              @if(isUserPermitted('work-sector-list', 'edit'))
                                <a href="{{route('notification.edit',['id'=>$row->id])}}" class="act edit"><i class="fa-solid fa-pen"></i></a>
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
                <p class="app-modal-subtitle">Upload a CSV file to import notifications</p>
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

        function filterByNotificationType(notificationTypeId) {
            document.getElementById('filter_notification_type_id').value = notificationTypeId;
            document.getElementById('notificationFilterForm').submit();
        }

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
