@extends('admin.layout.blank')


@section('inline_css')

@endsection

@section('page_title')
Driver Score
@endsection

@section('page_heading')
<h3 class="mt-2">
    Driver Score
</h3>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item">Dashboard</li>
    <li class="breadcrumb-item "><a href="{{ route('admin.driver.index') }}">Driver List</a></li>
    <li class="breadcrumb-item active">{{ isset($data)?'Driver Score':'Create New' }}</li>
</ol>
@endsection


@section('content')

<div class="row">
    <!-- begin col-6 -->
    <div class="col-lg-12">
        <!-- begin panel -->
        <div class="panel panel-primary" data-sortable-id="form-stuff-1">
            <!-- begin panel-heading -->
            <div class="panel-heading">
                {{-- @if ($errors->any())

                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                @endforeach
                </ul>
            </div>
            @endif --}}

        </div>
        <!-- end panel-heading -->
        <!-- begin panel-body -->
        <div class="panel-heading">


            {{-- @dump($data) --}}



            <div class=" form-group row m-b-15">
                <label class="col-form-label col-md-4">

                    <img src="{{$data[0]->profile_pic   }}" alt="{{ $data[0]->profile_pic }}" width="150">
                </label>


            </div>
            <div class="form-group row m-b-15">

                <div class="col-md-3">
                    <label class="col-form-label">Name: <strong> {{ $data[0]->first_name }}
                            {{ $data[0]->last_name }}</strong>
                    </label>

                </div>
                <div class="col-md-2">
                    <label class="col-form-label">Phone: <strong>{{ $data[0]->phone }}</strong></label>
                </div>

                <div class="col-md-4">
                    <label class="col-form-label">Address : <strong>{{ $data[0]->address }}</strong></label>

                </div>
                <div class="col-md-3">
                    <label class="col-form-label">District : <strong>{{ $data[0]->district }}</strong></label>

                </div>
                <div class="col-md-3">
                    <label class="col-form-label">State : <strong>{{ $data[0]->state }}</strong></label>

                </div>
                <div class="col-md-2">
                    <label class="col-form-label">Pincode : <strong>{{ $data[0]->pincode }}</strong></label>

                </div>



                <div class="col-md-6">
                    <label class="col-form-label">Vehicle Code : <strong>{{ $data[0]->vehicle_code }}</strong></label>
                </div>


            </div>


            <div class="form-group row m-b-15">


                <div class="col-md-9">
                    <label class="col-form-label">License No. : <strong>{{ $data[0]->license }}</strong></label>
                </div>



                <div class="col-md-3">
                    @php
                    $score=0;
                    @endphp
                    @foreach ($data[0]->feedbackList as $item)


                    @php
                    $score+=$item->driving_status +$item->happy_status;
                    @endphp

                    @endforeach

                    <label class="col-form-label">Total Score :<strong>{{  $score }}</strong></label>

                </div>

            </div>



        </div>
        <div class="card-body">

            <div class="table-responsive">
                <a class="btn btn-success pull-left" href="{{ url('admin/download-feedback',encodeC($data[0]->id)) }}">
                    <span class="fa fa-download"></span>
                    Export Feedback
                </a>

                {{-- <span data-href="{{ url('admin/download-feedback',encodeC($data[0]->id)) }}" id="export"
                class="btn btn-success btn-sm" onclick="exportTasks(this);">Export</span> --}}




                <table class="table table-bordered" id="groupMaster" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="100px" class="text-nowrap dt-status text-center">Rider IP Address
                            </th>

                            <th width="70px" class="text-nowrap">Vehicle Type</th>
                            <th width="70px" class="text-nowrap">Driving Score</th>

                            <th width="70px" class="text-nowrap dt-status text-center">Behavior Score</th>
                            <th width="70px" class="text-nowrap dt-status text-center">Total</th>
                            <th width="70px" class="text-center">Feedback Date</th>

                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($data[0]->feedbackList as $item)
                        <tr>
                            <td>{{ $item->ip }}</td>
                            <td>{{ $item->vehicle_type }}</td>
                            <td>{{ $item->driving_status }}</td>
                            <td>{{ $item->happy_status }}</td>
                            <td>{{  $item->driving_status +$item->happy_status }}</td>
                            <td>{{  date('d/m/Y h:iA', strtotime($item->created_at)) }}</td>
                        </tr>
                        @empty
                        <tr>

                            <td colspan="5" class="text-center">No feedback.</td>
                        </tr>
                        @endforelse

                    </tbody>


                </table>
            </div>
        </div>


        <div class="form-group row m-b-15">

            <div class="col-md-10">

                <a href="{{route('admin.driver.index')}}" class="btn btn-info ">
                    <i class="fa fa-lg  fa-arrow-alt-circle-left"></i>
                    Back
                </a>
            </div>
        </div>




        <!-- end panel-body -->

    </div>
    <!-- end panel -->
</div>
<!-- end col-6 -->
</div>
<!-- end row -->
@endsection


@push('inline_js')
<!--:- add js code -:---->
<script type="text/javascript" src="{{ asset('assets/jquery_validator/jquery.validate.min.js') }}"></script>

<script type="text/javascript" src="{{ asset('assets/jquery_validator/additional-methods.min.js') }}"></script>


<script>
    $( document ).ready( function () {
        $( '#pwd' ).val( '' );
    } );

    $( '#frmx' ).validate( {

        errorElement: 'span',

        errorClass: 'roy-vali-error',

        ignore: [],

        normalizer: function ( value ) {

            return $.trim( value );

        },

        rules: {

            first_name: {

                required: true

            },
            last_name: {

                required: true

            },
            email: {

                required: true,
                email: true

            },

        },

        messages: {

            first_name: {

                required: 'Please enter first name.'
            },
            last_name: {

                required: 'Please enter last name.'
            },
            email: {

                required: 'Please enter email.'
            },
            password: {
                required: 'Please enter password.'
            },

        },

        errorPlacement: function ( error, element ) {

            error.insertAfter( element );

        }

    } );




    function exportTasks( _this ) {
        let _url = $( _this ).data( 'href' );
        location.href = _url;
    }

</script>
@endpush
