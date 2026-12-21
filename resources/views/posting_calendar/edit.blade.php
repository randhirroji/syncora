@extends('layouts.backend')


@section('css_after')
    <style type="text/css">
        
    </style>

@endsection

@section('content')
    <section class="page-header">
        <div>
          <h2>Edit Posting Calendar</h2>
          <p>Edit and update posting calendar details for your organization.</p>
          <div class="breadcrumb">Dashboard / Marketing / Posting Calendar / Edit</div>
        </div>
    </section>
        
    <section class="company-profile-content">
        <form action="{{route('posting_calendars.update')}}" method="post" enctype="multipart/form-data" onsubmit="return formValidation();">
          @csrf
          <input type="hidden" name="id" value="{{$details->id}}">
          <div class="row g-4">
            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Edit Posting Calendar</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="post_date">Posting Date <span class="req">*</span></label>
                        <input class="form-input" id="post_date" name="post_date" type="text" placeholder="" value="{{$details->post_date}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="post_day">Day <span class="req">*</span></label>
                        <input class="form-input" id="post_day" name="post_day" type="text" placeholder="" value="{{$details->post_day}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="posting_calendar_type_id">Content Type <span class="req">*</span></label>
                        <input type="hidden" name="posting_calendar_type_id" id="posting_calendar_type_id" value="{{$details->posting_calendar_type_id}}">
                        <div class="form-input" id="posting_calendar_type_id_div" onclick="clickPostingCalendarType('posting_calendar_type_id');">
                          @if(isset($details->posting_calendar_type_name) && $details->posting_calendar_type_name)
                            {{$details->posting_calendar_type_name}}
                          @else
                            Select Type
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="content_category">Content Category / Pillar <span class="req">*</span></label>
                        <input class="form-input" id="content_category" name="content_category" type="text" placeholder="" value="{{$details->content_category}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="topic">Topic / Content Title <span class="req">*</span></label>
                        <input class="form-input" id="topic" name="topic" type="text" placeholder="" value="{{$details->topic}}" />
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-field">
                        <label for="post">Content / Caption <span class="req">*</span></label>
                        <textarea class="form-input" id="post" name="post">{{$details->post}}</textarea>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="creative_asset">Creative / Asset <span class="req">*</span></label>
                        <input class="form-input" id="creative_asset" name="creative_asset" type="text" placeholder="" value="{{$details->creative_asset}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="graphic_links">Creative / Asset Links <span class="req">*</span></label>
                        <input class="form-input" id="graphic_links" name="graphic_links" type="text" placeholder="" value="{{$details->graphic_links}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="cta">CTA <span class="req">*</span></label>
                        <input class="form-input" id="cta" name="cta" type="text" placeholder="" value="{{$details->cta}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="hashtags">Hashtags / Keywords <span class="req">*</span></label>
                        <input class="form-input" id="hashtags" name="hashtags" type="text" placeholder="" value="{{$details->hashtags}}" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="posting_time">Posting Time <span class="req">*</span></label>
                        <div class="time-input-wrapper">
                          <i class="fa-regular fa-clock" style="pointer-events: auto; cursor: pointer;" onclick="openTimePicker('posting_time')"></i>
                          <input class="form-input time-picker-input" id="posting_time" name="posting_time" type="time" placeholder="" value="{{$details->posting_time}}" />
                        </div>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-field">
                          <label for="users">Users </label>
                          <select class="form-input js-example-basic-multiple" name="users[]" multiple="multiple" style="width:100% !important;">
                              @foreach($user_list as $row)
                                <?php
                                    $sel_user_index = "";
                                    if(!empty($posting_calendar_user) && in_array($row->id, $posting_calendar_user)){
                                        $sel_user_index = "selected=selected";
                                    }
                                ?>
                                <option value="{{$row->id}}" {{$sel_user_index}}>
                                    @if(strtolower($row->title) != "other")
                                        {{$row->title}} 
                                    @endif
                                    {{$row->first_name}} {{$row->middle_name}} {{$row->last_name}}
                                </option>
                              @endforeach
                          </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="client_id">Client </label>
                        <input type="hidden" name="client_id" id="client_id" value="{{$details->client_id}}">
                        <div class="form-input" id="client_id_div" onclick="clickClient('client_id');">
                          @if(isset($details->client_name) && $details->client_name)
                            {{$details->client_name}}
                          @else
                            Select Client
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-field">
                        <label for="social_media_platform">Social Media <span class="req">*</span></label>
                        <select class="form-input js-example-basic-multiple" multiple="multiple" id="social_media_platform" name="social_media_platform[]" onchange="changeSocialMedia();">
                            @foreach($social_media_platform_list as $value)
                                <option value="{{$value->id}}" {{ in_array($value->id, $posting_calendar_social_media->pluck('social_media_platform_id')->toArray()) ? 'selected' : '' }} >{{$value->name}}</option>
                            @endforeach
                        </select>
                      </div>
                    </div>

                    <div class="col-md-12">
                      <div class="form-field">
                        <div class="row" id="social_media_link_div">
                            @foreach($posting_calendar_social_media as $value)
                                <div class="col-md-6 mt-3">
                                  <label for="social_media_links_{{$value->social_media_platform_id}}">{{$value->social_media_platform_name}} Post Link</label>
                                  <input class="form-input" id="social_media_links_{{$value->social_media_platform_id}}" name="social_media_links[{{$value->social_media_platform_id}}]" type="text" placeholder="" value="{{$value->link}}" />
                                </div>
                            @endforeach
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-field">
                        <label for="notes">Notes <span class="req">*</span></label>
                        <textarea class="form-input" id="notes" name="notes">{{$details->notes}}</textarea>
                      </div>
                    </div>

                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-12">
              <div class="s-card form-card">
                <h3>Posting Status</h3>
                <div class="form-grid">
                  <div class="row g-4">
                    <div class="col-md-12">
                      <div class="form-field">
                        <label>Status</label>
                        <div class="status-radio-group" style="flex-wrap: wrap;">
                          <label class="status-radio-item posting_status form-input @if($details->posting_status == 1) active @endif" for="posting_status_active">
                            <input type="radio" id="posting_status_active" name="posting_status" value="1" @if($details->posting_status == 1) checked @endif>
                            <span class="status-radio-circle green"></span>
                            <span class="status-radio-label">Posted</span>
                          </label>
                          <label class="status-radio-item posting_status form-input @if($details->posting_status == 2) active @endif" for="posting_status_idea">
                            <input type="radio" id="posting_status_idea" name="posting_status" value="2" @if($details->posting_status == 2) checked @endif>
                            <span class="status-radio-circle red"></span>
                            <span class="status-radio-label">Idea</span>
                          </label>
                          <label class="status-radio-item posting_status form-input @if($details->posting_status == 3) active @endif" for="posting_status_draft">
                            <input type="radio" id="posting_status_draft" name="posting_status" value="3" @if($details->posting_status == 3) checked @endif>
                            <span class="status-radio-circle red"></span>
                            <span class="status-radio-label">Draft</span>
                          </label>
                          <label class="status-radio-item posting_status form-input @if($details->posting_status == 4) active @endif" for="posting_status_design">
                            <input type="radio" id="posting_status_design" name="posting_status" value="4" @if($details->posting_status == 4) checked @endif>
                            <span class="status-radio-circle red"></span>
                            <span class="status-radio-label">In Design</span>
                          </label>
                          <label class="status-radio-item posting_status form-input @if($details->posting_status == 5) active @endif" for="posting_status_review">
                            <input type="radio" id="posting_status_review" name="posting_status" value="5" @if($details->posting_status == 5) checked @endif>
                            <span class="status-radio-circle red"></span>
                            <span class="status-radio-label">In Review</span>
                          </label>
                          <label class="status-radio-item posting_status form-input @if($details->posting_status == 6) active @endif" for="posting_status_approved">
                            <input type="radio" id="posting_status_approved" name="posting_status" value="6" @if($details->posting_status == 6) checked @endif>
                            <span class="status-radio-circle red"></span>
                            <span class="status-radio-label">Approved</span>
                          </label>
                          <label class="status-radio-item posting_status form-input @if($details->posting_status == 7) active @endif" for="posting_status_scheduled">
                            <input type="radio" id="posting_status_scheduled" name="posting_status" value="7" @if($details->posting_status == 7) checked @endif>
                            <span class="status-radio-circle red"></span>
                            <span class="status-radio-label">Scheduled</span>
                          </label>
                          <label class="status-radio-item posting_status form-input @if($details->posting_status == 8) active @endif" for="posting_status_published">
                            <input type="radio" id="posting_status_published" name="posting_status" value="8" @if($details->posting_status == 8) checked @endif>
                            <span class="status-radio-circle red"></span>
                            <span class="status-radio-label">Published</span>
                          </label>
                        </div>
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
                          <label class="status-radio-item status form-input @if($details->status == 1) active @endif" for="status_active">
                            <input type="radio" id="status_active" name="status" value="1" @if($details->status == 1) checked @endif>
                            <span class="status-radio-circle green"></span>
                            <span class="status-radio-label">Active</span>
                          </label>
                          <label class="status-radio-item status form-input @if($details->status == 0) active @endif" for="status_inactive">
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

    <!-- Posting Calendar Type Modal -->
    <div class="modal fade" id="postingCalendarTypeModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-calendar-days"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Calendar Type</h4>
                <p class="app-modal-subtitle">Choose a posting calendar type from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search calendar type..." name="pctSearch" id="pctSearch">
            </div>

            <input type="hidden" name="pct_target" id="pct_target" value="">

            <div class="app-modal-list">
              @foreach($posting_calendar_type_list as $value)
                <label class="app-modal-item pct-item">
                  <span class="app-modal-item-name">{{$value->name}}</span>
                  <input type="radio" name="pct_radio" id="pct_{{$value->id}}" value="{{$value->id}}" @if($details->posting_calendar_type_id == $value->id) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectPostingCalendarType();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Client Modal -->
    <div class="modal fade" id="clientModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-modal">
          <div class="app-modal-header">
            <div class="app-modal-header-left">
              <div class="app-modal-icon">
                <i class="fa-solid fa-handshake"></i>
              </div>
              <div>
                <h4 class="app-modal-title">Select Client</h4>
                <p class="app-modal-subtitle">Choose a client from the list</p>
              </div>
            </div>
            <button type="button" class="app-modal-close" data-bs-dismiss="modal">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <div class="app-modal-body">
            <div class="app-modal-search">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" class="form-input" placeholder="Search client..." name="clientSearch" id="clientSearch">
            </div>

            <input type="hidden" name="client_target" id="client_target" value="">

            <div class="app-modal-list">
              <label class="app-modal-item client-item">
                <span class="app-modal-item-name">None (Unassigned)</span>
                <input type="radio" name="client_radio" id="c_none" value="" @if(!$details->client_id) checked @endif>
              </label>
              @foreach($client_list as $value)
                @php
                  $clientName = (strtolower($value->title) != "other" && $value->title ? $value->title . ' ' : '') . $value->first_name . ' ' . $value->middle_name . ' ' . $value->last_name;
                @endphp
                <label class="app-modal-item client-item">
                  <span class="app-modal-item-name">{{trim($clientName)}}</span>
                  <input type="radio" name="client_radio" id="c_{{$value->id}}" value="{{$value->id}}" @if($details->client_id == $value->id) checked @endif>
                </label>
              @endforeach
            </div>
          </div>

          <div class="app-modal-footer">
            <button class="btn-outline" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Cancel</button>
            <button class="btn-primary" onclick="selectClient();"><i class="fa-solid fa-check"></i> Select</button>
          </div>
        </div>
      </div>
    </div>

@endsection


@section('js_after')
    <script type="text/javascript">
        var pct_list = <?php echo json_encode($posting_calendar_type_list);?>;
        var client_list = <?php echo json_encode($client_list);?>;
        var social_media_platform_list = <?php echo json_encode($social_media_platform_list);?>;

        /* Posting Calendar Type Modal JS */
        function selectPostingCalendarType() {
            var target = document.getElementById('pct_target').value;
            var selected = $('input[name="pct_radio"]:checked');
            var val = selected.val();
            var details = pct_list.find(item => item.id == val);

            if(details){
              document.getElementById(target+'_div').innerHTML = details.name;
              document.getElementById(target+'_div').classList.remove('dangerBoader');
              document.getElementById(target).value = details.id;

              var modal = bootstrap.Modal.getInstance(document.getElementById('postingCalendarTypeModal'));
              if(modal) modal.hide();
            }else{
              alert('Please select type');
            }
        }

        function clickPostingCalendarType(index) {
            document.getElementById('pct_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="pct_radio"][value="'+currentVal+'"]').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('postingCalendarTypeModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#pctSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.pct-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.pct-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        /* Client Modal JS */
        function selectClient() {
            var target = document.getElementById('client_target').value;
            var selected = $('input[name="client_radio"]:checked');
            var val = selected.val();

            if(val){
              var details = client_list.find(item => item.id == val);
              var c_title = (details.title && details.title.toLowerCase() != 'other') ? details.title + ' ' : '';
              var c_name = c_title + (details.first_name || '') + ' ' + (details.middle_name || '') + ' ' + (details.last_name || '');
              document.getElementById(target+'_div').innerHTML = c_name.trim();
              document.getElementById(target).value = details.id;
            }else{
              document.getElementById(target+'_div').innerHTML = 'Select Client';
              document.getElementById(target).value = '';
            }

            var modal = bootstrap.Modal.getInstance(document.getElementById('clientModal'));
            if(modal) modal.hide();
        }

        function clickClient(index) {
            document.getElementById('client_target').value = index;
            var currentVal = $('#'+index).val();
            if(currentVal){
                $('input[name="client_radio"][value="'+currentVal+'"]').prop('checked', true);
            }else{
                $('#c_none').prop('checked', true);
            }
            let modalObj = new bootstrap.Modal(document.getElementById('clientModal'));
            modalObj.show();
        }

        $(document).on('keyup', '#clientSearch', function () {
            var value = $(this).val().toLowerCase();
            $('.client-item').each(function () {
                var text = $(this).find('span').text().toLowerCase();
                $(this).toggle(text.indexOf(value) > -1);
            });
        });

        $(document).on('click', '.client-item', function () {
            $(this).find('input[type="radio"]').prop('checked', true);
        });

        function changeSocialMedia(){
            var selectedValues = $('#social_media_platform').val() || [];
            var existingValues = {};
            $('#social_media_link_div input').each(function(){
                existingValues[$(this).attr('id')] = $(this).val();
            });
            var html = '';
            selectedValues.forEach(function(val){
                var details = social_media_platform_list.find(item => item.id == val);
                if (!details) return;
                var valStr = existingValues['social_media_links_' + details.id] || '';
                html += `<div class="col-md-6 mt-3">
                          <label for="social_media_links_${details.id}">${details.name} Post Link</label>
                          <input class="form-input" id="social_media_links_${details.id}" name="social_media_links[${details.id}]" type="text" placeholder="" value="${$('<div/>').text(valStr).html()}" />
                        </div>`;
            });
            $('#social_media_link_div').html(html);
        }

        $(document).ready(function() {
            $('.js-example-basic-multiple').select2({
                placeholder: "Select options",
                allowClear: true
            });

            document.querySelectorAll('.status-radio-item input[type="radio"]').forEach(function(radio) {
                radio.addEventListener('change', function() {
                    var name = $(this).attr('name');
                    document.querySelectorAll('.'+name).forEach(function(item) {
                        item.classList.remove('active');
                    });
                    this.closest('.status-radio-item').classList.add('active');
                });
            });
        });

        $('#post_date').datepicker({
            orientation: "bottom auto",
            autoclose: true,
            format: "yyyy-mm-dd"
        });

        var post = "";
        ClassicEditor
            .create(document.querySelector('#post'))
            .then( editor => {
                post = editor;
            } )
            .catch(error => {
                console.error(error);
            });
    </script>
    @include('posting_calendar.partials.validation_script')
    @include('partials.time_picker_script')
@endsection