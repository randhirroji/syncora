<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Syncora</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="{{asset('')}}image/favicon.png" rel="icon">
  <link href="{{asset('')}}site/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Special+Elite&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{asset('')}}site/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="{{asset('')}}site/assets/vendor/owl.carousel/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="{{asset('')}}site/assets/vendor/aos/aos.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="{{asset('')}}site/css/style.css" rel="stylesheet">
  
    <style>
        
      .dangerBoader{
        border: 1px solid red !important;
      }
    </style>
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top d-flex">
    <div class="container">
      <div class="header-container d-flex align-items-center">
        <div class="logo mr-auto">
          <a href="{{ url('/') }}"><img src="{{asset('')}}site/img/logo2.png" alt="Syncora" class="img-fluid"></a>
        </div>

        <nav class="nav-menu d-none d-lg-block donorFind">
          <!-- <div class="input-group">
            <input type="text" class="form-control" placeholder="FIND A DONOR">
            <div class="input-group-append">
              <button class="btn btn-find" type="submit"><img src="img/findIcon.png" alt=""></button>  
             </div>
          </div> -->
          <ul>
            <li></li>
            <li><a href="#about">About</a></li>
            <li><a href="#features">features</a></li>
            <li><a href="#download">download app</a></li>
            <li><a href="#whatsNew">what's new</a></li>
            <li><a href="#video">Video</a></li>
            <li><a href="#faqs">faqs</a></li>
            <li><a href="#clients">clients</a></li>
            <li><a href="{{route('user.login')}}" class="btn reachBtn">Login</a></li>
            <!-- <li class="get-started"><a href="#">request a demo</a></li> -->
          </ul>
        </nav><!-- .nav-menu -->
      </div><!-- End Header Container -->
    </div>
  </header><!-- End Header -->

  <!-- ======= Hero Section ======= -->
  <section id="hero" class="d-flex align-items-center">
    <div class="container position-relative" data-aos="fade-in" data-aos-delay="200">
      <div class="row heroRow">
        <div class="col-md-6">
          <h1>
            <div><span class="spanH1">Effortless</span></div>
            <div style="color: #fff;">communication</div>
            <div><span class="spanH1">means no,</span> </div>
            <div class="divAdj" style="color: #fff;">miscommunication</div>
            <div><span class="spanH2">Communication is key</span></div>
          </h1>
          <div class="bannerText2">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla ac placerat tortor.</div>
        </div>
        <div class="col-md-6 bannerimgCol">
          <img src="{{asset('')}}site/img/bannerimg.png" alt="" class="img-fluid">
        </div>
      </div>
      
    </div>
  </section><!-- End Hero -->

  <main id="main">

    <section id="about" class="platform pb-0">
      <div class="container">
        <div class="featuresHeading">
          Stay once, <span style="color: #000;">Effortless communication <br>
          means no</span> miscommunication
        </div>
        <div class="aboutText">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse consectetur lacus in libero finibus hendrerit. Integer sed commodo leo. Sed sit amet risus orci. Aenean finibus egestas feugiat. Pellentesque vitae leo placerat, porta nibh sed, rutrum ante. Suspendisse at venenatis ipsum, et convallis dui. Nunc luctus, mi in efficitur viverra, nibh ante pulvinar libero, id suscipit diam leo in augue. Aenean dui nibh, volutpat eleifend efficitur id, mattis eu quam</div>

        <!-- <div class="aboutBtn">
          <a href="#" class="btn-get-started scrollto">about us</a>
        </div> -->
      </div>
    </section>


    <!-- ======= features Section ======= -->
    <section id="features" class="features gensection pb-0">
      <div class="container">
        <div class="text-center featuresHeading">features of <span style="color: #000;">Syncora</span></div>
        <div class="aboutText">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse consectetur lacus in libero finibus hendrerit. Integer sed commodo leo. Sed sit amet risus orci. Aenean finibus egestas feugiat. Pellentesque vitae leo placerat, porta nibh sed, rutrum ante.</div>
        <div class="row">
          <div class="col-lg-12">
            <div class="row">
              
              <div class="col-lg-4 col-md-6 d-flex align-items-stretch bloodSlide">
                <div class="icon-box eventBox" data-aos="zoom-in" data-aos-delay="100">
                  <div class="icon">
                    <img src="{{asset('')}}site/img/vevent_app_icon1.png" alt="" class="img-fluid">
                  </div>
                  <h4>Task <br><span>Management</span></h4>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce condimentum sodales est, at euismod sem.</p>
                </div>
              </div>

              <div class="col-lg-4 col-md-6 d-flex align-items-stretch bloodSlide">
                <div class="icon-box eventBox" data-aos="zoom-in" data-aos-delay="200">
                  <div class="icon">
                    <img src="{{asset('')}}site/img/vevent_app_icon2.png" alt="" class="img-fluid">
                  </div>
                  <h4>Attendance <br><span>Management</span></h4>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce condimentum sodales est, at euismod sem.</p>
                </div>
              </div>

              <div class="col-lg-4 col-md-6 d-flex align-items-stretch bloodSlide">
                <div class="icon-box eventBox" data-aos="zoom-in" data-aos-delay="300">
                  <div class="icon">
                    <img src="{{asset('')}}site/img/vevent_app_icon3.png" alt="" class="img-fluid">
                  </div>
                  <h4>Voice <br><span>Notification</span></h4>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce condimentum sodales est, at euismod sem.</p>
                </div>
              </div>

              <div class="col-lg-4 col-md-6 d-flex align-items-stretch bloodSlide">
                <div class="icon-box eventBox" data-aos="zoom-in" data-aos-delay="300">
                  <div class="icon">
                    <img src="{{asset('')}}site/img/vevent_app_icon4.png" alt="" class="img-fluid">
                  </div>
                  <h4>Time <br><span>Sheets</span></h4>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce condimentum sodales est, at euismod sem.</p>
                </div>
              </div>

              <div class="col-lg-4 col-md-6 d-flex align-items-stretch bloodSlide">
                <div class="icon-box eventBox" data-aos="zoom-in" data-aos-delay="300">
                  <div class="icon">
                    <img src="{{asset('')}}site/img/vevent_app_icon5.png" alt="" class="img-fluid">
                  </div>
                  <h4>Ease of <br><span>integration</span></h4>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce condimentum sodales est, at euismod sem.</p>
                </div>
              </div>

              <div class="col-lg-4 col-md-6 d-flex align-items-stretch bloodSlide">
                <div class="icon-box eventBox" data-aos="zoom-in" data-aos-delay="300">
                  <div class="icon">
                    <img src="{{asset('')}}site/img/vevent_app_icon2.png" alt="" class="img-fluid">
                  </div>
                  <h4>Personal <br><span>enhancement</span></h4>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce condimentum sodales est, at euismod sem.</p>
                </div>
              </div>

            </div>
          </div>
        </div>

      </div>
    </section><!-- End features Section -->


    <section id="download" class="platform">
      <div class="container">
        <div class="row">
          <div class="col-lg-6" data-aos="fade-right" data-aos-delay="100">
            <div class="downloadImg">
              <img src="{{asset('')}}site/img/downloadSectionImg.png" class="img-fluid" alt="">
            </div>
          </div>
          <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
            <div class="featuresHeading downloadTopTitle" style="color: #1e1e1e;">Download our app</div>
            <h2>
              <div class="downloadGetText" style="color: #929397;"><span class="platformSmallFont">get</span></div>
              <div style="color: #929397;">&nbsp;first <span style="color: #545454;">month</span></div>
              <div class="platformBloodBig"><span class="platformBlood">Free</span></div>
            </h2>
            <div class="aboutText text-left w-100">Enjoy all the powerful benefits of bloodconnects for ALL time FREE on our 100% secure network that uses SSL for end-to-end encryption for your personal information.</div>
            <ul class="list-unstyled mb-0 appStore">
              <li class="d-inline-block">
                <a href="#"><img src="{{asset('')}}site/img/appStore.png" class="img-fluid" alt=""></a>
              </li>
              <li class="d-inline-block">
                <a href="#"><img src="{{asset('')}}site/img/googlePlay.png" class="img-fluid" alt=""></a>
              </li>
            </ul>
          </div>
        </div>
      </div>        
    </section><!-- End features Section -->


    <!-- ======= platform Section ======= -->
    <section id="whatsNew" class="whatsNew platform">
      <div class="container">
        <div class="row">
          <div class="col-lg-12" data-aos="fade-up" data-aos-delay="100">
            <div class="owl-carousel whatsNewCarousel">
              <div class="row content platformRow">
                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="100">
                  <img src="{{asset('')}}site/img/ev_manage_platform.png" alt="" class="img-fluid pr-3">
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0" data-aos="fade-right" data-aos-delay="200">
                  <h2 class="lessH2">
                    <div class="lessH2Top"><span class="platformSmallFont">Take a</span> <span class="platformMicroFont" style="color: #929397;">look at</span></div>
                    <div><span class="platformSmallFont" style="color: #fff;">What's new</span></div>
                    <div><span class="platformMicroFont">is waiting</span> <span class="platformSmallFont" style="color: #929397;">for you</span></div>
                  </h2>
                  <div class="bannerText2 aboutText text-left">
                    m ipsum dolor sit amet, consectetur adipiscing elit. Donec consectetur fermentum orci, non pellentesque urna pellentesque viverra. Nunc non dapibus libero. Fusce vestibulum id metus nec varius. 
                    <br><br>
                    Donec vel ligula nunc. Interdum et malesuada fames ac ante ipsum primis in faucibus.
                  </div>
                </div>
              </div>
              <div class="row content platformRow">
                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="100">
                  <img src="{{asset('')}}site/img/ev_manage_platform.png" alt="" class="img-fluid pr-3">
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0" data-aos="fade-right" data-aos-delay="200">
                  <h2 class="lessH2">
                    <div class="lessH2Top"><span class="platformSmallFont">Take a</span> <span class="platformMicroFont" style="color: #929397;">look at</span></div>
                    <div><span class="platformSmallFont" style="color: #fff;">What's new</span></div>
                    <div><span class="platformMicroFont">is waiting</span> <span class="platformSmallFont" style="color: #929397;">for you</span></div>
                  </h2>
                  <div class="bannerText2 aboutText text-left">
                    m ipsum dolor sit amet, consectetur adipiscing elit. Donec consectetur fermentum orci, non pellentesque urna pellentesque viverra. Nunc non dapibus libero. Fusce vestibulum id metus nec varius. 
                    <br><br>
                    Donec vel ligula nunc. Interdum et malesuada fames ac ante ipsum primis in faucibus.
                  </div>
                </div>
              </div>
              <div class="row content platformRow">
                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="100">
                  <img src="{{asset('')}}site/img/ev_manage_platform.png" alt="" class="img-fluid pr-3">
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0" data-aos="fade-right" data-aos-delay="200">
                  <h2 class="lessH2">
                    <div class="lessH2Top"><span class="platformSmallFont">Take a</span> <span class="platformMicroFont" style="color: #929397;">look at</span></div>
                    <div><span class="platformSmallFont" style="color: #fff;">What's new</span></div>
                    <div><span class="platformMicroFont">is waiting</span> <span class="platformSmallFont" style="color: #929397;">for you</span></div>
                  </h2>
                  <div class="bannerText2 aboutText text-left">
                    m ipsum dolor sit amet, consectetur adipiscing elit. Donec consectetur fermentum orci, non pellentesque urna pellentesque viverra. Nunc non dapibus libero. Fusce vestibulum id metus nec varius. 
                    <br><br>
                    Donec vel ligula nunc. Interdum et malesuada fames ac ante ipsum primis in faucibus.
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section><!-- End platform Section -->


    <!-- ======= Video Section ======= -->
    <section id="video" class="platform pb-0">
      <div class="container">
        <div class="row content platformRow">
          <div class="col-lg-5 pt-4 pt-lg-0" data-aos="fade-right" data-aos-delay="200">
            <h2 class="lessH2">
              <div class="lessH2Top"><span class="platformMicroFont">how</span></div>
              <div><span class="platformSmallFont" style="color: #929397;">syncora</span></div>
              <div class="makeVideoLineMid"><span class="platformMicroFont">showcase</span></div>
              <div><span class="platformSmallFont" style="color: #929397;">see it</span></div>
              <div class="makeVideoLineLast"><span class="platformMicroFont">in action!</span></div>
            </h2>
            <div class="bannerText2 aboutText text-left">
              m ipsum dolor sit amet, consectetur adipiscing elit. Donec consectetur fermentum orci, non pellentesque urna pellentesque viverra.
            </div>
            
          </div>
          <div class="col-lg-7" data-aos="fade-left" data-aos-delay="100">
            <div class="videoblock">
              <a href="#" data-toggle="modal" data-target="#watchvidPop">
                <img src="{{asset('')}}site/img/videoImg.jpg" alt="" class="img-fluid">  
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>


    <!-- ======= Clients Section ======= -->
    <section id="faqs" class="platform gensection pb-0">
      <div class="container">
        <div class="text-center featuresHeading mb-5" style="color: #1e1e1e;"><span>Frequently Asked Questions</span></div>
        <div id="accordion" data-aos="fade-up" data-aos-delay="100">
          <div class="card">
            <div class="card-header">
              <a class="card-link" data-toggle="collapse" href="#faq1">
                Aenean tempor volutpat odio, ut viverra tellus eleifend eu Donec
              </a>
            </div>
            <div id="faq1" class="collapse show" data-parent="#accordion">
              <div class="card-body">
                Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
              </div>
            </div>
          </div>
          <div class="card">
            <div class="card-header">
              <a class="collapsed card-link" data-toggle="collapse" href="#faq2">
              Lorem ipsum dolor, sit amet consectetur adipisicing elit. Consectetur, eligendi.
            </a>
            </div>
            <div id="faq2" class="collapse" data-parent="#accordion">
              <div class="card-body">
                Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
              </div>
            </div>
          </div>
          <div class="card">
            <div class="card-header">
              <a class="collapsed card-link" data-toggle="collapse" href="#faq3">
                Lorem ipsum dolor sit amet consectetur adipisicing elit.
              </a>
            </div>
            <div id="faq3" class="collapse" data-parent="#accordion">
              <div class="card-body">
                Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
              </div>
            </div>
          </div>
        </div>

      </div>
    </section><!-- End Clients Section -->


    <!-- ======= Testimonials Section ======= -->
    <section id="testimonials" class="testimonials gensection pb-0">
      <div class="container">
        <div class="text-center featuresHeading mb-5" style="color: #1e1e1e;"><span>Testimonials</span></div>
        <div class="row">
          <div class="col-lg-12" data-aos="fade-up" data-aos-delay="100">
            <div class="owl-carousel testimonials-carousel">
              
              <div class="testimonialOverall">
                <div class="testimonial-item">
                  <div class="testimonialAll">
                    <div class="testimonialAvtar">
                      <img src="{{asset('')}}site/img/testimonial_img.jpg" class="img-fluid" alt="">
                    </div>
                    <div class="testimonialOther">
                      <img src="{{asset('')}}site/img/quote_up.png" class="testimonial-img" alt="">
                        <div class="testimonialText1">I do oil changes regularly here, as the car needs the oil changed in order to work properly. The workers are polite and they really know what they do. I'm also satisfied with the prices here!</div>
                        <div class="testimonialText2">JAMES PETERSON</div>
                        <div class="testimonialText3">Donar</div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="testimonialOverall">
                <div class="testimonial-item">
                  <div class="testimonialAll">
                    <div class="testimonialAvtar">
                      <img src="{{asset('')}}site/img/testimonial_img.jpg" class="img-fluid" alt="">
                    </div>
                    <div class="testimonialOther">
                      <img src="{{asset('')}}site/img/quote_up.png" class="testimonial-img" alt="">
                        <div class="testimonialText1">I do oil changes regularly here, as the car needs the oil changed in order to work properly. The workers are polite and they really know what they do. I'm also satisfied with the prices here!</div>
                        <div class="testimonialText2">JAMES PETERSON</div>
                        <div class="testimonialText3">Donar</div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="testimonialOverall">
                <div class="testimonial-item">
                  <div class="testimonialAll">
                    <div class="testimonialAvtar">
                      <img src="{{asset('')}}site/img/testimonial_img.jpg" class="img-fluid" alt="">
                    </div>
                    <div class="testimonialOther">
                      <img src="{{asset('')}}site/img/quote_up.png" class="testimonial-img" alt="">
                        <div class="testimonialText1">I do oil changes regularly here, as the car needs the oil changed in order to work properly. The workers are polite and they really know what they do. I'm also satisfied with the prices here!</div>
                        <div class="testimonialText2">JAMES PETERSON</div>
                        <div class="testimonialText3">Donar</div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="testimonialOverall">
                <div class="testimonial-item">
                  <div class="testimonialAll">
                    <div class="testimonialAvtar">
                      <img src="{{asset('')}}site/img/testimonial_img.jpg" class="img-fluid" alt="">
                    </div>
                    <div class="testimonialOther">
                      <img src="{{asset('')}}site/img/quote_up.png" class="testimonial-img" alt="">
                        <div class="testimonialText1">I do oil changes regularly here, as the car needs the oil changed in order to work properly. The workers are polite and they really know what they do. I'm also satisfied with the prices here!</div>
                        <div class="testimonialText2">JAMES PETERSON</div>
                        <div class="testimonialText3">Donar</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section><!-- End Testimonials Section -->


    <!-- ======= Clients Section ======= -->
    <section id="clients" class="platform gensection">
      <div class="container">
        <div class="text-center featuresHeading mb-5" style="color: #1e1e1e;"><span>Satisfied Clients</span></div>
        <div class="row">
          <div class="col-lg-12 d-flex align-items-center" data-aos="zoom-in" data-aos-delay="100">
            <img src="{{asset('')}}site/img/clients.jpg" class="img-fluid" alt="">
          </div>
        </div>

      </div>
    </section><!-- End Clients Section -->


  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <section id="contactInfo">
    <div class="contactInfoTop">
      <div class="container">
        <ul class="contactLink mb-0 list-unstyled">
          <li><a href="#about">About</a></li>
          <li><a href="#features">features</a></li>
          <li><a href="#download">download app</a></li>
          <li><a href="#whatsNew">what's new</a></li>
          <li><a href="#video">Video</a></li>
          <li><a href="#faqs">faqs</a></li>
          <li><a href="#clients">clients</a></li>
          <li><a href="#contactInfo">CONTACT</a></li>
        </ul>
      </div>
    </div>
      
    <div class="container">
      <div class="contactInfoBottom">
        <div class="contactInfoAdd">
          <div class="contactInfoAddTitle contactInfoAddOnly">Address :</div>
          <div class="contactInfoAddTitle" style="color: #000;">A-25/8, VIP Park, Rabindrapally, Kestopur Kolkata, WB 700101</div>
        </div>
        <div class="contactInfoAdd">
          <div class="contactInfoAddTitle contactInfoContOnly">Contact :</div>
          <div class="contactInfoContactText" style="color: #000;">+91 98364 98365 &nbsp; &#8739; &nbsp; +91 98363 98369</div>
        </div>
        <div class="contactInfoAdd">
          <div class="contactInfoAddTitle contactInfoMailOnly">Email :</div>
          <div class="contactInfoAddTitle" style="color: #000;">info@syncora.co.in</div>
        </div>
      </div>
    </div>
  </section>

  <footer id="footer">
    <div class="container">
      <ul class="list-unstyled footerList mb-0">
        <li>&#169;Copyright <span id="footerYear"></span> syncora, All Rights Reserved.</li>
        <li>|</li>
        <li>Created by <a href="http://zabingo.com/" target="_blank">Zabingo Softwares</a></li>
      </ul>
    </div>
  </footer>

  <a href="#" class="fixedContact" data-toggle="modal" data-target="#campOrganize">
    <img src="{{asset('')}}site/img/contactIcon_ic.png" class="img-fluid" alt="">
  </a>

  <a href="#" class="back-to-top"><i class="fa fa-arrow-up" aria-hidden="true"></i></a>

  <div class="modal fade campOrganize" id="campOrganize">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      
        <div class="text-uppercase featuresHeading" style="color: #1e1e1e;">Reach us</div>
        <div class="aboutText text-left pt-0 w-100">Please write your message and contact us information below. we will respond as soon as possible</div>
        <form action="{{route('user.reach_us')}}" class="donorFind campOrganizeForm" method="post" onsubmit="return formValidation();">
          <div class="form-group">
            <input type="email" class="form-control" id="email" placeholder="Enter your email" name="email">
          </div>
          <div class="form-group">
            <input type="number" class="form-control" id="phone" placeholder="Enter your phone" name="phone">
          </div>
          <div class="form-group">
            <textarea class="form-control" rows="5" id="message" name="message" placeholder="Type your message here!" style="height: auto;"></textarea>
          </div>
          <div class="form-group">
            <label for="text">Enter Captcha</label>
            <div class="row">
              <div class="col-md-5">
                <input type="text" class="form-control" id="captcha" placeholder="" name="captcha" maxlength="5" minlength="5">
              </div>
              <div class="col-md-7">
                <div class="captchaBlock" id="randomfield"></div>
              </div>
            </div>
            <div class="formSpan">Can't read the image? <span onClick="randomString();">click here</span> to refresh</div>
          </div>
          <button type="submit" class="btn btnSubmit btn-block">Submit</button>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="watchvidPop" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true"><img src="img/cross.png" class="img-fluid" alt=""></span>
        </button>
        <div class="modal-body p-0">
          <iframe 
            width="100%" 
            height="100%" 
            src="https://www.youtube.com/embed/nqE4TiDcAz4" 
            frameborder="0" 
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
            allowfullscreen>
          </iframe>
        </div>
      </div>
    </div>
  </div>


  <!-- Vendor JS Files -->
  <script src="{{asset('')}}site/assets/vendor/jquery/jquery.min.js"></script>
  <script src="{{asset('')}}site/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="{{asset('')}}site/assets/vendor/jquery.easing/jquery.easing.min.js"></script>
  <script src="{{asset('')}}site/assets/vendor/owl.carousel/owl.carousel.min.js"></script>
  <script src="{{asset('')}}site/assets/vendor/php-email-form/validate.js"></script>
  <script src="{{asset('')}}site/assets/vendor/aos/aos.js"></script>

  <!-- Template Main JS File -->
  <script src="{{asset('')}}site/assets/js/main.js"></script>
  <script type="text/javascript">
  	function formValidation() {
        isReturn = true;
  		var email = document.getElementById('email').value;
        var phone = document.getElementById('phone').value;
        var message = document.getElementById('message').value;
        var captcha = document.getElementById('captcha').value;

        if(email){
            document.getElementById('email').classList.remove('dangerBoader');
        }else{
            document.getElementById('email').classList.add('dangerBoader');
            isReturn = false;
        }

        if(phone){
            document.getElementById('phone').classList.remove('dangerBoader');
        }else{
            document.getElementById('phone').classList.add('dangerBoader');
            isReturn = false;
        }

        if(message){
            document.getElementById('message').classList.remove('dangerBoader');
        }else{
            document.getElementById('message').classList.add('dangerBoader');
            isReturn = false;
        }

        if(captcha){
            document.getElementById('captcha').classList.remove('dangerBoader');
        }else{
            document.getElementById('captcha').classList.add('dangerBoader');
            isReturn = false;
        }

        var randomfield = document.getElementById('randomfield').innerHTML;
        if(randomfield){
        	if(randomfield == captcha){
        		document.getElementById('captcha').classList.remove('dangerBoader');
        	}else{
        		document.getElementById('captcha').classList.add('dangerBoader');
            	isReturn = false;
        	}
        }else{
        	document.getElementById('captcha').classList.add('dangerBoader');
            isReturn = false;
        }

        return isReturn;
  	}

  	randomString();
  </script>
</body>

</html>