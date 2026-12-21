@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4 align-items-center">
            <h1 class="page-header mb-0">Birthdays</h1>
        </div>
        <!-- Simple DataTables example-->
        
        <div class="row" style="padding-top:10px;">
            <div class="col-sm-12">
                <?php foreach ($birthday_list as $key => $value) { ?>
                    <div class="bg-primary">
                      <div class="row">
                        <div class="col-sm-10">
                          <?php echo isset($value['name'])?$value['name']:'Other'; ?>
                        </div>
                      </div>
                    </div>
                    <div class="panel-body">
                      <div class="row" style="padding-top:10px;">
                        <?php if(count($value['list'])){
                          foreach ($value['list'] as $k => $val) {
                            $imageLink = asset('')."uploads/user_images/avatar1.png";
                            if($val->profile_image){
                              $imageLink = asset('')."uploads/user_images/".$val->profile_image;
                            }
                            $user_id = $val->id;
                            $link = url('employee/view?id='.$user_id);
                            ?>
                            <div class="col-sm-1 text-center" >
                              <a href="<?php echo $link;?>" title="Click to user detail" style="text-decoration: none;">
                                <img class="img-circle avatar" style="margin:0px;" src="<?php echo $imageLink ?>" width="40" height="40" alt="">
                                <p style="padding-top: 9px;">@if(strtolower($val->title) != "other")
                                    {{$val->title}} 
                                @endif {{$val->first_name}} {{$val->middle_name}} {{$val->last_name}}</p>
                              </a>
                            </div>
                          <?php }
                        }else{ ?>
                          <div class="col-sm-12 text-center text-danger">
                            No Data Found
                          </div>
                        <?php } ?>
                      </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>

@endsection


@section('js_after')

@endsection