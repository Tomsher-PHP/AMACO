@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3 font-weight-bold mb-1">{{ __('Edit Banner') }}</h1>
            <p class="text-muted mb-0">{{ __('Update banner configuration, desktop/mobile images, and translations.') }}</p>
        </div>
        <div class="col-md-6 text-md-right mt-3 mt-md-0">
            <a href="{{ route('banners.index') }}" class="btn btn-light btn-sm">
                <i class="las la-arrow-left mr-1"></i> {{ __('Back to All Banners') }}
            </a>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('banners.update', $banner) }}" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <input type="hidden" name="lang" value="{{ $lang ?? 'en' }}">
    @include('backend.banners._form', ['banner' => $banner])
</form>

@endsection

@section('script')
<script type="text/javascript">
    $(document).ready(function() {
        banner_form();
        toggleBannerType();
    });

    function toggleBannerType() {
        var type = $('#banner_type').val();
        if (type === 'video') {
            $('#imageFields').addClass('d-none');
            $('#videoFields').removeClass('d-none');
            $('#arImageField').addClass('d-none');
            $('#arVideoField').removeClass('d-none');
        } else {
            $('#imageFields').removeClass('d-none');
            $('#videoFields').addClass('d-none');
            $('#arImageField').removeClass('d-none');
            $('#arVideoField').addClass('d-none');
        }
    }

    function banner_form() {
        var link_type = $('#link_type').val();
        var old_data = "{{ old('link', old('link_ref_id', $banner->link ?? $banner->link_ref_id)) }}";
        $.post('{{ route('banners.get_form') }}', {
            _token: '{{ csrf_token() }}',
            link_type: link_type,
            old_data: old_data,
        }, function(data) {
            $('#banner_form').html(data);
        });
    }
</script>
@endsection
