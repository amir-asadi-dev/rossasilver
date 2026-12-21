@extends('admin.app.dashboard')
@section('title', 'روساسیلور | نظیمات محصولات شبکه ای ')
@section('content')
<div class="max-w-4xl mx-auto">

    <!-- عنوان صفحه -->
    <div class="mb-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">تنظیمات بخش دو کارت</h1>
        <p class="text-gray-500 mt-2 text-sm md:text-base">مدیریت کارت‌های «برای خودم» و «برای هدیه».</p>
    </div>

    <form class="space-y-6" action="{{ route('setting.store_product_grid') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- ==================== تنظیمات کل بخش ==================== -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                    تنظیمات کلی متن
                </h2>
            </div>

            <div class="p-6 space-y-5">
                <!-- عنوان بخش -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="title_product_grid" class="text-sm font-medium text-gray-700">عنوان بخش</label>
                    <div class="md:col-span-2">
                        <input type="text" id="title_product_grid" name="setting[title_product_grid]"
                            value="{{ $setting['title_product_grid'] ?? '' }}"
                            placeholder="شروع‌ بهترین ها، همین حالا"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>
                </div>

                <!-- لینک مشاهده همه - متن -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="subtitle_product_grid" class="text-sm font-medium text-gray-700">  زیر عنوان
                        </label>
                    <div class="md:col-span-2">
                        <input type="text" id="subtitle_product_grid" name="setting[subtitle_product_grid]"
                            value="{{ $setting['subtitle_product_grid'] ?? '' }}" placeholder="مثلا: مشاهده همه"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="text" class="text-sm font-medium text-gray-700"> متن
                        </label>
                    <div class="md:col-span-2">
                        <input type="text" id="text" name="setting[text]"
                            value="{{ $setting['text'] ?? '' }}" placeholder="مثلا: مشاهده همه"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="textLink" class="text-sm font-medium text-gray-700"> متن لینک
                        </label>
                    <div class="md:col-span-2">
                        <input type="text" id="textLink" name="setting[textLink]"
                            value="{{ $setting['textLink'] ?? '' }}" placeholder="https://example.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>
                </div>

                <!-- لینک مشاهده همه - آدرس -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="product_grid_title2" class="text-sm font-medium text-gray-700">عنوان دوم  
                        </label>
                    <div class="md:col-span-2">
                        <input type="text" id="product_grid_title2" name="setting[product_grid_title2]"
                            value="{{ $setting['product_grid_title2'] ?? '' }}"
                            placeholder="مثلا ساعت سیتیزن"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition"
                            >
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== کارت راست: برای خودم ==================== -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                      محصول اول  
                </h2>
                {{-- <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="twoCardsRightActive" value="1" class="sr-only peer"
                            {{ ($twoCardsRightActive->meta_value ?? '1') == '1' ? 'checked' : '' }}>
                <div
                    class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-200 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:right-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600">
                </div>
                </label> --}}
            </div>

            <div class="p-6 space-y-5">
                <!-- تصویر کارت راست -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">تصویر محصول</label>
                    <div class="md:col-span-2">
                        <div
                            class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="productimg" src="{{ $setting['product1_img'] ?? asset('storage/default.png') }}"
                                alt=""
                                class="w-full h-40 object-contain rounded-lg mb-3 {{ isset($product1_img) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label
                                class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[product1_img]" class="hidden" accept="image/*"
                                    onchange="previewImage(event, 'productimg')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">PNG شفاف یا JPG - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>

                <!-- عنوان کارت راست -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="product1_title" class="text-sm font-medium text-gray-700">عنوان</label>
                    <div class="md:col-span-2">
                        <input type="text" id="product1_title" name="setting[product1_title]"
                            value="{{ $setting['product1_title'] ?? '' }}" placeholder="مثلا: برای خودم"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>
                </div>

                <!-- زیرعنوان کارت راست -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label for="product1_subtitle" class="text-sm font-medium text-gray-700 md:pt-2.5">زیرعنوان /
                        توضیح</label>
                    <div class="md:col-span-2">
                        <textarea id="product1_subtitle" name="setting[product1_subtitle]" rows="3"
                            placeholder="مثلا: چیزکی برای خواندن، یاد گرفتن و ساختن"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition resize-none">{{ $twoCardsRightSubtitle->meta_value ?? '' }}</textarea>
                    </div>
                </div>

                <!-- متن دکمه کارت راست -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="product1_button" class="text-sm font-medium text-gray-700">متن دکمه</label>
                    <div class="md:col-span-2">
                        <input type="text" id="" name="setting[product1_button]"
                            value="{{ $setting['product1_button'] ?? '' }}" placeholder="مثلا: شروع خرید"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>
                </div>

                <!-- لینک دکمه کارت راست -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="product1_button_link" class="text-sm font-medium text-gray-700">لینک دکمه</label>
                    <div class="md:col-span-2">
                        <input type="text" id="product1_button_link" name="setting[product1_button_link]"
                            value="{{ $setting['product1_button_link'] ?? '' }}"
                            placeholder="https://example.com/shop"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition"
                            dir="ltr">
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== کارت چپ: برای هدیه ==================== -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                    </svg>
                      محصول دوم  
                </h2>
                {{-- <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="twoCardsLeftActive" value="1" class="sr-only peer"
                            {{ ($twoCardsLeftActive->meta_value ?? '1') == '1' ? 'checked' : '' }}>
                <div
                    class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-200 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:right-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600">
                </div>
                </label> --}}
            </div>

            <div class="p-6 space-y-5">
                <!-- تصویر کارت چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">تصویر کارت</label>
                    <div class="md:col-span-2">
                        <div
                            class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="product2_img" src="{{ $setting['product2_img'] ?? asset('storage/default.png') }}"
                                alt=""
                                class="w-full h-40 object-contain rounded-lg mb-3 {{ isset($product2_img) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label
                                class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[product2_img]" class="hidden" accept="image/*"
                                    onchange="previewImage(event, 'product2_img')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">PNG شفاف یا JPG - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>

                <!-- عنوان کارت چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="product2_title" class="text-sm font-medium text-gray-700">عنوان</label>
                    <div class="md:col-span-2">
                        <input type="text" id="product2_title" name="setting[product2_title]"
                            value="{{ $setting['product2_title'] ?? '' }}" placeholder="مثلا: برای هدیه"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>
                </div>

                <!-- زیرعنوان کارت چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label for="product2_subtitle" class="text-sm font-medium text-gray-700 md:pt-2.5">زیرعنوان /
                        توضیح</label>
                    <div class="md:col-span-2">
                        <textarea id="product2_subtitle" name="setting[product2_subtitle]" rows="3"
                            placeholder="مثلا: کتاب‌ها و محتواهایی که برای هدیه دادن انتخاب..."
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition resize-none">{{ $twoCardsLeftSubtitle->meta_value ?? '' }}</textarea>
                    </div>
                </div>

                <!-- متن دکمه کارت چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="product2_button" class="text-sm font-medium text-gray-700">متن دکمه</label>
                    <div class="md:col-span-2">
                        <input type="text" id="product2_button" name="setting[product2_button]"
                            value="{{ $setting['product2_button'] ?? '' }}" placeholder="مثلا: مشاهده هدیه‌ها"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>
                </div>

                <!-- لینک دکمه کارت چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="product2_button_link" class="text-sm font-medium text-gray-700">لینک دکمه</label>
                    <div class="md:col-span-2">
                        <input type="text" id="product2_button_link" name="setting[product2_button_link]"
                            value="{{ $setting['product2_button_link'] ?? '' }}"
                            placeholder="https://example.com/gifts"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition"
                            dir="ltr">
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                    </svg>
                      محصول سوم  
                </h2>
                {{-- <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="twoCardsLeftActive" value="1" class="sr-only peer"
                            {{ ($twoCardsLeftActive->meta_value ?? '1') == '1' ? 'checked' : '' }}>
                <div
                    class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-200 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:right-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600">
                </div>
                </label> --}}
            </div>

            <div class="p-6 space-y-5">
                <!-- تصویر کارت چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">تصویر کارت</label>
                    <div class="md:col-span-2">
                        <div
                            class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="product3_img" src="{{ $setting['product3_img'] ?? asset('storage/default.png') }}"
                                alt=""
                                class="w-full h-40 object-contain rounded-lg mb-3 {{ isset($product3_img) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label
                                class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[product3_img]" class="hidden" accept="image/*"
                                    onchange="previewImage(event, 'product3_img')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">PNG شفاف یا JPG - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>

                <!-- عنوان کارت چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="product3_title" class="text-sm font-medium text-gray-700">عنوان</label>
                    <div class="md:col-span-2">
                        <input type="text" id="product3_title" name="setting[product3_title]"
                            value="{{ $setting['product3_title'] ?? '' }}" placeholder="مثلا: برای هدیه"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>
                </div>

                <!-- زیرعنوان کارت چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label for="product3_subtitle" class="text-sm font-medium text-gray-700 md:pt-2.5">زیرعنوان /
                        توضیح</label>
                    <div class="md:col-span-2">
                        <textarea id="product3_subtitle" name="setting[product3_subtitle]" rows="3"
                            placeholder="مثلا: کتاب‌ها و محتواهایی که برای هدیه دادن انتخاب..."
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition resize-none">{{ $twoCardsLeftSubtitle->meta_value ?? '' }}</textarea>
                    </div>
                </div>

                <!-- متن دکمه کارت چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="product3_button" class="text-sm font-medium text-gray-700">متن دکمه</label>
                    <div class="md:col-span-2">
                        <input type="text" id="product3_button" name="setting[product3_button]"
                            value="{{ $setting['product3_button'] ?? '' }}" placeholder="مثلا: مشاهده هدیه‌ها"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>
                </div>

                <!-- لینک دکمه کارت چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="product3_button_link" class="text-sm font-medium text-gray-700">لینک دکمه</label>
                    <div class="md:col-span-2">
                        <input type="text" id="product3_button_link" name="setting[product3_button_link]"
                            value="{{ $setting['product3_button_link'] ?? '' }}"
                            placeholder="https://example.com/gifts"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition"
                            dir="ltr">
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                    </svg>
                      محصول چهارم  
                </h2>
                {{-- <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="twoCardsLeftActive" value="1" class="sr-only peer"
                            {{ ($twoCardsLeftActive->meta_value ?? '1') == '1' ? 'checked' : '' }}>
                <div
                    class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-200 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:right-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600">
                </div>
                </label> --}}
            </div>

            <div class="p-6 space-y-5">
                <!-- تصویر کارت چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">تصویر کارت</label>
                    <div class="md:col-span-2">
                        <div
                            class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="product4_img" src="{{ $setting['product4_img'] ?? asset('storage/default.png') }}"
                                alt=""
                                class="w-full h-40 object-contain rounded-lg mb-3 {{ isset($product4_img) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label
                                class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[product4_img]" class="hidden" accept="image/*"
                                    onchange="previewImage(event, 'product4_img')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">PNG شفاف یا JPG - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>

                <!-- عنوان کارت چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="product4_title" class="text-sm font-medium text-gray-700">عنوان</label>
                    <div class="md:col-span-2">
                        <input type="text" id="product4_title" name="setting[product4_title]"
                            value="{{ $setting['product4_title'] ?? '' }}" placeholder="مثلا: برای هدیه"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>
                </div>

                <!-- زیرعنوان کارت چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label for="product4_subtitle" class="text-sm font-medium text-gray-700 md:pt-2.5">زیرعنوان /
                        توضیح</label>
                    <div class="md:col-span-2">
                        <textarea id="product4_subtitle" name="setting[product4_subtitle]" rows="3"
                            placeholder="مثلا: کتاب‌ها و محتواهایی که برای هدیه دادن انتخاب..."
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition resize-none">{{ $twoCardsLeftSubtitle->meta_value ?? '' }}</textarea>
                    </div>
                </div>

                <!-- متن دکمه کارت چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="product4_button" class="text-sm font-medium text-gray-700">متن دکمه</label>
                    <div class="md:col-span-2">
                        <input type="text" id="product4_button" name="setting[product4_button]"
                            value="{{ $setting['product4_button'] ?? '' }}" placeholder="مثلا: مشاهده هدیه‌ها"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>
                </div>

                <!-- لینک دکمه کارت چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="product4_button_link" class="text-sm font-medium text-gray-700">لینک دکمه</label>
                    <div class="md:col-span-2">
                        <input type="text" id="product4_button_link" name="setting[product4_button_link]"
                            value="{{ $setting['product4_button_link'] ?? '' }}"
                            placeholder="https://example.com/gifts"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition"
                            dir="ltr">
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== دکمه‌های عملیات ==================== -->
        <div
            class="flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-3 bg-white rounded-xl shadow-sm border border-gray-200 p-4 sticky bottom-4">
            <button type="reset"
                class="px-6 py-2.5 rounded-lg border border-gray-300 text-gray-700 font-medium hover:bg-gray-50 transition">
                بازنشانی
            </button>
            <button type="submit"
                class="px-6 py-2.5 rounded-lg bg-indigo-600 text-white font-medium hover:bg-indigo-700 shadow-sm hover:shadow transition flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                ذخیره تغییرات
            </button>
        </div>

    </form>
</div>

<script>
    // پیش‌نمایش عمومی تصاویر
    function previewImage(event, previewId) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = e => {
                const img = document.getElementById(previewId);
                img.src = e.target.result;
                img.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection