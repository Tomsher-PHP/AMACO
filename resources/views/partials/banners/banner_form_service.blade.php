<div class="form-group row">
    <label class="col-md-3 col-form-label font-weight-medium">{{ __('Service') }} <span class="text-danger">*</span></label>
    <div class="col-md-9">
        <select class="form-control form-control-sm aiz-selectpicker" title="{{ __('Select a service') }}" name="link_ref_id" id="link_ref_id" data-live-search="true" required>
            @foreach ($services as $service)
                <option {{ $old_data == $service->id ? 'selected' : '' }} value="{{ $service->id }}">
                    {{ $service->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>
<script>
    $('#link_ref_id').selectpicker({
        size: 5,
        virtualScroll: false
    });
</script>
