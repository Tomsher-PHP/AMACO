@extends('backend.layouts.app')

@section('content')
    <div class="row">
        <div class="col-lg-12 mx-auto">

            <div class="aiz-titlebar text-left mt-2 mb-3">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h1 class="h3 font-weight-bold mb-1">{{ __('Banners') }}</h1>
                        <p class="text-muted mb-0">{{ __('Manage promotional banners with desktop & mobile images and translations.') }}</p>
                    </div>
                    <div class="col-md-6 text-md-right mt-3 mt-md-0">
                        <a href="{{ route('banners.create') }}" class="btn btn-primary">
                            <i class="las la-plus mr-1"></i>
                            <span>{{ __('Add New Banner') }}</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header row gutters-5">
                    <div class="col text-center text-md-left">
                        <h5 class="mb-md-0 h6">{{ __('All Banners') }}</h5>
                    </div>
                </div>

                <div class="card-body">
                    <table class="table aiz-table mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" width="5%">#</th>
                                <th width="25%">{{ __('Name / Title') }}</th>
                                <th class="text-center" width="15%">{{ __('Desktop Banner') }}</th>
                                <th class="text-center" width="15%">{{ __('Mobile Banner') }}</th>
                                <th class="text-center" width="12%">{{ __('Link Type') }}</th>
                                <th class="text-center" width="10%">{{ __('Languages') }}</th>
                                <th class="text-center" width="8%">{{ __('Status') }}</th>
                                <th class="text-right" width="10%">{{ __('Options') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($banners as $key => $banner)
                                @php
                                    $arTrans = $banner->banner_translations ? $banner->banner_translations->where('lang', 'ar')->first() : null;
                                @endphp
                                <tr>
                                    <td class="text-center align-middle">
                                        {{ $key + 1 + ($banners->currentPage() - 1) * $banners->perPage() }}
                                    </td>
                                    <td class="align-middle">
                                        <div class="d-flex align-items-center mb-1">
                                            <span class="font-weight-bold text-dark mr-2">{{ $banner->name }}</span>
                                            @if($banner->banner_type === 'video')
                                                <span class="badge badge-inline badge-pill badge-primary small"><i class="las la-video mr-1"></i>{{ __('Video') }}</span>
                                            @else
                                                <span class="badge badge-inline badge-pill badge-light small"><i class="las la-image mr-1"></i>{{ __('Image') }}</span>
                                            @endif
                                        </div>
                                        @if($banner->title)
                                            <small class="text-muted d-block">{{ $banner->title }}</small>
                                        @endif
                                    </td>
                                    <td class="text-center align-middle">
                                        @if ($banner->banner_type === 'video')
                                            @if ($banner->vimeo_url)
                                                <a href="{{ $banner->vimeo_url }}" target="_blank" class="badge badge-inline badge-info py-1 px-2 text-white" title="{{ $banner->vimeo_url }}">
                                                    <i class="lab la-vimeo mr-1"></i> {{ __('Vimeo Link') }}
                                                </a>
                                            @else
                                                <span class="text-muted small">—</span>
                                            @endif
                                        @else
                                            @if ($banner->image)
                                                <img
                                                    src="{{ uploaded_asset($banner->image) }}"
                                                    alt="{{ $banner->name }}"
                                                    class="rounded shadow-sm"
                                                    style="height: 45px; width: 90px; object-fit: cover;"
                                                >
                                            @else
                                                <span class="text-muted small">—</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="text-center align-middle">
                                        @if ($banner->banner_type === 'video')
                                            @if ($banner->mobile_vimeo_url)
                                                <a href="{{ $banner->mobile_vimeo_url }}" target="_blank" class="badge badge-inline badge-info py-1 px-2 text-white" title="{{ $banner->mobile_vimeo_url }}">
                                                    <i class="lab la-vimeo mr-1"></i> {{ __('Mobile Vimeo') }}
                                                </a>
                                            @else
                                                <span class="badge badge-inline badge-light text-muted small">{{ __('Auto Desktop') }}</span>
                                            @endif
                                        @else
                                            @if ($banner->mobile_image)
                                                <img
                                                    src="{{ uploaded_asset($banner->mobile_image) }}"
                                                    alt="{{ $banner->name }} (Mobile)"
                                                    class="rounded shadow-sm"
                                                    style="height: 45px; width: 45px; object-fit: cover;"
                                                >
                                            @else
                                                <span class="badge badge-inline badge-light text-muted small">{{ __('Auto Desktop') }}</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="text-center align-middle">
                                        <span class="badge badge-inline badge-secondary text-capitalize">{{ $banner->link_type }}</span>
                                    </td>
                                    <td class="text-center align-middle">
                                        <span class="badge badge-inline badge-success" title="{{ __('English') }}">EN</span>
                                        @if($arTrans && (!empty($arTrans->title) || !empty($arTrans->sub_title) || !empty($arTrans->description) || !empty($arTrans->btn_text) || !empty($arTrans->name)))
                                            <span class="badge badge-inline badge-info" title="{{ __('Arabic Translated') }}">AR</span>
                                        @else
                                            <span class="badge badge-inline badge-light text-muted" title="{{ __('No Arabic Translation') }}">AR</span>
                                        @endif
                                    </td>
                                    <td class="text-center align-middle">
                                        @if ($banner->status)
                                            <span class="badge badge-inline badge-success">{{ __('Enabled') }}</span>
                                        @else
                                            <span class="badge badge-inline badge-danger">{{ __('Disabled') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-right align-middle">
                                        <a
                                            class="btn btn-soft-primary btn-sm btn-icon btn-circle mr-1"
                                            href="{{ route('banners.edit', ['id' => $banner->id]) }}"
                                            title="{{ __('Edit') }}"
                                        >
                                            <i class="las la-edit"></i>
                                        </a>
                                        <a
                                            href="#"
                                            class="btn btn-soft-danger btn-sm btn-icon btn-circle confirm-delete"
                                            data-href="{{ route('banners.destroy', $banner) }}"
                                            title="{{ __('Delete') }}"
                                        >
                                            <i class="las la-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-5">
                                        <i class="las la-image la-3x d-block mb-2 text-muted"></i>
                                        {{ __('No banners found.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="aiz-pagination mt-3">
                        {{ $banners->appends(request()->input())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection
