@extends('admin.layout.blank')


@section('inline_css')

@endsection

@section('page_title')
Blog Manager
@endsection

@section('page_heading')
<h3 class="mt-2">
    Blog Manager
</h3>
{{-- <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Dashboard</li>
    <li class="breadcrumb-item active">Group Master</li>
</ol> --}}
@endsection


@section('content')

<div class="row">
    <!-- begin col-6 -->
    <div class="col-lg-12">
        <!-- begin panel -->
        <div class="panel panel-primary" data-sortable-id="form-stuff-1">
            <!-- begin panel-heading -->
            <div class="panel-heading">
                @if ($errors->any())

                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

            </div>
            <!-- end panel-heading -->
            <!-- begin panel-body -->
            <div class="panel-body">

                @if(isset($data))
                {!! Form::model($data, ['route' => ['admin.blog.update',
                encodeC($data->id)],'method'=>'post','enctype'=>'multipart/form-data']) !!}
                @method('PUT')
                @else
                {!! Form::open(['route'
                =>['admin.blog.store'],'method'=>'post','enctype'=>'multipart/form-data'])
                !!}
                @endif


                <div class="form-group row m-b-15">
                    <label class="col-form-label col-md-2">Blog Name
                        <i class="text-danger" data-toggle="tooltip" data-placement="top"
                            title="Field is required.">*</i>

                    </label>
                    <div class="col-md-10">
                        {!! Form::text('blog_name', null, ['class' => 'form-control
                        m-b-5','placeholder'=>'name','required'=>true,'maxlength'=>'190']) !!}

                        @if($errors->has('blog_name'))
                        <p>
                            <small class="f-s-12 text-danger">
                                {{$errors->first('blog_name')}}
                            </small>
                        </p>
                        @endif
                    </div>

                </div>
                <div class="form-group row m-b-15">
                    <label class="col-md-2 col-form-label">Featured Post :</label>
                    <div class="col-md-4">
                        <div class="radio radio-css is-valid radio-inline">
                            {!! Form::radio('featured_post', '1', null,['id'=>'yes']); !!}
                            <label for="active" class="mr-2">Yes</label>

                            {!! Form::radio('featured_post', '0', true,['id'=>'no']); !!}
                            <label for="inactive">No</label>

                        </div>

                        @if($errors->has('featured_post'))
                        <p>
                            <small class="f-s-12 text-danger">
                                {{$errors->first('featured_post')}}
                            </small>
                        </p>
                        @endif

                    </div>

                    <label class="col-md-2 col-form-label">Trending Post :</label>
                    <div class="col-md-4">
                        <div class="radio radio-css is-valid radio-inline">
                            {!! Form::radio('trending_post', '1', null,['id'=>'yes']); !!}
                            <label for="active" class="mr-2">Yes</label>

                            {!! Form::radio('trending_post', '0', true,['id'=>'no']); !!}
                            <label for="inactive">No</label>

                        </div>

                        @if($errors->has('trending_post'))
                        <p>
                            <small class="f-s-12 text-danger">
                                {{$errors->first('trending_post')}}
                            </small>
                        </p>
                        @endif

                    </div>
                </div>
                <div class="form-group row m-b-15">

                    <label class="col-md-2 col-form-label">Select Category
                        <i class="text-danger" data-toggle="tooltip" data-placement="top"
                            title="Field is required.">*</i>

                    </label>
                    <div class="col-md-4">

                        {!! Form::select('cat_id', [null => 'Select'] + $category, null,
                        ['id'=>'category','class' =>
                        'default-select2 form-control',
                        'data-placeholder'=>'Select category','required'=>true])
                        !!}


                        @if($errors->has('cat_id'))
                        <p>
                            <small class="f-s-12 text-danger">
                                {{$errors->first('cat_id')}}
                            </small>
                        </p>
                        @endif

                    </div>

                    <label class="col-md-2 col-form-label">Select Tags </label>
                    <div class="col-md-4">

                        {!! Form::select('tags[]', $tags, null, ['class' =>
                        'default-select2 form-control',
                        'id'=>'tag',
                        'multiple'=>true,



                        'data-placeholder'=>'Select Tag'])
                        !!}

                    </div>

                </div>

                <div class="form-group row m-b-15">
                    <label class="col-form-label col-md-2">Description</label>
                    <div class="col-md-10">
                        {!! Form::textarea('blog_desc', null, ['class' => 'form-control
                        m-b-5','placeholder'=>'','id'=>'description']) !!}

                        {{-- <p>
                        @if($errors->has('blog_desc'))
                        <small class="f-s-12 text-grey-darker">
                            {{$errors->first('blog_desc')}}
                        </small>
                        @endif
                        </p> --}}
                    </div>
                </div>
                <div class="form-group row m-b-15">
                    <label class="col-form-label col-md-2">Photo

                    </label>
                    <div class="col-md-4">
                        {!! Form::file('file', ['class' => 'm-b-5','placeholder'=>'pic']) !!}
                        <small> <b>Image size : The best profile picture size is 200x200px </b></small>
                        @if($errors->has('file'))
                        <p>
                            <small class="f-s-12 text-danger">
                                {{$errors->first('file')}}
                            </small>
                        </p>
                        @endif
                    </div>
                    @if (isset($data))

                    <div class="col-md-4">
                        <a data-fancybox data-fancybox="pic"
                            href={{is_null($data->blog_img) ? url('assets/img/default_profile_image.jpg') : url('uploads/blog/original', $data->blog_img)}}>

                            <img src="{{is_null($data->blog_img) ? url('assets/img/default_profile_image.jpg') : url('uploads/blog/preview', $data->blog_img)}}"
                                alt="" class="img img-thumbnail img-responsive" height="100" width="100"></a>


                        @if (!is_null($data->blog_img))

                        <a data-href="{{route( 'admin.blog.show',encodeC($data->id))}}" href="javascript:void(0)"
                            onclick="deleteProfile(this)" class="btn btn-danger ">
                            <i class="fa fa-lg fa-trash"></i>

                        </a>
                        @endif

                        @if($errors->has('blog_img'))
                        <p>
                            <small class="f-s-12 text-danger">
                                {{$errors->first('blog_img')}}
                            </small>
                        </p>
                        @endif
                    </div>
                    @endif

                </div>

                <div class="form-group row m-b-15">

                    <label class="col-md-2 col-form-label">Status :</label>
                    <div class="col-md-4">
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
                        <a href="{{route('admin.blog.index')}}" class="btn btn-info ">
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

@section('inline_css_cdn')
<link href="{{url('assets')}}/select2-bootstrap//css/select2.min.css" rel="stylesheet" />
@endsection

@section('inline_js_cdn')



<script src="{{url('assets')}}/select2-bootstrap/js/select2.min.js"></script>

@endsection



@push('inline_js')
<!--:- add js code -:---->

<script src="//cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>
<script src="{{url('assets/ckfinder')}}/ckfinder.js"></script>

<script>
    $(document).ready(function () {
        $('#tag,#category').select2({
            allowClear: true
        });
    });

    CKEDITOR.replace('description', {
        filebrowserBrowseUrl: '../../../assets/ckfinder/ckfinder.html',
        filebrowserImageBrowseUrl: '../../../assets/ckfinder/ckfinder.html?Type=Images',
        filebrowserFlashBrowseUrl: '../../../assets/ckfinder/ckfinder.html?Type=Flash',
        filebrowserUploadUrl: '../../../assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
        filebrowserImageUploadUrl: '../../../assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
        filebrowserFlashUploadUrl: '../../../assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash'
    });

    function deleteProfile(id) {

        const delete_url = $(id).data('href');


        alert(delete_url);

        const swalWithBootstrapButtons = Swal.mixin({
            customClass: {
                confirmButton: 'btn btn-primary m-r-5',
                cancelButton: 'btn btn-info'
            },
            buttonsStyling: true
        });

        swalWithBootstrapButtons.fire({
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
        }).then((result) => {
            if (result.value) {

                window.location.href = `${delete_url}`;

            } else if (
                /* Read more about handling dismissals below */
                result.dismiss === Swal.DismissReason.cancel
            ) {
                // swalWithBootstrapButtons.fire(
                // 'Cancelled',
                // 'Your imaginary file is safe :)',
                // 'error'
                // )
            }
        })


    };

</script>
@endpush
