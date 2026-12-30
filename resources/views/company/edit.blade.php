@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Company</h2>
          <p>Edit and update company details for your organization.</p>
          <div class="breadcrumb">Dashboard / Company / Company / Edit</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('companies.update')}}" method="post" onsubmit="return formValidation();" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Edit Company</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="name">Company Name <span class="req">*</span></label>
                        <input class="form-input" id="name" type="text" name="name" placeholder=""  value="{{$details->name}}" />
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="valid_till">Valid Till <span class="req">*</span></label>
                        <input class="form-input" id="valid_till" type="text" name="valid_till" placeholder=""  value="{{$details->valid_till}}" />
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="email">Company Email <span class="req">*</span></label>
                        <input class="form-input" id="email" type="text" name="email" placeholder=""  value="{{$details->email}}" />
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <div class="form-field">
                        <label for="alt_email">Alternative Email</label>
                        <input class="form-input" id="alt_email" type="text" name="alt_email" placeholder=""  value="{{$details->alt_email}}" />
                      </div>
                    </div>
                    
                    <div class="col-md-3">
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
                    <div class="col-sm-3">
                      <div class="form-field">
                        <label for="contact">Contact Number <span class="req">*</span></label>
                        <input class="form-input" id="contact" type="text" name="contact" placeholder=""  value="{{$details->contact}}" maxlength="15" />
                        <small style="font-size: 12px;color: red;" id="contact_error"></small>
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-field">
                        <label for="alt_country_id">Country </label>
                        <input type="hidden" name="alt_country_id" id="alt_country_id" value="{{$details->alt_country_id}}">
                        <div class="form-input" id="country_id_div" onclick="clickCountry('alt_country_id');">
                          @if($details->alt_country_name)
                            {{$details->alt_country_name}}
                          @else  
                            Select Country
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-3">
                      <div class="form-field">
                        <label for="alt_contact">Alternative Contact Number</label>
                        <input class="form-input" id="alt_contact" type="text" name="alt_contact" placeholder=""  value="{{$details->alt_contact}}" maxlength="15" />
                        <small style="font-size: 12px;color: red;" id="alt_contact_error"></small>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-field">
                        <label for="person_title">Contact Person Title <span class="req">*</span></label>
                        <input type="hidden" name="person_title" id="person_title" value="{{$details->person_title}}">
                        <div class="form-input" id="person_title_div" onclick="clickTitle('person_title');">
                          @if($details->person_title)
                            {{$details->person_title}}
                          @else  
                            Select
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-3">
                      <div class="form-field">
                        <label for="person_first_name">Contact Person First Name <span class="req">*</span></label>
                        <input class="form-input" id="person_first_name" type="text" name="person_first_name" placeholder=""  value="{{$details->person_first_name}}" />
                      </div>
                    </div>
                    <div class="col-sm-3">
                      <div class="form-field">
                        <label for="person_middle_name">Contact Person Middle Name</label>
                        <input class="form-input" id="person_middle_name" type="text" name="person_middle_name" placeholder=""  value="{{$details->person_middle_name}}" />
                      </div>
                    </div>
                    <div class="col-sm-3">
                      <div class="form-field">
                        <label for="person_last_name">Contact Person Last Name <span class="req">*</span></label>
                        <input class="form-input" id="person_last_name" type="text" name="person_last_name" placeholder=""  value="{{$details->person_last_name}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="person_role">Contact Person Role </label>
                        <input type="hidden" name="person_role" id="person_role" value="{{$details->person_role}}">
                        <div class="form-input" id="person_role_div" onclick="clickContactPersonRole('person_role');">
                          @if($details->person_role_name)
                            {{$details->person_role_name}}
                          @else  
                            Select
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="logo">Comapny Icon</label>
                        <div class="row">
                          <div class="col-sm-8">
                            <input class="form-input" id="logo" type="file" name="logo" accept=".jpg,.jpeg,.png,.gif,.bmp,image/jpeg,image/png,image/gif,image/bmp" />
                            <small class="text-muted d-block mt-1">Allowed formats: JPG, PNG, GIF, BMP</small>
                            <small id="logoError" class="text-danger d-none mt-1"></small>
                          </div>
                          <div class="col-sm-4">
                            @if($details->logo)
                              <img src="{{asset('').'uploads/company/'.$details->logo}}" style="width: 70px;">
                            @endif
                          </div>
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
    <div class="modal fade" id="titleModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-earth-americas"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select</h4>
                <p class="app-modal-subtitle">Choose from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search title..." name="titleSearch" id="titleSearch">
            </div>

            <input type="hidden" name="title_type" id="title_type" value="">

            <div class="app-modal-list">
              @foreach($title_list as $value)
                <label class="app-modal-item title-item">
                  <span class="app-modal-item-name">{{$value['name']}}</span>
                  <input type="radio" name="title" id="title_{{$value['id']}}" value="{{$value['id']}}">
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectTitle();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>
    <div class="modal fade" id="company_roleModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-earth-americas"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select</h4>
                <p class="app-modal-subtitle">Choose from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search role..." name="person_roleSearch" id="person_roleSearch">
            </div>

            <input type="hidden" name="person_role_type" id="person_role_type" value="">

            <div class="app-modal-list">
              @foreach($company_role_list as $value)
                <label class="app-modal-item person_role-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="person_role" id="person_role_{{$value->id}}" value="{{$value->id}}">
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectContactPersonRole();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>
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

@endsection


@section('js_after')
    
    <script type="text/javascript">
        var company_role_list = <?php echo json_encode($company_role_list);?>;
        function selectContactPersonRole() {
            var person_role_type = document.getElementById('person_role_type').value;
            console.log(person_role);
            var selected = $('input[name="person_role"]:checked');
            var person_role = selected.val();
            console.log(person_role);
            var company_role_details = company_role_list.find(item => item.id == person_role);

            console.log(company_role_details);
            if(company_role_details){
                console.log(person_role_type+'_div');
              document.getElementById(person_role_type+'_div').innerHTML = company_role_details.name;
              document.getElementById(person_role_type).value = company_role_details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('company_roleModal'));
              modal.hide();
              
            }else{
              alert('Please select role');
            }
            
          }

          function clickContactPersonRole(index) {
            document.getElementById('person_role_type').value = index;
            modalGoal = new bootstrap.Modal(document.getElementById('company_roleModal'));
            modalGoal.show();
          }

          $('#person_roleSearch').on('keyup', function () {

              var value = $(this).val().toLowerCase();

              $('.person_role-item').each(function () {

                  var person_role = $(this).find('span').text().toLowerCase();

                  $(this).toggle(person_role.indexOf(value) > -1);

              });

          });

          document.querySelectorAll('.person_role-item').forEach(item => {
            item.addEventListener('click', function () {
              this.querySelector('input[type="radio"]').checked = true;
            });
          });
    </script>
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
        var titles = <?php echo json_encode($title_list);?>;
        function selectTitle() {
            var title_type = document.getElementById('title_type').value;
            console.log(title_type);
            var selected = $('input[name="title"]:checked');
            var country = selected.val();
            var country_details = titles.find(item => item.id == country);

            console.log(country_details);
            if(country_details){
              document.getElementById(title_type+'_div').innerHTML = country_details.name;
              document.getElementById(title_type).value = country_details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('titleModal'));
              modal.hide();
              
            }else{
              alert('Please select title');
            }
            
          }

          function clickTitle(index) {
            document.getElementById('title_type').value = index;
            modalGoal = new bootstrap.Modal(document.getElementById('titleModal'));
            modalGoal.show();
          }

          $('#titleSearch').on('keyup', function () {

              var value = $(this).val().toLowerCase();

              $('.title-item').each(function () {

                  var title = $(this).find('span').text().toLowerCase();

                  $(this).toggle(title.indexOf(value) > -1);

              });

          });

          document.querySelectorAll('.title-item').forEach(item => {
            item.addEventListener('click', function () {
              this.querySelector('input[type="radio"]').checked = true;
            });
          });
    </script>
    
    <script type="text/javascript">

        var phoneLengths = {};
        var countries = <?php echo json_encode($country_list);?>;

        fetch('{{ url("public/admin/js/phoneLengths.json") }}')
            .then(response => response.json())
            .then(data => {
                phoneLengths = data;
            })
            .catch(err => console.error(err));

        function validatePhone(country_id, phone,contact_error) {

            // Remove spaces, dashes, etc.
            phone = phone.replace(/\D/g, '');

            if (!phoneLengths[country_id]) {
                document.getElementById(contact_error).innerHTML = "Country validation not available.";
                return false;
            }

            // Get allowed lengths
            var allowedLengths = phoneLengths[country_id];
            console.log(allowedLengths);
            console.log(allowedLengths.includes(phone.length));
            if (!allowedLengths.includes(phone.length)) {
                // document.getElementById(contact_error).innerHTML = `Phone number must contain ${allowedLengths.join(' or ')} digits.`;
                document.getElementById(contact_error).innerHTML = `Invalid contact number.`;
                return false;
            }

            return true;
        }

        document.querySelectorAll('.status-radio-item input[type="radio"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.status-radio-item').forEach(function(item) {
                    item.classList.remove('active');
                });
                this.closest('.status-radio-item').classList.add('active');
            });
        });

        document.getElementById('contact').addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        document.getElementById('alt_contact').addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        function formValidation() {
            document.getElementById("contact_error").innerHTML = "";
            document.getElementById("alt_contact_error").innerHTML = "";
            isReturn = true;
            var name = document.getElementById('name').value;
            var valid_till = document.getElementById('valid_till').value;
            var person_title = document.getElementById('person_title').value;
            var person_first_name = document.getElementById('person_first_name').value;
            var person_last_name = document.getElementById('person_last_name').value;
            var email = document.getElementById('email').value;
            var country_id = document.getElementById('country_id').value;
            var alt_country_id = document.getElementById('alt_country_id').value;
            var contact = document.getElementById('contact').value;
            var alt_contact = document.getElementById('alt_contact').value;

            console.log(country_id);

            if(name){
                document.getElementById('name').classList.remove('dangerBoader');
            }else{
                document.getElementById('name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(valid_till){
                document.getElementById('valid_till').classList.remove('dangerBoader');
            }else{
                document.getElementById('valid_till').classList.add('dangerBoader');
                isReturn = false;
            }

            if(person_title){
                document.getElementById('person_title_div').classList.remove('dangerBoader');
            }else{
                document.getElementById('person_title_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(person_first_name){
                document.getElementById('person_first_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('person_first_name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(person_last_name){
                document.getElementById('person_last_name').classList.remove('dangerBoader');
            }else{
                document.getElementById('person_last_name').classList.add('dangerBoader');
                isReturn = false;
            }

            if(email){
                document.getElementById('email').classList.remove('dangerBoader');
            }else{
                document.getElementById('email').classList.add('dangerBoader');
                isReturn = false;
            }

            if (country_id) {
                document.getElementById('country_id_div').classList.remove('dangerBoader');
            } else {
                document.getElementById('country_id_div').classList.add('dangerBoader');
                isReturn = false;
            }

            if(contact){
                var country_details = countries.find(item => item.id == country_id);
                var contact_flag = false;
                if(country_details){
                    contact_flag = validatePhone(country_details.sortname,contact,'contact_error');
                }
                if (contact_flag) {
                    document.getElementById('contact').classList.remove('dangerBoader');
                }else{
                    document.getElementById('contact').classList.add('dangerBoader');
                    isReturn = false;
                }
            }else{
                document.getElementById('contact').classList.add('dangerBoader');
                isReturn = false;
            }


            if(alt_contact){
                var country_details = countries.find(item => item.id == alt_country_id);
                var contact_flag = false;
                if(country_details){
                    contact_flag = validatePhone(country_details.sortname,alt_contact,'alt_contact_error');
                }
                if (contact_flag) {
                    document.getElementById('alt_contact').classList.remove('dangerBoader');
                }else{
                    document.getElementById('alt_contact').classList.add('dangerBoader');
                    isReturn = false;
                }
            }
            
            if (!validateCompanyIconFile(true, false)) {
                isReturn = false;
            }

            return isReturn;
        }
        $('#valid_till').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd",
            startDate: '0d'
        });
    </script>
    @include('partials.company_icon_validation', ['iconRequired' => false])

@endsection