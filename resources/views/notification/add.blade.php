@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Add Notification</h2>
          <p>Create and configure new notification rules for your organization.</p>
          <div class="breadcrumb">Dashboard / Notification / Add Notification</div>
        </div>
    </section>

    <section class="company-profile-content">
        <form action="{{route('notification.save')}}" method="post" onsubmit="return formValidation();">
            @csrf
            <input type="hidden" name="id" value="">
            <div class="row g-4">
                <div class="col-xl-12">
                    <div class="s-card form-card">
                        <h3>Notification Details</h3>
                        <div class="form-grid">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="notification_type_id">Notification Type <span class="req">*</span></label>
                                        <input type="hidden" name="notification_type_id" id="notification_type_id" value="">
                                        <div class="form-input" id="notification_type_id_div" onclick="clickNotificationType('notification_type_id');">
                                          Select Notification Type
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="name">Name <span class="req">*</span></label>
                                        <input type="text" class="form-input" id="name" name="name" value="" placeholder="Enter notification name">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-field">
                                        <label for="description">Description</label>
                                        <textarea class="form-input" id="description" name="description" rows="4" placeholder="Enter description"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="cron_type">Cron Type <span class="req">*</span></label>
                                        <input type="hidden" name="cron_type" id="cron_type" value="">
                                        <div class="form-input" id="cron_type_div" onclick="clickCronType('cron_type');">
                                          Select Cron Type
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-field">
                                        <label for="cron_data">Cron Data</label>
                                        <input type="text" class="form-input" id="cron_data" name="cron_data" value="" placeholder="Enter cron data">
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
                                            <label class="status-radio-item form-input active" for="status_active">
                                                <input type="radio" id="status_active" name="status" value="1" checked>
                                                <span class="status-radio-circle green"></span>
                                                <span class="status-radio-label">Active</span>
                                            </label>
                                            <label class="status-radio-item form-input" for="status_inactive">
                                                <input type="radio" id="status_inactive" name="status" value="0">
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

    <!-- Notification Type Modal -->
    <div class="modal fade" id="notificationTypeModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-bell"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Notification Type</h4>
                <p class="app-modal-subtitle">Choose a notification type from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search type..." name="ntSearch" id="ntSearch">
            </div>

            <input type="hidden" name="nt_target" id="nt_target" value="">

            <div class="app-modal-list">
              @foreach($notification_type as $value)
                <label class="app-modal-item nt-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="nt_radio" id="nt_{{$value->id}}" value="{{$value->id}}">
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectNotificationType();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Cron Type Modal -->
    <div class="modal fade" id="cronTypeModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-repeat"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Cron Type</h4>
                <p class="app-modal-subtitle">Choose cron frequency type</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search cron type..." name="ctSearch" id="ctSearch">
            </div>

            <input type="hidden" name="ct_target" id="ct_target" value="">

            <div class="app-modal-list">
              <label class="app-modal-item ct-item">
                <span class="app-modal-item-name">Daily</span>
                <input type="radio" name="ct_radio" id="ct_1" value="1" data-label="Daily">
              </label>
              <label class="app-modal-item ct-item">
                <span class="app-modal-item-name">Weekly</span>
                <input type="radio" name="ct_radio" id="ct_2" value="2" data-label="Weekly">
              </label>
              <label class="app-modal-item ct-item">
                <span class="app-modal-item-name">Monthly</span>
                <input type="radio" name="ct_radio" id="ct_3" value="3" data-label="Monthly">
              </label>
              <label class="app-modal-item ct-item">
                <span class="app-modal-item-name">Yearly</span>
                <input type="radio" name="ct_radio" id="ct_4" value="4" data-label="Yearly">
              </label>
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectCronType();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
    <script type="text/javascript">
        var notification_type = <?php echo json_encode($notification_type);?>;

        /* Notification Type Modal JS */
        function selectNotificationType() {
            var target = document.getElementById('nt_target').value;
            var selected = $('input[name="nt_radio"]:checked');
            var val = selected.val();
            var details = notification_type.find(item => item.id == val);

            if(details){
              document.getElementById(target+'_div').innerHTML = details.name;
              document.getElementById(target).value = details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('notificationTypeModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select notification type');
            }
        }

        function clickNotificationType(index) {
            document.getElementById('nt_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="nt_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('notificationTypeModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#ntSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.nt-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.nt-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Cron Type Modal JS */
        function selectCronType() {
            var target = document.getElementById('ct_target').value;
            var selected = $('input[name="ct_radio"]:checked');
            var val = selected.val();
            var label = selected.data('label');

            if(val){
              document.getElementById(target+'_div').innerHTML = label;
              document.getElementById(target).value = val;

              var modal = bootstrap.Modal.getInstance(document.getElementById('cronTypeModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select cron type');
            }
        }

        function clickCronType(index) {
            document.getElementById('ct_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="ct_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('cronTypeModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#ctSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.ct-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.ct-item', function () {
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

        function formValidation() {
            isReturn = true;
            var notification_type_id = document.getElementById('notification_type_id').value;
            var name = document.getElementById('name').value;
            var cron_type = document.getElementById('cron_type').value;

            if(notification_type_id){
                document.getElementById('notification_type_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('notification_type_id_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(name){
                document.getElementById('name').classList.remove('dangerBoader');
            }else{
                document.getElementById('name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(cron_type){
                document.getElementById('cron_type_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('cron_type_div').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }
    </script>
@endsection
