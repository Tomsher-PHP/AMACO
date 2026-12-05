@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h1 class="h3 mb-0">{{ __('All Contact Enquiries') }}</h1>
            <small class="text-muted">{{ __('Review and manage incoming messages submitted from the Contact Us form') }}</small>
        </div>
        <div class="col-md-4 text-md-right mt-2 mt-md-0">
            <span class="badge badge-inline badge-soft-primary px-3 py-2 fs-13">
                <i class="las la-envelope mr-1"></i> {{ __('Total') }}: {{ $totalEnquiries }}
            </span>
        </div>
    </div>
</div>

{{-- Summary Stats --}}
<div class="row gutters-10 mb-3">
    <div class="col-md-4">
        <div class="card shadow-none border mb-md-0">
            <div class="card-body d-flex align-items-center py-3">
                <div class="size-45px rounded-circle bg-soft-primary text-primary d-flex align-items-center justify-content-center mr-3 flex-shrink-0">
                    <i class="las la-envelope-open-text la-lg"></i>
                </div>
                <div>
                    <div class="text-muted fs-12">{{ __('Total Enquiries') }}</div>
                    <div class="h4 mb-0 font-weight-bold">{{ $totalEnquiries }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-none border mb-md-0">
            <div class="card-body d-flex align-items-center py-3">
                <div class="size-45px rounded-circle bg-soft-success text-success d-flex align-items-center justify-content-center mr-3 flex-shrink-0">
                    <i class="las la-calendar-day la-lg"></i>
                </div>
                <div>
                    <div class="text-muted fs-12">{{ __('Received Today') }}</div>
                    <div class="h4 mb-0 font-weight-bold">{{ $todayEnquiries }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-none border mb-0">
            <div class="card-body d-flex align-items-center py-3">
                <div class="size-45px rounded-circle bg-soft-info text-info d-flex align-items-center justify-content-center mr-3 flex-shrink-0">
                    <i class="las la-calendar-week la-lg"></i>
                </div>
                <div>
                    <div class="text-muted fs-12">{{ __('This Week') }}</div>
                    <div class="h4 mb-0 font-weight-bold">{{ $weekEnquiries }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header row gutters-5 align-items-center">
        <div class="col">
            <h5 class="mb-0 h6">{{ __('Contact Enquiries') }}</h5>
        </div>
        <div class="col-auto">
            <span class="text-muted fs-12">
                {{ __('Showing') }} {{ $contact->count() }} {{ __('of') }} {{ $contact->total() }}
            </span>
        </div>
    </div>

    <div class="card-body">
        <form method="GET" action="{{ route('enquiries.contact') }}" class="mb-4">
            <div class="form-row align-items-center">
                <div class="col-md-4 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-light"><i class="las la-search"></i></span>
                        </div>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            value="{{ request('search') }}"
                            placeholder="{{ __('Search name, email, phone, subject, or message...') }}"
                        >
                    </div>
                </div>

                <div class="col-md-3 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-light text-muted fs-12">{{ __('From') }}</span>
                        </div>
                        <input
                            type="date"
                            name="date_from"
                            class="form-control"
                            value="{{ request('date_from') }}"
                            title="{{ __('Start Date') }}"
                        >
                    </div>
                </div>

                <div class="col-md-3 mb-md-0">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-light text-muted fs-12">{{ __('To') }}</span>
                        </div>
                        <input
                            type="date"
                            name="date_to"
                            class="form-control"
                            value="{{ request('date_to') }}"
                            title="{{ __('End Date') }}"
                        >
                    </div>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-info mr-1">
                        <i class="las la-filter mr-1"></i> {{ __('Filter') }}
                    </button>
                    @if (request()->hasAny(['search', 'date_from', 'date_to']))
                        <a href="{{ route('enquiries.contact') }}" class="btn btn-light border">
                            {{ __('Reset') }}
                        </a>
                    @endif
                </div>
            </div>
        </form>

        @if ($contact->count())
            <div class="table-responsive">
                <table class="table aiz-table mb-0">
                    <thead>
                        <tr>
                            <th width="45" class="text-center">#</th>
                            <th>{{ __('Sender') }}</th>
                            <th>{{ __('Contact Info') }}</th>
                            <th>{{ __('Subject') }}</th>
                            <th style="min-width: 260px;">{{ __('Message') }}</th>
                            <th>{{ __('Received') }}</th>
                            <th class="text-right" width="120">{{ __('Options') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($contact as $key => $con)
                            @php
                                $initial = strtoupper(mb_substr(trim((string) $con->name), 0, 1)) ?: '?';
                                $subjectLabel = $con->subject ? ucwords(str_replace('_', ' ', $con->subject)) : null;
                                $formattedDate = $con->created_at ? $con->created_at->format('d M Y, h:i A') : '—';
                                $relativeDate = $con->created_at ? $con->created_at->diffForHumans() : '';
                            @endphp
                            <tr>
                                <td class="text-center">
                                    {{ ($contact->currentPage() - 1) * $contact->perPage() + $key + 1 }}
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="size-40px rounded-circle bg-soft-primary text-primary font-weight-bold d-flex align-items-center justify-content-center mr-3 flex-shrink-0">
                                            {{ $initial }}
                                        </div>
                                        <div>
                                            <span class="font-weight-bold text-dark d-block">{{ $con->name }}</span>
                                            <small class="text-muted">#{{ $con->id }}</small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    @if ($con->email)
                                        <a href="mailto:{{ $con->email }}" class="d-block text-reset">
                                            <i class="las la-envelope text-muted mr-1"></i>{{ $con->email }}
                                        </a>
                                    @endif
                                    @if ($con->phone)
                                        <a href="tel:{{ $con->phone }}" class="d-block text-muted fs-12 mt-1">
                                            <i class="las la-phone mr-1"></i>{{ $con->phone }}
                                        </a>
                                    @endif
                                </td>

                                <td>
                                    @if ($subjectLabel)
                                        <span class="badge badge-inline badge-soft-info p-2">
                                            {{ \Illuminate\Support\Str::limit($subjectLabel, 40) }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td>
                                    <p class="mb-0 text-muted fs-13" style="max-width: 340px;">
                                        {{ \Illuminate\Support\Str::limit($con->message, 100) }}
                                    </p>
                                </td>

                                <td>
                                    <div class="fs-13">{{ $con->created_at ? $con->created_at->format('d M Y') : '—' }}</div>
                                    @if ($relativeDate)
                                        <small class="text-muted">{{ $relativeDate }}</small>
                                    @endif
                                </td>

                                <td class="text-right">
                                    <button
                                        type="button"
                                        class="btn btn-soft-primary btn-icon btn-circle btn-sm view-enquiry-btn"
                                        title="{{ __('View Message') }}"
                                        data-name="{{ $con->name }}"
                                        data-email="{{ $con->email }}"
                                        data-phone="{{ $con->phone }}"
                                        data-subject="{{ $subjectLabel ?? __('General Enquiry') }}"
                                        data-date="{{ $formattedDate }}"
                                        data-message="{{ $con->message }}"
                                    >
                                        <i class="las la-eye"></i>
                                    </button>
                                    @if ($con->email)
                                        <a
                                            href="mailto:{{ $con->email }}?subject={{ rawurlencode('Re: ' . ($subjectLabel ?? 'Your Enquiry')) }}"
                                            class="btn btn-soft-success btn-icon btn-circle btn-sm"
                                            title="{{ __('Reply via Email') }}"
                                        >
                                            <i class="las la-reply"></i>
                                        </a>
                                    @endif
                                    <a
                                        href="javascript:void(0)"
                                        class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete"
                                        data-href="{{ route('enquiries.contact.destroy', $con->id) }}"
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
                {{ $contact->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="las la-inbox la-4x text-muted"></i>
                </div>
                <h5>{{ __('No contact enquiries found') }}</h5>
                <p class="text-muted mb-3">
                    @if (request()->hasAny(['search', 'date_from', 'date_to']))
                        {{ __('Try adjusting your search or date range criteria.') }}
                    @else
                        {{ __('Messages submitted from the Contact Us page will appear here.') }}
                    @endif
                </p>
                @if (request()->hasAny(['search', 'date_from', 'date_to']))
                    <a href="{{ route('enquiries.contact') }}" class="btn btn-soft-primary btn-sm">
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

    <div id="enquiry-detail-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h6">
                        <i class="las la-envelope-open-text mr-2 text-primary"></i>{{ __('Enquiry Details') }}
                    </h5>
                    <button type="button" class="close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row gutters-10 mb-3 pb-3 border-bottom">
                        <div class="col-md-6 mb-2">
                            <small class="text-muted d-block">{{ __('Sender Name') }}</small>
                            <strong id="enq-modal-name"></strong>
                        </div>
                        <div class="col-md-6 mb-2">
                            <small class="text-muted d-block">{{ __('Received') }}</small>
                            <span id="enq-modal-date"></span>
                        </div>
                        <div class="col-md-6 mb-2 mb-md-0">
                            <small class="text-muted d-block">{{ __('Email') }}</small>
                            <a id="enq-modal-email-link" href="#"><span id="enq-modal-email"></span></a>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted d-block">{{ __('Phone') }}</small>
                            <a id="enq-modal-phone-link" href="#"><span id="enq-modal-phone"></span></a>
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">{{ __('Subject') }}</small>
                        <span id="enq-modal-subject" class="badge badge-inline badge-soft-info p-2"></span>
                    </div>

                    <div>
                        <small class="text-muted d-block mb-1">{{ __('Message') }}</small>
                        <div id="enq-modal-message" class="p-3 bg-light rounded border" style="white-space: pre-wrap;"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal" data-dismiss="modal">{{ __('Close') }}</button>
                    <a id="enq-modal-reply" href="#" class="btn btn-primary">
                        <i class="las la-reply mr-1"></i> {{ __('Reply via Email') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script type="text/javascript">
    $(document).on('click', '.view-enquiry-btn', function () {
        var btn = $(this);
        var name = btn.data('name') || '—';
        var email = btn.data('email') || '';
        var phone = btn.data('phone') || '';
        var subject = btn.data('subject') || 'General Enquiry';
        var date = btn.data('date') || '—';
        var message = btn.data('message') || '';

        $('#enq-modal-name').text(name);
        $('#enq-modal-date').text(date);
        $('#enq-modal-subject').text(subject);
        $('#enq-modal-message').text(message);

        if (email) {
            $('#enq-modal-email').text(email);
            $('#enq-modal-email-link').attr('href', 'mailto:' + email).show();
            $('#enq-modal-reply')
                .attr('href', 'mailto:' + email + '?subject=' + encodeURIComponent('Re: ' + subject))
                .show();
        } else {
            $('#enq-modal-email').text('—');
            $('#enq-modal-email-link').removeAttr('href');
            $('#enq-modal-reply').hide();
        }

        if (phone) {
            $('#enq-modal-phone').text(phone);
            $('#enq-modal-phone-link').attr('href', 'tel:' + phone);
        } else {
            $('#enq-modal-phone').text('—');
            $('#enq-modal-phone-link').removeAttr('href');
        }

        $('#enquiry-detail-modal').modal('show');
    });
</script>
@endsection
