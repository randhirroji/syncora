@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit R&D</h2>
          <p>Edit and update r&d details for your organization.</p>
          <div class="breadcrumb">Dashboard / R&D Center / R&D / Edit</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('rnd.update')}}" method="post" onsubmit="return formValidation();">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Edit R&D</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="project_type">Type <span class="req">*</span></label>
                        <input type="hidden" name="project_type" id="project_type" value="{{$details->project_type}}">
                        <div class="form-input" id="project_type_div" onclick="clickRndType('project_type');">
                          @if(isset($details->project_type) && $details->project_type)
                            {{$details->project_type}}
                          @else
                            Select Type
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-6" id="project_id_div" style="display:@if($details->project_type == 'Project') block @else none @endif;">
                      <div class="form-field">
                        <label for="project_id">Project <span class="req">*</span></label>
                        <input type="hidden" name="project_id" id="project_id" value="{{$details->project_id}}">
                        <div class="form-input" id="project_id_btn_div" onclick="clickProject('project_id');">
                          @if(isset($details->project_name) && $details->project_name)
                            {{$details->project_name}}
                          @else
                            Select Project
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-6" id="product_id_div" style="display:@if($details->project_type == 'Product') block @else none @endif;">
                      <div class="form-field">
                        <label for="product_id">Product <span class="req">*</span></label>
                        <input type="hidden" name="product_id" id="product_id" value="{{$details->product_id}}">
                        <div class="form-input" id="product_id_btn_div" onclick="clickProduct('product_id');">
                          @if(isset($details->product_name) && $details->product_name)
                            {{$details->product_name}}
                          @else
                            Select Product
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="title">Title <span class="req">*</span></label>
                        <input class="form-input" id="title" name="title" type="text" placeholder="" value="{{$details->title}}" />
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="description">Description</label>
                        <input class="form-input" id="description" name="description" type="text" placeholder="" value="{{$details->description}}" />
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="keyword">Keyword <span class="req">*</span></label>
                        @php $keywords = explode(',', $details->keyword); @endphp
                        <div id="keyword_inputs">
                          @foreach($keywords as $kw)
                            @if($kw)
                              <input type="hidden" name="keyword[]" value="{{$kw}}">
                            @endif
                          @endforeach
                        </div>
                        <div class="form-input" id="keyword_div" onclick="clickKeyword('keyword');">
                          @if(isset($details->keyword_names) && $details->keyword_names)
                            {{$details->keyword_names}}
                          @else
                            Select Keywords
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label>Status</label>
                        <div class="status-radio-group">
                          <label class="status-radio-item form-input @if($details->status == 1) active @endif" for="status_active">
                            <input type="radio" id="status_active" name="status" value="1" @if($details->status == 1) checked @endif>
                            <span class="status-radio-circle green"></span>
                            <span class="status-radio-label">Active</span>
                          </label>
                          <label class="status-radio-item form-input @if($details->status == 0) active @endif" for="status_inactive">
                            <input type="radio" id="status_inactive" name="status" value="0" @if($details->status == 0) checked @endif>
                            <span class="status-radio-circle red"></span>
                            <span class="status-radio-label">Inactive</span>
                          </label>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>

          <div class="company-profile-footer">
            <div class="s-card security-notice">
              <i class="fa-solid fa-shield-halved"></i> Your information is secure and encrypted.
            </div>
            <div class="company-actions">
              <button type="submit" class="btn btn-primary">Submit <i class="fa-solid fa-arrow-right"></i></button>
            </div>
          </div>

          <div class="mb-5">&nbsp;</div>
        </form>
    </section>

    <!-- RND Type Modal -->
    <div class="modal fade" id="rndTypeModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-flask"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Type</h4>
                <p class="app-modal-subtitle">Choose R&D category type</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search type..." name="rtSearch" id="rtSearch">
            </div>

            <input type="hidden" name="rnd_type_target" id="rnd_type_target" value="">

            <div class="app-modal-list">
              <label class="app-modal-item rt-item">
                <span class="app-modal-item-name">Project</span>
                <input type="radio" name="rnd_type_radio" id="rt_project" value="Project" @if($details->project_type == 'Project') checked @endif>
              </label>
              <label class="app-modal-item rt-item">
                <span class="app-modal-item-name">Product</span>
                <input type="radio" name="rnd_type_radio" id="rt_product" value="Product" @if($details->project_type == 'Product') checked @endif>
              </label>
              <label class="app-modal-item rt-item">
                <span class="app-modal-item-name">Other</span>
                <input type="radio" name="rnd_type_radio" id="rt_other" value="Other" @if($details->project_type == 'Other') checked @endif>
              </label>
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectRndType();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Project Modal -->
    <div class="modal fade" id="projectModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-diagram-project"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Project</h4>
                <p class="app-modal-subtitle">Choose a project from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search project..." name="projectSearch" id="projectSearch">
            </div>

            <input type="hidden" name="project_target" id="project_target" value="">

            <div class="app-modal-list">
              @foreach($project_list as $value)
                <label class="app-modal-item project-item">
                  <span class="app-modal-item-name">{{$value->project_name}}</span>
                  <input type="radio" name="project_radio" id="p_{{$value->id}}" value="{{$value->id}}" @if($details->project_id == $value->id) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectProject();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Product Modal -->
    <div class="modal fade" id="productModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-box"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Product</h4>
                <p class="app-modal-subtitle">Choose a product from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search product..." name="productSearch" id="productSearch">
            </div>

            <input type="hidden" name="product_target" id="product_target" value="">

            <div class="app-modal-list">
              @foreach($product_list as $value)
                <label class="app-modal-item product-item">
                  <span class="app-modal-item-name">{{$value->product_name}}</span>
                  <input type="radio" name="product_radio" id="prod_{{$value->id}}" value="{{$value->id}}" @if($details->product_id == $value->id) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectProduct();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Keyword Modal -->
    <div class="modal fade" id="keywordModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-tags"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Keywords</h4>
                <p class="app-modal-subtitle">Choose keywords from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search keyword..." name="kwSearch" id="kwSearch">
            </div>

            <div class="app-modal-list">
              @foreach($rnd_keyword_list as $value)
                <label class="app-modal-item kw-item d-flex justify-content-between align-items-center">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="checkbox" class="form-check-input kw-chk" value="{{$value->id}}" data-name="{{$value->name}}" @if(in_array($value->id, $keywords)) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectKeyword();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
    <script type="text/javascript">
        var project_list = <?php echo json_encode($project_list);?>;
        var product_list = <?php echo json_encode($product_list);?>;
        var rnd_keyword_list = <?php echo json_encode($rnd_keyword_list);?>;

        /* RND Type Modal JS */
        function selectRndType() {
            var target = document.getElementById('rnd_type_target').value;
            var selected = $('input[name="rnd_type_radio"]:checked');
            var val = selected.val();

            if(val){
              document.getElementById(target+'_div').innerHTML = val;
              document.getElementById(target).value = val;
              changeType();

              var modal = bootstrap.Modal.getInstance(document.getElementById('rndTypeModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select type');
            }
        }

        function clickRndType(index) {
            document.getElementById('rnd_type_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="rnd_type_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('rndTypeModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#rtSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.rt-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.rt-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Project Modal JS */
        function selectProject() {
            var target = document.getElementById('project_target').value;
            var selected = $('input[name="project_radio"]:checked');
            var val = selected.val();
            var details = project_list.find(item => item.id == val);

            if(details){
              document.getElementById(target+'_btn_div').innerHTML = details.project_name;
              document.getElementById(target).value = details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('projectModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select project');
            }
        }

        function clickProject(index) {
            document.getElementById('project_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="project_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('projectModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#projectSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.project-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.project-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Product Modal JS */
        function selectProduct() {
            var target = document.getElementById('product_target').value;
            var selected = $('input[name="product_radio"]:checked');
            var val = selected.val();
            var details = product_list.find(item => item.id == val);

            if(details){
              document.getElementById(target+'_btn_div').innerHTML = details.product_name;
              document.getElementById(target).value = details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('productModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select product');
            }
        }

        function clickProduct(index) {
            document.getElementById('product_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="product_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('productModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#productSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.product-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.product-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Keyword Modal JS */
        function selectKeyword() {
            var selectedNames = [];
            var inputsHtml = '';

            $('.kw-chk:checked').each(function() {
                var id = $(this).val();
                var name = $(this).data('name');
                selectedNames.push(name);
                inputsHtml += `<input type="hidden" name="keyword[]" value="${id}">`;
            });

            $('#keyword_inputs').html(inputsHtml);

            if(selectedNames.length > 0){
                $('#keyword_div').html(selectedNames.join(', '));
            }else{
                $('#keyword_div').html('Select Keywords');
            }

            var modal = bootstrap.Modal.getInstance(document.getElementById('keywordModal'));
            if(modal) modal.hide();
        }

        function clickKeyword(index) {
            let modalObj = new bootstrap.Modal(document.getElementById('keywordModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#kwSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.kw-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        function changeType(){
            var project_type = $('#project_type').val();
            if(project_type == "Project"){
                $('#project_id_div').show();
                $('#product_id_div').hide();
            }else if(project_type == "Product"){
                $('#product_id_div').show();
                $('#project_id_div').hide();
            }else{
                $('#project_id_div').hide();
                $('#product_id_div').hide();
            }
        }

        document.querySelectorAll('.status-radio-item input[type="radio"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.status-radio-item').forEach(function(item) {
                    item.classList.remove('active');
                });
                this.closest('.status-radio-item').classList.add('active');
            });
        });

        function formValidation() {
            isReturn = true;
            var project_type = document.getElementById('project_type').value;
            var title = document.getElementById('title').value;

            if(project_type){
                document.getElementById('project_type_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('project_type_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(project_type == "Project"){
                var project_id = document.getElementById('project_id').value;
                if(project_id){
                    document.getElementById('project_id_btn_div').classList.remove('dangerBoader');
                }else{
                    document.getElementById('project_id_btn_div').classList.add('dangerBoader');
                    isReturn = false;
                }
            }else if(project_type == "Product"){
                var product_id = document.getElementById('product_id').value;
                if(product_id){
                    document.getElementById('product_id_btn_div').classList.remove('dangerBoader');
                }else{
                    document.getElementById('product_id_btn_div').classList.add('dangerBoader');
                    isReturn = false;
                }
            }

            if(title){
                document.getElementById('title').classList.remove('dangerBoader');
            }else{
                document.getElementById('title').classList.add('dangerBoader');
                isReturn = false;
            }

            var kwCount = $('#keyword_inputs input').length;
            if(kwCount > 0){
                document.getElementById('keyword_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('keyword_div').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }
    </script>
@endsection