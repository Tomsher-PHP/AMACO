@extends('frontend.layouts.app')

@section('title', 'Order Success')
@section('content')


   <!--order success-->
    <section class="bg-[#0F161B] w-full mx-auto px-[16px] md:px-[30px] xl:px-[140px] pt-[80px] xl:pt-[150px] pb-[50px] xl:pb-[100px] flex flex-col gap-[30px] md:gap-[50px]">
       <div class="text-white">
            <div class="w-full mx-auto flex flex-col xl:flex-row gap-[20px] md:gap-[50px] border-t border-[#252b31] pt-0 xl:pt-[80px] justify-center">

                <main class="mt-[50px] xl:mt-[0]">
                    <div class="max-w-3xl m-auto">

                        <div class="text-center mb-12">
                            <div class="inline-flex items-center justify-center w-20 h-20 bg-[linear-gradient(52deg,_#0844ff_11.5%,_#64b8fb_129.52%)]/10 rounded-full mb-6 animate-bounce">
                                <svg class="w-10 h-10 text-[#2A7CFF]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <h2 class="text-2xl font-medium text-white uppercase mb-4">Order Confirmed</h2>
                            <p class="text-gray-400">Thank you for your purchase. Your order <span class="text-white font-mono">#{{ $order->code }}</span> is being processed.</p>
                        </div>

                        <div class="bg-[#1C2228] border border-white/5 rounded-3xl p-8 md:p-12 mb-8">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-[30px] lg:gap-[100px] mb-10 pb-10 border-b border-white/5 text-center lg:text-left">
                                <div>
                                    @if ($order->shipping_type == "pickup")
                                        <p class="text-[12px] font-medium text-gray-400 uppercase mb-1">Pickup Location</p>
                                        <p class="text-white leading-relaxed">
                                           {{ get_setting('pickup_address') }}
                                        </p>
                                    @else
                                        <p class="text-[12px] font-medium text-gray-400 uppercase mb-1">Shipping Address</p>
                                        <p class="text-white leading-relaxed">
                                            @php
                                                $shippingAddress = json_decode($order->shipping_address);
                                            @endphp
                                            @php
                                                $shippingParts = array_filter([
                                                    $shippingAddress?->name,
                                                    $shippingAddress?->address,
                                                    $shippingAddress?->city,
                                                    $shippingAddress?->state,
                                                    $shippingAddress?->country,
                                                    $shippingAddress?->phone,
                                                ]);
                                            @endphp

                                            {{ implode(', ', $shippingParts) }}
                                        </p>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-[12px] font-medium text-gray-400 uppercase mb-1">Payment Method</p>
                                    <p class="text-white leading-relaxed">
                                        {{ ($order->payment_type == 'cod') ? 'Cash on Delivery' :  'Debit / Credit Card' }}<br>
                                        <span class="text-[#2A7CFF] text-sm italic">
                                            Expected by {{ \Carbon\Carbon::parse($order->estimated_delivery)->format('F j, Y') }}

                                        </span>
                                    </p>
                                </div>
                            </div>

                            <div class="">
                                <p class="text-[12px] font-medium text-gray-400 uppercase mb-3">Order Summary</p>
                                @php
                                    $normalItems = $order->orderDetails->where('is_pc_builder', 0);
                                @endphp


                                @if($normalItems->count() > 0)
                                <div class="space-y-3">

                                    <h3 class="text-white text-lg font-semibold mb-4">Other Products</h3>

                                    @foreach($normalItems as $item)
                                        @php
                                            $image = asset('assets/img/placeholder.jpg'); // default placeholder

                                            if (!empty($item->product_stock?->image)) {
                                                // If multiple images, take the first
                                                $stockImages = explode(',', $item->product_stock->image);
                                                $firstStockImage = trim($stockImages[0]);
                                                if ($firstStockImage) {
                                                    $image = Storage::url($firstStockImage);
                                                }
                                            } elseif (!empty($item->product?->thumbnail_img)) {
                                                $image = Storage::url($item->product->thumbnail_img);
                                            }
                                        @endphp
                                        <div class="flex items-center gap-6 group">
                                            <div class="w-20 h-20 bg-white rounded-xl border border-white/5 flex-shrink-0 flex items-center justify-center p-2">
                                                <img src="{{$image}}" class="w-full h-auto object-cover cursor-pointer" alt="{{ $item->product->name ?? '' }}" title="{{ $item->product->name ?? '' }}" onclick="window.location='{{route('product.details', [$item->product->slug,$item->product_stock->sku])}}'">
                                            </div>
                                            <div class="flex-grow w-full">
                                                <h4 class="text-white font-medium group-hover:text-[#2A7CFF] transition-colors line-clamp-1  cursor-pointer" onclick="window.location='{{route('product.details', [$item->product->slug,$item->product_stock->sku])}}'">{{ $item->product->name ?? '' }}</h4>
                                                @php
                                                    $conditionMap = [
                                                        0 => 'New',
                                                        1 => 'Refurbished',
                                                        2 => 'Open Box',
                                                        '0' => 'New',
                                                        '1' => 'Refurbished',
                                                        '2' => 'Open Box',
                                                        'new' => 'New',
                                                        'refurbished' => 'Refurbished',
                                                        'open_box' => 'Open Box',
                                                    ];
                                                    $productCondition = $item->product->condition ?? 0;
                                                    $conditionName = $conditionMap[$productCondition] ?? 'New';
                                                @endphp
                                                <p class="text-xs text-blue-400 mt-0.5">Condition: {{ $conditionName }}</p>

                                                <p class="text-gray-500 text-xs mt-1">{{ $item->product_stock->stock_title ?? '' }}</p>

                                                <p class="text-[10px] text-[#ffffff50] text-left">
                                                    @if($item->product_stock && $item->product_stock->attributes && $item->product_stock->attributes->count())
                                                        <span class="text-gray-400 text-sm">

                                                            @foreach($item->product_stock->attributes as $attr)
                                                                {{ $attr->attribute?->name ?? '' }}:
                                                                {{ $attr->value?->value ?? '' }}

                                                                @if(!$loop->last) | @endif
                                                            @endforeach

                                                        </span>
                                                    @endif
                                                </p>

                                                <div class="mt-2 text-sm md:hidden">
                                                    <div class="price w-full flex flex-row items-center gap-[10px]">
                                                        <h5 class="price flex flex-row text-white text-left text-[15px] lg:text-[20px] m-[0] font-medium align-center items-center gap-[5px] lg:gap-[10px]">
                                                            <svg class="w-[14px] lg:w-[20px]" width="18" height="15" viewBox="0 0 15 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M1.3245 0.0149425C1.3305 0.023908 1.3635 0.0642529 1.395 0.103103C1.6245 0.375057 1.797 0.817356 1.89 1.37471C1.9515 1.7408 1.9545 1.85586 1.9545 3.25149V4.55149H1.3275C0.7545 4.55149 0.6885 4.54851 0.576 4.52609C0.399 4.48874 0.216 4.38862 0.093 4.26012C-0.0045 4.15701 -0.0015 4.15103 0.0045 4.46333C0.012 4.72184 0.015 4.75023 0.0525 4.89069C0.1125 5.11333 0.195 5.2792 0.3195 5.42713C0.489 5.63034 0.6615 5.74391 0.9075 5.82012C0.96 5.83506 1.071 5.84103 1.464 5.84402L1.9545 5.85149V6.49851V7.14701L1.263 7.14253L0.5685 7.13805L0.4485 7.09023C0.306 7.03345 0.2415 6.99161 0.102 6.86759L0 6.77644L0.006 7.06184C0.0135 7.32632 0.015 7.35621 0.0525 7.49069C0.183 7.96586 0.498 8.30506 0.9135 8.41563C1.017 8.44402 1.0575 8.44552 1.491 8.45149L1.9545 8.45747V9.79632C1.9545 10.6047 1.95 11.2009 1.9425 11.3025C1.935 11.3952 1.911 11.5685 1.89 11.6895C1.7925 12.2469 1.617 12.6668 1.365 12.9387L1.314 12.994H3.8505C5.367 12.994 6.501 12.988 6.6675 12.9806C6.96 12.9656 7.6125 12.9014 7.7595 12.87C7.806 12.861 7.893 12.8476 7.95 12.8386C8.0715 12.8207 8.2725 12.7789 8.562 12.7056C8.97 12.604 9.342 12.477 9.7065 12.3156C9.8205 12.2648 10.1475 12.099 10.2345 12.0467C10.281 12.0198 10.3365 11.9869 10.3575 11.9764C10.416 11.9451 10.5135 11.8823 10.656 11.7807C10.7265 11.7299 10.797 11.6806 10.812 11.6701C10.875 11.6283 11.0925 11.4475 11.1915 11.3563C11.568 11.0111 11.883 10.6271 12.1275 10.2162C12.162 10.1564 12.207 10.0817 12.2265 10.0503C12.276 9.96667 12.48 9.54828 12.4995 9.48552C12.5085 9.45713 12.5205 9.42724 12.5265 9.42126C12.5655 9.37046 12.7905 8.66517 12.8175 8.51126C12.8265 8.46195 12.831 8.45448 12.8685 8.44701C12.8925 8.44253 13.242 8.44253 13.6455 8.44552C14.4525 8.45149 14.4525 8.45149 14.631 8.53368C14.7315 8.58 14.7615 8.60092 14.8725 8.70103C15.018 8.83103 15.0045 8.85195 14.9955 8.52621C14.9895 8.33494 14.982 8.2169 14.9685 8.16908C14.9175 7.98529 14.9055 7.94644 14.8605 7.85379C14.7135 7.53402 14.4675 7.3054 14.1525 7.19632L14.0295 7.15149L13.5285 7.14552L13.029 7.13805L13.035 6.96322C13.041 6.7331 13.041 6.27736 13.0335 6.04276L13.0275 5.85448L13.6965 5.85149C14.2695 5.84851 14.376 5.85149 14.439 5.86793C14.628 5.92023 14.7555 5.99195 14.9115 6.13391L14.9985 6.2146V5.99345C14.9985 5.73046 14.985 5.61391 14.931 5.44057C14.8245 5.08943 14.6145 4.82793 14.3145 4.66655C14.1195 4.56195 14.1075 4.55897 13.437 4.55448C13.044 4.55149 12.8385 4.54552 12.828 4.53655C12.819 4.52759 12.8115 4.51264 12.8115 4.50069C12.8115 4.48874 12.789 4.3946 12.759 4.29299C12.408 3.05724 11.7525 2.07552 10.794 1.34782C10.6635 1.2477 10.344 1.03701 10.215 0.965287C10.1655 0.936897 10.1115 0.907011 10.098 0.898046C10.035 0.863678 9.6735 0.687356 9.5835 0.65C9.5295 0.626092 9.459 0.596207 9.4275 0.584253C8.898 0.355632 8.01 0.138966 7.332 0.0717241C7.221 0.0612644 7.074 0.0448276 7.0065 0.0388506C6.7005 0.00448276 6.276 0 3.8655 0C1.8285 0 1.317 0.00448276 1.3245 0.0149425ZM6.285 0.661954C6.792 0.691839 7.104 0.73069 7.4685 0.818851C8.5815 1.08184 9.3645 1.6377 9.933 2.56713C9.9855 2.65379 10.2075 3.10506 10.2405 3.19621C10.398 3.61908 10.4745 3.87012 10.542 4.20184C10.5585 4.28253 10.581 4.39012 10.5915 4.44092C10.602 4.49023 10.6065 4.53655 10.602 4.54103C10.5945 4.54701 9.0885 4.55 7.2525 4.54851L3.915 4.54552L3.9105 2.6254C3.909 1.57046 3.9105 0.693333 3.915 0.676897L3.921 0.648506H4.9875C5.5725 0.648506 6.1575 0.654483 6.285 0.661954ZM10.7475 5.89632C10.758 5.96057 10.758 7.05138 10.7475 7.10517L10.7385 7.14552L7.326 7.14253L3.915 7.13805L3.912 6.50448C3.909 6.15632 3.912 5.86644 3.915 5.86046C3.9195 5.85299 5.373 5.84851 7.3305 5.84851H10.7385L10.7475 5.89632ZM10.5945 8.46195C10.602 8.48437 10.566 8.66816 10.4925 8.96701C10.4085 9.30322 10.2945 9.64241 10.179 9.89345C10.122 10.022 9.9795 10.2999 9.945 10.3522C9.9285 10.3761 9.8805 10.4523 9.8385 10.5195C9.5685 10.9409 9.183 11.3249 8.7435 11.6089C8.583 11.7105 8.253 11.8838 8.1645 11.9107C8.1465 11.9152 8.127 11.9241 8.1195 11.9301C8.109 11.9391 7.9725 11.9899 7.8135 12.0467C7.521 12.1498 6.9645 12.2618 6.5175 12.3082C6.228 12.3366 6.1815 12.338 5.067 12.338H3.9135V10.4V8.46046L7.227 8.45448C9.0495 8.45149 10.551 8.44701 10.563 8.44402C10.5765 8.44253 10.59 8.45149 10.5945 8.46195Z" fill="#ffffff"></path>
                                                        </svg>
                                                        {{format_price($item->price) }}</h5>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="hidden md:flex flex-col text-right w-full items-end">
                                                <div class="price w-full flex flex-row items-center gap-[10px] justify-end">
                                                    <h5 class="price flex flex-row text-white text-left text-[15px] m-[0] font-medium align-center items-center gap-[5px]">
                                                        <svg class="w-[15px]" width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M1.3245 0.0149425C1.3305 0.023908 1.3635 0.0642529 1.395 0.103103C1.6245 0.375057 1.797 0.817356 1.89 1.37471C1.9515 1.7408 1.9545 1.85586 1.9545 3.25149V4.55149H1.3275C0.7545 4.55149 0.6885 4.54851 0.576 4.52609C0.399 4.48874 0.216 4.38862 0.093 4.26012C-0.0045 4.15701 -0.0015 4.15103 0.0045 4.46333C0.012 4.72184 0.015 4.75023 0.0525 4.89069C0.1125 5.11333 0.195 5.2792 0.3195 5.42713C0.489 5.63034 0.6615 5.74391 0.9075 5.82012C0.96 5.83506 1.071 5.84103 1.464 5.84402L1.9545 5.85149V6.49851V7.14701L1.263 7.14253L0.5685 7.13805L0.4485 7.09023C0.306 7.03345 0.2415 6.99161 0.102 6.86759L0 6.77644L0.006 7.06184C0.0135 7.32632 0.015 7.35621 0.0525 7.49069C0.183 7.96586 0.498 8.30506 0.9135 8.41563C1.017 8.44402 1.0575 8.44552 1.491 8.45149L1.9545 8.45747V9.79632C1.9545 10.6047 1.95 11.2009 1.9425 11.3025C1.935 11.3952 1.911 11.5685 1.89 11.6895C1.7925 12.2469 1.617 12.6668 1.365 12.9387L1.314 12.994H3.8505C5.367 12.994 6.501 12.988 6.6675 12.9806C6.96 12.9656 7.6125 12.9014 7.7595 12.87C7.806 12.861 7.893 12.8476 7.95 12.8386C8.0715 12.8207 8.2725 12.7789 8.562 12.7056C8.97 12.604 9.342 12.477 9.7065 12.3156C9.8205 12.2648 10.1475 12.099 10.2345 12.0467C10.281 12.0198 10.3365 11.9869 10.3575 11.9764C10.416 11.9451 10.5135 11.8823 10.656 11.7807C10.7265 11.7299 10.797 11.6806 10.812 11.6701C10.875 11.6283 11.0925 11.4475 11.1915 11.3563C11.568 11.0111 11.883 10.6271 12.1275 10.2162C12.162 10.1564 12.207 10.0817 12.2265 10.0503C12.276 9.96667 12.48 9.54828 12.4995 9.48552C12.5085 9.45713 12.5205 9.42724 12.5265 9.42126C12.5655 9.37046 12.7905 8.66517 12.8175 8.51126C12.8265 8.46195 12.831 8.45448 12.8685 8.44701C12.8925 8.44253 13.242 8.44253 13.6455 8.44552C14.4525 8.45149 14.4525 8.45149 14.631 8.53368C14.7315 8.58 14.7615 8.60092 14.8725 8.70103C15.018 8.83103 15.0045 8.85195 14.9955 8.52621C14.9895 8.33494 14.982 8.2169 14.9685 8.16908C14.9175 7.98529 14.9055 7.94644 14.8605 7.85379C14.7135 7.53402 14.4675 7.3054 14.1525 7.19632L14.0295 7.15149L13.5285 7.14552L13.029 7.13805L13.035 6.96322C13.041 6.7331 13.041 6.27736 13.0335 6.04276L13.0275 5.85448L13.6965 5.85149C14.2695 5.84851 14.376 5.85149 14.439 5.86793C14.628 5.92023 14.7555 5.99195 14.9115 6.13391L14.9985 6.2146V5.99345C14.9985 5.73046 14.985 5.61391 14.931 5.44057C14.8245 5.08943 14.6145 4.82793 14.3145 4.66655C14.1195 4.56195 14.1075 4.55897 13.437 4.55448C13.044 4.55149 12.8385 4.54552 12.828 4.53655C12.819 4.52759 12.8115 4.51264 12.8115 4.50069C12.8115 4.48874 12.789 4.3946 12.759 4.29299C12.408 3.05724 11.7525 2.07552 10.794 1.34782C10.6635 1.2477 10.344 1.03701 10.215 0.965287C10.1655 0.936897 10.1115 0.907011 10.098 0.898046C10.035 0.863678 9.6735 0.687356 9.5835 0.65C9.5295 0.626092 9.459 0.596207 9.4275 0.584253C8.898 0.355632 8.01 0.138966 7.332 0.0717241C7.221 0.0612644 7.074 0.0448276 7.0065 0.0388506C6.7005 0.00448276 6.276 0 3.8655 0C1.8285 0 1.317 0.00448276 1.3245 0.0149425ZM6.285 0.661954C6.792 0.691839 7.104 0.73069 7.4685 0.818851C8.5815 1.08184 9.3645 1.6377 9.933 2.56713C9.9855 2.65379 10.2075 3.10506 10.2405 3.19621C10.398 3.61908 10.4745 3.87012 10.542 4.20184C10.5585 4.28253 10.581 4.39012 10.5915 4.44092C10.602 4.49023 10.6065 4.53655 10.602 4.54103C10.5945 4.54701 9.0885 4.55 7.2525 4.54851L3.915 4.54552L3.9105 2.6254C3.909 1.57046 3.9105 0.693333 3.915 0.676897L3.921 0.648506H4.9875C5.5725 0.648506 6.1575 0.654483 6.285 0.661954ZM10.7475 5.89632C10.758 5.96057 10.758 7.05138 10.7475 7.10517L10.7385 7.14552L7.326 7.14253L3.915 7.13805L3.912 6.50448C3.909 6.15632 3.912 5.86644 3.915 5.86046C3.9195 5.85299 5.373 5.84851 7.3305 5.84851H10.7385L10.7475 5.89632ZM10.5945 8.46195C10.602 8.48437 10.566 8.66816 10.4925 8.96701C10.4085 9.30322 10.2945 9.64241 10.179 9.89345C10.122 10.022 9.9795 10.2999 9.945 10.3522C9.9285 10.3761 9.8805 10.4523 9.8385 10.5195C9.5685 10.9409 9.183 11.3249 8.7435 11.6089C8.583 11.7105 8.253 11.8838 8.1645 11.9107C8.1465 11.9152 8.127 11.9241 8.1195 11.9301C8.109 11.9391 7.9725 11.9899 7.8135 12.0467C7.521 12.1498 6.9645 12.2618 6.5175 12.3082C6.228 12.3366 6.1815 12.338 5.067 12.338H3.9135V10.4V8.46046L7.227 8.45448C9.0495 8.45149 10.551 8.44701 10.563 8.44402C10.5765 8.44253 10.59 8.45149 10.5945 8.46195Z" fill="#ffffff"></path>
                                                    </svg>
                                                    {{format_price($item->price) }}</h5>
                                                </div>
                                                <p class="text-gray-500 text-xs uppercase tracking-tighter">Qty: {{$item->quantity }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @endif


                                <div class="mt-8 pt-6 border-t border-white/5 space-y-2">
                                    <div class="flex justify-between text-xl font-medium">
                                        <span class="text-white uppercase w-full">Total Paid</span>
                                        <div class="price w-full flex flex-row items-center gap-[10px] justify-end">
                                                    <h5 class="price flex flex-row text-white text-left text-xl m-[0] font-medium align-center items-center gap-[5px]">
                                                        <svg class="w-[15px]" width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M1.3245 0.0149425C1.3305 0.023908 1.3635 0.0642529 1.395 0.103103C1.6245 0.375057 1.797 0.817356 1.89 1.37471C1.9515 1.7408 1.9545 1.85586 1.9545 3.25149V4.55149H1.3275C0.7545 4.55149 0.6885 4.54851 0.576 4.52609C0.399 4.48874 0.216 4.38862 0.093 4.26012C-0.0045 4.15701 -0.0015 4.15103 0.0045 4.46333C0.012 4.72184 0.015 4.75023 0.0525 4.89069C0.1125 5.11333 0.195 5.2792 0.3195 5.42713C0.489 5.63034 0.6615 5.74391 0.9075 5.82012C0.96 5.83506 1.071 5.84103 1.464 5.84402L1.9545 5.85149V6.49851V7.14701L1.263 7.14253L0.5685 7.13805L0.4485 7.09023C0.306 7.03345 0.2415 6.99161 0.102 6.86759L0 6.77644L0.006 7.06184C0.0135 7.32632 0.015 7.35621 0.0525 7.49069C0.183 7.96586 0.498 8.30506 0.9135 8.41563C1.017 8.44402 1.0575 8.44552 1.491 8.45149L1.9545 8.45747V9.79632C1.9545 10.6047 1.95 11.2009 1.9425 11.3025C1.935 11.3952 1.911 11.5685 1.89 11.6895C1.7925 12.2469 1.617 12.6668 1.365 12.9387L1.314 12.994H3.8505C5.367 12.994 6.501 12.988 6.6675 12.9806C6.96 12.9656 7.6125 12.9014 7.7595 12.87C7.806 12.861 7.893 12.8476 7.95 12.8386C8.0715 12.8207 8.2725 12.7789 8.562 12.7056C8.97 12.604 9.342 12.477 9.7065 12.3156C9.8205 12.2648 10.1475 12.099 10.2345 12.0467C10.281 12.0198 10.3365 11.9869 10.3575 11.9764C10.416 11.9451 10.5135 11.8823 10.656 11.7807C10.7265 11.7299 10.797 11.6806 10.812 11.6701C10.875 11.6283 11.0925 11.4475 11.1915 11.3563C11.568 11.0111 11.883 10.6271 12.1275 10.2162C12.162 10.1564 12.207 10.0817 12.2265 10.0503C12.276 9.96667 12.48 9.54828 12.4995 9.48552C12.5085 9.45713 12.5205 9.42724 12.5265 9.42126C12.5655 9.37046 12.7905 8.66517 12.8175 8.51126C12.8265 8.46195 12.831 8.45448 12.8685 8.44701C12.8925 8.44253 13.242 8.44253 13.6455 8.44552C14.4525 8.45149 14.4525 8.45149 14.631 8.53368C14.7315 8.58 14.7615 8.60092 14.8725 8.70103C15.018 8.83103 15.0045 8.85195 14.9955 8.52621C14.9895 8.33494 14.982 8.2169 14.9685 8.16908C14.9175 7.98529 14.9055 7.94644 14.8605 7.85379C14.7135 7.53402 14.4675 7.3054 14.1525 7.19632L14.0295 7.15149L13.5285 7.14552L13.029 7.13805L13.035 6.96322C13.041 6.7331 13.041 6.27736 13.0335 6.04276L13.0275 5.85448L13.6965 5.85149C14.2695 5.84851 14.376 5.85149 14.439 5.86793C14.628 5.92023 14.7555 5.99195 14.9115 6.13391L14.9985 6.2146V5.99345C14.9985 5.73046 14.985 5.61391 14.931 5.44057C14.8245 5.08943 14.6145 4.82793 14.3145 4.66655C14.1195 4.56195 14.1075 4.55897 13.437 4.55448C13.044 4.55149 12.8385 4.54552 12.828 4.53655C12.819 4.52759 12.8115 4.51264 12.8115 4.50069C12.8115 4.48874 12.789 4.3946 12.759 4.29299C12.408 3.05724 11.7525 2.07552 10.794 1.34782C10.6635 1.2477 10.344 1.03701 10.215 0.965287C10.1655 0.936897 10.1115 0.907011 10.098 0.898046C10.035 0.863678 9.6735 0.687356 9.5835 0.65C9.5295 0.626092 9.459 0.596207 9.4275 0.584253C8.898 0.355632 8.01 0.138966 7.332 0.0717241C7.221 0.0612644 7.074 0.0448276 7.0065 0.0388506C6.7005 0.00448276 6.276 0 3.8655 0C1.8285 0 1.317 0.00448276 1.3245 0.0149425ZM6.285 0.661954C6.792 0.691839 7.104 0.73069 7.4685 0.818851C8.5815 1.08184 9.3645 1.6377 9.933 2.56713C9.9855 2.65379 10.2075 3.10506 10.2405 3.19621C10.398 3.61908 10.4745 3.87012 10.542 4.20184C10.5585 4.28253 10.581 4.39012 10.5915 4.44092C10.602 4.49023 10.6065 4.53655 10.602 4.54103C10.5945 4.54701 9.0885 4.55 7.2525 4.54851L3.915 4.54552L3.9105 2.6254C3.909 1.57046 3.9105 0.693333 3.915 0.676897L3.921 0.648506H4.9875C5.5725 0.648506 6.1575 0.654483 6.285 0.661954ZM10.7475 5.89632C10.758 5.96057 10.758 7.05138 10.7475 7.10517L10.7385 7.14552L7.326 7.14253L3.915 7.13805L3.912 6.50448C3.909 6.15632 3.912 5.86644 3.915 5.86046C3.9195 5.85299 5.373 5.84851 7.3305 5.84851H10.7385L10.7475 5.89632ZM10.5945 8.46195C10.602 8.48437 10.566 8.66816 10.4925 8.96701C10.4085 9.30322 10.2945 9.64241 10.179 9.89345C10.122 10.022 9.9795 10.2999 9.945 10.3522C9.9285 10.3761 9.8805 10.4523 9.8385 10.5195C9.5685 10.9409 9.183 11.3249 8.7435 11.6089C8.583 11.7105 8.253 11.8838 8.1645 11.9107C8.1465 11.9152 8.127 11.9241 8.1195 11.9301C8.109 11.9391 7.9725 11.9899 7.8135 12.0467C7.521 12.1498 6.9645 12.2618 6.5175 12.3082C6.228 12.3366 6.1815 12.338 5.067 12.338H3.9135V10.4V8.46046L7.227 8.45448C9.0495 8.45149 10.551 8.44701 10.563 8.44402C10.5765 8.44253 10.59 8.45149 10.5945 8.46195Z" fill="#ffffff"></path>
                                                    </svg>
                                                    {{ format_price($order->grand_total) }}</h5>
                                            </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="{{ route('products') }}" class="flex-1 bg-white text-black text-center py-5 rounded-2xl font-medium uppercase text-[13px] hover:bg-[linear-gradient(52deg,_#0844ff_11.5%,_#64b8fb_129.52%)] hover:text-white transition-all duration-300">
                                Continue Shopping
                            </a>
                            @auth('frontend')
                            <a href="{{ route('orders.show', base64_encode($order->id)) }}" class="flex-1 border border-white/10 text-white text-center py-5 rounded-2xl font-medium uppercase text-[13px] hover:bg-white/5 transition-all">
                                Go to Order
                            </a>
                            @endauth
                        </div>

                        <p class="text-center mt-12 text-gray-600 text-xs uppercase">
                            Need Help? <a href="{{ route('contact') }}" class="text-[#2A7CFF] hover:underline px-1">Contact Support</a> or call <a href="tel:{{ get_setting('header_phone') }}" class="text-[#2A7CFF] hover:underline px-1">{{ get_setting('header_phone') }}</a>
                        </p>
                    </div>
                </main>

            </div>
        </div>

    </section>
    <!--//order success-->



    <script>

        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('category-search');
            const brandItems = document.querySelectorAll('.category-item');

            searchInput.addEventListener('input', (e) => {
                const query = e.target.value.toLowerCase();

                brandItems.forEach(item => {
                    const brandName = item.getAttribute('data-name').toLowerCase();

                    // Check if search query matches the brand name
                    if (brandName.includes(query)) {
                        item.style.display = 'flex'; // Show match
                        item.classList.add('animate-fade-in'); // Optional: add a quick fade effect
                    } else {
                        item.style.display = 'none'; // Hide non-match
                    }
                });
            });
        });

        // 1. Define the function globally immediately
        window.toggleModal = function () {
            const overlay = document.getElementById('modal-overlay');
            const container = document.getElementById('modal-container');

            if (!overlay || !container) {
                console.error("Modal elements not found in DOM!");
                return;
            }

            const isHidden = overlay.classList.contains('hidden');

            if (isHidden) {
                console.log("Opening Modal...");
                overlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
                // Small delay to trigger Tailwind transitions
                setTimeout(() => {
                    overlay.classList.add('opacity-100');
                    container.classList.add('scale-100');
                    container.classList.remove('scale-95');
                }, 10);
            } else {
                console.log("Closing Modal...");
                overlay.classList.remove('opacity-100');
                container.classList.add('scale-95');
                container.classList.remove('scale-100');
                setTimeout(() => {
                    overlay.classList.add('hidden');
                    document.body.style.overflow = 'auto';
                }, 300);
            }
        };

        // 2. Attach the click listener safely
        document.addEventListener('click', function (e) {
            const overlay = document.getElementById('modal-overlay');
            const container = document.getElementById('modal-container');

            // Check if the user clicked EXACTLY the overlay (the dark part)
            // and NOT the container (the white/dark box)
            if (e.target === overlay && !container.contains(e.target)) {
                window.toggleModal();
            }
        });



        // --- SPECIFICATION MODAL LOGIC ---
        const sOverlay = document.getElementById('spec-modal-overlay');
        const sContainer = document.getElementById('spec-modal-container');

        function toggleSpecModal() {
            const isHidden = sOverlay.classList.contains('hidden');
            if (isHidden) {
                sOverlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
                setTimeout(() => {
                    sOverlay.classList.add('opacity-100');
                    sContainer.classList.add('scale-100');
                    sContainer.classList.remove('scale-95');
                }, 10);
            } else {
                sOverlay.classList.remove('opacity-100');
                sContainer.classList.add('scale-95');
                sContainer.classList.remove('scale-100');
                setTimeout(() => { sOverlay.classList.add('hidden'); document.body.style.overflow = 'auto'; }, 300);
            }
        }

        // --- WARRANTY MODAL LOGIC ---
        const wOverlay = document.getElementById('warranty-modal-overlay');
        const wContainer = document.getElementById('warranty-modal-container');

        function toggleWarrantyModal() {
            const isHidden = wOverlay.classList.contains('hidden');
            if (isHidden) {
                wOverlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
                setTimeout(() => {
                    wOverlay.classList.add('opacity-100');
                    wContainer.classList.add('scale-100');
                    wContainer.classList.remove('scale-95');
                }, 10);
            } else {
                wOverlay.classList.remove('opacity-100');
                wContainer.classList.add('scale-95');
                wContainer.classList.remove('scale-100');
                setTimeout(() => { wOverlay.classList.add('hidden'); document.body.style.overflow = 'auto'; }, 300);
            }
        }

        // --- OUTSIDE CLICK CLOSING ---
        window.addEventListener('click', (e) => {
            if (e.target === sOverlay) toggleSpecModal();
            if (e.target === wOverlay) toggleWarrantyModal();
        });


        window.selectWarranty = function (selectedElement) {
            // 1. Get all warranty cards
            const cards = document.querySelectorAll('.warranty-card');

            cards.forEach(card => {
                // 2. Reset Styles to "Unselected"
                card.classList.remove('border-2', 'border-[#2A7CFF]', 'bg-[#161B22]');
                card.classList.add('border', 'border-gray-800', 'bg-[#282B3450]');

                // 3. Hide Checkmark icons
                const icon = card.querySelector('.check-icon');
                if (icon) icon.classList.add('hidden');
            });

            // 4. Apply "Selected" Styles to the clicked element
            selectedElement.classList.add('border-2', 'border-[#2A7CFF]', 'bg-[#161B22]');
            selectedElement.classList.remove('border', 'border-gray-800', 'bg-[#282B3450]');

            // 5. Show the checkmark for the selected plan
            const activeIcon = selectedElement.querySelector('.check-icon');
            if (activeIcon) activeIcon.classList.remove('hidden');

            console.log("Selected Warranty Plan:", selectedElement.querySelector('span').innerText);
        };



const MINUS_ICON = `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 12H4" /></svg>`;
const TRASH_ICON = `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>`;

window.updateMultiQty = function(btn, change) {
    // Find the container for THIS specific product
    const container = btn.closest('.product-item');
    const input = container.querySelector('.qty-input');
    const iconWrapper = container.querySelector('.icon-wrapper');
    const minusBtn = container.querySelector('.minus-btn');

    let currentVal = parseInt(input.value);

    // DELETE LOGIC: If qty is 1 and user clicks minus
    if (currentVal === 1 && change === -1) {
        if(confirm("Remove this item?")) {
            container.style.opacity = '0.5';
            container.style.pointerEvents = 'none';
            console.log("Product removed from tracking.");
        }
        return;
    }

    let newVal = currentVal + change;
    if (newVal < 1) newVal = 1;
    input.value = newVal;

    // UI UPDATES for this specific card
    if (newVal === 1) {
        iconWrapper.innerHTML = TRASH_ICON;
        minusBtn.classList.add('hover:text-red-500', 'hover:bg-red-500/10');
        minusBtn.classList.remove('hover:bg-[linear-gradient(52deg,_#0844ff_11.5%,_#64b8fb_129.52%)]', 'hover:text-white');
    } else {
        iconWrapper.innerHTML = MINUS_ICON;
        minusBtn.classList.remove('hover:text-red-500', 'hover:bg-red-500/10');
        minusBtn.classList.add('hover:bg-[linear-gradient(52deg,_#0844ff_11.5%,_#64b8fb_129.52%)]', 'hover:text-white');
    }

    // Pulse animation
    input.classList.add('text-[#2A7CFF]', 'scale-110');
    setTimeout(() => input.classList.remove('text-[#2A7CFF]', 'scale-110'), 150);
};

    document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('billing-toggle');
    const list = document.getElementById('address-list-container');
    const overlay = document.getElementById('addr-modal-overlay');
    const modal = document.getElementById('addr-modal-container');

    toggle.addEventListener('change', () => {
        list.classList.toggle('hidden', toggle.checked);
    });

    window.openModal = () => {
        overlay.classList.remove('hidden');
        // FIX: Lock the body to prevent double scrollbars
        document.body.style.overflow = 'hidden';

        setTimeout(() => {
            overlay.classList.add('opacity-100');
            modal.classList.add('scale-100', 'opacity-100');
        }, 10);
    };

    window.closeModal = () => {
        overlay.classList.remove('opacity-100');
        modal.classList.remove('scale-100', 'opacity-100');
        setTimeout(() => {
            overlay.classList.add('hidden');
            // FIX: Restore scroll when closed
            document.body.style.overflow = 'auto';
        }, 300);
    };

    document.addEventListener('click', (e) => {
        if (e.target.closest('#open-address-modal')) openModal();
        if (e.target.closest('#close-modal-x') || e.target.closest('#discard-btn') || e.target === overlay) closeModal();
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('brand-search');
    const categorySelect = document.getElementById('category-select');
    const brandItems = document.querySelectorAll('.brand-item');

    const runFilters = () => {
        const query = searchInput.value.toLowerCase();
        const selectedCat = categorySelect.value;

        brandItems.forEach(item => {
            const name = item.getAttribute('data-name').toLowerCase();
            const cat = item.getAttribute('data-category');

            const searchMatch = name.includes(query);
            const catMatch = (selectedCat === 'all' || cat === selectedCat);

            if (searchMatch && catMatch) {
                item.style.display = 'flex';
                item.classList.add('animate-fade-in');
            } else {
                item.style.display = 'none';
            }
        });
    };

    searchInput.addEventListener('input', runFilters);
    categorySelect.addEventListener('change', runFilters);
});

document.addEventListener('DOMContentLoaded', () => {
    const variantButtons = document.querySelectorAll('.variant-btn');

    variantButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            // Find all buttons in the same group (GPU or RAM)
            const group = btn.closest('.variant-group');
            const siblingButtons = group.querySelectorAll('.variant-btn');

            // Reset all buttons in this group
            siblingButtons.forEach(s => {
                s.classList.remove('active', 'border-[#2A7CFF]', 'bg-[linear-gradient(52deg,_#0844ff_11.5%,_#64b8fb_129.52%)]/10', 'border-1');
                s.classList.add('border-[#ffffff10]', 'bg-[#161B22]', 'text-gray-400', 'border');
                s.classList.remove('text-white', 'font-medium');
            });

            // Set active state for clicked button
            btn.classList.add('active', 'border-[#2A7CFF]', 'bg-[linear-gradient(52deg,_#0844ff_11.5%,_#64b8fb_129.52%)]/10', 'border-1');
            btn.classList.remove('border-[#ffffff10]', 'bg-[#161B22]', 'text-gray-400', 'border');
            btn.classList.add('text-white', 'font-medium');

            // Trigger Price Update (SEO/Analytics Hook)
            updateProductPrice();
        });
    });

    function updateProductPrice() {
        console.log("Recalculating price based on selections...");
        // Here you would logic to change the 1299.00 text
    }
});


document.querySelectorAll('.otp-input').forEach((input, index, inputs) => {
    input.addEventListener('input', (e) => {
        if (e.target.value.length === 1 && index < inputs.length - 1) {
            inputs[index + 1].focus(); // Move to next
        }
    });

    input.addEventListener('keydown', (e) => {
        if (e.key === 'Backspace' && !e.target.value && index > 0) {
            inputs[index - 1].focus(); // Move back on backspace
        }
    });
});



    </script>
    <!--//script-->


    <!--address modal js-->
    <script>
        function toggleModal(selector, isOpen) {
    const modal = document.querySelector(selector);
    const container = modal.querySelector('#addr-modal-container');

    if (isOpen) {
        // 1. Show the display first
        modal.classList.remove('hidden');

        // 2. Trigger animations in the next frame
        requestAnimationFrame(() => {
            modal.classList.add('opacity-100');
            container.classList.remove('scale-95', 'opacity-0');
            container.classList.add('scale-100', 'opacity-100');
        });

        document.body.style.overflow = 'hidden'; // Prevent background scroll
    } else {
        // 1. Reverse animations
        modal.classList.remove('opacity-100');
        container.classList.remove('scale-100', 'opacity-100');
        container.classList.add('scale-95', 'opacity-0');

        // 2. Wait for transition to finish before hiding
        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.style.overflow = ''; // Restore scroll
        }, 300); // Must match your duration-300
    }
}

// Close on Escape Key
window.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        const modal = document.querySelector('.address-modal');
        if (!modal.classList.contains('hidden')) {
            toggleModal('.address-modal', false);
        }
    }
});
    </script>
    <!--//address modal js-->

    <!--favourite icon js-->
    <script>
        document.querySelectorAll('.wishlist-toggle').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault(); // Prevents clicking heart from navigating to product page

                const icon = this.querySelector('svg');
                const isFavorited = icon.getAttribute('fill') === 'currentColor';

                if (isFavorited) {
                    icon.setAttribute('fill', 'none');
                    this.classList.remove('text-red-500');
                    this.classList.add('text-white', 'bg-black/20');
                } else {
                    icon.setAttribute('fill', 'currentColor');
                    this.classList.add('text-red-500');
                    this.classList.remove('text-white', 'bg-black/20');
                    // Trigger animation or AJAX call to save to WordPress usermeta here
                }
            });
        });
    </script>
    <!--//favourite icon js-->

    <!--change password js-->
    <script>
        function checkStrength(password) {
            let strength = 0;
            if (password.length >= 8) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[A-Z]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;

            const bars = [document.getElementById('bar-1'), document.getElementById('bar-2'), document.getElementById('bar-3'), document.getElementById('bar-4')];
            const text = document.getElementById('strength-text');
            const colors = ['bg-red-500', 'bg-orange-500', 'bg-yellow-500', 'bg-green-500'];
            const labels = ['Too Weak', 'Weak', 'Good', 'Strong'];

            bars.forEach(bar => bar.className = 'h-1 flex-1 bg-gray-800 rounded-full transition-all duration-500');

            if (password.length > 0) {
                for (let i = 0; i < strength; i++) {
                    bars[i].classList.replace('bg-gray-800', colors[strength - 1]);
                }
                text.innerText = `Strength: ${labels[strength - 1]}`;
                text.className = `text-[10px] uppercase font-medium mt-2 px-1 tracking-wider ${colors[strength - 1].replace('bg-', 'text-')}`;
            } else {
                text.innerText = 'Strength: Too Weak';
                text.className = 'text-[10px] text-gray-500 uppercase font-medium mt-2 px-1 tracking-wider';
            }
        }
    </script>
    <!--//change password js-->

    <!--aside-->
    <script>
        window.addEventListener('scroll', () => {
    let current = "";
    const sections = document.querySelectorAll("section");
    const navLinks = document.querySelectorAll(".nav-link");

    sections.forEach((section) => {
        const sectionTop = section.offsetTop;
        if (pageYOffset >= sectionTop - 250) {
            current = section.getAttribute("id");
        }
    });

    navLinks.forEach((link) => {
        link.classList.remove('text-[#2A7CFF]', 'border-[#2A7CFF]', 'bg-[linear-gradient(52deg,_#0844ff_11.5%,_#64b8fb_129.52%)]/5');
        link.classList.add('text-gray-400', 'border-transparent');
        if (link.getAttribute("href").includes(current)) {
            link.classList.add('text-[#2A7CFF]', 'border-[#2A7CFF]', 'bg-[linear-gradient(52deg,_#0844ff_11.5%,_#64b8fb_129.52%)]/5');
            link.classList.remove('text-gray-400', 'border-transparent');
        }
    });
});
    </script>
    <!--//aside-->

    <script>
                    (function() {
                        const nameElement = document.getElementById('userName');
                        if (nameElement) {
                            const name = nameElement.textContent.trim();
                            if (name) {
                                document.getElementById('userAvatar').textContent = name.charAt(0).toUpperCase();
                            }
                        }
                    })();
                </script>
@endsection
