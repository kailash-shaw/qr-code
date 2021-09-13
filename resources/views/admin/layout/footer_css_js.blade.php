 {{-- <script src="https://code.jquery.com/jquery-3.4.1.min.js" crossorigin="anonymous"></script> --}}
 {{--
 <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js" crossorigin="anonymous">
 </script> --}}
 {{-- <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script> --}}
 {{-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script> --}}


 <script src="{{url('assets/jQuery/js')}}/jquery-3.4.1.min.js" crossorigin="anonymous"></script>
 <script src="{{url('assets/bootstrap')}}/js/bootstrap.bundle.min.js" crossorigin="anonymous">
 </script>
 <script src="{{url('/')}}/dist/js/scripts.js"></script>
 <script src="{{url('assets/bootstrap-dataTable/js')}}/jquery.dataTables.min.js" crossorigin="anonymous"></script>
 <script src="{{url('assets/bootstrap-dataTable/js')}}/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
 <script src="{{url('assets/sweet-alert/js')}}/sweetalert2@9.js"></script>



 <script src="{{url('/')}}/dist/assets/plugins/bootstrap-notify/bootstrap-notify.min.js"></script>
 <script>
     $( document ).ready( function () {
         setTimeout( () => {
             $( '[data-toggle="tooltip"]' ).tooltip();
         }, 2000 );
     } );


     function AutoGeneratePassword() {
         var length = 8,
             charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789",
             retVal = "";
         for ( var i = 0, n = charset.length; i < length; ++i ) {
             retVal += charset.charAt( Math.floor( Math.random() * n ) );
         }
         return retVal;
     }
     $( function () {
         $( '#pwdToggle' ).on( 'click', function () {
             if ( $( '#pwd' ).attr( 'type' ) == 'password' ) {
                 $( '#pwd' ).attr( 'type', 'text' );
                 $( this ).find( '.fa' ).addClass( 'fa-eye-slash' ).removeClass( 'fa-eye' );
             } else {
                 $( '#pwd' ).attr( 'type', 'password' );
                 $( this ).find( '.fa' ).addClass( 'fa-eye' ).removeClass( 'fa-eye-slash' );
             }
         } );
         $( '#autoPWD' ).on( 'click', function () {
             $( '#pwd' ).val( AutoGeneratePassword() );
         } );
     } );

 </script>
