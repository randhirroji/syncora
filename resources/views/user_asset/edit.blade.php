@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Asset</h2>
          <p>Edit and update asset details for your organization.</p>
          <div class="breadcrumb">Dashboard / Assets / Asset / Edit</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('asset.update')}}" method="post" onsubmit="return formValidation();">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Edit Asset</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="asset_type_id">Asset Type <span class="req">*</span></label>
                        <input type="hidden" name="asset_type_id" id="asset_type_id" value="{{$details->asset_type_id}}">
                        <div class="form-input" id="asset_type_id_div" onclick="clickAssetType('asset_type_id');">
                          @if(isset($details->asset_type_name) && $details->asset_type_name)
                            {{$details->asset_type_name}}
                          @else
                            Select Asset Type
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="name">Brand <span class="req">*</span></label>
                        <input class="form-input" id="name" name="name" type="text" placeholder="" value="{{$details->name}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="type">ID / Serial No</label>
                        <input class="form-input" id="type" name="type" type="text" placeholder="" value="{{$details->type}}" />
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-field">
                        <label for="description">Asset Description</label>
                        <textarea class="form-input" id="description" name="description">{{$details->description}}</textarea>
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
                          <label class="status-radio-item form-input @if($details->status == 2) active @endif" for="status_revoke">
                            <input type="radio" id="status_revoke" name="status" value="2" @if($details->status == 2) checked @endif>
                            <span class="status-radio-circle red"></span>
                            <span class="status-radio-label">Revoke</span>
                          </label>
                          <label class="status-radio-item form-input @if($details->status == 3) active @endif" for="status_service">
                            <input type="radio" id="status_service" name="status" value="3" @if($details->status == 3) checked @endif>
                            <span class="status-radio-circle red"></span>
                            <span class="status-radio-label">Service</span>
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

    <!-- Asset Type Modal -->
    <div class="modal fade" id="assetTypeModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-boxes-stacked"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Asset Type</h4>
                <p class="app-modal-subtitle">Choose an asset type from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search asset type..." name="assetTypeSearch" id="assetTypeSearch">
            </div>

            <input type="hidden" name="asset_type_target" id="asset_type_target" value="">

            <div class="app-modal-list">
              @foreach($asset_type_list as $value)
                <label class="app-modal-item asset-type-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="asset_type_radio" id="at_{{$value->id}}" value="{{$value->id}}" @if($details->asset_type_id == $value->id) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectAssetType();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')

    <script type="text/javascript">
        var asset_types = <?php echo json_encode($asset_type_list);?>;

        /* Asset Type Modal JS */
        function selectAssetType() {
            var target = document.getElementById('asset_type_target').value;
            var selected = $('input[name="asset_type_radio"]:checked');
            var at_id = selected.val();
            var at_details = asset_types.find(item => item.id == at_id);

            if(at_details){
              document.getElementById(target+'_div').innerHTML = at_details.name;
              document.getElementById(target).value = at_details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('assetTypeModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select asset type');
            }
        }

        function clickAssetType(index) {
            document.getElementById('asset_type_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="asset_type_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('assetTypeModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#assetTypeSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.asset-type-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.asset-type-item', function () {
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
            var asset_type_id = document.getElementById('asset_type_id').value;
            var name = document.getElementById('name').value;

            if(asset_type_id){
                document.getElementById('asset_type_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('asset_type_id_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(name){
                document.getElementById('name').classList.remove('dangerBoader');
            }else{
                document.getElementById('name').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }
    </script>
@endsection