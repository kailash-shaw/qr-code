<!DOCTYPE html>
<html>

<head>
    <title>How to Generate QR Code in Laravel 8? - ItSolutionStuff.com</title>

    <script src="{{ asset('QRCode/html5-qrcode.min.js') }}"></script>
</head>

<body>

    <div class="visible-print text-center">
        <h1>Laravel 8 - QR Code Generator Example</h1>

        <div style="width: 500px" id="reader"></div>

        <p>example by ItSolutionStuf.com.</p>
    </div>

    <script>
        /*
        function onScanSuccess( decodedText, decodedResult ) {
            // Handle on success condition with the decoded text or result.
            console.log( `Scan result: ${decodedText}`, decodedResult );
        }

        var html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", {
                fps: 10,
                qrbox: 250
            } );
        html5QrcodeScanner.render( onScanSuccess );




        var html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", {
                fps: 10,
                qrbox: 250
            } );

        function onScanSuccess( decodedText, decodedResult ) {
            // Handle on success condition with the decoded text or result.
            console.log( `Scan result: ${decodedText}`, decodedResult );
            // ...
            html5QrcodeScanner.clear();
            // ^ this will stop the scanner (video feed) and clear the scan area.
        }

        html5QrcodeScanner.render( onScanSuccess );

*/


        function onScanSuccess( decodedText, decodedResult ) {
            // Handle on success condition with the decoded text or result.
            console.log( `Scan result: ${decodedText}`, decodedResult );
        }

        function onScanError( errorMessage ) {
            // handle on error condition, with error message
        }

        var html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", {
                fps: 10,
                qrbox: 250
            } );
        html5QrcodeScanner.render( onScanSuccess, onScanError );

    </script>
</body>

</html>
