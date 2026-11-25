@extends('backend.layouts.app')

@section('content')
    <div class="aiz-titlebar text-left mt-2 mb-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3">News & Updates</h1>
            </div>

            <div class="col-md-6 text-md-right">
                <a href="{{ route('blog.create') }}" class="btn btn-primary">
                    <i class="las la-plus mr-1"></i>
                    <span>Add New</span>
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header row gutters-5">
                    <div class="col text-center text-md-left">
                        <h5 class="mb-md-0 h6">All News & Updates</h5>
                    </div>
                    <div class="col-md-4">
                        <form class="" id="sort_blogs" action="" method="GET">
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control" id="search"
                                    name="search" @isset($sort_search) value="{{ $sort_search }}" @endisset
                                    placeholder="Type title & hit enter...">
                            </div>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table aiz-table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>News & Update</th>
                                <th class="text-center">Date</th>
                                <th class="text-center">Status</th>
                                <th class="text-right">Options</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($blogs as $key => $blog)
                                <tr>
                                    <td>{{ $key + 1 + ($blogs->currentPage() - 1) * $blogs->perPage() }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($blog->image)
                                                <img src="{{ uploaded_asset($blog->image) }}" class="size-50px rounded mr-3" alt="{{ $blog->name }}" style="object-fit: cover;">
                                            @else
                                                <div class="size-50px bg-light rounded d-flex align-items-center justify-content-center mr-3">
                                                    <i class="las la-newspaper la-2x text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="font-weight-bold text-dark">
                                                    {{ $blog->name }}
                                                </div>
                                                <small class="text-muted d-block">
                                                    /blogs/{{ $blog->slug }}
                                                </small>
                                                <div class="mt-1">
                                                    <span class="badge badge-inline badge-soft-info" title="English">
                                                        <img src="{{ static_asset('assets/img/flags/en.png') }}" height="9" class="mr-1">EN
                                                    </span>
                                                    @php
                                                        $arTrans = $blog->blog_translations ? $blog->blog_translations->where('lang', 'ar')->first() : null;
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
                                    <td class="text-center">
                                        <div>{{ $blog->blog_date ? date('d M, Y', strtotime($blog->blog_date)) : $blog->created_at?->format('d M, Y') }}</div>
                                        <small class="text-muted d-block mt-1">
                                            <i class="las la-clock mr-1"></i>{{ $blog->reading_time }}
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <label class="aiz-switch aiz-switch-success mb-0">
                                            <input
                                                type="checkbox"
                                                class="blog-status-switch"
                                                data-id="{{ $blog->id }}"
                                                data-name="{{ $blog->name }}"
                                                @checked($blog->status == 1)
                                            >
                                            <span></span>
                                        </label>
                                    </td>
                                    <td class="text-right">
                                        <a class="btn btn-soft-info btn-icon btn-circle btn-sm" href="{{ route('blog.show', $blog->id) }}" title="View Details">
                                            <i class="las la-eye"></i>
                                        </a>

                                        <a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{ route('blog.edit', $blog->id) }}" title="Edit">
                                            <i class="las la-edit"></i>
                                        </a>

                                        <a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{ route('blog.delete', $blog->id) }}" title="Delete">
                                            <i class="las la-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        No news & updates found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="aiz-pagination mt-3">
                        {{ $blogs->appends(request()->input())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
      
    </div>
@endsection

@section('modal')
    @include('modals.delete_modal')

    <!-- Status Confirmation Modal -->
    <div id="status-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title h6">Status Confirmation</h4>
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                <div class="modal-body text-center">
                    <i class="las la-exclamation-circle text-warning la-3x mb-2 d-block"></i>
                    <p class="mt-1 mb-3" id="status-modal-text">Are you sure you want to change the status of this item?</p>
                    <button type="button" class="btn btn-light btn-sm mr-2" id="status-cancel-btn" data-dismiss="modal" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary btn-sm" id="status-confirm-btn">Confirm</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        function sort_blogs(el) {
            $('#sort_blogs').submit();
        }

        $(document).ready(function() {
            var targetSwitch = null;
            var pendingStatus = null;
            var pendingId = null;
            var isConfirmed = false;

            // When switch is clicked / changed
            $(document).on('change', '.blog-status-switch', function (e) {
                targetSwitch = this;
                pendingId = $(this).data('id');
                var isChecked = $(this).is(':checked');
                pendingStatus = isChecked ? 1 : 0;
                var blogName = $(this).data('name') || 'this news item';
                isConfirmed = false;

                var action = isChecked ? 'activate' : 'deactivate';
                $('#status-modal-text').html('Are you sure you want to <strong>' + action + '</strong> "' + $('<div>').text(blogName).html() + '"?');

                // Show confirmation modal
                $('#status-modal').modal('show');
            });

            // When user confirms in modal
            $('#status-confirm-btn').on('click', function () {
                isConfirmed = true;
                $('#status-modal').modal('hide');

                if (targetSwitch && pendingId !== null) {
                    $.post('{{ route('blog.status') }}', {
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
            $('#status-modal').on('hidden.bs.modal', function () {
                if (!isConfirmed && targetSwitch) {
                    // Revert switch back to its original state
                    $(targetSwitch).prop('checked', !targetSwitch.checked);
                }
                targetSwitch = null;
                pendingStatus = null;
                pendingId = null;
                isConfirmed = false;
            });
        });
    </script>
@endsection
