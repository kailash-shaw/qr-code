<?php
//index.php

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Kolkata Traffic Police</title>
    <meta content="" name="description">

    <meta content="" name="keywords">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.8.2/css/bulma.min.css">
    @include('web-came.layout.header_css_js')

    <style>
        .modal {
            position: fixed;
            top: 0px !important;
            left: 0px;
            z-index: 999999999999999;
            display: none;
            width: 99% !important;
            height: 650px !important;
            overflow: scroll;
            outline: 0;
            margin-left: -13px;
            padding: 0px !important;
        }

        @media (max-width:576px) {
            .cropper-bg {
                width: 368px !important;
            }
        }

    </style>

</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="header">
        <div class="container-fluid container-xl align-items-center justify-content-between">

            <a href="{{ url('/') }}" class="logo align-items-center">
                <img src="{{ asset('kp') }}/assets/img/logo.png" alt="">
                <h1>KOLKATA TRAFFIC POLICE</h1>
                <h4>Auto Driver Assessment Programme</h4>
            </a>



        </div>
    </header><!-- End Header -->

    <!-- ======= Hero Section ======= -->
    <!-- End Hero -->

    <main id="main">



        <section class="contact">


            <div class="container">
                <div class="col-md-12">
                    <section class="section">
                        <div class="container">
                            <div class="columns">
                                <div class="column is-four-fifths">
                                    <h1 class="title">
                                        Take Picture
                                    </h1>
                                    <video autoplay id="video"></video>




                                    <button class="button is-hidden" id="btnPlay">
                                        <span class="icon is-small">
                                            <i class="fas fa-play"></i>
                                        </span>
                                    </button>
                                    <button class="button" id="btnPause">
                                        <span class="icon is-small">
                                            <i class="fas fa-pause"></i>
                                        </span>
                                    </button>
                                    <button class="button is-success" id="btnScreenshot">
                                        <span class="icon is-small">
                                            <i class="fas fa-camera"></i>
                                        </span>
                                    </button>
                                    <button class="button" id="btnChangeCamera">
                                        <span class="icon">
                                            <i class="fas fa-sync-alt"></i>
                                        </span>
                                        <span>Switch camera</span>
                                    </button>
                                </div>
                                <!--
                                <div class="column">
                                    {{-- <h2 class="title">Screenshots</h2> --}}
                                    <div id="screenshots">
                                        {{-- <img src="" alt="" height="250px" width="250px"> --}}
                                    </div>
                                </div>
-->
                            </div>
                        </div>
                    </section>



                    <canvas class="is-hidden" id="canvas"></canvas>


                </div>
                <div class="row gy-4">



                    <div class="col-lg-12 col-md-12">
                        <form action="{{ route('uploadeData') }}" method="post" class="php-email-form"
                            enctype="multipart/form-data" id="frm">
                            @csrf
                            <div class="row gy-4">

                                <div class="col-md-12">
                                    <div class="image_area">

                                        <label for="upload_image">
                                            {{-- <img src="{{ asset('kp') }}/upload/user.png" id="uploaded_image"
                                            class="img-responsive img-circle" /> --}}


                                            <img id="uploaded_image" class="img-responsive img-circle"
                                                src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAfQAAAH0CAIAAABEtEjdAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAAyZpVFh0WE1MOmNvbS5hZG9iZS54bXAAAAAAADw/eHBhY2tldCBiZWdpbj0i77u/IiBpZD0iVzVNME1wQ2VoaUh6cmVTek5UY3prYzlkIj8+IDx4OnhtcG1ldGEgeG1sbnM6eD0iYWRvYmU6bnM6bWV0YS8iIHg6eG1wdGs9IkFkb2JlIFhNUCBDb3JlIDUuNi1jMTM4IDc5LjE1OTgyNCwgMjAxNi8wOS8xNC0wMTowOTowMSAgICAgICAgIj4gPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4gPHJkZjpEZXNjcmlwdGlvbiByZGY6YWJvdXQ9IiIgeG1sbnM6eG1wPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvIiB4bWxuczp4bXBNTT0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wL21tLyIgeG1sbnM6c3RSZWY9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9zVHlwZS9SZXNvdXJjZVJlZiMiIHhtcDpDcmVhdG9yVG9vbD0iQWRvYmUgUGhvdG9zaG9wIENDIDIwMTcgKFdpbmRvd3MpIiB4bXBNTTpJbnN0YW5jZUlEPSJ4bXAuaWlkOkY0NTUzQTYzRDkwMTExRUJBRUI5OTc4NEM5OEVDQTg0IiB4bXBNTTpEb2N1bWVudElEPSJ4bXAuZGlkOkY0NTUzQTY0RDkwMTExRUJBRUI5OTc4NEM5OEVDQTg0Ij4gPHhtcE1NOkRlcml2ZWRGcm9tIHN0UmVmOmluc3RhbmNlSUQ9InhtcC5paWQ6RjQ1NTNBNjFEOTAxMTFFQkFFQjk5Nzg0Qzk4RUNBODQiIHN0UmVmOmRvY3VtZW50SUQ9InhtcC5kaWQ6RjQ1NTNBNjJEOTAxMTFFQkFFQjk5Nzg0Qzk4RUNBODQiLz4gPC9yZGY6RGVzY3JpcHRpb24+IDwvcmRmOlJERj4gPC94OnhtcG1ldGE+IDw/eHBhY2tldCBlbmQ9InIiPz43cE5WAAC4kElEQVR42ux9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SaksKs6AxM3zqCaq45zRkHRvu/h3zWS255lqDST4u/vHuuZOVUzazoWp9M+gG3z44YdoHCYNRS9iuCQt5Zdffnn27FmzWWRDXUWBg5roAmuWHVRCzQUC+u677zZs2IC3FMckNS8vL65WHTp06LBhw3AZ3mfZxMPF495MycnRCcciZGFR69TL1m83F8WVly9fRjuAudLS0phfAZ+yZSCtgpubW6lSpfCJP7kRnUlqTI9ualiOFbiy393d3byYpZI9UlwKaChaJlQHDYJuMHz4cPSW+fPnM+2EsDyuWbNmTc+ePR977DGcYW+hgNAQeCV3RR5B1BbZZ9OmTVOmTDHFGs7zhWzevPnDDz9M1SYil9+iP8el6iVZboRNyMvca4J63By7JDoQFRUFvXnixIlTp05hBHPFAX7rRrH8thSYFSpUqFixYq1aterVq1enTp0aNWrgDKwjGgpNBwPAIt3ugOUIQcFJFlJ2vHNBDyd97mJyWHiM5B555JFjx47t378frYqxXXp6OmuH6z/99NOGDRveeeed+BbXOokmUCi5K/JCjgk7g8jmzp179OhRemOEvLhc5f777+/SpYuoMJGlfPNdjdxJIuRllA00JHxqOcI3weNg8MOHDx86dCg8PJyzx1JlVpBpjW08zirbtoeV5opxICwszJZW89577/X39wfp16xZs2rVqjAAYHycl1gj0CKfQsmSJV1Q3tLMc8iCQrIpYBQ7deo0evRokHtCQgLqAltFeY72P3PmzLx581q2bOnr68unoMxeQKETqgUVaWlpVJRfffXVo48+ysVKdFMI9QcGBk6ePLlKlSoi0vkOu+bsH2ndRiWoZkpKyrfffnvx4kWIzePHj4PTITa5u4hU2UbWtqqJS50zzwwPtWlt+mHkSk7GCtGXKVMGir5+/fp169YtX778gAEDwPIFYhWYBMzIFDo7Q0RExD//+c8lS5bQxyV+eS6AgH4fP358tk9EUWCQqSiYoBN57969bdu2JftwClFWpkBvrlixQqJKCDkmOboswOlHjhyZPn16UFAQqgPJbLq5bVL9d/SLo02yvZiTtOQ+Xmaqb/wJHrctCMD1aGpcNnDgwC+//BJiPykpyfX7CSfebc8d3aN27dpW1larrB0zWDRr1mznzp36lhVoKLkXYEDAPvnkk3wnyUr4BAlSpD/++OO4AJdB+Zrf4uvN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" />


                                            <div class="overlay">
                                                <div class="text">Upload Driver Photo</div>
                                            </div>
                                            <input type="file" name="image" accept="image/*" class="image"
                                                id="upload_image" style="display:none" />
                                        </label>

                                    </div>
                                </div>


                                <div class="col-md-4">
                                    <label for="exampleInputEmail1" class="form-label">Enter First Name</label>
                                    <input type="text" name="first_name" id="first_name" value="" class=" form-control"
                                        required>

                                </div>

                                <div class="col-md-4">
                                    <label for="exampleInputEmail1" class="form-label">Enter Last Name</label>
                                    <input type="text" name="last_name" id="last_name" value="" class=" form-control"
                                        required>

                                </div>

                                <div class="col-md-4">
                                    <label for="exampleInputEmail1" class="form-label">Enter Phone Number</label>
                                    <input type="number" name="phone" value="" id="phone" class="form-control"
                                        data-format="+1 (ddd) ddd-dddd" required>
                                </div>

                                <div class="col-md-12">
                                    <label for="exampleInputEmail1" class="form-label">Enter Address</label>
                                    <textarea class="form-control" id="address" rows="3" name="address"
                                        required></textarea>
                                </div>
                                <div class="col-md-4">
                                    <label for="exampleInputEmail1" class="form-label">Select District</label>
                                    <select class="form-select" aria-label="Default select example" name="district"
                                        id="district" required>
                                        <option value="Alipurduar">Alipurduar</option>
                                        <option value="Bankura">Bankura</option>
                                        <option value="Birbhum">Birbhum</option>
                                        <option value="Cooch Behar">Cooch Behar</option>
                                        <option value="Dakshin Dinajpur">Dakshin Dinajpur</option>
                                        <option value="Darjeeling">Darjeeling</option>
                                        <option value="Hooghly">Hooghly</option>
                                        <option value="Howrah">Howrah</option>
                                        <option value="Jalpaiguri">Jalpaiguri</option>
                                        <option value="Jhargram">Jhargram</option>
                                        <option value="Kalimpong">Kalimpong</option>
                                        <option value="Kolkata">Kolkata</option>
                                        <option value="Maldah">Maldah</option>
                                        <option value="Murshidabad">Murshidabad</option>
                                        <option value="Nadia">Nadia</option>
                                        <option value="North 24 Parganas">North 24 Parganas</option>
                                        <option value="Paschim Medinipur">Paschim Medinipur</option>
                                        <option value="Paschim Bardhaman">Paschim Bardhaman</option>
                                        <option value="Purba Bardhaman">Purba Bardhaman</option>
                                        <option value="Purba Medinipur">Purba Medinipur</option>
                                        <option value="Purulia">Purulia</option>
                                        <option value="South 24 Parganas">South 24 Parganas</option>
                                        <option value="Uttar Dinajpur">Uttar Dinajpur</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="exampleInputEmail1" class="form-label">Select State</label>
                                    <select class="form-select" aria-label="Default select example" name="state"
                                        id="state" required>
                                        <option value="West Bengal" select>West Bengal</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="exampleInputEmail1" class="form-label">Enter Pincode</label>
                                    <input type="text" name="pincode" id="pincode" value="" class=" form-control"
                                        required>

                                </div>
                                <div style="margin-top: 15px;">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <label for="exampleInputEmail1" class="form-label">Select Vehicle
                                                Code</label>
                                            <select class="form-select vehicle_code" name="vehicle_code[]" required>
                                                <option value="" selected>Select Vehicle Code
                                                </option>
                                                <option value="mgv">MGV</option>
                                                <option value="lmv">LMV</option>
                                                <option value="hmv">HMV</option>
                                                <option value="hgmv">HGMV</option>
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <label for="exampleInputEmail1" class="form-label">Enter Driving license
                                                no</label>
                                            <input type="text" class="form-control" name="license[]" required value="">
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" id="addRow" class="btn btn-light"><span
                                                    class="fa fa-plus"></span></button>
                                        </div>
                                    </div>


                                    <div id="newRow"></div>

                                </div>







                                <div class="col-md-12 text-center">
                                    <div class="loading">Loading</div>
                                    <div class="error-message"></div>
                                    <div class="sent-message">The data submitted successfully. Thank you!</div>

                                    {{-- <button type="submit" id="btnSubmit">Submit</button> --}}
                                    <a class="btn btn-warning btn-block btn-block" id="btnSubmit1">Submit</a>
                                </div>

                            </div>
                        </form>

                    </div>

                </div>







            </div>

        </section><!-- End Contact Section -->


        <div class="row">
            <div class="container">
                <div class="modal fade mt-3" id="modal" tabindex="-1" role="dialog" aria-labelledby="modalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Crop Image Before Upload</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="img-container">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <img src="" id="sample_image" />
                                        </div>
                                        <div class="col-md-4">
                                            <div class="preview"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer pull-left">
                                <button type="button" id="crop" class="btn btn-primary">Crop</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                                    style="margin-right: 15px;">Cancel</button>


                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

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
        ( function () {
            if (
                !"mediaDevices" in navigator ||
                !"getUserMedia" in navigator.mediaDevices
            ) {
                alert( "Camera API is not available in your browser" );
                return;
            }

            // get page elements
            const video = document.querySelector( "#video" );
            const btnPlay = document.querySelector( "#btnPlay" );
            const btnPause = document.querySelector( "#btnPause" );
            const btnScreenshot = document.querySelector( "#btnScreenshot" );
            const btnChangeCamera = document.querySelector( "#btnChangeCamera" );
            const screenshotsContainer = document.querySelector( "#screenshots" );
            const canvas = document.querySelector( "#canvas" );
            const devicesSelect = document.querySelector( "#devicesSelect" );

            var image = document.getElementById( 'sample_image' );
            var $modal = $( '#modal' );
            // video constraints
            const constraints = {
                video: {
                    width: {
                        min: 1280,
                        ideal: 1920,
                        max: 2560,
                    },
                    height: {
                        min: 720,
                        ideal: 1080,
                        max: 1440,
                    },
                },
            };

            // use front face camera
            let useFrontCamera = true;

            // current video stream
            let videoStream;

            // handle events
            // play
            btnPlay.addEventListener( "click", function () {
                video.play();
                btnPlay.classList.add( "is-hidden" );
                btnPause.classList.remove( "is-hidden" );
            } );

            // pause
            btnPause.addEventListener( "click", function () {
                video.pause();
                btnPause.classList.add( "is-hidden" );
                btnPlay.classList.remove( "is-hidden" );
            } );

            // take screenshot
            btnScreenshot.addEventListener( "click", function () {
                const img = document.createElement( "img" );
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                canvas.getContext( "2d" ).drawImage( video, 0, 0 );
                img.src = canvas.toDataURL( "image/png" );
                // screenshotsContainer.prepend( img );
                // var done = function ( url ) {
                image.src = canvas.toDataURL( "image/png" );

                video.pause();
                btnPause.classList.add( "is-hidden" );
                btnPlay.classList.remove( "is-hidden" );


                $modal.modal( 'show' );
                // };

                // $( '#uploaded_image' ).attr( 'src', canvas.toDataURL( "image/png" ) );
            } );

            // switch camera
            btnChangeCamera.addEventListener( "click", function () {
                useFrontCamera = !useFrontCamera;

                initializeCamera();
            } );

            // stop video stream
            function stopVideoStream() {
                if ( videoStream ) {
                    videoStream.getTracks().forEach( ( track ) => {
                        track.stop();
                    } );
                }
            }

            // initialize
            async function initializeCamera() {
                stopVideoStream();
                constraints.video.facingMode = useFrontCamera ? "user" : "environment";

                try {
                    videoStream = await navigator.mediaDevices.getUserMedia( constraints );
                    video.srcObject = videoStream;
                } catch ( err ) {
                    alert( "Could not access the camera" );
                }
            }

            initializeCamera();
        } )();

    </script>




    <script type="text/javascript">
        let index = 1;
        // add row
        $( "#addRow" ).click( function () {
            index++;
            var html = '';

            html += `<div class="row" id="inputFormRow">
                <div class="col-md-5">
                    <label for="exampleInputEmail${ index }" class="form-label">Select Vehicle
                        Code</label>
                    <select class="form-select vehicle_code" id="exampleInputEmail${ index }" name="vehicle_code[]">
                        <option value="" selected>Select Vehicle Code</option>
                        <option value="mgv">MGV</option>
                        <option value="lmv">LMV</option>
                        <option value="hvm">HMV</option>
                        <option value="hgmv">HGMV</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <label for="lic_no${ index }" class="form-label">Enter Driving license
                        no</label>
                    <input id="lic_no${ index }" type="text" class="form-control" name="license[]" value="">
                </div>
                <div class="col-md-2">
                    <button type="button" id="removeRow" class="btn btn-light btn-dark"><span class="fa fa-minus"></span></button>
                </div>
            </div>`;


            if ( index == 4 ) {
                $( "#addRow" ).hide();
            } else {
                $( "#addRow" ).show();
            }


            $( '#newRow' ).append( html );
        } );

        // remove row
        $( document ).on( 'click', '#removeRow', function () {

            index--;
            $( this ).closest( '#inputFormRow' ).remove();

            if ( index == 4 ) {
                $( "#addRow" ).hide();
            } else {
                $( "#addRow" ).show();
            }

        } );

    </script>






    <script>
        $( document ).ready( function () {

            var $modal = $( '#modal' );

            var image = document.getElementById( 'sample_image' );

            var cropper;

            $( '#upload_image' ).change( function ( event ) {
                var files = event.target.files;

                var done = function ( url ) {
                    image.src = url;
                    $modal.modal( 'show' );
                };

                if ( files && files.length > 0 ) {
                    reader = new FileReader();
                    reader.onload = function ( event ) {
                        done( reader.result );
                    };
                    reader.readAsDataURL( files[ 0 ] );
                }
            } );

            $modal.on( 'shown.bs.modal', function () {
                cropper = new Cropper( image, {
                    aspectRatio: 1,
                    viewMode: 3,
                    preview: '.preview'
                } );
            } ).on( 'hidden.bs.modal', function () {
                cropper.destroy();
                cropper = null;
            } );

            $( '#crop' ).click( function () {
                canvas = cropper.getCroppedCanvas( {
                    width: 400,
                    height: 400
                } );
                $modal.modal( 'hide' );
                $( '#uploaded_image' ).attr( 'src', canvas.toDataURL( "image/png" ) );
                /*canvas.toBlob( function ( blob ) {
                    url = URL.createObjectURL( blob );
                    var reader = new FileReader();
                    reader.readAsDataURL( blob );
                    reader.onloadend = function () {
                        var base64data = reader.result;
                        $.ajax( {
                            url: 'upload.php',
                            method: 'POST',
                            data: {
                                image: base64data
                            },
                            success: function ( data ) {
                                $modal.modal( 'hide' );
                                $( '#uploaded_image' ).attr( 'src', data );
                            }
                        } );
                    };
                } );*/
            } );

        } );







        $( document ).ready( function () {

            $( "#btnSubmit1" ).click( function ( event ) {
                event.preventDefault();

                var first_name = $( '#first_name' ).val();
                var last_name = $( '#last_name' ).val();
                var phone = $( '#phone' ).val();
                var address = $( '#address' ).val();
                var district = $( '#district' ).val();
                var state = $( '#state' ).val();
                var pincode = $( '#pincode' ).val();

                var license = $( "input[name='license[]']" )
                    .map( function () {
                        if ( $( this ).val() != '' ) {
                            return ( $( this ).val() ).toLowerCase();
                        }
                    } ).get();

                var vehicleCode = [];
                $.each( $( ".vehicle_code option:selected" ), function () {

                    if ( $( this ).val() != '' ) {
                        vehicleCode.push( ( $( this ).val() ).toLowerCase() );
                    }
                } );



                /***:- validation -:***/
                if ( first_name == '' ) {
                    $( '#first_name' ).focus();
                    alert( 'Please fill the first name.' );
                    $( 'html, body' ).scrollTop( $( "#first_name" ).offset().top );

                    return false;
                }
                if ( last_name == '' ) {
                    $( '#last_name' ).focus();
                    alert( 'Please fill the last name.' );
                    $( 'html, body' ).scrollTop( $( "#last_name" ).offset().top );

                    return false;
                }
                if ( phone == '' ) {
                    $( '#phone' ).focus();
                    alert( 'Please fill the phone number.' );
                    $( 'html, body' ).scrollTop( $( "#phone" ).offset().top );

                    return false;
                }
                if ( address == '' ) {
                    $( '#address' ).focus();
                    alert( 'Please fill the address.' );
                    $( 'html, body' ).scrollTop( $( "#address" ).offset().top );

                    return false;
                }
                if ( pincode == '' ) {
                    $( '#pincode' ).focus();
                    alert( 'Please fill the pincode.' );
                    $( 'html, body' ).scrollTop( $( "#pincode" ).offset().top );

                    return false;
                }
                if ( state == '' ) {
                    $( '#state' ).focus();
                    alert( 'Please select the state.' );
                    $( 'html, body' ).scrollTop( $( "#state" ).offset().top );

                    return false;
                }
                if ( district == '' ) {
                    $( '#district' ).focus();
                    alert( 'Please select the state.' );
                    $( 'html, body' ).scrollTop( $( "#district" ).offset().top );

                    return false;
                }
                if ( vehicleCode == '' ) {
                    $( '#vehicle_code' ).focus();
                    alert( 'Please select the vehicle code.' );
                    $( 'html, body' ).scrollTop( $( "#vehicle_code" ).offset().top );

                    return false;
                }
                if ( license == '' ) {
                    $( '#license' ).focus();
                    alert( 'Please select the license number.' );
                    $( 'html, body' ).scrollTop( $( "#license" ).offset().top );

                    return false;
                }

                /***:- file part -:***/
                var file = document.getElementById( "uploaded_image" ).src;
                var formdata = new FormData();
                formdata.append( "base64image", file );

                // If you want to add an extra field for the FormData
                formdata.append( "first_name", $( '#first_name' ).val() );
                formdata.append( "last_name", $( '#last_name' ).val() );
                formdata.append( "phone", $( '#phone' ).val() );
                formdata.append( "address", $( '#address' ).val() );
                formdata.append( "district", $( '#district' ).val() );
                formdata.append( "state", $( '#state' ).val() );
                formdata.append( "pincode", $( '#pincode' ).val() );
                formdata.append( "vehicle_code", vehicleCode.toString() );
                formdata.append( "license", license );

                $( "#btnSubmit" ).prop( "disabled", true );

                const csrf_token = $( 'meta[name="csrf-token"]' ).attr( 'content' );
                $.ajax( {
                    type: "POST",
                    enctype: 'multipart/form-data',
                    url: "{{ route('uploadeData') }}",
                    data: formdata,
                    processData: false,
                    contentType: false,
                    cache: false,
                    timeout: 800000,
                    headers: {
                        'X-CSRF-TOKEN': $( 'meta[name="csrf-token"]' ).attr( 'content' )
                    },
                    success: function ( data ) {
                        console.log( "SUCCESS : ", data );
                        if ( data.status ) {
                            window.location.href = `${data.url}`;
                        } else {
                            alert( `${data.msg}` )
                        }
                        $( "#btnSubmit" ).prop( "disabled", false );

                    },
                    error: function ( e ) {

                        // $( "#output" ).text( e.responseText );
                        console.log( "ERROR : ", e );
                        alert( JSON.stringify( e ) )
                        $( "#btnSubmit" ).prop( "disabled", false );

                    }
                } );

            } );

        } );

    </script>







</body>

</html>
