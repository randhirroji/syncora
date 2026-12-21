<style>
.editLeadImage {
  position: absolute;
  font-size: 50px;
  opacity: 0;
  right: 0;
  top: 0;
}

.editLeadDiv {
  position: relative;
  overflow: hidden;
  margin-top: 60px;
  padding: 4px 9px;
  border-radius: 4px;
  border: 1px solid #00000080;
}
</style>

<div class="modal fade" id="leadAddModal" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
        <h4 class="modal-title" style="font-size: 20px; color:#fff;">New Lead</h4>
      </div>
      <form novalidate name="addLeadForm" id="addLeadForm" method="post" action="" enctype="multipart/form-data" onsubmit="return saveLeadsApi();">
        <div class="modal-body">
          <input type="hidden" name="lead_id" id="lead_id" value="">
          <div class="form-group">
            <div class="col-sm-12 text-center">
              <img id="lead_icon_view" style="border-radius: 50px;" src="{{asset('')}}admin/img/lead-no-image.png" width="100" height="100">
              <div class="file btn btn-lg editLeadDiv">
                <img src="{{asset('')}}admin/img/black_pencil.png" >
  							Edit Image
  							<input type="file" name="lead_icon" id="lead_icon" accept="image/*" class="editLeadImage" />
  						</div>
            </div>
          </div>
          <div class="form-group">
            <label for="client_name">Goal <span class="red_star">*</span></label>
            <select class="form-control" id="lead_goal_id" name="lead_goal_id" required="required">

            </select>
          </div>
          <div class="form-group">
            <label for="client_name">Client Name <span class="red_star">*</span></label>
            <input class="form-control" id="client_name" type="text" name="client_name" required="required"/>
          </div>
          <div class="form-group">
            <label for="business_name">Business Name <span class="red_star">*</span></label>
            <input class="form-control" id="business_name" type="text" name="business_name" required="required"/>
          </div>
          <div class="form-group">
            <label for="source">Source</label>
            <input class="form-control" id="source" type="text" name="source" required="required"/>
          </div>
          <div class="form-group">
            <label for="email">Email</label>
            <input class="form-control" id="email" type="text" name="email"/>
          </div>
          <div class="form-group">
            <label for="phone">Phone</label>
            <input class="form-control" id="phone" type="text" name="phone" />
          </div>
          <!-- <div class="row">
            <div class="col-sm-4">
              <div class="form-group">
                <label class="form-label" for="phonne_country_id">Country <span class="text-danger">*</span></label>
                <select id="phonne_country_id" name="phonne_country_id"  class="form-control">
                    <option value="">Select Country</option>
                    @foreach($country_list as $c)
                        <option 
                            value="{{ $c->id }}"
                            data-flag="{{ strtolower($c->sortname) }}"
                            data-code="+{{ $c->phonecode }}" >
                            {{ $c->name }} (+{{ $c->phonecode }})
                        </option>
                    @endforeach
                </select>
              </div>
            </div>
            <div class="col-sm-8">
              <div class="form-group">
                <label for="phone">Phone</label>
                <input class="form-control" id="phone" type="text" name="phone" />
              </div>
            </div>
          </div> -->
          <div class="form-group">
            <label for="address">Address</label>
            <input class="form-control" id="address" type="text" name="address" />
          </div>
          <div class="row">
            <div class="col-sm-6">
              <div class="form-group">
                <label for="country_id">Country</label>
                <select class="s-states form-control" name="country_id" id="country_id" onchange="getStateList();">
                  <option value="">Select country</option>
                  <?php foreach($country_list as $key => $val){ ?>
                    <option value="<?php echo $val->id;?>"><?php echo $val->name;?></option>
                  <?php } ?>
                </select>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="form-group">
                <label for="state_id">State</label>
                <select class="s-states form-control" name="state_id" id="state_id">
                  <option value="">Please select country</option>
                </select>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-sm-6">
              <div class="form-group">
                <label for="city">City</label>
                <input class="form-control" id="city" type="text" name="city" />
              </div>
            </div>
            <div class="col-sm-6">
              <div class="form-group">
                <label for="zipcode">Zipcode</label>
                <input class="form-control" id="zipcode" type="text" name="zipcode" />
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-sm-6">
              <div class="form-group">
                <label for="Website">Website</label>
                <input class="form-control" id="website" type="text" name="website" />
              </div>
            </div>
            <div class="col-sm-6">
              <div class="form-group">
                <label for="skype">Skype</label>
                <input class="form-control" id="skype" type="text" name="skype" />
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-sm-6">
              <div class="form-group">
                <label for="linkedin">Linkedin</label>
                <input class="form-control" id="linkedin" type="text" name="linkedin" />
              </div>
            </div>
            <div class="col-sm-6">
              <div class="form-group">
                <label for="twitter">Twitter</label>
                <input class="form-control" id="twitter" type="text" name="twitter" />
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-sm-6">
              <div class="form-group">
                <label for="facebook">Facebook</label>
                <input class="form-control" id="facebook" type="text" name="facebook" />
              </div>
            </div>
            <div class="col-sm-6">
              <div class="form-group">
                <label for="whatsapp">Whatsapp</label>
                <input class="form-control" id="whatsapp" type="text" name="whatsapp" />
              </div>
            </div>
          </div>
          <div class="form-group">
            <label for="notes">Notes</label>
            <textarea class="form-control" id="notes" rows="3" name="notes"></textarea>
          </div>
          <div class="form-group">
            <label for="whatsapp">Lead Processers</label>
            <select class="js-states form-control" id="lead_processer_id" name="lead_processer_id" multiple="multiple" tabindex="-1">

            </select>
          </div>
          @if(session()->get('pmz_user_type') == 'company')
            <div class="form-group">
              <label for="whatsapp">Lead Generators</label>
              <select class="form-control" id="lead_generator_id" name="lead_generator_id" >

              </select>
            </div>
          @endif
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-info">
            Save
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="goalAddModal" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
        <h4 class="modal-title" style="font-size: 20px; color:#fff;">
          Set A Goal
          <span id="deleteButtonOfGoalModel" onclick="deleteCurrentGoalApi();" class="text-center" style="
                display: none;
                position: absolute;
                right: 6px;
                padding: 8px;
                font-size: 13px;
                background-color: red;
                border-radius: 5px;
                cursor: pointer;
                top: 10px;
            ">
                  Delete
          </span>
        </h4>
      </div>
      <form novalidate name="addGoalForm" id="addGoalForm" method="post" action="" enctype="multipart/form-data" onsubmit="return saveGoalApi();">
        <div class="modal-body">
          <div class="form-group">
            <div class="col-sm-12 text-center">
              <img id="goal_icon_view" style="border-radius: 50px;" src="{{asset('')}}admin/img/lead-no-image.png" width="100" height="100">
              <div class="file btn btn-lg editLeadDiv">
                <img src="{{asset('')}}admin/img/black_pencil.png" >
  							Edit Image
  							<input type="file" name="goal_icon" id="goal_icon" accept="image/*" class="editLeadImage" />
  						</div>
            </div>
          </div>
          <input type="hidden" value="" name="goal_id" id="goal_id">
          <div class="form-group">
            <label for="goal_title">Goal Title <span class="red_star">*</span></label>
            <input class="form-control" id="goal_title" data-error_message="Goal title required" type="text" name="goal_title" />
          </div>
          <div class="form-group">
            <label for="goal_defination">Goal Defination <span class="red_star">*</span></label>
            <textarea class="form-control" id="goal_defination" data-error_message="Goal defination required" rows="3" name="goal_defination" required></textarea>
          </div>
          <div class="form-group">
            <label for="target_audience">Target Audience</label>
            <input class="form-control" id="target_audience" data-error_message1="Target audience required" type="text" name="target_audience"/>
          </div>
          <div class="form-group">
            <label for="industry">Industry</label>
            <input class="form-control" id="industry" type="text" name="industry" />
          </div>
          <div class="form-group">
            <label for="allocation">Allocation</label>
            <input class="form-control" id="allocation" type="text" name="allocation"/>
          </div>
          <div class="form-group">
            <label for="source_to_consider">Source To Consider</label>
            <input class="form-control" id="source_to_consider" type="text" name="source_to_consider"/>
          </div>
          <div class="form-group">
            <label for="no_of_target_lead">No of Target Lead</label>
            <input class="form-control" id="no_of_target_lead" type="number" name="no_of_target_lead"/>
          </div>
          <div class="row">
            <div class="col-sm-6">
              <div class="form-group">
                <label for="start_time">Start Date</label>
                <input class="form-control" id="goal_start_time" type="text" name="start_time" />
              </div>
            </div>
            <div class="col-sm-6">
              <div class="form-group">
                <label for="end_time">End Date</label>
                <input class="form-control" id="goal_end_time" type="text" name="end_time" />
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-info">
            Save
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="openAssignUser" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
        <h4 class="modal-title" style="font-size: 20px; color:#fff;">Assign</h4>
      </div>
      <form novalidate name="addLeadGeneratorForm" id="addLeadGeneratorForm" method="post"  onsubmit="return saveLeadGeneratorOrProcesserApi();">
        <div class="modal-body">
          <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="tab_freelancer" type="button" onclick="changeMenuOfModal('employees');" role="tab" aria-controls="home" aria-selected="true">Employees</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="tab_employees" type="button" onclick="changeMenuOfModal('freelancer');" role="tab" aria-controls="profile" aria-selected="false">Freelancer</button>
            </li>
          </ul>
          <input type="hidden" name="lead_generator_processer_type" id="lead_generator_processer_type" value="" />
          <div class="row" id="employees" style="display:none;">

          </div>
          <div class="row" id="freelancer" style="display:none;">

          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-info">
            Save
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="openLeadTypeModel" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
        <h4 class="modal-title" style="font-size: 20px; color:#fff;">Edit Lead Type</h4>
      </div>
      <form novalidate name="addLeadGeneratorForm" id="addLeadGeneratorForm" method="post"  onsubmit="return saveLeadTypeApi();">
        <div class="modal-body">
          <input type="hidden" name="leader_type_id" id="leader_type_id" value="" >
          <div class="form-group">
            <label for="source_to_consider">Lead Type Name</label>
            <input class="form-control" id="lead_type_name" type="text" name="lead_type_name"/>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-info">
            Save
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="leadFollowUpModel" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content" style="max-height: 600px;overflow: auto;min-height: 300px;">
      <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;height:40px;">
        <h4 class="modal-title" style="font-size: 15px; color:#fff;">Follow Up</h4>
        <a href="javascript:void(0)" class="add-follow-cross-button" style="
                position: absolute;
                font-size: 30px;
                right: 8px;
                top: 5px;
                background: #FFFFFF;
                border-radius: 15px;
                width: 30px;
                height: 30px;"
        onclick="openOrHideAddFollowUpForm(1)">
          <span style="position: absolute;top: -6px; left: 7px;">+</span>
        </a>
      </div>
      <div class="modal-body" id="lead_follow_up_add_view" style="display: none;padding: 20px 20px 14px; box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
        <form novalidate name="addFollowUpForm" id="addFollowUpForm" method="post"  onsubmit="return saveFollowUpApi();">
          <div class="followUp">
            <div class="text-center add-header-bg">
              Add Follow Up
            </div>
            <div class="">
              <div class="col-sm-6 button-left" id="add_follow_up_button" onclick="followUpChangeButton(1)">
                Follow Up
                <div class="active" style="display:none"></div>
              </div>
              <div class="col-sm-6 button-right activeButton" id="add_appointment_button" onclick="followUpChangeButton(2)">
                Appointment
                <div class="active"></div>
              </div>
            </div>
            <input type="hidden" name="add_follow_up_type" id="add_follow_up_type" value="2">
            <input type="hidden" name="add_follow_up_lead_id" id="add_follow_up_lead_id" value="">
            <div class="add-body">
              <div class="form-group marginBottom5">
                <div class="textbox-left">
                  <div class="form-group marginBottom0" style="position: relative;">
                    <label for="start_time">Date</label>
                    <input class="form-control" id="add_follow_up_date" data-date-format="yyyy/mm/dd" readonly style="background-color:#fff;" type="text" name="add_follow_up_date" />
                    <div style="position: absolute;top: 29px; right: 8px;">
                      <img src="{{asset('')}}assets/img/clock.png" />
                    </div>
                  </div>
                </div>
                <div class="textbox-right">
                  <div class="form-group marginBottom0">
                    <label for="end_time">Title</label>
                    <input class="form-control" id="add_follow_up_title" type="text" name="add_follow_up_title" />
                  </div>
                </div>
              </div>
              <div class="form-group marginBottom5">
                <label for="end_time">Details</label>
                <input class="form-control" id="add_follow_up_details" type="text" name="add_follow_up_details" />
              </div>
              <input type="hidden" name="add_follow_up_lead_score" id="add_follow_up_lead_score" value="1">
              <div class="form-group marginBottom5">
                <label for="end_time">Lead Score : </label>
                <a href="javascript:void(0);" style="margin-left: 8px;" onclick="addFollowUpLeadScoreFunction(1);">
                  <span style="height:5px;background-color:green;">
                    <span class="checkmark-follow">
                      <div class="checkmark_stem" id="addFollowUpStem1"></div>
                      <div class="checkmark_kick" id="addFollowUpKick1"></div>
                    </span>
                  </span>
                </a>
                <a href="javascript:void(0);" style="margin-left: 8px;" onclick="addFollowUpLeadScoreFunction(2);">
                  <span style="height:5px;background-color:yellow;">
                    <span class="checkmark-follow">
                      <div class="checkmark_stem" id="addFollowUpStem2"></div>
                      <div class="checkmark_kick" id="addFollowUpKick2"></div>
                    </span>
                  </span>
                </a>
                <a href="javascript:void(0);" style="margin-left: 8px;" onclick="addFollowUpLeadScoreFunction(3);">
                  <span style="height:5px;background-color:red;">
                    <span class="checkmark-follow">
                        <div class="checkmark_stem" id="addFollowUpStem3"></div>
                        <div class="checkmark_kick" id="addFollowUpKick3"></div>
                    </span>
                  </span>
                </a>
              </div>
              <div class="modal-footer" style="padding:0px !important;">
                <button type="button" class="btn btn-info" style="background-color:#F86C6B;padding: 2px 15px;" onclick="openOrHideAddFollowUpForm(0);">
                  Cancel
                </button>
                <button type="submit" class="btn btn-info" style="background-color:#78BF3F;padding: 2px 15px;">
                  Submit
                </button>
              </div>
            </div>
          </div>
        </form>

      </div>

      <div class="modal-footer" id="lead_follow_up_listing_view" style="text-align:left; background-color:#E5E7EC;">

      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="leadStatsModel" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content" style="overflow: auto;">
      <div class="modal-header" style="text-align: center; background:#4B5F82;height:auto;color: #fff;font-size: 18px;font-weight: bold;padding: 12px;">Stats</div>
      <div class="modal-body" id="lead_stats_filter_details" style="padding-top: 20px; background-color:#EEF2FB;">
        <form novalidate name="filterStatsForm" id="filterStatsForm" method="post"  onsubmit="return filterGlobalLeadStats();">
          <div class="leadStats">
            <div class="row">
              <div class="col-md-4">
                <div class="add-header-bg">Goal</div>
                <a href="javascript:void(0);" id="lead_stats_goal_selected_goal_view" onclick="openDropdownLeadStats(1)">

                </a>
              </div>

              <div class="col-md-4">
                <div class="add-header-bg">Lead Generators</div>
                <a href="javascript:void(0);" id="lead_stats_goal_selected_lead_generator_view" onclick="openDropdownLeadStats(2)">

                </a>
              </div>

              <div class="col-md-4">
                <div class="add-header-bg">Lead Processers</div>
                 <a href="javascript:void(0);" id="lead_stats_goal_selected_lead_processer_view" onclick="openDropdownLeadStats(3)">

                </a>
              </div>
            </div>

            <div class="form-group marginBottom5">
              <div class="textbox-left">
                <div class="form-group marginBottom0" style="position: relative;">
                  <label for="lead_stats_start_date">Start Date <em>*</em></label>
                  <input class="form-control" id="lead_stats_start_date" data-date-format="yyyy/mm/dd" style="background-color:#fff;" type="text" name="lead_stats_start_date" readonly />
                  <div style="position: absolute;top: 29px; right: 8px;">
                    <img src="{{asset('')}}assets/img/clock.png" />
                  </div>
                </div>
              </div>
              <div class="textbox-right">
                <div class="form-group marginBottom0" style="position: relative;">
                  <label for="lead_stats_end_date">End Date <em>*</em></label>
                  <input class="form-control" id="lead_stats_end_date" type="text" data-date-format="yyyy/mm/dd" style="background-color:#fff;" name="lead_stats_end_date" readonly />
                  <div style="position: absolute;top: 29px; right: 8px;">
                    <img src="{{asset('')}}assets/img/clock.png" />
                  </div>
                </div>
              </div>
            </div>
            <div class="">
              <div class="text-center">
                <button type="submit" class="btn btn-info" style="background-color:#78BF3F; font-size: 16px; font-weight: bold;padding: 7px 55px;">Apply</button>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="clearfix"></div>
      <div class="lead-stats-result" id="lead_stats_result_view" style="background-color:#EEF2FB;">
        <div class="row text-center" id="lead_stats_list_loader">
          <i class="fa fa-spinner fa-spin" style="font-size:24px"></i>
        </div>
        <div class="leadStatsBody" id="lead_stats_list_view">
          <div class="head row" style="padding: 0px 15px;">
            <a href="javascript:void(0);" id="stats_total_leads_button" onclick="statsListChange('stats_total_leads_button')" class="col-md-4" style="text-decoration: none;">
              <div class="button-left text-center" >Total Leads -- <span id="stats_total_leads_total_count">100</span></div>
            </a>
            <a href="javascript:void(0);" id="stats_leads_converted_button" onclick="statsListChange('stats_leads_converted_button')" class="col-md-4" style="text-decoration: none;">
              <div class="button-middle text-center">Leads Converted -- <span id="stats_leads_converted_total_count">10</span></div>
            </a>
            <a href="javascript:void(0);" id="stats_trashed_leads_button" onclick="statsListChange('stats_trashed_leads_button')" class="col-md-4" style="text-decoration: none;">
              <div class="button-right text-center" >Trashed -- <span id="stats_trashed_total_count">90</span></div>
            </a>
          </div>
          <div id="lead_stats_dropdown_view" class="dropdown-view" onclick="hideDropdownLeadStats();">

          </div>
          <div class="clearfix"></div>
          <div class="body" id="stats_total_leads_button_list">
            <div style="background-color:#FFFFFF;padding: 6px;border: 1px solid #ccc;">
              <div style="float:left;padding-left:4px;">
                <img src="{{asset('')}}assets/img/goal5.png" width="40" height="40" style="border-radius: 50%;">
              </div>
              <div style="float:left;padding-right:10px;padding-left: 10px;">
                <span style="color: #212529; font-weight: 600;">sdf</span><br />
                <span>1</span>
              </div>
              <div class="clearfix"></div>
            </div>
            <div class="clearfix"></div>
          </div>
          <div class="body" id="stats_leads_converted_button_list">

          </div>
          <div class="body" id="stats_trashed_leads_button_list">
            <div style="background-color:#FFFFFF;padding: 6px;border: 1px solid #ccc;">
              <div style="float:left;padding-left:4px;">
                <img src="{{asset('')}}assets/img/goal5.png" width="40" height="40" style="border-radius: 50%;">
              </div>
              <div style="float:left;padding-right:10px;padding-left: 10px;">
                <span style="color: #212529; font-weight: 600;">sdf</span><br />
                <span>3</span>
              </div>
              <div class="clearfix"></div>
            </div>
            <div class="clearfix"></div>
          </div>
        </div>
        <div class="clearfix"></div>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="uploadCsvModel" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header" style="text-align: center; background:#4B5F82;padding-top: 12px;">
        <h4 class="modal-title" style="font-size: 20px; color:#fff;">Upload CSV</h4>
      </div>
      <form>
        <div class="modal-body" style="padding-bottom: 0px; padding-top: 15px;">
          <div class="row">
            <div class="col-sm-6">
              <div class="form-group">
                <label for="upload_csv">Download Demo Csv</label>
              </div>
            </div>
            <div class="col-sm-6 text-right">
              <a class="btn btn-danger" href="{{asset('')}}assets/csv/lead.csv" download >Download Csv</a>
            </div>
          </div>
        </div>
        <div class="modal-body" style="padding-bottom: 0px; padding-top: 0px;">
          <div class="form-group">
            <label for="upload_csv">Upload Csv</label>
            <input class="form-control" id="upload_csv" type="file" name="upload_csv" accept=".csv" required/>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-info">
            Save
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="viewDeletedLeadsModel" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header" style="text-align: center; background:#4B5F82; height: auto;padding: 15px;">
        <div class="col-sm-11">
          <h4 class="modal-title" style="font-size: 20px; color:#fff;">Lead List</h4>
        </div>
        <div class="col-sm-1" style="padding-right: 0px;">
          <div style="height: 30px;width: 30px;border:1px solid #FFF;border-radius: 50%;line-height: 25px;padding-left: 1px; margin-left: auto;" >
            <a href="javascript:void(0);" data-bs-dismiss="modal">
              <span  style="color:#fff;font-size: 20px;font-weight: 400;">x</span>
            </a>
          </div>
        </div>
      </div>
      <div class="modal-body" style="padding-top: 20px; background-color:#EEF2FB;">
        <form novalidate name="filterStatsForm" id="filterStatsForm" method="post"  onsubmit="return filterGlobalLeadDeleteStats();">
          <div class="leadStats">
            <div class="row">
              <div class="col-md-4">
                <div class="add-header-bg">Goal</div>
                <a href="javascript:void(0);" id="lead_delete_stats_goal_selected_goal_view" onclick="openDropdownLeadDeleteStats(1)">

                </a>
              </div>

              <div class="col-md-4">
                <div class="add-header-bg">Lead Generators</div>
                <a href="javascript:void(0);" id="lead_delete_stats_goal_selected_lead_generator_view" onclick="openDropdownLeadDeleteStats(2)">

                </a>
              </div>

              <div class="col-md-4">
                <div class="add-header-bg">Lead Processers</div>
                 <a href="javascript:void(0);" id="lead_delete_stats_goal_selected_lead_processer_view" onclick="openDropdownLeadDeleteStats(3)">

                </a>
              </div>
            </div>

            <div class="form-group marginBottom5">
              <div class="row">
                <div class="col-md-2"></div>
                <div class="col-md-3">
                  <div class="">
                    <div class="form-group marginBottom0" style="position: relative; margin-bottom: 0px;">
                      <label for="lead_delete_stats_start_date">Start Date <em>*</em></label>
                      <input class="form-control" id="lead_delete_stats_start_date" data-date-format="yyyy/mm/dd" style="background-color:#fff;" type="text" name="lead_delete_stats_start_date" readonly />
                      <div style="position: absolute;top: 29px; right: 8px;">
                        <img src="{{asset('')}}assets/img/clock.png" />
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-md-3">
                  <div class="">
                    <div class="form-group marginBottom0" style="position: relative; margin-bottom: 0px;">
                      <label for="lead_delete_stats_end_date">End Date <em>*</em></label>
                      <input class="form-control" id="lead_delete_stats_end_date" data-date-format="yyyy/mm/dd" style="background-color:#fff;" type="text" name="lead_delete_stats_end_date" readonly />
                      <div style="position: absolute;top: 29px; right: 8px;">
                        <img src="{{asset('')}}assets/img/clock.png" />
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="" style="margin-top: 22px;">
                    <div class="text-center">
                      <button type="submit" class="btn btn-info" style="background-color:#78BF3F; font-size: 15px; font-weight: bold;padding: 5px 50px;">Apply</button>
                    </div>
                  </div>
                </div>
                <div class="col-md-2">
                  <a href="javascript:void(0);"><img src="{{asset('')}}assets/img/share.png" alt="" class="img-fluid" style="position: absolute;right: 10px;top: 28px;"></a>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div id="lead_delete_stats_dropdown_view"
            style=""
          class="dropdown-view" onclick="hideDropdownLeadDeleteStats();">

      </div>

      <div style="padding:0px 20px 20px 20px; background-color: #eef2fa;">
        <div style="padding: 20px; background-color: #fff;">
          <table class="table" style="margin-bottom: 0px;">
            <thead>
              <tr>
                <th><span>Multi Select</span></th>
                <th>Title</th>
                <th>Description</th>
                <th>Social</th>
                <th>Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="stats_lead_delete_button_list">

            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
