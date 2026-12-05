@extends('backend.layouts.app')

@section('content')
    <div class="aiz-titlebar text-left mt-2 mb-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3">Frequently Asked Questions</h1>
                <small class="text-muted">Category: <strong>{{ $category->name }}</strong></small>
            </div>
            <div class="col-md-6 text-md-right">
                <a href="{{ route('faq_categories.index') }}" class="btn btn-light btn-sm">
                    <i class="las la-arrow-left mr-1"></i>
                    Back to FAQ Categories
                </a>
            </div>
        </div>
    </div>

    <style>
        .faq-item-card {
            background-color: #fafbfd;
            border: 1px solid #ebedf2;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .arabic-field {
            direction: rtl !important;
            text-align: right !important;
        }
    </style>

    <div class="card">
        <form class="p-4" action="{{ route('faqs.update') }}" method="POST">
            @csrf
            <input type="hidden" name="category_id" value="{{ $id }}">

            <div class="card-header px-0 pb-3 mb-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-600 mb-0">
                    <i class="las la-question-circle text-primary mr-1"></i>
                    Questions & Answers in "{{ $category->name }}"
                </h6>
                <span class="badge badge-inline badge-soft-info">{{ count($faqs) }} FAQs</span>
            </div>

            <div class="card-body px-0">
                <div class="repeater">
                    <div data-repeater-list="faqs">
                        @foreach($faqs as $faq)
                            @php
                                $arFaq = $faq->faq_translations ? $faq->faq_translations->where('lang', 'ar')->first() : null;
                            @endphp
                            <div data-repeater-item class="faq-item-card">
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                    <span class="font-weight-bold text-dark">
                                        <i class="las la-grip-vertical text-muted mr-1"></i>
                                        FAQ Item
                                    </span>
                                    <button type="button" class="btn btn-soft-danger btn-sm btn-icon btn-circle" data-repeater-delete title="Delete FAQ">
                                        <i class="las la-trash"></i>
                                    </button>
                                </div>

                                <div class="row">
                                    {{-- ENGLISH FIELDS --}}
                                    <div class="col-md-6 border-right">
                                        <div class="d-flex align-items-center mb-2">
                                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-2">
                                            <span class="font-weight-bold text-dark">English</span>
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label font-weight-medium">Question <span class="text-danger">*</span></label>
                                            <input type="text" name="question" class="form-control" value="{{ $faq->question }}" placeholder="Question in English">
                                        </div>

                                        <div class="form-group mb-md-0">
                                            <label class="form-label font-weight-medium">Answer <span class="text-danger">*</span></label>
                                            <textarea name="answer" rows="4" class="form-control" placeholder="Answer in English">{{ $faq->answer }}</textarea>
                                        </div>
                                    </div>

                                    {{-- ARABIC FIELDS --}}
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center mb-2">
                                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-2">
                                            <span class="font-weight-bold text-dark">Arabic</span>
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label font-weight-medium">Question</label>
                                            <input type="text" name="ar_question" class="form-control arabic-field" dir="rtl" value="{{ $arFaq?->question }}" placeholder="Question in Arabic">
                                        </div>

                                        <div class="form-group mb-md-0">
                                            <label class="form-label font-weight-medium">Answer</label>
                                            <textarea name="ar_answer" rows="4" class="form-control arabic-field" dir="rtl" placeholder="Answer in Arabic">{{ $arFaq?->answer }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3 pt-2 border-top">
                                    <div class="col-md-3">
                                        <div class="form-group mb-0">
                                            <label class="form-label text-muted small">Sort Order</label>
                                            <input type="number" name="order" class="form-control form-control-sm" value="{{ $faq->sort_order }}" min="0">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        {{-- BLANK TEMPLATE FOR NEW REPEATER ITEM --}}
                        <div data-repeater-item class="faq-item-card" @if(count($faqs) > 0) style="display: none;" @endif>
                            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                <span class="font-weight-bold text-dark">
                                    <i class="las la-plus-circle text-success mr-1"></i>
                                    New FAQ Item
                                </span>
                                <button type="button" class="btn btn-soft-danger btn-sm btn-icon btn-circle" data-repeater-delete title="Delete FAQ">
                                    <i class="las la-trash"></i>
                                </button>
                            </div>

                            <div class="row">
                                {{-- ENGLISH FIELDS --}}
                                <div class="col-md-6 border-right">
                                    <div class="d-flex align-items-center mb-2">
                                        <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-2">
                                        <span class="font-weight-bold text-dark">English</span>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label font-weight-medium">Question <span class="text-danger">*</span></label>
                                        <input type="text" name="question" class="form-control" placeholder="Question in English">
                                    </div>

                                    <div class="form-group mb-md-0">
                                        <label class="form-label font-weight-medium">Answer <span class="text-danger">*</span></label>
                                        <textarea name="answer" rows="4" class="form-control" placeholder="Answer in English"></textarea>
                                    </div>
                                </div>

                                {{-- ARABIC FIELDS --}}
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-2">
                                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-2">
                                        <span class="font-weight-bold text-dark">Arabic</span>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label font-weight-medium">Question</label>
                                        <input type="text" name="ar_question" class="form-control arabic-field" dir="rtl" placeholder="Question in Arabic">
                                    </div>

                                    <div class="form-group mb-md-0">
                                        <label class="form-label font-weight-medium">Answer</label>
                                        <textarea name="ar_answer" rows="4" class="form-control arabic-field" dir="rtl" placeholder="Answer in Arabic"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3 pt-2 border-top">
                                <div class="col-md-3">
                                    <div class="form-group mb-0">
                                        <label class="form-label text-muted small">Sort Order</label>
                                        <input type="number" name="order" class="form-control form-control-sm" value="0" min="0">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="button" class="btn btn-outline-primary btn-sm" data-repeater-create>
                            <i class="las la-plus mr-1"></i> Add Another FAQ
                        </button>
                    </div>
                </div>
            </div>

            <div class="card-footer px-0 text-right">
                <a href="{{ route('faq_categories.index') }}" class="btn btn-light mr-2 btn-sm">Cancel</a>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="las la-save mr-1"></i> Save FAQs
                </button>
            </div>
        </form>
    </div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/jquery.repeater/jquery.repeater.min.js"></script>
<script>
    $(document).ready(function () {
        $('.repeater').repeater({
            initEmpty: false,
            show: function() {
                $(this).slideDown();
            },
            hide: function(deleteElement) {
                if (confirm('Are you sure you want to remove this FAQ item?')) {
                    $(this).slideUp(deleteElement);
                }
            },
        });
    });
</script>
@endsection
