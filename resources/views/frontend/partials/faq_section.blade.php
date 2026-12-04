@if (isset($faqs) && $faqs->isNotEmpty())
<section id="faq" class="w-full py-[50px] lg:py-[100px] bg-gray text-black">
    <div
        class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

            <div class="lg:col-span-5 lg:sticky lg:top-28">
                @if (!empty($faqTitle))
                    <h2
                        class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-black leading-[1.12] max-w-xl">
                        {{ $faqTitle }}
                    </h2>
                @endif
            </div>

            <div class="lg:col-span-7 divide-y divide-black/20">
                @foreach ($faqs as $faqIdx => $faq)
                    @php
                        $isOpenByDefault = ($faqIdx === 0);
                        $faqQ = $faq->getTranslation('question', $locale) ?: $faq->question;
                        $faqA = $faq->getTranslation('answer', $locale) ?: $faq->answer;
                    @endphp
                    <div class="faq-item py-6 sm:py-7">
                        <button type="button"
                            class="faq-btn w-full flex items-center justify-between text-start group cursor-pointer select-none focus:outline-none"
                            aria-expanded="{{ $isOpenByDefault ? 'true' : 'false' }}">
                            <span
                                class="text-[20px] lg:text-[25px] font-medium text-black tracking-tight transition-colors duration-300 group-hover:text-primary pe-6">
                                {{ $faqQ }}
                            </span>
                            <span
                                class="faq-icon flex-shrink-0 w-6 h-6 flex items-center justify-center text-primary text-[40px] font-light leading-none transition-transform duration-300">
                                +
                            </span>
                        </button>
                        <div class="faq-content overflow-hidden {{ $isOpenByDefault ? '' : 'max-h-0' }} transition-all duration-500 ease-in-out">
                            <div
                                class="pt-4 sm:pt-5 text-[18px] lg:text-[20px] text-secondary font-normal leading-relaxed max-w-3xl">
                                {!! nl2br(e($faqA)) !!}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</section>
@endif
