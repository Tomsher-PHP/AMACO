@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">Services</h1>
        </div>

        <div class="col-md-6 text-md-right">
            <a href="{{ route('service.create') }}"
               class="btn btn-primary btn-sm">
                <i class="las la-plus"></i>
                Add New Service
            </a>
        </div>
    </div>
</div>

<div class="card">

    <div class="card-header">
        <h5 class="mb-0 h6">All Services</h5>
    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($services->count())

            <div class="table-responsive">

                <table class="table aiz-table mb-0">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Service</th>
                            <th>Subsidiary</th>
                            <th>Sort Order</th>
                            <th>Main List</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th class="text-right">Options</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($services as $key => $service)

                            <tr>

                                <td>
                                    {{ ($services->currentPage() - 1) * $services->perPage() + $key + 1 }}
                                </td>

                                <td>

                                    <div class="d-flex align-items-center">

                                        @if($service->image)
                                            <img
                                                src="{{ uploaded_asset($service->image) }}"
                                                class="size-50px rounded"
                                                alt="{{ $service->name }}"
                                            >
                                        @else
                                            <div class="size-50px bg-light rounded d-flex align-items-center justify-content-center">
                                                <i class="las la-image la-2x text-muted"></i>
                                            </div>
                                        @endif

                                        <div class="ml-3">

                                            <div class="font-weight-bold">
                                                {{ $service->name }}
                                            </div>

                                            <small class="text-muted d-block">
                                                /services/{{ $service->slug }}
                                            </small>

                                            <div class="mt-1">
                                                <span class="badge badge-inline badge-soft-info" title="English">
                                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="9" class="mr-1">EN
                                                </span>
                                                @php
                                                    $arTrans = $service->service_translations ? $service->service_translations->where('lang', 'ar')->first() : null;
                                                @endphp
                                                @if($arTrans && !empty($arTrans->name))
                                                    <span class="badge badge-inline badge-soft-success" title="Arabic: {{ $arTrans->name }}">
                                                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="9" class="mr-1">AR
                                                    </span>
                                                @else
                                                    <span class="badge badge-inline badge-soft-secondary text-muted" title="Arabic translation missing">
                                                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="9" class="mr-1">AR (—)
                                                    </span>
                                                @endif
                                            </div>

                                        </div>

                                    </div>

                                </td>

                                <td>
                                    @if($service->subsidiaries && $service->subsidiaries->isNotEmpty())
                                        @foreach($service->subsidiaries as $sub)
                                            <span class="badge badge-inline badge-soft-primary mb-1">{{ $sub->name }}</span>
                                        @endforeach
                                    @elseif($service->subsidiary)
                                        <span class="badge badge-inline badge-soft-primary mb-1">{{ $service->subsidiary->name }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $service->sort_order }}
                                </td>

                                <td>
                                    <label class="aiz-switch aiz-switch-primary mb-0">
                                        <input
                                            type="checkbox"
                                            class="service-main-list-switch"
                                            data-id="{{ $service->id }}"
                                            @checked($service->show_in_main_list ?? true)
                                        >
                                        <span></span>
                                    </label>
                                </td>

                                <td>
                                    <label class="aiz-switch aiz-switch-success mb-0">
                                        <input
                                            type="checkbox"
                                            class="service-status-switch"
                                            data-id="{{ $service->id }}"
                                            data-name="{{ $service->name }}"
                                            @checked($service->status == 1)
                                        >
                                        <span></span>
                                    </label>
                                </td>

                                <td>
                                    {{ $service->created_at?->format('d M Y') }}
                                </td>

                                <td class="text-right">

                                    <a
                                        href="{{ route('service.edit', $service->id) }}?lang=en"
                                        class="btn btn-soft-primary btn-icon btn-circle btn-sm"
                                        title="Edit English"
                                    >
                                        <i class="las la-edit"></i>
                                    </a>

                                    @if(Route::has('services.show'))
                                        <a
                                            href="{{ route('services.show', $service->slug) }}"
                                            target="_blank"
                                            class="btn btn-soft-info btn-icon btn-circle btn-sm"
                                            title="View"
                                        >
                                            <i class="las la-eye"></i>
                                        </a>
                                    @endif

                                    <form
                                        action="{{ route('service.destroy', $service->id) }}"
                                        method="POST"
                                        class="d-inline"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete"
                                            title="Delete"
                                        >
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
                {{ $services->links() }}
            </div>

        @else

            <div class="text-center py-5">

                <div class="mb-3">
                    <i class="las la-concierge-bell la-4x text-muted"></i>
                </div>

                <h5>No services found</h5>

                <p class="text-muted">
                    Start by adding your first service.
                </p>

                <a href="{{ route('service.create') }}"
                   class="btn btn-primary btn-sm">
                    Add New Service
                </a>

            </div>

        @endif

    </div>

</div>

@endsection

@section('modal')
    @include('modals.delete_modal')

    <!-- Status Confirmation Modal -->
    <div id="service-status-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title h6">Status Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                <div class="modal-body text-center">
                    <i class="las la-exclamation-circle text-warning la-3x mb-2 d-block"></i>
                    <p class="mt-1 mb-3" id="service-status-modal-text">Are you sure you want to change the status of this item?</p>
                    <button type="button" class="btn btn-light btn-sm mr-2" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary btn-sm" id="service-status-confirm-btn">Confirm</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        $(document).ready(function() {
            var targetSwitch = null;
            var pendingStatus = null;
            var pendingId = null;
            var isConfirmed = false;

            // When switch is clicked / changed
            $(document).on('change', '.service-status-switch', function (e) {
                targetSwitch = this;
                pendingId = $(this).data('id');
                var isChecked = $(this).is(':checked');
                pendingStatus = isChecked ? 1 : 0;
                var serviceName = $(this).data('name') || 'this service';
                isConfirmed = false;

                var action = isChecked ? 'activate' : 'deactivate';
                $('#service-status-modal-text').html('Are you sure you want to <strong>' + action + '</strong> "' + $('<div>').text(serviceName).html() + '"?');

                // Show confirmation modal
                $('#service-status-modal').modal('show');
            });

            // When user confirms in modal
            $('#service-status-confirm-btn').on('click', function () {
                isConfirmed = true;
                $('#service-status-modal').modal('hide');

                if (targetSwitch && pendingId !== null) {
                    $.post('{{ route('service.status') }}', {
                        _token: '{{ csrf_token() }}',
                        id: pendingId,
                        status: pendingStatus
                    }, function (data) {
                        if (data == 1) {
                            AIZ.plugins.notify('success', 'Status updated successfully');
                        } else {
                            // Revert toggle on failure
                            $(targetSwitch).prop('checked', !targetSwitch.checked);
                            AIZ.plugins.notify('danger', 'Something went wrong');
                        }
                    }).fail(function () {
                        // Revert toggle on network/server error
                        $(targetSwitch).prop('checked', !targetSwitch.checked);
                        AIZ.plugins.notify('danger', 'Network error while updating status');
                    });
                }
            });

            // When modal is closed without confirmation (cancel button, ESC, backdrop click, or X)
            $('#service-status-modal').on('hidden.bs.modal', function () {
                if (!isConfirmed && targetSwitch) {
                    // Revert switch back to its original state
                    $(targetSwitch).prop('checked', !targetSwitch.checked);
                }
                targetSwitch = null;
                pendingStatus = null;
                pendingId = null;
                isConfirmed = false;
            });

            // Toggle main service list visibility
            $(document).on('change', '.service-main-list-switch', function () {
                var el = this;
                var id = $(this).data('id');
                var showInMainList = $(this).is(':checked') ? 1 : 0;

                $.post('{{ route('service.main_list_status') }}', {
                    _token: '{{ csrf_token() }}',
                    id: id,
                    show_in_main_list: showInMainList
                }, function (data) {
                    if (data == 1) {
                        AIZ.plugins.notify('success', 'Main service list visibility updated');
                    } else {
                        $(el).prop('checked', !el.checked);
                        AIZ.plugins.notify('danger', 'Something went wrong');
                    }
                }).fail(function () {
                    $(el).prop('checked', !el.checked);
                    AIZ.plugins.notify('danger', 'Network error while updating visibility');
                });
            });
        });
    </script>
@endsection
