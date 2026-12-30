<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Syncora - Zabingo</title>
        <!-- Load Favicon-->
        <link href="{{asset('')}}image/favicon.png" rel="shortcut icon" type="image/x-icon" />
        <!-- Load Material Icons from Google Fonts-->
        <link href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Two+Tone|Material+Icons+Round|Material+Icons+Sharp" rel="stylesheet" />

        <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" /> -->
        <link href="{{asset('')}}admin/css/bootstrap.min.css" rel="stylesheet" />


        <!-- Roboto and Roboto Mono fonts from Google Fonts-->
        <!-- <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Roboto+Mono:400,500" rel="stylesheet" /> -->

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{asset('')}}admin/css/all.css">

        <!-- Load main stylesheet-->
        <!-- <link href="{{asset('')}}admin/css/styles.css" rel="stylesheet" /> -->
        <link rel="stylesheet" href="{{asset('')}}admin/css/style-new.css">
        

        <style>

          .dangerBoader{
            border: 1px solid red !important;
          }

          #toast-container > .toast {
                background-color: #333 !important;
                color: #ffffff !important;
                opacity: 1 !important;
            }

            #toast-container > .toast-success {
                background-color: #28a745 !important;
            }

            #toast-container > .toast-error {
                background-color: #dc3545 !important;
            }

            #toast-container > .toast-info {
                background-color: #17a2b8 !important;
            }

            #toast-container > .toast-warning {
                background-color: #ffc107 !important;
                color: #000000 !important;
            }
        </style>
        @yield('css_after')
    </head>
    <body class="bg-pattern-doubs">
        <!-- Layout wrapper-->
        <div id="layoutAuthentication1">
            <!-- Layout content-->
            <div id="layoutAuthentication_content">
                <!-- Main page content-->
                <main>
                    <!-- Main content container-->
                    <div class="">
                        @yield('content')
                    </div>
                </main>
            </div>
        </div>
        <!-- Load Bootstrap JS bundle-->
         <script src="{{asset('')}}admin/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script> -->
        <!-- Load global scripts-->
        <script type="module" src="{{asset('')}}admin/js/material.js"></script>
        <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
        <script src="{{asset('')}}admin/js/scripts.js"></script>

        @yield('js_after')
        @include('partials.page_placeholders_script')
    </body>
</html>
