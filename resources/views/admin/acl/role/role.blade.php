@extends('admin.layout.blank')


@section('inline_css')

@endsection

@section('page_title')
User Role Manager
@endsection

@section('page_heading')
<h3 class="mt-2">
    User Role Manager
</h3>
{{-- <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Dashboard</li>
    <li class="breadcrumb-item active">Activity Master</li>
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
            {!! Form::model($data, ['route' => ['admin.user-role.update',
            encodeC($data->id)],'method'=>'post','enctype'=>'multipart/form-data']) !!}
            @method('PUT')
            @else
            {!! Form::open(['route'
            =>['admin.user-role.store'],'method'=>'post','enctype'=>'multipart/form-data'])
            !!}
            @endif


            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Role Name
                    <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i>

                </label>
                <div class="col-md-4">
                    {!! Form::text('name', null, ['class' => 'form-control
                    m-b-5','placeholder'=>'name','required'=>true,'maxlength'=>'191']) !!}

                    @error('name')
                    <p>
                        <small class="f-s-12 text-danger">
                            {{$errors->first('name')}}
                        </small>
                    </p>
                    @enderror

                </div>

            </div>
            <div class="form-group row m-b-15">
                <label class="col-form-label col-md-2">Assign Permission
                    {{-- <i class="text-danger" data-toggle="tooltip" data-placement="top" title="Field is required.">*</i> --}}

                </label>
                <div class="col-md-10">
                    <ul class="list-group  ">



                        @foreach ($permissionList as $key=>$val)
                        <li class="list-group-item">
                            <input id="{{ $key }}" type="checkbox" class=" m-b-5">
                            <label for="{{ $key }}">
                                {{ ucfirst($val) }}
                            </label>
                        </li>
                        @endforeach
                    </ul>

                </div>

            </div>


            <div class="form-group row m-b-15">
                <label class="col-md-2 col-form-label"></label>
                <div class="col-md-10">
                    <button type="submit" class="btn btn-primary m-r-5">
                        <i class="fa fa-lg fa-save "></i>
                        Save
                    </button>
                    <a href="{{route( 'admin.user-role.index')}}" class="btn btn-info ">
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

{{-- <script src="//cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('description');

</script> --}}

@endpush
