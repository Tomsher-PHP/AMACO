@extends('backend.layouts.app', ['body_class' => '', 'title' => 'FAQ Categories'])
@section('content')
    <div class="aiz-titlebar text-left mt-2 mb-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="h4">All FAQ Categories</h5>
            </div>

            <div class="col-md-6 text-md-right">
                <a href="{{ route('faq_categories.create') }}" class="btn btn-primary btn-sm">
                    <i class="las la-plus mr-1"></i> Add New FAQ Category
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        @if ($categories)
            <div class="col-lg-12 col-md-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <table class="table aiz-table mb-0">
                            <thead>
                                <tr>
                                    <th scope="col" class="text-center" width="60">#</th>
                                    <th scope="col">Category Name</th>
                                    <th scope="col" class="text-center">Translations</th>
                                    <th scope="col" class="text-center">Sort Order</th>
                                    <th scope="col" class="text-center">Status</th>
                                    <th scope="col" class="text-center">Manage FAQs</th>
                                    <th scope="col" class="text-center" width="100">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($categories as $key => $categ)
                                    @php
                                        $arName = $categ->faq_category_translations->where('lang', 'ar')->first()?->name;
                                    @endphp
                                    <tr>
                                        <td class="text-center align-middle">{{ $key + 1 }}</td>
                                        <td class="align-middle">
                                            <div class="font-weight-bold text-dark">{{ $categ->name }}</div>
                                            @if($arName)
                                                <small class="text-muted d-block" dir="rtl">
                                                    {{ $arName }}
                                                </small>
                                            @endif
                                        </td>
                                        <td class="text-center align-middle">
                                            <span class="badge badge-inline badge-success" title="English translation active">
                                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="10" class="mr-1"> EN
                                            </span>
                                            @if($arName)
                                                <span class="badge badge-inline badge-info" title="Arabic translation active">
                                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="10" class="mr-1"> AR
                                                </span>
                                            @else
                                                <span class="badge badge-inline badge-secondary" title="Arabic translation missing">
                                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="10" class="mr-1"> Missing
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center align-middle">{{ $categ->sort_order }}</td>
                                        <td class="text-center align-middle">
                                            @if($categ->is_active == 1)
                                                <span class="badge badge-inline badge-success">Enabled</span>
                                            @else
                                                <span class="badge badge-inline badge-danger">Disabled</span>
                                            @endif
                                        </td>
                                        
                                        <td class="text-center align-middle">
                                            <a class="btn btn-sm btn-outline-primary" href="{{ route('faqs.edit', ['id' => base64_encode($categ->id)]) }}"
                                                title="Manage FAQs">
                                                <i class="las la-question-circle mr-1"></i> FAQs
                                                <span class="badge badge-primary ml-1">{{ $categ->faqs->count() }}</span>
                                            </a>
                                        </td>

                                        <td class="text-center align-middle">
                                            <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{ route('faq_categories.edit', ['id' => $categ->id]) }}"
                                                title="Edit">
                                                <i class="las la-edit"></i>
                                            </a>
    
                                            <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{ route('faq_categories.delete', $categ->id) }}" title="Delete">
                                                <i class="las la-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">No FAQ categories found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection
