@extends('layouts.backend')


@section('css_after')

@endsection

@section('content')
    <div class="container-xl px-5">
        <div class="d-flex mt-10 mb-4 align-items-center">
            <h1 class="page-header mb-0">Company Profile</h1>
        </div>
        <div class="row gx-5">
            <div class="col-lg-12">
                @include('profile.company.common')
                <div class="">
                    <form action="{{route('profile_company.update_verification')}}" method="post" enctype="multipart/form-data" onsubmit="return formValidationVerification();">
                        @csrf
                        <div class="row mt-4">
                            <div class="col-sm-6">
                                <label class="form-label" for="pan_card">Pan Card <span class="text-danger">*</span></label>
                                <input class="form-control" id="pan_card" type="text" name="pan_card" placeholder=""  value="{{$details->pan_card}}" />
                            </div>
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-8">
                                         <label class="form-label" for="pan_card_file">Pan Card Image <span class="text-danger">*</span></label>
                                         <input class="form-control" id="pan_card_file" type="file" name="pan_card_file" placeholder=""  value="" />
                                    </div>
                                    <div class="col-sm-4 text-right" style="padding-top: 28px;">
                                        @if($details->pan_card_file)
                                            <a href="{{asset('')}}uploads/company_assets/{{$details->pan_card_file}}" target="_blank">Download Pan Card</a>
                                        @else
                                            <button>Not Uploaded</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="gstin_no">GSTIN No</label>
                                <input class="form-control" id="gstin_no" type="text" name="gstin_no" placeholder=""  value="{{$details->gstin_no}}" />
                            </div>
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-8">
                                         <label class="form-label" for="gstin_no_file">GSTIN No Image </label>
                                         <input class="form-control" id="gstin_no_file" type="file" name="gstin_no_file" placeholder=""  value="" />
                                    </div>
                                    <div class="col-sm-4 text-right" style="padding-top: 28px;">
                                        @if($details->gstin_no_file)
                                            <a href="{{asset('')}}uploads/company_assets/{{$details->gstin_no_file}}" target="_blank">Download GSTIN No</a>
                                        @else
                                            <button>Not Uploaded</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="licence_no">Licence No</label>
                                <input class="form-control" id="licence_no" type="text" name="licence_no" placeholder=""  value="{{$details->licence_no}}" />
                            </div>
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-sm-8">
                                         <label class="form-label" for="licence_no_file">Licence No Image </label>
                                         <input class="form-control" id="licence_no_file" type="file" name="licence_no_file" placeholder=""  value="" />
                                    </div>
                                    <div class="col-sm-4 text-right" style="padding-top: 28px;">
                                        @if($details->licence_no_file)
                                            <a href="{{asset('')}}uploads/company_assets/{{$details->licence_no_file}}" target="_blank">Download Licence No</a>
                                        @else
                                            <button>Not Uploaded</button>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div>
                                <small class="text-danger" id="error_message_div"></small>
                            </div>
                            
                            <div class="col-lg-12 mt-5 mb-5">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <a href="{{route('company.identification')}}" class="btn btn-primary">Back</a>
                                    </div>
                                    <div class="col-sm-6" style="text-align: right;">
                                        <button type="submit" class="btn btn-primary">Next</button>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-5">
                                &nbsp;
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection


@section('js_after')
    <script type="text/javascript">
        function clickIdentification() {
            $('#date_of_incorporation').datepicker({
                autoclose: true,
                format: "yyyy-mm-dd"
            });
        }
        function openAndHideCurrentAddress(checkbox){
            console.log(checkbox);
            if(checkbox.checked == true){
                document.getElementById('current_address_div').style.display = 'none';
            }else{
                document.getElementById('current_address_div').style.display = 'flex';
           }
        }



        function formValidationVerification(){
            isReturn = true;
            var pan_card = document.getElementById('pan_card').value;

            if(pan_card){
                document.getElementById('pan_card').classList.remove('dangerBoader');
            }else{
                document.getElementById('pan_card').classList.add('dangerBoader');
                isReturn = false;
            }

            @if(!$details->pan_card_file)
                var exam_logo = document.getElementById("pan_card_file");
                var file = exam_logo.files[0];
                if(file){
                    document.getElementById('pan_card_file').classList.remove('dangerBoader');
                }else{
                    document.getElementById('pan_card_file').classList.add('dangerBoader');
                    isReturn = false;
                }
            @endif
            
            var gstin_no = document.getElementById('gstin_no').value;
            var licence_no = document.getElementById('licence_no').value;

            if(gstin_no || licence_no){
                document.getElementById('error_message_div').innerHTML = "";
            }else{
                document.getElementById('error_message_div').innerHTML = "Please provide either a GSTIN No or a Licence No.";
                isReturn = false;
            }

            if(gstin_no){
                @if(!$details->gstin_no_file)
                    var exam_logo = document.getElementById("gstin_no_file");
                    var file = exam_logo.files[0];
                    if(file){
                        document.getElementById('gstin_no_file').classList.remove('dangerBoader');
                    }else{
                        document.getElementById('gstin_no_file').classList.add('dangerBoader');
                        isReturn = false;
                    }
                @endif
            }

            if(licence_no){
                @if(!$details->licence_no_file)
                    var exam_logo = document.getElementById("licence_no_file");
                    var file = exam_logo.files[0];
                    if(file){
                        document.getElementById('licence_no_file').classList.remove('dangerBoader');
                    }else{
                        document.getElementById('licence_no_file').classList.add('dangerBoader');
                        isReturn = false;
                    }
                @endif
            }
            return isReturn;

        }
    </script>
@endsection