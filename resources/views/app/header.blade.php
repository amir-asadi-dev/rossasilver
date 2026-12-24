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

    <div class="w-100 h-0 fixed overflow-hidden overflow-y-auto flex flex-col transition-all duration-300 bg-white rounded-[18px] z-60 top-20 left-15 p-0 max-sm:top-17 max-sm:w-80 max-sm:translate-x-1/2 max-sm:right-1/2 gap-5" id = "seraching">
        <span>جستوجو...</span>
             <div class="w-full h-[45px] items-center rounded-[10px] flex  transition_fast border-1 border-gray-300 bg-gray-300 gap-3 pr-3"id="search">
                <svg onclick = "search_product()" class = "size-4 fill-white cursor-pointer" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M368 208A160 160 0 1 0 48 208a160 160 0 1 0 320 0zM337.1 371.1C301.7 399.2 256.8 416 208 416C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208c0 48.8-16.8 93.7-44.9 129.1L505 471c9.4 9.4 9.4 24.6 0 33.9s-24.6 9.4-33.9 0L337.1 371.1z"/></svg>
                <form action="{{route('search.page')}}" method="POST" class="flex gap-2 w-full mx-auto h-full  rounded-lg text-black">
                    @csrf
                    <input type="text" name="title" class="w-full h-full outline-none text-(--title) text-[13px] " placeholder="کالای خود را جستوجو کن">
                    <button class="cursor-pointer w-[13%] md:w-10 h-full  flex justify-center items-center ">
                    </button>
                </form>
            </div>
        </div>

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
    <div class="w-full h-dvh top-0 fixed z-50 bg-black/50 invisible opacity-0 transition-all duration-300  " onclick = "search_product()" id = "document_black_two"></div>
    

<header class="relative z-20">

    <!-- هدر اصلی -->
    <nav class="fixed top-0 right-0 z-20 w-full h-16 bg-white shadow-sm px-4 sm:px-6 xl:px-8 flex items-center justify-between gap-3 text-[#767676] font-['IRANSansXFaNum']">

        <!-- دکمه منوی موبایل -->
        <button
            class="lg:hidden shrink-0 relative z-10"
            onclick="hamberger_menu_items('click')"
            aria-label="باز کردن منو">

            <svg class="size-8 sm:size-9 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M5 7h14M5 12h14M5 17h14"/>
            </svg>

        </button>


        <!-- سبد خرید دسکتاپ -->
        <div class="relative hidden lg:block @if(!Route::is('checkout')) max-lg:!block max-lg:absolute @if(Auth::check()) max-lg:left-[80px] @else max-lg:left-[125px] @endif  max-lg:top-[18px] @endif lg:left-0">
            <button type="button" class="relative block cursor-pointer" id="orderBasket" aria-label="سبد خرید">
                <svg class="h-6 w-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 4h1.5L9 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8.5-3h9.25L19 7H7.312"/>
                </svg>
                <span class="absolute -right-2 -top-2 flex size-4 items-center justify-center rounded-full bg-rose-400 text-[9px] text-white"></span>
            </button>
            <div class="invisible absolute lg:right-0 max-lg:-left-18 max-lg:top-11 top-full z-[60] w-80 opacity-0 transition-all duration-300 hover:visible hover:opacity-100">
                <div class=" rounded-xl border border-gray-200 bg-white pb-1.5 pl-0.5 pr-3 pt-3 shadow-lg ">
                    <div class="parentHeaderCarts flex max-h-[300px] w-full flex-col gap-2 overflow-y-auto pl-3" style="scrollbar-width: thin;"></div>
                    <div class="mt-1.5 hidden w-full text-end" id="cartLink">
                        <a href="{{ route('cart.list') }}" class="pl-2.5 text-sm font-bold text-blue-500">مشاهده سبد خرید</a>
                    </div>
                </div>
            </div>
        </div>


        <!-- منوهای دسکتاپ -->
        <div class="hidden lg:flex flex-1 items-center justify-center gap-5 2xl:gap-10 min-w-0">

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
                                <a href="{{route('category.relatedProducts' , ['category' => $cat->id])}}" class="block text-gray-300 px-5 py-2 hover:text-white hover:bg-white/10 transition-all">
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
               


                <!-- درباره ما -->
                <div class="flex gap-1 items-center cursor-pointer group relative py-2">

                    <a href="{{route('aboutUs.clientList')}}" class="transition-colors duration-300 group-hover:text-[#242424]">
                        درباره ما
                    </a>

                    

                    <i class="absolute bg-[#242424] transition-all duration-300 right-0 bottom-0 w-0 h-[1px] group-hover:w-full"></i>

                </div>


                <!-- وبلاگ -->
                <div class="flex gap-1 items-center cursor-pointer group relative py-2 max-md:hidden">

                    <a href="{{route('contactUs.create')}}" class="transition-colors duration-300 group-hover:text-[#242424]">
                        تماس باما
                    </a>

    

                    <i class="absolute bg-[#242424] transition-all duration-300 right-0 bottom-0 w-0 h-[1px] group-hover:w-full"></i>

                </div>

            </div>

        </div>



        <!-- جستجو و حساب کاربری دسکتاپ -->
        <div class="hidden lg:flex items-center gap-4 shrink-0">

            
            
            <!-- جستجو -->
            <div class="flex gap-2 items-center border-b border-gray-200 pb-2 ">

                <!-- <input
                    type="text"
                    name=""
                    id=""
                    placeholder="جستجو کنید"
                    class="text-end w-20 2xl:w-32 text-[13px] outline-none bg-transparent focus:w-36 transition-all duration-300"> -->

                <button onclick = "search_product()" aria-label="جستجو">
                    <svg class="size-7 text-[#767676] hover:text-black transition-colors" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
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
        <!-- <div class="lg:hidden absolute left-1/2 -translate-x-1/2 w-24 sm:w-24 flex items-center justify-center top-1/2 -translate-y-1/2 max-sm:ml-5">

            <img
                src="{{asset('/storage/' . $setting['logo'])}}"
                class="object-contain w-full max-h-11"
                alt="لوگوی فروشگاه">

        </div> -->



        <!-- جستجو و حساب کاربری موبایل -->
        <div class="lg:hidden absolute left-5 flex flex-row items-center gap-3 max-lg:gap-2   justify-center">

            <!-- سبد خرید موبایل -->
             <!-- سبد خرید موبایل -->
<!-- @if(!Route::is('checkout'))
    <div class="lg:hidden relative">
        <button type="button"
            class="relative block cursor-pointer"
            id="orderBasket"
            aria-label="سبد خرید">

            <svg class="size-6" aria-hidden="true"
                xmlns="http://www.w3.org/2000/svg"
                fill="none" viewBox="0 0 24 24">

                <path stroke="currentColor"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="1.5"
                    d="M5 4h1.5L9 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8.5-3h9.25L19 7H7.312"/>
            </svg>

            <span class="absolute -right-2 -top-2 flex size-4 items-center justify-center rounded-full bg-rose-400 text-[9px] text-white"></span>
        </button>
    </div>
@endif -->
<!-- @if(!Route::is('checkout'))
<a href="{{ route('cart.list') }}"
   aria-label="سبد خرید"
   class="relative flex items-center justify-center text-[#767676] hover:text-black transition-colors">

    <svg class="size-6" aria-hidden="true"
         xmlns="http://www.w3.org/2000/svg"
         fill="none" viewBox="0 0 24 24">

        <path stroke="currentColor"
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="1.5"
              d="M5 4h1.5L9 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8.5-3h9.25L19 7H7.312"/>

    </svg>

    <span class="absolute -right-1 -top-1 flex size-3 items-center justify-center rounded-full bg-rose-400 text-[9px] text-white"></span>

</a>
@endif -->
            <!-- <div class="relative  xl:block @if(Route::is('checkout')) hidden @endif">
            <button type="button" class="relative block cursor-pointer" id="orderBasket" aria-label="سبد خرید">
                <svg class="size-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 4h1.5L9 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8.5-3h9.25L19 7H7.312"/>
                    </svg>
                <span class="absolute -right-1 -top-1 flex size-3 items-center justify-center rounded-full bg-rose-400 text-[12px] text-white"></span>
            </button>
            <div class="invisible absolute left-0 top-full z-[60] w-80 opacity-0 transition-all duration-300 hover:visible hover:opacity-100">
                <div class="left-0 rounded-xl border border-gray-200 bg-white pb-1.5 pl-0.5 pr-3 pt-3 shadow-lg ">
                    <div class="parentHeaderCarts flex max-h-[300px] w-full flex-col gap-2 overflow-y-auto pl-3" style="scrollbar-width: thin;"></div>
                    <div class="mt-1.5 hidden w-full text-end" id="cartLink">
                        <a href="{{ route('cart.list') }}" class="pl-2.5 text-sm font-bold text-blue-500">مشاهده سبد خرید</a>
                    </div>
                </div>
            </div>
            </div> -->
            <!-- حساب کاربری -->
            <button aria-label="جستجو" class="text-[#767676] hover:text-black transition-colors  cursor-pointer">
      
                <svg onclick = "search_product()" class="size-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
                </svg>
      
            </button>
            @if(Auth::check())
            <a href="{{route('user.profile')}}" aria-label="حساب کاربری" class="hover:text-black transition-colors">
                
                <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 0 0-16 0m8-10a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z"/>
                </svg>
            </a>
            @else
            <a href = "{{route('login')}}" class = "text-gray-600 " class = "text-[12px]">ورود/ثبت نام</a>
            @endif
            
            <!-- جستجو -->
            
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
                    <div class="w-25 max-sm:w-20 ">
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

                        <a href="{{route('home')}}" class="text-[18px] hover:text-[#E9B676] transition-colors">
                            صفحه اصلی
                        </a>

                    </li>



                    <!-- خدمات -->
                    <li class="flex items-center gap-2">

                        <svg class='size-7 fill-black'  viewBox="0 0 24 24"  xmlns="http://www.w3.org/2000/svg">
                                    <path d="M5 10H7C9 10 10 9 10 7V5C10 3 9 2 7 2H5C3 2 2 3 2 5V7C2 9 3 10 5 10Z" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M17 10H19C21 10 22 9 22 7V5C22 3 21 2 19 2H17C15 2 14 3 14 5V7C14 9 15 10 17 10Z" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M17 22H19C21 22 22 21 22 19V17C22 15 21 14 19 14H17C15 14 14 15 14 17V19C14 21 15 22 17 22Z" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5 22H7C9 22 10 21 10 19V17C10 15 9 14 7 14H5C3 14 2 15 2 17V19C2 21 3 22 5 22Z" stroke="#292D32" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                        <a href="{{route('category.index')}}" class="text-[18px] hover:text-[#E9B676] transition-colors">
                            دسته بندی
                        </a>

                    </li>



                    <!-- فروشگاه -->
                    <li class="flex items-center gap-2">

                        <svg class="size-8 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10V6a3 3 0 0 1 3-3v0a3 3 0 0 1 3 3v4m3-2 .917 11.923A1 1 0 0 1 17.92 21H6.08a1 1 0 0 1-.997-1.077L6 8h12Z"/>
                        </svg>

                        <a href="{{route('product.index')}}" class="text-[18px] hover:text-[#E9B676] transition-colors">
                            محصولات
                        </a>

                    </li>



                    <!-- درباره ما -->
                    <li class="flex items-center gap-2">

                        <svg class="size-8 text-black" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M12 6a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7Zm-1.5 8a4 4 0 0 0-4 4 2 2 0 0 0 2 2h7a2 2 0 0 0 2-2 4 4 0 0 0-4-4h-3Zm6.82-3.096a5.51 5.51 0 0 0-2.797-6.293 3.5 3.5 0 1 1 2.796 6.292ZM19.5 18h.5a2 2 0 0 0 2-2 4 4 0 0 0-4-4h-1.1a5.503 5.503 0 0 1-.471.762A5.998 5.998 0 0 1 19.5 18ZM4 7.5a3.5 3.5 0 0 1 5.477-2.889 5.5 5.5 0 0 0-2.796 6.293A3.501 3.501 0 0 1 4 7.5ZM7.1 12H6a4 4 0 0 0-4 4 2 2 0 0 0 2 2h.5a5.998 5.998 0 0 1 3.071-5.238A5.505 5.505 0 0 1 7.1 12Z" clip-rule="evenodd"/>
                        </svg>

                        <a href="{{route('aboutUs.clientList')}}" class="text-[18px] hover:text-[#E9B676] transition-colors">
                            درباره ما
                        </a>

                    </li>



                    <!-- تماس با ما -->
                    <li class="flex items-center gap-2">

                        <svg class="size-8 text-black" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M7.978 4a2.553 2.553 0 0 0-1.926.877C4.233 6.7 3.699 8.751 4.153 10.814c.44 1.995 1.778 3.893 3.456 5.572 1.68 1.679 3.577 3.018 5.57 3.459 2.062.456 4.115-.073 5.94-1.885a2.556 2.556 0 0 0 .001-3.861l-1.21-1.21a2.689 2.689 0 0 0-3.802 0l-.617.618a.806.806 0 0 1-1.14 0l-1.854-1.855a.807.807 0 0 1 0-1.14l.618-.62a2.692 2.692 0 0 0 0-3.803l-1.21-1.211A2.555 2.555 0 0 0 7.978 4Z"/>
                        </svg>

                        <a href="{{route('contactUs.create')}}" class="text-[18px] hover:text-[#E9B676] transition-colors">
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

                 @if(Auth::check())
                    <a href="{{route('user.profile')}}" aria-label="حساب کاربری" class="hover:text-black transition-colors">
                        وارد شدن به پروفایل
                    </a>
            @else
                <a href = "{{route('login')}}" class = "text-gray-600" class = "text-[12px]">ورود/ثبت نام</a></a>
            @endif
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
                </div>

            </div>

        </div>



        <!-- فضای کلیک برای بستن منو -->
        <div
            class="h-dvh fixed bg-black/50 top-0 left-0 w-1/3 max-sm:w-[15%] z-0"
            onclick="hamberger_menu_items('close')">
        </div>

    </div>

</header>
<script>
     function search_product(){
            seraching.classList.toggle('h-80')
            seraching.classList.toggle('h-0')
            seraching.classList.toggle('p-4')
            seraching.classList.toggle('p-0')
            document_black_two.classList.toggle('invisible')
            document_black_two.classList.toggle('opacity-0')
            // seraching.classList.toggle('invisible')
        }
</script>