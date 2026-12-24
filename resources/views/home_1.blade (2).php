@extends('app.document')

@section('title', 'فروشگاه باسکول درختی')

@section('content')


   <div class="max-w-[21000px] min-w-[320px] relative ">
        <div class="w-1/2 left-0 top-0 h-full absolute leaner z-10 max-lg:w-full max-lg:h-[530px]"></div>
        <div class="w-1/2 right-0 top-0 h-full absolute leaner-left z-10 max-lg:hidden"></div>
        <div class="r-hero w-11/12  mx-auto flex relative max-lg:flex-col justify-end max-lg:w-full">
            
            
            <div class="r-heroimg w-[60%] max-lg:h-[200px] max-lg:w-full ">
                <img class = "w-full h-full" src="{{asset('/img/scale.png')}}" alt="">
            </div>
            <div class="r-herotext w-[30%] max-xl:w-[40%] flex flex-col max-lg:mt-10 lg:mt-15 lg:py-10 items-end text-white z-20  justify-center  max-lg:p-1  max-lg:items-center max-lg:w-full   max-lg:order-first ">
                <p class = "text-[#D99A16] text-[25px] max-2xl:text-[20px] max-lg:text-[20px] max-lg:hidden">
                    فروش انواع ترازوهای
                    <span class = "text-white">دیجیتال و مکانیکی</span>
                </p>
                <span class = "font-bold text-[60px] max-2xl:text-[40px] max-lg:text-[40px] lg:text-nowrap">دقت در وزن کشی</span>
                <span class = "font-bold text-[#FBC830] text-[60px] max-lg:text-[40px] lg:text-nowrap">سرمایه شماست</span>
               
                <p class = "text-[20px] w-[400px] flex items-center justify-center text-end leading-8   max-lg:w-full max-lg:text-center max-lg:mb-5 max-lg:text-[15px]">تامین و فروش انواع ترازوهای فروشگاهیم,پزشکی و ازمایشگاهی با بهترین کیفیت و قیمت مناسب</p>
                <a class = "w-[220px] h-[50px] max-lg:h-[40px] bg-[#FBC830]  rounded-[30px] flex items-center justify-center gap-5 text-black text-[18px] lg:mt-6"href="#">
                    <svg class = "size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z"></svg>
                    <span>مشاهده محصولات</span>
                </a>
               
            </div>
            <div class="r-side w-[22%]   rounded-[40px] text-white top-15 z-10 bg-[#0B304A]/50 flex flex-col p-6 items-center absolute gap-3 right-0  mt-10  max-lg:hidden">
                <div class="w-full flex  items-end   gap-6   max-2xl:items-center ">
                    <div class="w-[60px] h-[60px] border rounded-full border-slate-600 flex items-center justify-center ">
                    <svg  class = "fill-[#D99A16] size-8 " xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M73 127L256 49.4 439 127c5.9 2.5 9.1 7.8 9 12.8c-.4 91.4-38.4 249.3-186.3 320.1c-3.6 1.7-7.8 1.7-11.3 0C102.4 389 64.5 231.2 64 139.7c0-5 3.1-10.2 9-12.8zM457.7 82.8L269.4 2.9C265.2 1 260.7 0 256 0s-9.2 1-13.4 2.9L54.3 82.8c-22 9.3-38.4 31-38.3 57.2c.5 99.2 41.3 280.7 213.6 363.2c16.7 8 36.1 8 52.8 0C454.8 420.7 495.5 239.2 496 140c.1-26.2-16.3-47.9-38.3-57.2zM369 209c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-111 111-47-47c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l64 64c9.4 9.4 24.6 9.4 33.9 0L369 209z"/></svg>
                    </div>
                    <div class="flex flex-col items-start  gap-2">
                        <span class = "font-bold text-[18px] ">کیفیت تضمینی</span>
                        <span class = "text-gray-400 text-[14px]">با ضمانت و اصالت بالا</span>
                    </div>
                </div>
                <div class="w-[140px] h-[1px] bg-slate-800"></div>
                <div class="w-full flex  items-end   gap-6  max-2xl:items-center">
                    <div class="w-[60px] h-[60px] border rounded-full flex items-center justify-center border-slate-600 ">
                        <svg  class = "fill-[#D99A16] size-8" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"><path d="M352 48H128c-8.8 0-16 7.2-16 16V96H240c8.8 0 16 7.2 16 16s-7.2 16-16 16H16c-8.8 0-16-7.2-16-16s7.2-16 16-16H64V64C64 28.7 92.7 0 128 0H352c35.3 0 64 28.7 64 64V96h42.7c14.9 0 29.1 5.9 39.6 16.4l93.3 93.3c10.5 10.5 16.4 24.7 16.4 39.6V368h8c13.3 0 24 10.7 24 24s-10.7 24-24 24H576c0 53-43 96-96 96s-96-43-96-96h-8H352 320 256c0 53-43 96-96 96s-96-43-96-96V368 288h48v44.8c14.1-8.2 30.5-12.8 48-12.8c35.5 0 66.6 19.3 83.2 48H320h32c8.8 0 16-7.2 16-16V64c0-8.8-7.2-16-16-16zM557.7 239.6l-93.3-93.3c-1.5-1.5-3.5-2.3-5.7-2.3H416v96H558l-.2-.2-.2-.2zM208 416a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zm272 48a48 48 0 1 0 0-96 48 48 0 1 0 0 96zM48 160H272c8.8 0 16 7.2 16 16s-7.2 16-16 16H48c-8.8 0-16-7.2-16-16s7.2-16 16-16zM16 224H240c8.8 0 16 7.2 16 16s-7.2 16-16 16H16c-8.8 0-16-7.2-16-16s7.2-16 16-16z"/></svg>
                    </div>
                    <div class="flex flex-col gap-2">
                        <span class = "text-nowrap text-[18px] ">ارسال سریع</span>
                        <span class = "text-[14px] text-nowrap text-gray-400 max-lg:text-[12px]">به سراسر کشور</span>
                    </div>
                </div>
                
                <div class="w-[140px] h-[1px] bg-slate-800"></div>
                <div class="w-full flex  items-end   gap-6  max-2xl:items-center">
                    <div class="w-[60px] h-[60px] border rounded-full flex items-center justify-center border-slate-600">
                     <svg  class = "fill-[#D99A16] size-9" viewBox="0 0 17 17" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" >
                                
                                <g id="SVGRepo_bgCarrier" stroke-width="0"/>
                                
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"/>
                                
                                <g id="SVGRepo_iconCarrier"> <path d="M15.668 6.017c-0.957-3.557-3.863-6.017-7.168-6.017-3.295 0-6.212 2.464-7.168 6.017-0.747 0.082-1.332 0.712-1.332 1.483v4c0 0.625 0.382 1.16 0.924 1.385 0.194 1.747 1.663 3.115 3.461 3.115h2.707c0.207 0.581 0.757 1 1.408 1h3c0.827 0 1.5-0.673 1.5-1.5s-0.673-1.5-1.5-1.5h-3c-0.651 0-1.201 0.419-1.408 1h-2.707c-1.208 0-2.217-0.86-2.449-2h1.064v-1h1v-5h-1v-1h-0.606c0.913-2.961 3.352-5 6.106-5 2.762 0 5.193 2.037 6.106 5h-0.606v1h-1v5h1v1h1.506c0.824 0 1.494-0.673 1.494-1.5v-4c0-0.771-0.585-1.401-1.332-1.483zM8.5 15h3c0.275 0 0.5 0.224 0.5 0.5s-0.225 0.5-0.5 0.5h-3c-0.275 0-0.5-0.224-0.5-0.5s0.225-0.5 0.5-0.5zM2 12h-0.506c-0.272 0-0.494-0.224-0.494-0.5v-4c0-0.276 0.222-0.5 0.494-0.5h0.506v5zM16 11.5c0 0.276-0.222 0.5-0.494 0.5h-0.506v-5h0.506c0.272 0 0.494 0.224 0.494 0.5v4z" fill="#F8C028"/> </g>
                                
                            </svg>   
                    </div>
                    <div class="flex flex-col gap-2">
                        <span class = "text-nowrap text-[18px]  ">پشتیبانی تخصصی</span>
                        <span class = "text-[14px] text-nowrap text-gray-400 max-lg:text-[12px]">پپاسخگویی 24 ساعته</span>
                    </div>
                </div>
        </div>
        <div class="r-feat w-full absolute h-37 flex justify-center items-center lg:hidden -bottom-34 bg-[#0B304A] rounded-[15px] border-1 shadow-sm shadow-[#0B304A] border-gray-400 gap-1">
            <div class="w-[35%] flex flex-col gap-2 items-center justify-center   h-[140px]">
                <svg  class = "fill-[#D99A16] size-8 mt-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M73 127L256 49.4 439 127c5.9 2.5 9.1 7.8 9 12.8c-.4 91.4-38.4 249.3-186.3 320.1c-3.6 1.7-7.8 1.7-11.3 0C102.4 389 64.5 231.2 64 139.7c0-5 3.1-10.2 9-12.8zM457.7 82.8L269.4 2.9C265.2 1 260.7 0 256 0s-9.2 1-13.4 2.9L54.3 82.8c-22 9.3-38.4 31-38.3 57.2c.5 99.2 41.3 280.7 213.6 363.2c16.7 8 36.1 8 52.8 0C454.8 420.7 495.5 239.2 496 140c.1-26.2-16.3-47.9-38.3-57.2zM369 209c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-111 111-47-47c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l64 64c9.4 9.4 24.6 9.4 33.9 0L369 209z"/></svg>
                <div class="w-full flex flex-col gap-3 items-center justify-center text-white">
                    <span class = "text-nowrap text-[16px] ">کیفیت تضمینی</span>
                    <span class = "text-[14px] text-nowrap text-gray-400 max-lg:text-[12px]">با ضمانت اصالت کالا</span>
                </div>
            </div>
            <div class="h-[90%] w-[1px] bg-gray-700"></div>
            <div class="w-[35%] flex flex-col gap-2 items-center justify-center   h-[140px]">
                <svg  class = "fill-[#D99A16] size-8 mt-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"><path d="M352 48H128c-8.8 0-16 7.2-16 16V96H240c8.8 0 16 7.2 16 16s-7.2 16-16 16H16c-8.8 0-16-7.2-16-16s7.2-16 16-16H64V64C64 28.7 92.7 0 128 0H352c35.3 0 64 28.7 64 64V96h42.7c14.9 0 29.1 5.9 39.6 16.4l93.3 93.3c10.5 10.5 16.4 24.7 16.4 39.6V368h8c13.3 0 24 10.7 24 24s-10.7 24-24 24H576c0 53-43 96-96 96s-96-43-96-96h-8H352 320 256c0 53-43 96-96 96s-96-43-96-96V368 288h48v44.8c14.1-8.2 30.5-12.8 48-12.8c35.5 0 66.6 19.3 83.2 48H320h32c8.8 0 16-7.2 16-16V64c0-8.8-7.2-16-16-16zM557.7 239.6l-93.3-93.3c-1.5-1.5-3.5-2.3-5.7-2.3H416v96H558l-.2-.2-.2-.2zM208 416a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zm272 48a48 48 0 1 0 0-96 48 48 0 1 0 0 96zM48 160H272c8.8 0 16 7.2 16 16s-7.2 16-16 16H48c-8.8 0-16-7.2-16-16s7.2-16 16-16zM16 224H240c8.8 0 16 7.2 16 16s-7.2 16-16 16H16c-8.8 0-16-7.2-16-16s7.2-16 16-16z"/></svg>
                <div class="w-full flex flex-col gap-3 items-center justify-center text-white">
                    <span class = "text-nowrap text-[16px]">ارسال سریع</span>
                    <span class = "text-[14px] text-nowrap text-gray-400 max-lg:text-[12px]">به سراسر کشور</span>
                </div>
            </div>
            <div class="h-[90%] w-[1px] bg-gray-700"></div>
            <div class="w-[35%] flex flex-col gap-2 items-center justify-center   h-[140px]">
             <svg class = "fill-[#D99A16] size-8 mt-3" viewBox="0 0 17 17" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" >
                                <g id="SVGRepo_bgCarrier" stroke-width="0"/>
                                
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"/>
                                
                                <g id="SVGRepo_iconCarrier"> <path d="M15.668 6.017c-0.957-3.557-3.863-6.017-7.168-6.017-3.295 0-6.212 2.464-7.168 6.017-0.747 0.082-1.332 0.712-1.332 1.483v4c0 0.625 0.382 1.16 0.924 1.385 0.194 1.747 1.663 3.115 3.461 3.115h2.707c0.207 0.581 0.757 1 1.408 1h3c0.827 0 1.5-0.673 1.5-1.5s-0.673-1.5-1.5-1.5h-3c-0.651 0-1.201 0.419-1.408 1h-2.707c-1.208 0-2.217-0.86-2.449-2h1.064v-1h1v-5h-1v-1h-0.606c0.913-2.961 3.352-5 6.106-5 2.762 0 5.193 2.037 6.106 5h-0.606v1h-1v5h1v1h1.506c0.824 0 1.494-0.673 1.494-1.5v-4c0-0.771-0.585-1.401-1.332-1.483zM8.5 15h3c0.275 0 0.5 0.224 0.5 0.5s-0.225 0.5-0.5 0.5h-3c-0.275 0-0.5-0.224-0.5-0.5s0.225-0.5 0.5-0.5zM2 12h-0.506c-0.272 0-0.494-0.224-0.494-0.5v-4c0-0.276 0.222-0.5 0.494-0.5h0.506v5zM16 11.5c0 0.276-0.222 0.5-0.494 0.5h-0.506v-5h0.506c0.272 0 0.494 0.224 0.494 0.5v4z" fill="#F8C028"/> </g>
                                
                            </svg>    
                <div class="w-full flex flex-col gap-3 items-center justify-center text-white">
                    <span class = "text-nowrap text-[16px] ">پشتیبانی تخصصی</span>
                    <span class = "text-[14px] text-nowrap text-gray-400 max-lg:text-[12px]">پپاسخگویی 24 ساعته</span>
                </div>
            </div>
        </div>
    </div>
<script>window.footerPhone = @json($setting['footerPhone'] ?? '');</script>
    <link rel="stylesheet" href="{{ asset('css/storyStyles.css') }}">

    @session('clearStorage')
        <script>
            localStorage.clear();
        </script>
    @endsession

    <div id="messageBox"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-emerald-100
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           invisible opacity-0 -translate-y-4">
        {{-- <div
            class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50
                flex items-center justify-center text-emerald-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div> --}}

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-gray-800 text-center" id="messageTitle"></p>
        </div>

        <button type="button"
            onclick="this.closest('#messageBox').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    <div id="contactMessage"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-emerald-100
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           @if (!session('contactMessage')) invisible opacity-0 -translate-y-4 @endif">

        <div
            class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50
                flex items-center justify-center text-emerald-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-gray-800">
                {{ session('contactMessage') }}
            </p>
           
        </div>

        <button type="button"
            onclick="this.closest('#contactMessage').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    <div id="setOrderMessage"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-emerald-100
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           @if (!session('clearStorage')) invisible opacity-0 -translate-y-4 @endif">

        <div
            class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50
                flex items-center justify-center text-emerald-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-gray-800">
                سفارش با موفقیت ثبت شد
            </p>
            <p class="text-xs text-gray-500 mt-1">
                سفارش شما با موفقیت در سیستم ثبت گردید.
            </p>
        </div>

        <button type="button"
            onclick="this.closest('#setOrderMessage').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div id="passwordUpdate"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-emerald-100
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           @if (!session('success')) invisible opacity-0 -translate-y-4 @endif">

        <div
            class="w-10 h-10 shrink-0 rounded-xl bg-emerald-50
                flex items-center justify-center text-emerald-600">

            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-gray-800">
                عملیات موفقیت‌آمیز بود
            </p>

            <p class="text-xs text-gray-500 mt-1">
                {{ session('success') }}
            </p>
        </div>

        <button type="button"
            onclick="this.closest('#passwordUpdate').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition">

            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>


    <style>
.nf-hero{background:linear-gradient(110deg,#0B304A 0%,#031522 60%)}
.nf-btn{display:inline-flex;align-items:center;gap:1.25rem;background:#FBC830;color:#000;border-radius:30px;padding:.85rem 2rem;font-weight:700;transition:.3s}
.nf-btn:hover{transform:translateY(-3px);box-shadow:0 10px 20px #FBC83040}
.nf-title{display:flex;justify-content:center;align-items:center;gap:.75rem;margin-bottom:1.5rem;font-size:1.75rem;font-weight:800;color:#0E2E48}
.nf-title::before,.nf-title::after{content:"";width:50px;height:3px;background:#F8C028}
.nf-card{background:#fff;border:1px solid #f1f5f9;border-radius:15px;box-shadow:0 1px 4px #0001;padding:1.25rem}
.nf-tile{position:relative;border-radius:20px!important}
.nf-tile .nf-over{position:absolute;inset:auto 0 0;background:linear-gradient(transparent,#031522 75%);padding-top:2.5rem}
.nf-tile .nf-over h3{color:#fff}
.nf-tile .nf-over span{background:#D99A16}
.nf-product{border-radius:15px 15px 15px 15px!important;border-top-left-radius:60px!important;border-bottom:6px solid #091E2F!important}
.nf-product:hover{box-shadow:0 20px 25px #091E2F33}
.nf-gold,.nf-product .addToCartBtns>button[onclick]{background:linear-gradient(90deg,#FBC830,#D99A16)!important;color:#0E2E48!important;border-radius:50px!important}
.nf-product .addToCartBtns>*{border-radius:50px}
.nf-news{background:#0E2E48}
.nf-news h3,.nf-news p{color:#fff}
.nf-news button[type=submit]{background:#FBC830;color:#000}
@media (prefers-reduced-motion:reduce){.nf-btn{transition:none}}
.leaner{background:linear-gradient(90deg,#031522,transparent)}
.leaner-left{background:linear-gradient(270deg,#031522 40%,transparent)}
.down_hero,.down_hero1{background:linear-gradient(transparent,#031522 80%)}
.product_leaner{background:linear-gradient(90deg,#FBC830,#D99A16)}
.clip-path-3{clip-path:polygon(0 0,85% 0,100% 100%,0 100%)}
.clip-path-first{clip-path:polygon(0 8%,100% 0,100% 100%,0 100%)}
.nf-herowrap .leaner,.nf-herowrap .leaner-left{pointer-events:none;opacity:.6}
.top-15{top:3.75rem}

/* ===== تبلت افقی و لپ‌تاپ کوچک: 1024 تا 1279 ===== */
@media (min-width:1024px) and (max-width:1279.98px){
 .r-heroimg{width:46%!important}
 .r-herotext{width:32%!important}
 .r-herotext p{width:100%!important;font-size:16px!important}
 .r-herotext>span{font-size:32px!important}
 .r-side{padding:1rem .75rem!important}
 .r-side span{white-space:normal!important}
 .r-side div[class*="w-[60px]"]{width:44px!important;height:44px!important;flex:none}
 .r-promo{width:64%!important;padding:2rem!important}
 .r-ban{padding-inline:1.25rem!important;gap:1rem}
}
@media (max-width:639.98px){
 .r-last{width:68%!important}
}
/* ===== تبلت: 640 تا 1023 ===== */
@media (min-width:640px) and (max-width:1023.98px){
 .r-heroimg{height:340px!important}
 .r-herotext p{max-width:520px;margin-inline:auto}
 .r-appgrid,.r-uses{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:1rem!important}
 .r-why{grid-template-columns:repeat(3,minmax(0,1fr))!important}
 .r-mban{width:100%;max-width:600px;margin-inline:auto}
 .r-brand{min-width:25%!important}
}
/* ===== تبلت و موبایل ===== */
@media (max-width:1023.98px){
 .r-heroimg img{object-fit:contain}
 .r-feat{position:static!important;height:auto!important;margin-top:1rem;padding:.75rem .25rem;z-index:20}
 .r-feat>div:not([class*="w-[1px]"]){height:auto!important;flex:1;min-width:0;text-align:center}
 .r-feat>div[class*="w-[1px]"]{height:80px!important;flex:none}
 .r-feat span{white-space:normal!important}
 .r-mban{margin-bottom:2rem!important}
 .r-brands{margin-top:0!important}
}
/* ===== موبایل: زیر 640 ===== */
@media (max-width:639.98px){
 .r-heroimg{height:220px!important}
 .r-herotext>span{font-size:clamp(26px,8.5vw,36px)!important;text-align:center}
 .r-herotext p{padding-inline:.5rem}
 .r-feat span{font-size:12px!important;line-height:1.7}
 .r-apps>div>div:first-child{width:100%!important}
 .r-apps>div>div:first-child span{white-space:normal!important;text-align:center}
 .r-apps>div>div:first-child>div:first-child span{font-size:19px!important}
 .r-apps>div>div:first-child>div:last-child>span:first-child{font-size:24px!important}
 .r-appgrid{gap:.875rem!important}
 .r-appgrid span,.r-uses span{white-space:normal!important}
 .r-go{width:36px!important;height:36px!important}
 .r-h{font-size:22px!important;gap:.5rem!important}
 .r-h>div{width:28px!important;flex:none}
 .r-sub{white-space:normal!important;text-align:center;font-size:14px!important}
 .r-why{gap:.625rem!important}
 .r-bt{font-size:25px!important;text-align:center!important}
 .r-brand{min-width:45%!important}
}
</style>
<main class="w-full overflow-x-clip text-[#0E2E48]">

        <!-- story start section -->

        @if(count($main_stories ?? [])>0)
            <div class="relative w-full bg-[#031522] md:pt-0 pt-5">

                <div class="w-11/12  mx-auto flex gap-5 pt-10 max-lg:pt-5 max-lg:gap-3 items-center max-lg:justify-start rounded-[10px] overflow-x-auto [&::-webkit-scrollbar]:w-[2px] [&::-webkit-scrollbar-thumb]:bg-[#0E2E48] [&::-webkit-scrollbar-thumb]:rounded-full">

                @foreach($main_stories as $main_story)
                @if(count($main_story->story) >= 1)
                    <section class="project-stories">
                        <div class="main_story-card" onclick="openStory({{$main_story->id}})">
                            <div class="main_story-ring">
                                <img src="{{ asset('/storage/main_story/' . $main_story->img) }}" alt=" ">
                            </div>
                            <span>{{$main_story->title}}</span>
                        </div>
                    </section>
                    
                    <!-- Story Viewer -->
                    <div class="main_story-modal" id="storyModal">
                        
                        <div class="main_story-container">

                            <div class="main_story-progress" id="storyProgress"></div>

                        <div class="main_story-header">
                            <div class="main_story-user">
                                <img src="{{ asset('/storage/main_story/' . $main_story->img) }}" alt="لوگو">
                                <div>
                                    <strong id="storyTitle"> هنوان سایت </strong>
                                    <small id="storyTime">{{$main_story->summry}}</small>
                                </div>
                            </div>

                            <button class="main_story-close" onclick="closeStory()">×</button>
                        </div>

                        <div class="main_story-content">
                            <div class="main_story-background" id="storyBackground"></div>

                            <img id="storyImage" src="" alt=" ">
                                <video
                                    id="storyVideo"
                                    playsinline
                                    preload="auto"
                                    style="display:none; position:absolute; inset:0; width:100%; height:100%; object-fit:cover; z-index:1;">
                                </video>
                            <div class="main_story-caption">
                                <h3 id="storyCaption"></h3>
                                <p id="storyDescription"></p>
                            </div>
                            
                            <button class="main_story-prev" onclick="prevStory({{$main_story->id}})"></button>
                            <button class="main_story-next" onclick="nextStory({{$main_story->id}})"></button>
                        </div>
                        
                    </div>
                </div>
                    @endif
                @endforeach

                
                </div>
        </div>
@endif


        

<!-- story end section -->



        </div>
<section class = "r-apps w-11/12 mx-auto mt-10"> 
            <div class="w-full mx-auto flex flex-col items-center">
                <div class="w-[300px] flex flex-col items-center  ">
                    <div class="w-full flex gap-2 items-center justify-center ">
                        <div class="w-[50px] h-[3px] bg-[#F8C028]"></div>
                        <span class = "text-[25px] text-[#0B304A] text-nowrap">کاربرد های ترازو درختی</span>
                        <div class="w-[50px] h-[3px] bg-[#F8C028]"></div>
                    </div>
                    <div class="w-full flex flex-col gap-1 items-center ">
                        <span class = "text-[30px] text-[#0B304A] font-bold">مناسب برای همه صنایع</span>
                        <span class = "text-gray-400 text-center leading-7">ترازوهای ما در انواع کسب و کارها و صنایع مختلف کارایی و دقت بالا دارند</span>
                    </div>
                </div>
                <div class="r-appgrid w-full grid grid-cols-3 gap-8 mt-5 max-lg:grid-cols-1">
                    <div class="w-full h-[250px] rounded-[20px] max-lg:h-[190px] bg-[url('{{asset('/img/2.png')}}')] bg-center bg-no-repeat bg-cover flex flex-col justify-end overflow-hidden">
                        <div class="w-full h-[130px] max-lg:h-[85px] flex  down_hero rounded-[15px] p-3 max-lg:p-1 items-center justify-center ">
                             <div class="w-[20%]  flex items-center justify-center ">
                            <a href = "#" class="w-[50px] h-[50px] bg-[#D99A16] max-lg:w-[40px] max-lg:h-[40px] rounded-full flex items-center justify-center mt-5">
                        <svg class = "size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z"/></svg>
                            </a>
                        </div>
                        <div class="w-[60%] flex flex-col gap-2 text-white max-lg:justify-center items-start">
                            <span class = "text-[20px] max-lg:text-[18px] lg:text-nowrap text-nowrap"> سوپرمارکت ها</span>
                            <span class = "text-[18px] max-lg:text-[15px] text-gray-400">ترازوهای فروشگاهی</span>
                        </div>
                        <div class="w-[20%] bg-black/20 flex items-center  justify-center">

                            <xml version="1.0" encoding="iso-8859-1">
                                <!DOCTYPE svg PUBLIC "-//W3C//DTD SVG 1.1//EN" "http://www.w3.org/Graphics/SVG/1.1/DTD/svg11.dtd">
                                <svg class = "size-11 fill-white max-lg:size-10" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
                                viewBox="0 0 442.548 442.548"
 xml:space="preserve">
 <g>
<path d="M415.264,168.488L382.837,48.455c-0.996-3.667-2.532-7.13-4.381-10.391c2.745-3.927,4.381-8.685,4.381-13.839
C382.837,10.843,371.985,0,358.612,0H81.106c-13.38,0-24.219,10.848-24.219,24.225c0,6.695,2.708,12.752,7.107,17.141
    c-1.806,3.198-3.299,6.604-4.272,10.197L27.299,171.596c-4.389,16.251,1.987,29.967,14.479,33.234v237.717h361.037V200.933
    C413.891,196.735,419.39,183.796,415.264,168.488z M311.258,68.569l27.398,101.416c0.421,1.579,1.051,3.092,1.652,4.61
    c-12.236,20.033-30.014,28.733-49.385,23.915c-17.005-4.219-28.87-17.269-29.127-26.525V73.243c0-1.598-0.241-3.139-0.477-4.673
    H311.258z M103.908,173.098l28.234-104.529h47.541c-0.241,1.535-0.476,3.075-0.476,4.673V173.84l-0.061-0.03
    c-11.304,21.382-28.776,30.925-47.913,26.17c-15.863-3.934-26.922-16.183-26.922-24.706h-1.193
    C103.371,174.54,103.705,173.845,103.908,173.098z M300.752,417.874H105.97v-77.91h34.955c3.35-7.561,10.891-12.849,19.699-12.849
    c8.794,0,16.345,5.288,19.689,12.849h71.141c1-10.977,10.128-19.601,21.367-19.601c11.229,0,20.361,8.624,21.356,19.601h6.578
    v77.91H300.752z M146.076,311.915c0-8.384,6.807-15.188,15.195-15.188s15.189,6.805,15.189,15.188c0,8.396-6.801,15.2-15.189,15.2
    S146.076,320.311,146.076,311.915z M258.272,305.163c0-8.384,6.802-15.191,15.189-15.191c8.39,0,15.192,6.808,15.192,15.191
    c0,8.393-6.803,15.2-15.192,15.2C265.074,320.363,258.272,313.556,258.272,305.163z M384.119,423.85h-23.893V266.213H85.977V423.85
    h-25.5V205.851l5.489,0.106c12.99,0.263,26.539-9.498,33.877-23.064c4.192,10.142,15.936,19.68,29.899,23.145
    c2.726,0.675,6.534,1.337,11,1.337c11.003,0,25.98-4.047,38.511-21.787c0.236,16.906,14.052,24.52,31.12,24.52h20.256
    c14.72,0,26.972-10.235,30.244-23.953c6.029,8.292,16.558,15.436,28.558,18.408c2.917,0.727,7.004,1.434,11.781,1.434
    c12.088,0,28.635-4.578,42.273-24.818c7.483,12.832,20.562,21.91,33.108,21.665l7.526-0.146V423.85z"/>
</g>
</svg>
</div>
                       
                        </div>
                    </div>
                    <div class="w-full h-[250px] max-lg:h-[190px] rounded-[20px] bg-[url('{{asset('/img/6.jpg')}}')]  bg-center bg-no-repeat bg-cover flex flex-col justify-end overflow-hidden">
                        <div class="w-full h-[130px] max-lg:h-[85px] flex  down_hero rounded-[15px] p-3 max-lg:p-1 items-center justify-center ">
                             <div class="w-[20%]  flex items-center justify-center">
                            <a href = "#" class="w-[50px] h-[50px] bg-[#D99A16] max-lg:w-[40px] max-lg:h-[40px] rounded-full flex items-center justify-center mt-5">
                        <svg class = "size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z"/></svg>
                            </a>
                        </div>
                        <div class="w-[60%] flex flex-col gap-2 text-white max-lg:justify-center items-start">
                            <span class = "text-[20px] max-lg:text-[18px] lg:text-nowrap">کارخانه های تولیدی ها</span>
                            <span class = "text-[18px] max-lg:text-[15px] text-gray-400">ترازو های صنعتی و دقیق</span>
                        </div>
                        <div class="w-[20%] flex items-center justify-center">
<xml version="1.0" encoding="utf-8">

<svg class = "size-11 fill-white max-lg:size-10" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
 width="800px" height="800px" viewBox="0 0 24 24" enable-background="new 0 0 24 24" xml:space="preserve">
<path d="M4,18v2h4v-2H4 M4,14v2h10v-2H4 M10,18v2h4v-2H10 M16,14v2h4v-2H16 M16,18v2h4v-2H16 M2,22V8l5,4V8l5,4V8l5,4l1-10h3l1,10
v10H2z"/>
<rect fill="none" width="24" height="24"/>
</svg>
</div>
                       
                        </div>
                    </div>
                    <div class="w-full h-[250px] max-lg:h-[190px] rounded-[20px] bg-[url('{{asset('/img/5.png')}}')]  bg-center bg-no-repeat bg-cover flex flex-col justify-end overflow-hidden">
                        <div class="w-full h-[130px] max-lg:h-[85px] flex  down_hero rounded-[15px] p-3 max-lg:p-1 items-center justify-center ">
                             <div class="w-[20%]  flex items-center justify-center">
                            <a href = "#" class="w-[50px] h-[50px] bg-[#D99A16] max-lg:w-[40px] max-lg:h-[40px] rounded-full flex items-center justify-center mt-5">
                        <svg class = "size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z"/></svg>
                            </a>
                        </div>
                        <div class="w-[60%] flex flex-col gap-2 text-white max-lg:justify-center items-start">
                            <span class = "text-[20px] max-lg:text-[18px] lg:text-nowrap">صنایع غذایی و رستوران ها</span>
                            <span class = "text-[18px] max-lg:text-[15px] text-gray-400">ترازوهای اشپزخانه و صنعتی</span>
                        </div>
                        <div class="w-[20%] flex items-center justify-center">
                            <svg class = "size-11 fill-white max-lg:size-10" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg" fill="#ffff" stroke="#0000"> <g id="SVGRepo_bgCarrier" stroke-width="0"/> <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"/> <g id="SVGRepo_iconCarrier"> <title>ionicons-v5-p</title> <path d="M57.49,47.74,425.92,416.17a37.28,37.28,0,0,1,0,52.72h0a37.29,37.29,0,0,1-52.72,0l-90-91.55A32,32,0,0,1,274,354.91v-5.53a32,32,0,0,0-9.52-22.78l-11.62-10.73a32,32,0,0,0-29.8-7.44h0A48.53,48.53,0,0,1,176.5,295.8L91.07,210.36C40.39,159.68,21.74,83.15,57.49,47.74Z" style="fill:white;stroke:#0000;stroke-linejoin:round;stroke-width:32px"/> <path d="M400,32l-77.25,77.25A64,64,0,0,0,304,154.51v14.86a16,16,0,0,1-4.69,11.32L288,192" style="fill:white;stroke:white;stroke-linecap:round;stroke-linejoin:round;stroke-width:32px"/> <path d="M320,224l11.31-11.31A16,16,0,0,1,342.63,208h14.86a64,64,0,0,0,45.26-18.75L480,112" style="fill:white;stroke:white;stroke-linecap:round;stroke-linejoin:round;stroke-width:32px"/> <line x1="440" y1="72" x2="360" y2="152" style="fill:white;stroke:white;stroke-linecap:round;stroke-linejoin:round;stroke-width:32px"/> <path d="M200,368,100.28,468.28a40,40,0,0,1-56.56,0h0a40,40,0,0,1,0-56.56L128,328" style="fill:white;stroke:#0000;stroke-linecap:round;stroke-linejoin:round;stroke-width:32px"/> </g> </svg>
                            </div>
                        </div>
                    </div>
                    <div class="w-full h-[250px] max-lg:h-[190px] rounded-[20px] bg-[url('{{asset('/img/1.png')}}')]  bg-center bg-no-repeat bg-cover flex flex-col justify-end overflow-hidden">
                        <div class="w-full h-[130px] max-lg:h-[85px] flex  down_hero rounded-[15px] p-3 max-lg:p-1 items-center justify-center ">
                             <div class="w-[20%]  flex items-center justify-center">
                            <a href = "#" class="r-go w-[50px] h-[50px] bg-[#D99A16] max-lg:w-[40px] max-lg:h-[40px] rounded-full flex items-center justify-center mt-5">
                        <svg class = "size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z"/></svg>
                            </a>
                        </div>
                        <div class="w-[60%] flex flex-col gap-2 text-white max-lg:justify-center items-start">
                            <span class = "text-[20px] max-lg:text-[18px] lg:text-nowrap">انبار ها و مراکز توزیع</span>
                            <span class = "text-[18px] max-lg:text-[15px] text-gray-400">ترازوهای بالت و باسکول</span>
                        </div>
                        
                        <div class="w-[20%] flex items-center justify-center">
    
                          <xml version="1.0" encoding="utf-8">
    <svg class = "size-11 fill-white max-lg:size-10" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M15.5777 3.38197L17.5777 4.43152C19.7294 5.56066 20.8052 6.12523 21.4026 7.13974C22 8.15425 22 9.41667 22 11.9415V12.0585C22 14.5833 22 15.8458 21.4026 16.8603C20.8052 17.8748 19.7294 18.4393 17.5777 19.5685L15.5777 20.618C13.8221 21.5393 12.9443 22 12 22C11.0557 22 10.1779 21.5393 8.42229 20.618L6.42229 19.5685C4.27063 18.4393 3.19479 17.8748 2.5974 16.8603C2 15.8458 2 14.5833 2 12.0585V11.9415C2 9.41667 2 8.15425 2.5974 7.13974C3.19479 6.12523 4.27063 5.56066 6.42229 4.43152L8.42229 3.38197C10.1779 2.46066 11.0557 2 12 2C12.9443 2 13.8221 2.46066 15.5777 3.38197Z" stroke="#1C274C" stroke-width="1.5" stroke-linecap="round"/>
    <path d="M21 7.5L17 9.5M12 12L3 7.5M12 12V21.5M12 12C12 12 14.7426 10.6287 16.5 9.75C16.6953 9.65237 17 9.5 17 9.5M17 9.5V13M17 9.5L7.5 4.5" stroke="#1C274C" stroke-width="1.5" stroke-linecap="round"/>
    </svg>
    </div>
                    </div>
                    </div>
                    <div class="w-full h-[250px] max-lg:h-[190px] rounded-[20px] bg-[url('{{asset('/img/3.png')}}')]  bg-center bg-no-repeat bg-cover flex flex-col justify-end overflow-hidden">
                        <div class="w-full h-[130px] max-lg:h-[85px] flex  down_hero rounded-[15px] p-3 max-lg:p-1 items-center justify-center ">
                             <div class="w-[20%]  flex items-center justify-center">
                            <a href = "#" class="w-[50px] h-[50px] bg-[#D99A16] max-lg:w-[40px] max-lg:h-[40px] rounded-full flex items-center justify-center mt-5">
                        <svg class = "size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z"/></svg>
                            </a>
                        </div>
                            <div class="w-[60%] flex flex-col gap-2 text-white max-lg:justify-center items-start">
                        <span class = "text-[20px] max-lg:text-[18px] lg:text-nowrap">کشاورزی و دامداری</span>
                        <span class = "text-[18px] max-lg:text-[15px] text-gray-400">ترازوهای محصولا ت کشاورزی</span>
                    </div>
                            <div class="w-[20%] flex items-center justify-center">

                              <xml version="1.0" encoding="utf-8">

<svg class = "size-11 fill-white max-lg:size-10" version="1.0" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
	 viewBox="0 0 64 64" enable-background="new 0 0 64 64" xml:space="preserve">
<g>
	<path  d="M34.929,7.629c-0.205-0.513-0.787-0.763-1.297-0.557c-0.513,0.203-0.764,0.784-0.562,1.297
		c0.019,0.047,1.84,4.804-0.032,11.356c0,0-0.001,0.007-0.001,0.011c-1.215,1.103-2.459,2.271-3.744,3.557
		c-1.357,1.357-2.591,2.671-3.745,3.948c0.998-9.183-0.498-16.128-0.571-16.458c-0.12-0.539-0.654-0.876-1.193-0.76
		c-0.539,0.12-0.879,0.654-0.76,1.193c0.019,0.086,1.823,8.469,0.13,18.763c-2.26,2.695-4.05,5.14-5.464,7.261
		c0.709-7.9-0.644-14.145-0.713-14.457c-0.12-0.539-0.65-0.886-1.193-0.759c-0.539,0.119-0.879,0.653-0.76,1.192
		c0.02,0.087,1.885,8.75,0.048,18.297c-1.383,2.488-1.953,3.988-2.01,4.141c-0.19,0.518,0.074,1.092,0.592,1.283
		C13.768,46.979,13.885,47,14,47c0.406,0,0.788-0.25,0.938-0.653c0.013-0.034,0.5-1.302,1.684-3.468
		c10.438-2.726,19.995,0.051,20.092,0.079C36.809,42.986,36.905,43,37,43c0.431,0,0.828-0.28,0.958-0.714
		c0.158-0.528-0.142-1.085-0.671-1.244C36.897,40.924,28.2,38.391,18,40.506c1.416-2.316,3.406-5.218,6.108-8.52
		c0.052-0.006,0.104-0.008,0.154-0.021c10.595-2.889,21.367-0.029,21.475,0C45.825,31.988,45.913,32,46,32
		c0.44,0,0.844-0.292,0.965-0.737c0.145-0.533-0.169-1.082-0.702-1.228c-0.425-0.116-9.801-2.598-20.012-0.576
		c1.341-1.524,2.814-3.109,4.456-4.752c1.41-1.41,2.777-2.693,4.103-3.88c6.452-1.649,12.852,0.116,12.916,0.135
		C47.817,20.987,47.909,21,48,21c0.436,0,0.836-0.287,0.961-0.727c0.151-0.53-0.155-1.083-0.687-1.235
		c-0.239-0.067-4.9-1.367-10.473-0.779c8.531-7.021,14.472-9.294,14.545-9.321c0.518-0.191,0.782-0.767,0.591-1.284
		c-0.191-0.519-0.766-0.779-1.283-0.592c-0.326,0.12-6.805,2.58-16.068,10.431C36.527,11.735,35.004,7.816,34.929,7.629z"/>
	<path  d="M60.893,1.549c-0.136-0.269-0.386-0.462-0.679-0.525c-2.98-0.652-6.97-0.982-11.856-0.982
		c-4.922,0-10.564,0.353-15.481,0.967C17.641,2.912,7,13.601,7,27v18.678L3.103,60.225c-0.428,1.598,0.523,3.244,2.122,3.674
		c1.598,0.426,3.245-0.525,3.673-2.121L11.25,53H31c14.337,0,26-11.663,26-26c0-6.663,0-15.788,3.914-24.594
		C61.036,2.132,61.028,1.816,60.893,1.549z M6.966,61.26c-0.143,0.532-0.691,0.849-1.224,0.707
		c-0.534-0.145-0.851-0.691-0.708-1.225l2.552-9.686c0.405,0.672,0.998,1.212,1.712,1.55L6.966,61.26z M55,27
		c0,13.233-10.767,24-24,24H11c-1.104,0-2-0.896-2-2v-1V27C9,14.641,18.92,4.769,33.124,2.992
		c4.839-0.604,10.391-0.951,15.233-0.951c4.048,0,7.553,0.242,10.238,0.705C55,11.565,55,20.443,55,27z"/>
</g>
</svg>
</div>
                
                       
                        </div>
                    </div>
                    <div class="w-full h-[250px] max-lg:h-[190px] rounded-[20px] bg-[url('{{asset('/img/8.jpg')}}')]  bg-center bg-no-repeat bg-cover flex flex-col justify-end overflow-hidden">
                        <div class="w-full h-[130px] max-lg:h-[85px] flex  down_hero rounded-[15px] p-3 max-lg:p-1 items-center justify-center ">
                             <div class="w-[20%]  flex items-center justify-center">
                            <a href = "#" class="w-[50px] h-[50px] bg-[#D99A16] max-lg:w-[40px] max-lg:h-[40px] rounded-full flex items-center justify-center mt-5">
                        <svg class = "size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z"/></svg>
                            </a>
                        </div>
                                  <div class="w-[60%] flex flex-col gap-2 text-white max-lg:justify-center items-start">
                        <span class = "text-[20px] max-lg:text-[18px] lg:text-nowrap">حمل و نقل و لجستیک</span>
                        <span class = "text-[18px] max-lg:text-[15px] text-gray-400">باسکول و ترازوهای جاده ای</span>
                    </div>
                        <div class="w-[20%] flex items-center justify-center">
                            <svg class = "size-11 fill-white max-lg:size-10" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
	                            viewBox="0 0 512 512" xml:space="preserve">
                                <g>
	                            <g>
		                        <circle cx="139.636" cy="384" r="11.636"/>
	                            </g>
                                </g>
                                <g>
	                            <g>
		<circle cx="407.273" cy="384" r="11.636"/>
	</g>
</g>
<g>
	<g>
		<path d="M498.036,262.982l-34.909-25.6l-33.745-101.236c-1.164-4.655-5.818-8.145-10.473-8.145H314.182
			c-6.982,0-11.636,4.655-11.636,11.636v232.727H196.655c-5.818-26.764-29.091-46.545-57.018-46.545
			c-27.927,0-51.2,19.782-57.018,46.545H34.909c-6.982,0-11.636-4.655-11.636-11.636v-256c0-6.982,4.655-11.636,11.636-11.636
			h267.636c0,6.982,4.655,11.636,11.636,11.636s11.636-4.655,11.636-11.636V81.455c0-6.982-4.655-11.636-11.636-11.636H34.909
			C15.127,69.818,0,84.945,0,104.727v256c0,19.782,15.127,34.909,34.909,34.909h47.709c5.818,26.764,29.091,46.545,57.018,46.545
			c27.927,0,51.2-19.782,57.018-46.545h117.527c6.982,0,11.636-4.655,11.636-11.636V151.273h84.945l26.764,81.455h-23.273
			l3.491-6.982c2.327-5.818,0-12.8-4.655-15.127c-5.818-2.327-12.8,0-15.127,4.655l-9.309,17.455h-27.927
			c-6.982,0-11.636,4.655-11.636,11.636S353.745,256,360.727,256h89.6l33.745,25.6c3.491,2.327,4.655,5.818,4.655,9.309v69.818
			c0,6.982-4.655,11.636-11.636,11.636h-12.8c-5.818-26.764-29.091-46.545-57.018-46.545c-32.582,0-58.182,25.6-58.182,58.182
			c0,32.582,25.6,58.182,58.182,58.182c27.927,0,51.2-19.782,57.018-46.545h12.8c19.782,0,34.909-15.127,34.909-34.909v-69.818
			C512,280.436,507.345,269.964,498.036,262.982z M139.636,418.909c-19.782,0-34.909-15.127-34.909-34.909
			c0-19.782,15.127-34.909,34.909-34.909c19.782,0,34.909,15.127,34.909,34.909C174.545,403.782,159.418,418.909,139.636,418.909z
			 M407.273,418.909c-19.782,0-34.909-15.127-34.909-34.909c0-19.782,15.127-34.909,34.909-34.909
			c19.782,0,34.909,15.127,34.909,34.909C442.182,403.782,427.055,418.909,407.273,418.909z"/>
	</g>
</g>
<g>
	<g>
		<path d="M267.636,279.273H58.182c-6.982,0-11.636,4.655-11.636,11.636s4.655,11.636,11.636,11.636h209.455
			c6.982,0,11.636-4.655,11.636-11.636S274.618,279.273,267.636,279.273z"/>
	</g>
</g>
</svg>
</div>
              
                       
                        </div>
                    </div>
                   
                </div>
            </div>
       </section> 
       {{-- CATEGORIES --}}
        @if(count($categories) > 0)
        <section id="category" class="py-7 w-full sm:py-9 lg:py-10">
            <div class="w-11/12 mx-auto">

                <div class="flex items-center gap-3 mb-5 sm:mb-6">
                    <span class="w-8 sm:w-11 h-1 rounded-full bg-[#FBC830]"></span>
                    <h2 class="sm:text-xl lg:text-2xl font-black text-[#0E2E48]">
                        دسته‌بندی محصولات
                    </h2>
                </div>

                {{-- Categories --}}
                <div
                    class="flex gap-3 overflow-x-auto pb-4 snap-x snap-mandatory
                    sm:gap-4
                    lg:grid lg:grid-cols-4 lg:gap-5 lg:overflow-visible lg:pb-0
                    overflow-y-auto
              [&::-webkit-scrollbar]:h-1.5
              [&::-webkit-scrollbar-thumb]:bg-[#0E2E48]
              [&::-webkit-scrollbar-thumb]:rounded-full">

                    @foreach ($categories as $cat)
                        @if ($cat->title != 'بدون دسته بندی')
                            <a href="{{ route('category.relatedProducts', $cat->id) }}"
                                class="nf-tile group flex w-[65%] shrink-0 snap-start h-[200px]
                               flex-col overflow-hidden rounded-2xl border border-[#E2E8F0]
                               bg-white transition duration-300 hover:-translate-y-1
                               hover:shadow-lg hover:shadow-[#0E2E48]/10
                               sm:w-[45%] sm:h-[250px]
                               lg:w-auto lg:shrink">

                                <div class="relative min-h-0 flex-1 overflow-hidden bg-[#F1F5F9]">
                                    <img src="{{ asset('storage/' . ($cat->image ?? 'default.png')) }}" alt="{{ $cat->title }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                </div>

                                <div
                                    class="nf-over flex shrink-0 items-center justify-between gap-2 px-4 py-4">
                                    <h3 class="truncate text-xs sm:text-sm font-bold text-[#0E2E48]">
                                        {{ $cat->title }}
                                    </h3>

                                    <span
                                        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#0E2E48] text-white transition group-hover:-translate-x-1">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <path d="M19 12H5M12 19l-7-7 7-7" />
                                        </svg>
                                    </span>
                                </div>

                            </a>
                        @endif
                    @endforeach

                </div>
            </div>
        </section>
        @endif
        {{-- PRODUCTS --}}
        @if(count($newProducts) > 0)
        <section id="products" class="w-full py-12 lg:py-16">

            <div class="w-11/12 mx-auto">

                <div class="w-full flex items-end justify-between mb-5 max-lg:flex-col">
            <div class="w-full flex flex-col  items-center  lg:pr-50">
                <div class="r-h flex gap-3 text-nowrap text-[40px] max-lg:text-[30px] text-[#0E2E48] items-center justify-center font-bold">
                    <div class="w-[130px] max-lg:w-[50px] h-1 bg-[#FBC830]"></div>
                    <span>محصولات پر فروش</span>
                    <div class="w-[130px] max-lg:w-[50px] h-1 bg-[#FBC830]"></div>
                </div>
                <span class = "r-sub text-[18px] text-gray-600 text-nowrap max-lg:text-[16px]">محصولات منتخب با بهترین کیفیت و قیمت مناسب</span>
            </div>
            <div class="w-60 text-nowrap h-10 flex items-center justify-center gap-2 max-lg:self-center border-[#FBC830] border-3 rounded-full bg-white max-lg:mt-4">
                <span>مشاهده همه محصولات</span>
                <svg class = "size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path d="M47 239c-9.4 9.4-9.4 24.6 0 33.9L207 433c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9L97.9 256 241 113c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0L47 239z"/></svg>
            </div>
        </div>
            {{-- Products Grid --}}
                <div
                    class="flex gap-4 overflow-x-auto pb-4 snap-x snap-mandatory
                    overflow-y-auto
                    [&::-webkit-scrollbar]:h-1.5
                    [&::-webkit-scrollbar-thumb]:bg-[#0E2E48]
                    [&::-webkit-scrollbar-thumb]:rounded-full
                    md:grid md:grid-cols-3 md:gap-4 md:overflow-visible md:pb-0
                    lg:grid-cols-5 lg:gap-5">

                    @foreach ($newProducts as $product)
                        @php
                            $defaultValueIds = $product->default_value_ids ?? [];

                            $defaultFeatureValueId = !empty($defaultValueIds) ? end($defaultValueIds) : null;

                            // قیمت‌ها و موجودی (برای محصول ساده: خود محصول)
                            $displayPrimaryPrice = $product->primary_price;
                            $displaySpecialPrice = $product->secondary_price;
                            $displayThirdPrice = $product->third_price;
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
                                $displayThirdPrice = $defaultLeaf['third_price'] ?? null;
                                $displayCount = $defaultLeaf['count'] ?? 0;
                            }

                            // محصول متغیر بدون ترکیب پیش‌فرض: قیمتش مشخص نیست و مستقیم قابل خرید نیست
                            $needsSelection = !empty($featureTree) && !$defaultLeaf;

                            // قیمت نهایی قابل پرداخت
                            $hasThirdPrice = $displayThirdPrice !== null && $displayThirdPrice !== '';
                            $isFreeByThirdPrice = $hasThirdPrice && (float) $displayThirdPrice === 0.0;
                            $displayFinalPrice = $hasThirdPrice
                                ? (float) $displayThirdPrice
                                : (((float) $displaySpecialPrice > 0) ? $displaySpecialPrice : $displayPrimaryPrice);
                            $needsPriceInquiry = !$hasThirdPrice && (float) $displayFinalPrice <= 0;
                            // قیمت اصلی هر وقت قیمت ویژه (حتی رایگان) کمتر از آن باشد خط می‌خورد
                            $hasDiscountedPrice = !$needsPriceInquiry && (float) $displayPrimaryPrice > 0 && (float) $displayFinalPrice < (float) $displayPrimaryPrice;
                        @endphp

                        <div class="products nf-product group flex flex-col h-full min-w-0
                            w-[65%] shrink-0 snap-start
                            md:w-auto md:shrink
                            bg-[#FFFFFF] rounded-[22px] border border-[#E2E8F0]
                            p-3 shadow-sm hover:shadow-xl hover:-translate-y-1
                            transition duration-300"
                            data-product-id="{{ $product->id }}">

                            {{-- Product Image + Favorite --}}
                            <div class="relative">
                                @if ($hasThirdPrice && $hasDiscountedPrice)
                                    <span class="absolute top-2 right-2 z-10 inline-flex items-center gap-1.5 rounded-full border border-amber-200/90 bg-gradient-to-l from-amber-500 to-orange-400 px-3 py-1.5 text-[11px] font-black text-white shadow-lg shadow-amber-900/20 ring-2 ring-white/80">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="m12 2 2.35 6.65L21 11l-6.65 2.35L12 20l-2.35-6.65L3 11l6.65-2.35L12 2Z" />
                                            <path d="m19 15 .9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9L19 15Z" />
                                        </svg>
                                        تخفیف ویژه
                                    </span>
                                @endif
                                <a href="{{ route('product.show', $product->id) }}">
                                    <div class="overflow-hidden rounded-[15px] bg-[#F1F5F9]">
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
                                <h3 class="font-bold text-sm mt-4 text-center line-clamp-1 text-[#0E2E48]">
                                    {{ $product->title }}
                                </h3>
                                <h4 class="mt-2 text-center text-xs leading-6 text-[#777267] line-clamp-2 min-h-[48px]">
                                    {{ $product->summary }}
                                </h4>
                            </a>

                            {{-- Price --}}
                            {{-- Price --}}
                            <div class="flex flex-wrap justify-center items-center gap-2 mt-4 min-h-8">

                                @if ($isFreeByThirdPrice)
                                    @if ($hasDiscountedPrice)
                                        <del class="text-xs text-gray-400">{{ number_format($displayPrimaryPrice) }}</del>
                                    @endif
                                    <span class="font-black text-emerald-700 text-sm">رایگان</span>
                                @elseif ($needsPriceInquiry)
                                    {{-- متن «جهت استعلام قیمت» فقط یک بار و روی دکمه نمایش داده می‌شود --}}
                                @elseif ($hasDiscountedPrice)
                                    <del class="text-xs text-gray-400">{{ number_format($displayPrimaryPrice) }}</del>
                                    <span class="font-black text-[#0E2E48] text-sm">
                                        {{ number_format($displayFinalPrice) }} <span class="text-xs">تومان</span>
                                    </span>
                                @else
                                    <span class="font-black text-[#0E2E48] text-sm">
                                        {{ number_format($displayFinalPrice) }} <span class="text-xs">تومان</span>
                                    </span>
                                @endif

                            </div>

                            {{-- Add To Cart --}}
                            <div class="addToCartBtns mt-auto h-11 shrink-0" data-product-id="{{ $product->id }}"
                                data-count="{{ $displayCount }}" data-value-ids='@json($defaultValueIds)'
                                data-feature-value-id="{{ $defaultFeatureValueId }}"
                                data-selected-features='@json($defaultSelectedFeatures)'
                                data-original-price="{{ $displayPrimaryPrice }}"
                                data-special-price="{{ $displaySpecialPrice }}"
                                data-third-price="{{ $displayThirdPrice }}">

                                @if ($needsSelection)
                                    {{-- محصول متغیر بدون ترکیب پیش‌فرض: قیمت و موجودی بعد از انتخاب ویژگی مشخص می‌شود --}}
                                    <a href="{{ route('product.show', $product->id) }}"
                                        class="flex w-full h-full items-center justify-center rounded-xl bg-gray-100 text-xs font-bold text-gray-600">
                                        انتخاب ویژگی
                                    </a>
                                @elseif ($needsPriceInquiry)
                                    <a href="tel:{{ $setting['footerPhone'] ?? '' }}"
                                        class="flex w-full h-full items-center justify-center rounded-xl bg-gray-100 text-xs font-bold text-gray-600">
                                        استعلام قیمت
                                    </a>
                                @elseif ((int) $displayCount < 1)
                                    <button type="button" disabled
                                        class="flex w-full h-full items-center justify-center rounded-xl bg-gray-100 text-xs font-bold text-gray-400 cursor-not-allowed">
                                        ناموجود
                                    </button>
                                @else
                                    <button type="button" onclick="addToCart(this)"
                                        class="w-full h-full flex items-center justify-center gap-2 nf-gold text-xs rounded-xl transition cursor-pointer">

                                        <span class="font-bold">افزودن به سبد خرید</span>

                                        {{-- <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.7"
                                            viewBox="0 0 24 24">

                                            <path d="M3 3h2l2.5 12.5a2 2 0 002 1.5h8.8a2 2 0 002-1.6L22 8H6" />

                                        </svg> --}}

                                    </button>
                                @endif

                            </div>

                        </div>
                    @endforeach

                </div>

            </div>

        </section>
        @endif


        <section  class = "w-11/12 mx-auto justify-center mt-10">
                <div class="r-ban w-full relative flex bg-[url('{{asset('/img/file_00000000e7948243afb2f2c8987fa0cb.png')}}')]  p-6 overflow-hidden rounded-[15px] px-20 bg-center bg-cover max-lg:p-5 max-lg:flex-col max-lg:gap-5">
                    <div class="absolute w-[10px] h-[200px] bg-[#F8C028] left-0 rotate-30 -top-10"></div>
                    <div class="absolute w-[10px] h-[200px] bg-[#F8C028] right-3 rotate-30 -bottom-10 -z-10"></div>
                   

                    <div class="w-[30%] flex flex-col   gap-8 justify-center max-lg:hidden ">
                        <div class="w-[80%]  flex items-start justify-end  gap-7">
                            <div class="flex w-[60px] h-[60px] rounded-full border border-[#F8C028] items-center justify-center">                            
                            <svg class = "size-8 fill-[#F8C028] " viewBox="0 0 17 17" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" >
                                
                                <g id="SVGRepo_bgCarrier" stroke-width="0"/>
                                
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"/>
                                
                                <g id="SVGRepo_iconCarrier"> <path d="M15.668 6.017c-0.957-3.557-3.863-6.017-7.168-6.017-3.295 0-6.212 2.464-7.168 6.017-0.747 0.082-1.332 0.712-1.332 1.483v4c0 0.625 0.382 1.16 0.924 1.385 0.194 1.747 1.663 3.115 3.461 3.115h2.707c0.207 0.581 0.757 1 1.408 1h3c0.827 0 1.5-0.673 1.5-1.5s-0.673-1.5-1.5-1.5h-3c-0.651 0-1.201 0.419-1.408 1h-2.707c-1.208 0-2.217-0.86-2.449-2h1.064v-1h1v-5h-1v-1h-0.606c0.913-2.961 3.352-5 6.106-5 2.762 0 5.193 2.037 6.106 5h-0.606v1h-1v5h1v1h1.506c0.824 0 1.494-0.673 1.494-1.5v-4c0-0.771-0.585-1.401-1.332-1.483zM8.5 15h3c0.275 0 0.5 0.224 0.5 0.5s-0.225 0.5-0.5 0.5h-3c-0.275 0-0.5-0.224-0.5-0.5s0.225-0.5 0.5-0.5zM2 12h-0.506c-0.272 0-0.494-0.224-0.494-0.5v-4c0-0.276 0.222-0.5 0.494-0.5h0.506v5zM16 11.5c0 0.276-0.222 0.5-0.494 0.5h-0.506v-5h0.506c0.272 0 0.494 0.224 0.494 0.5v4z" fill="#F8C028"/> </g>
                                
                            </svg>
                            </div>
                            <div class="flex flex-col gap-2">
                                <span class = "text-[22px] text-[#F8C028]">پشتیبانی واقعی</span>
                                <span class = "text-gray-600 text-[16px]">پاسخگویی سریع و دقیق</span>
                            </div>
                        </div>
                        <div class="w-[80%] h-[1px] bg-slate-600"></div>

                        <div class="w-[80%]  flex items-start justify-end  gap-7">
                            <div class="flex w-[60px] h-[60px] rounded-full border border-[#F8C028] items-center justify-center">
                                <svg class = "size-8 fill-[#F8C028] " xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M288.8 81.7c3.5-12.8 16.7-20.3 29.5-16.8s20.3 16.7 16.8 29.5l-4.5 16.4c-5.5 20.2-13.9 39.3-24.7 56.9c-3.1 4.9-3.2 11.1-.4 16.2s8.2 8.2 14 8.2H448c17.7 0 32 14.3 32 32c0 11.3-5.9 21.3-14.8 27c-7.2 4.6-9.5 13.9-5.3 21.3c2.6 4.6 4.1 10 4.1 15.7c0 12.4-7 23.1-17.3 28.5c-4.2 2.2-7.3 6.1-8.3 10.8s.1 9.5 3 13.2c4.2 5.4 6.7 12.2 6.7 19.5c0 14.2-9.2 26.3-22.1 30.4c-7.8 2.5-12.4 10.6-10.7 18.6c.5 2.2 .7 4.5 .7 6.9c0 17.7-14.3 32-32 32H294.5c-15.8 0-31.2-4.7-44.4-13.4l-38.5-25.7c-9-6-16.6-13.7-22.4-22.6c-4.9-7.4-14.8-9.4-22.2-4.6s-9.4 14.8-4.6 22.2c8.1 12.3 18.7 23.1 31.4 31.6l38.5 25.7c18.4 12.3 40 18.8 62.1 18.8H384c35.3 0 64-28.7 64-64l0-.6c19.1-11.1 32-31.7 32-55.4c0-8.7-1.8-17.1-4.9-24.7C487.9 323.6 496 306.8 496 288c0-6.5-1-12.8-2.8-18.7C504.8 257.7 512 241.7 512 224c0-35.3-28.7-64-64-64H346.4c6.2-13.1 11.3-26.7 15.1-40.9l4.5-16.4c8.1-29.8-9.5-60.6-39.3-68.8s-60.6 9.5-68.8 39.3l-4.5 16.4c-8.9 32.6-29.6 60.8-58.2 79l-3.1 2c-11.8 7.5-21.7 17.1-29.5 28.2c-5.1 7.2-3.3 17.2 4 22.3s17.2 3.3 22.3-4c5.4-7.7 12.2-14.4 20.4-19.5l3.1-2c35.3-22.4 60.9-57.2 71.9-97.5l4.5-16.4zM32 224H96V448H32V224zM0 224V448c0 17.7 14.3 32 32 32H96c17.7 0 32-14.3 32-32V224c0-17.7-14.3-32-32-32H32c-17.7 0-32 14.3-32 32z"/></svg>
                            </div>
                            <div class="flex flex-col gap-2">
                                <span class = "text-[22px] text-[#F8C028]">پشتیبانی واقعی</span>
                                <span class = "text-gray-600 text-[16px]">پاسخگویی سریع و دقیق</span>
                            </div>
                        </div>
                        <div class="w-[80%] h-[1px] bg-slate-600"></div>
                        <div class="w-[80%]  flex items-start justify-end  gap-7">
                            <div class="flex w-[60px] h-[60px] rounded-full border border-[#F8C028] items-center justify-center">
                                <xml version="1.0" encoding="utf-8">
                                    <svg class = "size-8 fill-[#F8C028] " viewBox="0 0 32 32" version="1.1" xmlns="http://www.w3.org/2000/svg">
                                        <title>award</title>
                                        <path d="M28.641 26.578l-3.799-6.364c1.805-2.055 2.907-4.767 2.907-7.736 0-6.489-5.26-11.749-11.749-11.749s-11.749 5.26-11.749 11.749c0 2.943 1.082 5.633 2.87 7.695l-0.012-0.015-3.832 6.422c-0.111 0.183-0.176 0.404-0.176 0.64 0 0.691 0.56 1.251 1.251 1.251 0.071 0 0.14-0.006 0.207-0.017l-0.007 0.001 2.602-0.426 0.947 2.426c0.175 0.44 0.581 0.753 1.065 0.791l0.004 0c0.032 0.002 0.063 0.004 0.095 0.004 0.46-0 0.863-0.249 1.080-0.619l0.003-0.006 3.775-6.54c0.562 0.1 1.212 0.16 1.875 0.165l0.004 0c0.64-0.005 1.263-0.060 1.87-0.162l-0.069 0.010 3.769 6.526c0.22 0.376 0.622 0.625 1.082 0.625h0c0.031 0 0.063-0.002 0.094-0.004 0.488-0.037 0.896-0.35 1.067-0.783l0.003-0.008 0.947-2.426 2.602 0.426c0.060 0.010 0.129 0.016 0.2 0.016 0.691 0 1.251-0.56 1.251-1.251 0-0.236-0.065-0.457-0.179-0.645l0.003 0.006zM9.48 27.123l-0.369-0.945c-0.193-0.469-0.647-0.793-1.177-0.793-0.067 0-0.132 0.005-0.196 0.015l0.007-0.001-0.947 0.156 2.181-3.655c0.765 0.581 1.638 1.084 2.572 1.47l0.078 0.029zM6.75 12.5c0-5.109 4.141-9.25 9.25-9.25s9.25 4.141 9.25 9.25c0 5.109-4.141 9.25-9.25 9.25v0c-5.106-0.006-9.244-4.144-9.25-9.249v-0.001zM24.168 25.396c-0.060-0.010-0.129-0.016-0.199-0.016-0.527 0-0.978 0.326-1.163 0.787l-0.003 0.008-0.369 0.945-2.135-3.697c1.016-0.408 1.894-0.905 2.693-1.502l-0.031 0.022 2.155 3.609zM16 4.75c-4.28 0-7.75 3.47-7.75 7.75s3.47 7.75 7.75 7.75c4.28 0 7.75-3.47 7.75-7.75v0c-0.005-4.278-3.472-7.745-7.75-7.75h-0zM16 17.75c-2.899 0-5.25-2.351-5.25-5.25s2.351-5.25 5.25-5.25c2.899 0 5.25 2.351 5.25 5.25v0c-0.004 2.898-2.352 5.246-5.25 5.25h-0zM18.666 10.651h-1.129l-0.349-1.072c-0.208-0.459-0.662-0.772-1.188-0.772s-0.981 0.313-1.185 0.764l-0.003 0.008-0.349 1.072h-1.128c-0 0-0 0-0 0-0.69 0-1.25 0.559-1.25 1.25 0 0.414 0.201 0.781 0.512 1.009l0.004 0.002 0.912 0.664-0.349 1.071c-0.039 0.116-0.061 0.249-0.061 0.387 0 0.69 0.56 1.25 1.25 1.25 0.276 0 0.531-0.089 0.738-0.241l-0.004 0.002 0.913-0.663 0.913 0.663c0.203 0.149 0.458 0.238 0.734 0.238 0.69 0 1.25-0.56 1.25-1.25 0-0.138-0.022-0.271-0.064-0.396l0.003 0.009-0.348-1.071 0.912-0.663c0.314-0.23 0.516-0.597 0.516-1.012 0-0.69-0.56-1.25-1.25-1.25-0 0-0 0-0 0h0z"></path>
                                    </svg>
                                </div>
                                <div class="flex flex-col gap-2">
                                    <span class = "text-[22px] text-[#F8C028]">پشتیبانی واقعی</span>
                                    <span class = "text-gray-600 text-[16px]">پاسخگویی سریع و دقیق</span>
                                </div>
                        </div>
                    </div>


                    <div class="w-[60%]  rounded-[15px] max-lg:w-full max-lg:order-last">
                        <video src="{{asset('/videos/VID_20260928_124814_328.mp4')}}" controls class="w-full max-h-90 rounded-[15px]"></video>
                    </div>
                     <div class="w-[30%] flex flex-col jus  gap-3  max-lg:w-full max-lg:items-center pr-3">
                        <div class="flex flex-col gap-3 max-lg:items-center  items-end">
                            <div class="w-[140px] h-[45px] text-[25px] flex items-center justify-center bg-[#F8C028] rounded-[25px] max-lg:w-[160px] max-lg:text-[23px] text-white">
                                <span>معرفی ما</span>
                            </div>
                            <div class="flex flex-col items-end max-lg:items-center">
                                <span class = "text-[40px] text-nowrap text-center text-[#F8C028] max-lg:text-[50px] max-lg:hidden">ویدیو معرفی</span>
                                <span class = "text-[40px] text-center text-[#002030] max-lg:text-[35px] font-bold">ترازوی حرفه ای</span>
                            </div>
                        </div>
                        <div class="flex flex-col gap-3 max-lg:items-center items-end">
                            <span class = "    text-justify text-[20px] text-gray-400 max-lg:text-[20px] max-lg:text-center">در این ویدیو با مجموع انواع ترازو خدمات و توانمندی های ما بیشتر اشنا شوید</span>
                            <div class="w-[200px] h-[50px] text-[20px] flex items-center justify-center bg-[#F8C028] rounded-[25px] gap-3  text-white max-lg:hidden">
                                <span>تماشای ویدیو</span>
                                <svg class = "size-6 fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"><path d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80V432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z"/></svg>
                            </div>
                        </div>
                    </div>

                </div>                
            </section>

     
         <section class = "w-11/12 mx-auto mt-10">
            <div class="w-full flex flex-col items-center">
                <div class="w-full flex items-center justify-center gap-2 max-lg:mx-3 ">
                    <div class="w-[50px] h-[3px] bg-[#F8C028] max-lg:w-[40px]"></div>
                    <span class = "text-[20px] max-lg:text-[17px] text-nowrap">چرا ترازوی درختی را انتخاب کنید؟</span>
                    <div class="w-[50px] h-[3px] bg-[#F8C028] max-lg:w-[40px]"></div>
                </div>
                <div class="max-w-[400px] min-w-[150px] flex flex-col gap-2 items-center ">
                    <span class = "text-[40px] max-lg:text-[30px]">کیفیت,<span class = "text-[#F8D048]">دقت</span>,اطمینان</span>
                    <p class = "text-gray-500 text-[15px] text-center max-lg:w-[300px] mb-3">ما در ترازوی درختی با تکیه بر تجربه تکنولوژی روز و پشتیبان واقعی به شما کمک میکنیم تا با اطمینان دقیق ترین اندازی گیری هارا داشته باشید</p>
                </div>
                <div class="r-why w-full flex gap-4 max-lg:grid max-lg:grid-cols-2 ">
                    <div class="w-[350px] max-lg:w-full flex flex-col gap-6 max-lg:gap-2 bg-white border-1 border-slate-100 shadow-sm p-4 items-center rounded-[15px] px-8 max-lg:p-3">
                        <div class="w-[70px] h-[70px] max-lg:w-[57px] max-lg:h-[57px] rounded-full bg-[#001020] flex items-center justify-center">
                            <!DOCTYPE svg PUBLIC "-//W3C//DTD SVG 1.1//EN" "http://www.w3.org/Graphics/SVG/1.1/DTD/svg11.dtd">
                            
                            <svg class = "size-10 max-lg:size-8" viewBox="0 0 17 17" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" fill="#F8D048">
                                
                                <g id="SVGRepo_bgCarrier" stroke-width="0"/>
                                
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"/>
                                
                                <g id="SVGRepo_iconCarrier"> <path d="M15.668 6.017c-0.957-3.557-3.863-6.017-7.168-6.017-3.295 0-6.212 2.464-7.168 6.017-0.747 0.082-1.332 0.712-1.332 1.483v4c0 0.625 0.382 1.16 0.924 1.385 0.194 1.747 1.663 3.115 3.461 3.115h2.707c0.207 0.581 0.757 1 1.408 1h3c0.827 0 1.5-0.673 1.5-1.5s-0.673-1.5-1.5-1.5h-3c-0.651 0-1.201 0.419-1.408 1h-2.707c-1.208 0-2.217-0.86-2.449-2h1.064v-1h1v-5h-1v-1h-0.606c0.913-2.961 3.352-5 6.106-5 2.762 0 5.193 2.037 6.106 5h-0.606v1h-1v5h1v1h1.506c0.824 0 1.494-0.673 1.494-1.5v-4c0-0.771-0.585-1.401-1.332-1.483zM8.5 15h3c0.275 0 0.5 0.224 0.5 0.5s-0.225 0.5-0.5 0.5h-3c-0.275 0-0.5-0.224-0.5-0.5s0.225-0.5 0.5-0.5zM2 12h-0.506c-0.272 0-0.494-0.224-0.494-0.5v-4c0-0.276 0.222-0.5 0.494-0.5h0.506v5zM16 11.5c0 0.276-0.222 0.5-0.494 0.5h-0.506v-5h0.506c0.272 0 0.494 0.224 0.494 0.5v4z" fill="#F8D048"/> </g>
                                
                            </svg>
                        </div>
                        <span class = "text-[18px] text-[#002030]  text-center">پشتیبانی واقعی</span>
                        <div class="w-full text-center  max-lg:mb-2">
                            <span class = "text-gray-400 text-[15px]">پاسخگویی سریع و مشاوره تخصصی</span>
                        </div>
                    </div>
                    <div class="w-[350px] max-lg:w-full flex flex-col gap-6 max-lg:gap-2 bg-white border-1 border-slate-100 shadow-sm p-4 items-center rounded-[15px] px-8 max-lg:p-3">
                        <div class="w-[70px] h-[70px] max-lg:w-[57px] max-lg:h-[57px] rounded-full bg-[#001020] flex items-center justify-center">
                            <svg class = "fill-[#F8D048] size-10 max-lg:size-8" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M243.5 37.3c8-3.4 17-3.4 25 0l176.7 75c11.3 4.8 18.9 15.5 18.8 27.6c-.5 94-39.4 259.8-195.5 334.5c-7.9 3.8-17.2 3.8-25.1 0C87.3 399.6 48.5 233.8 48 139.8c-.1-12.1 7.5-22.8 18.8-27.6l176.7-75zM281 7.8c-16-6.8-34-6.8-50 0L54.3 82.8c-22 9.3-38.4 31-38.3 57.2c.5 99.2 41.3 280.7 213.6 363.2c16.7 8 36.1 8 52.8 0C454.7 420.7 495.5 239.2 496 140c.1-26.2-16.3-47.9-38.3-57.2L281 7.8zm82.3 195.5c6.2-6.2 6.2-16.4 0-22.6s-16.4-6.2-22.6 0L224 297.4l-52.7-52.7c-6.2-6.2-16.4-6.2-22.6 0s-6.2 16.4 0 22.6l64 64c6.2 6.2 16.4 6.2 22.6 0l128-128z"/></svg>
                        </div>
                        <span class = "text-[18px] text-[#002030] text-center">گارانتی معنبر</span>
                        <div class="w-full text-center  max-lg:mb-2">
                            <span class = "text-gray-400 text-[15px]">همراه با ضمانت نامه اصالت و خدمات پس از فروش</span>
                        </div>
                    </div>
                    <div class="w-[350px] max-lg:w-full flex flex-col gap-6 max-lg:gap-2  border-1 border-slate-100 shadow-sm p-4 items-center rounded-[15px] px-8 max-lg:p-3 bg-white">
                        <div class="w-[70px] h-[70px] max-lg:w-[57px] max-lg:h-[57px] rounded-full bg-[#001020] flex items-center justify-center">
                            <xml version="1.0" encoding="utf-8">
                                <svg class = "size-10 max-lg:size-8 fill-[#F8D048]" viewBox="0 0 32 32" version="1.1" xmlns="http://www.w3.org/2000/svg">
                                    <title>award</title>
                                    <path d="M28.641 26.578l-3.799-6.364c1.805-2.055 2.907-4.767 2.907-7.736 0-6.489-5.26-11.749-11.749-11.749s-11.749 5.26-11.749 11.749c0 2.943 1.082 5.633 2.87 7.695l-0.012-0.015-3.832 6.422c-0.111 0.183-0.176 0.404-0.176 0.64 0 0.691 0.56 1.251 1.251 1.251 0.071 0 0.14-0.006 0.207-0.017l-0.007 0.001 2.602-0.426 0.947 2.426c0.175 0.44 0.581 0.753 1.065 0.791l0.004 0c0.032 0.002 0.063 0.004 0.095 0.004 0.46-0 0.863-0.249 1.080-0.619l0.003-0.006 3.775-6.54c0.562 0.1 1.212 0.16 1.875 0.165l0.004 0c0.64-0.005 1.263-0.060 1.87-0.162l-0.069 0.010 3.769 6.526c0.22 0.376 0.622 0.625 1.082 0.625h0c0.031 0 0.063-0.002 0.094-0.004 0.488-0.037 0.896-0.35 1.067-0.783l0.003-0.008 0.947-2.426 2.602 0.426c0.060 0.010 0.129 0.016 0.2 0.016 0.691 0 1.251-0.56 1.251-1.251 0-0.236-0.065-0.457-0.179-0.645l0.003 0.006zM9.48 27.123l-0.369-0.945c-0.193-0.469-0.647-0.793-1.177-0.793-0.067 0-0.132 0.005-0.196 0.015l0.007-0.001-0.947 0.156 2.181-3.655c0.765 0.581 1.638 1.084 2.572 1.47l0.078 0.029zM6.75 12.5c0-5.109 4.141-9.25 9.25-9.25s9.25 4.141 9.25 9.25c0 5.109-4.141 9.25-9.25 9.25v0c-5.106-0.006-9.244-4.144-9.25-9.249v-0.001zM24.168 25.396c-0.060-0.010-0.129-0.016-0.199-0.016-0.527 0-0.978 0.326-1.163 0.787l-0.003 0.008-0.369 0.945-2.135-3.697c1.016-0.408 1.894-0.905 2.693-1.502l-0.031 0.022 2.155 3.609zM16 4.75c-4.28 0-7.75 3.47-7.75 7.75s3.47 7.75 7.75 7.75c4.28 0 7.75-3.47 7.75-7.75v0c-0.005-4.278-3.472-7.745-7.75-7.75h-0zM16 17.75c-2.899 0-5.25-2.351-5.25-5.25s2.351-5.25 5.25-5.25c2.899 0 5.25 2.351 5.25 5.25v0c-0.004 2.898-2.352 5.246-5.25 5.25h-0zM18.666 10.651h-1.129l-0.349-1.072c-0.208-0.459-0.662-0.772-1.188-0.772s-0.981 0.313-1.185 0.764l-0.003 0.008-0.349 1.072h-1.128c-0 0-0 0-0 0-0.69 0-1.25 0.559-1.25 1.25 0 0.414 0.201 0.781 0.512 1.009l0.004 0.002 0.912 0.664-0.349 1.071c-0.039 0.116-0.061 0.249-0.061 0.387 0 0.69 0.56 1.25 1.25 1.25 0.276 0 0.531-0.089 0.738-0.241l-0.004 0.002 0.913-0.663 0.913 0.663c0.203 0.149 0.458 0.238 0.734 0.238 0.69 0 1.25-0.56 1.25-1.25 0-0.138-0.022-0.271-0.064-0.396l0.003 0.009-0.348-1.071 0.912-0.663c0.314-0.23 0.516-0.597 0.516-1.012 0-0.69-0.56-1.25-1.25-1.25-0 0-0 0-0 0h0z"></path>
                                </svg>
                            </div>
                            <span class = "text-[18px] text-[#002030] text-center">کیفیت و ساخت بالا</span>
                            <div class="w-full text-center  max-lg:mb-2">
                                <span class = "text-gray-400 text-[15px]">استفاده از بهترین مواد اولیه و تکنولوژی روز دنیا</span>
                            </div>
                    </div>
                    <div class="w-[350px] max-lg:w-full flex flex-col gap-6 max-lg:gap-2 bg-white border-1 border-slate-100 shadow-sm p-4 items-center rounded-[15px] px-8 max-lg:p-3">
                        <div class="w-[70px] h-[70px] max-lg:w-[57px] max-lg:h-[57px] rounded-full bg-[#001020] flex items-center justify-center">
                            <svg class = "size-10 max-lg:size-8 fill-[#F8D048]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"><path d="M112 0C85.5 0 64 21.5 64 48V96H16c-8.8 0-16 7.2-16 16s7.2 16 16 16H64 272c8.8 0 16 7.2 16 16s-7.2 16-16 16H64 48c-8.8 0-16 7.2-16 16s7.2 16 16 16H64 240c8.8 0 16 7.2 16 16s-7.2 16-16 16H64 16c-8.8 0-16 7.2-16 16s7.2 16 16 16H64 208c8.8 0 16 7.2 16 16s-7.2 16-16 16H64V416c0 53 43 96 96 96s96-43 96-96H384c0 53 43 96 96 96s96-43 96-96h32c17.7 0 32-14.3 32-32s-14.3-32-32-32V288 256 237.3c0-17-6.7-33.3-18.7-45.3L512 114.7c-12-12-28.3-18.7-45.3-18.7H416V48c0-26.5-21.5-48-48-48H112zM544 237.3V256H416V160h50.7L544 237.3zM160 368a48 48 0 1 1 0 96 48 48 0 1 1 0-96zm272 48a48 48 0 1 1 96 0 48 48 0 1 1 -96 0z"/></svg>
                        </div>
                        <span class = "text-[18px] text-[#002030] text-center">ارسال سریع</span>
                        <div class="w-full text-center  max-lg:mb-2">
                            <span class = "text-gray-400 text-[15px]">به سراسر کشور با بسته بندی دقیق</span>
                        </div>
                    </div>
                    <div class="w-[350px] max-lg:w-full flex flex-col gap-6 max-lg:gap-2 bg-white border-1 border-slate-100 shadow-sm p-4 items-center rounded-[15px] px-8 max-lg:p-3">
                        <div class="w-[70px] h-[70px] max-lg:w-[57px] max-lg:h-[57px] rounded-full bg-[#001020] flex items-center justify-center">
                            
                            <svg class = "size-10 max-lg:size-8" version="1.1" id="Icons" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 32 32" xml:space="preserve" width="800px" height="800px" fill="#F8D048">
                                
                                <g id="SVGRepo_bgCarrier" stroke-width="0"/>
                                
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"/>
                                
                                <g id="SVGRepo_iconCarrier"> <style type="text/css"> .st0{fill:none;stroke:#F8D048;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;} </style> <line class="st0" x1="16" y1="16" x2="22" y2="10"/> <polygon class="st0" points="30,6 26,6 26,2 22,6 22,10 26,10 "/> <circle class="st0" cx="16" cy="16" r="6"/> <path class="st0" d="M27,9c1.3,2,2,4.4,2,7c0,7.2-5.8,13-13,13S3,23.2,3,16S8.8,3,16,3c2.6,0,5,0.7,7,2"/> </g>
                                
                            </svg>
                        </div>
                        <span class = "text-[18px] text-[#002030]">دقت بالا</span>
                        <div class="w-full text-center  max-lg:mb-2">
                            <span class = "text-gray-400 text-[15px]">ترازوهای کالبیره شده و دقیق</span>
                        </div>
                    </div>
                    <div class="w-[350px] max-lg:w-full flex flex-col gap-6 max-lg:gap-2 bg-white border-1 border-slate-100 shadow-sm p-4 items-center rounded-[15px] px-8 max-lg:p-3">
                        <div class="w-[70px] h-[70px] max-lg:w-[57px] max-lg:h-[57px] rounded-full bg-[#001020] flex items-center justify-center z-10">
                            <xml version="1.0" encoding="utf-8">
                                <svg class = "fill-[#F8D048] size-10 max-lg:size-8" viewBox="0 0 32 32" version="1.1" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M31.835 9.233l-4.371-8.358c-0.255-0.487-0.915-0.886-1.464-0.886h-10.060c-0.011-0.001-0.022-0.003-0.033-0.004-0.009 0-0.018 0.003-0.027 0.004h-9.88c-0.55 0-1.211 0.398-1.47 0.883l-4.359 8.197c-0.259 0.486-0.207 1.248 0.113 1.696l15.001 20.911c0.161 0.224 0.375 0.338 0.588 0.338 0.212 0 0.424-0.11 0.587-0.331l15.247-20.758c0.325-0.444 0.383-1.204 0.128-1.691zM29.449 8.988h-5.358l2.146-6.144zM17.979 1.99h6.436l-1.997 5.716zM20.882 8.988h-9.301l4.396-6.316zM9.809 8.034l-2.006-6.044h6.213zM21.273 10.988l-5.376 15.392-5.108-15.392h10.484zM13.654 25.971l-10.748-14.983h5.776zM23.392 10.988h5.787l-11.030 15.018zM5.89 2.575l2.128 6.413h-5.539z"></path>
                                </svg>
                            </div>
                            <span class = "text-[18px] text-[#002030] text-center">تنوع در محصولات</span>
                            <div class="w-full text-center  max-lg:mb-2">
                                <span class = "text-gray-400 text-[15px]">مناسب برای تمامی کسب و صنایع</span>
                            </div>
                        </div>
                </div>
            </div>
        </section>
        


 
<section class="w-11/12 mx-auto mt-10 ">

    <div class="w-full relative mt-10 overflow-hidden flex h-[400px] rounded-[15px] max-lg:hidden ">
        <div class="w-[75%] rounded-[15px]   bg-[url('{{asset('/img/file_00000000151c82439a17a7e2cf35e05d.png')}}')] bg-center bg-cover"></div>
        <div class=" r-promo flex flex-col  w-[700px] bg-[#002030] gap-3 rounded-[10px] p-12 justify-center bg items-end clip-path-3 absolute left-0">
                <div class="w-full flex flex-col  text-white  items-end gap-2">
                    <a href = "" class="w-[180px] text-[18px] h-[35px] flex items-center justify-center rounded-[30px] bg-[#F8C028] text-[#002030] " >محصولات پرطرفدار</a>   
                    <span class = "text-[30px]">ترازوهای فروشگاهی و صنعتی</span>
                </div>
                <div class="w-[300px] flex flex-col 0 items-end">
                    <p class = "text-gray-300 text-[21px] text-justify">از ترازوهای فروشگاهی تا مدل های صنعتی همه انچه کسب و کارشما لازم است در یکجکا فراهم شده است</p>
                    <a class = "w-[230px] h-[65px] bg-[#F8C028] mt-5 rounded-[30px] flex items-center justify-center gap-5  text-[20px] text-[#002030]" href="">
                        <svg class = "size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z"/></svg>
                <span>مشاهده محصولات</span>
            </a>
        </div>
            </div>
            <div class="w-[120px] h-[300px] bg-[#F8C028] -skew-x-25 absolute  bottom-0 -right-20"></div>
        </div>
        
        <div class="w-full mx-auto flex items-center justify-between my-5  max-lg:flex-col max-lg:gap-3 max-lg:my-0 max-lg:mb-5 ">
            <div class=" flex gap-3 t  justify-center items-center text-[30px] max-lg:text-[22px] max-lg:w-full">
                <div class="w-[80px] h-1 rounded-[2px] bg-[#D99A16] max-lg:w-[15%]"></div>
                <span class = "max-lg:text-[17px] font-bold">برند ها</span>
                <div class="w-[20%] h-1 rounded-[2px] bg-[#D99A16] lg:hidden max-lg:w-[15%]"></div>
            </div>
            <a href = "" class="flex gap-3 items-center max-lg:order-1">
                <span>مشاهده همه</span>
                <svg class = "size-5 fill-[#0B304A]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M7.4 273.4C2.7 268.8 0 262.6 0 256s2.7-12.8 7.4-17.4l176-168c9.6-9.2 24.8-8.8 33.9 .8s8.8 24.8-.8 33.9L83.9 232 424 232c13.3 0 24 10.7 24 24s-10.7 24-24 24L83.9 280 216.6 406.6c9.6 9.2 9.9 24.3 .8 33.9s-24.3 9.9-33.9 .8l-176-168z"/></svg>
            </a href = "">
        </div>
        <div class="r-mban w-full lg:hidden flex flex-col relative mb-30 overflow-hidden rounded-[15px] bg-[#F8C028]">
            <div class="w-full h-[250px] rounded-[15px] first-page-img  bg-[url('{{asset('/img/scale_mobile_768x432-1.png')}}')] bg-center bg-cover z-20"></div>
            <!-- <div class="w-[100px] h-[120px] bg-[#F8C028] -skew-x-35 absolute z-20 bottom-0 -right-22"></div> -->
            <!-- <div class="w-[90px] h-[130px] bg-[#F8C028]  absolute -skew-x-35 top-60 -right-20"></div> -->
            <!-- <div class="w-full h-[8px] bg-[#F8C028] absolute -skew-y-6 top-92 max-lg:top-90"></div> -->
            <div class="w-full flex flex-col items-center justify-center max-lg:py-10  text-white gap-3 bg-[#0B304A] clip-path-first">
                <div class="w-[190px] h-[37px] bg-[#F8C028] flex items-center justify-center z-10 gap-2 rounded-[20px] text-black p-2 text-nowrap">
                    <svg class = " size-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M250.2 19.4l5.8-2.2 5.8 2.2L469.3 99.9l9.6 3.7 .6 10.3c2.8 47.8-4.7 121.5-36 193.6C412 379.9 356.2 451.2 262.4 491.8l-6.4 2.7-6.4-2.7C155.8 451.2 100 379.9 68.5 307.5c-31.3-72.1-38.8-145.8-36-193.6l.6-10.3 9.6-3.7L250.2 19.4zM495.5 113l-1.2-20.5L475.1 85 267.6 4.5 256 0 244.4 4.5 36.9 85 17.8 92.5 16.6 113c-2.9 49.9 4.9 126.3 37.3 200.9c32.7 75.3 91 150 189.4 192.6L256 512l12.7-5.5c98.4-42.6 156.7-117.3 189.4-192.6c32.4-74.7 40.2-151 37.3-200.9zM357.7 197.7l5.7-5.7L352 180.7l-5.7 5.7L224 308.7l-58.3-58.3-5.7-5.7L148.7 256l5.7 5.7 64 64 5.7 5.7 5.7-5.7 128-128z"/></svg>
                    <span>تضمین کیفیت و دقت</span>
                </div>
                <span class = "text-[30px] z-10 max-lg:text-[25px]">ترازوهای دیجیتال صنعتی</span>
                <div class="w-full flex flex-col gap-2 items-center z-10">
                    <span class = "text-gray-400">دقت بالا , عمر طولانی و عملکرد مطمئن</span>
                    <span class = "text-gray-400">برای کسب و کار های صنعتی و تجاری</span>
                </div>
                <a href = "#" class="w-[200px] h-[45px] rounded-[20px] bg-[#F8C028] flex gap-3 items-center justify-center z-10 text-[17px] text-black">
                    مشاهده محصولات
                    <svg class = "size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z"/></svg>
                </a>
            </div>
        </div>
 
    </section> 
         



        <section class="r-brands w-11/12 mx-auto max-lg:-mt-20">
            <div class="w-full  bg-[#0E2E48] border-1 border-slate-100 shadow-sm p-2 rounded-[15px]">
                <div class="w-full flex justify-between items-center max-lg:flex-col  max-lg:justify-center ">
                    <div class="flex flex-col   max-lg:w-full max-lg:items-center max-lg:justify-center gap-2">
                        <div class="w-[120px] h-[30px] flex justify-center items-center rounded-[40px] text-white bg-[#F8C028] mr-5 max-lg:mr-0 ">
                            <span class>بنردهای معتبر</span>
                        </div>
                        <span class = "r-bt text-right text-[35px] mb-3 text-white">برترین برندهای جهانی</span>
                        <span class = "ml-7 max-lg:ml-0 mb-3 lg:hidden text-white">با محصولات اصل و دارای گارانتی</span>
                    </div>
                    <span class = "ml-7 max-lg:ml-0 max-lg:hidden text-[17px text-white">با محصولات اصل و دارای گارانتی</span>
                </div>                
                <div class="w-full flex items-center justify-center  rounded-[15px]">
                    <div class="w-[2%] flex items-center justify-center">    
                        <svg class = "size-6 fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path d="M273 239c9.4 9.4 9.4 24.6 0 33.9L113 433c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9l143-143L79 113c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0L273 239z"/></svg>
                    </div>
                    <div class="w-full flex gap-4  items-center justify-start bg-white  shadow-sm rounded-[5px] overflow-x-auto p-3">
                    
                     @foreach($brands as $brand)
                        <div class="r-brand min-w-[13%] max-lg:min-w-[50%] bg-gray-50 rounded-[10px]">
                            <img class = "w-[200px]" src="{{asset('/storage/' . $brand->logo_path)}}" alt="">
                        </div>
                    @endforeach
                    </div>   
                    <div class="w-[2%] flex items-center justify-center">
                        <svg class = "size-6 fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path d="M47 239c-9.4 9.4-9.4 24.6 0 33.9L207 433c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9L97.9 256 241 113c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0L47 239z"></svg>
                    </div>

                </div>                
            </div>
        </section> 

         <section  class="w-11/12 mx-auto mt-10">
                <div class="w-full flex  border-1 border-slate-200 rounded-[15px] max-lg:flex-col max-lg:items-center ">
                   
                    <div class="w-[40%] flex flex-col p-3  justify-center gap-5  max-lg:w-full max-lg:items-center ">
                        <div class="w-[160px] h-[40px] bg-[#F8C028] text-white text-[20px] rounded-[20px] flex items-center justify-center  max-lg:mr-0 ">
                            <span>کاربرد های ترازو</span>
                        </div>
                        <div class="w-full flex flex-col gap-2  max-lg:items-center">
                            <span class = "text-[#0B304A] text-[40px] max-lg:text-[30px] font-bold">مناسب برای همه صنایع</span>
                            <span class = "text-gray-400 text-[20px]  max-lg:text-[17px] max-lg:text-center">ترازوی مناسب راهکاری برای رشد کسب و کارها</span>
                        </div>
                      <a href="#" class="w-[220px] h-[50px] bg-[#F8C028] flex items-center justify-center gap-4 text-white rounded-[25px] text-[20px] max-lg:hidden transition-all duration-300 ease-in-out hover:bg-[#091E2F] hover:shadow-lg hover:shadow-[#091E2F]/20 hover:-translate-y-1 active:scale-95">
                        <svg class="size-4 fill-white transition-transform duration-300 hover:-translate-x-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z"/></svg>
                        <span>مشاهده همه صنایع</span>
                      </a>
                    </div>
                    <a href = "#" class="w-[220px] h-[50px]  bg-[#F8C028] flex items-center justify-center gap-4 text-white rounded-[25px] text-[20px] lg:hidden order-2 mb-4 max-lg:text-[18px]">
                               <svg class = "size-4 fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z"/></svg>
                               <span>مشاهده همه صنایع</span>
                           </a>
                            <div class="r-uses w-[60%] grid grid-cols-3 gap-4 p-6 max-lg:grid-cols-1 max-lg:w-full max-lg:order-1 max-lg:p-3">
                                            <div class="w-full h-[135px]  rounded-[20px] bg-[url('{{asset('/img/2.png')}}')]  bg-center bg-no-repeat bg-cover flex flex-col justify-end overflow-hidden">
                        <div class="w-full h-[110px] flex  down_hero1 rounded-[15px] gap-3 items-end justify-end text-nowrap px-3 max-lg:justify-between pb-5">
        <span class = "text-white text-[16px] ">فروشگاها و سوپر مارکت ها</span>

<div class="w-[50px] h-[50px] rounded-full bg-black/40 flex items-center justify-center ml-">
    <svg class = "size-7 fill-white" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
        viewBox="0 0 442.548 442.548"
	    xml:space="preserve">
        <g>
            <path d="M415.264,168.488L382.837,48.455c-0.996-3.667-2.532-7.13-4.381-10.391c2.745-3.927,4.381-8.685,4.381-13.839
            C382.837,10.843,371.985,0,358.612,0H81.106c-13.38,0-24.219,10.848-24.219,24.225c0,6.695,2.708,12.752,7.107,17.141
            c-1.806,3.198-3.299,6.604-4.272,10.197L27.299,171.596c-4.389,16.251,1.987,29.967,14.479,33.234v237.717h361.037V200.933
		    C413.891,196.735,419.39,183.796,415.264,168.488z M311.258,68.569l27.398,101.416c0.421,1.579,1.051,3.092,1.652,4.61
		    c-12.236,20.033-30.014,28.733-49.385,23.915c-17.005-4.219-28.87-17.269-29.127-26.525V73.243c0-1.598-0.241-3.139-0.477-4.673
		    H311.258z M103.908,173.098l28.234-104.529h47.541c-0.241,1.535-0.476,3.075-0.476,4.673V173.84l-0.061-0.03
		    c-11.304,21.382-28.776,30.925-47.913,26.17c-15.863-3.934-26.922-16.183-26.922-24.706h-1.193
		    C103.371,174.54,103.705,173.845,103.908,173.098z M300.752,417.874H105.97v-77.91h34.955c3.35-7.561,10.891-12.849,19.699-12.849
		    c8.794,0,16.345,5.288,19.689,12.849h71.141c1-10.977,10.128-19.601,21.367-19.601c11.229,0,20.361,8.624,21.356,19.601h6.578
		    v77.91H300.752z M146.076,311.915c0-8.384,6.807-15.188,15.195-15.188s15.189,6.805,15.189,15.188c0,8.396-6.801,15.2-15.189,15.2
		    S146.076,320.311,146.076,311.915z M258.272,305.163c0-8.384,6.802-15.191,15.189-15.191c8.39,0,15.192,6.808,15.192,15.191
		    c0,8.393-6.803,15.2-15.192,15.2C265.074,320.363,258.272,313.556,258.272,305.163z M384.119,423.85h-23.893V266.213H85.977V423.85
		    h-25.5V205.851l5.489,0.106c12.99,0.263,26.539-9.498,33.877-23.064c4.192,10.142,15.936,19.68,29.899,23.145
		    c2.726,0.675,6.534,1.337,11,1.337c11.003,0,25.98-4.047,38.511-21.787c0.236,16.906,14.052,24.52,31.12,24.52h20.256
		    c14.72,0,26.972-10.235,30.244-23.953c6.029,8.292,16.558,15.436,28.558,18.408c2.917,0.727,7.004,1.434,11.781,1.434
		    c12.088,0,28.635-4.578,42.273-24.818c7.483,12.832,20.562,21.91,33.108,21.665l7.526-0.146V423.85z"/>
        </g>
    </svg>
</div>
        

</div>
                    </div>
                                            <div class="w-full h-[135px]  rounded-[20px] bg-[url('{{asset('/img/5.png')}}')]  bg-center bg-no-repeat bg-cover flex flex-col justify-end overflow-hidden">
                                                
                                                <div class="w-full h-[110px] flex  down_hero1 rounded-[15px] gap-3 justify-end items-end text-nowrap px-3 max-lg:justify-between pb-5">
                            <span class = "text-white text-[16px] ">صنایع غذایی و پروتیینی</span>
<div class="w-[50px] h-[50px] rounded-full bg-black/40 flex items-center justify-center ml-">

         <!DOCTYPE svg PUBLIC "-//W3C//DTD SVG 1.1//EN" "http://www.w3.org/Graphics/SVG/1.1/DTD/svg11.dtd">

<svg class = "size-7" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg" fill="#ffff" stroke="#0000"> <g id="SVGRepo_bgCarrier" stroke-width="0"/> <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"/> <g id="SVGRepo_iconCarrier"> <title>ionicons-v5-p</title> <path d="M57.49,47.74,425.92,416.17a37.28,37.28,0,0,1,0,52.72h0a37.29,37.29,0,0,1-52.72,0l-90-91.55A32,32,0,0,1,274,354.91v-5.53a32,32,0,0,0-9.52-22.78l-11.62-10.73a32,32,0,0,0-29.8-7.44h0A48.53,48.53,0,0,1,176.5,295.8L91.07,210.36C40.39,159.68,21.74,83.15,57.49,47.74Z" style="fill:white;stroke:#0000;stroke-linejoin:round;stroke-width:32px"/> <path d="M400,32l-77.25,77.25A64,64,0,0,0,304,154.51v14.86a16,16,0,0,1-4.69,11.32L288,192" style="fill:white;stroke:white;stroke-linecap:round;stroke-linejoin:round;stroke-width:32px"/> <path d="M320,224l11.31-11.31A16,16,0,0,1,342.63,208h14.86a64,64,0,0,0,45.26-18.75L480,112" style="fill:white;stroke:white;stroke-linecap:round;stroke-linejoin:round;stroke-width:32px"/> <line x1="440" y1="72" x2="360" y2="152" style="fill:white;stroke:white;stroke-linecap:round;stroke-linejoin:round;stroke-width:32px"/> <path d="M200,368,100.28,468.28a40,40,0,0,1-56.56,0h0a40,40,0,0,1,0-56.56L128,328" style="fill:white;stroke:#0000;stroke-linecap:round;stroke-linejoin:round;stroke-width:32px"/> </g> </svg>
</div>
        

</div>
                    </div>
                                            <div class="w-full h-[135px]  rounded-[20px] bg-[url('{{asset('/img/1.png')}}')]  bg-center bg-no-repeat bg-cover flex flex-col justify-end overflow-hidden">
                        <div class="w-full h-[110px] flex  down_hero1 rounded-[15px] gap-3 items-end justify-end text-nowrap px-3 max-lg:justify-between pb-5">
        <span class = "text-white text-[16px] ">انبارها و مراکز توضیع</span>

<div class="w-[50px] h-[50px] rounded-full bg-black/40 flex items-center justify-center ml-">

    <xml version="1.0" encoding="utf-8">
<svg class = "size-7 fill-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M15.5777 3.38197L17.5777 4.43152C19.7294 5.56066 20.8052 6.12523 21.4026 7.13974C22 8.15425 22 9.41667 22 11.9415V12.0585C22 14.5833 22 15.8458 21.4026 16.8603C20.8052 17.8748 19.7294 18.4393 17.5777 19.5685L15.5777 20.618C13.8221 21.5393 12.9443 22 12 22C11.0557 22 10.1779 21.5393 8.42229 20.618L6.42229 19.5685C4.27063 18.4393 3.19479 17.8748 2.5974 16.8603C2 15.8458 2 14.5833 2 12.0585V11.9415C2 9.41667 2 8.15425 2.5974 7.13974C3.19479 6.12523 4.27063 5.56066 6.42229 4.43152L8.42229 3.38197C10.1779 2.46066 11.0557 2 12 2C12.9443 2 13.8221 2.46066 15.5777 3.38197Z" stroke="#1C274C" stroke-width="1.5" stroke-linecap="round"/>
<path d="M21 7.5L17 9.5M12 12L3 7.5M12 12V21.5M12 12C12 12 14.7426 10.6287 16.5 9.75C16.6953 9.65237 17 9.5 17 9.5M17 9.5V13M17 9.5L7.5 4.5" stroke="#1C274C" stroke-width="1.5" stroke-linecap="round"/>
</svg>
</div>
        

</div>
                    </div>
                                            <div class="w-full h-[135px]  rounded-[20px] bg-[url('{{asset('/img/3.png')}}')]  bg-center bg-no-repeat bg-cover flex flex-col justify-end overflow-hidden">
                        <div class="w-full h-[110px] flex  down_hero1 rounded-[15px] gap-3 justify-end items-end text-nowrap px-3 max-lg:justify-between pb-5">
        <span class = "text-white text-[16px] ">کشاورزی و دامداری</span>

<div class="w-[50px] h-[50px] rounded-full bg-black/40 flex items-center justify-center ml-">

    <xml version="1.0" encoding="utf-8">

<!DOCTYPE svg PUBLIC "-//W3C//DTD SVG 1.0//EN" "http://www.w3.org/TR/2001/REC-SVG-20010904/DTD/svg10.dtd">
<svg class = "size-7 fill-white" version="1.0" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
	 viewBox="0 0 64 64" enable-background="new 0 0 64 64" xml:space="preserve">
<g>
	<path  d="M34.929,7.629c-0.205-0.513-0.787-0.763-1.297-0.557c-0.513,0.203-0.764,0.784-0.562,1.297
		c0.019,0.047,1.84,4.804-0.032,11.356c0,0-0.001,0.007-0.001,0.011c-1.215,1.103-2.459,2.271-3.744,3.557
		c-1.357,1.357-2.591,2.671-3.745,3.948c0.998-9.183-0.498-16.128-0.571-16.458c-0.12-0.539-0.654-0.876-1.193-0.76
		c-0.539,0.12-0.879,0.654-0.76,1.193c0.019,0.086,1.823,8.469,0.13,18.763c-2.26,2.695-4.05,5.14-5.464,7.261
		c0.709-7.9-0.644-14.145-0.713-14.457c-0.12-0.539-0.65-0.886-1.193-0.759c-0.539,0.119-0.879,0.653-0.76,1.192
		c0.02,0.087,1.885,8.75,0.048,18.297c-1.383,2.488-1.953,3.988-2.01,4.141c-0.19,0.518,0.074,1.092,0.592,1.283
		C13.768,46.979,13.885,47,14,47c0.406,0,0.788-0.25,0.938-0.653c0.013-0.034,0.5-1.302,1.684-3.468
		c10.438-2.726,19.995,0.051,20.092,0.079C36.809,42.986,36.905,43,37,43c0.431,0,0.828-0.28,0.958-0.714
		c0.158-0.528-0.142-1.085-0.671-1.244C36.897,40.924,28.2,38.391,18,40.506c1.416-2.316,3.406-5.218,6.108-8.52
		c0.052-0.006,0.104-0.008,0.154-0.021c10.595-2.889,21.367-0.029,21.475,0C45.825,31.988,45.913,32,46,32
		c0.44,0,0.844-0.292,0.965-0.737c0.145-0.533-0.169-1.082-0.702-1.228c-0.425-0.116-9.801-2.598-20.012-0.576
		c1.341-1.524,2.814-3.109,4.456-4.752c1.41-1.41,2.777-2.693,4.103-3.88c6.452-1.649,12.852,0.116,12.916,0.135
		C47.817,20.987,47.909,21,48,21c0.436,0,0.836-0.287,0.961-0.727c0.151-0.53-0.155-1.083-0.687-1.235
		c-0.239-0.067-4.9-1.367-10.473-0.779c8.531-7.021,14.472-9.294,14.545-9.321c0.518-0.191,0.782-0.767,0.591-1.284
		c-0.191-0.519-0.766-0.779-1.283-0.592c-0.326,0.12-6.805,2.58-16.068,10.431C36.527,11.735,35.004,7.816,34.929,7.629z"/>
	<path  d="M60.893,1.549c-0.136-0.269-0.386-0.462-0.679-0.525c-2.98-0.652-6.97-0.982-11.856-0.982
		c-4.922,0-10.564,0.353-15.481,0.967C17.641,2.912,7,13.601,7,27v18.678L3.103,60.225c-0.428,1.598,0.523,3.244,2.122,3.674
		c1.598,0.426,3.245-0.525,3.673-2.121L11.25,53H31c14.337,0,26-11.663,26-26c0-6.663,0-15.788,3.914-24.594
		C61.036,2.132,61.028,1.816,60.893,1.549z M6.966,61.26c-0.143,0.532-0.691,0.849-1.224,0.707
		c-0.534-0.145-0.851-0.691-0.708-1.225l2.552-9.686c0.405,0.672,0.998,1.212,1.712,1.55L6.966,61.26z M55,27
		c0,13.233-10.767,24-24,24H11c-1.104,0-2-0.896-2-2v-1V27C9,14.641,18.92,4.769,33.124,2.992
		c4.839-0.604,10.391-0.951,15.233-0.951c4.048,0,7.553,0.242,10.238,0.705C55,11.565,55,20.443,55,27z"/>
</g>
</svg>
</div>
        

</div>
                    </div>
                                            <div class="w-full h-[135px]  rounded-[20px] bg-[url('{{asset('/img/8.jpg')}}')]  bg-center bg-no-repeat bg-cover flex flex-col justify-end overflow-hidden">
                        <div class="w-full h-[110px] flex justify-end  down_hero1 rounded-[15px] gap-3 items-end text-nowrap px-3 max-lg:justify-between pb-5">
        <span class = "text-white text-[16px] ">حمل و نقل لجستیک</span>

<div class="w-[50px] h-[50px] rounded-full bg-black/40 flex items-center justify-center ml-">

   <xml version="1.0" encoding="iso-8859-1">
<svg class = "size-7 fill-white" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
	 viewBox="0 0 512 512" xml:space="preserve">
<g>
	<g>
		<circle cx="139.636" cy="384" r="11.636"/>
	</g>
</g>
<g>
	<g>
		<circle cx="407.273" cy="384" r="11.636"/>
	</g>
</g>
<g>
	<g>
		<path d="M498.036,262.982l-34.909-25.6l-33.745-101.236c-1.164-4.655-5.818-8.145-10.473-8.145H314.182
			c-6.982,0-11.636,4.655-11.636,11.636v232.727H196.655c-5.818-26.764-29.091-46.545-57.018-46.545
			c-27.927,0-51.2,19.782-57.018,46.545H34.909c-6.982,0-11.636-4.655-11.636-11.636v-256c0-6.982,4.655-11.636,11.636-11.636
			h267.636c0,6.982,4.655,11.636,11.636,11.636s11.636-4.655,11.636-11.636V81.455c0-6.982-4.655-11.636-11.636-11.636H34.909
			C15.127,69.818,0,84.945,0,104.727v256c0,19.782,15.127,34.909,34.909,34.909h47.709c5.818,26.764,29.091,46.545,57.018,46.545
			c27.927,0,51.2-19.782,57.018-46.545h117.527c6.982,0,11.636-4.655,11.636-11.636V151.273h84.945l26.764,81.455h-23.273
			l3.491-6.982c2.327-5.818,0-12.8-4.655-15.127c-5.818-2.327-12.8,0-15.127,4.655l-9.309,17.455h-27.927
			c-6.982,0-11.636,4.655-11.636,11.636S353.745,256,360.727,256h89.6l33.745,25.6c3.491,2.327,4.655,5.818,4.655,9.309v69.818
			c0,6.982-4.655,11.636-11.636,11.636h-12.8c-5.818-26.764-29.091-46.545-57.018-46.545c-32.582,0-58.182,25.6-58.182,58.182
			c0,32.582,25.6,58.182,58.182,58.182c27.927,0,51.2-19.782,57.018-46.545h12.8c19.782,0,34.909-15.127,34.909-34.909v-69.818
			C512,280.436,507.345,269.964,498.036,262.982z M139.636,418.909c-19.782,0-34.909-15.127-34.909-34.909
			c0-19.782,15.127-34.909,34.909-34.909c19.782,0,34.909,15.127,34.909,34.909C174.545,403.782,159.418,418.909,139.636,418.909z
			 M407.273,418.909c-19.782,0-34.909-15.127-34.909-34.909c0-19.782,15.127-34.909,34.909-34.909
			c19.782,0,34.909,15.127,34.909,34.909C442.182,403.782,427.055,418.909,407.273,418.909z"/>
	</g>
</g>
<g>
	<g>
		<path d="M267.636,279.273H58.182c-6.982,0-11.636,4.655-11.636,11.636s4.655,11.636,11.636,11.636h209.455
			c6.982,0,11.636-4.655,11.636-11.636S274.618,279.273,267.636,279.273z"/>
	</g>
</g>
</svg>
</div>
        

</div>
                    </div>
                                            <div class="w-full h-[135px]  rounded-[20px] bg-[url('{{asset('/img/6.jpg')}}')]  bg-center bg-no-repeat bg-cover flex flex-col justify-end overflow-hidden ">
                        <div class="w-full h-[110px] flex justify-end down_hero1 rounded-[15px] gap-3 items-end text-nowrap px-3 max-lg:justify-between pb-5">
        <span class = "text-white text-[16px] ">کارخانه و صنایع</span>

<div class="w-[50px] h-[50px] rounded-full bg-black/40 flex items-center justify-center ml-">

   <xml version="1.0" encoding="utf-8">

<svg class = "size-7 fill-white" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
	 width="800px" height="800px" viewBox="0 0 24 24" enable-background="new 0 0 24 24" xml:space="preserve">
<path d="M4,18v2h4v-2H4 M4,14v2h10v-2H4 M10,18v2h4v-2H10 M16,14v2h4v-2H16 M16,18v2h4v-2H16 M2,22V8l5,4V8l5,4V8l5,4l1-10h3l1,10
	v10H2z"/>
<rect fill="none" width="24" height="24"/>
</svg>
</div>
        

</div>
                    </div>
                    </div>
                </div>
        </section> 
    {{-- packs --}}
        @if(count($packs) > 0)
        <section id="category" class="py-7 w-full sm:py-9 lg:py-10">
            <div class="w-11/12 mx-auto">

                <div class="flex items-center gap-3 mb-5 sm:mb-6">
                    <span class="w-8 sm:w-11 h-1 rounded-full bg-[#FBC830]"></span>
                    <h2 class="sm:text-xl lg:text-2xl font-black text-[#0E2E48]">
                       پک های محصول
                    </h2>
                </div>

                {{-- packs --}}
                <div
                    class="flex gap-3 overflow-x-auto pb-4 snap-x snap-mandatory
                    sm:gap-4
                    lg:grid lg:grid-cols-4 lg:gap-5 lg:overflow-visible lg:pb-0
                    overflow-y-auto
              [&::-webkit-scrollbar]:h-1.5
              [&::-webkit-scrollbar-thumb]:bg-[#0E2E48]
              [&::-webkit-scrollbar-thumb]:rounded-full">

                    @foreach ($packs as $pack)
                        @if ($pack->show_in_home ==1)
                            <a href="{{ route('pack.single', $pack->id) }}"
                                class="nf-tile group flex w-[65%] shrink-0 snap-start h-[200px]
                               flex-col overflow-hidden rounded-2xl border border-[#E2E8F0]
                               bg-white transition duration-300 hover:-translate-y-1
                               hover:shadow-lg hover:shadow-[#0E2E48]/10
                               sm:w-[45%] sm:h-[250px]
                               lg:w-auto lg:shrink">

                                <div class="relative min-h-0 flex-1 overflow-hidden bg-[#F1F5F9]">
                                    <img src="{{ asset('storage/' . ($pack->image ?? 'default.png')) }}" alt="{{ $pack->title }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                </div>

                                <div
                                    class="nf-over flex shrink-0 items-center justify-between gap-2 px-4 py-4">
                                    <h3 class="truncate text-xs sm:text-sm font-bold text-[#0E2E48]">
                                        {{ $pack->title }}
                                    </h3>

                                    <span
                                        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#0E2E48] text-white transition group-hover:-translate-x-1">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <path d="M19 12H5M12 19l-7-7 7-7" />
                                        </svg>
                                    </span>
                                </div>

                            </a>
                        @endif
                    @endforeach

                </div>
            </div>
        </section>
        @endif

        {{-- SERVICES --}}
        {{-- <section id="خدمات" class="py-2 sm:py-4">

    <div class="w-[92%] max-w-[1440px] mx-auto overflow-hidden rounded-2xl border border-[#E7E2D8] bg-[#FFFFFF] px-3 py-5 sm:px-6 sm:py-6">

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-5">

            @for ($i = 1; $i <= 4; $i++)

                <div class="flex items-center justify-center gap-3 sm:gap-4 min-w-0 p-2 sm:p-3">

                    <div class="flex h-11 w-11 sm:h-14 sm:w-14 shrink-0 items-center justify-center rounded-xl sm:rounded-2xl bg-white p-2.5 shadow-sm">
                        <img
                            src="{{ asset('storage/'.$setting['serviceImage'.$i]) }}"
                            alt=""
                            loading="lazy"
                            class="w-full h-full object-contain"
                        >
                    </div>

                    <div class="min-w-0">
                        <h3 class="text-xs sm:text-sm font-bold text-[#0E2E48] leading-6">
                            {{ $setting['serviceTitle'.$i] }}
                        </h3>

                        <p class="mt-1 text-[10px] sm:text-xs leading-6 text-[#7C887F]">
                            {{ $setting['serviceSubTitle'.$i] }}
                        </p>
                    </div>

                </div>

            @endfor

        </div>
    </div>
</section> --}}


        {{-- CUSTOMER REVIEWS --}}
        @if(count($staticUsers) > 0)
        <section id="reviews" dir="rtl"
            class="relative isolate overflow-hidden
            w-11/12 mx-auto my-10
            py-7 sm:py-9
            rounded-[30px] bg-[#E2E8F0]">

            {{-- Background --}}
            <div class="absolute inset-0 -z-10 pointer-events-none">

                {{-- Desktop Background --}}
                

                {{-- Mobile Background --}}
                

            </div>

            <div class="w-full mx-auto px-5 lg:px-8">

                {{-- Heading --}}
                <div class="text-center mb-6">
                    <h2 class="text-xl sm:text-2xl font-black text-[#0E2E48]">
                        رضایت مشتریان ما
                    </h2>

                    <p class="mt-1 text-xs sm:text-sm text-[#626B55]">
                        اعتماد شما، بزرگ‌ترین انگیزه ما برای بهتر شدن است.
                    </p>
                </div>

                {{-- Reviews --}}
                <div class="flex gap-2 overflow-x-auto w-full [&::-webkit-scrollbar]:w-0">

                    @foreach ($staticUsers as $staticUser)
                        <div class="relative bg-[#FFFFFF]/95 rounded-2xl border border-white/80 px-4 py-2 w-full max-w-[240px] min-w-[240px] md:max-w-[280px] md:min-w-[280px] lg:max-w-[300px] lg:min-w-[300px] h-[260px] md:h-[230px] lg:h-[250px] flex flex-col items-center justify-center shadow-[0_6px_20px_rgba(91,75,48,0.07)] transition-all duration-300">
                            <img src="{{ asset('img/user.png') }}" alt="{{ $staticUser->name }}" class="w-14 h-14 md:w-16 md:h-16 lg:w-20 lg:h-20 rounded-full object-cover border-[3px] border-[#FBC830] shrink-0">
                            <h3 class="mt-2 md:mt-2 lg:mt-3 text-xs md:text-sm font-bold text-[#0E2E48] shrink-0"> {{ $staticUser->name }} </h3>
                            <p class="mt-2 md:mt-2 lg:mt-3 text-[11px] md:text-xs lg:text-sm text-[#45483C] leading-6 md:leading-6 lg:leading-7 text-center line-clamp-3 overflow-hidden">
                                {{ $staticUser->message }}
                            </p>
                        </div>
                    @endforeach

                </div>
            </div>
        </section>
        @endif

        {{-- NEWSLETTER --}}
       
        {{-- ABOUT BANNER --}}
        {{-- <section id="about" class="pb-8 sm:pb-10">

    <div class="relative mx-auto min-h-[150px] sm:min-h-[165px] w-[92%] max-w-[1440px] overflow-hidden rounded-2xl bg-[#F3EEE4]">

        <img
            src="{{ asset('storage/'.$setting['secondBanner']) }}"
            alt="درباره شهرپشم"
            loading="lazy"
            class="absolute inset-0 h-full w-full object-cover object-left"
        >

        <div class="absolute inset-0 bg-gradient-to-l from-[#F3EEE4] via-[#F3EEE4]/95 to-transparent"></div>

        <div class="r-last absolute right-0 top-0 z-10 flex h-full w-[52%] flex-col items-start justify-center gap-2 px-4 sm:px-8 text-right">

            <span class="text-xs font-bold text-[#8B795D]">
                درباره شهرپشم
            </span>

            <h2 class="text-lg sm:text-2xl font-black leading-relaxed text-[#0E2E48]">
                {{ $setting['secondBannerTitle'] }}
            </h2>

            <p class="line-clamp-2 text-[10px] sm:text-xs leading-6 text-[#4F6055]">
                {{ $setting['secondBannerSubtitle'] }}
            </p>

            <a href="{{ route('aboutUs.list') }}"
            class="mt-1 inline-flex items-center gap-2 rounded-lg bg-[#0E2E48] px-4 py-2 text-[10px] sm:text-xs font-bold text-white transition hover:bg-[#142E26]">

                {{ $setting['secondBannerButton'] }}

                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>

            </a>
        </div>

    </div>
</section> --}}

    </main>
    <script>
        const contactMessage = document.getElementById('contactMessage')
        let timeout

        if (contactMessage && !contactMessage.classList.contains('invisible')) {
            setTimeout(() => {
                contactMessage.classList.add('invisible', 'opacity-0', '-translate-y-4')
            }, 3000)
        }
        
        const setOrderMessage = document.getElementById('setOrderMessage')

        function showMessage(content){
            document.getElementById('messageBox').classList.remove('invisible', 'opacity-0', '-translate-y-4')
            document.getElementById('messageTitle').innerText = content
            clearTimeout(timeout)
            timeout = setTimeout(()=>{
                document.getElementById('messageBox').classList.add('invisible', 'opacity-0', '-translate-y-4')
            }, 3000)
        }

        if (setOrderMessage && !setOrderMessage.classList.contains('invisible')) {
            setTimeout(() => {
                setOrderMessage.classList.add('invisible', 'opacity-0', '-translate-y-4')
            }, 3000)
        }
        // Favorite products: add / remove with AJAX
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
                        icon.classList.toggle('text-gray-500', !newState);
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

        const passwordUpdate = document.getElementById('passwordUpdate')

        if (passwordUpdate && !passwordUpdate.classList.contains('invisible')) {
            setTimeout(() => {
                passwordUpdate.classList.add(
                    'invisible',
                    'opacity-0',
                    '-translate-y-4'
                )
            }, 3000)
        }







    //////////////////////////////////////////        story section \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
        let datas 
        let id_main_story
        let currentStory = 0;
        let animationFrame;
        let startTime = 0;
        let elapsed = 0;
        let paused = false;
        const duration = 5000;
        const modal = document.getElementById("storyModal");
        const image = document.getElementById("storyImage");
        const video = document.getElementById("storyVideo");
        const background = document.getElementById("storyBackground");
        const progress = document.getElementById("storyProgress");

        function openStory(id) {
            $.ajax({
                url: "{{route('main_story.add_store')}}",
                type: "POST",
                dataType: "json",
                data: {'_token' : "{{csrf_token()}}" , 'id' : id},
                success: function(data){
                    datas = data
                    id_main_story = id
                    currentStory = 0;
                    modal.classList.add("active");
                    document.body.style.overflow = "hidden";
                    console.log(datas)
                    console.log(id_main_story)
                    showStory(data);
                }
            })
        }
        
        function closeStory() {
            cancelAnimationFrame(animationFrame);

            video.pause();
            video.onended = null;
            video.onloadedmetadata = null;

            modal.classList.remove("active");
            document.body.style.overflow = "";
        }
        function showStory(data) {
            cancelAnimationFrame(animationFrame);
            video.pause();
            video.onended = null;
            video.onloadedmetadata = null;
            paused = false;
            elapsed = 0;
            const story = data[currentStory];
            document.getElementById("storyTitle").textContent = story.title;
            document.getElementById("storyCaption").textContent = story.title;
            document.getElementById("storyDescription").textContent = story.summry;
            background.style.backgroundImage = `bg-[url("asset('storage/story/')")]` + story.path;
            console.log(background)
            progress.innerHTML = "";
            data.forEach((item, index) => {
                const bar = document.createElement("div");
                bar.className = "progress-item";

                const fill = document.createElement("div");
                fill.className = "progress-fill";

                if (index < currentStory) {
                    fill.style.width = "100%";
                }

                bar.appendChild(fill);
                progress.appendChild(bar);
            });
            if (story.format === "mp4") {
                image.style.display = "none";
                video.style.display = "block";
                video.controls = false;
                video.muted = false;
                video.src = `{{asset('storage/story')}}`+ '/' + story.path;
                video.load();
                // console.log(video.src)
                video.onloadedmetadata = () => {
                    if (!modal.classList.contains("active")) return;

                    video.play().then(() => {
                        startProgress(data);
                    }).catch(() => {
                        // اگر مرورگر پخش خودکار با صدا را مسدود کرد
                        video.controls = true;
                    });
                };

                video.onended = () => {
                    nextStory(data);
                };

            } else {
                console.log("img")
                video.style.display = "none";
                video.removeAttribute("src");
                video.load();

                image.style.display = "block";
                image.src = `{{asset('/storage/story')}}`+ '/' + story.path;
                console.log(image.src)
                startProgress(data);
            }
        }
        function startProgress(data) {
            paused = false;
            startTime = performance.now() - elapsed;

            function update(now) {
                if (paused || !modal.classList.contains("active")) return;

                let percentage;

                if (data[currentStory].format === "mp4") {
                    if (!video.duration || !isFinite(video.duration)) {
                        animationFrame = requestAnimationFrame(update);
                        return;
                    }

                    percentage = (video.currentTime / video.duration) * 100;

                } else {
                    elapsed = now - startTime;
                    percentage = (elapsed / duration) * 100;
                }

                const fill = progress.children[currentStory]
                    .querySelector(".progress-fill");

                fill.style.width = Math.min(percentage, 100) + "%";

                if (
                    data[currentStory].format !== "mp4" &&
                    elapsed >= duration
                ) {
                    nextStory();
                    return;
                }

                animationFrame = requestAnimationFrame(update);
            }

            animationFrame = requestAnimationFrame(update);
        }
        function nextStory() {

            if (currentStory < datas.length - 1) {
                currentStory++;
                showStory(datas);
            } else {
                closeStory();
            }

        }
        function prevStory() {

            if (currentStory > 0) {
                currentStory--;
                showStory(datas);
            }

        }
        function pauseStory() {

            if (paused) return;

            paused = true;
            cancelAnimationFrame(animationFrame);

            if (datas[currentStory].format === "mp4") {
                video.pause();
            } else {
                elapsed = performance.now() - startTime;
            }

        }
        function resumeStory() {

            if (!paused) return;

            if (datas[currentStory].format === "mp4") {

                video.play().then(() => {
                    startProgress(datas);
                }).catch(() => {});

            } else {

                paused = false;
                startProgress(datas);

            }

        }
        if(modal !== null){
            modal.addEventListener("mouseenter", () => {
                pauseStory()
            });
            modal.addEventListener("mouseleave", () => {
                resumeStory();
            });
        }

        document.addEventListener("keydown", (e) => {
            if (modal !== null && !modal.classList.contains("active")) return;

            if (e.key === "ArrowRight") prevStory(id_main_story);
            if (e.key === "ArrowLeft") nextStory(id_main_story);
            if (e.key === "Escape") closeStory();
        });

        // اتصال توابع به دکمه‌های HTML
        window.openStory = openStory;
        window.closeStory = closeStory;
        window.nextStory = nextStory;
        window.prevStory = prevStory;

        let currentSlide = 0;
        const slides = document.querySelector('.slides');
        const totalSlides = document.querySelectorAll('.slide').length;
        function showSlide(index) {
            if (index >= totalSlides) currentSlide = 0;
            else if (index < 0) currentSlide = totalSlides - 1;
            else currentSlide = index;
            
            // تغییر  حرکت به راست (مثبت) برای RTL
            slides.style.transform = `translateX(${currentSlide * 100}%)`;
        }
        // معکوس کردن عملکرد دکمه‌ها برای RTL
        document.querySelector('.next').addEventListener('click', () => showSlide(currentSlide - 1));
        document.querySelector('.prev').addEventListener('click', () => showSlide(currentSlide + 1));
        // تغییر  حرکت اتوماتیک
        setInterval(() => showSlide(currentSlide - 1), 5000);

        // مقداردهی اولیه
        showSlide(0);

        
    </script>
@endsection
