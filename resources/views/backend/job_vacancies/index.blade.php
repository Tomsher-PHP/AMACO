@extends('backend.layouts.app')

@section('content')
<div class="aiz-titlebar mt-2 mb-4 d-flex justify-content-between align-items-center">
    <h1 class="h3 mb-0">{{ __('Job Vacancies') }}</h1>

    <a href="{{ route('job-vacancies.create') }}"
       class="btn btn-primary">
        <i class="las la-plus mr-1"></i> {{ __('Add Vacancy') }}
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" class="mb-4">
            <div class="form-row">
                <div class="col-md-6 mb-1">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="{{ __('Search vacancies by title, company, or location...') }}"
                    >
                </div>

                <div class="col-md-3 mb-1">
                    <select name="status" class="form-control aiz-selectpicker">
                        <option value="">{{ __('All statuses') }}</option>
                        @foreach (['draft' => 'Draft', 'published' => 'Published', 'closed' => 'Closed'] as $status => $label)
                            <option value="{{ $status }}"
                                @selected(request('status') === $status)>
                                {{ __($label) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 mb-1">
                    <button class="btn btn-info mr-1">
                        <i class="las la-filter mr-1"></i> {{ __('Filter') }}
                    </button>
                    <a href="{{ route('job-vacancies.index') }}"
                       class="btn btn-light">{{ __('Reset') }}</a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table aiz-table mb-0">
                <thead>
                    <tr>
                        <th width="40" class="text-center">#</th>
                        <th>{{ __('Job Title') }}</th>
                        <th class="text-center">{{ __('Translations') }}</th>
                        <th>{{ __('Company') }}</th>
                        <th>{{ __('Location') }}</th>
                        <th class="text-center">{{ __('Status') }}</th>
                        <th class="text-center">{{ __('Applications') }}</th>
                        <th class="text-center">{{ __('Deadline') }}</th>
                        <th class="text-right" width="100">{{ __('Actions') }}</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($vacancies as $key => $vacancy)
                        @php
                            $arTranslation = $vacancy->job_vacancy_translations->where('lang', 'ar')->first();
                            $hasArabic = $arTranslation && (!empty($arTranslation->title) || !empty($arTranslation->description));
                        @endphp
                        <tr>
                            <td class="text-center align-middle">
                                {{ ($vacancies->currentPage() - 1) * $vacancies->perPage() + $key + 1 }}
                            </td>
                            <td class="align-middle">
                                <div class="font-weight-bold text-dark">{{ $vacancy->title }}</div>
                                @if($hasArabic && !empty($arTranslation->title))
                                    <small class="text-muted d-block" dir="rtl">
                                        {{ $arTranslation->title }}
                                    </small>
                                @endif
                                <small class="text-muted">
                                    <span class="badge badge-inline badge-light text-capitalize">{{ str_replace('_', ' ', $vacancy->employment_type) }}</span>
                                    <span class="badge badge-inline badge-light text-capitalize">{{ $vacancy->workplace_type }}</span>
                                </small>
                            </td>
                            <td class="text-center align-middle">
                                <span class="badge badge-inline badge-success" title="English active">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="10" class="mr-1"> EN
                                </span>
                                @if($hasArabic)
                                    <span class="badge badge-inline badge-info" title="Arabic translation active">
                                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="10" class="mr-1"> AR
                                    </span>
                                @else
                                    <span class="badge badge-inline badge-secondary" title="Arabic translation missing">
                                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="10" class="mr-1"> Missing
                                    </span>
                                @endif
                            </td>
                            <td class="align-middle">
                                <div>{{ $vacancy->company_name ?: '—' }}</div>
                                @if($hasArabic && !empty($arTranslation->company_name))
                                    <small class="text-muted d-block" dir="rtl">{{ $arTranslation->company_name }}</small>
                                @endif
                            </td>
                            <td class="align-middle">
                                <div>{{ $vacancy->location ?: '—' }}</div>
                                @if($hasArabic && !empty($arTranslation->location))
                                    <small class="text-muted d-block" dir="rtl">{{ $arTranslation->location }}</small>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                @if($vacancy->status === 'published')
                                    <span class="badge badge-inline badge-success">{{ __('Published') }}</span>
                                @elseif($vacancy->status === 'draft')
                                    <span class="badge badge-inline badge-warning">{{ __('Draft') }}</span>
                                @else
                                    <span class="badge badge-inline badge-danger">{{ __('Closed') }}</span>
                                @endif

                                @if($vacancy->is_featured)
                                    <span class="badge badge-inline badge-primary mt-1 d-block">{{ __('Featured') }}</span>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                @if($vacancy->applications_count > 0)
                                    <a href="{{ route('job-applications.index') }}?vacancy_id={{ $vacancy->id }}" class="badge badge-inline badge-primary p-2">
                                        <i class="las la-user-tie mr-1"></i> {{ $vacancy->applications_count }}
                                    </a>
                                @else
                                    <span class="badge badge-inline badge-light">0</span>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                {{ $vacancy->application_deadline ? date('d M Y', strtotime($vacancy->application_deadline)) : '—' }}
                            </td>
                            <td class="text-right align-middle">
                                <a
                                    href="{{ route('job-vacancies.edit', $vacancy) }}"
                                    class="btn btn-soft-primary btn-icon btn-circle btn-sm"
                                    title="{{ __('Edit') }}"
                                >
                                    <i class="las la-edit"></i>
                                </a>

                                <form
                                    action="{{ route('job-vacancies.destroy', $vacancy) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('{{ __('Delete this vacancy and its application records?') }}')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-soft-danger btn-icon btn-circle btn-sm"
                                        title="{{ __('Delete') }}"
                                    >
                                        <i class="las la-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                {{ __('No vacancies found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="aiz-pagination mt-3">
            {{ $vacancies->links() }}
        </div>
    </div>
</div>
@endsection
