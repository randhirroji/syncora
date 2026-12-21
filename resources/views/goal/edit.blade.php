@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Goals Management</h2>
          <p>Create and manage organizational goals.</p>
          <div class="breadcrumb">Dashboard / Goals / Edit Goal</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('goal.update')}}" method="post" enctype="multipart/form-data" onsubmit="return formValidation();">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Goal Details</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="financial_year_id">Financial Year <span class="req">*</span></label>
                        <input type="hidden" name="financial_year_id" id="financial_year_id" value="{{$details->financial_year_id}}">
                        <div class="form-input" id="financial_year_id_div" onclick="clickFinancialYear('financial_year_id');">
                          @if(isset($details->financial_year_title) && $details->financial_year_title)
                            {{$details->financial_year_title}}
                          @else  
                            Select Financial Year
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="name">Name <span class="req">*</span></label>
                        <input class="form-input" id="name" name="name" type="text" placeholder="" value="{{$details->name}}" />
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-field">
                        <label for="description">Description</label>
                        <textarea class="form-input" rows="4" id="description" name="description">{{$details->description}}</textarea>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="start_date">Start Date <span class="req">*</span></label>
                        <div class="date-input-wrapper">
                          <i class="fa-regular fa-calendar"></i>
                          <input class="form-input" id="start_date" name="start_date" type="text" placeholder="" value="{{$details->start_date}}" />
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="end_date">End Date <span class="req">*</span></label>
                        <div class="date-input-wrapper">
                          <i class="fa-regular fa-calendar"></i>
                          <input class="form-input" id="end_date" name="end_date" type="text" placeholder="" value="{{$details->end_date}}" />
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

    <!-- Financial Year Modal -->
    <div class="modal fade" id="financialYearModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-calendar-days"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Financial Year</h4>
                <p class="app-modal-subtitle">Choose a financial year from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search financial year..." name="financialYearSearch" id="financialYearSearch">
            </div>

            <input type="hidden" name="financial_year_type" id="financial_year_type" value="">

            <div class="app-modal-list">
              @foreach($financial_year_list as $value)
                <label class="app-modal-item financial-year-item">
                  <span class="app-modal-item-name">{{$value->title}}</span>
                  <input type="radio" name="financial_year_radio" id="fy_{{$value->id}}" value="{{$value->id}}" @if($value->id == $details->financial_year_id) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectFinancialYear();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
    <script type="text/javascript">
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
            var financial_year_id = document.getElementById('financial_year_id').value;
            var name = document.getElementById('name').value;
            var start_date = document.getElementById('start_date').value;
            var end_date = document.getElementById('end_date').value;

            if(financial_year_id){
                document.getElementById('financial_year_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('financial_year_id_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(name){
                document.getElementById('name').classList.remove('dangerBoader');
            }else{
                document.getElementById('name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(start_date){
                document.getElementById('start_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('start_date').classList.add('dangerBoader');
                isReturn = false;
            }

            if(end_date){
                document.getElementById('end_date').classList.remove('dangerBoader');
            }else{
                document.getElementById('end_date').classList.add('dangerBoader');
                isReturn = false;
            }
            return isReturn;
        }
    </script>
    <script type="text/javascript">
        var financial_years = <?php echo json_encode($financial_year_list);?>;

        function selectFinancialYear() {
            var fy_type = document.getElementById('financial_year_type').value;
            var selected = $('input[name="financial_year_radio"]:checked');
            var fy = selected.val();
            var fy_details = financial_years.find(item => item.id == fy);

            if(fy_details){
              document.getElementById(fy_type+'_div').innerHTML = fy_details.title;
              document.getElementById(fy_type).value = fy_details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('financialYearModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select financial year');
            }
        }

        function clickFinancialYear(index) {
            document.getElementById('financial_year_type').value = index;
            let modalObj = new bootstrap.Modal(document.getElementById('financialYearModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#financialYearSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.financial-year-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.financial-year-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        $('#start_date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });
        $('#end_date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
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
    </script>
@endsection