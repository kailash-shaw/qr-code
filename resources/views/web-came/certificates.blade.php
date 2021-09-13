<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Kolkata Traffic Police</title>
    <meta content="" name="description">

    <meta content="" name="keywords">

    @include('web-came.layout.header_css_js')




    <style type="text/css" media="screen">
        body {
            text-align: center;
        }

    </style>

    <style>
        /* #qrcode img {
            width: 200px;
            position: absolute;

            top: 150px;
            right: 150;
            z-index: 99999999;
        } */

    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/paper-css/0.3.0/paper.css">

    <style>
        @page {
            size: A5
        }

    </style>

</head>

<body>


    <input class="btn btn-success" type="button" onclick="printDiv('printableArea')" value="Print" />
    <a href="{{ url('/') }}" class="btn btn-danger">Back</a>


    <page size="A5" id="printableArea" class="A5">
        <div class="tophold">
            <div class="certihold">

                <div class="headerhold"><img src="{{ asset('kp') }}/assets/img/kp.png" alt="" class="logokp"><img
                        src="{{ asset('kp') }}/assets/img/tra.png" alt="" class="logotra"></div>
                <div class="hostname">{{ $user->first_name }} {{ $user->last_name }} </div>
                <div class="drihold">
                    <div class="driverphoto"><img src="{{ $user->profile_pic }}" alt="{{ $user->profile_pic }}"></div>
                    <div class="codehold">
                        {{-- <div id="qrcode"></div> --}}


                        <div id="qrcode" style="width:135px; height:100px; margin-top:15px;"></div>


                    </div>
                </div>
            </div>
        </div>
        <div class="middledrive"><img src="{{ asset('kp') }}/assets/img/blueline.jpg" alt=""></div>
        <div class="bottompart"><img src="{{ asset('kp') }}/assets/img/bottompart.jpg" alt=""></div>

    </page>

    <div class="codehold">
        <div id="qrcode"></div>
    </div>

    {{-- <div id="qrcode"></div> --}}

    <input type="hidden" name="url" id="url" value="{{ $url }}">









    @include('web-came.layout.footer_css_js')



    {{-- <script type="text/javascript" src="{{ asset('QRCode/qr_code')}}/qrcode.js">
    </script>
    <script type="text/javascript" src="{{ asset('QRCode/qr_code')}}/html5-qrcode.js">
    </script> --}}

    {{-- <script type="text/javascript" src="{{ asset('QRCode')}}/jquery.min.js">
    </script> --}}
    <script type="text/javascript" src="{{ asset('QRCode')}}/qrcode.js">
    </script>





    <script type="text/javascript">
        var qrcode = new QRCode( document.getElementById( "qrcode" ), {
            width: 100,
            height: 100,
            colorDark: "#000000",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        } );

        function makeCode() {
            var elText = document.getElementById( "url" );
            // alert( elText.value )
            if ( !elText.value ) {
                alert( "Input a text" );
                elText.focus();
                return;
            }

            qrcode.makeCode( elText.value );
        }

        makeCode();




        // function updateQRCode( text ) {

        //     var element = document.getElementById( "qrcode" );

        //     var bodyElement = document.body;
        //     if ( element.lastChild )
        //         element.replaceChild( showQRCode( text ), element.lastChild );
        //     else
        //         element.appendChild( showQRCode( text ) );

        // }

        // updateQRCode( '{{ $url }}' );



        function printDiv( divName ) {
            var printContents = document.getElementById( divName ).innerHTML;
            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;

            window.print();

            document.body.innerHTML = originalContents;
        }

    </script>



</body>

</html>
