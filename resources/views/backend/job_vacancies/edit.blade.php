@extends('backend.layouts.app')

@section('content')
<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">{{ __('Edit Job Vacancy') }}</h1>
        </div>
        <div class="col-md-6 text-md-right">
            <a href="{{ route('job-vacancies.index') }}" class="btn btn-light btn-sm">
                <i class="las la-arrow-left mr-1"></i>
                {{ __('Back to Vacancies') }}
            </a>
        </div>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form
    method="POST"
    action="{{ route('job-vacancies.update', $vacancy) }}"
>
    @csrf
    @method('PUT')

    @include('backend.job_vacancies.form')
</form>
@endsection
