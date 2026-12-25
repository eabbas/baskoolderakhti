@extends('app.document')
@section('title')
باسکول درختی | {{ $pack->title }}
@endsection
@section('content')
@php
    $packPrimary = (float) ($pack->primary_price ?? 0);
    $packSecondary = (float) ($pack->secondary_price ?? 0);
    $packHasThird = $pack->third_price !== null && $pack->third_price !== '';
    $packThird = $packHasThird ? (float) $pack->third_price : 0;
    // اولویت قیمت: قیمت سوم ← قیمت دوم ← قیمت اصلی؛ قیمت نهایی صفر یعنی استعلام قیمت
    $packFinal = $packHasThird ? $packThird : ($packSecondary > 0 ? $packSecondary : $packPrimary);
    $packFree = $packHasThird && $packThird == 0.0;
    $packNeedsInquiry = $packFinal <= 0;
    $packShowOld = !$packNeedsInquiry && $packPrimary > 0 && $packFinal < $packPrimary;
    $packPercent = $packShowOld ? (int) round((1 - $packFinal / $packPrimary) * 100) : 0;
    $packStock = (int) ($stock ?? 0);
    $packSaving = $packNeedsInquiry ? 0 : max(0, (float) ($itemsTotal ?? 0) - $packFinal);
@endphp
<script>window.footerPhone = @json($setting['footerPhone'] ?? '');</script>
<style>
.ds{color:#0E2E48;overflow-x:clip}
.ds-in{animation:dsIn .5s ease both}
@keyframes dsIn{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
.ds-card{transition:transform .3s,box-shadow .3s}.ds-card:hover{transform:translateY(-4px);box-shadow:0 10px 24px #0e2e4820}
.ds img{transition:opacity .25s,transform .3s}.ds .gallery:hover img,.ds .gallery_pack_single:hover img{transform:scale(1.06)}
.ds-cart>div{width:100%;height:4rem}
.ds-cart>div>button:not([data-state]),.ds-cart>div>a{width:100%;height:100%;display:flex;align-items:center;justify-content:center;gap:.5rem;background:#FBC830!important;color:#091E2F!important;border:0;border-radius:10px;font-size:20px;font-weight:700;transition:.25s}
.ds-cart>div>button:not([data-state]):hover:enabled,.ds-cart>div>a:hover{background:#F8C028!important;transform:translateY(-2px)}
.ds-cart>div>button:active:enabled{transform:scale(.97)}
.ds-cart>div>div{width:100%;height:100%;padding:0;gap:0;background:#fff!important;border:1px solid #e5e7eb;border-radius:10px;overflow:hidden}
.ds-cart [data-state],.ds-cart input{color:#0E2E48!important}.ds-cart [data-state]{height:100%;font-size:28px;transition:.2s}.ds-cart [data-state]:hover:enabled{background:#f9fafb}.ds-cart [data-state]:active{transform:scale(.9)}
.ds-cart .animate-spin{border-color:#091E2F;border-top-color:transparent}
.ds-price{transition:all .3s}
@media(prefers-reduced-motion:reduce){.ds *{animation:none!important;transition:none!important}}
</style>
<div class="ds pb-10 pt-24">
<nav class="w-11/12 max-w-[1800px] mx-auto flex gap-3 text-[20px] max-lg:text-[12px] mb-6"><a href="{{ route('home') }}">صفحه اصلی</a><span>‹</span><span>{{ $pack->title }}</span></nav>
<section class="w-11/12 max-w-[1800px] mx-auto flex gap-10 max-lg:flex-col">
 <div class="ds-in w-1/2 max-lg:w-full flex flex-col gap-4 min-w-0">
  <h1 class="text-[40px] max-lg:text-[25px] leading-tight">{{ $pack->title }}</h1>
  <p class="text-[22px] max-lg:text-[16px] leading-10 max-lg:leading-8 text-gray-400">{{ $pack->summary }}</p>
            <div class="w-full flex flex-col gap-2 justify-center items-start">
                @if ($packNeedsInquiry)
                    {{-- متن «جهت استعلام قیمت» فقط یک بار و روی دکمه نمایش داده می‌شود --}}
                @else
                    @if ($packShowOld)
                    <div class="flex gap-1 justify-start items-center">
                        <del class="flex gap-1 justify-start items-start text-[24px] max-lg:text-[17px] text-gray-400">
                            <span class="in-fa">{{ number_format($packPrimary) }}</span>
                            <span>تومان</span>
                        </del>
                        <div class="flex gap-1 justify-start items-start bg-[#E9D5FF] text-[18px] text-[#6B21A8] font-bold p-1 rounded-full">
                            <span class="in-fa">{{ $packPercent }} %</span>
                        </div>
                    </div>
                    @endif
                    @if ($packFree)
                    <div class="flex gap-1 justify-start items-start text-emerald-700 font-bold">
                        <span>رایگان</span>
                    </div>
                    @else
                    <div class="flex gap-1 justify-start items-start text-[35px] max-lg:text-[22px]">
                        <span class="in-fa">{{ number_format($packFinal) }}</span>
                        <span>تومان</span>
                    </div>
                    @endif
                @endif
            </div>


  <div class="ds-cart w-[380px] max-lg:w-full">
    <div class="w-full h-12 addPackToCartBtn" data-pack-id="{{ $pack->id }}" data-count="{{ $packStock }}" data-price="{{ (int) $packFinal }}"
        data-original-price="{{ $pack->primary_price ?? 0 }}"
        data-special-price="{{ $pack->secondary_price ?? '' }}"
        data-third-price="{{ $pack->third_price ?? '' }}">
        @if ($packNeedsInquiry)
        <a href="tel:{{ $setting['footerPhone'] ?? '' }}"
            class="w-full px-2 h-12 flex gap-2 justify-center items-center rounded-xl bg-(--light-green-btn) text-(--primary-text-color) text-xs lg:text-sm font-bold">
            استعلام قیمت
        </a>
        @elseif ($packStock < 1)
        <button type="button" disabled
            class="w-full px-2 h-12 flex justify-center items-center rounded-xl bg-(--light-green-btn) opacity-50 cursor-not-allowed text-(--primary-text-color) text-xs lg:text-sm font-bold">
            ناموجود
        </button>
        @else
        <button onclick="addPackToCart(this)" class="w-full px-2 h-12 transition-all duration-300 hover:bg-(--green-btn) cursor-pointer group bg-(--light-green-btn) flex gap-2 justify-center items-center rounded-xl" data-pack-id="{{ $pack->id }}">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                    class="lg:size-4 size-3 fill-(--primary-text-color) transition-all duration-300 group-hover:fill-white">
                    <path
                        d="M16 0H0V32H16 67.2l77.2 339.5 2.8 12.5H160 496h16V352H496 172.8l-14.5-64H496L566 64l10-32H542.5 100L95.6 12.5 92.8 0H80 16zm91.3 64H532.5l-60 192H151L107.3 64zM184 432a24 24 0 1 1 0 48 24 24 0 1 1 0-48zm0 80a56 56 0 1 0 0-112 56 56 0 1 0 0 112zm248-56a24 24 0 1 1 48 0 24 24 0 1 1 -48 0zm80 0a56 56 0 1 0 -112 0 56 56 0 1 0 112 0z">
                    </path>
                </svg>
            </div>
            <span class="lg:text-sm text-[10px] text-(--primary-text-color) font-bold transition-all duration-300 group-hover:text-white">افزودن به سبد خرید</span>
        </button>
        @endif
    </div>

  </div>
 </div>
 <div class="ds-in w-1/2 max-lg:w-full flex gap-5 max-lg:flex-col-reverse min-w-0 self-start">
  <div class="w-[13%] shrink-0 flex flex-col gap-4 max-h-[560px] overflow-auto p-1 max-lg:w-full max-lg:flex-row">
   <div class="gallery_pack_single ds-thumb shrink-0 cursor-pointer rounded-[10px] overflow-hidden h-[90px] max-lg:w-[23%] border border-gray-200 ring-2 ring-[#FBC830]"><img class="size-full object-cover" src="{{ asset('storage/'.($pack->image ?? 'default.png')) }}" alt="{{ $pack->title }}"></div>
   @foreach ($pack->gallery as $gallery)
   <div class="gallery_pack_single ds-thumb shrink-0 cursor-pointer rounded-[10px] overflow-hidden h-[90px] max-lg:w-[23%] border border-gray-200"><img class="size-full object-cover" src="{{ asset('storage/'.($gallery->image ?? 'default.png')) }}" alt="{{ $pack->title }}"></div>
   @endforeach
  </div>
  <div class="relative grow min-w-0 min-h-[560px] max-lg:min-h-[300px] max-lg:h-[300px] rounded-[15px] overflow-hidden bg-slate-100 flex items-center justify-center">
   <div class="absolute inset-0 flex items-center justify-center" id="gallery_pack_single_primary_img"><img class="size-full object-cover" src="{{ asset('storage/'.($pack->image ?? 'default.png')) }}" alt="{{ $pack->title }}"></div>
   <div class="absolute bottom-6 right-6 flex gap-4"><button type="button" data-step="-1" class="w-[35px] h-[35px] rounded-full bg-[#091E2F] text-white border border-white text-2xl cursor-pointer transition hover:scale-110">‹</button><button type="button" data-step="1" class="w-[35px] h-[35px] rounded-full bg-[#091E2F] text-white border border-white text-2xl cursor-pointer transition hover:scale-110">›</button></div>
  </div>
 </div>
</section>
<section class = "w-11/12 max-w-[1800px] mx-auto mt-10">
    <div class="ds-in w-full flex bg-slate-100  items-center p-5 gap-7 rounded-[10px] border-1 border-gray-200 shadow-sm max-lg:grid max-lg:grid-cols-2 max-lg:gap-3 max-lg:p-3 ">
        <div class="w-[25%] max-lg:w-full max-lg:flex-col flex items-center gap-4 ">
            <svg class = "size-11 fill-[#091E2F]" viewBox="0 0 32 32" version="1.1" xmlns="http://www.w3.org/2000/svg">
                <title>award</title>
                <path d="M28.641 26.578l-3.799-6.364c1.805-2.055 2.907-4.767 2.907-7.736 0-6.489-5.26-11.749-11.749-11.749s-11.749 5.26-11.749 11.749c0 2.943 1.082 5.633 2.87 7.695l-0.012-0.015-3.832 6.422c-0.111 0.183-0.176 0.404-0.176 0.64 0 0.691 0.56 1.251 1.251 1.251 0.071 0 0.14-0.006 0.207-0.017l-0.007 0.001 2.602-0.426 0.947 2.426c0.175 0.44 0.581 0.753 1.065 0.791l0.004 0c0.032 0.002 0.063 0.004 0.095 0.004 0.46-0 0.863-0.249 1.080-0.619l0.003-0.006 3.775-6.54c0.562 0.1 1.212 0.16 1.875 0.165l0.004 0c0.64-0.005 1.263-0.060 1.87-0.162l-0.069 0.010 3.769 6.526c0.22 0.376 0.622 0.625 1.082 0.625h0c0.031 0 0.063-0.002 0.094-0.004 0.488-0.037 0.896-0.35 1.067-0.783l0.003-0.008 0.947-2.426 2.602 0.426c0.060 0.010 0.129 0.016 0.2 0.016 0.691 0 1.251-0.56 1.251-1.251 0-0.236-0.065-0.457-0.179-0.645l0.003 0.006zM9.48 27.123l-0.369-0.945c-0.193-0.469-0.647-0.793-1.177-0.793-0.067 0-0.132 0.005-0.196 0.015l0.007-0.001-0.947 0.156 2.181-3.655c0.765 0.581 1.638 1.084 2.572 1.47l0.078 0.029zM6.75 12.5c0-5.109 4.141-9.25 9.25-9.25s9.25 4.141 9.25 9.25c0 5.109-4.141 9.25-9.25 9.25v0c-5.106-0.006-9.244-4.144-9.25-9.249v-0.001zM24.168 25.396c-0.060-0.010-0.129-0.016-0.199-0.016-0.527 0-0.978 0.326-1.163 0.787l-0.003 0.008-0.369 0.945-2.135-3.697c1.016-0.408 1.894-0.905 2.693-1.502l-0.031 0.022 2.155 3.609zM16 4.75c-4.28 0-7.75 3.47-7.75 7.75s3.47 7.75 7.75 7.75c4.28 0 7.75-3.47 7.75-7.75v0c-0.005-4.278-3.472-7.745-7.75-7.75h-0zM16 17.75c-2.899 0-5.25-2.351-5.25-5.25s2.351-5.25 5.25-5.25c2.899 0 5.25 2.351 5.25 5.25v0c-0.004 2.898-2.352 5.246-5.25 5.25h-0zM18.666 10.651h-1.129l-0.349-1.072c-0.208-0.459-0.662-0.772-1.188-0.772s-0.981 0.313-1.185 0.764l-0.003 0.008-0.349 1.072h-1.128c-0 0-0 0-0 0-0.69 0-1.25 0.559-1.25 1.25 0 0.414 0.201 0.781 0.512 1.009l0.004 0.002 0.912 0.664-0.349 1.071c-0.039 0.116-0.061 0.249-0.061 0.387 0 0.69 0.56 1.25 1.25 1.25 0.276 0 0.531-0.089 0.738-0.241l-0.004 0.002 0.913-0.663 0.913 0.663c0.203 0.149 0.458 0.238 0.734 0.238 0.69 0 1.25-0.56 1.25-1.25 0-0.138-0.022-0.271-0.064-0.396l0.003 0.009-0.348-1.071 0.912-0.663c0.314-0.23 0.516-0.597 0.516-1.012 0-0.69-0.56-1.25-1.25-1.25-0 0-0 0-0 0h0z"></path>
            </svg>
            <div class="flex flex-col gap-1 items-end justify-center  max-lg:order-1">
                <span class = "text-[#091E2F] text-[20px] lg:text-nowrap max-lg:text-[17px]">تضمین اصالت کالا</span>
                <span class = "text-gray-400 lg:text-nowrap max-lg:text-[15px]">همراه با گارانتی معتبر</span>
            </div>
        </div>
        <div class="w-[1px] h-[70px] bg-gray-300 max-lg:hidden"></div>
        <div class="w-[25%] max-lg:w-full max-lg:flex-col flex items-center gap-4">
            <svg class = "size-11 fill-[#091E2F] max-lg:order-first" viewBox="0 0 17 17" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <g id="SVGRepo_bgCarrier" stroke-width="0"/>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"/>
                <g id="SVGRepo_iconCarrier"> <path d="M15.668 6.017c-0.957-3.557-3.863-6.017-7.168-6.017-3.295 0-6.212 2.464-7.168 6.017-0.747 0.082-1.332 0.712-1.332 1.483v4c0 0.625 0.382 1.16 0.924 1.385 0.194 1.747 1.663 3.115 3.461 3.115h2.707c0.207 0.581 0.757 1 1.408 1h3c0.827 0 1.5-0.673 1.5-1.5s-0.673-1.5-1.5-1.5h-3c-0.651 0-1.201 0.419-1.408 1h-2.707c-1.208 0-2.217-0.86-2.449-2h1.064v-1h1v-5h-1v-1h-0.606c0.913-2.961 3.352-5 6.106-5 2.762 0 5.193 2.037 6.106 5h-0.606v1h-1v5h1v1h1.506c0.824 0 1.494-0.673 1.494-1.5v-4c0-0.771-0.585-1.401-1.332-1.483zM8.5 15h3c0.275 0 0.5 0.224 0.5 0.5s-0.225 0.5-0.5 0.5h-3c-0.275 0-0.5-0.224-0.5-0.5s0.225-0.5 0.5-0.5zM2 12h-0.506c-0.272 0-0.494-0.224-0.494-0.5v-4c0-0.276 0.222-0.5 0.494-0.5h0.506v5zM16 11.5c0 0.276-0.222 0.5-0.494 0.5h-0.506v-5h0.506c0.272 0 0.494 0.224 0.494 0.5v4z"/></g>
            </svg>
            <div class="flex flex-col gap-1 items-end justify-center">
                <span class = "text-[#091E2F] text-[20px] lg:text-nowrap max-lg:text-[17px]">پشتیبانی تخصصی</span>
                <span class = "text-gray-400 lg:text-nowrap max-lg:text-[15px]">پاسخگویی در تمام ساعات</span>
            </div>
        </div>
        <div class="w-[1px] h-[70px] bg-gray-300 max-lg:hidden"></div>
        <div class="w-[25%] max-lg:w-full max-lg:flex-col flex items-center gap-4 ">
            <svg class = "size-11 fill-[#091E2F] max-lg:order-first" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"><path d="M112 0C85.5 0 64 21.5 64 48V96H16c-8.8 0-16 7.2-16 16s7.2 16 16 16H64 272c8.8 0 16 7.2 16 16s-7.2 16-16 16H64 48c-8.8 0-16 7.2-16 16s7.2 16 16 16H64 240c8.8 0 16 7.2 16 16s-7.2 16-16 16H64 16c-8.8 0-16 7.2-16 16s7.2 16 16 16H64 208c8.8 0 16 7.2 16 16s-7.2 16-16 16H64V416c0 53 43 96 96 96s96-43 96-96H384c0 53 43 96 96 96s96-43 96-96h32c17.7 0 32-14.3 32-32s-14.3-32-32-32V288 256 237.3c0-17-6.7-33.3-18.7-45.3L512 114.7c-12-12-28.3-18.7-45.3-18.7H416V48c0-26.5-21.5-48-48-48H112zM544 237.3V256H416V160h50.7L544 237.3zM160 368a48 48 0 1 1 0 96 48 48 0 1 1 0-96zm272 48a48 48 0 1 1 96 0 48 48 0 1 1 -96 0z"/></svg>
            <div class="flex flex-col gap-1 items-end justify-center">
                <span class = "text-[#091E2F] text-[20px] lg:text-nowrap max-lg:text-[17px]">ارسال سریع</span>
                <span  class = "text-gray-400 lg:text-nowrap max-lg:text-[15px]">به سراسر کشور</span>
            </div>
        </div>
        <div class="w-[1px] h-[70px] bg-gray-300 max-lg:hidden"></div>
        <div class="w-[25%] max-lg:w-full max-lg:flex-col flex items-center gap-4 ">
            <svg class = "fill-[#091E2F] size-11 max-lg:order-first" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M243.5 37.3c8-3.4 17-3.4 25 0l176.7 75c11.3 4.8 18.9 15.5 18.8 27.6c-.5 94-39.4 259.8-195.5 334.5c-7.9 3.8-17.2 3.8-25.1 0C87.3 399.6 48.5 233.8 48 139.8c-.1-12.1 7.5-22.8 18.8-27.6l176.7-75zM281 7.8c-16-6.8-34-6.8-50 0L54.3 82.8c-22 9.3-38.4 31-38.3 57.2c.5 99.2 41.3 280.7 213.6 363.2c16.7 8 36.1 8 52.8 0C454.7 420.7 495.5 239.2 496 140c.1-26.2-16.3-47.9-38.3-57.2L281 7.8zm82.3 195.5c6.2-6.2 6.2-16.4 0-22.6s-16.4-6.2-22.6 0L224 297.4l-52.7-52.7c-6.2-6.2-16.4-6.2-22.6 0s-6.2 16.4 0 22.6l64 64c6.2 6.2 16.4 6.2 22.6 0l128-128z"/></svg>
            <div class="flex flex-col gap-1  items-end justify-center">
                <span class = "text-[#091E2F] text-[20px] lg:text-nowrap max-lg:text-[17px]">7روز ضمانت بازگشت</span>
                <span class = "text-gray-400 lg:text-nowrap max-lg:text-[15px]">در صورت وجود مشکل</span>
            </div>
        </div>
    </div>
</section>
<section class="w-11/12 max-w-[1800px] mx-auto mt-10">
 <div class="ds-in bg-white border border-gray-200 shadow-sm rounded-[10px] p-8 max-lg:p-3 flex gap-8 max-lg:flex-col">
  <div class="w-[60%] max-lg:w-full min-w-0 flex flex-col gap-4">
        @if ($pack->description)
        <div class=" w-full max-xl:text-sm max-lg:text-xs  leading-7">
            @if (strip_tags($pack->description) !== $pack->description)
                {!! $pack->description !!}
            @else
                {!! nl2br(e($pack->description)) !!}
            @endif
        </div>
        @endif

{{-- مشخصات کلی پک --}}
        <div class="w-full grid grid-cols-3 gap-3 text-center text-xs lg:text-sm">
            <div class="bg-[#F1F5F9] rounded-xl p-3 flex flex-col gap-1">
                <span class="text-[#474948]">تعداد اقلام</span>
                <span class="font-bold in-fa">{{ $totalQuantity }} عدد</span>
            </div>
            <div class="bg-[#F1F5F9] rounded-xl p-3 flex flex-col gap-1">
                <span class="text-[#474948]">وزن پک</span>
                <span class="font-bold in-fa">{{ $weightLabel }} کیلوگرم</span>
            </div>
            <div class="bg-[#F1F5F9] rounded-xl p-3 flex flex-col gap-1">
                <span class="text-[#474948]">ارزش اقلام جداگانه</span>
                <span class="font-bold in-fa">{{ number_format($itemsTotal) }} تومان</span>
            </div>
        </div>

        @if ($packSaving > 0)
        <div class="w-full bg-[#FEF3C7] text-[#0E2E48] rounded-xl p-3 text-sm font-bold text-center">
            با خرید این پک
            <span class="in-fa">{{ number_format($packSaving) }}</span>
            تومان نسبت به خرید جداگانه صرفه‌جویی می‌کنید
        </div>
        @endif

        {{-- اقلام داخل پک --}}
        <div class="w-full flex flex-col gap-4 justify-start items-start">
            <div class="w-full flex gap-2 justify-start items-center">
                <h6 class="font-bold">اقلام همراه</h6>
                <span class="text-xs text-[#474948]">(<span class="in-fa">{{ count($items) }}</span> قلم)</span>
            </div>

            <div class="w-full flex flex-col gap-3">
                @foreach ($items as $item)
                <div class="w-full flex items-center gap-3 bg-white rounded-xl p-2 lg:p-3"
                    style="box-shadow: 0 0 3px 2px rgb(239, 238, 238);">

                    {{-- تصویر + تعداد --}}
                    <div class="relative w-16 h-16 lg:w-20 lg:h-20 shrink-0 flex justify-center items-center bg-[#F1F5F9] rounded-lg">
                        <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['title'] }}"
                            class="max-w-full max-h-full rounded-lg">
                        <span class="absolute -top-2 -right-2 min-w-6 h-6 px-1.5 flex justify-center items-center rounded-full bg-[#0E2E48] text-white text-xs font-bold in-fa">
                            {{ $item['quantity'] }}×
                        </span>
                    </div>

                    {{-- عنوان و ویژگی‌ها --}}
                    <div class="flex-1 min-w-0 flex flex-col gap-1 text-sm max-lg:text-xs">
                        <span class="font-bold truncate">{{ $item['title'] }}</span>

                        @foreach ($item['attributes'] as $attribute)
                        <span class="flex items-center gap-1.5 text-[#474948] text-xs">
                            <span>{{ $attribute['feature'] }}:</span>
                            @if ($attribute['feature'] === 'رنگ' && preg_match('/^#[0-9a-fA-F]{3,8}$/', $attribute['value']))
                            <span class="inline-block w-4 h-4 rounded-full border border-gray-300"
                                style="background-color: {{ $attribute['value'] }}"></span>
                            @else
                            <span class="font-medium">{{ $attribute['value'] }}</span>
                            @endif
                        </span>
                        @endforeach

                        <span class="text-xs text-[#474948]">
                            تعداد در پک: <b class="in-fa">{{ $item['quantity'] }}</b> عدد
                            @if ($item['unit_weight'] > 0)
                            · وزن هر عدد: <b class="in-fa">{{ rtrim(rtrim(number_format($item['unit_weight'], 3, '.', ''), '0'), '.') }}</b> کیلوگرم
                            @endif
                        </span>
                    </div>

                    {{-- قیمت --}}
                    <div class="shrink-0 flex flex-col gap-1 items-end text-xs">
                        @if ($item['unit_price'] > 0)
                        <span class="text-[#474948]">
                            قیمت واحد: <span class="in-fa">{{ number_format($item['unit_price']) }}</span> تومان
                        </span>
                        <span class="font-bold text-[#0E2E48] text-sm">
                            <span class="in-fa">{{ number_format($item['line_total']) }}</span> تومان
                        </span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        
  </div>
  <div class="grow min-w-0">
                <div class="w-full flex flex-col gap-5 ">
                    <div class="w-full gap-7 flex items-center  ">
                        <div class="w-[50px] h-[50px] bg-[#FBC830] flex items-center justify-center rounded-full max-lg:w-[45px] max-lg:h-[45px]">
                            <svg class = "size-7 fill-[#0E2E48] max-lg:size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M371.1 13.1c-1-5.3-4.6-9.8-9.6-11.9s-10.7-1.5-15.2 1.6L256 65.1 165.7 2.8c-4.5-3.1-10.2-3.7-15.2-1.6s-8.6 6.6-9.6 11.9L121 121 13.1 140.8c-5.3 1-9.8 4.6-11.9 9.6s-1.5 10.7 1.6 15.2L65.1 256 2.8 346.3c-3.1 4.5-3.7 10.2-1.6 15.2s6.6 8.6 11.9 9.6L121 391l19.8 107.9c1 5.3 4.6 9.8 9.6 11.9s10.7 1.5 15.2-1.6L256 446.9l90.3 62.3c4.5 3.1 10.2 3.7 15.2 1.6s8.6-6.6 9.6-11.9L391 391l107.9-19.8c5.3-1 9.8-4.6 11.9-9.6s1.5-10.7-1.6-15.2L446.9 256l62.3-90.3c3.1-4.5 3.7-10.2 1.6-15.2s-6.6-8.6-11.9-9.6L391 121 371.1 13.1zM265.1 97.7l79.1-54.5 17.4 94.5c1.2 6.5 6.3 11.6 12.8 12.8l94.5 17.4-54.5 79.1c-3.8 5.5-3.8 12.7 0 18.2l54.5 79.1-94.5 17.4c-6.5 1.2-11.6 6.3-12.8 12.8l-17.4 94.5-79.1-54.5c-5.5-3.8-12.7-3.8-18.2 0l-79.1 54.5-17.4-94.5c-1.2-6.5-6.3-11.6-12.8-12.8L43.2 344.1l54.5-79.1c3.8-5.5 3.8-12.7 0-18.2L43.2 167.8l94.5-17.4c6.5-1.2 11.6-6.3 12.8-12.8l17.4-94.5 79.1 54.5c5.5 3.8 12.7 3.8 18.2 0zM256 384a128 128 0 1 0 0-256 128 128 0 1 0 0 256zM160 256a96 96 0 1 1 192 0 96 96 0 1 1 -192 0z"/></svg>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span class = "text-[#0E2E48] text-[19px] max-lg:text-[16px]">کیفیت ساخت بالا</span>
                            <span class = "text-[16px] max-lg:text-[13px]">با استاندارد های جهانی</span>
                        </div>
                    </div>
                    <div class="w-full gap-7 flex items-center  ">
                        <div class="w-[50px] h-[50px] bg-[#FBC830] flex items-center justify-center rounded-full max-lg:w-[45px] max-lg:h-[45px]">
                                <svg class = "size-8  fill-[#0E2E48] max-lg:size-5" version="1.1" id="Uploaded to svgrepo.com" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                     viewBox="0 0 32 32" xml:space="preserve">
                                    <style type="text/css">
                                        bentblocks_een{fill:#0B1719;}
                                    </style>
                                    <path class="bentblocks_een" d="M12,18.209c-1.354,0.196-3.01,0.559-3.657,1.206c-1.172,1.172-1.172,3.071,0,4.243
                                    c1.172,1.172,3.071,1.172,4.243,0c0.647-0.647,1.01-2.302,1.206-3.657h4.417c0.196,1.354,0.559,3.01,1.206,3.657
                                    c1.172,1.172,3.071,1.172,4.243,0c1.172-1.172,1.172-3.071,0-4.243c-0.647-0.647-2.302-1.01-3.657-1.206v-4.417
                                    c1.354-0.196,3.01-0.559,3.657-1.206c1.172-1.172,1.172-3.071,0-4.243c-1.171-1.172-3.071-1.172-4.243,0
                                    c-0.647,0.647-1.01,2.302-1.206,3.657h-4.417c-0.196-1.354-0.559-3.01-1.206-3.657c-1.172-1.172-3.071-1.172-4.243,0
                                    c-1.172,1.172-1.172,3.071,0,4.243c0.647,0.647,2.302,1.01,3.657,1.206V18.209z M11.149,22.265
                                    c-0.388,0.366-1.006,0.363-1.391-0.022c-0.382-0.382-0.39-1-0.022-1.392c0.28-0.195,1.048-0.408,1.987-0.575
                                    C11.554,21.214,11.341,21.988,11.149,22.265z M22.265,20.851c0.368,0.391,0.36,1.009-0.022,1.391
                                    c-0.385,0.385-1.003,0.388-1.391,0.022c-0.195-0.28-0.408-1.048-0.575-1.987C21.214,20.446,21.988,20.659,22.265,20.851z
                                     M20.851,9.735c0.387-0.364,1.005-0.365,1.391,0.022c0.382,0.382,0.39,1,0.022,1.392c-0.28,0.195-1.048,0.408-1.986,0.575
                                    C20.446,10.786,20.659,10.012,20.851,9.735z M9.735,11.149c-0.368-0.391-0.36-1.009,0.022-1.391
                                    c0.388-0.388,1.006-0.385,1.392-0.022c0.195,0.28,0.408,1.048,0.575,1.987C10.786,11.554,10.012,11.341,9.735,11.149z M18,14v4h-4
                                    v-4H18z M26,4H6C4.9,4,4,4.9,4,6v20c0,1.1,0.9,2,2,2h20c1.1,0,2-0.9,2-2V6C28,4.9,27.1,4,26,4z M26,26H6V6h20V26z"/>
                                    </svg>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span class = "text-[#0E2E48] text-[19px] max-lg:text-[16px]">طراحی و مدرن مقاومت</span>
                            <span class = "text-[16px] max-lg:text-[13px]">مناسب برای محیط های کاری</span>
                        </div>
                    </div>
                    <div class="w-full flex items-start justify-between -mb-3 max-lg:flex-col">
                        <div class="w-[70%] flex items-center gap-8 max-lg:w-full ">
                            <div class="w-[50px] h-[50px] bg-[#FBC830] flex items-center justify-center rounded-full max-lg:w-[45px] max-lg:h-[45px]">
                                <svg class = "size-7 fill-[#0E2E48] max-lg:size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M464 256A208 208 0 1 1 48 256a208 208 0 1 1 416 0zM0 256a256 256 0 1 0 512 0A256 256 0 1 0 0 256zM232 120V256c0 8 4 15.5 10.7 20l96 64c11 7.4 25.9 4.4 33.3-6.7s4.4-25.9-6.7-33.3L280 243.2V120c0-13.3-10.7-24-24-24s-24 10.7-24 24z"/></svg>
                            </div>
                                <div class="flex flex-col gap-1 ">
                                    <span class = "text-[#0E2E48] text-[19px] max-lg:text-[16px]">دقت و رسرعت بالا</span>
                                    <span class = "text-[16px] max-lg:text-[13px]">در اندازه گیری و وزن</span>
                                </div>
                        </div>
                        <div class=" flex items-center justify-start text-[50px] text-[#0E2E48] max-lg:order-1  max-lg:self-center max-lg:mt-4">
                            <span>{{ '' }}</span>
                        </div>
                    </div>
                </div>
  </div>
 </div>
</section>
</div>
<script>
    let gallery_pack_single_primary_img = document.getElementById('gallery_pack_single_primary_img')
    let gallery_pack_single = document.querySelectorAll('.gallery_pack_single')
    gallery_pack_single.forEach((item) => {
        item.addEventListener('click', function() {
            let src = item.children[0].getAttribute('src')
            gallery_pack_single_primary_img.children[0].setAttribute('src', src)
        })
    })
    let packId = "{{ $pack->id }}"
</script>
<script src="{{ asset('js/singlePack.js') }}"></script>
<script>
document.querySelectorAll('[data-step]').forEach(b=>b.addEventListener('click',()=>{
 const t=[...document.querySelectorAll('.ds-thumb')];if(!t.length)return;
 const i=Math.max(0,t.findIndex(x=>x.classList.contains('ring-2')));
 t[(i+Number(b.dataset.step)+t.length)%t.length].click();}));
document.querySelectorAll('.ds-thumb').forEach(x=>x.addEventListener('click',()=>{
 document.querySelectorAll('.ds-thumb').forEach(y=>y.classList.remove('ring-2','ring-[#FBC830]'));x.classList.add('ring-2','ring-[#FBC830]');}));
</script>
@endsection
