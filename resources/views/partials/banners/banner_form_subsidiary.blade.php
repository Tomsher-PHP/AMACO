<div class="form-group row">
    <label class="col-md-3 col-form-label font-weight-medium">{{ __('Subsidiary Company') }} <span class="text-danger">*</span></label>
    <div class="col-md-9">
        <select class="form-control form-control-sm aiz-selectpicker" title="{{ __('Select a subsidiary company') }}" name="link_ref_id" id="link_ref_id" data-live-search="true" required>
            @foreach ($subsidiaries as $subsidiary)
                <option {{ $old_data == $subsidiary->id ? 'selected' : '' }} value="{{ $subsidiary->id }}">
                    {{ $subsidiary->name }}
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
