@extends('backend.layouts.app')

@section('content')
@php
    $statusMap = [
        'new'         => ['label' => 'New',         'badge' => 'badge-soft-info'],
        'in_progress' => ['label' => 'In Progress', 'badge' => 'badge-soft-warning'],
        'resolved'    => ['label' => 'Resolved',    'badge' => 'badge-soft-success'],
        'closed'      => ['label' => 'Closed',      'badge' => 'badge-soft-secondary'],
    ];
    $totalAll = array_sum($statusCounts ?? []);
@endphp

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3 mb-0">{{ __('Company Enquiries') }}</h1>
            <small class="text-muted">{{ __('Review and manage enquiries submitted for subsidiary companies') }}</small>
        </div>
        <div class="col-md-6 text-md-right mt-2 mt-md-0">
            <a href="{{ route('subsidiaries.index') }}" class="btn btn-soft-primary btn-sm">
                <i class="las la-building mr-1"></i> {{ __('Manage Subsidiaries') }}
            </a>
        </div>
    </div>
</div>

{{-- Quick Status Filter Pills --}}
<div class="mb-3 d-flex flex-wrap align-items-center" style="gap: 8px;">
    <a href="{{ route('subsidiary-enquiries.index', request()->except(['status', 'page'])) }}"
       class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-light border' }}">
        {{ __('All') }}
        <span class="badge badge-inline {{ !request('status') ? 'badge-light text-dark' : 'badge-secondary' }} ml-1">{{ $totalAll }}</span>
    </a>
    @foreach ($statusMap as $sKey => $sMeta)
        @php $sCount = $statusCounts[$sKey] ?? 0; @endphp
        <a href="{{ route('subsidiary-enquiries.index', array_merge(request()->except('page'), ['status' => $sKey])) }}"
           class="btn btn-sm {{ request('status') === $sKey ? 'btn-primary' : 'btn-light border' }}">
            {{ __($sMeta['label']) }}
            <span class="badge badge-inline {{ request('status') === $sKey ? 'badge-light text-dark' : $sMeta['badge'] }} ml-1">{{ $sCount }}</span>
        </a>
    @endforeach
</div>

<div class="card">
    <div class="card-header row gutters-5 align-items-center">
        <div class="col">
            <h5 class="mb-0 h6">{{ __('All Company Enquiries') }}</h5>
        </div>
        <div class="col-auto">
            <span class="text-muted fs-12">
                {{ __('Showing') }} {{ $enquiries->count() }} {{ __('of') }} {{ $enquiries->total() }}
            </span>
        </div>
    </div>

    <div class="card-body">
        <form method="GET" action="{{ route('subsidiary-enquiries.index') }}" class="mb-4">
            <div class="form-row align-items-center">
                <div class="col-md-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-light"><i class="las la-search"></i></span>
                        </div>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            value="{{ request('search') }}"
                            placeholder="{{ __('Search sender, email, phone...') }}"
                        >
                    </div>
                </div>

                <div class="col-md-2 mb-md-0">
                    <select name="company_id" class="form-control aiz-selectpicker" data-live-search="true">
                        <option value="">{{ __('All Companies') }}</option>
                        @foreach ($companies as $comp)
                            <option value="{{ $comp->id }}" @selected((string) request('company_id') === (string) $comp->id)>
                                {{ $comp->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 mb-md-0">
                    <select name="status" class="form-control aiz-selectpicker">
                        <option value="">{{ __('All Statuses') }}</option>
                        @foreach ($statusMap as $sKey => $sMeta)
                            <option value="{{ $sKey }}" @selected(request('status') === $sKey)>
                                {{ __($sMeta['label']) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 col-lg-2">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-light text-muted fs-12 px-2">{{ __('From') }}</span>
                        </div>
                        <input
                            type="date"
                            name="date_from"
                            class="form-control px-2"
                            value="{{ request('date_from') }}"
                            title="{{ __('Start Date') }}"
                        >
                    </div>
                </div>

                <div class="col-md-6 col-lg-2 ">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-light text-muted fs-12 px-2">{{ __('To') }}</span>
                        </div>
                        <input
                            type="date"
                            name="date_to"
                            class="form-control px-2"
                            value="{{ request('date_to') }}"
                            title="{{ __('End Date') }}"
                        >
                    </div>
                </div>

                <div class="col-md-12 col-lg-1 d-flex">
                    <button type="submit" class="btn btn-info mr-1" title="{{ __('Filter') }}">
                        <i class="las la-filter"></i>
                    </button>
                    @if (request()->hasAny(['search', 'company_id', 'status', 'date_from', 'date_to']))
                        <a href="{{ route('subsidiary-enquiries.index') }}" class="btn btn-light border" title="{{ __('Reset') }}">
                            <i class="las la-times"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>

        @if ($enquiries->count())
            <div class="table-responsive">
                <table class="table aiz-table mb-0">
                    <thead>
                        <tr>
                            <th width="45" class="text-center">#</th>
                            <th>{{ __('Sender') }}</th>
                            <th>{{ __('Company') }}</th>
                            <th>{{ __('Contact Info') }}</th>
                            <th style="min-width: 240px;">{{ __('Subject & Message') }}</th>
                            <th class="text-center">{{ __('Status') }}</th>
                            <th>{{ __('Received') }}</th>
                            <th class="text-right" width="120">{{ __('Options') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($enquiries as $key => $enquiry)
                            @php
                                $initial = strtoupper(mb_substr(trim((string) $enquiry->name), 0, 1)) ?: '?';
                                $sMeta = $statusMap[$enquiry->status] ?? ['label' => ucwords(str_replace('_', ' ', (string) $enquiry->status)), 'badge' => 'badge-soft-secondary'];
                                $companyName = $enquiry->company?->name ?? __('Deleted Company');
                                $formattedDate = $enquiry->created_at ? $enquiry->created_at->format('d M Y, h:i A') : '—';
                                $relativeDate = $enquiry->created_at ? $enquiry->created_at->diffForHumans() : '';
                            @endphp
                            <tr>
                                <td class="text-center">
                                    {{ ($enquiries->currentPage() - 1) * $enquiries->perPage() + $key + 1 }}
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="size-40px rounded-circle bg-soft-primary text-primary font-weight-bold d-flex align-items-center justify-content-center mr-3 flex-shrink-0">
                                            {{ $initial }}
                                        </div>
                                        <div>
                                            <span class="font-weight-bold text-dark d-block">{{ $enquiry->name }}</span>
                                            @if ($enquiry->admin_notes)
                                                <small class="text-muted"><i class="las la-sticky-note mr-1"></i>{{ __('Has notes') }}</small>
                                            @else
                                                <small class="text-muted">#{{ $enquiry->id }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="badge badge-inline badge-soft-dark p-2">{{ $companyName }}</span>
                                </td>

                                <td>
                                    @if ($enquiry->email)
                                        <a href="mailto:{{ $enquiry->email }}" class="d-block text-reset">
                                            <i class="las la-envelope text-muted mr-1"></i>{{ $enquiry->email }}
                                        </a>
                                    @endif
                                    @if ($enquiry->phone)
                                        <a href="tel:{{ $enquiry->phone }}" class="d-block text-muted fs-12 mt-1">
                                            <i class="las la-phone mr-1"></i>{{ $enquiry->phone }}
                                        </a>
                                    @endif
                                </td>

                                <td>
                                    @if ($enquiry->subject)
                                        <div class="font-weight-bold text-dark fs-13 mb-1">
                                            {{ \Illuminate\Support\Str::limit($enquiry->subject, 50) }}
                                        </div>
                                    @endif
                                    <p class="mb-0 text-muted fs-12" style="max-width: 320px;">
                                        {{ \Illuminate\Support\Str::limit($enquiry->message, 90) }}
                                    </p>
                                </td>

                                <td class="text-center">
                                    <span class="badge badge-inline {{ $sMeta['badge'] }} p-2">
                                        {{ __($sMeta['label']) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="fs-13">{{ $enquiry->created_at ? $enquiry->created_at->format('d M Y') : '—' }}</div>
                                    @if ($relativeDate)
                                        <small class="text-muted">{{ $relativeDate }}</small>
                                    @endif
                                </td>

                                <td class="text-right">
                                    <button
                                        type="button"
                                        class="btn btn-soft-primary btn-icon btn-circle btn-sm view-sub-enquiry-btn"
                                        title="{{ __('View & Manage') }}"
                                        data-action="{{ route('subsidiary-enquiries.update', $enquiry) }}"
                                        data-name="{{ $enquiry->name }}"
                                        data-company="{{ $companyName }}"
                                        data-email="{{ $enquiry->email }}"
                                        data-phone="{{ $enquiry->phone }}"
                                        data-subject="{{ $enquiry->subject ?: __('Company Enquiry') }}"
                                        data-date="{{ $formattedDate }}"
                                        data-message="{{ $enquiry->message }}"
                                        data-status="{{ $enquiry->status }}"
                                        data-notes="{{ $enquiry->admin_notes }}"
                                    >
                                        <i class="las la-eye"></i>
                                    </button>
                                    @if ($enquiry->email)
                                        <a
                                            href="mailto:{{ $enquiry->email }}?subject={{ rawurlencode('Re: ' . ($enquiry->subject ?: $companyName . ' Enquiry')) }}"
                                            class="btn btn-soft-success btn-icon btn-circle btn-sm"
                                            title="{{ __('Reply via Email') }}"
                                        >
                                            <i class="las la-reply"></i>
                                        </a>
                                    @endif
                                    <a
                                        href="javascript:void(0)"
                                        class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete"
                                        data-href="{{ route('subsidiary-enquiries.destroy', $enquiry) }}"
                                        title="{{ __('Delete') }}"
                                    >
                                        <i class="las la-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="aiz-pagination mt-4">
                {{ $enquiries->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="las la-building la-4x text-muted"></i>
                </div>
                <h5>{{ __('No company enquiries found') }}</h5>
                <p class="text-muted mb-3">
                    @if (request()->hasAny(['search', 'company_id', 'status', 'date_from', 'date_to']))
                        {{ __('Try adjusting your search or filter criteria.') }}
                    @else
                        {{ __('Enquiries submitted from subsidiary company pages will appear here.') }}
                    @endif
                </p>
                @if (request()->hasAny(['search', 'company_id', 'status', 'date_from', 'date_to']))
                    <a href="{{ route('subsidiary-enquiries.index') }}" class="btn btn-soft-primary btn-sm">
                        {{ __('Clear Filters') }}
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>

@endsection

@section('modal')
    @include('modals.delete_modal')

    <div id="subsidiary-enquiry-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <form id="sub-enq-form" method="POST" action="">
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
                                <strong id="sub-enq-name"></strong>
                            </div>
                            <div class="col-md-6 mb-2">
                                <small class="text-muted d-block">{{ __('Company') }}</small>
                                <span id="sub-enq-company" class="badge badge-inline badge-soft-dark p-2"></span>
                            </div>
                            <div class="col-md-4 mb-2 mb-md-0">
                                <small class="text-muted d-block">{{ __('Email') }}</small>
                                <a id="sub-enq-email-link" href="#"><span id="sub-enq-email"></span></a>
                            </div>
                            <div class="col-md-4 mb-2 mb-md-0">
                                <small class="text-muted d-block">{{ __('Phone') }}</small>
                                <a id="sub-enq-phone-link" href="#"><span id="sub-enq-phone"></span></a>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted d-block">{{ __('Received') }}</small>
                                <span id="sub-enq-date"></span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">{{ __('Subject') }}</small>
                            <div id="sub-enq-subject" class="font-weight-bold text-dark"></div>
                        </div>

                        <div class="mb-4">
                            <small class="text-muted d-block mb-1">{{ __('Message') }}</small>
                            <div id="sub-enq-message" class="p-3 bg-light rounded border" style="white-space: pre-wrap;"></div>
                        </div>

                        <div class="row gutters-10 pt-3 border-top">
                            <div class="col-md-4 mb-2 mb-md-0">
                                <label class="small font-weight-bold">{{ __('Status') }}</label>
                                <select name="status" id="sub-enq-status" class="form-control">
                                    @foreach ($statusMap as $sKey => $sMeta)
                                        <option value="{{ $sKey }}">{{ __($sMeta['label']) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="small font-weight-bold">{{ __('Admin Notes') }}</label>
                                <textarea name="admin_notes" id="sub-enq-notes" rows="2" class="form-control" placeholder="{{ __('Internal follow-up notes...') }}"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a id="sub-enq-reply" href="#" class="btn btn-soft-success mr-auto">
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
@endsection

@section('script')
<script type="text/javascript">
    $(document).on('click', '.view-sub-enquiry-btn', function () {
        var btn = $(this);
        var email = btn.data('email') || '';
        var phone = btn.data('phone') || '';
        var subject = btn.data('subject') || 'Company Enquiry';

        $('#sub-enq-form').attr('action', btn.data('action'));
        $('#sub-enq-name').text(btn.data('name') || '—');
        $('#sub-enq-company').text(btn.data('company') || '—');
        $('#sub-enq-date').text(btn.data('date') || '—');
        $('#sub-enq-subject').text(subject);
        $('#sub-enq-message').text(btn.data('message') || '');
        $('#sub-enq-status').val(btn.data('status') || 'new');
        $('#sub-enq-notes').val(btn.data('notes') || '');

        if (email) {
            $('#sub-enq-email').text(email);
            $('#sub-enq-email-link').attr('href', 'mailto:' + email);
            $('#sub-enq-reply')
                .attr('href', 'mailto:' + email + '?subject=' + encodeURIComponent('Re: ' + subject))
                .show();
        } else {
            $('#sub-enq-email').text('—');
            $('#sub-enq-email-link').removeAttr('href');
            $('#sub-enq-reply').hide();
        }

        if (phone) {
            $('#sub-enq-phone').text(phone);
            $('#sub-enq-phone-link').attr('href', 'tel:' + phone);
        } else {
            $('#sub-enq-phone').text('—');
            $('#sub-enq-phone-link').removeAttr('href');
        }

        $('#subsidiary-enquiry-modal').modal('show');
    });
</script>
@endsection
