@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">Subsidiary Companies</h1>
        </div>
        <div class="col-md-6 text-md-right">
            <a href="{{ route('subsidiaries.create') }}" class="btn btn-primary btn-sm">
                <i class="las la-plus"></i>
                Add New Subsidiary
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header row gutters-5">
        <div class="col text-center text-md-left">
            <h5 class="mb-md-0 h6">All Subsidiary Companies</h5>
        </div>
        <div class="col-md-4">
            <form id="sort_subsidiaries" action="" method="GET">
                <div class="input-group input-group-sm">
                    <input type="text" class="form-control" id="search" name="search"
                        value="{{ $sort_search ?? '' }}"
                        placeholder="Type company name & hit enter...">
                </div>
            </form>
        </div>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($companies->count())
            <div class="table-responsive">
                <table class="table aiz-table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Company</th>
                            <th>Website</th>
                            <th class="text-center">Sort Order</th>
                            <th class="text-center">Enquiries</th>
                            <th class="text-center">Status</th>
                            <th class="text-right">Options</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($companies as $key => $company)
                            @php
                                $cData = $company->data ?? [];
                                $thumbId = $cData['image'] ?? $cData['company_logo'] ?? $cData['banner_image'] ?? $company->banner_image;
                                $arName = $cData['ar_name'] ?? '';
                            @endphp
                            <tr>
                                <td>{{ ($companies->currentPage() - 1) * $companies->perPage() + $key + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($thumbId)
                                            <img src="{{ uploaded_asset($thumbId) }}"
                                                class="size-50px rounded mr-3"
                                                alt="{{ $company->name }}"
                                                style="object-fit: cover;">
                                        @else
                                            <div class="size-50px bg-light rounded d-flex align-items-center justify-content-center mr-3">
                                                <i class="las la-building la-2x text-muted"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-weight-bold text-dark">
                                                {{ $company->name }}
                                            </div>
                                            <small class="text-muted d-block">
                                                /shares-and-investment/{{ $company->slug }}
                                            </small>
                                            <div class="mt-1">
                                                <span class="badge badge-inline badge-soft-info" title="English">
                                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="9" class="mr-1" alt="EN">EN
                                                </span>
                                                @if(!empty($arName))
                                                    <span class="badge badge-inline badge-soft-success" title="Arabic: {{ $arName }}">
                                                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="9" class="mr-1" alt="AR">AR
                                                    </span>
                                                @else
                                                    <span class="badge badge-inline badge-soft-secondary text-muted" title="Arabic translation missing">
                                                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="9" class="mr-1" alt="AR">AR (—)
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($company->website_url)
                                        <a href="{{ $company->website_url }}" target="_blank" rel="noopener noreferrer" class="text-primary">
                                            {{ parse_url($company->website_url, PHP_URL_HOST) ?: 'Official website' }}
                                            <i class="las la-external-link-alt ml-1"></i>
                                        </a>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $company->sort_order ?? 0 }}</td>
                                <td class="text-center">
                                    <a href="{{ route('subsidiary-enquiries.index', ['company_id' => $company->id]) }}"
                                       class="badge badge-inline badge-soft-primary"
                                       title="View Company Enquiries">
                                        {{ $company->enquiries_count }}
                                    </a>
                                </td>
                                <td class="text-center">
                                    @if($company->status === 'published')
                                        <span class="badge badge-inline badge-success">Published</span>
                                    @else
                                        <span class="badge badge-inline badge-secondary">Draft</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    @if($company->status === 'published' && \Illuminate\Support\Facades\Route::has('subsidiaries.show'))
                                        <a href="{{ route('subsidiaries.show', $company->slug) }}"
                                            target="_blank" rel="noopener noreferrer"
                                            class="btn btn-soft-info btn-icon btn-circle btn-sm"
                                            title="View">
                                            <i class="las la-eye"></i>
                                        </a>
                                    @endif

                                    <a href="{{ route('subsidiaries.edit', $company) }}"
                                        class="btn btn-soft-primary btn-icon btn-circle btn-sm"
                                        title="Edit">
                                        <i class="las la-edit"></i>
                                    </a>

                                    <form action="{{ route('subsidiaries.destroy', $company) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Delete this subsidiary?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="btn btn-soft-danger btn-icon btn-circle btn-sm"
                                            title="Delete">
                                            <i class="las la-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="aiz-pagination mt-4">
                {{ $companies->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="las la-building la-4x text-muted"></i>
                </div>
                <h5>No subsidiary companies found</h5>
                <p class="text-muted">
                    Start by adding your first subsidiary company.
                </p>
                <a href="{{ route('subsidiaries.create') }}" class="btn btn-primary btn-sm">
                    Add New Subsidiary
                </a>
            </div>
        @endif
    </div>
</div>

@endsection
