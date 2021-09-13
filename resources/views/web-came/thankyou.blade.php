<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Kolkata Traffic Police</title>
    <meta content="" name="description">

    <meta content="" name="keywords">



    @include('web-came.layout.header_css_js')
</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="header">
        <div class="container-fluid container-xl align-items-center justify-content-between">

            {{-- <a href="index.html" class="logo align-items-center">

                <img src="{{ $user->profile_pic }}" alt="">
            <h1>{{ ucfirst($user->first_name) }} {{ ucfirst($user->last_name) }}</h1>
            <h4>{{ $user->phone }}</h4>

            </a> --}}



        </div>
    </header><!-- End Header -->

    <!-- ======= Hero Section ======= -->
    <!-- End Hero -->

    <main id="main">



        <section class="contact" style="padding: 6px 0;">

            {{-- <div class="container">

                <div class="row">

                    <div class="col-lg-6 col-md-12">
                        <div class="row">
                            <div class="col-4">
                                <div class="align-items-center"><img src="{{ $user->profile_pic }}" class="img-fluid"
            alt=""></div>
            </div>
            <div class="col-8">
                <div class="drid">
                    <h4>{{ $user->first_name }} {{ $user->last_name }}</h4>
                    <h5>+91{{ $user->phone }}</h5>
                </div>
            </div>
            </div>



            </div>

            <div class="col-lg-6 col-md-12">


            </div>

            </div>

            </div> --}}

        </section><!-- End Contact Section -->

        <section class="feedback">
            <h2>Thank You</h2>
            <h3>For Your Valuable Feedback</h3>





        </section>

    </main><!-- End #main -->

    <!-- ======= Footer ======= -->
    <footer id="footer" class="footer" style="margin-top: 200px;">





        <div class="container">
            <div class="copyright">
                &copy; Copyright <strong><span>Kolkata Traffic Police</span></strong>. All Rights Reserved
            </div>

        </div>
    </footer><!-- End Footer -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    @include('web-came.layout.footer_css_js')

</body>

</html>
