@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">{{ __('Frontend Labels') }}</h1>
        </div>
        <div class="col-md-6 text-md-right">
            <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#addLabelModal">
                <i class="las la-plus mr-1"></i> {{ __('Add Label') }}
            </button>
            <button type="button" onclick="$('#frontend-labels-form').submit();" class="btn btn-primary ml-2">
                <i class="las la-save mr-1"></i> {{ __('Save Changes') }}
            </button>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header row gutters-5">
        <div class="col text-center text-md-left">
            <h5 class="mb-md-0 h6">{{ __('All Frontend Labels') }}</h5>
        </div>
        <div class="col-md-4">
            <form id="sort_labels" action="{{ route('website.frontend_labels') }}" method="GET">
                <div class="input-group input-group-sm">
                    <input
                        type="text"
                        class="form-control"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="{{ __('Type key or title & hit enter...') }}"
                    >
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">
                            <i class="las la-search"></i>
                        </button>
                        @if(!empty($search))
                            <a href="{{ route('website.frontend_labels') }}" class="btn btn-light" title="{{ __('Clear') }}">
                                <i class="las la-times"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card-body">
        <form id="frontend-labels-form" action="{{ route('website.frontend_labels.update') }}" method="POST">
            @csrf
            <input type="hidden" name="page" value="{{ $labels->currentPage() }}">
            <input type="hidden" name="search" value="{{ $search }}">

            <table class="table aiz-table mb-0">
                <thead>
                    <tr>
                        <th width="5%" class="text-center">#</th>
                        <th width="25%">{{ __('Key') }}</th>
                        <th width="35%">
                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                            {{ __('English Title') }}
                        </th>
                        <th width="35%">
                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                            {{ __('Arabic Title') }}
                        </th>
                        <th width="5%" class="text-center">{{ __('Options') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($labels as $key => $item)
                        <tr>
                            <td class="text-center align-middle">
                                {{ $key + 1 + ($labels->currentPage() - 1) * $labels->perPage() }}
                            </td>
                            <td class="align-middle font-weight-bold text-dark">
                                {{ $item['key'] }}
                                @if($item['is_custom'])
                                    <span class="badge badge-inline badge-info ml-1">{{ __('Custom') }}</span>
                                @endif
                            </td>
                            <td class="align-middle">
                                <input
                                    type="text"
                                    name="labels_en[{{ $item['key'] }}]"
                                    class="form-control form-control-sm"
                                    value="{{ $item['val_en'] }}"
                                    placeholder="{{ $item['default_en'] }}"
                                >
                            </td>
                            <td class="align-middle">
                                <input
                                    type="text"
                                    name="labels_ar[{{ $item['key'] }}]"
                                    class="form-control form-control-sm text-right"
                                    dir="rtl"
                                    value="{{ $item['val_ar'] }}"
                                    placeholder="{{ $item['default_ar'] }}"
                                >
                            </td>
                            <td class="text-center align-middle">
                                @if($item['is_custom'])
                                    <a
                                        href="#"
                                        class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete"
                                        data-href="{{ route('website.frontend_labels.delete', $item['key']) }}"
                                        title="{{ __('Delete') }}"
                                    >
                                        <i class="las la-trash"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="las la-search la-3x d-block mb-2 text-muted"></i>
                                {{ __('No labels found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="aiz-pagination mt-4 d-flex justify-content-between align-items-center">
                <div>
                    {{ $labels->appends(request()->input())->links('pagination::bootstrap-5') }}
                </div>
                <div>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="las la-save mr-1"></i> {{ __('Save Changes') }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Add Label Modal --}}
<div class="modal fade" id="addLabelModal" tabindex="-1" role="dialog" aria-labelledby="addLabelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title h6" id="addLabelModalLabel">{{ __('Add New Label') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('website.frontend_labels.update') }}" method="POST">
                @csrf
                <input type="hidden" name="page" value="{{ $labels->currentPage() }}">
                <input type="hidden" name="search" value="{{ $search }}">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="col-form-label font-weight-bold">{{ __('Key') }} <span class="text-danger">*</span></label>
                        <input type="text" name="new_label_key" class="form-control" placeholder="e.g. quote_button" required>
                        <small class="text-muted">{{ __('Letters, numbers, and underscores only') }}</small>
                    </div>
                    <div class="form-group">
                        <label class="col-form-label font-weight-bold">
                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                            {{ __('English Title') }}
                        </label>
                        <input type="text" name="new_label_en" class="form-control" placeholder="English text">
                    </div>
                    <div class="form-group">
                        <label class="col-form-label font-weight-bold">
                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                            {{ __('Arabic Title') }}
                        </label>
                        <input type="text" name="new_label_ar" class="form-control text-right" dir="rtl" placeholder="النص بالعربية">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('Add Label') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection
