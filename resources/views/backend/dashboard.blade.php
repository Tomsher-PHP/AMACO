@extends('backend.layouts.app')

@section('style')
<style>
    .dash-welcome {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    }
    .dash-kpi {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        position: relative;
        overflow: hidden;
    }
    .dash-kpi::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
    }
    .dash-kpi-primary::before { background: #4f46e5; }
    .dash-kpi-info::before { background: #0284c7; }
    .dash-kpi-warning::before { background: #d97706; }
    .dash-kpi-success::before { background: #059669; }
    .dash-kpi:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.07);
        border-color: #cbd5e1;
    }
    .dash-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .dash-kpi-num {
        font-size: 1.85rem;
        line-height: 1.1;
        font-weight: 700;
        color: #0f172a;
        font-variant-numeric: tabular-nums;
    }
    .dash-panel {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        overflow: hidden;
    }
    .dash-panel-header {
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .dash-feed-item {
        padding: 14px 20px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        transition: background-color 0.15s ease;
    }
    .dash-feed-item:last-child {
        border-bottom: none;
    }
    .dash-feed-item:hover {
        background-color: #f8fafc;
    }
    .dash-avatar {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
        flex-shrink: 0;
    }
    .dash-pill {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        line-height: 1.4;
        white-space: nowrap;
    }
    .dash-pill-info { background: #e0f2fe; color: #0369a1; }
    .dash-pill-warning { background: #fef3c7; color: #b45309; }
    .dash-pill-primary { background: #e0e7ff; color: #4338ca; }
    .dash-pill-success { background: #d1fae5; color: #047857; }
    .dash-pill-danger { background: #fee2e2; color: #b91c1c; }
    .dash-pill-secondary { background: #f1f5f9; color: #475569; }
</style>
@endsection

@section('content')
@php
    $user = Auth::user();
    $appStatusMap = [
        'submitted'    => ['label' => 'Submitted',    'pill' => 'dash-pill-info'],
        'under_review' => ['label' => 'Under Review', 'pill' => 'dash-pill-warning'],
        'shortlisted'  => ['label' => 'Shortlisted',  'pill' => 'dash-pill-primary'],
        'hired'        => ['label' => 'Hired',        'pill' => 'dash-pill-success'],
        'rejected'     => ['label' => 'Rejected',     'pill' => 'dash-pill-danger'],
    ];
    $enqStatusMap = [
        'new'         => ['label' => 'New',         'pill' => 'dash-pill-info'],
        'in_progress' => ['label' => 'In Progress', 'pill' => 'dash-pill-warning'],
        'resolved'    => ['label' => 'Resolved',    'pill' => 'dash-pill-success'],
        'closed'      => ['label' => 'Closed',      'pill' => 'dash-pill-secondary'],
    ];
@endphp

{{-- Welcome Header & Quick Actions --}}
<div class="dash-welcome p-4 mb-4">
    <div class="row align-items-center">
        <div class="col-lg-6">
            <div class="text-muted fs-12 mb-1">{{ now()->format('l, d M Y') }}</div>
            <h1 class="h4 mb-1 font-weight-bold text-dark">{{ __('Welcome back') }}, {{ $user->name }}</h1>
            <p class="text-muted mb-0 fs-13">{{ __('AMACO Investment Group - Admin Overview') }}</p>
        </div>
        <div class="col-lg-6 text-lg-right mt-3 mt-lg-0 d-flex flex-wrap justify-content-lg-end" style="gap: 8px;">
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-light border">
                <i class="las la-external-link-alt mr-1"></i> {{ __('Website') }}
            </a>
            <a href="{{ route('cache.clear') }}" class="btn btn-sm btn-dark">
                <i class="las la-sync mr-1"></i> {{ __('Clear Cache') }}
            </a>
        </div>
    </div>
</div>

{{-- Primary KPI Cards --}}
<div class="row gutters-10 mb-4">
    @can('manage_company_enquiries')
        <div class="col-sm-6 col-xl-3 mb-3 mb-xl-0">
            <a href="{{ route('subsidiary-enquiries.index') }}" class="text-reset text-decoration-none d-block h-100">
                <div class="dash-kpi dash-kpi-primary p-3 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted fs-12 font-weight-bold text-uppercase">{{ __('Company Enquiries') }}</span>
                        <div class="dash-kpi-icon bg-soft-primary text-primary">
                            <i class="las la-envelope-open-text"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between">
                        <div class="dash-kpi-num">{{ $stats['company_enquiries_total'] }}</div>
                        <span class="dash-pill dash-pill-primary">{{ $stats['company_enquiries_new'] }} {{ __('new') }}</span>
                    </div>
                </div>
            </a>
        </div>
    @endcan

    @can('manage_contact_enquiries')
        <div class="col-sm-6 col-xl-3 mb-3 mb-xl-0">
            <a href="{{ route('enquiries.contact') }}" class="text-reset text-decoration-none d-block h-100">
                <div class="dash-kpi dash-kpi-info p-3 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted fs-12 font-weight-bold text-uppercase">{{ __('Contact Enquiries') }}</span>
                        <div class="dash-kpi-icon bg-soft-info text-info">
                            <i class="las la-mail-bulk"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between">
                        <div class="dash-kpi-num">{{ $stats['contact_enquiries_total'] }}</div>
                        <span class="dash-pill dash-pill-info">{{ $stats['contact_enquiries_today'] }} {{ __('today') }}</span>
                    </div>
                </div>
            </a>
        </div>
    @endcan

    @can('manage_job_applications')
        <div class="col-sm-6 col-xl-3 mb-3 mb-sm-0">
            <a href="{{ route('job-applications.index') }}" class="text-reset text-decoration-none d-block h-100">
                <div class="dash-kpi dash-kpi-warning p-3 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted fs-12 font-weight-bold text-uppercase">{{ __('Job Applications') }}</span>
                        <div class="dash-kpi-icon bg-soft-warning text-warning">
                            <i class="las la-user-tie"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between">
                        <div class="dash-kpi-num">{{ $stats['applications_total'] }}</div>
                        <span class="dash-pill dash-pill-warning">{{ $stats['applications_pending'] }} {{ __('pending') }}</span>
                    </div>
                </div>
            </a>
        </div>
    @endcan

    @can('manage_subsidiaries')
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('subsidiaries.index') }}" class="text-reset text-decoration-none d-block h-100">
                <div class="dash-kpi dash-kpi-success p-3 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted fs-12 font-weight-bold text-uppercase">{{ __('Subsidiaries') }}</span>
                        <div class="dash-kpi-icon bg-soft-success text-success">
                            <i class="las la-building"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between">
                        <div class="dash-kpi-num">{{ $stats['subsidiaries_total'] }}</div>
                        <span class="dash-pill dash-pill-success">{{ $stats['subsidiaries_published'] }} {{ __('published') }}</span>
                    </div>
                </div>
            </a>
        </div>
    @endcan
</div>

{{-- Recent Activity Feeds (Card Lists, no tables) --}}
<div class="row gutters-10">
    @can('manage_company_enquiries')
        <div class="col-lg-6 mb-3">
            <div class="dash-panel h-100">
                <div class="dash-panel-header">
                    <h5 class="mb-0 h6 font-weight-bold text-dark">
                        <i class="las la-envelope-open-text text-primary mr-1"></i> {{ __('Recent Company Enquiries') }}
                    </h5>
                    <a href="{{ route('subsidiary-enquiries.index') }}" class="btn btn-xs btn-light border">{{ __('View All') }}</a>
                </div>
                @forelse ($recentCompanyEnquiries as $enq)
                    @php
                        $sMeta = $enqStatusMap[$enq->status] ?? ['label' => ucfirst($enq->status), 'pill' => 'dash-pill-secondary'];
                        $initial = strtoupper(mb_substr(trim((string) $enq->name), 0, 1)) ?: '?';
                    @endphp
                    <div class="dash-feed-item">
                        <div class="d-flex align-items-center min-w-0">
                            <div class="dash-avatar bg-soft-primary text-primary mr-3">{{ $initial }}</div>
                            <div class="min-w-0">
                                <div class="font-weight-bold text-dark fs-13 text-truncate">{{ $enq->name }}</div>
                                <div class="text-muted fs-12 text-truncate">{{ $enq->company?->name ?? 'â€”' }}</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center flex-shrink-0" style="gap: 10px;">
                            <div class="text-right">
                                <span class="dash-pill {{ $sMeta['pill'] }}">{{ __($sMeta['label']) }}</span>
                                <div class="text-muted fs-11 mt-1">{{ $enq->created_at ? $enq->created_at->diffForHumans() : 'â€”' }}</div>
                            </div>
                            <button
                                type="button"
                                class="btn btn-soft-primary btn-icon btn-circle btn-sm dash-view-company-enq"
                                title="{{ __('View') }}"
                                data-action="{{ route('subsidiary-enquiries.update', $enq) }}"
                                data-name="{{ $enq->name }}"
                                data-company="{{ $enq->company?->name ?? 'â€”' }}"
                                data-email="{{ $enq->email }}"
                                data-phone="{{ $enq->phone }}"
                                data-subject="{{ $enq->subject ?: __('Company Enquiry') }}"
                                data-date="{{ $enq->created_at ? $enq->created_at->format('d M Y, h:i A') : 'â€”' }}"
                                data-message="{{ $enq->message }}"
                                data-status="{{ $enq->status }}"
                                data-notes="{{ $enq->admin_notes }}"
                            >
                                <i class="las la-eye"></i>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-5 fs-13">{{ __('No company enquiries yet.') }}</div>
                @endforelse
            </div>
        </div>
    @endcan

    @can('manage_contact_enquiries')
        <div class="col-lg-6 mb-3">
            <div class="dash-panel h-100">
                <div class="dash-panel-header">
                    <h5 class="mb-0 h6 font-weight-bold text-dark">
                        <i class="las la-mail-bulk text-info mr-1"></i> {{ __('Recent Contact Enquiries') }}
                    </h5>
                    <a href="{{ route('enquiries.contact') }}" class="btn btn-xs btn-light border">{{ __('View All') }}</a>
                </div>
                @forelse ($recentContactEnquiries as $con)
                    @php $initial = strtoupper(mb_substr(trim((string) $con->name), 0, 1)) ?: '?'; @endphp
                    <div class="dash-feed-item">
                        <div class="d-flex align-items-center min-w-0">
                            <div class="dash-avatar bg-soft-info text-info mr-3">{{ $initial }}</div>
                            <div class="min-w-0">
                                <div class="font-weight-bold text-dark fs-13 text-truncate">{{ $con->name }}</div>
                                <div class="text-muted fs-12 text-truncate">{{ \Illuminate\Support\Str::limit($con->subject ?: $con->message, 45) }}</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center flex-shrink-0" style="gap: 10px;">
                            <div class="text-right">
                                <div class="text-dark fs-12">{{ $con->email }}</div>
                                <div class="text-muted fs-11 mt-1">{{ $con->created_at ? $con->created_at->diffForHumans() : 'â€”' }}</div>
                            </div>
                            <button
                                type="button"
                                class="btn btn-soft-info btn-icon btn-circle btn-sm dash-view-contact-enq"
                                title="{{ __('View') }}"
                                data-name="{{ $con->name }}"
                                data-email="{{ $con->email }}"
                                data-phone="{{ $con->phone }}"
                                data-subject="{{ $con->subject ? ucwords(str_replace('_', ' ', $con->subject)) : __('General Enquiry') }}"
                                data-date="{{ $con->created_at ? $con->created_at->format('d M Y, h:i A') : 'â€”' }}"
                                data-message="{{ $con->message }}"
                            >
                                <i class="las la-eye"></i>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-5 fs-13">{{ __('No contact enquiries yet.') }}</div>
                @endforelse
            </div>
        </div>
    @endcan

    @can('manage_job_applications')
        <div class="col-lg-12 mb-3">
            <div class="dash-panel">
                <div class="dash-panel-header">
                    <h5 class="mb-0 h6 font-weight-bold text-dark">
                        <i class="las la-user-tie text-warning mr-1"></i> {{ __('Recent Job Applications') }}
                    </h5>
                    <a href="{{ route('job-applications.index') }}" class="btn btn-xs btn-light border">{{ __('View All') }}</a>
                </div>
                @forelse ($recentApplications as $app)
                    @php
                        $aMeta = $appStatusMap[$app->status] ?? ['label' => ucwords(str_replace('_', ' ', $app->status)), 'pill' => 'dash-pill-secondary'];
                        $initial = strtoupper(mb_substr(trim((string) $app->candidate_name), 0, 1)) ?: '?';
                    @endphp
                    <div class="dash-feed-item">
                        <div class="d-flex align-items-center min-w-0">
                            <div class="dash-avatar bg-soft-warning text-warning mr-3">{{ $initial }}</div>
                            <div class="min-w-0">
                                <a href="{{ route('job-applications.show', $app) }}" class="font-weight-bold text-dark fs-13 d-block text-truncate">
                                    {{ $app->candidate_name }}
                                </a>
                                <div class="text-muted fs-12 text-truncate">
                                    {{ $app->vacancy?->title ?? 'â€”' }} &bull; {{ $app->email }}
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center flex-shrink-0" style="gap: 10px;">
                            <div class="text-right">
                                <span class="dash-pill {{ $aMeta['pill'] }}">{{ __($aMeta['label']) }}</span>
                                <div class="text-muted fs-11 mt-1">{{ $app->created_at ? $app->created_at->diffForHumans() : 'â€”' }}</div>
                            </div>
                            <a href="{{ route('job-applications.show', $app) }}"
                               class="btn btn-soft-warning btn-icon btn-circle btn-sm"
                               title="{{ __('View') }}">
                                <i class="las la-eye"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-5 fs-13">{{ __('No job applications yet.') }}</div>
                @endforelse
            </div>
        </div>
    @endcan
</div>
@endsection

@section('modal')
    {{-- Company Enquiry Modal --}}
    <div id="dash-company-enquiry-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <form id="dash-ce-form" method="POST" action="">
                    @csrf
                    @method('PATCH')
                    <div class="modal-header">
                        <h5 class="modal-title h6">
                            <i class="las la-building mr-2 text-primary"></i>{{ __('Company Enquiry Details') }}
                        </h5>
                        <button type="button" class="close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row gutters-10 mb-3 pb-3 border-bottom">
                            <div class="col-md-6 mb-2">
                                <small class="text-muted d-block">{{ __('Sender Name') }}</small>
                                <strong id="dash-ce-name"></strong>
                            </div>
                            <div class="col-md-6 mb-2">
                                <small class="text-muted d-block">{{ __('Company') }}</small>
                                <span id="dash-ce-company" class="dash-pill dash-pill-secondary"></span>
                            </div>
                            <div class="col-md-4 mb-2 mb-md-0">
                                <small class="text-muted d-block">{{ __('Email') }}</small>
                                <a id="dash-ce-email-link" href="#"><span id="dash-ce-email"></span></a>
                            </div>
                            <div class="col-md-4 mb-2 mb-md-0">
                                <small class="text-muted d-block">{{ __('Phone') }}</small>
                                <a id="dash-ce-phone-link" href="#"><span id="dash-ce-phone"></span></a>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted d-block">{{ __('Received') }}</small>
                                <span id="dash-ce-date"></span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">{{ __('Subject') }}</small>
                            <div id="dash-ce-subject" class="font-weight-bold text-dark"></div>
                        </div>
                        <div class="mb-4">
                            <small class="text-muted d-block mb-1">{{ __('Message') }}</small>
                            <div id="dash-ce-message" class="p-3 bg-light rounded border" style="white-space: pre-wrap;"></div>
                        </div>
                        <div class="row gutters-10 pt-3 border-top">
                            <div class="col-md-4 mb-2 mb-md-0">
                                <label class="small font-weight-bold">{{ __('Status') }}</label>
                                <select name="status" id="dash-ce-status" class="form-control">
                                    @foreach ($enqStatusMap as $sKey => $sMeta)
                                        <option value="{{ $sKey }}">{{ __($sMeta['label']) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="small font-weight-bold">{{ __('Admin Notes') }}</label>
                                <textarea name="admin_notes" id="dash-ce-notes" rows="2" class="form-control" placeholder="{{ __('Internal follow-up notes...') }}"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a id="dash-ce-reply" href="#" class="btn btn-soft-success mr-auto">
                            <i class="las la-reply mr-1"></i> {{ __('Reply via Email') }}
                        </a>
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal" data-dismiss="modal">{{ __('Close') }}</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="las la-save mr-1"></i> {{ __('Save Changes') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Contact Enquiry Modal --}}
    <div id="dash-contact-enquiry-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h6">
                        <i class="las la-envelope-open-text mr-2 text-info"></i>{{ __('Contact Enquiry Details') }}
                    </h5>
                    <button type="button" class="close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row gutters-10 mb-3 pb-3 border-bottom">
                        <div class="col-md-6 mb-2">
                            <small class="text-muted d-block">{{ __('Sender Name') }}</small>
                            <strong id="dash-con-name"></strong>
                        </div>
                        <div class="col-md-6 mb-2">
                            <small class="text-muted d-block">{{ __('Received') }}</small>
                            <span id="dash-con-date"></span>
                        </div>
                        <div class="col-md-6 mb-2 mb-md-0">
                            <small class="text-muted d-block">{{ __('Email') }}</small>
                            <a id="dash-con-email-link" href="#"><span id="dash-con-email"></span></a>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted d-block">{{ __('Phone') }}</small>
                            <a id="dash-con-phone-link" href="#"><span id="dash-con-phone"></span></a>
                        </div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">{{ __('Subject') }}</small>
                        <div id="dash-con-subject" class="font-weight-bold text-dark"></div>
                    </div>
                    <div>
                        <small class="text-muted d-block mb-1">{{ __('Message') }}</small>
                        <div id="dash-con-message" class="p-3 bg-light rounded border" style="white-space: pre-wrap;"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal" data-dismiss="modal">{{ __('Close') }}</button>
                    <a id="dash-con-reply" href="#" class="btn btn-primary">
                        <i class="las la-reply mr-1"></i> {{ __('Reply via Email') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script type="text/javascript">
    $(document).on('click', '.dash-view-company-enq', function () {
        var btn = $(this);
        var email = btn.data('email') || '';
        var phone = btn.data('phone') || '';
        var subject = btn.data('subject') || 'Company Enquiry';

        $('#dash-ce-form').attr('action', btn.data('action'));
        $('#dash-ce-name').text(btn.data('name') || 'â€”');
        $('#dash-ce-company').text(btn.data('company') || 'â€”');
        $('#dash-ce-date').text(btn.data('date') || 'â€”');
        $('#dash-ce-subject').text(subject);
        $('#dash-ce-message').text(btn.data('message') || '');
        $('#dash-ce-status').val(btn.data('status') || 'new');
        $('#dash-ce-notes').val(btn.data('notes') || '');

        if (email) {
            $('#dash-ce-email').text(email);
            $('#dash-ce-email-link').attr('href', 'mailto:' + email);
            $('#dash-ce-reply').attr('href', 'mailto:' + email + '?subject=' + encodeURIComponent('Re: ' + subject)).show();
        } else {
            $('#dash-ce-email').text('â€”');
            $('#dash-ce-email-link').removeAttr('href');
            $('#dash-ce-reply').hide();
        }

        if (phone) {
            $('#dash-ce-phone').text(phone);
            $('#dash-ce-phone-link').attr('href', 'tel:' + phone);
        } else {
            $('#dash-ce-phone').text('â€”');
            $('#dash-ce-phone-link').removeAttr('href');
        }

        $('#dash-company-enquiry-modal').modal('show');
    });

    $(document).on('click', '.dash-view-contact-enq', function () {
        var btn = $(this);
        var email = btn.data('email') || '';
        var phone = btn.data('phone') || '';
        var subject = btn.data('subject') || 'General Enquiry';

        $('#dash-con-name').text(btn.data('name') || 'â€”');
        $('#dash-con-date').text(btn.data('date') || 'â€”');
        $('#dash-con-subject').text(subject);
        $('#dash-con-message').text(btn.data('message') || '');

        if (email) {
            $('#dash-con-email').text(email);
            $('#dash-con-email-link').attr('href', 'mailto:' + email);
            $('#dash-con-reply').attr('href', 'mailto:' + email + '?subject=' + encodeURIComponent('Re: ' + subject)).show();
        } else {
            $('#dash-con-email').text('â€”');
            $('#dash-con-email-link').removeAttr('href');
            $('#dash-con-reply').hide();
        }

        if (phone) {
            $('#dash-con-phone').text(phone);
            $('#dash-con-phone-link').attr('href', 'tel:' + phone);
        } else {
            $('#dash-con-phone').text('â€”');
            $('#dash-con-phone-link').removeAttr('href');
        }

        $('#dash-contact-enquiry-modal').modal('show');
    });
</script>
@endsection
