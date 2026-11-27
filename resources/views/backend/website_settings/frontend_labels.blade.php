@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3 font-weight-bold mb-1">{{ __('Frontend Labels') }}</h1>
            <p class="text-muted mb-0 small">{{ __('Manage all frontend label keys with English and Arabic titles.') }}</p>
        </div>
        <div class="col-md-6 text-md-right mt-3 mt-md-0">
            <button type="button" class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#addLabelModal">
                <i class="las la-plus mr-1"></i> {{ __('Add Label') }}
            </button>
            <button type="button" onclick="$('#frontend-labels-form').submit();" class="btn btn-sm btn-primary ml-2 shadow-sm">
                <i class="las la-save mr-1"></i> {{ __('Save Changes') }}
            </button>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header row gutters-5 align-items-center">
        <div class="col-md-5 text-center text-md-left mb-md-0">
            <h5 class="mb-0 h6 font-weight-bold d-inline-block">{{ __('All Frontend Labels') }}</h5>
            <span class="badge badge-inline badge-soft-primary ml-2 font-weight-normal">
                {{ __('Showing') }} {{ $labels->firstItem() ?? 0 }} - {{ $labels->lastItem() ?? 0 }} {{ __('of') }} {{ $labels->total() }} {{ __('labels') }}
            </span>
        </div>
        <div class="col-md-7">
            <form id="sort_labels" action="{{ route('website.frontend_labels') }}" method="GET" class="d-flex align-items-center justify-content-center justify-content-md-end flex-wrap">
                <div class="d-flex align-items-center mr-3 mb-md-0">
                    <span class="text-muted small text-nowrap mr-2">{{ __('Show') }}:</span>
                    <select name="per_page" class="form-control form-control-sm" style="width: auto; min-width: 80px;" onchange="$('#sort_labels').submit();">
                        <option value="25" @selected($perPage == 25)>25</option>
                        <option value="50" @selected($perPage == 50)>50</option>
                        <option value="100" @selected($perPage == 100)>100</option>
                    </select>
                </div>
                <div class="input-group input-group-sm mb-md-0" style="max-width: 260px;">
                    <input
                        type="text"
                        class="form-control"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="{{ __('Search key or title...') }}"
                    >
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit" title="{{ __('Search') }}">
                            <i class="las la-search"></i>
                        </button>
                        @if(!empty($search))
                            <a href="{{ route('website.frontend_labels', ['per_page' => $perPage]) }}" class="btn btn-light" title="{{ __('Clear') }}">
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
            <input type="hidden" name="per_page" value="{{ $perPage }}">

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
                    </tr>
                </thead>
                <tbody>
                    @forelse ($labels as $key => $item)
                        <tr>
                            <td class="text-center align-middle text-muted">
                                {{ $key + 1 + ($labels->currentPage() - 1) * $labels->perPage() }}
                            </td>
                            <td class="align-middle font-weight-bold text-dark">
                                <code>{{ $item['key'] }}</code>
                                @if($item['is_custom'])
                                    <span class="badge badge-inline badge-info ml-1">{{ __('Custom') }}</span>
                                    <a
                                        href="#"
                                        class="text-danger ml-1 confirm-delete"
                                        data-href="{{ route('website.frontend_labels.delete', $item['key']) }}"
                                        title="{{ __('Delete') }}"
                                    >
                                        <i class="las la-trash"></i>
                                    </a>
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-5">
                                <i class="las la-search la-3x d-block mb-2 text-muted"></i>
                                {{ __('No labels found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="aiz-pagination mt-4 d-flex justify-content-between align-items-center flex-wrap">
                <div class="mb-2 mb-md-0">
                    {{ $labels->appends(request()->input())->links('pagination::bootstrap-5') }}
                </div>
                <div>
                    <button type="submit" class="btn btn-sm btn-primary px-4 shadow-sm">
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
                <h5 class="modal-title h6 font-weight-bold" id="addLabelModalLabel">{{ __('Add New Label') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('website.frontend_labels.update') }}" method="POST">
                @csrf
                <input type="hidden" name="page" value="{{ $labels->currentPage() }}">
                <input type="hidden" name="search" value="{{ $search }}">
                <input type="hidden" name="per_page" value="{{ $perPage }}">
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
                    <button type="button" class="btn btn-sm btn-light" data-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-sm btn-primary">{{ __('Add Label') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection
