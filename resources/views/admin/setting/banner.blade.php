@extends('admin.app.dashboard')
@section('title', 'رسا سیلور | ایجاد محصول')
@section('content')

<div class="max-w-4xl mx-auto">

    <!-- عنوان صفحه -->
    <div class="mb-8 mt-14 lg:mt-10">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">تنظیمات تبلیغات و بنرها</h1>
        <p class="text-gray-500 mt-2 text-sm md:text-base">مدیریت تبلیغات بالا، بنر دوم و بنرهای کناری سایت.</p>
    </div>

    <form class="space-y-6" action="{{ route('setting.storeBanners') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- ==================== تبلیغ بالا (Top Ads) ==================== -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                    </svg>
                    تبلیغ بالای سایت
                </h2>
            </div>

            <div class="p-6 space-y-5">
                <!-- تصویر تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">تصویر تبلیغ</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="between_banner" src="{{ $between_banner ? asset('storage/'.($between_banner->meta_value ?? 'default.png')) : '' }}" alt=""
                                class="w-full h-32 object-contain rounded-lg mb-3 {{ isset($between_banner) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[between_banner]" class="hidden" accept="image/*" onchange="previewImage(event, 'between_banner')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">فرمت JPG, PNG, GIF - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>

                <!-- لینک تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="title_banner" class="text-sm font-medium text-gray-700">عنوان</label>
                    <div class="md:col-span-2">
                        <input type="text" id="title_banner" name="setting[title_banner]"
                            value="{{ $title_banner->meta_value ?? '' }}"
                            placeholder="اقتصادی"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                    <label for="sub_title_banner" class="text-sm font-medium text-gray-700">زیر عنوان</label>
                    <div class="md:col-span-2">
                        <input type="text" id="sub_title_banner" name="setting[sub_title_banner]"
                            value="{{ $sub_title_banner->meta_value ?? '' }}"
                            placeholder="قدرت گرفته از نور خورشید ، طراحی شده برای آینده"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                    <label for="button_banner" class="text-sm font-medium text-gray-700">دکمه</label>
                    <div class="md:col-span-2">
                        <input type="text" id="button_banner" name="setting[button_banner]"
                            value="{{ $button_banner->meta_value ?? '' }}"
                            placeholder="دیدن نمونه ها"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                    <label for="link_button_banner" class="text-sm font-medium text-gray-700">لینک دکمه</label>
                    <div class="md:col-span-2">
                        <input type="text" id="link_button_banner" name="setting[link_button_banner]"
                            value="{{ $link_button_banner->meta_value ?? '' }}"
                            placeholder="https://example.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
            </div>
        </div>
  <div
            class="flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-3 bg-white rounded-xl shadow-sm border border-gray-200 p-4 sticky bottom-4">
           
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
        const file = event.target.files[0]
        if (file) {
            const reader = new FileReader()
            reader.onload = e => {
                const img = document.getElementById(previewId)
                img.src = e.target.result
                img.classList.remove('hidden')
            }
            reader.readAsDataURL(file)
        }
    }
</script>
@endsection