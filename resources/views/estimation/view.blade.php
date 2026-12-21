@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')

    <section class="page-header">
        <div>
            <h2>View Estimation</h2>
            <p>Manage estimation modules, features, and breakdown hours.</p>
            <div class="breadcrumb">Dashboard / Estimation / View</div>
        </div>
        <div class="page-actions">
            <a href="{{route('estimation.download',['id'=>$estimation_id])}}" class="btn btn-primary"><i class="fa-solid fa-download"></i> Download</a>
        </div>
    </section>

    <section class="s-card table-card mb-4">
        <div class="table-head">
            <h3>Estimation Module</h3>
            <div class="filters">
                <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
                <button type="button" class="btn btn-primary" onclick="openAddModel();"><i class="fa-solid fa-plus"></i> Add New Module</button>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox"></th>
                        <th>Title</th>
                        <th>Description</th>
                        <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($estimation_module)>0)
                        @foreach ($estimation_module as $key=>$row)
                            <tr>
                                <td><input type="checkbox"></td>
                                <td>{{$row->name}}</td>
                                <td>{!!$row->description!!}</td>
                                <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                                <td>
                                    <div class="actions">
                                        <a href="javascript:void(0);" onclick='openEditModel(<?php echo json_encode($row); ?>);' class="act edit" title="Edit Module"><i class="fa-solid fa-pen"></i></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--muted); padding: 24px;">No estimation modules found.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </section>

    <section class="s-card table-card mb-5">
        <div class="table-head">
            <h3>Estimation Feature</h3>
            <div class="filters">
                <a href="#" class="select"><i class="fa-solid fa-download"></i> Export</a>
                <button type="button" class="btn btn-primary" onclick="openAddModelFeature();"><i class="fa-solid fa-plus"></i> Add New Feature</button>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th><input type="checkbox"></th>
                        <th>Name</th>
                        <th data-type="date" data-format="YYYY/MM/DD">Created Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($estimation_feature)>0)
                        @foreach ($estimation_feature as $key=>$row)
                            <tr>
                                <td><input type="checkbox"></td>
                                <td>{{$row->name}}</td>
                                <td>{{date('Y/m/d', strtotime($row->created_at))}}</td>
                                <td>
                                    <div class="actions">
                                        <a href="javascript:void(0);" onclick='openEditModelFeature(<?php echo json_encode($row); ?>);' class="act edit" title="Edit Feature"><i class="fa-solid fa-pen"></i></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--muted); padding: 24px;">No estimation features found.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </section>


    <div class="modal fade" id="openModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-cubes"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="module-modal-title">Add Module</h4>
                <p class="app-modal-subtitle" id="module-modal-subtitle">Create a new estimation module entry</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('estimation.module.save')}}" enctype="multipart/form-data" onsubmit="return formValidation();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="estimation_id" id="estimation_id" value="{{$estimation_id}}">
                <input type="hidden" name="id" id="id" value="">
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="title">Title <span class="req">*</span></label>
                  <input class="form-input" id="title" type="text" name="title" placeholder="Enter module title" />
                </div>
                <div class="form-field">
                  <label for="description">Description</label>
                  <textarea class="form-input" id="description" name="description"></textarea>
                </div>
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Module
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade" id="openFeatureModal" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-sliders"></i>
              </div>
              <div>
                <h4 class="app-modal-title" id="feature-modal-title">Add Feature</h4>
                <p class="app-modal-subtitle" id="feature-modal-subtitle">Create a new estimation feature entry</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <form method="post" action="{{route('estimation.feature.save')}}" enctype="multipart/form-data" onsubmit="return formValidationFeature();">
            @csrf
            <div class="app-modal-body">
                <input type="hidden" name="estimation_id" id="feature_estimation_id" value="{{$estimation_id}}">
                <input type="hidden" name="estimation_feature_id" id="estimation_feature_id" value="">
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="estimation_module_id">Module <span class="req">*</span></label>
                  <select class="form-input" id="estimation_module_id" name="estimation_module_id">
                      <option value="">Select</option>
                      @foreach($estimation_module as $value)
                        <option value="{{$value->id}}">{{$value->name}}</option>
                      @endforeach
                  </select>
                </div>
                <div class="form-field" style="margin-bottom: 16px;">
                  <label for="name">Name <span class="req">*</span></label>
                  <input class="form-input" id="name" type="text" name="name" placeholder="Enter feature name" />
                </div>
                @foreach($estimation_type as $value)
                    <div class="form-field" style="margin-bottom: 16px;">
                      <label for="estimation_type_{{$value->id}}">{{$value->name}} (Hours) </label>
                      <input class="form-input estimation-hour-input" id="estimation_type_{{$value->id}}" type="text" name="estimation_type[{{$value->id}}]" placeholder="Enter hours" />
                    </div>
                @endforeach
            </div>
            <div class="app-modal-footer">
              <button type="button" class="btn-outline" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="login-submit">
                <i class="fa-solid fa-check"></i> Save Feature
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

            document.getElementById('module-modal-title').textContent = "Add Module";
            document.getElementById('module-modal-subtitle').textContent = "Create a new estimation module entry";

            document.getElementById('id').value = ""
            document.getElementById('title').value = "";
            document.getElementById('description').innerHTML = "";
            if (description && typeof description.setData === 'function') {
                description.setData("");
            }

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();
        }

        function openEditModel(data){
            document.getElementById('title').classList.remove('dangerBoader');

            document.getElementById('module-modal-title').textContent = "Edit Module";
            document.getElementById('module-modal-subtitle').textContent = "Update existing estimation module details";

            document.getElementById('id').value = data.id;
            document.getElementById('title').value = data.name;
            document.getElementById('description').innerHTML = data.description ?? "";
            if (description && typeof description.setData === 'function') {
                description.setData(data.description ?? "");
            }

            let modal = new bootstrap.Modal(document.getElementById('openModal'));
            modal.show();

        }
        
        function formValidationFeature(){
            isReturn = true;
            var name = document.getElementById('name').value;
            var estimation_module_id = document.getElementById('estimation_module_id').value;

            if(name){
                document.getElementById('name').classList.remove('dangerBoader');
            }else{
                document.getElementById('name').classList.add('dangerBoader');
                isReturn = false;
            }
            if(estimation_module_id){
                document.getElementById('estimation_module_id').classList.remove('dangerBoader');
            }else{
                document.getElementById('estimation_module_id').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }

        function openAddModelFeature(){
            document.getElementById('name').classList.remove('dangerBoader');
            document.getElementById('estimation_module_id').classList.remove('dangerBoader');

            document.getElementById('feature-modal-title').textContent = "Add Feature";
            document.getElementById('feature-modal-subtitle').textContent = "Create a new estimation feature entry";

            document.getElementById('estimation_feature_id').value = ""
            document.getElementById('estimation_module_id').value = ""
            document.getElementById('name').value = "";
            document.querySelectorAll('.estimation-hour-input').forEach(function(input) {
                input.value = "";
            });

            let modal = new bootstrap.Modal(document.getElementById('openFeatureModal'));
            modal.show();
        }

        function openEditModelFeature(data){
            document.getElementById('name').classList.remove('dangerBoader');
            document.getElementById('estimation_module_id').classList.remove('dangerBoader');

            document.getElementById('feature-modal-title').textContent = "Edit Feature";
            document.getElementById('feature-modal-subtitle').textContent = "Update existing estimation feature details";

            document.getElementById('estimation_feature_id').value = data.id;
            document.getElementById('estimation_module_id').value = data.estimation_module_id;
            document.getElementById('name').value = data.name;

            document.querySelectorAll('.estimation-hour-input').forEach(function(input) {
                input.value = "";
            });
            if (Array.isArray(data.hours)) {
                data.hours.forEach((val)=>{
                    var el = document.getElementById('estimation_type_'+val.estimation_type_id);
                    if (el) el.value = val.hours;
                });
            }

            let modal = new bootstrap.Modal(document.getElementById('openFeatureModal'));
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

    </script>
@endsection