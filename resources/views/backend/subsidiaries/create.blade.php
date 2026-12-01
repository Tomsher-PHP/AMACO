@extends('backend.layouts.app')

@section('content')
<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">{{ __('Add Subsidiary Company') }}</h1>
        </div>
        <div class="col-md-6 text-md-right">
            <a href="{{ route('subsidiaries.index') }}" class="btn btn-circle btn-light">
                <span><i class="las la-arrow-left mr-1"></i> {{ __('Back to Subsidiaries') }}</span>
            </a>
        </div>
    </div>
</div>

@include('backend.subsidiaries.form', [
    'company' => $company,
    'faqCategories' => $faqCategories ?? collect(),
    'action' => route('subsidiaries.store'),
    'httpMethod' => 'POST',
])
@endsection

@section('script')
    @include('backend.subsidiaries.scripts', ['company' => $company])
@endsection
