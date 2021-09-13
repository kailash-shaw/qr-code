<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Kolkata Traffic Police</title>
    <meta content="" name="description">

    <meta content="" name="keywords">



    @include('web-came.layout.header_css_js')


    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background-color: #f1f1f1;
        }

        #regForm {
            background-color: #ffffff;
            margin: 100px auto;
            font-family: Raleway;
            padding: 40px;
            width: 70%;
            min-width: 300px;
        }

        h1 {
            text-align: center;
        }

        input {
            padding: 10px;
            width: 100%;
            font-size: 17px;
            font-family: Raleway;
            border: 1px solid #aaaaaa;
        }

        /* Mark input boxes that gets an error on validation: */
        input.invalid {
            background-color: #ffdddd;
        }

        /* Hide all steps by default: */
        .tab {
            display: none;
        }

        button {
            background-color: #04AA6D;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            font-size: 17px;
            font-family: Raleway;
            cursor: pointer;
        }

        button:hover {
            opacity: 0.8;
        }

        #prevBtn {
            background-color: #bbbbbb;
        }

        /* Make circles that indicate the steps of the form: */
        .step {
            height: 15px;
            width: 15px;
            margin: 0 2px;
            background-color: #bbbbbb;
            border: none;
            border-radius: 50%;
            display: inline-block;
            opacity: 0.5;
        }

        .step.active {
            opacity: 1;
        }

        /* Mark the steps that are finished and valid: */
        .step.finish {
            background-color: #04AA6D;
        }

    </style>

</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="header">
        <div class="container-fluid container-xl align-items-center justify-content-between">

            {{-- <a href="" class="logo align-items-center">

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



        </section><!-- End Contact Section -->

        <section class="feedback">
            <h2>Give Feedback to : {{ ucfirst($user->first_name) }} {{ ucfirst($user->last_name) }}</h2>


            <form id="regForm" action="{{ route('feedback', encodeC($user->id)) }}" method="post">
                @csrf

                <input type="hidden" name="ip" id="ip" value="">


                <!-- One "tab" for each step in the form: -->
                <div class="tab">

                    <div class="app">
                        <h3>Which type of vehicle is?<br>
                            কোন ধরণের যানবাহন?<br>
                            वाहन किस प्रकार का है?</h3>



                        <div class="container">

<div class="cc-selector">
        <input checked="checked" name="vehicle_type" id="yellow_taxi"
                                    value="Yellow Taxi" type="radio" required />
        <label class="drinkcard-cc visa" for="yellow_taxi"></label>
        <input  type="radio" name="vehicle_type" id="auto_rickshaw"
                                    value="Auto Rickshaw" required />
        <label class="drinkcard-cc mastercard" for="auto_rickshaw"></label>
    </div>

<!--
                            <h3>
                                <input class="radio1" checked type="radio" name="vehicle_type" id="yellow_taxi"
                                    value="Yellow Taxi" required>
                                <label for="yellow_taxi">
                                    Yellow Taxi
                                </label>
                            </h3>
                            <h3>
                                <input class="radio1" type="radio" name="vehicle_type" id="auto_rickshaw"
                                    value="Auto Rickshaw" required>
                                <label for="auto_rickshaw">
                                    Auto Rickshaw
                                </label>
                            </h3>
-->


                        </div>
                    </div>
                </div>



                <div class="tab">
                    <div class="app">
                        <h3>How am I driving?<br>
                            আমি কেমন গাড়ি চালাচ্ছি?<br>
                            मैं कैसे गाड़ी चला रहा हूँ?</h3>



                        <div class="container">


                            <div class="item">
                                <label for="feedback_1">
                                    <input class="radio" type="radio" name="driving_status" id="feedback_1" value="1"
                                        required>
                                    <span>🙁</span>
                                </label>
                            </div>



                            <div class="item">
                                <label for="feedback_2">
                                    <input class="radio" type="radio" name="driving_status" id="feedback_2" value="2">
                                    <span>😐</span>
                                </label>
                            </div>

                            <div class="item">
                                <label for="feedback_3">
                                    <input class="radio" type="radio" name="driving_status" id="feedback_3" value="3">
                                    <span>😊</span>
                                </label>
                            </div>

                        </div>
                    </div>
                </div>



                <div class="tab">

                    <div class="app">
                        <h3>How much you are happy with my behavior?<br>
                            আপনি আমার ব্যবহারে কতটা খুশি?<br>
                            आप मेरे व्यवहार से कितने खुश हैं?</h3>



                        <div class="container">


                            <div class="item">
                                <label for="feedback2_1">
                                    <input class="radio" type="radio" name="happy_status" id="feedback2_1" value="1"
                                        required>
                                    <span>😐</span>
                                </label>
                            </div>



                            <div class="item">
                                <label for="feedback2_2">
                                    <input class="radio" type="radio" name="happy_status" id="feedback2_2" value="2">
                                    <span>😁</span>
                                </label>
                            </div>

                            <div class="item">
                                <label for="feedback2_3">
                                    <input class="radio" type="radio" name="happy_status" id="feedback2_3" value="3">
                                    <span>😊</span>
                                </label>
                            </div>

                        </div>
                        {{-- <button type="submit" class="btn btn-success  offset-5 mt-3">Submit</button> --}}
                    </div>
                </div>



                <div style="overflow:auto;">
                    <div class="text-center">
                        <button type="button" id="prevBtn" onclick="nextPrev(-1)">Previous</button>
                        <button type="button" id="nextBtn" onclick="nextPrev(1)">Next</button>
                    </div>
                </div>
                <!-- Circles which indicates the steps of the form: -->
                <div style="text-align:center;margin-top:40px;">
                    <span class="step"></span>
                    <span class="step"></span>
                    <span class="step"></span>
                    {{-- <span class="step"></span> --}}
                </div>

            </form>
        </section>

    </main><!-- End #main -->



    <!-- ======= Footer ======= -->
    <footer id="footer" class="footer">





        <div class="container">
            <div class="copyright">
                &copy; Copyright <strong><span>Kolkata Traffic Police</span></strong>. All Rights Reserved
            </div>

        </div>
    </footer><!-- End Footer -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    @include('web-came.layout.footer_css_js')

    <script>
        var currentTab = 0; // Current tab is set to be the first tab (0)
        showTab( currentTab ); // Display the current tab

        function showTab( n ) {
            // This function will display the specified tab of the form...
            var x = document.getElementsByClassName( "tab" );
            x[ n ].style.display = "block";
            //... and fix the Previous/Next buttons:
            if ( n == 0 ) {
                document.getElementById( "prevBtn" ).style.display = "none";
            } else {
                document.getElementById( "prevBtn" ).style.display = "inline";
            }
            if ( n == ( x.length - 1 ) ) {
                document.getElementById( "nextBtn" ).innerHTML = "Submit";
            } else {
                document.getElementById( "nextBtn" ).innerHTML = "Next";
            }
            //... and run a function that will display the correct step indicator:
            fixStepIndicator( n )
        }

        function nextPrev( n ) {
            // This function will figure out which tab to display
            var x = document.getElementsByClassName( "tab" );
            // Exit the function if any field in the current tab is invalid:
            if ( n == 1 && !validateForm() ) return false;
            // Hide the current tab:
            x[ currentTab ].style.display = "none";
            // Increase or decrease the current tab by 1:
            currentTab = currentTab + n;
            // if you have reached the end of the form...
            if ( currentTab >= x.length ) {
                // ... the form gets submitted:
                document.getElementById( "regForm" ).submit();
                return false;
            }
            // Otherwise, display the correct tab:
            showTab( currentTab );
        }

        function validateForm() {
            // This function deals with validation of the form fields
            var x, y, i, valid = true;
            x = document.getElementsByClassName( "tab" );
            y = x[ currentTab ].getElementsByTagName( "input" );
            // A loop that checks every input field in the current tab:
            for ( i = 0; i < y.length; i++ ) {
                // If a field is empty...
                if ( y[ i ].value == "" ) {
                    // add an "invalid" class to the field:
                    y[ i ].className += " invalid";
                    // and set the current valid status to false
                    valid = false;
                }
            }
            // If the valid status is true, mark the step as finished and valid:
            if ( valid ) {
                document.getElementsByClassName( "step" )[ currentTab ].className += " finish";
            }
            return valid; // return the valid status
        }

        function fixStepIndicator( n ) {
            // This function removes the "active" class of all steps...
            var i, x = document.getElementsByClassName( "step" );
            for ( i = 0; i < x.length; i++ ) {
                x[ i ].className = x[ i ].className.replace( " active", "" );
            }
            //... and adds the "active" class on the current step:
            x[ n ].className += " active";
        }

    </script>

    <script type="text/javascript">
        $( document ).ready( function () {

        } )



        /*$.get( "http://ipinfo.io", function ( response ) {
            $( "#ip" ).val( response.ip );
        }, "jsonp" );*/

        window.onload = function () {
            var script = document.createElement( "script" );
            script.type = "text/javascript";
            script.src = "https://api.ipify.org?format=jsonp&callback=DisplayIP";
            document.getElementsByTagName( "head" )[ 0 ].appendChild( script );
        };

        function DisplayIP( response ) {

            $( "#ip" ).val( response.ip );
            //document.getElementById("ip").innerHTML = "Your IP Address is " + response.ip;
        }

    </script>
</body>

</html>
