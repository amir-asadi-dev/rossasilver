 <footer class="font-['IRANSansXFaNum'] mt-10">
        <div class="service-items bg-zinc-700 font-['IRANSansXFaNum'] flex  gap-6 justify-evenly py-3 px-4 max-md:py-6 overflow-x-auto max-sm:gap-3">
            <div class="min-w-[320px]  max-lg:min-w-[220px] max-sm:min-w-[190px] justify-center flex items-center gap-5 py-6 max-md:py-0 max-md:gap-2 ">
                <div><img src="{{asset('/storage/' . $setting['serviceImage1'])}}"  alt=""></div>
                <div class="text-white">
                    <h4 class="text-[16px] font-bold max-lg:text-[14px]">{{$setting['serviceTitle1']}}</h4>
                    <span class="text-white/70 text-[14px] ">{{$setting['serviceSubTitle1']}}</span>
                </div>
            </div>
            <div class="min-w-[320px]  max-lg:min-w-[220px] max-sm:min-w-[190px] justify-center flex items-center gap-5 py-6 max-md:py-0 max-md:gap-2">
                <div><img src="{{asset('/storage/' . $setting['serviceImage2'])}}" alt=""></div>
                <div class="text-white">
                    <h4 class="text-[16px] font-bold max-lg:text-[14px]">{{$setting['serviceTitle2']}}</h4>
                    <span class="text-white/70 text-[14px] ">{{$setting['serviceSubTitle2']}}</span>
                </div>
            </div>
            <div class="min-w-[320px]  max-lg:min-w-[220px] max-sm:min-w-[190px] justify-center flex items-center gap-5 py-6 max-md:py-0 max-md:gap-2">
                <div><img src="{{asset('/storage/' . $setting['serviceImage3'])}}"  alt=""></div>
                <div class="text-white">
                    <h4 class="text-[16px] font-bold max-lg:text-[14px]">{{$setting['serviceTitle3']}}</h4>
                    <span class="text-white/70 text-[14px] ">{{$setting['serviceSubTitle3']}}</span>
                </div>
            </div>
            <div class="min-w-[320px]  max-lg:min-w-[220px] max-sm:min-w-[190px] justify-center flex items-center gap-5 py-6 max-md:py-0 max-md:gap-2">
                <div><img src="{{asset('/storage/' . $setting['serviceImage4'])}}"  alt=""></div>
                <div class="text-white">
                    <h4 class="text-[16px] font-bold max-lg:text-[14px]">{{$setting['serviceTitle4']}}</h4>
                    <span class="text-white/70 text-[14px] ">{{$setting['serviceSubTitle4']}}</span>
                </div>
            </div>
            <div class="min-w-[320px]  max-lg:min-w-[220px] max-sm:min-w-[190px] justify-center flex items-center gap-5 py-6 max-md:py-0 max-md:gap-2">
                <div><img src="{{asset('/storage/' . $setting['serviceImage5'])}}" alt=""></div>
                <div class="text-white">
                    <h4 class="text-[16px] font-bold max-lg:text-[14px]">{{$setting['serviceTitle5']}}</h4>
                    <span class="text-white/70 text-[14px] ">{{$setting['serviceSubTitle5']}}</span>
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
                <div class="min-w-[320px]  max-lg:min-w-[220px] max-sm:min-w-[190px] flex items-center justify-center">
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
                    @if($setting['footerServices'])

                <div class="flex flex-col gap-3">
                    <span class="text-[16px] font-bold items-center">{{$setting['footerServicesTitle']}}</span>
                    <ul class="flex flex-col gap-3 text-[14px] text-gray-500">
                        @foreach($setting['footerServices'] as $servies)
                          <li><a href="{{$servies->url}}">{{$servies->title}}</a></li>
                        @endforeach
                    </ul>
                </div>
                @endif
                @if($setting['footerCategories'])

                <div class="flex flex-col gap-3">
                    <span class="text-[16px] font-bold items-center">{{$setting['footerCategories']}}</span>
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
    
    <script src="{{ asset('js/custom.js') }}"></script>
<script src="{{ asset('js/main.js') }}"></script>
<script src="{{ asset('js/cart.js') }}"></script>
<script src="{{ asset('js/home.js') }}"></script>

</body>
</html>