<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Edit Setting</title>
        <!-- Load Favicon-->
        <link href="{{asset('')}}admin/img/favicon.ico" rel="shortcut icon" type="image/x-icon" />
        <!-- Load Material Icons from Google Fonts-->
        <link href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Two+Tone|Material+Icons+Round|Material+Icons+Sharp" rel="stylesheet" />
        <!-- Roboto and Roboto Mono fonts from Google Fonts-->
        <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Roboto+Mono:400,500" rel="stylesheet" />
        <!-- Load main stylesheet-->
        <link href="{{asset('')}}admin/css/styles.css" rel="stylesheet" />
    </head>
    <body class="nav-fixed">
        <!-- Top app bar navigation menu-->

        @include('admin.include.header')
        <!-- Layout wrapper-->
        <div id="layoutDrawer">
            <!-- Layout navigation-->
            @include('admin.include.left_menu')
            
            <!-- Layout content-->
            <div id="layoutDrawer_content">
                <!-- Main page content-->
                <main>
                    <div class="container-xl px-5">
                        <div class="d-flex mt-10 mb-4 align-items-center">
                            <h1 class="page-header mb-0">Edit Setting</h1>
                        </div>
                        <div class="row gx-5">
                            <div class="col-lg-9">
                                <form action="{{route('admin.updateSetting')}}" method="post">
                                    @csrf
                                    <input type="hidden" name="id" value="{{$details->id}}">
                                    <div id="material-textfield">
                                        <div class="mb-3">
                                            <label class="form-label" for="exampleFormControlInput">Name</label>
                                            <input class="form-control" id="name" name="name" type="text" placeholder=""  value="{{$details->name}}" />
                                            @error('name')
                                                <div class="invalid-feedback" role="alert" style="display:block;">
                                                    <strong>{{ $errors->first('name') }}</strong>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="exampleFormControlInput">Key Name</label>
                                            <input class="form-control" id="key_name" type="text" name="key_name" placeholder=""  value="{{$details->key_name}}" />
                                            @error('key_name')
                                                <div class="invalid-feedback" role="alert" style="display:block;">
                                                    <strong>{{ $errors->first('key_name') }}</strong>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="exampleFormControlInput">Value</label>
                                            <input class="form-control" id="value" type="text" name="value" placeholder=""  value="{{$details->value}}" />
                                            @error('value')
                                                <div class="invalid-feedback" role="alert" style="display:block;">
                                                    <strong>{{ $errors->first('value') }}</strong>
                                                </div>
                                            @endif
                                        </div>

                                        <button class="btn btn-primary" type="submit">Submit</button>
                                        <div class="mb-5">
                                            &nbsp;
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </main>
                <!-- Footer-->

                @include('admin.include.footer')
            </div>
        </div>
        <!-- Load Bootstrap JS bundle-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <!-- Load global scripts-->
        <script type="module" src="{{asset('')}}admin/js/material.js"></script>
        <script src="{{asset('')}}admin/js/scripts.js"></script>
        <!-- Load Prism plugin scripts-->
        <script src="{{asset('')}}admin/js/prism.js"></script>
    </body>
</html>
