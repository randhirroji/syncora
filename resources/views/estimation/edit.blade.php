@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Estimation</h2>
          <p>Edit and update estimation details for your organization.</p>
          <div class="breadcrumb">Dashboard / Quotations / Estimation / Edit</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('estimation.update')}}" method="post" onsubmit="return formValidation();">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Edit Estimation</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="name">Name <span class="req">*</span></label>
                        <input type="text" class="form-input" id="name" name="name" value="{{$details->name}}">
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="testing">Testing <span class="req">*</span></label>
                        <input class="form-input" id="testing" name="testing" type="number" placeholder="" value="{{$details->testing}}" />
                      </div>
                    </div>
                    <div class="col-sm-12">
                      <div class="form-field">
                        <label for="description">Description</label>
                        <textarea class="form-input" id="description" name="description">{{$details->description}}</textarea>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="estimation_type">Estimation Type <span class="req">*</span></label>
                        @php $keywords = explode(',', $details->estimation_type); @endphp
                        <div id="estimation_type_inputs">
                          @foreach($keywords as $kw)
                            @if($kw)
                              <input type="hidden" name="estimation_type[]" value="{{$kw}}">
                            @endif
                          @endforeach
                        </div>
                        <div class="form-input" id="estimation_type_div" onclick="clickEstimationType('estimation_type');">
                          @if(isset($details->estimation_type_name) && $details->estimation_type_name)
                            {{$details->estimation_type_name}}
                          @else
                            Select Estimation Type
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

    <!-- Estimation Type Modal -->
    <div class="modal fade" id="estimationTypeModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-calculator"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Estimation Type</h4>
                <p class="app-modal-subtitle">Choose estimation types from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search type..." name="estTypeSearch" id="estTypeSearch">
            </div>

            <div class="app-modal-list">
              @foreach($estimation_type_list as $value)
                <label class="app-modal-item est-type-item d-flex justify-content-between align-items-center">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="checkbox" class="form-check-input et-chk" value="{{$value->id}}" data-name="{{$value->name}}" @if(in_array($value->id, $keywords)) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectEstimationType();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
    <script type="text/javascript">
        var estimation_type_list = <?php echo json_encode($estimation_type_list);?>;

        /* Estimation Type Modal JS */
        function selectEstimationType() {
            var selectedNames = [];
            var inputsHtml = '';

            $('.et-chk:checked').each(function() {
                var id = $(this).val();
                var name = $(this).data('name');
                selectedNames.push(name);
                inputsHtml += `<input type="hidden" name="estimation_type[]" value="${id}">`;
            });

            $('#estimation_type_inputs').html(inputsHtml);

            if(selectedNames.length > 0){
                $('#estimation_type_div').html(selectedNames.join(', '));
            }else{
                $('#estimation_type_div').html('Select Estimation Type');
            }

            var modal = bootstrap.Modal.getInstance(document.getElementById('estimationTypeModal'));
            if(modal) modal.hide();
        }

        function clickEstimationType(index) {
            let modalObj = new bootstrap.Modal(document.getElementById('estimationTypeModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#estTypeSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.est-type-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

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
            var name = document.getElementById('name').value;
            var testing = document.getElementById('testing').value;

            if(name){
                document.getElementById('name').classList.remove('dangerBoader');
            }else{
                document.getElementById('name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(testing){
                document.getElementById('testing').classList.remove('dangerBoader');
            }else{
                document.getElementById('testing').classList.add('dangerBoader');
                isReturn = false;
            }

            var etCount = $('#estimation_type_inputs input').length;
            if(etCount > 0){
                document.getElementById('estimation_type_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('estimation_type_div').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }
    </script>
@endsection