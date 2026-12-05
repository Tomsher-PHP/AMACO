@extends('backend.layouts.app')

@section('content')
@php
    $statusMap = [
        'submitted'    => ['label' => 'Submitted',    'badge' => 'badge-soft-info'],
        'under_review' => ['label' => 'Under Review', 'badge' => 'badge-soft-warning'],
        'shortlisted'  => ['label' => 'Shortlisted',  'badge' => 'badge-soft-primary'],
        'hired'        => ['label' => 'Hired',        'badge' => 'badge-soft-success'],
        'rejected'     => ['label' => 'Rejected',     'badge' => 'badge-soft-danger'],
    ];
    $totalAll = array_sum($statusCounts ?? []);
@endphp

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3 mb-0">{{ __('Job Applications') }}</h1>
            <small class="text-muted">{{ __('Review candidate submissions, update hiring statuses, and download CVs') }}</small>
        </div>
        <div class="col-md-6 text-md-right mt-2 mt-md-0">
            <a href="{{ route('job-vacancies.index') }}" class="btn btn-soft-primary btn-sm">
                <i class="las la-briefcase mr-1"></i> {{ __('Manage Job Vacancies') }}
            </a>
        </div>
    </div>
</div>

{{-- Quick Status Filter Pills --}}
<div class="mb-3 d-flex flex-wrap align-items-center" style="gap: 8px;">
    <a href="{{ route('job-applications.index', request()->except(['status', 'page'])) }}"
       class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-light border' }}">
        {{ __('All') }}
        <span class="badge badge-inline {{ !request('status') ? 'badge-light text-dark' : 'badge-secondary' }} ml-1">{{ $totalAll }}</span>
    </a>
    @foreach ($statusMap as $sKey => $sMeta)
        @php $sCount = $statusCounts[$sKey] ?? 0; @endphp
        <a href="{{ route('job-applications.index', array_merge(request()->except('page'), ['status' => $sKey])) }}"
           class="btn btn-sm {{ request('status') === $sKey ? 'btn-primary' : 'btn-light border' }}">
            {{ __($sMeta['label']) }}
            <span class="badge badge-inline {{ request('status') === $sKey ? 'badge-light text-dark' : $sMeta['badge'] }} ml-1">{{ $sCount }}</span>
        </a>
    @endforeach
</div>

<div class="card">
    <div class="card-header row gutters-5">
        <div class="col">
            <h5 class="mb-0 h6">{{ __('All Applications') }}</h5>
        </div>
    </div>

    <div class="card-body">
        <form method="GET" action="{{ route('job-applications.index') }}" class="mb-4">
            <div class="form-row align-items-center">
                <div class="col-md-4 mb-2">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-light"><i class="las la-search"></i></span>
                        </div>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            value="{{ request('search') }}"
                            placeholder="{{ __('Search candidate, email, phone, or vacancy...') }}"
                        >
                    </div>
                </div>

                <div class="col-md-3 mb-2">
                    <select name="vacancy_id" class="form-control aiz-selectpicker" data-live-search="true">
                        <option value="">{{ __('All Vacancies') }}</option>
                        @foreach ($vacancies as $vac)
                            <option value="{{ $vac->id }}" @selected((string) request('vacancy_id') === (string) $vac->id)>
                                {{ $vac->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 mb-2">
                    <select name="status" class="form-control aiz-selectpicker">
                        <option value="">{{ __('All Statuses') }}</option>
                        @foreach ($statusMap as $sKey => $sMeta)
                            <option value="{{ $sKey }}" @selected(request('status') === $sKey)>
                                {{ __($sMeta['label']) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 mb-2">
                    <button type="submit" class="btn btn-info mr-1">
                        <i class="las la-filter mr-1"></i> {{ __('Filter') }}
                    </button>
                    @if (request()->hasAny(['search', 'status', 'vacancy_id']))
                        <a href="{{ route('job-applications.index') }}" class="btn btn-light border">
                            {{ __('Reset') }}
                        </a>
                    @endif
                </div>
            </div>
        </form>

        @if ($applications->count())
            <div class="table-responsive">
                <table class="table aiz-table mb-0">
                    <thead>
                        <tr>
                            <th width="40" class="text-center">#</th>
                            <th>{{ __('Candidate') }}</th>
                            <th>{{ __('Applied Position') }}</th>
                            <th>{{ __('Contact') }}</th>
                            <th class="text-center">{{ __('CV') }}</th>
                            <th class="text-center">{{ __('Status') }}</th>
                            <th>{{ __('Submitted') }}</th>
                            <th class="text-right" width="110">{{ __('Options') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($applications as $key => $application)
                            @php
                                $initial = strtoupper(mb_substr(trim((string) $application->candidate_name), 0, 1)) ?: '?';
                                $sMeta = $statusMap[$application->status] ?? ['label' => ucwords(str_replace('_', ' ', (string) $application->status)), 'badge' => 'badge-soft-secondary'];
                            @endphp
                            <tr>
                                <td class="text-center">
                                    {{ ($applications->currentPage() - 1) * $applications->perPage() + $key + 1 }}
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="size-40px rounded-circle bg-soft-primary text-primary font-weight-bold d-flex align-items-center justify-content-center mr-3 flex-shrink-0">
                                            {{ $initial }}
                                        </div>
                                        <div>
                                            <a href="{{ route('job-applications.show', $application) }}" class="text-reset font-weight-bold d-block">
                                                {{ $application->candidate_name }}
                                            </a>
                                            @if ($application->admin_notes)
                                                <small class="text-muted"><i class="las la-sticky-note mr-1"></i>{{ __('Has notes') }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    @if ($application->vacancy)
                                        <span class="badge badge-inline badge-soft-dark mb-1">{{ $application->vacancy->title }}</span>
                                        @if ($application->vacancy->location)
                                            <small class="text-muted d-block"><i class="las la-map-marker mr-1"></i>{{ $application->vacancy->location }}</small>
                                        @endif
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="mailto:{{ $application->email }}" class="d-block text-reset">
                                        <i class="las la-envelope text-muted mr-1"></i>{{ $application->email }}
                                    </a>
                                    @if ($application->phone)
                                        <small class="text-muted d-block">
                                            <i class="las la-phone mr-1"></i>{{ $application->phone }}
                                        </small>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if ($application->cv_path)
                                        <a href="{{ route('job-applications.cv', $application) }}"
                                           class="btn btn-soft-info btn-icon btn-circle btn-sm"
                                           title="{{ $application->cv_original_name ?: __('Download CV') }}">
                                            <i class="las la-download"></i>
                                        </a>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <span class="badge badge-inline {{ $sMeta['badge'] }} p-2">
                                        {{ __($sMeta['label']) }}
                                    </span>
                                </td>

                                <td>
                                    <div>{{ $application->created_at->format('d M Y') }}</div>
                                    <small class="text-muted">{{ $application->created_at->diffForHumans() }}</small>
                                </td>

                                <td class="text-right">
                                    <a href="{{ route('job-applications.show', $application) }}"
                                       class="btn btn-soft-primary btn-icon btn-circle btn-sm"
                                       title="{{ __('Review Application') }}">
                                        <i class="las la-eye"></i>
                                    </a>
                                    @if ($application->cv_path)
                                        <a href="{{ route('job-applications.cv', $application) }}"
                                           class="btn btn-soft-success btn-icon btn-circle btn-sm"
                                           title="{{ __('Download CV') }}">
                                            <i class="las la-file-download"></i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="aiz-pagination mt-4">
                {{ $applications->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="las la-user-tie la-4x text-muted"></i>
                </div>
                <h5>{{ __('No job applications found') }}</h5>
                <p class="text-muted mb-0">
                    {{ __('Candidate applications submitted from the Careers page will appear here.') }}
                </p>
            </div>
        @endif
    </div>
</div>
@endsection
