@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')

    <section class="page-header">
        <div>
            <h2>View R&D</h2>
            <p>View research and development project details and logs.</p>
            <div class="breadcrumb">Dashboard / R&D / View R&D</div>
        </div>
    </section>

    <section class="company-profile-content">
        <div class="row g-4">
            <div class="col-xl-12">
                <div class="s-card form-card">
                    <h3>Project Information</h3>
                    <div class="form-grid">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="form-field">
                                    <label for="project_type">Type</label>
                                    <div class="form-input">
                                        {{$details->project_type}}
                                        &nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-field">
                                    <label for="title">Title</label>
                                    <div class="form-input">
                                        {{$details->title}}
                                        &nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-field">
                                    <label for="description">Description</label>
                                    <div class="form-input" style="height: auto; min-height: 42px;">
                                        {!!$details->description!!}
                                        &nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-field">
                                    <label for="keyword">Keywords</label>
                                    <div class="form-input" style="height: auto; min-height: 42px; flex-wrap: wrap; gap: 6px;">
                                        @foreach($rnd_keyword as $value)
                                            <span class="type-badge purple">{{$value->name}}</span>
                                        @endforeach
                                        @if(count($rnd_keyword) == 0)
                                            &nbsp;
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-12">
                <div class="s-card table-card">
                    <div class="table-head">
                        <h3>R&D Log</h3>
                        <div class="filters">
                            <!-- <button type="button" class="btn btn-primary" onclick="openAddModel();"><i class="fa-solid fa-plus"></i> Add New Log</button> -->
                        </div>
                    </div>
                    <div class="table-wrap">
                        <table id="datatablesSimple">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Link</th>
                                    <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($rnd_log)>0)
                                    @foreach ($rnd_log as $key=>$row)
                                        <tr>
                                            <td>
                                                <div class="user-cell">
                                                    <div>
                                                        <b>
                                                            @if(strtolower($row->user_title) != "other")
                                                                {{$row->user_title}}
                                                            @endif
                                                            {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                                                        </b>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{$row->title}}</td>
                                            <td>{!!$row->description!!}</td>
                                            <td>{{$row->link}}</td>
                                            <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                                            <td>
                                                <a href="javascript:void(0);" onclick='openEditModel(<?php echo json_encode($row); ?>);' class="btn btn-primary" style="height: 34px; padding: 0 12px; font-size: 12px;"><i class="fa-regular fa-pen-to-square"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-xl-12">
                <div class="s-card table-card">
                    <div class="table-head">
                        <h3>Training Users</h3>
                    </div>
                    <div class="table-wrap">
                        <table id="datatablesSimple1">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Status</th>
                                    <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($user_list)>0)
                                    @foreach ($user_list as $key=>$row)
                                        <tr>
                                            <td>
                                                <div class="user-cell">
                                                    <div>
                                                        <b>
                                                            @if(strtolower($row->title) != "other")
                                                                {{$row->title}}
                                                            @endif
                                                            {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                                                        </b>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if($row->is_completed == 1)
                                                    <span class="goal-status-badge completed">Completed</span>
                                                @else
                                                    <span class="goal-status-badge in-progress">Working</span>
                                                @endif
                                            </td>
                                            <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="company-profile-footer">
            <div class="s-card security-notice">
                <i class="fa-solid fa-shield-halved"></i> Your information is secure and encrypted.
            </div>
        </div>

        <div class="mb-5">&nbsp;</div>
    </section>


    <div class="modal fade" id="openModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content app-modal">
                <div class="app-modal-header">
                    <div class="app-modal-header-left">
                        <div class="app-modal-icon">
                            <i class="fa-solid fa-plus"></i>
                        </div>
                        <div>
                            <h4 class="app-modal-title">Add R&D Log</h4>
                            <p class="app-modal-subtitle">Create a new R&D log entry</p>
                        </div>
                    </div>
                    <button type="button" class="app-modal-close" data-bs-dismiss="modal">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <form method="post" action="{{route('rnd.log.save')}}" enctype="multipart/form-data" onsubmit="return formValidation();">
                    @csrf
                    <div class="app-modal-body">
                        <input type="hidden" name="rnd_id" id="rnd_id" value="{{$rnd_id}}">
                        <input type="hidden" name="id" id="id" value="">
                        <div class="form-field" style="margin-bottom: 16px;">
                            <label for="title">Title <span class="req">*</span></label>
                            <input class="form-input" id="title" type="text" name="title" placeholder="Enter title" />
                        </div>
                        <div class="form-field" style="margin-bottom: 16px;">
                            <label for="description">Description</label>
                            <textarea class="form-input" id="description" name="description" style="height: auto; min-height: 100px;"></textarea>
                        </div>
                        <div class="form-field">
                            <label for="link">Link</label>
                            <input class="form-input" id="link" type="text" name="link" placeholder="Enter link" />
                        </div>
                    </div>
                    <div class="app-modal-footer">
                        <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-primary"><i class="fa-solid fa-check"></i> Save</button>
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
            var title = document.getElementById('title').value;

            if(title){
                document.getElementById('title').classList.remove('dangerBoader');
            }else{
                document.getElementById('title').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }

        function openAddModel(){
            document.getElementById('title').classList.remove('dangerBoader');

            document.getElementById('id').value = ""
            document.getElementById('link').value = "";
            document.getElementById('title').value = "";
            document.getElementById('description').innerHTML = "";
            description.setData("");

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){
            document.getElementById('title').classList.remove('dangerBoader');

            document.getElementById('id').value = data.id;
            document.getElementById('link').value = data.link;
            document.getElementById('title').value = data.title;
            document.getElementById('description').innerHTML = data.description;
            description.setData(data.description);

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();

        }

        var description = "";
        ClassicEditor
                .create(document.querySelector('#description'))
                .then( editor => {
                    description = editor;
                } )
                .catch(error => {
                    console.error(error);
                });

        window.addEventListener('DOMContentLoaded', event => {
            // Simple-DataTables
            // https://github.com/fiduswriter/Simple-DataTables/wiki

            const datatablesSimple1 = document.getElementById('datatablesSimple1');
            if (datatablesSimple1) {
                new simpleDatatables.DataTable(datatablesSimple1);
            }
        });
    </script>
@endsection
