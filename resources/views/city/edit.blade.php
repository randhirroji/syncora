@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit City</h2>
          <p>Edit and update city details for your organization.</p>
          <div class="breadcrumb">Dashboard / CMS / City / Edit</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('city.update')}}" method="post" onsubmit="return formValidation();">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Edit City</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="country_id">Country <span class="req">*</span></label>
                        <input type="hidden" name="country_id" id="country_id" value="{{$details->country_id}}">
                        <div class="form-input" id="country_id_div" onclick="clickCountry('country_id');">
                          @if($details->country_name)
                            {{$details->country_name}}
                          @else  
                            Select Country
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="state_id">State <span class="req">*</span></label>
                        <input type="hidden" name="state_id" id="state_id" value="{{$details->state_id}}">
                        <div class="form-input" id="state_id_div" onclick="clickState('state_id');">
                          @if($details->state_name)
                            {{$details->state_name}}
                          @else  
                            Select State
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="name">Name <span class="req">*</span></label>
                        <input type="text" class="form-input" id="name" name="name" value="{{$details->name}}">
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
    <!-- Modal -->
    <div class="modal fade" id="countryModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-earth-americas"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Country</h4>
                <p class="app-modal-subtitle">Choose a country from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search country..." name="countrySearch" id="countrySearch">
            </div>

            <input type="hidden" name="country_type" id="country_type" value="">

            <div class="app-modal-list">
              @foreach($country_list as $value)
                <label class="app-modal-item country-item">
                  <img src="https://flagcdn.com/w40/{{strtolower($value->sortname)}}.png" class="app-modal-flag">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="country" id="country_{{$value->id}}" value="{{$value->id}}">
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectCountry();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="stateModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-map-location-dot"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select State</h4>
                <p class="app-modal-subtitle">Choose a state from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search state..." name="stateSearch" id="stateSearch">
            </div>

            <input type="hidden" name="state_type" id="state_type" value="">

            <div class="app-modal-list" id="state_list">
              @foreach($state_list as $value)
                <label class="app-modal-item state-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="state" id="state_{{$value->id}}" value="{{$value->id}}">
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectState();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
    <script type="text/javascript">
        var countries = <?php echo json_encode($country_list);?>;
        function selectCountry() {
            var country_type = document.getElementById('country_type').value;
            console.log(country_type);
            var selected = $('input[name="country"]:checked');
            var country = selected.val();
            var country_details = countries.find(item => item.id == country);

            console.log(country_details);
            if(country_details){
              document.getElementById(country_type+'_div').innerHTML = country_details.name;
              document.getElementById(country_type).value = country_details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('countryModal'));
              modal.hide();

              
            changeCountry();
            document.getElementById('state_id_div').innerHTML = "Select State";
            document.getElementById('state_id').value = "";
              
            }else{
              alert('Please select country');
            }
            
          }

          function clickCountry(index) {
            document.getElementById('country_type').value = index;
            modalGoal = new bootstrap.Modal(document.getElementById('countryModal'));
            modalGoal.show();
          }

          $('#countrySearch').on('keyup', function () {

              var value = $(this).val().toLowerCase();

              $('.country-item').each(function () {

                  var country = $(this).find('span').text().toLowerCase();

                  $(this).toggle(country.indexOf(value) > -1);

              });

          });

          document.querySelectorAll('.country-item').forEach(item => {
            item.addEventListener('click', function () {
              this.querySelector('input[type="radio"]').checked = true;
            });
          });
    </script>
    <script type="text/javascript">
        var states = <?php echo json_encode($state_list);?>;
        function selectState() {
            var state_type = document.getElementById('state_type').value;
            console.log(state_type);
            console.log(states);
            var selected = $('input[name="state"]:checked');
            var state = selected.val();
            console.log(state);
            var state_details = states.find(item => item.id == state);

            console.log(state_details);
            if(state_details){
              document.getElementById(state_type+'_div').innerHTML = state_details.name;
              document.getElementById(state_type).value = state_details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('stateModal'));
              modal.hide();
              
            }else{
              alert('Please select state');
            }
            
          }

          function clickState(index) {
            document.getElementById('state_type').value = index;
            modalGoal = new bootstrap.Modal(document.getElementById('stateModal'));
            modalGoal.show();
          }

          $('#stateSearch').on('keyup', function () {

              var value = $(this).val().toLowerCase();

              $('.state-item').each(function () {

                  var state = $(this).find('span').text().toLowerCase();

                  $(this).toggle(state.indexOf(value) > -1);

              });

          });

          document.querySelectorAll('.state-item').forEach(item => {
            item.addEventListener('click', function () {
              this.querySelector('input[type="radio"]').checked = true;
            });
          });
    </script>
    
    <script type="text/javascript">

        document.querySelectorAll('.status-radio-item input[type="radio"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.status-radio-item').forEach(function(item) {
                    item.classList.remove('active');
                });
                this.closest('.status-radio-item').classList.add('active');
            });
        });
        function changeCountry(){
            var data = {};
            data.country_id = document.getElementById('country_id').value;

            $.get("{{route('common.state')}}", data)
              .done(function( response ) {
                console.log(response);
                response = JSON.parse(response);
                states = response.result;
                
                var city_modal_body = ``;                
                var role_modal_body = `<option value="">Select State</option>`;
                response.result.forEach(function(val){
                  role_modal_body = role_modal_body + `<option value="`+val.id+`">
                    `+val.name+`
                  </option>`;
                  city_modal_body = city_modal_body+`<label class="app-modal-item state-item">
                        <span class="app-modal-item-name">`+val.name+`</span>
                        <input type="radio" name="state" id="state_`+val.id+`" value="`+val.id+`">
                      </label>`;
                });
                document.getElementById('state_id').innerHTML = role_modal_body;
                document.getElementById('state_list').innerHTML = city_modal_body;
              });
        }

        function formValidation(){
            var data = {};
            var successFlag = true;

            data.country_id = document.getElementById('country_id').value;
            if(data.country_id){
                document.getElementById('country_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('country_id_div').classList.add('dangerBoader');
                successFlag = false;
            }

            data.state_id = document.getElementById('state_id').value;
            if(data.state_id){
                document.getElementById('state_id_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('state_id_div').classList.add('dangerBoader');
                successFlag = false;
            }

            data.name = document.getElementById('name').value;
            if(data.name){
                document.getElementById('name').classList.remove('dangerBoader');
            }else{
                document.getElementById('name').classList.add('dangerBoader');
                successFlag = false;
            }

            console.log(data);

            return successFlag;
        }
    </script>

@endsection