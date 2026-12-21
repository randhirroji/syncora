@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Training</h2>
          <p>Edit and update training details for your organization.</p>
          <div class="breadcrumb">Dashboard / Learning Center / Training / Edit</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('training.update')}}" method="post" onsubmit="return formValidation();">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Edit Training</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="technology_id">Technology <span class="req">*</span></label>
                        <input type="hidden" name="technology_id" id="technology_id" value="{{$details->technology_id}}">
                        <div class="form-input" id="technology_id_div" onclick="clickTechnology('technology_id');">
                          @if(isset($details->technology_name) && $details->technology_name)
                            {{$details->technology_name}}
                          @else
                            Select Technology
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="title">Title <span class="req">*</span></label>
                        <input class="form-input" id="title" name="title" type="text" placeholder="" value="{{$details->title}}" />
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-field">
                        <label for="description">Description</label>
                        <textarea class="form-input" id="description" name="description">{{$details->description}}</textarea>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="text">Link </label>
                        <input type="text" class="form-input" id="text" name="text" value="{{$details->text}}">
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

    <!-- Technology Modal -->
    <div class="modal fade" id="technologyModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-microchip"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Technology</h4>
                <p class="app-modal-subtitle">Choose a technology from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search technology..." name="techSearch" id="techSearch">
            </div>

            <input type="hidden" name="tech_target" id="tech_target" value="">

            <div class="app-modal-list">
              @foreach($technology_list as $value)
                <label class="app-modal-item tech-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="tech_radio" id="tech_{{$value->id}}" value="{{$value->id}}" @if($details->technology_id == $value->id) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectTechnology();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
    <script type="text/javascript">
        var technology_list = <?php echo json_encode($technology_list);?>;

        /* Technology Modal JS */
        function selectTechnology() {
            var target = document.getElementById('tech_target').value;
            var selected = $('input[name="tech_radio"]:checked');
            var val = selected.val();
            var details = technology_list.find(item => item.id == val);

            if(details){
              document.getElementById(target+'_div').innerHTML = details.name;
              document.getElementById(target).value = details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('technologyModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select technology');
            }
        }

        function clickTechnology(index) {
            document.getElementById('tech_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="tech_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('technologyModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#techSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.tech-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.tech-item', function () {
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
            var technology_id = document.getElementById('technology_id').value;
            var title = document.getElementById('title').value;

            if(technology_id){
                document.getElementById('technology_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('technology_id_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(title){
                document.getElementById('title').classList.remove('dangerBoader');
            }else{
                document.getElementById('title').classList.add('dangerBoader');
                isReturn = false;
            }

            return isReturn;
        }
    </script>
@endsection