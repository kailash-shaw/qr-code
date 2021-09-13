@extends('admin.layout.blank')


@section('inline_css')

@endsection

@section('page_title')
Parent Management
@endsection

@section('page_heading')
<h3 class="mt-2">
    Parent Management
</h3>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item">Dashboard</li>
    <li class="breadcrumb-item "><a href="{{ route('admin.driver.index') }}">Parent</a></li>
    <li class="breadcrumb-item active">{{ isset($data)?'Edit':'Create New' }}</li>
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
        <div class="panel-body">

            @if(isset($data))
            {!! Form::model($data, ['route' => ['admin.driver.update',
            encodeC($data->id)],'method'=>'post','enctype'=>'multipart/form-data','id'=>'frmx']) !!}
            @method('PUT')
            @else
            {!! Form::open(['route'
            =>['admin.driver.store'],'method'=>'post','enctype'=>'multipart/form-data','id'=>'frmx'])
            !!}
            @endif


            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">First Name
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>

                </label>
                <div class="col-md-4">
                    {!! Form::text('first_name', null, ['class' => 'form-control
                    m-b-5','placeholder'=>'first name','required'=>true,'maxlength'=>'191']) !!}

                    @if($errors->has('first_name'))
                    <span class="roy-vali-error" wfd-id="63">
                        {{$errors->first('first_name')}}</span>
                    @endif
                </div>
                <label class="col-form-label col-md-2">Last Name
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>

                </label>
                <div class="col-md-4">
                    {!! Form::text('last_name', null, ['class' => 'form-control
                    m-b-5','placeholder'=>'last name','required'=>true,'maxlength'=>'191']) !!}

                    @if($errors->has('last_name'))
                    <span class="roy-vali-error" wfd-id="63">
                        {{$errors->first('last_name')}}</span>
                    @endif
                </div>

            </div>
            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Email
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>

                </label>
                <div class="col-md-4">
                    {!! Form::text('email', null, ['class' => 'form-control
                    m-b-5','placeholder'=>'email name','required'=>true,'maxlength'=>'191']) !!}

                    @if($errors->has('email'))
                    <span class="roy-vali-error" wfd-id="63"> {{$errors->first('email')}}</span>
                    @endif
                </div>
                <label class="col-form-label col-md-2">Phone Numner
                    {{-- <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i> --}}

                </label>
                <div class="col-md-4">
                    {!! Form::text('phone_no', null, ['class' => 'form-control
                    m-b-5','placeholder'=>'phone number', 'maxlength'=>'191']) !!}

                    @if($errors->has('phone_no'))
                    <span class="roy-vali-error" wfd-id="63">
                        {{$errors->first('phone_no')}}</span>
                    @endif
                </div>

            </div>
            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Password
                    @if (!isset($data))
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>
                    @endif

                </label>
                <div class="col-md-4">
                    {!! Form::text('password', null, ['class' => 'form-control
                    m-b-5','id'=>'pwd','placeholder'=>'password',isset($data)?'':'required','minlength'=>'8','maxlength'=>'16'])
                    !!}

                    @if($errors->has('password'))
                    <span class="roy-vali-error" wfd-id="63"> {{$errors->first('password')}}</span>
                    @endif
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <input type="button" id="autoPWD" class="btn btn-outline-primary btn-sm"
                            value="Set Auto Generated Password">
                    </div>
                </div>

            </div>


            <div class="form-group row m-b-15">
                <label class="col-md-2 col-form-label">Status</label>
                <div class="col-md-10">
                    <div class="radio radio-css is-valid radio-inline">
                        {!! Form::radio('status', '1', true,['id'=>'active']); !!}
                        <label for="active" class="mr-2">Active</label>

                        {!! Form::radio('status', '0', null,['id'=>'inactive']); !!}
                        <label for="inactive">Inactive</label>

                    </div>

                    @if($errors->has('status'))
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$errors->first('status')}}
                        </small>
                    </p>
                    @endif

                </div>
            </div>


            <div class="form-group row m-b-15">
                <label class="col-md-2 col-form-label"></label>
                <div class="col-md-10">
                    <button type="submit" class="btn btn-primary m-r-5">
                        <i class="fa fa-lg fa-save "></i>
                        Save
                    </button>
                    <a href="{{route('admin.driver.index')}}" class="btn btn-info ">
                        <i class="fa fa-lg  fa-arrow-alt-circle-left"></i>
                        Back
                    </a>
                </div>
            </div>

            {!! Form::close() !!}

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

</script>
@endpush
