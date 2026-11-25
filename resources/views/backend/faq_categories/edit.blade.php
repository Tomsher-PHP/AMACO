@extends('backend.layouts.app')

@section('content')
    <div class="aiz-titlebar text-left mt-2 mb-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3">Edit FAQ Category</h1>
            </div>
            <div class="col-md-6 text-md-right">
                <a href="{{ route('faq_categories.index') }}" class="btn btn-light btn-sm">
                    <i class="las la-arrow-left mr-1"></i>
                    Back to FAQ Categories
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0 h6">Category Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('faq_categories.update', $faqCategory->id) }}">
                        @csrf

                        <div class="form-group">
                            <label class="form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1">
                                Category Name (English) <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $faqCategory->name) }}" placeholder="e.g. Home Page FAQs or Service FAQs" required>
                            @error('name')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        @php
                            $arTranslation = $faqCategory->faq_category_translations->where('lang', 'ar')->first();
                        @endphp
                        <div class="form-group">
                            <label class="form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1">
                                Category Name (Arabic)
                            </label>
                            <input type="text" name="ar_name" class="form-control" dir="rtl" value="{{ old('ar_name', $arTranslation ? $arTranslation->name : '') }}" placeholder="Category Name in Arabic">
                            @error('ar_name')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label font-weight-medium">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $faqCategory->sort_order) }}" min="0">
                            <small class="text-muted">Lower numbers appear first.</small>
                            @error('sort_order')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label font-weight-medium">Status</label>
                            <select name="status" class="form-control select2-single mb-3">
                                <option value="1" @selected(old('status', $faqCategory->is_active) == 1)>Enabled</option>
                                <option value="0" @selected(old('status', $faqCategory->is_active) == 0)>Disabled</option>
                            </select>
                            @error('status')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="text-right">
                            <a href="{{ route('faq_categories.index') }}" class="btn btn-light mr-2 btn-sm">Cancel</a>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="las la-save mr-1"></i> Update Category
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
