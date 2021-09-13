@extends('admin.layout.blank')


@section('inline_css')

@endsection

@section('page_title')
Testimonial Management
@endsection

@section('page_heading')
<h3 class="mt-2">
    Testimonial Management
</h3>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item">Dashboard</li>
    <li class="breadcrumb-item"><a href="{{ route('admin.testimonial.index') }}">Testimonial</a></li>
    <li class="breadcrumb-item active">{{  isset($data)?'Edit':'Create New'}}</li>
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
            {!! Form::model($data, ['route' => ['admin.testimonial.update',
            encodeC($data->id)],'method'=>'post','enctype'=>'multipart/form-data','id'=>'frmx']) !!}
            @method('PUT')
            @else
            {!! Form::open(['route'
            =>['admin.testimonial.store'],'method'=>'post','enctype'=>'multipart/form-data','id'=>'frmx'])
            !!}
            @endif


            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Title
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>

                </label>
                <div class="col-md-4">
                    {!! Form::text('title', null, ['class' => 'form-control
                    m-b-5','placeholder'=>'title','required'=>true,'maxlength'=>'191']) !!}

                    <p>
                        @if($errors->has('title'))
                        <small class="f-s-12 text-danger">
                            {{$errors->first('title')}}
                        </small>
                        @endif
                    </p>
                </div>

                <label class="col-md-2 col-form-label">Is Feature?</label>
                <div class="col-md-4">
                    <div class="radio radio-css is-valid radio-inline">
                        {!! Form::radio('is_feature', '1', null,['id'=>'active']); !!}
                        <label for="active" class="mr-2">Yes</label>

                        {!! Form::radio('is_feature', '0', true,['id'=>'inactive']); !!}
                        <label for="inactive">No</label>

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
                <label class="col-form-label col-md-2">Description</label>
                <div class="col-md-10">
                    {!! Form::textarea('description', null, ['class' => 'form-control
                    m-b-5','placeholder'=>'','id'=>'description']) !!}

                    <p>
                        @if($errors->has('description'))
                        <small class="f-s-12 text-grey-darker">
                            {{$errors->first('description')}}
                        </small>
                        @endif
                    </p>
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
                    <a href="{{route('admin.testimonial.index')}}" class="btn btn-info ">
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

<script src="//cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>
<script src="{{url('assets/ckfinder')}}/ckfinder.js"></script>
<script type="text/javascript" src="{{ asset('assets/jquery_validator/jquery.validate.min.js') }}"></script>

<script type="text/javascript" src="{{ asset('assets/jquery_validator/additional-methods.min.js') }}"></script>


<script>
    CKEDITOR.replace( 'description', {
        filebrowserBrowseUrl: '../../../../public/assets/ckfinder/ckfinder.html',
        filebrowserImageBrowseUrl: '../../../../public/assets/ckfinder/ckfinder.html?Type=Images',
        filebrowserFlashBrowseUrl: '../../../../public/assets/ckfinder/ckfinder.html?Type=Flash',
        filebrowserUploadUrl: '../../../../public/assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
        filebrowserImageUploadUrl: '../../../../public/assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
        filebrowserFlashUploadUrl: '../../../../public/assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash'
    } );





    $( '#frmx' ).validate( {

        errorElement: 'span',

        errorClass: 'roy-vali-error',

        ignore: [],

        normalizer: function ( value ) {

            return $.trim( value );

        },

        rules: {

            title: {

                required: true

            },

        },

        messages: {

            title: {

                required: 'Please enter testimonial title.'
            },

        },

        errorPlacement: function ( error, element ) {

            error.insertAfter( element );

        }

    } );

</script>
@endpush
