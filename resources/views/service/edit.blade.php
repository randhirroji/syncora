@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Service</h2>
          <p>Edit and update service details in your catalog.</p>
          <div class="breadcrumb">Dashboard / Services / Edit Service</div>
        </div>
    </section>

    <section class="company-profile-content">
        <form action="{{route('service.update')}}" method="post" enctype="multipart/form-data" onsubmit="return formValidation();">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Service Details</h3>
                <div class="form-grid">
                  <div class="row g-4">

                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="name">Name <span class="req">*</span></label>
                        <input type="text" class="form-input" id="name" name="name" value="{{$details->name}}">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="service_type_id">Type <span class="req">*</span></label>
                        <input type="hidden" name="service_type_id" id="service_type_id" value="{{$details->service_type_id}}">
                        <div class="form-input" id="service_type_id_div" onclick="clickServiceType('service_type_id');">
                          @if(isset($details->service_type_name) && $details->service_type_name)
                            {{$details->service_type_name}}
                          @else
                            Select Service Type
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-field">
                        <label for="description">Description</label>
                        <textarea class="form-input" id="description" name="description" rows="4">{{$details->description}}</textarea>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Status</h3>
                <div class="form-grid">
                  <div class="row g-4">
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

    <!-- Service Type Modal -->
    <div class="modal fade" id="serviceTypeModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-concierge-bell"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Service Type</h4>
                <p class="app-modal-subtitle">Choose a service type from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search service type..." name="serviceTypeSearch" id="serviceTypeSearch">
            </div>

            <input type="hidden" name="service_type_target" id="service_type_target" value="">

            <div class="app-modal-list">
              @foreach($service_type_list as $value)
                <label class="app-modal-item service-type-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="service_type_radio" id="st_{{$value->id}}" value="{{$value->id}}" @if($details->service_type_id == $value->id) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectServiceType();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
    <script type="text/javascript">
        var service_types = <?php echo json_encode($service_type_list);?>;

        /* Service Type Modal JS */
        function selectServiceType() {
            var target = document.getElementById('service_type_target').value;
            var selected = $('input[name="service_type_radio"]:checked');
            var st_id = selected.val();
            var st_details = service_types.find(item => item.id == st_id);

            if(st_details){
              document.getElementById(target+'_div').innerHTML = st_details.name;
              document.getElementById(target).value = st_details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('serviceTypeModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select service type');
            }
        }

        function clickServiceType(index) {
            document.getElementById('service_type_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="service_type_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('serviceTypeModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#serviceTypeSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.service-type-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.service-type-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        document.querySelectorAll('.status-radio-item input[type="radio"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.status-radio-item').forEach(function(item) {
                    item.classList.remove('active');
                });
                this.closest('.status-radio-item').classList.add('active');
            });
        });

        var description = "";
        ClassicEditor
            .create(document.querySelector('#description'))
            .then( editor => {
                description = editor;
            } )
            .catch(error => {
                console.error(error);
            });

        function formValidation() {
            isReturn = true;
            var name = document.getElementById('name').value;
            var service_type_id = document.getElementById('service_type_id').value;

            if(name){
                document.getElementById('name').classList.remove('dangerBoader');
            }else{
                document.getElementById('name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(service_type_id){
                document.getElementById('service_type_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('service_type_id_div').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }
    </script>
@endsection
