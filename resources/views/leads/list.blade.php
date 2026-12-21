@extends('layouts.backend')


@section('css_after')
  <style type="text/css">
      
      .dangerBoader{
          border: 1px solid red !important;
      }
      #goal .goal-heading label, #goal .goal-heading span {
        color:#fff;
        font-weight:bold;
      }
      #goal .goal-heading form {
        text-align:center;
        
        display: flex;
        align-items: center;
        justify-content: center;
      }
      #goal .goal-heading span {
        margin:auto 20px;
      }
      #goal .goal-heading label {
        margin-right:6px;
      }
      #goal .goal-heading .form-control {
        background-color:#78bf3f;
        height:28px;
        /*width:9%;*/
        
        width: 170px;
        border: 1px solid #fff;
      }
      #goal .goal-heading .form-control:focus {
          box-shadow: none;
      }
      #goal .goal-heading input::placeholder {
        color: #464646;
      }
      #goal .goal-heading ul li {
        display:inline-block;
        margin:auto 2px;
        font-weight: bold;
        color: #464646;
        padding: 4px 6px;
      }
      #goal .goal-heading ul {
        position: absolute;
        top: 0px;
        right: 0;
        margin-bottom:0px;
      }
      #goal .goal-heading ul li img {
        width:auto;
        height:18px;
      }
      #goal .goal-point {
        margin-top:10px;
        margin-bottom:10px;
      }
      #goal .goal-point .goal-title {
        font-weight:bold;
        font-size:15px;
        text-align:center;
        padding:10px;
        position:relative;
        
        display: flex;
          align-items: center;
          justify-content: center;
      }
      #goal .goal-point .goal-title span {
        color: #fff;
        background-color: #464646;
        border-radius: 50%;
        
        padding: 2px;
          font-size: 12px;
          width: 24px;
          height: 24px;
          display: flex;
          justify-content: center;
          align-items: center;
          margin-left: 6px;
      }
      #goal .goal-point .goal-title img {
        position:absolute;
        width: auto;
        height: 24px;
        right: 10px;
        top: 10px;
      }
      #goal .goal-point .bx-wrapper {
        margin:auto 20px;
        padding:5px;
        box-shadow:none;
      }
      #goal .goal-point .bx-wrapper .bx-next {
        background: url(../../img/rightArrow.png) no-repeat center center;
        right:-25px;
      }
      #goal .goal-point .bx-wrapper .bx-prev {
        background: url(../../img/leftArrow.png) no-repeat center center;
        left:-25px;
      }
      #goal .goal-point .bx-wrapper .max-img img {
        border:2px solid #e2e2e2;
      }
      .bx-wrapper .max-img.active img {
        border:2px solid #2670cf !important;
      }
      #goal .goal-point .bx-wrapper .bx-controls-direction a {
        top:40%;
      }
      .col-7 {
        width:14.28571429%;
        float:left;
      }
      #goal .dragndrop {
        background-color:#FFF;
        padding-bottom:40px;
      }
      #goal .dragndrop .goal-title {
        color:#fff;
        font-weight:bold;
        font-size:11px;
        padding:8px 5px;
        position:relative;
        border-radius: 8px 8px 0px 0px;
      }
      #goal .dragndrop .goal-title span {
        color: #000;
        background-color: #eef2fa;
        border-radius: 50%;
        padding: 3px 4px;
        font-size: 10px;
      }
      #goal .dragndrop .goal-title img {
        width: auto;
        height: 14px;
      }
      #goal .dragndrop .goal-title .dragndrop-title {
        text-align: center;
          width: calc(100% - 35px);
      }
      #goal .dragndrop .goal-title .dragndrop-title-noti {
        position: absolute;
          right: 2px;
          top: 8px;
      }
      #goal .dragndrop .dragndrop-contain {
        padding:4px;
        position:relative;
        background-color:#fff;
        border:1px solid #dddddd;
        
        display: flex;
        align-items: center;
        margin-bottom: -1px;
      }
      #goal .dragndrop .dragndrop-contain:hover {
        background-color: #c8e2fb;
        cursor:pointer;
      }
      #goal .dragndrop .dragndrop-contain .mini-img {
        height:34px;
        width:34px;
        
        border: 1px solid #464646 !important;
        border-radius: 50%;
        overflow: hidden;
        background: #e2e2e2;
      }
      #goal .dragndrop .dragndrop-contain .mini-img img {
        width: 100% !important;
        height: 100%;
        object-fit: cover;
      }
      #goal .dragndrop .dragndrop-contain .dragndrop-contain-text {
        /*display:inline-block;*/
        font-size:10px;
        /*vertical-align:super;*/
        padding: 0px 6px;
      }
      #goal .dragndrop .dragndrop-contain .dragndrop-contain-text .dragndrop-text1 {
        color:#212529;
        font-weight:bold;
      }
      #goal .dragndrop .dragndrop-contain .dragndrop-contain-text .dragndrop-text2 {
        color:#7d7d7d;
      }
      #goal .dragndrop .dragndrop-contain .dragndrop-arrow {
          margin-left: auto;
      }
      #goal .dragndrop .dragndrop-contain .dragndrop-arrow img {
        width: auto;
          height: 10px;
          /*position: absolute;*/
          /*right: 4px;*/
          /*top: 30%;*/
      }
      
      #goal .delet-section {
        text-align:center;
      }
      #goal .delet-section ul.deleteBlock {
          display: flex;
          justify-content: center;
      }
      #goal .delet-section .delet-box {
        display:inline-block;
        background-color: #f94240;
          padding: 7px 100px;
          /*vertical-align: middle;*/
          color: #fff;
          font-weight: bold;
          font-size: 16px;
          
          display: flex;
          justify-content: center;
          align-items: center;
          margin-right: 15px;
      }
      #goal .delet-section .view-box {
        display:inline-block;
        vertical-align: middle;
          background-color: #609afe;
        padding: 5px 10px;
        cursor: pointer;
      }
      #goal .delet-section .delet-box img {
        width:auto;
        height:35px;
        margin-right: 10px;
      }
      #goal .delet-section .view-box img {
        width:auto;
        height:20px;
      }
      #goal .delet-section .view-box span {
        color:#fff;
        font-weight:bold;
        font-size:10px;
      }

  </style>
@endsection

@section('content')
    <div class="container-xl px-5 containerFullWidth">
        <div class="d-flex mt-10 mb-4 align-items-center">
            <h1 class="page-header mb-0">Leads</h1>
        </div>
        
        <div class="row">
          <div class="col-md-12">
            <div class="">
              <section id="goal">
                  <div class="panel-body" style="padding:10px; background-color:#78bf3f;">
                    <div class="goal-heading" style="position:relative;">
                      <form class="form-inline" role="form">
                        <label for="dateIn">Date</label>
                        <input type="text" class="form-control" id="dateIn" data-date-format="yyyy/mm/dd" name="dateIn" readonly placeholder="mm/dd/yyyy">
                        <span>to</span>
                        <label for="dateOut">Date</label>
                        <input type="text" class="form-control" id="dateOut" data-date-format="yyyy/mm/dd" name="dateOut" readonly placeholder="mm/dd/yyyy">
                      </form>

                      <ul class="list-unstyled">
                        <li>
                          <a href="javascript:void(0);" onclick="openLeadStatsModel();">
                            <img src="{{asset('')}}admin/img/goal-heading1.png" alt="">
                          </a>
                        </li>
                        <li>
                          <a href="javascript:void(0);" onclick="alert('Working');">
                            <img src="{{asset('')}}admin/img/goal-heading2.png" alt="">
                          </a>
                        </li>
                        <li>
                          <a href="javascript:void(0);" onclick="openUploadCsvModel()">
                            <img src="{{asset('')}}admin/img/goal-heading3.png" alt="">
                          </a>
                        </li>
                        <li style="background-color:#eef2fb; padding:4px 6px;">
                          <a href="javascript:void(0);" onclick="openLeadAddModal();">
                            New Lead <img src="{{asset('')}}admin/img/add-box1.png" alt="">
                          </a>
                        </li>
                      </ul>
                    </div>
                  </div>

                      <div class="row goal-point">
                        <div class="col-md-4">
                          <div style="background-color:#fff; box-shadow:0 0 5px #ccc;">
                            <div class="goal-title" style="background-color:#609afe;">
                                Goals <span id="goal_total_count"></span>
                                <a href="javascript:void(0);" onclick="openGoalAddModal();">
                                  <img src="{{asset('')}}admin/img/add-box2.png" alt="">
                                </a>
                            </div>
                            <div class="thumb-slider">
                                <ul class="list-unstyled goal_img" id="goal_view_ul" style="padding:8px;">

                                </ul>
                            </div>
                                      </div>
                        </div>

                        <div class="col-md-4">
                          <div style="background-color:#fff; box-shadow:0 0 5px #ccc;">
                            <div class="goal-title" style="background-color:#ffc107;">
                                Lead Generators <span id="lead_generator_total_count"></span>
                                <a href="javascript:void(0);" onclick='openAssignUserModal(globalData.lead_generators,1)'>
                                  <img src="{{asset('')}}admin/img/add-box2.png" alt="">
                                </a>
                            </div>
                            <div class="thumb-slider">
                                <ul class="list-unstyled lead_img" id="lead_generator_view_ul" style="padding:8px;">

                                </ul>
                            </div>
                          </div>
                        </div>

                        <div class="col-md-4">
                          <div style="background-color:#fff; box-shadow:0 0 5px #ccc;">
                            <div class="goal-title" style="background-color:#f86c6b;">
                                Lead Processers <span id="lead_processer_total_count"></span>
                                <a href="javascript:void(0);" onclick='openAssignUserModal(globalData.lead_processers,2)'>
                                  <img src="{{asset('')}}admin/img/add-box2.png" alt="">
                                </a>
                            </div>
                            <div class="thumb-slider">
                                <ul class="list-unstyled lead_img" id="lead_processer_view_ul" style="padding:8px;">

                                </ul>
                            </div>
                          </div>
                        </div>
                     </div>

                  <div class="dragndrop">
                    @foreach($lead_type_list as $key => $value)
                      <div class="col-7" id="{{$value->key_code}}">
                        <div class="goal-title" style="background-color:#503a6b;">
                          <div class="dragndrop-title" id="leader_type_id_{{$value->id}}">{{$value->name}}</div>
                          <div class="dragndrop-title-noti">
                            <a href="javascript:void(0);" onclick="openLeadTypeEdit('{{$value->id}}');">
                              <img src="{{asset('')}}admin/img/pincle.png" alt="">
                            </a>
                            <span>
                              <?php
                                $count = count($value->list);
                                if($count<10){
                                  $count = "0".$count;
                                }
                                echo $count;
                              ?>
                            </span>
                          </div>
                        </div>
                        <?php if(count($value->list)){ ?>
                          <?php foreach ($value->list as $key1 => $value1) { ?>
                            <div class="dragndrop-contain" draggable="true" id="itm-<?php echo $value1->id;?>">
                              <div class="mini-img" onclick='openLeadEditModal(<?php echo json_encode($value1);?>)'>
                                <?php if(empty($value1->lead_icon)){ ?>
                                  <img src="{{asset('')}}uploads/leads/noimage.jpg" alt="" style="width: 30px;" />
                                <?php }else{ ?>
                                  <img src="{{asset('')}}uploads/leads/<?php echo $value1->lead_icon;?>" alt="" style="width: 30px;" />
                                <?php } ?>
                              </div>
                              <div class="dragndrop-contain-text">
                                <div class="dragndrop-text1"><?php echo $value1->client_name;?></div>
                                <div class="dragndrop-text2"><?php echo $value1->business_name;?></div>
                              </div>
                              <div class="dragndrop-arrow">
                                <a href="javascript:void(0);" onclick="openLeadFollowUpModel(<?php echo $value1->id;?>)">
                                  <img src="{{asset('')}}admin/img/arrow.png" alt="">
                                </a>
                              </div>
                            </div>
                          <?php } ?>
                        <?php }else{ ?>
                          <!-- <div class="dragndrop-contain text-center" draggable="false" id="itm-0">
                            <div class="dragndrop-contain-text">
                              <div class="dragndrop-text1">No Data found</div>
                            </div>
                          </div> -->
                        <?php } ?>
                      </div>
                    @endforeach
                    <div class="clearfix"></div>
                  </div>

                  <div class="delet-section">
                    <div class="row">
                        <div class="col-md-12">
                          <ul class="list-unstyled deleteBlock" style="margin:10px auto 5px auto; background-color:#fff;">
                              <li class="delet-box">
                                <img src="{{asset('')}}admin/img/big-delect-box.png" alt="">
                                <span>Trash Box</span>
                              </li>
                              <li class="view-box" onclick="viewDeletedLeads()">
                                <img src="{{asset('')}}admin/img/view.png" alt=""> <br> <span>View Deleted Leads</span>
                              </li>
                          </ul>
                        </div>
                    </div>
                  </div>
              </section>
            </div>
          </div>
        </div>
    </div>
    @include('leads.model')
@endsection


@section('js_after')
  <script>
    var globalData = {
      "base_url":"<?php echo url('');?>/",
      "assert_url":"{{asset('')}}",
      "goal_list":<?php echo json_encode($goal_list);?>,
      "user_list":<?php echo json_encode($user_list);?>,
      "freelancer_list":<?php echo json_encode($freelancer_list);?>,
      "lead_generators":<?php echo json_encode($lead_generators);?>,
      "lead_processers":<?php echo json_encode($lead_processers);?>,
      "lead_global_stats_goal":[],
      "lead_global_stats_generators":[],
      "lead_global_stats_processers":[],
      "lead_delete_global_stats_goal":[],
      "lead_delete_global_stats_generators":[],
      "lead_delete_global_stats_processers":[],
      "lead_global_stats_list":<?php echo json_encode($lead_stats_list);?>,
      "lead_delete_global_stats_list":<?php echo json_encode($lead_delete_stats_list);?>,
      "user_type":"user"
    };
    console.log(globalData);
  </script>
  
  <script src="{{asset('')}}/admin/js/leads/leads.js"></script>
  <script src="{{asset('')}}/admin/js/leads/api_call.js"></script>
  <script type="text/javascript">
      const dateIn = document.getElementById('dateIn');
      if (dateIn) {
          new Litepicker({
              element: dateIn,
              singleMode: true,
              format: 'YYYY-MM-DD'
          });
      } 
      const dateOut = document.getElementById('dateOut');
      if (dateOut) {
          new Litepicker({
              element: dateOut,
              singleMode: true,
              format: 'YYYY-MM-DD'
          });
      } 
      const goal_start_time = document.getElementById('goal_start_time');
      if (goal_start_time) {
          new Litepicker({
              element: goal_start_time,
              singleMode: true,
              format: 'YYYY-MM-DD'
          });
      } 
      const goal_end_time = document.getElementById('goal_end_time');
      if (goal_end_time) {
          new Litepicker({
              element: goal_end_time,
              singleMode: true,
              format: 'YYYY-MM-DD'
          });
      } 
      const add_follow_up_date = document.getElementById('add_follow_up_date');
      if (add_follow_up_date) {
          new Litepicker({
              element: add_follow_up_date,
              singleMode: true,
              format: 'YYYY-MM-DD'
          });
      }
      const lead_stats_start_date = document.getElementById('lead_stats_start_date');
      if (lead_stats_start_date) {
          new Litepicker({
              element: lead_stats_start_date,
              singleMode: true,
              format: 'YYYY-MM-DD'
          });
      }
      const lead_stats_end_date = document.getElementById('lead_stats_end_date');
      if (lead_stats_end_date) {
          new Litepicker({
              element: lead_stats_end_date,
              singleMode: true,
              format: 'YYYY-MM-DD'
          });
      }
      const lead_delete_stats_start_date = document.getElementById('lead_delete_stats_start_date');
      if (lead_delete_stats_start_date) {
          new Litepicker({
              element: lead_delete_stats_start_date,
              singleMode: true,
              format: 'YYYY-MM-DD'
          });
      }
      const lead_delete_stats_end_date = document.getElementById('lead_delete_stats_end_date');
      if (lead_delete_stats_end_date) {
          new Litepicker({
              element: lead_delete_stats_end_date,
              singleMode: true,
              format: 'YYYY-MM-DD'
          });
      }

      $("#lead_processer_id").select2({
          placeholder:'Select',
          width: '100%'
      });
  </script>

 <!--  <script type="text/javascript">
        document.getElementById('phone').addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
        
        function formatCountry(option) {
            if (!option.id) return option.text;

            const flag = $(option.element).data('flag');
            const code = $(option.element).data('code');

            if (!flag) return option.text;

            return $(
                `<span>
                    <img src="https://flagcdn.com/w20/${flag}.png" style="width:20px; margin-right:8px;">
                    ${option.text}
                </span>`
            );
        }

        $('#phonne_country_id').select2({
            templateResult: formatCountry,
            templateSelection: formatCountry,
            width: '100%'
        });
  </script> -->
@endsection