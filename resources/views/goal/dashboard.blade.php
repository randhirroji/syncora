@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')

    <section class="page-header">
        <div>
            <h2>Performance Dashboard</h2>
            <p>Here's what's happening with your goals today.</p>
            <div class="breadcrumb">Dashboard / Goal Management</div>
        </div>
        <div class="page-actions">
            <!-- <button class="btn"><i class="fa-solid fa-filter"></i> Filter</button>
            <a href="#" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add</a> -->
        </div>
    </section>

    <section class="project-stat">
        <div class="row g-4">
            <div class="col-xl-3 col-md-6 custom-col">
                <div class="s-card stat-card">
                    <div class="stat-icon soft-purple"><i class="fa-solid fa-bullseye"></i></div>
                    <div>
                        <h3>Total Goals</h3><strong id="stat-goals">{{$goal_count}}</strong>
                        <p>Active Goals</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 custom-col">
                <div class="s-card stat-card">
                    <div class="stat-icon soft-blue"><i class="fa-solid fa-list-check"></i></div>
                    <div>
                        <h3>Sub Goals</h3><strong id="stat-sub-goals">{{ $sub_goal_count }}</strong>
                        <p>Across All Goals</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 custom-col">
                <div class="s-card stat-card">
                    <div class="stat-icon soft-green"><i class="fa-solid fa-check-circle"></i></div>
                    <div>
                        <h3>Tasks</h3><strong id="stat-tasks">{{ $task_count }}</strong>
                        <p>Total Tasks</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 custom-col">
                <div class="s-card stat-card">
                    <div class="stat-icon soft-orange"><i class="fa-solid fa-clock"></i></div>
                    <div>
                        <h3>Pending Tasks</h3><strong id="stat-pending">{{ $pending_task_count }}</strong>
                        <p>Needs Attention</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="goal-dashboard-content">
        <div class="row g-4">

            <!-- GOALS COLUMN -->
            <div class="col-xl-4 custom-col">
                <div class="s-card goal-panel">
                    <div class="section-title">
                        <span>Goals</span>
                        <a href="javascript:void(0);" class="view-link" id="add_goal_link" onclick="openDashboardGoalModal(); return false;">+ Add Goal</a>
                    </div>
                    <div class="goal-list-scroll" id="goal_list_id">
                        @foreach($goal_list as $key => $value)
                        <div class="goal-item @if($key==0) active @endif"
                             id="goal_id_{{$value->id}}"
                             onclick="clickGoal({{$value->id}})">
                            <div class="goal-item-header">
                                <div class="goal-item-title">
                                    <span class="goal-icon" style="background:#efe7ff;color:var(--primary);">
                                        <i class="fa-solid fa-flag"></i>
                                    </span>
                                    <div>
                                        <strong>{{$value->name}}</strong>
                                        @if($value->is_completed)
                                            <span class="goal-status-badge completed">Completed</span>
                                        @else
                                            <span class="goal-status-badge in-progress">In Progress</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="goal-progress-section">
                                <div class="goal-progress-bar">
                                    <div class="bar"><span style="width:{{ $value->is_completed ? 100 : 0 }}%;background:var(--primary)"></span></div>
                                    <b>{{ $value->is_completed ? 100 : 0 }}%</b>
                                </div>
                                <div class="goal-meta">
                                    <div class="goal-meta-item"><span class="goal-sub-count-{{$value->id}}">{{ $value->sub_goal_count ?? 0 }}</span> Sub Goals</div>
                                    <div class="goal-meta-item"><span class="goal-task-count-{{$value->id}}">{{ $value->task_count ?? 0 }}</span> Tasks</div>
                                    <div class="goal-meta-item"><span class="goal-completed-count-{{$value->id}}">{{ $value->completed_count ?? 0 }}</span> Completed</div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- SUB GOALS COLUMN -->
            <div class="col-xl-4 custom-col">
                <div class="s-card goal-panel">
                    <div class="section-title">
                        <span>Sub Goals</span>
                        <a href="javascript:void(0);" class="view-link" id="add_sub_goal_link" onclick="openDashboardSubGoalModal(); return false;">+ Add Sub Goal</a>
                    </div>
                    <div class="goal-list-scroll" id="sub_goal_list_id">
                        @foreach($sub_goal_list as $key => $value)
                        <div class="goal-item @if($key==0) active @endif"
                             id="sub_goal_id_{{$value->id}}"
                             onclick="clickSubGoal({{$value->id}})">
                            <div class="goal-item-header">
                                <div class="goal-item-title">
                                    <span class="goal-icon" style="background:#e6f4ff;color:var(--blue);">
                                        <i class="fa-solid fa-bookmark"></i>
                                    </span>
                                    <div>
                                        <strong>{{$value->name}}</strong>
                                        @if($value->is_completed)
                                            <span class="goal-status-badge completed">Completed</span>
                                        @else
                                            <span class="goal-status-badge in-progress">In Progress</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="goal-progress-section">
                                <div class="goal-progress-bar">
                                    <div class="bar"><span style="width:{{ $value->is_completed ? 100 : 0 }}%;background:var(--blue)"></span></div>
                                    <b>{{ $value->is_completed ? 100 : 0 }}%</b>
                                </div>
                                <div class="goal-meta">
                                    <div class="goal-meta-item"><span class="sub-goal-task-count-{{$value->id}}">{{ $value->task_count ?? 0 }}</span> Tasks</div>
                                    <div class="goal-meta-item"><span class="sub-goal-completed-count-{{$value->id}}">{{ $value->completed_count ?? 0 }}</span> Completed</div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- TASKS COLUMN -->
            <div class="col-xl-4 custom-col">
                <div class="s-card goal-panel">
                    <div class="section-title">
                        <span>Tasks</span>
                        <a href="javascript:void(0);" class="view-link" id="add_task_link" onclick="openDashboardTaskModal(); return false;">+ Add Task</a>
                    </div>
                    <div class="goal-list-scroll" id="task_list_id">
                        @foreach($task_list as $value)
                        <div class="goal-item task-item">
                            <div class="goal-item-header">
                                <div class="goal-item-title">
                                    <span class="goal-icon" style="background:#e4faec;color:var(--green);">
                                        <i class="fa-solid fa-check"></i>
                                    </span>
                                    <div>
                                        <strong>{{$value->task ?? $value->name}}</strong>
                                        @if($value->is_completed)
                                            <span class="goal-status-badge completed">Completed</span>
                                        @else
                                            <span class="goal-status-badge pending">Pending</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Add Goal Modal -->
    <div class="modal fade" id="addGoalModal" tabindex="-1" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-bullseye"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Add New Goal</h4>
                <p class="app-modal-subtitle">Create a new goal entry</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form onsubmit="return saveDashboardGoal();">
            <div class="app-modal-body">
              <div class="form-field">
                <label for="dash_goal_financial_year_id">Financial Year</label>
                <select class="form-input" id="dash_goal_financial_year_id" name="financial_year_id">
                  <option value="">Select Financial Year</option>
                  @foreach(($financial_year_list ?? []) as $fy)
                    <option value="{{ $fy->id }}" @if($fy->is_default == 1 || $loop->first) selected @endif>{{ $fy->title }}</option>
                  @endforeach
                </select>
              </div>
              <div class="form-field mt-3">
                <label for="dash_goal_name">Goal Name <span class="req">*</span></label>
                <input class="form-input" id="dash_goal_name" type="text" name="name" placeholder="Enter goal name" />
              </div>
              <div class="form-field mt-3">
                <label for="dash_goal_description">Description</label>
                <input class="form-input" id="dash_goal_description" type="text" name="description" placeholder="Enter description" />
              </div>
              <div class="form-field mt-3">
                <label for="dash_goal_start_date">Start Date <span class="req">*</span></label>
                <div class="date-input-wrapper">
                  <i class="fa-regular fa-calendar"></i>
                  <input class="form-input dashboard-datepicker" id="dash_goal_start_date" type="text" name="start_date" placeholder="YYYY-MM-DD" />
                </div>
              </div>
              <div class="form-field mt-3">
                <label for="dash_goal_end_date">End Date <span class="req">*</span></label>
                <div class="date-input-wrapper">
                  <i class="fa-regular fa-calendar"></i>
                  <input class="form-input dashboard-datepicker" id="dash_goal_end_date" type="text" name="end_date" placeholder="YYYY-MM-DD" />
                </div>
              </div>
              <div class="app-modal-error" id="dash_goal_modal_error"></div>
            </div>
            <div class="app-modal-footer login-location-actions">
              <button type="button" class="login-error-btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Goal
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Add Sub Goal Modal -->
    <div class="modal fade" id="addSubGoalModal" tabindex="-1" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-list-check"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Add New Sub Goal</h4>
                <p class="app-modal-subtitle" id="dash_sub_goal_parent_label">Create a new sub goal entry</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form onsubmit="return saveDashboardSubGoal();">
            <div class="app-modal-body">
              <div class="form-field">
                <label for="dash_sub_goal_name">Sub Goal Name <span class="req">*</span></label>
                <input class="form-input" id="dash_sub_goal_name" type="text" name="name" placeholder="Enter sub goal name" />
              </div>
              <div class="form-field mt-3">
                <label for="dash_sub_goal_description">Description</label>
                <input class="form-input" id="dash_sub_goal_description" type="text" name="description" placeholder="Enter description" />
              </div>
              <div class="form-field mt-3">
                <label for="dash_sub_goal_start_date">Start Date <span class="req">*</span></label>
                <div class="date-input-wrapper">
                  <i class="fa-regular fa-calendar"></i>
                  <input class="form-input dashboard-datepicker" id="dash_sub_goal_start_date" type="text" name="start_date" placeholder="YYYY-MM-DD" />
                </div>
              </div>
              <div class="form-field mt-3">
                <label for="dash_sub_goal_end_date">End Date <span class="req">*</span></label>
                <div class="date-input-wrapper">
                  <i class="fa-regular fa-calendar"></i>
                  <input class="form-input dashboard-datepicker" id="dash_sub_goal_end_date" type="text" name="end_date" placeholder="YYYY-MM-DD" />
                </div>
              </div>
              <div class="app-modal-error" id="dash_sub_goal_modal_error"></div>
            </div>
            <div class="app-modal-footer login-location-actions">
              <button type="button" class="login-error-btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Sub Goal
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Add Task Modal -->
    <div class="modal fade" id="addTaskModal" tabindex="-1" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-check"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Add New Task</h4>
                <p class="app-modal-subtitle" id="dash_task_parent_label">Create a new task entry</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form onsubmit="return saveDashboardTask();">
            <div class="app-modal-body">
              <div class="form-field">
                <label for="dash_task_name">Task Name <span class="req">*</span></label>
                <input class="form-input" id="dash_task_name" type="text" name="task" placeholder="Enter task name" />
              </div>
              <div class="form-field mt-3">
                <label for="dash_task_description">Description</label>
                <input class="form-input" id="dash_task_description" type="text" name="description" placeholder="Enter description" />
              </div>
              <div class="form-field mt-3">
                <label for="dash_task_start_date">Start Date <span class="req">*</span></label>
                <div class="date-input-wrapper">
                  <i class="fa-regular fa-calendar"></i>
                  <input class="form-input dashboard-datepicker" id="dash_task_start_date" type="text" name="start_date" placeholder="YYYY-MM-DD" />
                </div>
              </div>
              <div class="form-field mt-3">
                <label for="dash_task_end_date">End Date <span class="req">*</span></label>
                <div class="date-input-wrapper">
                  <i class="fa-regular fa-calendar"></i>
                  <input class="form-input dashboard-datepicker" id="dash_task_end_date" type="text" name="end_date" placeholder="YYYY-MM-DD" />
                </div>
              </div>
              <div class="app-modal-error" id="dash_task_modal_error"></div>
            </div>
            <div class="app-modal-footer login-location-actions">
              <button type="button" class="login-error-btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Task
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
    <script type="text/javascript">
        var activeGoalId = {{ count($goal_list) > 0 ? $goal_list[0]->id : 'null' }};
        var activeSubGoalId = {{ count($sub_goal_list) > 0 ? $sub_goal_list[0]->id : 'null' }};

        $('.dashboard-datepicker').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });

        function escapeHtml(text) {
            return $('<div/>').text(text == null ? '' : String(text)).html();
        }

        function setActive(container, id){
            document.querySelectorAll(container + ' .goal-item')
                .forEach(el => el.classList.remove('active'));

            var target = document.getElementById(id);
            if (target) {
                target.classList.add('active');
            }
        }

        function updateDashboardStats(counts) {
            if (!counts) return;
            if (counts.goal_count !== undefined) $('#stat-goals').text(counts.goal_count);
            if (counts.sub_goal_count !== undefined) $('#stat-sub-goals').text(counts.sub_goal_count);
            if (counts.task_count !== undefined) $('#stat-tasks').text(counts.task_count);
            if (counts.pending_task_count !== undefined) $('#stat-pending').text(counts.pending_task_count);
        }

        function renderGoalsList(goalList, selectedGoalId) {
            let goalHTML = '';
            (goalList || []).forEach(val => {
                let isActive = String(val.id) === String(selectedGoalId) ? 'active' : '';
                let progress = val.is_completed ? 100 : 0;
                goalHTML += `
                <div class="goal-item ${isActive}" id="goal_id_${val.id}" onclick="clickGoal(${val.id})">
                    <div class="goal-item-header">
                        <div class="goal-item-title">
                            <span class="goal-icon" style="background:#efe7ff;color:var(--primary);">
                                <i class="fa-solid fa-flag"></i>
                            </span>
                            <div>
                                <strong>${escapeHtml(val.name)}</strong>
                                ${val.is_completed ? '<span class="goal-status-badge completed">Completed</span>' : '<span class="goal-status-badge in-progress">In Progress</span>'}
                            </div>
                        </div>
                    </div>
                    <div class="goal-progress-section">
                        <div class="goal-progress-bar">
                            <div class="bar"><span style="width:${progress}%;background:var(--primary)"></span></div>
                            <b>${progress}%</b>
                        </div>
                        <div class="goal-meta">
                            <div class="goal-meta-item"><span class="goal-sub-count-${val.id}">${val.sub_goal_count || 0}</span> Sub Goals</div>
                            <div class="goal-meta-item"><span class="goal-task-count-${val.id}">${val.task_count || 0}</span> Tasks</div>
                            <div class="goal-meta-item"><span class="goal-completed-count-${val.id}">${val.completed_count || 0}</span> Completed</div>
                        </div>
                    </div>
                </div>`;
            });
            document.getElementById('goal_list_id').innerHTML = goalHTML;
        }

        function renderSubGoalsList(subGoalList, selectedSubGoalId) {
            let subHTML = '';
            (subGoalList || []).forEach((val, idx) => {
                let isActive = (selectedSubGoalId != null ? String(val.id) === String(selectedSubGoalId) : idx === 0) ? 'active' : '';
                let progress = val.is_completed ? 100 : 0;
                subHTML += `
                <div class="goal-item ${isActive}" id="sub_goal_id_${val.id}" onclick="clickSubGoal(${val.id})">
                    <div class="goal-item-header">
                        <div class="goal-item-title">
                            <span class="goal-icon" style="background:#e6f4ff;color:var(--blue);">
                                <i class="fa-solid fa-bookmark"></i>
                            </span>
                            <div>
                                <strong>${escapeHtml(val.name)}</strong>
                                ${val.is_completed ? '<span class="goal-status-badge completed">Completed</span>' : '<span class="goal-status-badge in-progress">In Progress</span>'}
                            </div>
                        </div>
                    </div>
                    <div class="goal-progress-section">
                        <div class="goal-progress-bar">
                            <div class="bar"><span style="width:${progress}%;background:var(--blue)"></span></div>
                            <b>${progress}%</b>
                        </div>
                        <div class="goal-meta">
                            <div class="goal-meta-item"><span class="sub-goal-task-count-${val.id}">${val.task_count || 0}</span> Tasks</div>
                            <div class="goal-meta-item"><span class="sub-goal-completed-count-${val.id}">${val.completed_count || 0}</span> Completed</div>
                        </div>
                    </div>
                </div>`;
            });
            document.getElementById('sub_goal_list_id').innerHTML = subHTML;
        }

        function renderTasksList(taskList) {
            let taskHTML = '';
            (taskList || []).forEach(val => {
                taskHTML += `
                <div class="goal-item task-item">
                    <div class="goal-item-header">
                        <div class="goal-item-title">
                            <span class="goal-icon" style="background:#e4faec;color:var(--green);">
                                <i class="fa-solid fa-check"></i>
                            </span>
                            <div>
                                <strong>${escapeHtml(val.task || val.name)}</strong>
                                ${val.is_completed ? '<span class="goal-status-badge completed">Completed</span>' : '<span class="goal-status-badge pending">Pending</span>'}
                            </div>
                        </div>
                    </div>
                </div>`;
            });
            document.getElementById('task_list_id').innerHTML = taskHTML;
        }

        function validateRequiredFields(fieldIds) {
            let valid = true;
            fieldIds.forEach(function (id) {
                var el = document.getElementById(id);
                if (!el) return;
                if ((el.value || '').trim() !== '') {
                    el.classList.remove('dangerBoader');
                } else {
                    el.classList.add('dangerBoader');
                    valid = false;
                }
            });
            return valid;
        }

        function openDashboardGoalModal() {
            $('#dash_goal_modal_error').html('');
            ['dash_goal_name', 'dash_goal_description', 'dash_goal_start_date', 'dash_goal_end_date'].forEach(function (id) {
                var el = document.getElementById(id);
                if (el) {
                    el.value = '';
                    el.classList.remove('dangerBoader');
                }
            });
            bootstrap.Modal.getOrCreateInstance(document.getElementById('addGoalModal')).show();
        }

        function saveDashboardGoal() {
            $('#dash_goal_modal_error').html('');
            if (!validateRequiredFields(['dash_goal_name', 'dash_goal_start_date', 'dash_goal_end_date'])) {
                return false;
            }

            $.post("{{route('goal.dashboard.goal_add')}}", {
                _token: "{{ csrf_token() }}",
                financial_year_id: document.getElementById('dash_goal_financial_year_id').value,
                name: document.getElementById('dash_goal_name').value,
                description: document.getElementById('dash_goal_description').value,
                start_date: document.getElementById('dash_goal_start_date').value,
                end_date: document.getElementById('dash_goal_end_date').value
            }).done(function (response) {
                var res = typeof response === 'string' ? JSON.parse(response) : response;
                if (res.status == 200) {
                    activeGoalId = res.latest_data ? res.latest_data.id : null;
                    activeSubGoalId = null;
                    renderGoalsList(res.goal_list, activeGoalId);
                    renderSubGoalsList(res.sub_goal_list || [], null);
                    renderTasksList(res.task_list || []);
                    updateDashboardStats(res.counts);
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('addGoalModal')).hide();
                } else {
                    $('#dash_goal_modal_error').text(res.message || 'Unable to add goal.');
                }
            });
            return false;
        }

        function openDashboardSubGoalModal() {
            if (!activeGoalId) {
                alert('Please select or add a goal first.');
                return;
            }
            $('#dash_sub_goal_modal_error').html('');
            var goalName = $('#goal_id_' + activeGoalId + ' .goal-item-title strong').text();
            $('#dash_sub_goal_parent_label').text(goalName ? ('Goal: ' + goalName) : 'Create a new sub goal entry');
            ['dash_sub_goal_name', 'dash_sub_goal_description', 'dash_sub_goal_start_date', 'dash_sub_goal_end_date'].forEach(function (id) {
                var el = document.getElementById(id);
                if (el) {
                    el.value = '';
                    el.classList.remove('dangerBoader');
                }
            });
            bootstrap.Modal.getOrCreateInstance(document.getElementById('addSubGoalModal')).show();
        }

        function saveDashboardSubGoal() {
            $('#dash_sub_goal_modal_error').html('');
            if (!validateRequiredFields(['dash_sub_goal_name', 'dash_sub_goal_start_date', 'dash_sub_goal_end_date'])) {
                return false;
            }

            $.post("{{route('goal.dashboard.sub_goal_add')}}", {
                _token: "{{ csrf_token() }}",
                goal_id: activeGoalId,
                name: document.getElementById('dash_sub_goal_name').value,
                description: document.getElementById('dash_sub_goal_description').value,
                start_date: document.getElementById('dash_sub_goal_start_date').value,
                end_date: document.getElementById('dash_sub_goal_end_date').value
            }).done(function (response) {
                var res = typeof response === 'string' ? JSON.parse(response) : response;
                if (res.status == 200) {
                    activeSubGoalId = res.latest_data ? res.latest_data.id : null;
                    renderSubGoalsList(res.sub_goal_list || [], activeSubGoalId);
                    renderTasksList(res.task_list || []);
                    if (res.goal_stats) {
                        $('.goal-sub-count-' + res.goal_stats.id).text(res.goal_stats.sub_goal_count || 0);
                    }
                    updateDashboardStats(res.counts);
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('addSubGoalModal')).hide();
                } else {
                    $('#dash_sub_goal_modal_error').text(res.message || 'Unable to add sub goal.');
                }
            });
            return false;
        }

        function openDashboardTaskModal() {
            if (!activeSubGoalId) {
                alert('Please select or add a sub goal first.');
                return;
            }
            $('#dash_task_modal_error').html('');
            var subGoalName = $('#sub_goal_id_' + activeSubGoalId + ' .goal-item-title strong').text();
            $('#dash_task_parent_label').text(subGoalName ? ('Sub Goal: ' + subGoalName) : 'Create a new task entry');
            ['dash_task_name', 'dash_task_description', 'dash_task_start_date', 'dash_task_end_date'].forEach(function (id) {
                var el = document.getElementById(id);
                if (el) {
                    el.value = '';
                    el.classList.remove('dangerBoader');
                }
            });
            bootstrap.Modal.getOrCreateInstance(document.getElementById('addTaskModal')).show();
        }

        function saveDashboardTask() {
            $('#dash_task_modal_error').html('');
            if (!validateRequiredFields(['dash_task_name', 'dash_task_start_date', 'dash_task_end_date'])) {
                return false;
            }

            $.post("{{route('goal.dashboard.task_add')}}", {
                _token: "{{ csrf_token() }}",
                sub_goal_id: activeSubGoalId,
                task: document.getElementById('dash_task_name').value,
                description: document.getElementById('dash_task_description').value,
                start_date: document.getElementById('dash_task_start_date').value,
                end_date: document.getElementById('dash_task_end_date').value
            }).done(function (response) {
                var res = typeof response === 'string' ? JSON.parse(response) : response;
                if (res.status == 200) {
                    renderTasksList(res.task_list || []);
                    if (res.sub_goal_stats) {
                        $('.sub-goal-task-count-' + res.sub_goal_stats.id).text(res.sub_goal_stats.task_count || 0);
                    }
                    if (res.goal_stats) {
                        $('.goal-task-count-' + res.goal_stats.id).text(res.goal_stats.task_count || 0);
                    }
                    updateDashboardStats(res.counts);
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('addTaskModal')).hide();
                } else {
                    $('#dash_task_modal_error').text(res.message || 'Unable to add task.');
                }
            });
            return false;
        }

        function clickGoal(goal_id){
            activeGoalId = goal_id;
            setActive('#goal_list_id', 'goal_id_' + goal_id);

            $.get("{{route('goal.sub_goal')}}", {goal_id})
            .done(function(res){
                res = typeof res === 'string' ? JSON.parse(res) : res;
                activeSubGoalId = (res.sub_goal_list && res.sub_goal_list.length > 0) ? res.sub_goal_list[0].id : null;
                renderSubGoalsList(res.sub_goal_list || [], activeSubGoalId);
                renderTasksList(res.task_list || []);
            });
        }

        function clickSubGoal(sub_goal_id){
            activeSubGoalId = sub_goal_id;
            setActive('#sub_goal_list_id', 'sub_goal_id_' + sub_goal_id);

            $.get("{{route('goal.task')}}", {sub_goal_id})
            .done(function(res){
                res = typeof res === 'string' ? JSON.parse(res) : res;
                renderTasksList(res.task_list || []);
            });
        }

    </script>
@endsection
