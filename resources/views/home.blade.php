<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="{{asset('/js/tailwind.js')}}" ></script>
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('/css/style.css')}}">
    <style>
        html{
            scroll-behavior: smooth;
            overflow-x: hidden;
        }
        *, *::before, *::after{
            box-sizing: border-box;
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
</head>
<body class="font-['DoranFaNum']">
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
   ```html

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
        <div class="hidden xl:flex items-center gap-2 cursor-pointer shrink-0">

            <a href="" class="text-[13px] 2xl:text-[14px] text-nowrap hover:text-black transition-colors">
                سبد خرید
            </a>

            <svg class="size-5 text-[#767676]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 4h1.5L9 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8.5-3h9.25L19 7H7.312"/>
            </svg>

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

                            <li class="w-full">
                                <a href="" class="block text-gray-300 px-5 py-2 hover:text-white hover:bg-white/10 transition-all">
                                    نقره
                                </a>
                            </li>

                            <li class="w-full">
                                <a href="" class="block text-gray-300 px-5 py-2 hover:text-white hover:bg-white/10 transition-all">
                                    ساعت مچی
                                </a>
                            </li>

                            <li class="w-full">
                                <a href="" class="block text-gray-300 px-5 py-2 hover:text-white hover:bg-white/10 transition-all">
                                    گردنبند
                                </a>
                            </li>

                            <li class="w-full">
                                <a href="" class="block text-gray-300 px-5 py-2 hover:text-white hover:bg-white/10 transition-all">
                                    بنگل
                                </a>
                            </li>

                            <li class="w-full">
                                <a href="" class="block text-gray-300 px-5 py-2 hover:text-white hover:bg-white/10 transition-all">
                                    پک ها
                                </a>
                            </li>

                        </ol>

                    </div>

                </div>


                <!-- ویژگی ها -->
                <div class="items-center flex gap-1 cursor-pointer group relative py-2">

                    <a href="" class="transition-colors duration-300 group-hover:text-[#242424]">
                        ویژگی‌ها
                    </a>

                    <svg class="size-4 text-[#767676]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"/>
                    </svg>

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

                    <a href="" class="transition-colors duration-300 group-hover:text-[#242424]">
                        درباره ما
                    </a>

                    <svg class="size-4 text-[#767676]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"/>
                    </svg>

                    <i class="absolute bg-[#242424] transition-all duration-300 right-0 bottom-0 w-0 h-[1px] group-hover:w-full"></i>

                </div>


                <!-- وبلاگ -->
                <div class="flex gap-1 items-center cursor-pointer group relative py-2 max-md:hidden">

                    <a href="" class="transition-colors duration-300 group-hover:text-[#242424]">
                        وبلاگ
                    </a>

                    <svg class="size-4 text-[#767676]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"/>
                    </svg>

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
        <div class="xl:hidden absolute left-1/2 -translate-x-1/2 w-24 sm:w-32 flex items-center justify-center">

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


    <main class="w-full relative z-10 pt-20 md:pt-24">
        <section class="hero relative mb-20">
            <div class="absolute inset-0 bg-black/25"></div>
            <div class="relative z-10 h-full flex flex-col justify-center items-center text-center text-white px-5">
                <!-- <p class="tracking-[7px] text-sm mb-6">به همراه ما بدرخشید</p> -->
                <h1 class="text-4xl md:text-7xl font-bold tracking-wider mb-6 px-2 py-1">{{$setting['heroTitle']}}</h1>
                <p class="text-sm md:text-lg mb-9 bg-white/20 px-2 py-1">{{$setting['heroSubtitle']}}</p>
                <a href="{{$setting['heroPrimaryButtonLink']}}" class="border border-white px-10 py-4 text-xs tracking-[3px] hover:bg-white hover:text-black transition">{{$setting['heroSecondaryButton']}}</a>
            </div>
        </section>
        <div class="">
            <div class="text-center w-full flex justify-center items-center gap-5">
                <div class="w-30 border border-sm h-0 border-[#242424] max-sm:w-15"></div>
                    <h3 class="text-[26px] max-sm:text-[22px] font-bold font-['IRANSansXFaNum']">{{$setting['categoryTitle']}}</h3>
                <div class="w-30 border border-sm h-0 border-[#242424] max-sm:w-15"></div>
            </div>
            <div class="category-grid grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-x-4 gap-y-8 mb-10 w-full my-5 mt-15 px-5">
                <a class="w-full min-w-0 flex flex-col items-center gap-2 rounded-sm cursor-pointer group">
                    <div class="w-full bg-[#F8F7F6]">
                        <img class = "w-full h-60" src="{{asset('/storage/category/butterfly.png')}}" class="object-cover w-full bg-[#F8F7F6] transition-all duration-300 group-hover:scale-110 ease-in-out" alt="">
                    </div>
                    <div>
                        <h3 class="text-[18px] p-5">گردنبند</h3>
                    </div>
                </a>
                <a class="w-full min-w-0 flex flex-col items-center gap-2 rounded-sm cursor-pointer group">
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
                </a>
            </div>
        </div>
        <section id="about" class="py-24 px-6 md:px-20 text-center">
            <p class="text-xs tracking-[5px] text-gray-500 mb-7">فلسفه ما</p>
            <h2 class="text-3xl md:text-5xl font-semibold text-zinc-700 mb-8">{{$setting['title_product_grid']}}</h2>
            <p class="max-w-3xl mx-auto text-gray-500 leading-8 text-sm md:text-base">
             {{$setting['subtitle_product_grid']}}
            </p>
            <a href="#" class="inline-block mt-9 border-b border-black pb-2 text-xs tracking-widest">ABOUT CITIZEN</a>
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
                <h2 class="text-4xl md:text-6xl font-semibold text-zinc-700 mb-7">{{$setting['title_banner']}}</h2>
                <p class="max-w-xl mx-auto text-sm leading-7 mb-9">{{$setting['sub_title_banner']}}</p>
                <a href="{{$setting['link_button_banner']}}" class="border border-white px-10 py-4 text-xs tracking-widest hover:bg-white hover:text-black transition">{{$setting['button_banner']}}</a>
            </div>
        </section>

      <section id="products" class="w-full py-12 lg:py-16">

            <div class="w-11/12 mx-auto">

                {{-- Title --}}
                <div class="text-center mb-9">
                    <div class="flex items-center justify-center gap-5">
                        <span class="w-14 md:w-24 h-px bg-[#B5A58C]"></span>

                        <h2 class="text-2xl md:text-3xl font-black">
                            محصولات محبوب
                        </h2>

                        <span class="w-14 md:w-24 h-px bg-[#B5A58C]"></span>
                    </div>

                    <p class="text-sm mt-3 text-[#625747]">
                        انتخابی برتر از میان محصولات
                    </p>
                </div>

                {{-- Products Grid --}}
                <div
                    class="flex gap-4 overflow-x-auto pb-4 snap-x snap-mandatory
                    overflow-y-auto
                    [&::-webkit-scrollbar]:h-1.5
                    [&::-webkit-scrollbar-thumb]:bg-[#07563D]
                    [&::-webkit-scrollbar-thumb]:rounded-full
                    md:grid md:grid-cols-3 md:gap-4 md:overflow-visible md:pb-0
                    lg:grid-cols-5 lg:gap-5">

                    @foreach ($products as $product)
                        @php
                            $defaultValueIds = $product->default_value_ids ?? [];

                            $defaultFeatureValueId = !empty($defaultValueIds) ? end($defaultValueIds) : null;

                            // قیمت‌ها و موجودی (برای محصول ساده: خود محصول)
                            $displayPrimaryPrice = $product->primary_price;
                            $displaySpecialPrice = $product->secondary_price;
                            $displayCount = $product->count;

                            // محصول متغیر: قیمت و موجودی از خود ترکیب پیش‌فرض خوانده می‌شود
                            $featureTree = json_decode(json_encode($product->product_features ?? []), true) ?: [];
                            $defaultLeaf = null;
                            $defaultSelectedFeatures = [];

                            // مسیر کامل ویژگی‌های ترکیب پیش‌فرض را دقیقاً با ساختار سینگل می‌سازیم.
                            // cart.js این آرایه را از data-selected-features می‌خواند.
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

                            // محصول متغیر بدون ترکیب پیش‌فرض: قیمتش مشخص نیست و مستقیم قابل خرید نیست
                            $needsSelection = !empty($featureTree) && !$defaultLeaf;

                            // قیمت نهایی قابل پرداخت
                            $displayFinalPrice = ((float) $displaySpecialPrice > 0) ? $displaySpecialPrice : $displayPrimaryPrice;
                        @endphp

                        <div class="products group flex flex-col h-full min-w-0
                            w-[65%] shrink-0 snap-start
                            md:w-auto md:shrink
                            bg-[#FFFCF6] rounded-[22px] border border-[#E9DFCF]
                            p-3 shadow-sm hover:shadow-xl hover:-translate-y-1
                            transition duration-300"
                            data-product-id="{{ $product->id }}">

                            {{-- Product Image + Favorite --}}
                            <div class="relative">
                                <a href="{{ route('product.show', $product->id) }}">
                                    <div class="overflow-hidden rounded-[15px] bg-[#F1EDE5]">
                                        <img src="{{ asset('storage/' . ($product->image ?? 'default.png')) }}" alt="{{ $product->title }}"
                                            loading="lazy"
                                            class="w-full aspect-square object-cover group-hover:scale-105 transition duration-500">
                                    </div>
                                </a>

                                    @php
                                        $isFavorite = in_array(
                                            (int) $product->id,
                                            array_map('intval', $favoriteProductIds ?? []),
                                            true
                                        );
                                    @endphp

                                    <button type="button"
                                        class="favorite-btn absolute top-2 left-2 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-white/95 text-gray-500 shadow-md transition-all duration-200 hover:scale-110 disabled:cursor-wait disabled:opacity-60"
                                        data-product-id="{{ $product->id }}"
                                        data-add-url="{{ route('favoriteProduct.add', $product->id) }}"
                                        data-remove-url="{{ route('favoriteProduct.remove', $product->id) }}"
                                        data-favorited="{{ $isFavorite ? '1' : '0' }}"
                                        aria-label="{{ $isFavorite ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول' }}"
                                        aria-pressed="{{ $isFavorite ? 'true' : 'false' }}">

                                        <svg class="favorite-icon h-5 w-5 transition-colors duration-200 {{ $isFavorite ? 'text-red-500' : 'text-gray-500' }}"
                                            viewBox="0 0 24 24" fill="{{ $isFavorite ? 'currentColor' : 'none' }}"
                                            stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                                        </svg>
                                    </button>
                            </div>

                            {{-- Product Title --}}
                            <a href="{{ route('product.show', $product->id) }}">
                                <h3 class="font-bold text-sm mt-4 text-center line-clamp-1 text-[#1E3F34]">
                                    {{ $product->title }}
                                </h3>
                                <h4 class="mt-2 text-center text-xs leading-6 text-[#777267] line-clamp-2 min-h-[48px]">
                                    {{ $product->summary }}
                                </h4>
                            </a>

                            {{-- Price --}}
                            {{-- Price --}}
                            <div class="flex flex-wrap justify-center items-center gap-2 mt-4 min-h-8">

                                @if ($displaySpecialPrice && $displaySpecialPrice > 0)
                                    <span class="font-black text-[#14563C] text-sm">
                                        {{ number_format($displaySpecialPrice) }}
                                        <span class="text-xs">تومان</span>
                                    </span>

                                    <del class="text-xs text-gray-400">
                                        {{ number_format($displayPrimaryPrice) }}
                                    </del>
                                @else
                                    <span class="font-black text-[#14563C] text-sm">
                                        {{ number_format($displayPrimaryPrice) }}
                                        <span class="text-xs">تومان</span>
                                    </span>
                                @endif

                            </div>

                            {{-- Add To Cart --}}
                            <div class="addToCartBtns mt-auto h-11 shrink-0" data-product-id="{{ $product->id }}"
                                data-count="{{ $displayCount }}" data-value-ids='@json($defaultValueIds)'
                                data-feature-value-id="{{ $defaultFeatureValueId }}"
                                data-selected-features='@json($defaultSelectedFeatures)'
                                data-original-price="{{ $displayPrimaryPrice }}"
                                data-special-price="{{ $displaySpecialPrice }}">

                                @if (!$needsSelection && $displayCount > 0 && (float) $displayFinalPrice > 0)
                                    <button type="button" onclick="addToCart(this)"
                                        class="w-full h-full flex items-center justify-center gap-2 bg-[#07563D] hover:bg-[#0B3F2F] text-white text-xs rounded-xl transition cursor-pointer">

                                        <span class="font-bold">افزودن به سبد خرید</span>

                                        {{-- <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.7"
                                            viewBox="0 0 24 24">

                                            <path d="M3 3h2l2.5 12.5a2 2 0 002 1.5h8.8a2 2 0 002-1.6L22 8H6" />

                                        </svg> --}}

                                    </button>
                                @elseif ($needsSelection && $displayCount > 0)
                                    {{-- محصول متغیر بدون ترکیب پیش‌فرض: اول باید ویژگی انتخاب شود --}}
                                    <a href="{{ route('product.show', $product->id) }}"
                                        class="flex w-full h-full items-center justify-center rounded-xl bg-gray-100 text-xs font-bold text-gray-600">
                                        انتخاب ویژگی
                                    </a>
                                @elseif ($displayCount > 0)
                                    {{-- قیمت صفر یا ثبت‌نشده: افزودن به سبد ممنوع --}}
                                    <button type="button"
                                        class="flex w-full h-full items-center justify-center rounded-xl bg-gray-100 text-xs font-bold text-gray-500 cursor-not-allowed"
                                        disabled>

                                        جهت استعلام قیمت

                                    </button>
                                @else
                                    <button type="button"
                                        class="flex w-full h-full items-center justify-center rounded-full bg-red-50 text-xs font-bold text-red-600 cursor-not-allowed"
                                        disabled>

                                        عدم موجودی

                                    </button>
                                @endif

                            </div>

                        </div>
                    @endforeach

                </div>

            </div>

        </section>
        <section id="news" class="bg-[#f5f5f5] py-24 px-6 text-center">
            <p class="text-xs tracking-[5px] text-gray-500 mb-5">اخرین اپدیت</p><h2 class="text-4xl font-semibold text-zinc-700 mb-10">{{$setting['titlenews']}}</h2>
            <a href="{{$setting['newsbuttonlink']}}" class="border-b border-black pb-2 text-xs tracking-widest">{{$setting['newsbutton']}} →</a>
        </section>
    </main>
    <footer class="font-['IRANSansXFaNum'] mt-30">
        <div class="service-items bg-zinc-700 font-['IRANSansXFaNum'] flex flex-wrap gap-6 justify-evenly max-md:flex-col py-3 px-4">
            <div class="flex items-center gap-5 py-6 max-md:py-0 max-md:gap-2">
                <div><img src="{{asset('/storage/' . $setting['serviceImage1'])}}"  alt=""></div>
                <div class="text-white">
                    <h4 class="text-[16px] font-bold max-lg:text-[14px]">{{$setting['serviceTitle1']}}</h4>
                    <span class="text-white/70 text-[14px] max-lg:hidden">{{$setting['serviceSubTitle1']}}</span>
                </div>
            </div>
            <div class="flex items-center gap-5 py-6 max-md:py-0 max-md:gap-2">
                <div><img src="{{asset('/storage/' . $setting['serviceImage2'])}}" alt=""></div>
                <div class="text-white">
                    <h4 class="text-[16px] font-bold max-lg:text-[14px]">{{$setting['serviceTitle2']}}</h4>
                    <span class="text-white/70 text-[14px] max-lg:hidden">{{$setting['serviceSubTitle2']}}</span>
                </div>
            </div>
            <div class="flex items-center gap-5 py-6 max-md:py-0 max-md:gap-2">
                <div><img src="{{asset('/storage/' . $setting['serviceImage3'])}}"  alt=""></div>
                <div class="text-white">
                    <h4 class="text-[16px] font-bold max-lg:text-[14px]">{{$setting['serviceTitle3']}}</h4>
                    <span class="text-white/70 text-[14px] max-lg:hidden">{{$setting['serviceSubTitle3']}}</span>
                </div>
            </div>
            <div class="flex items-center gap-5 py-6 max-md:py-0 max-md:gap-2">
                <div><img src="{{asset('/storage/' . $setting['serviceImage4'])}}"  alt=""></div>
                <div class="text-white">
                    <h4 class="text-[16px] font-bold max-lg:text-[14px]">{{$setting['serviceTitle4']}}</h4>
                    <span class="text-white/70 text-[14px] max-lg:hidden">{{$setting['serviceSubTitle4']}}</span>
                </div>
            </div>
            <div class="flex items-center gap-5 py-6 max-md:py-0 max-md:gap-2">
                <div><img src="{{asset('/storage/' . $setting['serviceImage5'])}}" alt=""></div>
                <div class="text-white">
                    <h4 class="text-[16px] font-bold max-lg:text-[14px]">{{$setting['serviceTitle5']}}</h4>
                    <span class="text-white/70 text-[14px] max-lg:hidden">{{$setting['serviceSubTitle5']}}</span>
                </div>
            </div>
        </div>
        <div class="flex w-full py-5 gap-3 bg-[#F8F7F6] max-lg:flex-col">
            <div class="w-[70%] min-w-0 flex flex-col gap-3 px-3 max-lg:w-full">
                <div>
                    <h4 class="text-[18px] font-bold">{{$setting['footerBrandName']}}</h4>
                </div>
                <div>
                    <p class="text-[14.5px] text-gray-500">{{$setting['footerBrandDescription']}}</p>
                </div>
                <div class="flex items-center justify-center">
                    <div class="w-26">
                        <img src="{{asset('/img/enamad-logo.webp')}}" alt="">
                    </div>
                    <div class="w-26">
                        <img src="{{asset('/img/samandehi-logo.png')}}" alt="">
                    </div>
                    <div class="w-26">
                        <img src="{{asset('/img/لوگو-اتحادیه-کشوری-کسب-و-کارهای-مجازی-2048.webp')}}" class="w-full" alt="">
                    </div>
                </div>
            </div>
            <div class="w-[30%] flex justify-between gap-6 pl-20 max-lg:w-full max-lg:flex-wrap max-lg:pl-5 px-5">
                    @if($setting['footerServicesTitle'])

                <div class="flex flex-col gap-3">
                    <span class="text-[16px] font-bold items-center">{{$setting['footerServicesTitle']}}</span>
                    <ul class="flex flex-col gap-3 text-[14px] text-gray-500">
                        @foreach($setting['footerServices'] as $servies)
                          <li><a href="{{$servies->url}}">{{$servies->title}}</a></li>
                        @endforeach
                    </ul>
                </div>
                @endif
                @if($setting['footerCategoriesTitle'])

                <div class="flex flex-col gap-3">
                    <span class="text-[16px] font-bold items-center">{{$setting['footerCategoriesTitle']}}</span>
                    <ul class="flex flex-col gap-3 text-[14px] text-gray-500">
                        @foreach($setting['footerCategories'] as $value)
                          <li><a href="{{$value->url}}">{{$value->title}}</a></li>
                        @endforeach
                    </ul>
                </div>
                @endif
              
                <div class="flex flex-col gap-5">
                    <span class="text-[16px] font-bold items-center">{{$setting['footerAboutTitle']}}</span>
                    <ul class="flex flex-col gap-3 text-[14px] text-gray-500">
                        <li><a href="">{{$setting['footerPhone']}}</a></li>
                        <li><a href="">{{$setting['footerEmail']}}</a></li>
                        <li><a href="">{{$setting['footerAddress']}}</a></li>
                    </ul>
                    <div class="flex flex-col gap-2 items-start">
                        <span class="font-bold">شبکه‌های اجتماعی</span>
                        <span class="flex gap-3">
                            @if($setting['footerInstagram'])
                            <a href = "{{$setting['footerInstagram']}}">
                                <svg class="size-7 text-gray-700" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path fill="currentColor" fill-rule="evenodd" d="M3 8a5 5 0 0 1 5-5h8a5 5 0 0 1 5 5v8a5 5 0 0 1-5 5H8a5 5 0 0 1-5-5V8Zm5-3a3 3 0 0 0-3 3v8a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3H8Zm7.597 2.214a1 1 0 0 1 1-1h.01a1 1 0 1 1 0 2h-.01a1 1 0 0 1-1-1ZM12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6Zm-5 3a5 5 0 1 1 10 0 5 5 0 0 1-10 0Z" clip-rule="evenodd"/>
                                </svg>
                            </a>
                            @endif
                            @if($setting['footerTelegram'])
                            <a href = "{{$setting['footerTelegram']}}">
                                <svg class="size-7 text-gray-700" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512"><!--! Font Awesome Pro 6.5.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. --><path d="M248,8C111.033,8,0,119.033,0,256S111.033,504,248,504,496,392.967,496,256,384.967,8,248,8ZM362.952,176.66c-3.732,39.215-19.881,134.378-28.1,178.3-3.476,18.584-10.322,24.816-16.948,25.425-14.4,1.326-25.338-9.517-39.287-18.661-21.827-14.308-34.158-23.215-55.346-37.177-24.485-16.135-8.612-25,5.342-39.5,3.652-3.793,67.107-61.51,68.335-66.746.153-.655.3-3.1-1.154-4.384s-3.59-.849-5.135-.5q-3.283.746-104.608,69.142-14.845,10.194-26.894,9.934c-8.855-.191-25.888-5.006-38.551-9.123-15.531-5.048-27.875-7.717-26.8-16.291q.84-6.7,18.45-13.7,108.446-47.248,144.628-62.3c68.872-28.647,83.183-33.623,92.511-33.789,2.052-.034,6.639.474,9.61,2.885a10.452,10.452,0,0,1,3.53,6.716A43.765,43.765,0,0,1,362.952,176.66Z"/></svg>
                            </a>
                            @endif
                            @if($setting['footerRubika'])
                            <a href = "{{$setting['footerRubika']}}">
                              <img class = "w-8" src="{{asset('/img/minimal-gray@2x.png')}}" alt="">
                            </a>
                            @endif
                            @if($setting['footerBale'])
                            <a href = "{{$setting['footerBale']}}">
                                <svg  class="size-7 text-gray-700" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 999.63">
                                    <g id="File">
                                    <path d="M1009.65,466.44c-1.3-21.39-5-42.79-9.7-63.78C987.56,346,964.66,291.8,933.47,242.91,863.09,132.24,747.53,51,619,24a411.57,411.57,0,0,0-57.28-9.1,443.14,443.14,0,0,0-76.38-1.7,388.45,388.45,0,0,0-61.88,7.2c-18.7,2.6-36.89,7.8-55,12.69-16.9,5.3-33.69,11.3-50.09,18.2a469.62,469.62,0,0,0-45.78,22.09,437.61,437.61,0,0,0-42.69,26.29,100.06,100.06,0,0,1-10.6,6.8c-34.19-26-68.78-51.38-104.77-74.77-9.89-6.1-19.49-13-30.59-16.7-18.19-6.4-39.48-1.5-53.78,11.5C16.55,38.57,10.66,57.37,12.26,75.26c.1,23.79-.1,47.69.2,71.48-.3,24-.1,48.18-.2,72.18s-.1,48,.1,72q-.3,42,0,83.87-.3,40.78.1,81.57c.2,34-1.6,68.18,2.19,102.07,2.7,34.89,9.9,69.48,20.3,102.77,47.38,154.85,175.24,283,330.8,328.3l.1.6c32.39,9.6,65.68,16.7,99.27,19.29,37.28,3.6,75.07,3.5,112.16-2.19,19.9-1.5,39.39-6.4,58.88-10.7A566.24,566.24,0,0,0,702,974.59c20.1-8.6,40-17.9,58.89-29.1a455,455,0,0,0,48.38-31.59,496.83,496.83,0,0,0,51.28-43.48,486.75,486.75,0,0,0,35.19-38A500,500,0,0,0,926.27,792c8.6-12.79,16.6-26.09,24.3-39.49,7.89-15.19,15.49-30.39,22.29-46.08,7.4-18.8,14.7-37.69,19.89-57.18,4.4-16,9.2-32,10.8-48.49,4.2-17.39,6.1-35.69,6.8-53.48A412.52,412.52,0,0,0,1009.65,466.44ZM826.51,400.86c-6.1,16.2-16.8,30.09-29.5,41.69-11.09,11-22.09,22.09-33.19,33.19-11.79,11.79-23.59,23.49-35.28,35.39-11.3,11.19-22.6,22.39-33.89,33.79-12.3,12.29-24.7,24.59-36.89,36.89-14,14.09-28.09,28-42.09,42.08-13.2,13.3-26.49,26.49-39.79,39.79s-26.79,26.69-40.09,40.09c-12.29,11.79-23.49,24.89-37.38,35a105.49,105.49,0,0,1-57.89,16c-23.59-1.5-46.68-10.79-63.68-27.39q-78.42-78.42-156.95-157c-12.79-12.7-21.39-29.09-26-46.39-4.8-23.89-2-49.48,10.3-70.77,9.39-16.5,23.79-29.6,40.18-39a107.88,107.88,0,0,1,57.89-9.7c21.39,3.2,41.88,13,56.88,28.79,28.39,28.39,56.68,56.88,85.27,85.18,8.6-8.2,16.9-16.8,25.1-25.3,12-11.49,23.79-23.29,35.28-35.39,11.4-10.59,22.3-21.79,33.09-33.09,7.7-6.89,14.7-14.49,22.1-21.79,12-11.7,23.69-23.59,35.39-35.49,11.29-10.79,22.19-22,33.09-33,11.79-11.49,23.29-23.29,35-34.89a106.64,106.64,0,0,1,42.18-26.39A107.77,107.77,0,0,1,768,274.5c25.7,9.8,46.29,30,57.59,54.88C833.9,352.28,834.9,377.87,826.51,400.86Z" transform="translate(-12 -12.19)"/>
                                    </g>
                                </svg>
                            </a>
                            @endif
                            @if($setting['footerEitaa'])
                            <a href = "{{$setting['footerEitaa']}}">
                                <svg class="size-7 text-gray-700"  xmlns="http://www.w3.org/2000/svg" viewBox="0 0 3584.55 3673.6">
                                    <g id="Isolation_Mode" data-name="Isolation Mode">
                                    <path d="M1071.43,2.75H2607.66C3171,2.75,3631.82,462.91,3631.82,1026.2v493.93c-505,227-1014.43,1348.12-1756.93,1104.51-61.16,43.46-202.11,222.55-212,358.43-257.11-34.24-553.52-328.88-517.95-646.62C717,2026.91,1070.39,1455.5,1409.74,1225.51c727.32-492.94,1737.05-69,1175.39,283.45-341.52,214.31-1071.84,355.88-995.91-170.24-200.34,57.78-328.58,431.34-87.37,626-223.45,219.53-180.49,623.07,58.36,755.57,241.56-625.87,1082.31-544.08,1422-1291.2,255.57-562-123.34-1202.37-880.91-1104C1529.56,399.34,993.64,881.63,725.62,1453.64,453.68,2034,494.15,2811.15,1052.55,3202.82c657.15,460.92,1356.78,34.13,1780.52-523.68,249.77-328.78,468-693,798.75-903.37v875.72c0,563.28-460.88,1024.86-1024.16,1024.86H1071.43c-563.29,0-1024.16-460.87-1024.16-1024.16V1026.9C47.27,463.61,508.14,2.74,1071.43,2.74Z" transform="translate(-47.27 -2.74)" fill-rule="evenodd"/>
                                    </g>
                                </svg>
                            </a>
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <hr class="text-gray-300">
        <div class="flex justify-center items-center py-5 bg-[#F8F7F6] text-gray-500 max-lg:text-[14px]">
            <span>{{$setting['footerDesignerText']}}{{$setting['footerDesignerPhone']}}</span>
        </div>
    </footer>
    <script>
        let nav_category=document.getElementById("nav_category")
        function mouseover(god){
            if(god=="hover"){
            nav_category.classList.remove("invisible",)
            nav_category.classList.add("opacity-[100%]","transition-all","duration-500","ease-in-out","translate-y-5")
        }
        }
        function mouseout(god){
            if(god=="hover"){
            nav_category.classList.add("invisible")
            nav_category.classList.remove("opacity-[100%]","transition-all","duration-600","ease-in-out","translate-y-5")
        }
        }
        let black_background= document.getElementById("black_background")
    let menu_screen=document.getElementById("menu_screen")

    function hamberger_menu_items(tab){
        if(tab == 'click'){
            black_background.classList.remove("invisible", 'opacity-0')
            menu_screen.classList.remove("translate-x-full")
        }
        if(tab == 'close'){
           black_background.classList.add("invisible", 'opacity-0')
            menu_screen.classList.add("translate-x-full")
        }
    }
    </script>
</body>
</html>