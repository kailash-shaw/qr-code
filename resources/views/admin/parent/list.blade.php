@extends('admin.layout.blank')


@section('inline_css')

@endsection

@section('page_title')
Driver List
@endsection

@section('page_heading')
<div class="row">
    <div class="col-8 col-sm-9 list-heading">
        <h3 class="mt-2">
            Driver List
        </h3>
    </div>

    {{-- <div class="col-4 col-sm-3 text-right"><a data-toggle="tooltip" data-placement="right" title="Add"
            href="{{route('admin.driver.create')}}" class="btn btn-outline-dark mt-2">
    <i class="fa fa-lg fa-plus-circle "></i> Add
    </a>
</div> --}}
</div>
@endsection


@section('content')

<div class="card mb-4">

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered" id="groupMaster" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="10px">SL</th>
                        <th class="">Name</th>
                        <th width="70px" class="text-center">Phone</th>
                        <th width="100px" class=" text-center">Address</th>
                        {{-- <th width="70px" class="text-center">District</th> --}}
                        {{-- <th width="70px" class="text-center">state</th> --}}
                        <th width="70px" class="text-center">Pincode</th>
                        <th width="70px" class=" text-center">Vehicle code</th>
                        <th width="70px" class="text-center">License No.</th>

                        <th width="70px" class="text-center">Created Date</th>
                        <th width="80px" class="text-nowrap dt-action text-center">Action</th>
                    </tr>
                </thead>

                <tbody></tbody>


            </table>
        </div>
    </div>
</div>
@endsection


@push('inline_js')
<!--:- add js code -:---->
<script>
    $( function () {
        $( '#groupMaster' ).DataTable( {
            processing: true,
            serverSide: true,
            language: {
                "emptyTable": "No data available in table.",
                "zeroRecords": "No matching records found."
            },
            ajax: {
                url: '{{ route("admin.driver.index") }}?ajaxData=1',
                method: 'get',
                headers: {
                    'X-CSRF-TOKEN': $( 'meta[name="csrf-token"]' ).attr( 'content' )
                }
            },
            "pageLength": 25,
            "order": [
                // [0, 'desc'],

            ],
            "columnDefs": [ {
                'orderable': false,
                'targets': [ 0, 6 ]
            } ],
            columns: [ {
                    data: 'DT_RowIndex',
                    name: 'users.id',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'phone',
                    name: 'phone'
                },
                {
                    data: 'address',
                    name: 'address'
                },
                // {
                //     data: 'district',
                //     name: 'district'
                // },
                // {
                //     data: 'state',
                //     name: 'state'
                // },
                {
                    data: 'pincode',
                    name: 'pincode'
                },
                {
                    data: 'vehicle_code',
                    name: 'vehicle_code'
                },

                {
                    data: 'license',
                    name: 'license'
                },


                {
                    data: 'created_at',
                    name: 'created_at'
                },

                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }

            ],
            fnDrawCallback: function () {
                if ( $( this ).find( '.dataTables_empty' ).length == 1 ) {
                    $( 'th' ).hide();
                    $( '#groupMaster_info' ).hide();
                    $( '#groupMaster_paginate' ).hide();
                    $( '.dataTables_empty' ).css( {
                        "border-top": "1px solid #111"
                    } );

                } else {
                    $( 'th' ).show();
                    $( '#groupMaster_info' ).show();
                    $( '#groupMaster_paginate' ).show();
                }
            }
        } );
    } );



    function destroyCategory( id ) {

        const delete_url = $( id ).data( 'href' );
        const swalWithBootstrapButtons = Swal.mixin( {
            customClass: {
                confirmButton: 'btn btn-primary m-r-5',
                cancelButton: 'btn btn-info'
            },
            buttonsStyling: true
        } );

        swalWithBootstrapButtons.fire( {
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            type: 'warning',
            showCancelButton: true,
            allowOutsideClick: false,
            allowEscapeKey: false,
            confirmButtonText: '<i class="fa fa-lg fa-trash"></i> Yes, delete it!',
            cancelButtonText: '<i class="fa fa-lg  fa-arrow-alt-circle-left"></i> No, cancel!',
            reverseButtons: true,
            background: '#fff ',
            backdrop: `rgb(240 242 255 / 70%)`,
            confirmButtonColor: '#2a41e8',
            cancelButtonColor: '#17a2b8',
        } ).then( ( result ) => {
            if ( result.value ) {
                const csrf_token = $( 'meta[name="csrf-token"]' ).attr( 'content' );
                $.ajax( {
                    type: 'DELETE',
                    url: delete_url,
                    cache: false,
                    headers: {
                        'X-CSRF-TOKEN': $( 'meta[name="csrf-token"]' ).attr( 'content' )
                    },
                    success: ( data ) => {
                        swalWithBootstrapButtons.fire(
                            'Deleted!',
                            `You've successfully deleted the content.`,
                            'success'
                        )
                        refreshDataTable()
                    }
                } )
            } else if (
                /* Read more about handling dismissals below */
                result.dismiss === Swal.DismissReason.cancel
            ) {
                // swalWithBootstrapButtons.fire(
                //     'Cancelled',
                //     'Your imaginary file is safe :)',
                //     'error'
                // )
            }
        } )


    };


    function refreshDataTable() {
        $( '#groupMaster' ).DataTable().ajax.reload();
    }

</script>
@endpush
