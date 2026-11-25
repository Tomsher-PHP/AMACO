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
                                        {{ $blog->blog_date ? date('d M, Y', strtotime($blog->blog_date)) : $blog->created_at?->format('d M, Y') }}
                                    </td>
                                    <td class="text-center">
                                        <label class="aiz-switch aiz-switch-success mb-0">
                                            <input type="checkbox" onchange="update_status(this)" value="{{ $blog->id }}"
                                                @checked($blog->status == 1)>
                                            <span></span>
                                        </label>
                                    </td>
                                    <td class="text-right">
                                        @if(Route::has('blogs.details') && $blog->slug)
                                            <a class="btn btn-soft-info btn-icon btn-circle btn-sm" href="{{ route('blogs.details', $blog->slug) }}" target="_blank" title="View Public Page">
                                                <i class="las la-eye"></i>
                                            </a>
                                        @endif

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
@endsection

@section('script')
    <script type="text/javascript">
        function sort_blogs(el) {
            $('#sort_blogs').submit();
        }

        function update_status(el) {
            var status = el.checked ? 1 : 0;
            $.post('{{ route('blog.status') }}', {
                _token: '{{ csrf_token() }}',
                id: el.value,
                status: status
            }, function(data) {
                if (data == 1) {
                    AIZ.plugins.notify('success', 'Status updated successfully');
                } else {
                    AIZ.plugins.notify('danger', 'Something went wrong');
                }
            });
        }
    </script>
@endsection
