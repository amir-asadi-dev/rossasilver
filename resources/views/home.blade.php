@extends('app.document')
@section('title', 'رسا سیلور | فروشگاه نقره و بدلیجات')
@section('content')
    

<!--pt-20 md:pt-24-->
 <style>
        html{
            scroll-behavior: smooth;
            overflow-x: hidden;
        }
        *, *::before, *::after{
            box-sizing: border-box;
            font-family: 'DoranFaNum';
        }
        body{
            margin: 0;
            overflow-x: hidden;
        }
        img{
            max-width: 100%;
        }
        .lable:hover .lable_1{
            visibility: visible;
        }
        .hero{height:650px;background-image:url("{{asset('/storage/' . $setting['heroBanner'])}}");background-position:center;background-size:cover}
        .collection-card{height:500px;position:relative;overflow:hidden;background:#222}
        .collection-card img{width:100%;height:100%;object-fit:cover;transition:transform .7s ease}
        .collection-card:hover img{transform:scale(1.06)}
        .collection-overlay{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;flex-direction:column;color:white;background:linear-gradient(to top,rgba(0,0,0,.65),transparent 75%)}
        .collection-overlay a{font-size:11px;letter-spacing:2px;border-bottom:1px solid white;padding-bottom:8px}
        .technology{height:550px;background-image:url("{{asset('/storage/' . $setting['between_banner'])}}");background-size:cover;background-position:center;display:flex;align-items:center;justify-content:center}
        .product img{width:100%;aspect-ratio:1/1;object-fit:cover;transition:transform .5s ease}
        .product:hover img{transform:scale(1.06)}
        .category-grid > a{
            width:100%;
            height:auto;
            min-width:0;
        }
        .category-grid > a img{
            display:block;
            width:100%;
            height:auto;
            aspect-ratio:1/1;
            object-fit:cover;
        }
        @media(max-width:1024px){
            .hero{height: min(600px, 72vh); min-height:400px}
            .collection-card{height:420px}
            .technology{height:450px}
        }
        @media(max-width:768px){
            .hero{height:500px; min-height:380px}
            .collection-card{height:380px}
            .technology{height:420px}
        }
        @media(max-width:640px){
            .hero{height:440px; min-height:360px}
            .collection-card{height:340px}
            .technology{height:380px}
        }
        @media(max-width:480px){
            .hero h1{font-size:2rem; line-height:1.5}
            .hero p{line-height:2}
            .collection-overlay h3{font-size:1.5rem; text-align:center; padding-inline:12px}
            footer .service-items{align-items:flex-start}
        }
    </style>
    <main class="w-full relative z-10">
        <section class="hero relative mb-20">
            <div class="absolute inset-0 bg-black/25"></div>
            <div class="relative z-10 h-full flex flex-col justify-center items-center text-center text-white px-5">
                <!-- <p class="tracking-[7px] text-sm mb-6">به همراه ما بدرخشید</p> -->
                <h1 class="text-4xl md:text-7xl font-bold tracking-wider mb-6 px-2 py-1">{{$setting['heroTitle']}}</h1>
                <p class="text-sm md:text-lg mb-9 bg-white/20 px-2 py-1">{{$setting['heroSubtitle']}}</p>
                <a href="{{$setting['heroSecondaryButtonLink']}}" class="border border-white px-10 py-4 text-xs tracking-[3px] hover:bg-white hover:text-black transition">{{$setting['heroSecondaryButton']}}</a>
            </div>
        </section>
        <div class="">
            <div class="text-center w-full flex justify-center items-center gap-5">
                <div class="w-30 border border-sm h-0 border-[#242424] max-sm:w-15"></div>
                    <h3 class="text-[26px] max-sm:text-[22px] font-bold font-['IRANSansXFaNum']">{{$setting['categoryTitle']}}</h3>
                <div class="w-30 border border-sm h-0 border-[#242424] max-sm:w-15"></div>
            </div>
            <div class="category-grid grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-x-4 gap-y-8 mb-10 w-full my-5 mt-15 px-5">
                @foreach($categories as $category)
                <a href = "{{ route('category.relatedProducts', $category->id) }}" class="w-full min-w-0 flex flex-col items-center gap-2 rounded-sm cursor-pointer group">
                    <div class="w-full bg-[#F8F7F6]">
                        <img class = "w-full h-60" src="{{asset('/storage/' . ($category->image ?? 'default.png'))}}" class="object-cover w-full bg-[#F8F7F6] transition-all duration-300 group-hover:scale-110 ease-in-out" alt="">
                    </div>
                    <div>
                        <h3 class="text-[18px] p-5">{{$category->title}}</h3>
                    </div>
                </a>
                @endforeach 
                <!-- <a class="w-full min-w-0 flex flex-col items-center gap-2 rounded-sm cursor-pointer group">
                    <div class="w-full bg-[#F8F7F6]">
                        <img class = "w-full h-60" src="{{asset('/storage/category/crown.png')}}"  class="object-cover w-full bg-[#F8F7F6] transition-all duration-300 group-hover:scale-110 ease-in-out" alt="">
                    </div>
                    <div>
                        <h3 class="text-[18px] p-5">گوشواره</h3>
                    </div>
                </a>
                <a class="w-full min-w-0 flex flex-col items-center gap-2 rounded-sm cursor-pointer group">
                    <div class="w-full bg-[#F8F7F6]">
                        <img class = "w-full h-60" src="{{asset('/storage/category/gereh.png')}}"  class="object-cover w-full bg-[#F8F7F6] transition-all duration-300 group-hover:scale-110 ease-in-out" alt="">
                    </div>
                    <div>
                        <h3 class="text-[18px] p-5">انگشتر</h3>
                    </div>
                </a>
                <a class="w-full min-w-0 flex flex-col items-center gap-2 rounded-sm cursor-pointer group">
                    <div class="w-full bg-[#F8F7F6]">
                        <img class = "w-full h-60" src="{{asset('/storage/category/Rose-Gold-Bracelet-1-360x360.jpg')}}"  class="object-cover w-full bg-[#F8F7F6] transition-all duration-300 group-hover:scale-110 ease-in-out" alt="">
                    </div>
                    <div>
                        <h3 class="text-[18px] p-5">حلقه ها</h3>
                    </div>
                </a>
                <a class="w-full min-w-0 flex flex-col items-center gap-2 rounded-sm cursor-pointer group">
                    <div class="w-full bg-[#F8F7F6]">
                        <img class = "w-full h-60" src="{{asset('/storage/category/Sterling-Silver-Dangles-Earrings-1-360x360.jpg')}}" class="object-cover w-full bg-[#F8F7F6] transition-all duration-300 group-hover:scale-110 ease-in-out" alt="">
                    </div>
                    <div>
                     <h3 class="text-[18px] p-5">دستبند</h3>
                    </div>
                </a>
                <a class="w-full min-w-0 flex flex-col items-center gap-2 rounded-sm cursor-pointer group">
                    <div class="w-full bg-[#F8F7F6]">
                        <img class = "w-full h-60" src="{{asset('/storage/category/watch1.png')}}"  class="object-cover w-full bg-[#F8F7F6] transition-all duration-300 group-hover:scale-110 ease-in-out" alt="">
                    </div>
                    <div>
                        <h3 class="text-[18px] p-5">گوشواره</h3>
                    </div>
                </a> -->
            </div>
        </div>
        <section id="about" class="py-24 px-6 md:px-20 text-center">
            <p class="text-xs tracking-[5px] text-gray-500 mb-7">فلسفه ما</p>
            <h2 class="text-3xl md:text-5xl font-semibold text-zinc-700 mb-8">{{$setting['title_product_grid']}}</h2>
            <p class="max-w-3xl mx-auto text-gray-500 leading-8 text-sm md:text-base">
             {{$setting['subtitle_product_grid']}}
            </p>
            <a href="{{$setting['textLink']}}" class="inline-block mt-9 border-b border-black pb-2 text-xs tracking-widest">{{$setting['text']}}</a>
        </section>

        <section id="collections" class="px-5 md:px-16 pb-24">
            <div class="text-center mb-12">
                <p class="text-xs tracking-[5px] text-gray-500 mb-4">EXPLORE</p>
                <h2 class="text-3xl md:text-4xl font-semibold text-zinc-700 ">{{$setting['product_grid_title2']}}</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <article class="collection-card"><img src="{{asset('/storage/' . $setting['product1_img'])}}" alt="Classic wristwatch"><div class="collection-overlay"><p class="text-xs tracking-[4px] mb-4">{{$setting['product1_title']}}</p><h3 class="text-3xl md:text-4xl mb-6">{{$setting['product1_subtitle']}}</h3><a href="{{$setting['product1_button_link']}}">{{$setting['product1_button']}} →</a></div></article>
                <article class="collection-card"><img src="{{asset('/storage/' . $setting['product2_img'])}}" alt="Eco Drive style watch"><div class="collection-overlay"><p class="text-xs tracking-[4px] mb-4">{{$setting['product2_title']}}</p><h3 class="text-3xl md:text-4xl mb-6">{{$setting['product2_subtitle']}}</h3><a href="{{$setting['product2_button_link']}}">{{$setting['product2_button']}} →</a></div></article>
                <article class="collection-card"><img src="{{asset('/storage/' . $setting['product3_img'])}}" alt="Sport watch"><div class="collection-overlay"><p class="text-xs tracking-[4px] mb-4">{{$setting['product3_title']}}</p><h3 class="text-3xl md:text-4xl mb-6">{{$setting['product3_subtitle']}}</h3><a href="{{$setting['product3_button_link']}}">{{$setting['product3_button']}} →</a></div></article>
                <article class="collection-card"><img src="{{asset('/storage/' . $setting['product4_img'])}}" alt="Modern wristwatch"><div class="collection-overlay"><p class="text-xs tracking-[4px] mb-4">{{$setting['product4_title']}}</p><h3 class="text-3xl md:text-4xl mb-6">{{$setting['product4_subtitle']}}</h3><a href="{{$setting['product4_button_link']}}">{{$setting['product4_button']}} →</a></div></article>
            </div>
        </section>

        <section id="technology" class="technology relative">
            <div class="absolute inset-0 bg-black/40"></div>
            <div class="relative z-10 text-white text-center px-5">
                <p class="text-xs tracking-[5px] mb-6">تکنولوژی نوری</p>
                <h2 class="text-4xl md:text-6xl font-semibold text-white-700 mb-7">{{$setting['title_banner']}}</h2>
                <p class="max-w-xl mx-auto text-sm leading-7 mb-9">{{$setting['sub_title_banner']}}</p>
                <a href="{{$setting['link_button_banner']}}" class="border border-white px-10 py-4 text-xs tracking-widest hover:bg-white hover:text-black transition">{{$setting['button_banner']}}</a>
            </div>
        </section>

      
<section id="products" class="w-full py-16 lg:py-24 bg-[#FAF9F6]">

    <div class="w-11/12 mx-auto">

        {{-- Title --}}
        <div class="text-center mb-12">
            <span class="text-xs tracking-[4px] text-[#A58B65] mb-4 block">
                OUR COLLECTION
            </span>

            <div class="flex items-center justify-center gap-5">
                <span class="w-12 md:w-24 h-px bg-[#C7B69A]"></span>

                <h2 class="text-2xl md:text-3xl font-bold text-[#242424]">
                    محصولات محبوب
                </h2>

                <span class="w-12 md:w-24 h-px bg-[#C7B69A]"></span>
            </div>

            <p class="text-xs md:text-sm mt-4 text-gray-500">
                انتخابی برتر از میان محصولات خاص و زیبا
            </p>
        </div>

        {{-- Products Grid --}}
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 sm:gap-5 lg:gap-6">

            @foreach ($products as $product)
                @php
                    $defaultValueIds = $product->default_value_ids ?? [];

                    $defaultFeatureValueId = !empty($defaultValueIds) ? end($defaultValueIds) : null;

                    $displayPrimaryPrice = $product->primary_price;
                    $displaySpecialPrice = $product->secondary_price;
                    $displayCount = $product->count;

                    $featureTree = json_decode(json_encode($product->product_features ?? []), true) ?: [];
                    $defaultLeaf = null;
                    $defaultSelectedFeatures = [];

                    if (!empty($featureTree) && $defaultFeatureValueId) {
                        $findLeafWithPath = function ($features, $selectedPath = []) use (&$findLeafWithPath, $defaultFeatureValueId) {
                            foreach ($features as $feature) {
                                foreach (($feature['values'] ?? []) as $value) {
                                    $currentPath = $selectedPath;
                                    $currentPath[] = [
                                        'feature' => $feature['name'] ?? $feature['title'] ?? '',
                                        'value' => $value['name'] ?? $value['title'] ?? '',
                                        'id' => $value['id'] ?? null,
                                    ];

                                    $children = $value['children'] ?? [];

                                    if (empty($children)) {
                                        if ((string) ($value['id'] ?? '') === (string) $defaultFeatureValueId) {
                                            return [
                                                'leaf' => $value,
                                                'path' => $currentPath,
                                            ];
                                        }
                                    } else {
                                        $found = $findLeafWithPath($children, $currentPath);
                                        if ($found) return $found;
                                    }
                                }
                            }

                            return null;
                        };

                        $defaultResult = $findLeafWithPath($featureTree);
                        if ($defaultResult) {
                            $defaultLeaf = $defaultResult['leaf'];
                            $defaultSelectedFeatures = $defaultResult['path'];
                        }
                    }

                    if ($defaultLeaf) {
                        $displayPrimaryPrice = $defaultLeaf['original_price'] ?? null;
                        $displaySpecialPrice = $defaultLeaf['special_price'] ?? null;
                        $displayCount = $defaultLeaf['count'] ?? 0;
                    }

                    $needsSelection = !empty($featureTree) && !$defaultLeaf;

                    $displayFinalPrice = ((float) $displaySpecialPrice > 0) ? $displaySpecialPrice : $displayPrimaryPrice;
                @endphp

                <div class="products group flex flex-col min-w-0 bg-white border border-[#EAE6DF] rounded-sm overflow-hidden hover:shadow-xl hover:border-[#C5A77D] transition-all duration-500"
                    data-product-id="{{ $product->id }}">

                    {{-- Product Image --}}
                    <div class="relative overflow-hidden bg-[#F5F3EF]">

                        <a href="{{ route('product.show', $product->id) }}">
                            <div class="overflow-hidden">
                                <img src="{{ asset('storage/' . ($product->image ?? 'default.png')) }}"
                                    alt="{{ $product->title }}"
                                    loading="lazy"
                                    class="w-full aspect-[4/4.5] object-cover group-hover:scale-105 transition-transform duration-700">
                            </div>
                        </a>

                        @php
                            $isFavorite = in_array(
                                (int) $product->id,
                                array_map('intval', $favoriteProductIds ?? []),
                                true
                            );
                        @endphp

                        {{-- Favorite --}}
                       <button type="button"
                                        class="favorite-btn absolute top-2 left-2 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-[#f4e5da] text-[#16306c]/60 shadow-md transition-all duration-200 hover:scale-110 disabled:cursor-wait disabled:opacity-60 active:scale-75"
                                        data-product-id="{{ $product->id }}"
                                        data-add-url="{{ route('favoriteProduct.add', $product->id) }}"
                                        data-remove-url="{{ route('favoriteProduct.remove', $product->id) }}"
                                        data-favorited="{{ $isFavorite ? '1' : '0' }}"
                                        aria-label="{{ $isFavorite ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول' }}"
                                        aria-pressed="{{ $isFavorite ? 'true' : 'false' }}">

                                        <svg class="favorite-icon h-5 w-5 transition-colors duration-200 {{ $isFavorite ? 'text-red-500' : 'text-[#16306c]/60' }}"
                                            viewBox="0 0 24 24" fill="{{ $isFavorite ? 'currentColor' : 'none' }}"
                                            stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                                        </svg>
                                    </button>
                    </div>

                    {{-- Product Info --}}
                    <div class="flex flex-col flex-1 p-3 sm:p-4">

                        <a href="{{ route('product.show', $product->id) }}">

                            <h3 class="font-bold text-xs sm:text-sm text-center text-[#292929] line-clamp-1">
                                {{ $product->title }}
                            </h3>

                            <h4 class="mt-2 text-center text-[10px] sm:text-xs leading-6 text-gray-500 line-clamp-2 min-h-[44px]">
                                {{ $product->summary }}
                            </h4>

                        </a>

                        {{-- Price --}}
                        <div class="flex flex-wrap justify-center items-center gap-2 mt-4 min-h-8">

                            @if ($displaySpecialPrice && $displaySpecialPrice > 0)

                                <span class="font-bold text-[#245B43] text-xs sm:text-sm">
                                    {{ number_format($displaySpecialPrice) }}
                                    <span class="text-[10px]">تومان</span>
                                </span>

                                <del class="text-[10px] sm:text-xs text-gray-400">
                                    {{ number_format($displayPrimaryPrice) }}
                                </del>

                            @else

                                <span class="font-bold text-[#245B43] text-xs sm:text-sm">
                                    {{ number_format($displayPrimaryPrice) }}
                                    <span class="text-[10px]">تومان</span>
                                </span>

                            @endif

                        </div>

                        {{-- Add To Cart --}}
                        <div class="addToCartBtns mt-4 h-10 sm:h-11 shrink-0"
                            data-product-id="{{ $product->id }}"
                            data-count="{{ $displayCount }}"
                            data-value-ids='@json($defaultValueIds)'
                            data-feature-value-id="{{ $defaultFeatureValueId }}"
                            data-selected-features='@json($defaultSelectedFeatures)'
                            data-original-price="{{ $displayPrimaryPrice }}"
                            data-special-price="{{ $displaySpecialPrice }}">

                            @if (!$needsSelection && $displayCount > 0 && (float) $displayFinalPrice > 0)

                                <button type="button" onclick="addToCart(this)"
                                    class="w-full h-full flex items-center justify-center bg-white hover:bg-[#1E3F34] hover:text-white text-[10px] sm:text-xs font-bold rounded-sm transition-all duration-300 cursor-pointer">

                                    افزودن به سبد خرید

                                </button>

                            @elseif ($needsSelection && $displayCount > 0)

                                <a href="{{ route('product.show', $product->id) }}"
                                    class="flex w-full h-full items-center justify-center bg-[#F2EFE9] hover:bg-[#E9E3D8] text-xs font-bold text-[#555] rounded-sm transition-all">

                                    انتخاب ویژگی

                                </a>

                            @elseif ($displayCount > 0)

                                <button type="button"
                                    class="flex w-full h-full items-center justify-center bg-gray-100 text-xs font-bold text-gray-500 rounded-sm cursor-not-allowed"
                                    disabled>

                                    جهت استعلام قیمت

                                </button>

                            @else

                                <button type="button"
                                    class="flex w-full h-full items-center justify-center bg-red-50 text-xs font-bold text-red-600 rounded-sm cursor-not-allowed"
                                    disabled>

                                    عدم موجودی

                                </button>

                            @endif

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>

        <!-- <section id="news" class="bg-[#f5f5f5] py-24 px-6 text-center">
            <p class="text-xs tracking-[5px] text-gray-500 mb-5">اخرین اپدیت</p><h2 class="text-4xl font-semibold text-zinc-700 mb-10">{{$setting['titlenews']}}</h2>
            <a href="{{$setting['newsbuttonlink']}}" class="border-b border-black pb-2 text-xs tracking-widest">{{$setting['newsbutton']}} →</a>
        </section> -->
    </main>

    <script>
        document.addEventListener('click', function (event) {
            const button = event.target.closest('.favorite-btn');

            if (!button || button.disabled) return;

            const isFavorite = button.dataset.favorited === '1';
            const url = isFavorite ? button.dataset.removeUrl : button.dataset.addUrl;
            const icon = button.querySelector('.favorite-icon');
            const previousIcon = icon.innerHTML;

            button.disabled = true;

            // نمایش لودر روی قلب
            icon.innerHTML = `
                <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2" opacity=".25"></circle>
                <path d="M21 12a9 9 0 0 0-9-9" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"></path>
            `;
            icon.classList.add('animate-spin');

            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',

                success: function (response) {
                    if (response.success) {
                        const newState = !isFavorite;

                        button.dataset.favorited = newState ? '1' : '0';
                        button.setAttribute('aria-pressed', newState ? 'true' : 'false');
                        button.setAttribute(
                            'aria-label',
                            newState ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول'
                        );

                        icon.innerHTML = `
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                        `;

                        icon.setAttribute('fill', newState ? 'currentColor' : 'none');
                        icon.classList.toggle('text-red-500', newState);
                        icon.classList.toggle('text-[#16306c]/60', !newState);
                    } else {
                        icon.innerHTML = previousIcon;
                        // alert(response.message || 'عملیات انجام نشد.');
                        showMessage(response.message || 'عملیات انجام نشد.');
                    }
                },

                error: function (xhr) {
                    icon.innerHTML = previousIcon;
                    // alert(xhr.responseJSON?.message || 'خطا در ثبت علاقه‌مندی');
                    showMessage(xhr.responseJSON?.message || 'خطا در ثبت علاقه‌مندی');
                },

                complete: function () {
                    icon.classList.remove('animate-spin');
                    button.disabled = false;
                }
            });
        });

    function showMessage(message) {
        alert(message);
    }
    </script>
   
@endsection