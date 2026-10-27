<!DOCTYPE html>
<!-- 
Jampack
Author: Hencework
Contact: contact@hencework.com
-->
<html lang="en">

<head>
    <!-- Meta Tags -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Jampack - Admin CRM Dashboard Template</title>
    <meta name="description"
        content="A modern CRM Dashboard Template with reusable and flexible components for your SaaS web applications by hencework. Based on Bootstrap." />

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/dist/img/logo.png') }}">
    <link rel="icon" href="{{ asset('assets/dist/img/logo.png') }}" type="image/x-icon">

    <!-- CSS -->
    <link href="{{ asset('assets/dist/css/style.css')}}" rel="stylesheet" type="text/css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</head>

<body>
    <!-- Wrapper -->
    <div class="hk-wrapper hk-pg-auth" data-footer="simple">
        <!-- Main Content -->
        <div class="hk-pg-wrapper py-0">
            <div class="hk-pg-body py-0">
                <!-- Container -->
                <div class="container-fluid">
                    <!-- Row -->
                    <div class="row auth-split">
                        <div class="col-xl-5 col-lg-6 col-md-7 position-relative mx-auto">
                            <div class="auth-content flex-column pt-8 pb-md-8 pb-13">
                                <div class="text-center mb-7">
                                    <a class="navbar-brand me-0" href="index.html">
                                        <img class="brand-img d-inline-block" style="margin-bottom: -25px;"
                                            src="{{ asset('assets/dist/img/ss.png')}}" alt="brand">
                                    </a>
                                </div>
                                <form class="w-100" id="loginform">
                                    @csrf

                                    <div class="row">
                                        <div class="col-xl-7 col-sm-10 mx-auto">
                                            <div class="text-center mb-4">
                                                <h4>Sign in to your account</h4>
                                            </div>
                                            <div class="row gx-3">
                                                <div class="form-group col-lg-12">
                                                    <div class="form-label-group">
                                                        <label>Enter Email</label>
                                                    </div>
                                                    <input class="form-control" placeholder="Enter username or email ID"
                                                        value="" name="email" type="text">
                                                </div>
                                                <div class="form-group col-lg-12">
                                                    <div class="form-label-group">
                                                        <label>Password</label>
                                                        <a href="#" class="fs-7 fw-medium">Forgot Password ?</a>
                                                    </div>
                                                    <div class="input-group password-check">
                                                        <span class="input-affix-wrapper affix-wth-text">
                                                            <input class="form-control"
                                                                placeholder="Enter your password" name="password"
                                                                value="" type="password">
                                                            <a href="#"
                                                                class="input-suffix text-primary text-uppercase fs-8 fw-medium">
                                                                <span>Show</span>
                                                                <span class="d-none">Hide</span>
                                                            </a>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="submit" id="loginBtn" class="btn btn-primary btn-uppercase btn-block">Login</button>
                                            {{-- <p class="p-xs mt-2 text-center"><a href="#"><u>Create new
                                                        account</u></a></p> --}}

                                        </div>
                                    </div>
                                </form>
                            </div>
                            {{-- Page Footer --}}
                            <div class="hk-footer border-0">
                                <footer class="container-xxl footer">
                                    <div class="row">
                                        <div class="col-xl-8 text-center">
                                            <p class="footer-text pb-0"><a href="#" class="" target="_blank">Privacy
                                                    Policy</a><span class="footer-link-sep">|</span><a href="#" class=""
                                                    target="_blank">System Status</a></p>
                                        </div>
                                    </div>
                                </footer>
                            </div>
                            <!-- / Page Footer -->
                        </div>
                        <div
                            class="col-xl-7 col-lg-6 col-md-5 col-sm-10 d-md-block d-none position-relative bg-primary-light-5">
                            <div class="auth-content flex-column text-center pt-8 pb-0">
                                <div class="row">
                                    <div class="col-xxl-7 col-xl-8 col-lg-11 mx-auto">
                                        <h2 class="mb-4">Smart Learning for Modern Universities</h2>
                                        <p>CampusMind is a comprehensive Learning Management System designed to empower
                                            students, teachers, and institutions.</p>

                                    </div>
                                </div>
                                <img src="{{ asset('assets/dist/img/bg-image.png')}}" class="img-fluid w-sm-50 mt-5"
                                    alt="login" />
                                <div class="campus-features mt-5">
                                    <div class="feature-item">
                                        <div class="feature-icon">
                                            <i data-feather="book-open"></i>
                                        </div>
                                        <p>Interactive Learning</p>
                                    </div>

                                    <div class="feature-item">
                                        <div class="feature-icon">
                                            <i data-feather="bar-chart-2"></i>
                                        </div>
                                        <p>Track Progress</p>
                                    </div>

                                    <div class="feature-item">
                                        <div class="feature-icon">
                                            <i data-feather="shield"></i>
                                        </div>
                                        <p>Secure & Reliable</p>
                                    </div>
                                </div>
                                <section class="map">
                                    <div id="map"></div>
                                    {{-- <div class="map-wrapper">
                                        <iframe
                                            src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d7242.796217161688!2d67.07923610000003!3d24.816055599999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2s!4v1783328447612!5m2!1sen!2s"
                                            loading="lazy" allowfullscreen>
                                        </iframe> --}}
                                        {{--
                                    </div> --}}
                                </section>
                            </div>
                        </div>

                    </div>
                    <!-- /Row -->
                </div>
                <!-- /Container -->
            </div>
            <!-- /Page Body -->
        </div>
        <!-- /Main Content -->
    </div>
    <!-- /Wrapper -->

    <script>
        $('#loginform').submit(function (e) {
            e.preventDefault();
            // console.log('aaaaaaaaa');
            // let formData = new FormData(this);
            
            $.ajax({
                url: "/api/login",
                type: "POST",
                data: $(this).serialize(),

                beforeSend: function(){
                    $('#loginBtn')
                    .prop('disabled',true)
                    .html('logging in..')
                    console.log('before send');  
                },
                success: function (response) {
                    console.log(response);
                    window.location.href = response.redirect;
                },
                error: function (xhr) {
                    console.log(xhr.status);
                    console.log(xhr.responseJSON);
                },
                complete: function () {
                $('#loginBtn')
                .prop('disabled', false)
                .html('Login');

        }

            });
        });

    </script>

    {{-- <script>
        function initMap() {
            const location = {
                lat: 24.815648399853437,
                lng: 67.0805019579921
            };

            const map = new google.maps.Map(document.getElementById("map"), {
                zoom: 15,
                center: location
            });

            new google.maps.Marker({
                position: location,
                map: map,
                title: "My Location"
            });
        }
    </script> --}}
    {{-- <script async defer
        src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.api_key') }}&callback=initMap">
        </script> --}}
    <!-- jQuery -->
    <script src="{{ asset('assets/vendors/jquery/dist/jquery.min.js')}}"></script>

    <!-- Bootstrap Core JS -->
    <script src="{{ asset('assets/vendors/bootstrap/dist/js/bootstrap.bundle.min.js')}}"></script>

    <!-- FeatherIcons JS -->
    <script src="{{ asset('assets/dist/js/feather.min.js')}}"></script>

    <!-- Fancy Dropdown JS -->
    <script src="{{ asset('assets/dist/js/dropdown-bootstrap-extended.js')}}"></script>

    <!-- Simplebar JS -->
    <script src="{{ asset('assets/vendors/simplebar/dist/simplebar.min.js')}}"></script>

    <!-- Init JS -->
    <script src="{{ asset('assets/dist/js/init.js')}}"></script>
    <script>
        feather.replace();
    </script>
</body>

</html>