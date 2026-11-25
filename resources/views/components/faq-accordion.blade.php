@props([
    'categoryId' => null,
    'faqs' => null,
    'title' => null,
    'description' => null,
    'schema' => true,
    'id' => null,
])

@php
    $locale = app()->getLocale();
    $isRtl = in_array($locale, ['ar', 'ae', 'sa']);
    $accordionId = $id ?? 'faq-accordion-' . ($categoryId ?? uniqid());

    // Load category if categoryId is provided
    $faqCategory = null;
    if ($categoryId) {
        $faqCategory = \App\Models\FaqCategory::with(['faq_category_translations', 'faqs.faq_translations'])
            ->where('is_active', 1)
            ->find($categoryId);

        if ($faqCategory && !$faqs) {
            $faqs = $faqCategory->faqs()->where('is_active', 1)->orderBy('sort_order', 'asc')->get();
        }
    }

    // Default title & description
    $sectionTitle = $title ?? ($faqCategory ? $faqCategory->getTranslation('name', $locale) : ($isRtl ? 'الأسئلة الشائعة' : 'Frequently Asked Questions'));
    $sectionDesc = $description ?? '';

    // Collect FAQs items for rendering and Schema.org
    $items = collect($faqs ?? [])->filter();
@endphp

@if($items->isNotEmpty())
    <section class="amaco-faq-section py-5" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
        <div class="container">
            @if($sectionTitle || $sectionDesc)
                <div class="text-center mb-5">
                    @if($sectionTitle)
                        <h2 class="faq-heading font-weight-bold mb-3" style="color: #1a1a1a;">
                            {{ $sectionTitle }}
                        </h2>
                    @endif
                    @if($sectionDesc)
                        <p class="text-muted max-w-2xl mx-auto" style="max-width: 680px; margin: 0 auto;">
                            {{ $sectionDesc }}
                        </p>
                    @endif
                    <div class="faq-title-divider mt-3 mx-auto" style="width: 60px; height: 3px; background-color: #bd9d54; margin: 12px auto 0;"></div>
                </div>
            @endif

            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-9">
                    <div class="accordion" id="{{ $accordionId }}">
                        @foreach($items as $index => $faq)
                            @php
                                $q = is_object($faq) && method_exists($faq, 'getTranslation')
                                    ? $faq->getTranslation('question', $locale)
                                    : ($faq['question'] ?? '');

                                $a = is_object($faq) && method_exists($faq, 'getTranslation')
                                    ? $faq->getTranslation('answer', $locale)
                                    : ($faq['answer'] ?? '');

                                $collapseId = $accordionId . '-item-' . $index;
                                $isFirst = $index === 0;
                            @endphp

                            <div class="card mb-3 border-0 shadow-sm" style="border-radius: 8px; overflow: hidden; border: 1px solid #eaeaea !important;">
                                <div class="card-header bg-white p-0 border-0" id="heading-{{ $collapseId }}">
                                    <button class="btn btn-link btn-block text-{{ $isRtl ? 'right' : 'left' }} p-3 p-md-4 d-flex justify-content-between align-items-center text-decoration-none"
                                            type="button"
                                            data-toggle="collapse"
                                            data-target="#collapse-{{ $collapseId }}"
                                            aria-expanded="{{ $isFirst ? 'true' : 'false' }}"
                                            aria-controls="collapse-{{ $collapseId }}"
                                            style="color: #222; font-weight: 600; font-size: 1.05rem;">
                                        <span class="faq-question pr-3">
                                            {{ $q }}
                                        </span>
                                        <span class="faq-icon-wrapper ml-auto text-primary" style="color: #bd9d54 !important;">
                                            <i class="las la-angle-down faq-icon" style="transition: transform 0.3s ease;"></i>
                                        </span>
                                    </button>
                                </div>

                                <div id="collapse-{{ $collapseId }}"
                                     class="collapse {{ $isFirst ? 'show' : '' }}"
                                     aria-labelledby="heading-{{ $collapseId }}"
                                     data-parent="#{{ $accordionId }}">
                                    <div class="card-body pt-0 px-3 px-md-4 pb-4 text-muted" style="line-height: 1.7; font-size: 0.95rem;">
                                        {!! nl2br(e($a)) !!}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        @if($schema && $items->isNotEmpty())
            {{-- Schema.org FAQPage Structured Data --}}
            <script type="application/ld+json">
            {
                "@context": "https://schema.org",
                "@type": "FAQPage",
                "mainEntity": [
                    @foreach($items as $index => $faq)
                        @php
                            $q = is_object($faq) && method_exists($faq, 'getTranslation')
                                ? $faq->getTranslation('question', $locale)
                                : ($faq['question'] ?? '');
                            $a = is_object($faq) && method_exists($faq, 'getTranslation')
                                ? $faq->getTranslation('answer', $locale)
                                : ($faq['answer'] ?? '');
                        @endphp
                        {
                            "@type": "Question",
                            "name": @json($q),
                            "acceptedAnswer": {
                                "@type": "Answer",
                                "text": @json($a)
                            }
                        }{{ !$loop->last ? ',' : '' }}
                    @endforeach
                ]
            }
            </script>
        @endif
    </section>

    <style>
        .amaco-faq-section [aria-expanded="true"] .faq-icon {
            transform: rotate(180deg);
        }
        .amaco-faq-section .card {
            transition: all 0.2s ease;
        }
        .amaco-faq-section .card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.06) !important;
            border-color: #bd9d54 !important;
        }
    </style>
@endif
