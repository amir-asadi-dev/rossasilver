<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="{{ asset('js/tailwind.js') }}"></script>
    <script src="{{ asset('js/jquery.js') }}"></script>
    <link rel="shortcut icon" href="{{ asset('logo/faveicon.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" type="text/css">
    <style>
        .ellipsis-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
    <title>@yield('title')</title>
    <script>
        let url = "{{ url('/') }}/"
        let api = "{{ url('api/') }}/"
        let imgPath = "{{ asset('storage/') }}/"
        let flag = "{{ Auth::check() }}"
        let userId = null;
        let user = null
        let routeIsCart = "{{ Route::is('cart.list') }}"
        let orderBasket = document.getElementById('orderBasket')
        let localProducts = JSON.parse(localStorage.getItem('products'))
        let localPacks = JSON.parse(localStorage.getItem('packs'))
        if (flag) {
            userId = "{{ Auth::id() }}"
            user = "{{ Auth::user() }}"
        }
    </script>
</head>

<body>
   
    <div class="fixed right-0 top-56 z-10 flex flex-col items-start gap-0.5 hidden">
        <div class="bg-[#242424] flex justify-between items-center flex group overflow-hidden">
            <a href="" class="py-4.5 px-4.5  ">
                <svg class="w-6 h-6 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 4h1.5L9 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8.5-3h9.25L19 7H7.312"/>
                </svg>
            </a>
            <a class="w-0 h-full font-['IRANSansXFaNum'] group text-white transition-all duration-800 group-hover:w-20 group-hover:bg-[#242424] invisible group-hover:visible cursor-pointer">خرید</a>
        </div>
        <div class="bg-[#242424] flex justify-between items-center flex group overflow-hidden">
            <a href="" class="py-4.5 px-4.5  ">
                <svg class="w-6 h-6 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 4h1.5L9 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8.5-3h9.25L19 7H7.312"/>
                </svg>
            </a>
            <a class="w-0 h-full font-['IRANSansXFaNum'] group text-white transition-all duration-800 group-hover:w-20 group-hover:bg-[#242424] invisible group-hover:visible cursor-pointer">خرید</a>
        </div>
        <div class="bg-[#242424] flex justify-between items-center flex group overflow-hidden">
            <a href="" class="py-4.5 px-4.5  ">
                <svg class="w-6 h-6 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 4h1.5L9 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8.5-3h9.25L19 7H7.312"/>
                </svg>
            </a>
            <a class="w-0 h-full font-['IRANSansXFaNum'] group text-white transition-all duration-800 group-hover:w-20 group-hover:bg-[#242424] invisible group-hover:visible cursor-pointer">خرید</a>
        </div>
    </div>
 

<header class="relative z-20">

    <!-- هدر اصلی -->
    <nav class="fixed top-0 right-0 z-20 w-full h-16 bg-white shadow-sm px-4 sm:px-6 xl:px-8 flex items-center justify-between gap-3 text-[#767676] font-['IRANSansXFaNum']">

        <!-- دکمه منوی موبایل -->
        <button
            class="xl:hidden shrink-0 relative z-10"
            onclick="hamberger_menu_items('click')"
            aria-label="باز کردن منو">

            <svg class="size-8 sm:size-9 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M5 7h14M5 12h14M5 17h14"/>
            </svg>

        </button>


        <!-- سبد خرید دسکتاپ -->
        <div class="relative @if(Route::is('checkout')) hidden @endif">
            <button type="button" class="relative block cursor-pointer" id="orderBasket" aria-label="سبد خرید">
                <svg class="h-6 w-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 4h1.5L9 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8.5-3h9.25L19 7H7.312"/>
                </svg>
                <span class="absolute -right-2 -top-2 flex size-4 items-center justify-center rounded-full bg-rose-400 text-[9px] text-white"></span>
            </button>
            <div class="invisible absolute right-0 top-full z-[60] w-80 opacity-0 transition-all duration-300 hover:visible hover:opacity-100">
                <div class="translate-y-2.5 rounded-xl border border-gray-200 bg-white pb-1.5 pl-0.5 pr-3 pt-3 shadow-lg">
                    <div class="parentHeaderCarts flex max-h-[300px] w-full flex-col gap-2 overflow-y-auto pl-3" style="scrollbar-width: thin;"></div>
                    <div class="mt-1.5 hidden w-full text-end" id="cartLink">
                        <a href="{{ route('cart.list') }}" class="pl-2.5 text-sm font-bold text-blue-500">مشاهده سبد خرید</a>
                    </div>
                </div>
            </div>
        </div>


        <!-- منوهای دسکتاپ -->
        <div class="hidden xl:flex flex-1 items-center justify-center gap-5 2xl:gap-10 min-w-0">

            <!-- منوهای سمت راست -->
            <div class="flex items-center gap-4 2xl:gap-8 text-[13px] 2xl:text-[14px] shrink-0">

                <!-- خانه -->
                <div class="cursor-pointer group relative py-2">
                    <a href="" class="transition-colors duration-300 group-hover:text-[#242424]">
                        خانه
                    </a>

                    <i class="absolute bg-[#242424] transition-all duration-300 right-0 bottom-0 w-0 h-[1px] group-hover:w-full"></i>
                </div>


                <!-- دسته بندی -->
                <div
                    class="cursor-pointer relative py-2"
                    onmouseover="mouseover('hover')"
                    onmouseout="mouseout('hover')">

                    <div class="lable flex items-center gap-1 group">

                        <a href="" class="transition-colors duration-300 group-hover:text-[#242424]">
                            دسته‌بندی
                        </a>

                        <svg class="size-4 text-[#767676] transition-transform duration-300 group-hover:rotate-180" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"/>
                        </svg>

                    </div>

                    <i class="lable_1 w-25 h-30 invisible absolute bg-[#242424] transition-all duration-200 left-0 top-10"></i>


                    <!-- زیرمنوی دسته بندی -->
                    <div
                        class="w-[220px] bg-[#242424] absolute top-10 right-0 opacity-0 invisible z-10 delay-75 shadow-xl rounded-b-md overflow-hidden"
                        id="nav_category">

                        <ol class="flex flex-col gap-1 text-[14px] text-gray-200 items-start py-5">
                            @foreach($setting['categorys'] as $cat)
                            <li class="w-full">
                                <a href="{{url('https://rosasilverbnb.ir/' . $cat->title)}}" class="block text-gray-300 px-5 py-2 hover:text-white hover:bg-white/10 transition-all">
                                    {{$cat->title}}
                                </a>
                            </li>
                            @endforeach
                        </ol>

                    </div>

                </div>


                <!-- ویژگی ها -->
                <div class="items-center flex gap-1 cursor-pointer group relative py-2">

                    <a href="{{url('https://rosasilverbnb.ir/admin/list')}}" class="transition-colors duration-300 group-hover:text-[#242424]">
                        محصولات
                    </a>

                   
                    <i class="absolute bg-[#242424] transition-all duration-300 right-0 bottom-0 w-0 h-[1px] group-hover:w-full"></i>

                </div>

            </div>



            <!-- لوگوی دسکتاپ -->
            <div class="w-24 2xl:w-32 shrink-0 flex items-center justify-center">

                <img
                    src="{{asset('/storage/' . $setting['logo'])}}"
                    class="object-contain w-full max-h-12"
                    alt="لوگوی فروشگاه">

            </div>



            <!-- منوهای سمت چپ -->
            <div class="flex items-center gap-3 2xl:gap-6 text-[13px] 2xl:text-[14px] shrink-0">

                <!-- خرید -->
                <div class="flex gap-1 items-center cursor-pointer group relative py-2">

                    <a href="" class="transition-colors duration-300 group-hover:text-[#242424]">
                        خرید
                    </a>

                    <svg class="size-4 text-[#767676]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"/>
                    </svg>

                    <i class="absolute bg-[#242424] transition-all duration-300 right-0 bottom-0 w-0 h-[1px] group-hover:w-full"></i>

                </div>


                <!-- درباره ما -->
                <div class="flex gap-1 items-center cursor-pointer group relative py-2">

                    <a href="{{url('https://rosasilverbnb.ir//aboutUs/clientList')}}" class="transition-colors duration-300 group-hover:text-[#242424]">
                        درباره ما
                    </a>

                    

                    <i class="absolute bg-[#242424] transition-all duration-300 right-0 bottom-0 w-0 h-[1px] group-hover:w-full"></i>

                </div>


                <!-- وبلاگ -->
                <div class="flex gap-1 items-center cursor-pointer group relative py-2 max-md:hidden">

                    <a href="{{url('https://rosasilverbnb.ir//contactUs/create')}}" class="transition-colors duration-300 group-hover:text-[#242424]">
                        تماس باما
                    </a>

    

                    <i class="absolute bg-[#242424] transition-all duration-300 right-0 bottom-0 w-0 h-[1px] group-hover:w-full"></i>

                </div>

            </div>

        </div>



        <!-- جستجو و حساب کاربری دسکتاپ -->
        <div class="hidden xl:flex items-center gap-4 shrink-0">

            
            
            <!-- جستجو -->
            <div class="flex gap-2 items-center border-b border-gray-200 pb-2">

                <input
                    type="text"
                    name=""
                    id=""
                    placeholder="جستجو کنید"
                    class="text-end w-20 2xl:w-32 text-[13px] outline-none bg-transparent focus:w-36 transition-all duration-300">

                <button aria-label="جستجو">
                    <svg class="size-5 text-[#767676] hover:text-black transition-colors" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
                    </svg>
                </button>

            </div>
            <!-- حساب کاربری -->
            @if(Auth::check())
            <a href="{{route('user.profile')}}" aria-label="حساب کاربری" class="hover:text-black transition-colors">

                <svg class="size-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 0 0-16 0m8-10a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z"/>
                </svg>
            @else
                <a href = "{{route('login')}}" class = "text-gray-600">ورود/ثبت نام</a>
            </a>
            @endif

        </div>



        <!-- لوگوی موبایل -->
        <div class="xl:hidden absolute left-1/2 -translate-x-1/2 w-24 sm:w-32 flex items-center justify-center top-1/2 -translate-y-1/2">

            <img
                src="{{asset('/storage/' . $setting['logo'])}}"
                class="object-contain w-full max-h-11"
                alt="لوگوی فروشگاه">

        </div>



        <!-- جستجو و حساب کاربری موبایل -->
        <div class="xl:hidden absolute left-4 sm:left-6 flex flex-row items-center gap-3 sm:gap-4">

            <!-- جستجو -->
            <button aria-label="جستجو" class="text-[#767676] hover:text-black transition-colors">

                <svg class="size-6 sm:size-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
                </svg>

            </button>


            <!-- حساب کاربری -->
            <a href="" aria-label="حساب کاربری" class="text-[#767676] hover:text-black transition-colors">

                <svg class="size-6 sm:size-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 0 0-16 0m8-10a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z"/>
                </svg>

            </a>

        </div>

    </nav>


    <!-- فاصله هدر ثابت -->
    <div class="h-16"></div>



    <!-- منوی موبایل -->
    <div
        class="w-full h-dvh fixed bg-black/50 top-0 right-0 invisible opacity-0 transition-all duration-300 z-[100]"
        id="black_background">

        <!-- محتوای منو -->
        <div
            class="w-2/3 max-sm:w-[85%] h-full overflow-y-auto bg-[#F8F7F6] p-5 translate-x-full transition-all duration-300"
            id="menu_screen">


            <!-- لوگو و دکمه بستن -->
            <div class="flex justify-between items-center">

                <div>
                    <div class="w-25">
                        <img
                            src="{{asset('/storage/' . $setting['logo'])}}"
                            alt="لوگوی فروشگاه"
                            class="w-full object-contain">
                    </div>
                </div>


                <button
                    class="w-8 h-8"
                    onclick="hamberger_menu_items('close')"
                    aria-label="بستن منو">

                    <svg class="size-8 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 9-6 6m0-6 6 6m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>

                </button>

            </div>



            <!-- لینک های منو -->
            <div class="mt-8">

                <ul class="flex flex-col gap-7">


                    <!-- صفحه اصلی -->
                    <li class="flex items-center gap-2">

                        <svg class="size-8 text-black" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M11.293 3.293a1 1 0 0 1 1.414 0l6 6 2 2a1 1 0 0 1-1.414 1.414L19 12.414V19a2 2 0 0 1-2 2h-3a1 1 0 0 1-1-1v-3h-2v3a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2v-6.586l-.293.293a1 1 0 0 1-1.414-1.414l2-2 6-6Z" clip-rule="evenodd"/>
                        </svg>

                        <a href="" class="text-[18px] hover:text-[#E9B676] transition-colors">
                            صفحه اصلی
                        </a>

                    </li>



                    <!-- خدمات -->
                    <li class="flex items-center gap-2">

                        <svg class="size-8 text-black" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M12 2a7 7 0 0 0-7 7 3 3 0 0 0-3 3v2a3 3 0 0 0 3 3h1a1 1 0 0 0 1-1V9a5 5 0 1 1 10 0v7.083A2.919 2.919 0 0 1 14.083 19H14a2 2 0 0 0-2-2h-1a2 2 0 0 0-2 2v1a2 2 0 0 0 2 2h1a2 2 0 0 0 1.732-1h.351a4.917 4.917 0 0 0 4.83-4H19a3 3 0 0 0 3-3v-2a3 3 0 0 0-3-3 7 7 0 0 0-7-7Zm1.45 3.275a4 4 0 0 0-4.352.976 1 1 0 0 0 1.452 1.376 2.001 2.001 0 0 1 2.836-.067 1 1 0 1 0 1.386-1.442 4 4 0 0 0-1.321-.843Z" clip-rule="evenodd"/>
                        </svg>

                        <a href="" class="text-[18px] hover:text-[#E9B676] transition-colors">
                            خدمات
                        </a>

                    </li>



                    <!-- فروشگاه -->
                    <li class="flex items-center gap-2">

                        <svg class="size-8 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10V6a3 3 0 0 1 3-3v0a3 3 0 0 1 3 3v4m3-2 .917 11.923A1 1 0 0 1 17.92 21H6.08a1 1 0 0 1-.997-1.077L6 8h12Z"/>
                        </svg>

                        <a href="" class="text-[18px] hover:text-[#E9B676] transition-colors">
                            فروشگاه
                        </a>

                    </li>



                    <!-- درباره ما -->
                    <li class="flex items-center gap-2">

                        <svg class="size-8 text-black" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M12 6a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7Zm-1.5 8a4 4 0 0 0-4 4 2 2 0 0 0 2 2h7a2 2 0 0 0 2-2 4 4 0 0 0-4-4h-3Zm6.82-3.096a5.51 5.51 0 0 0-2.797-6.293 3.5 3.5 0 1 1 2.796 6.292ZM19.5 18h.5a2 2 0 0 0 2-2 4 4 0 0 0-4-4h-1.1a5.503 5.503 0 0 1-.471.762A5.998 5.998 0 0 1 19.5 18ZM4 7.5a3.5 3.5 0 0 1 5.477-2.889 5.5 5.5 0 0 0-2.796 6.293A3.501 3.501 0 0 1 4 7.5ZM7.1 12H6a4 4 0 0 0-4 4 2 2 0 0 0 2 2h.5a5.998 5.998 0 0 1 3.071-5.238A5.505 5.505 0 0 1 7.1 12Z" clip-rule="evenodd"/>
                        </svg>

                        <a href="" class="text-[18px] hover:text-[#E9B676] transition-colors">
                            درباره ما
                        </a>

                    </li>



                    <!-- تماس با ما -->
                    <li class="flex items-center gap-2">

                        <svg class="size-8 text-black" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M7.978 4a2.553 2.553 0 0 0-1.926.877C4.233 6.7 3.699 8.751 4.153 10.814c.44 1.995 1.778 3.893 3.456 5.572 1.68 1.679 3.577 3.018 5.57 3.459 2.062.456 4.115-.073 5.94-1.885a2.556 2.556 0 0 0 .001-3.861l-1.21-1.21a2.689 2.689 0 0 0-3.802 0l-.617.618a.806.806 0 0 1-1.14 0l-1.854-1.855a.807.807 0 0 1 0-1.14l.618-.62a2.692 2.692 0 0 0 0-3.803l-1.21-1.211A2.555 2.555 0 0 0 7.978 4Z"/>
                        </svg>

                        <a href="" class="text-[18px] hover:text-[#E9B676] transition-colors">
                            تماس با ما
                        </a>

                    </li>

                </ul>

            </div>



            <hr class="mt-7 w-8/12 mx-auto border-gray-300">



            <!-- بخش ثبت نام و شبکه های اجتماعی -->
            <div class="flex flex-col gap-3">


                <!-- ثبت نام -->
                <div class="flex items-center justify-center gap-4 mt-7 px-4 py-3 bg-[#E9B676] rounded-[20px] text-white hover:bg-[#dca765] transition-colors">

                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="size-4 fill-white">
                        <path d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z"/>
                    </svg>

                    <a href="">
                        ثبت نام
                    </a>

                </div>



                <!-- متن -->
                <div class="flex justify-center">

                    <p class="flex text-center font-medium text-[14px] w-[85%] leading-7">
                        با ما، ایده‌های دیجیتال خود را به واقعیت تبدیل کنید.
                    </p>

                </div>



                <!-- شبکه های اجتماعی -->
                <div class="w-full h-12 flex justify-center items-center gap-7 mt-2">


                    <!-- یوتیوب -->
                    <div class="w-6 h-6">

                        <a href="">
                            <svg class="size-7 fill-black" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M21.7 8.037a4.26 4.26 0 0 0-.789-1.964 2.84 2.84 0 0 0-1.984-.839c-2.767-.2-6.926-.2-6.926-.2s-4.157 0-6.928.2a2.836 2.836 0 0 0-1.983.839 4.225 4.225 0 0 0-.79 1.965 30.146 30.146 0 0 0-.2 3.206v1.5a30.12 30.12 0 0 0 .2 3.206c.094.712.364 1.39.784 1.972.604.536 1.38.837 2.187.848 1.583.151 6.731.2 6.731.2s4.161 0 6.928-.2a2.844 2.844 0 0 0 1.985-.84 4.27 4.27 0 0 0 .787-1.965 30.12 30.12 0 0 0 .2-3.206v-1.516a30.672 30.672 0 0 0-.202-3.206Zm-11.692 6.554v-5.62l5.4 2.819-5.4 2.801Z" clip-rule="evenodd"/>
                            </svg>
                        </a>

                    </div>



                    <!-- تلگرام -->
                    <div class="w-6 h-6">

                        <a href="">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512" class="size-7 fill-black">
                                <path d="M248,8C111.033,8,0,119.033,0,256S111.033,504,248,504,496,392.967,496,256,384.967,8,248,8ZM362.952,176.66c-3.732,39.215-19.881,134.378-28.1,178.3-3.476,18.584-10.322,24.816-16.948,25.425-14.4,1.326-25.338-9.517-39.287-18.661-21.827-14.308-34.158-23.215-55.346-37.177-24.485-16.135-8.612-25,5.342-39.5 3.652-3.793 67.107-61.51 68.335-66.746.153-.655.3-3.1-1.154-4.384s-3.59-.849-5.135-.5q-3.283.746-104.608,69.142-14.845 10.194-26.894 9.934c-8.855-.191-25.888-5.006-38.551-9.123-15.531-5.048-27.875-7.717-26.8-16.291q.84-6.7 18.45-13.7 108.446-47.248 144.628-62.3c68.872-28.647 83.183-33.623 92.511-33.789 2.052-.034 6.639.474 9.61 2.885a10.452 10.452 0 0 1 3.53 6.716A43.765 43.765 0 0 1 362.952 176.66Z"/>
                            </svg>
                        </a>

                    </div>



                    <!-- اینستاگرام -->
                    <div class="w-6 h-6">

                        <a href="">
                            <svg class="size-7 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <path fill="currentColor" fill-rule="evenodd" d="M3 8a5 5 0 0 1 5-5h8a5 5 0 0 1 5 5v8a5 5 0 0 1-5 5H8a5 5 0 0 1-5-5V8Zm5-3a3 3 0 0 0-3 3v8a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3H8Zm7.597 2.214a1 1 0 0 1 1-1h.01a1 1 0 1 1 0 2h-.01a1 1 0 0 1-1-1ZM12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6Zm-5 3a5 5 0 1 1 10 0 5 5 0 0 1-10 0Z" clip-rule="evenodd"/>
                            </svg>
                        </a>

                    </div>

                </div>

            </div>

        </div>



        <!-- فضای کلیک برای بستن منو -->
        <div
            class="h-dvh fixed bg-black/50 top-0 left-0 w-1/3"
            onclick="hamberger_menu_items('close')">
        </div>

    </div>

</header>