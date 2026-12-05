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
    $sMeta = $statusMap[$jobApplication->status] ?? ['label' => ucwords(str_replace('_', ' ', (string) $jobApplication->status)), 'badge' => 'badge-soft-secondary'];
    $initial = strtoupper(mb_substr(trim((string) $jobApplication->candidate_name), 0, 1)) ?: '?';
    $cvExists = $jobApplication->cv_path && \Illuminate\Support\Facades\Storage::disk('local')->exists($jobApplication->cv_path);
@endphp

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6 d-flex align-items-center">
            <h1 class="h3 mb-0 mr-2">{{ __('Review Job Application') }}</h1>
            <span class="badge badge-inline {{ $sMeta['badge'] }} p-2">{{ __($sMeta['label']) }}</span>
        </div>
        <div class="col-md-6 text-md-right mt-2 mt-md-0">
            <a href="{{ route('job-applications.index') }}" class="btn btn-circle btn-light border btn-sm">
                <i class="las la-arrow-left mr-1"></i> {{ __('Back to Applications') }}
            </a>
        </div>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="las la-check-circle mr-1"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 pl-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row gutters-10">
    {{-- Left Column: Candidate Details, Cover Letter & CV --}}
    <div class="col-lg-8">
        {{-- Candidate Profile Card --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between pb-3 mb-3 border-bottom">
                    <div class="d-flex align-items-center">
                        <div class="size-60px rounded-circle bg-soft-primary text-primary h4 font-weight-bold d-flex align-items-center justify-content-center mb-0 mr-3 flex-shrink-0">
                            {{ $initial }}
                        </div>
                        <div>
                            <h4 class="h5 font-weight-bold mb-1">{{ $jobApplication->candidate_name }}</h4>
                            <div class="text-muted small">
                                <i class="las la-clock mr-1"></i>
                                {{ __('Submitted on') }} {{ $jobApplication->created_at->format('d M Y, h:i A') }}
                                ({{ $jobApplication->created_at->diffForHumans() }})
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row gutters-10">
                    <div class="col-md-6 mb-3">
                        <div class="p-3 bg-light rounded h-100">
                            <small class="text-muted text-uppercase d-block mb-1">{{ __('Applied Vacancy') }}</small>
                            <div class="font-weight-bold">
                                {{ $jobApplication->vacancy?->title ?? '—' }}
                            </div>
                            @if ($jobApplication->vacancy?->company_name || $jobApplication->vacancy?->location)
                                <small class="text-muted d-block mt-1">
                                    {{ collect([$jobApplication->vacancy?->company_name, $jobApplication->vacancy?->location])->filter()->implode(' · ') }}
                                </small>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="p-3 bg-light rounded h-100">
                            <small class="text-muted text-uppercase d-block mb-1">{{ __('Contact Information') }}</small>
                            <div class="mb-1">
                                <i class="las la-envelope text-primary mr-1"></i>
                                <a href="mailto:{{ $jobApplication->email }}" class="text-reset font-weight-medium">
                                    {{ $jobApplication->email }}
                                </a>
                            </div>
                            <div>
                                <i class="las la-phone text-primary mr-1"></i>
                                @if ($jobApplication->phone)
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $jobApplication->phone) }}" class="text-reset">
                                        {{ $jobApplication->phone }}
                                    </a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Cover Letter Card --}}
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0 h6"><i class="las la-file-alt mr-1 text-primary"></i> {{ __('Cover Letter / Message') }}</h5>
            </div>
            <div class="card-body">
                @if ($jobApplication->cover_letter)
                    <div class="text-dark" style="line-height: 1.75; white-space: pre-line;">{{ $jobApplication->cover_letter }}</div>
                @else
                    <p class="text-muted mb-0">{{ __('No cover letter provided.') }}</p>
                @endif
            </div>
        </div>

        {{-- CV Attachment Card --}}
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0 h6"><i class="las la-paperclip mr-1 text-primary"></i> {{ __('Attached CV / Resume') }}</h5>
            </div>
            <div class="card-body">
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between p-3 border rounded bg-light">
                    <div class="d-flex align-items-center mb-2 mb-sm-0">
                        <div class="size-45px rounded bg-soft-info text-info d-flex align-items-center justify-content-center mr-3 flex-shrink-0">
                            <i class="las la-file-pdf la-2x"></i>
                        </div>
                        <div>
                            <div class="font-weight-bold">
                                {{ $jobApplication->cv_original_name ?: __('Candidate CV') }}
                            </div>
                            <small class="text-muted">
                                {{ $cvExists ? __('Ready to download') : __('File not found on storage') }}
                            </small>
                        </div>
                    </div>

                    @if ($cvExists)
                        <a href="{{ route('job-applications.cv', $jobApplication) }}" class="btn btn-info btn-sm">
                            <i class="las la-download mr-1"></i> {{ __('Download CV') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Right Column: Application Status & Internal Notes --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0 h6"><i class="las la-tasks mr-1 text-primary"></i> {{ __('Hiring Decision & Notes') }}</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('job-applications.update', $jobApplication) }}">
                    @csrf
                    @method('PATCH')

                    <div class="form-group">
                        <label class="font-weight-medium">{{ __('Application Status') }}</label>
                        <select name="status" class="form-control aiz-selectpicker" required>
                            @foreach ($statusMap as $sKey => $sMetaItem)
                                <option value="{{ $sKey }}" @selected(old('status', $jobApplication->status) === $sKey)>
                                    {{ __($sMetaItem['label']) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-medium">{{ __('Internal Notes') }}</label>
                        <textarea
                            name="admin_notes"
                            class="form-control"
                            rows="6"
                            placeholder="{{ __('Add interview feedback, reviewer comments, or next steps...') }}"
                        >{{ old('admin_notes', $jobApplication->admin_notes) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="las la-save mr-1"></i> {{ __('Update Application') }}
                    </button>

                    <a href="{{ route('job-applications.index') }}" class="btn btn-light border btn-block mt-2">
                        {{ __('Back to All Applications') }}
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
