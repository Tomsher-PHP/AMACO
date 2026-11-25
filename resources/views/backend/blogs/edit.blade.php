@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">Edit News & Update</h1>
        </div>

        <div class="col-md-6 text-md-right">
            <a href="{{ route('blog.index') }}" class="btn btn-light btn-sm">
                <i class="las la-arrow-left mr-1"></i>
                Back to All News & Updates
            </a>
        </div>
    </div>
</div>

<form
    action="{{ route('blog.update', $blog->id) }}"
    method="POST"
    enctype="multipart/form-data"
>
    @csrf

    @include('backend.blogs._form')

</form>

@endsection
