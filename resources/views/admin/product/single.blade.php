@extends('app.document')

@section('title')
    باسکول درختی | {{ $product->title }}
@endsection

@section('content')
    @php
        $primaryPrice = (float) ($product->primary_price ?? 0);
        $secondaryPrice = (float) ($product->secondary_price ?? 0);
        $thirdPrice = (float) ($product->third_price ?? 0);
        $hasThirdPrice = $product->third_price !== null && $product->third_price !== '';
        $isFreeByThirdPrice = $hasThirdPrice && $thirdPrice == 0;
        $finalProductPrice = $hasThirdPrice ? $thirdPrice : ($secondaryPrice > 0 ? $secondaryPrice : $primaryPrice);
        $needsPriceInquiry = !$hasThirdPrice && $finalProductPrice <= 0;
        // اگر قیمت ویژه (third_price) یا قیمت دوم باشد، قیمت اصلی خط می‌خورد (برای رایگان هم قیمت اصلی خط می‌خورد)
        // محصول متغیر موجودی را از خود ترکیب می‌گیرد (با جاوااسکریپت)؛ موجودی صفر فقط برای محصول ساده اینجا بررسی می‌شود
        $isVariableProduct = count($product->product_features ?? []) > 0;
        $outOfStockSimple = !$isVariableProduct && ((int) ($product->count ?? 0)) < 1;
        $hasDisplayedDiscount = !$needsPriceInquiry && $primaryPrice > 0 && $finalProductPrice < $primaryPrice;
    @endphp
<style>
.ds{
    --ds-navy:#031522;--ds-blue:#0B304A;--ds-blue-text:#0E2E48;
    --ds-gold:#FBC830;--ds-gold-hover:#D99A16;--ds-surface:#F1F5F9;
    --ds-border:#E2E8F0;--ds-muted:#64748B;--ds-gold-pale:#FFF7D6;
    color:var(--ds-blue-text);background:#fff;overflow-x:clip;
}
.ds h1,.ds h2,.ds h3,.ds h4,.ds h5,.ds h6{color:var(--ds-navy)}
.ds nav{color:var(--ds-muted)}
.ds nav a{color:var(--ds-blue);transition:color .2s}
.ds nav a:hover{color:var(--ds-gold-hover)}
.ds-in{animation:dsIn .5s ease both}
@keyframes dsIn{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
.ds img{transition:opacity .25s,transform .3s}
.ds .gallery:hover img{transform:scale(1.06)}
.ds .ds-thumb{background:#fff;border-color:var(--ds-border);transition:border-color .2s,box-shadow .2s}
.ds .ds-thumb.ring-2{--tw-ring-color:var(--ds-gold);border-color:var(--ds-gold)}
.ds #mainImage{background:linear-gradient(145deg,#F1F5F9 0%,#fff 100%)}
.ds [data-step]{background:var(--ds-navy)!important;color:#fff!important;border-color:#fff!important}
.ds [data-step]:hover{background:var(--ds-blue)!important}
.ds-cart>div{width:100%;height:4rem}
.ds-cart>div>button:not([data-state]),.ds-cart>div>a{
    width:100%;height:100%;display:flex;align-items:center;justify-content:center;gap:.5rem;
    background:var(--ds-gold)!important;color:var(--ds-navy)!important;border:0;
    border-radius:10px;font-size:20px;font-weight:700;transition:.25s
}
.ds-cart>div>button:not([data-state]):hover:enabled,.ds-cart>div>a:hover{
    background:var(--ds-gold-hover)!important;transform:translateY(-2px)
}
.ds-cart>div>button:active:enabled{transform:scale(.97)}
.ds-cart>div>div{width:100%;height:100%;padding:0;gap:0;background:var(--ds-surface)!important;border:1px solid var(--ds-border);border-radius:10px;overflow:hidden}
.ds-cart [data-state],.ds-cart input{color:var(--ds-blue)!important}
.ds-cart [data-state]{height:100%;font-size:28px;transition:.2s}
.ds-cart [data-state]:hover:enabled{background:var(--ds-surface)}
.ds-cart [data-state]:active{transform:scale(.9)}
.ds-cart .animate-spin{border-color:var(--ds-blue);border-top-color:transparent}
.ds-cart button:disabled{background:#e2e8f0!important;color:#64748b!important;opacity:1!important}
.ds-price{transition:all .3s}
.ds .ds-benefits{background:linear-gradient(110deg,#0B304A 0%,#031522 100%);color:#fff;border-color:#0B304A}
.ds .ds-benefits svg{fill:var(--ds-gold)!important}
.ds .ds-benefits span{color:#fff!important}
.ds .ds-benefits span + span{color:#cbd5e1!important}
.ds .ds-feature-icon{background:var(--ds-gold)!important}
.ds .ds-feature-icon svg{fill:var(--ds-blue)!important}
.ds .ds-feature-icon + div span:first-child{color:var(--ds-blue-text)!important}
.ds .ds-feature-icon + div span:last-child{color:var(--ds-muted)!important}
.ds .ds-description{background:#f8fafc;border:1px solid var(--ds-border);color:var(--ds-blue-text)}
.ds .ds-description :where(p,span,li,strong,b,em,small,div){color:var(--ds-blue-text)!important}
.ds .ds-description :where(h1,h2,h3,h4,h5,h6){color:var(--ds-navy)!important}
.ds .ds-description a{color:var(--ds-blue)!important;text-decoration-color:var(--ds-gold)}
.ds .ds-description a:hover{color:var(--ds-gold-hover)!important}
.ds .product-tab-btn{transition:all .2s}
.ds .product-tab-btn.border-\[\#FBC830\]{color:var(--ds-blue-text)}
@media(prefers-reduced-motion:reduce){.ds *{animation:none!important;transition:none!important}}
</style>
                    @php
                        // ویژگی‌های هم‌نام (مثلاً چند «رنگ») یک‌جا جمع می‌شوند: رنگ: اولی / دومی / سومی
                        $groupedAttributes = collect($product->attributes)
                            ->groupBy(fn($attr) => data_get($attr, 'key'))
                            ->map(fn($items) => $items
                                ->map(fn($item) => data_get($item, 'value'))
                                ->filter(fn($value) => $value !== null && $value !== '')
                                ->unique()
                                ->values())
                            ->filter(fn($values) => $values->isNotEmpty());
                    @endphp
<div class="ds pb-10">
<nav class="w-11/12 max-w-[1800px] mx-auto flex flex-wrap gap-3 items-center text-[20px] max-lg:text-[12px] my-6">
 <a href="{{ route('home') }}">صفحه اصلی</a><span>‹</span>
 @if ($category)
 <form action="{{ route('search.page') }}" method="POST">@csrf<input type="hidden" name="categoryId" value="{{ $category->id }}"><button type="submit" class="cursor-pointer hover:text-[#D99A16] transition">{{ $category->title }}</button></form>
 @else <span>بدون دسته بندی</span> @endif
 <span>‹</span><a href="{{ route('product.show', $product->id) }}">{{ $product->title }}</a>
</nav>
<section class="w-11/12 max-w-[1800px] mx-auto flex gap-10 max-lg:flex-col">
 <div class="ds-in w-1/2 max-lg:w-full flex flex-col gap-4 min-w-0 max-lg:order-last">
  <span class="text-[30px] text-[#0B304A]">{{ $category->title ?? '' }}</span>
  <h1 class="text-[#031522] text-[40px] max-lg:text-[25px] leading-tight">{{ $product->title }}</h1>
  @if ($product->summary)<div class="w-[90%] max-lg:w-full text-[22px] max-lg:text-[16px] leading-10 max-lg:leading-8 text-[#64748B]">{!! $product->summary !!}</div>@endif
  @foreach ($groupedAttributes->except('رنگ')->take(4) as $key => $values)
  <div class="flex gap-3 items-center text-[19px] max-lg:text-[16px] text-[#64748B]"><span class="size-[25px] shrink-0 rounded-full bg-[#FBC830] flex items-center justify-center"><svg class = "size-5 fill-[#031522] max-lg:size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M441 103c9.4 9.4 9.4 24.6 0 33.9L177 401c-9.4 9.4-24.6 9.4-33.9 0L7 265c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l119 119L407 103c9.4-9.4 24.6-9.4 33.9 0z"/></svg></span>{{ $key }}: {{ $values->implode(' / ') }}</div>
  @endforeach
                    @if (!empty($product->product_features))
                        <div class="mt-5 space-y-4" id="productFeatureSelector">
                            <div>
                                <h3 class="font-bold text-sm">انتخاب ویژگی‌های محصول</h3>
                                <p class="text-xs text-[#8c908e] mt-1">
                                    برای مشاهده گزینه‌های بعدی، ابتدا یک مورد را انتخاب کنید.
                                </p>
                            </div>

                            <div id="productFeatureLevels" class="space-y-4"></div>

                            <p id="featureSelectionHint" class="text-xs text-[#8c908e]">
                                لطفاً ویژگی‌های محصول را انتخاب کنید.
                            </p>
                        </div>
                    @endif


  <div class="ds-price flex flex-wrap items-center gap-6 {{ $needsPriceInquiry ? 'hidden' : '' }}" id="priceBox">
   <div class="flex items-baseline gap-2"><span class="mainPrice text-[35px] max-lg:text-[20px]" id="featureMainPrice">{{ $isFreeByThirdPrice ? 'رایگان' : ($needsPriceInquiry ? '' : number_format($finalProductPrice)) }}</span><span class="text-[20px]" id="featurePriceUnit">{{ (!$isFreeByThirdPrice && !$needsPriceInquiry) ? 'تومان' : '' }}</span></div>
   <div class="secondary-price {{ $hasDisplayedDiscount ? 'flex' : 'hidden' }} items-center gap-4" id="featureOldPriceWrap">
    <del class="abolished text-[27px] max-lg:text-[17px] text-[#64748B]" id="featureOldPrice">{{ $hasDisplayedDiscount ? number_format($primaryPrice) : '' }}</del>
    <span class="percent {{ $hasDisplayedDiscount ? '' : 'hidden' }} px-4 py-1 rounded-[20px] border border-[#F5D66E] bg-[#FFF7D6] text-[#0E2E48] text-[18px] max-lg:text-[15px]" id="featureDiscount">{{ $hasDisplayedDiscount ? round((1 - $finalProductPrice / $primaryPrice) * 100).'%' : '' }}</span>
   </div>
  </div>
  <div class="flex gap-6 items-center">
   <div class="ds-cart w-[380px] max-lg:w-full">
<div class="w-full h-12 addToCartBtns" data-product-id="{{ $product->id }}"
                                     data-count="{{ $product->count ?? 0 }}" data-value-ids="[]" data-feature-value-id="" data-weight="{{ $product->weight ?? 0 }}"
                                     data-cart-key="product:{{ $product->id }}"
                                     data-original-price="{{ $product->primary_price ?? 0 }}"
                                     data-special-price="{{ $product->secondary_price ?? '' }}"
                                     data-third-price="{{ $product->third_price ?? '' }}"
                                     data-selected-features="[]">

                                    @if ($needsPriceInquiry)
                                        <a href="tel:{{ $setting['footerPhone'] ?? '' }}" class="grid px-3 py-2 w-full text-xs place-items-center rounded-xl border border-[#FBC830] bg-[#FBC830] text-[#031522] font-bold">
                                            استعلام قیمت
                                        </a>
                                    @elseif ($outOfStockSimple)
                                        <button type="button" disabled class="grid px-3 py-2 w-full text-xs place-items-center rounded-xl border border-[#FBC830] bg-[#FBC830] text-[#031522] font-bold opacity-50 cursor-not-allowed">
                                            ناموجود
                                        </button>
                                    @else
                                        <button type="button" {{ (($product->count ?? 0) < 1) ? 'disabled' : '' }}
                                            onclick="addToCart(this)" data-product-id="{{ $product->id }}"
                                            class="grid px-3 py-2 w-full text-xs shrink-0 place-items-center rounded-xl border border-[#FBC830] bg-[#FBC830] !text-[#031522] font-bold shadow-[0_3px_10px_rgba(76,107,98,0.12)] transition-all duration-200 hover:brightness-110 hover:shadow-[0_5px_14px_rgba(76,107,98,0.18)] active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FBC830] focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 sm:p-2.5 p-1.5">
                                            <svg class = "size-7 fill-current fill-[#031522]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"><path d="M24 0C10.7 0 0 10.7 0 24S10.7 48 24 48H69.5c3.8 0 7.1 2.7 7.9 6.5l51.6 271c6.5 34 36.2 58.5 70.7 58.5H488c13.3 0 24-10.7 24-24s-10.7-24-24-24H199.7c-11.5 0-21.4-8.2-23.6-19.5L170.7 288H459.2c32.6 0 61.1-21.8 69.5-53.3l41-152.3C576.6 57 557.4 32 531.1 32h-411C111 12.8 91.6 0 69.5 0H24zM131.1 80H520.7L482.4 222.2c-2.8 10.5-12.3 17.8-23.2 17.8H161.6L131.1 80zM176 512a48 48 0 1 0 0-96 48 48 0 1 0 0 96zm336-48a48 48 0 1 0 -96 0 48 48 0 1 0 96 0z"/></svg><span>افزودن به سبد خرید</span>
                                        </button>
                                    @endif
                                </div>

                                
   </div>
   @php $isFavorite = in_array($product->id, $favoriteProductIds ?? []); @endphp
   <button
                            type="button"
                            class="favorite-btn shrink-0 w-16 h-16 inline-flex items-center justify-center rounded-[10px] border border-[#E2E8F0] bg-white transition hover:bg-[#FFF7D6] disabled:opacity-60"
                            data-favorited="{{ $isFavorite ? '1' : '0' }}"
                            data-add-url="{{ route('favoriteProduct.add', $product->id) }}"
                            data-remove-url="{{ route('favoriteProduct.remove', $product->id) }}"
                            aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
                            aria-label="{{ $isFavorite ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول' }}"
                            title="{{ $isFavorite ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول' }}"
                        >
                            <svg
                                class="favorite-icon size-8 {{ $isFavorite ? 'text-red-500' : 'text-[#64748B]' }}"
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="{{ $isFavorite ? 'currentColor' : 'none' }}"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                            </svg>
                        </button>
  </div>
  <p class="text-xs text-rose-500 hidden" data-feature-stock-message></p>
  <div class="w-full mt-2 mb-6">
   <h3 class="text-[#0B304A] text-lg max-sm:text-base font-bold mb-3">توضیحات محصول</h3>
   @if ($product->description)
    <div class="ds-description w-full rounded-xl bg-slate-50 border border-slate-200 p-5 max-sm:p-3 text-slate-600 text-[15px] max-lg:text-sm leading-8 max-sm:leading-7">
     {!! $product->description !!}
    </div>
   @elseif ($product->summary)
    <div class="ds-description w-full rounded-xl bg-slate-50 border border-slate-200 p-5 max-sm:p-3 text-slate-600 text-[15px] max-lg:text-sm leading-8 max-sm:leading-7">
     {!! $product->summary !!}
    </div>
   @else
    <div class="w-full rounded-xl bg-slate-50 border border-slate-200 p-5 max-sm:p-3 text-sm text-slate-400">توضیحاتی برای این محصول ثبت نشده است.</div>
   @endif
  </div>
 </div>
 <div class="ds-in w-1/2 max-lg:w-full flex gap-5 max-lg:flex-col-reverse min-w-0 self-start">
  <div class="w-[13%] shrink-0 flex flex-col gap-4 max-h-[560px] overflow-auto p-1 max-lg:w-full max-lg:flex-row">
   <div class="gallery ds-thumb shrink-0 cursor-pointer rounded-[10px] overflow-hidden h-[90px] max-lg:w-[23%] border border-[#E2E8F0] ring-2 ring-[#FBC830]"><img class="size-full object-cover" src="{{ $mainImage ?: asset('storage/default.png') }}" alt="{{ $product->title }}"></div>
   @foreach ($galleryMedia as $media)
   <div class="gallery ds-thumb shrink-0 cursor-pointer rounded-[10px] overflow-hidden h-[90px] max-lg:w-[23%] border border-[#E2E8F0]"><img class="size-full object-cover" loading="lazy" src="{{ asset('storage/' . ($media->media_path ?? 'default.png')) }}" alt="{{ $product->title }}"></div>
   @endforeach
  </div>
  <div class="relative grow min-w-0 min-h-[560px] max-lg:min-h-[300px] max-lg:h-[300px] rounded-[15px] overflow-hidden bg-[#F1F5F9] flex items-center justify-center">
   <img id="mainImage" class="absolute inset-0 size-full object-cover" src="{{ $mainImage ?: asset('storage/default.png') }}" alt="{{ $product->title }}">
   @if ($product->is_best_seller ?? false)<span class="absolute top-6 right-6 px-5 py-2 rounded-[10px] bg-[#FBC830]">پر فروش</span>@endif
   <div class="absolute bottom-6 right-6 flex gap-4"><button type="button" data-step="-1" class="w-[35px] h-[35px] rounded-full bg-[#031522] text-white border border-white text-2xl cursor-pointer transition hover:scale-110">‹</button><button type="button" data-step="1" class="w-[35px] h-[35px] rounded-full bg-[#031522] text-white border border-white text-2xl cursor-pointer transition hover:scale-110">›</button></div>
  </div>
 </div>
</section>
<section class = "ds-benefits w-11/12 max-w-[1800px] mx-auto mt-10 rounded-xl border">
    <div class="ds-in w-full flex bg-transparent items-center p-5 gap-7 rounded-[10px] border-1 border-[#E2E8F0] shadow-sm max-lg:grid max-lg:grid-cols-2 max-lg:gap-3 max-lg:p-3 ">
        <div class="w-[25%] max-lg:w-full max-lg:flex-col flex items-center gap-4 ">
            <svg class = "size-11 fill-[#031522]" viewBox="0 0 32 32" version="1.1" xmlns="http://www.w3.org/2000/svg">
                <title>award</title>
                <path d="M28.641 26.578l-3.799-6.364c1.805-2.055 2.907-4.767 2.907-7.736 0-6.489-5.26-11.749-11.749-11.749s-11.749 5.26-11.749 11.749c0 2.943 1.082 5.633 2.87 7.695l-0.012-0.015-3.832 6.422c-0.111 0.183-0.176 0.404-0.176 0.64 0 0.691 0.56 1.251 1.251 1.251 0.071 0 0.14-0.006 0.207-0.017l-0.007 0.001 2.602-0.426 0.947 2.426c0.175 0.44 0.581 0.753 1.065 0.791l0.004 0c0.032 0.002 0.063 0.004 0.095 0.004 0.46-0 0.863-0.249 1.080-0.619l0.003-0.006 3.775-6.54c0.562 0.1 1.212 0.16 1.875 0.165l0.004 0c0.64-0.005 1.263-0.060 1.87-0.162l-0.069 0.010 3.769 6.526c0.22 0.376 0.622 0.625 1.082 0.625h0c0.031 0 0.063-0.002 0.094-0.004 0.488-0.037 0.896-0.35 1.067-0.783l0.003-0.008 0.947-2.426 2.602 0.426c0.060 0.010 0.129 0.016 0.2 0.016 0.691 0 1.251-0.56 1.251-1.251 0-0.236-0.065-0.457-0.179-0.645l0.003 0.006zM9.48 27.123l-0.369-0.945c-0.193-0.469-0.647-0.793-1.177-0.793-0.067 0-0.132 0.005-0.196 0.015l0.007-0.001-0.947 0.156 2.181-3.655c0.765 0.581 1.638 1.084 2.572 1.47l0.078 0.029zM6.75 12.5c0-5.109 4.141-9.25 9.25-9.25s9.25 4.141 9.25 9.25c0 5.109-4.141 9.25-9.25 9.25v0c-5.106-0.006-9.244-4.144-9.25-9.249v-0.001zM24.168 25.396c-0.060-0.010-0.129-0.016-0.199-0.016-0.527 0-0.978 0.326-1.163 0.787l-0.003 0.008-0.369 0.945-2.135-3.697c1.016-0.408 1.894-0.905 2.693-1.502l-0.031 0.022 2.155 3.609zM16 4.75c-4.28 0-7.75 3.47-7.75 7.75s3.47 7.75 7.75 7.75c4.28 0 7.75-3.47 7.75-7.75v0c-0.005-4.278-3.472-7.745-7.75-7.75h-0zM16 17.75c-2.899 0-5.25-2.351-5.25-5.25s2.351-5.25 5.25-5.25c2.899 0 5.25 2.351 5.25 5.25v0c-0.004 2.898-2.352 5.246-5.25 5.25h-0zM18.666 10.651h-1.129l-0.349-1.072c-0.208-0.459-0.662-0.772-1.188-0.772s-0.981 0.313-1.185 0.764l-0.003 0.008-0.349 1.072h-1.128c-0 0-0 0-0 0-0.69 0-1.25 0.559-1.25 1.25 0 0.414 0.201 0.781 0.512 1.009l0.004 0.002 0.912 0.664-0.349 1.071c-0.039 0.116-0.061 0.249-0.061 0.387 0 0.69 0.56 1.25 1.25 1.25 0.276 0 0.531-0.089 0.738-0.241l-0.004 0.002 0.913-0.663 0.913 0.663c0.203 0.149 0.458 0.238 0.734 0.238 0.69 0 1.25-0.56 1.25-1.25 0-0.138-0.022-0.271-0.064-0.396l0.003 0.009-0.348-1.071 0.912-0.663c0.314-0.23 0.516-0.597 0.516-1.012 0-0.69-0.56-1.25-1.25-1.25-0 0-0 0-0 0h0z"></path>
            </svg>
            <div class="flex flex-col gap-1 items-end justify-center  max-lg:order-1">
                <span class = "text-[#031522] text-[20px] lg:text-nowrap max-lg:text-[17px]">تضمین اصالت کالا</span>
                <span class = "text-[#64748B] lg:text-nowrap max-lg:text-[15px]">همراه با گارانتی معتبر</span>
            </div>
        </div>
        <div class="w-[1px] h-[70px] bg-[#496174] max-lg:hidden"></div>
        <div class="w-[25%] max-lg:w-full max-lg:flex-col flex items-center gap-4">
            <svg class = "size-11 fill-[#031522] max-lg:order-first" viewBox="0 0 17 17" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <g id="SVGRepo_bgCarrier" stroke-width="0"/>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"/>
                <g id="SVGRepo_iconCarrier"> <path d="M15.668 6.017c-0.957-3.557-3.863-6.017-7.168-6.017-3.295 0-6.212 2.464-7.168 6.017-0.747 0.082-1.332 0.712-1.332 1.483v4c0 0.625 0.382 1.16 0.924 1.385 0.194 1.747 1.663 3.115 3.461 3.115h2.707c0.207 0.581 0.757 1 1.408 1h3c0.827 0 1.5-0.673 1.5-1.5s-0.673-1.5-1.5-1.5h-3c-0.651 0-1.201 0.419-1.408 1h-2.707c-1.208 0-2.217-0.86-2.449-2h1.064v-1h1v-5h-1v-1h-0.606c0.913-2.961 3.352-5 6.106-5 2.762 0 5.193 2.037 6.106 5h-0.606v1h-1v5h1v1h1.506c0.824 0 1.494-0.673 1.494-1.5v-4c0-0.771-0.585-1.401-1.332-1.483zM8.5 15h3c0.275 0 0.5 0.224 0.5 0.5s-0.225 0.5-0.5 0.5h-3c-0.275 0-0.5-0.224-0.5-0.5s0.225-0.5 0.5-0.5zM2 12h-0.506c-0.272 0-0.494-0.224-0.494-0.5v-4c0-0.276 0.222-0.5 0.494-0.5h0.506v5zM16 11.5c0 0.276-0.222 0.5-0.494 0.5h-0.506v-5h0.506c0.272 0 0.494 0.224 0.494 0.5v4z"/></g>
            </svg>
            <div class="flex flex-col gap-1 items-end justify-center">
                <span class = "text-[#031522] text-[20px] lg:text-nowrap max-lg:text-[17px]">پشتیبانی تخصصی</span>
                <span class = "text-[#64748B] lg:text-nowrap max-lg:text-[15px]">پاسخگویی در تمام ساعات</span>
            </div>
        </div>
        <div class="w-[1px] h-[70px] bg-[#496174] max-lg:hidden"></div>
        <div class="w-[25%] max-lg:w-full max-lg:flex-col flex items-center gap-4 ">
            <svg class = "size-11 fill-[#031522] max-lg:order-first" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"><path d="M112 0C85.5 0 64 21.5 64 48V96H16c-8.8 0-16 7.2-16 16s7.2 16 16 16H64 272c8.8 0 16 7.2 16 16s-7.2 16-16 16H64 48c-8.8 0-16 7.2-16 16s7.2 16 16 16H64 240c8.8 0 16 7.2 16 16s-7.2 16-16 16H64 16c-8.8 0-16 7.2-16 16s7.2 16 16 16H64 208c8.8 0 16 7.2 16 16s-7.2 16-16 16H64V416c0 53 43 96 96 96s96-43 96-96H384c0 53 43 96 96 96s96-43 96-96h32c17.7 0 32-14.3 32-32s-14.3-32-32-32V288 256 237.3c0-17-6.7-33.3-18.7-45.3L512 114.7c-12-12-28.3-18.7-45.3-18.7H416V48c0-26.5-21.5-48-48-48H112zM544 237.3V256H416V160h50.7L544 237.3zM160 368a48 48 0 1 1 0 96 48 48 0 1 1 0-96zm272 48a48 48 0 1 1 96 0 48 48 0 1 1 -96 0z"/></svg>
            <div class="flex flex-col gap-1 items-end justify-center">
                <span class = "text-[#031522] text-[20px] lg:text-nowrap max-lg:text-[17px]">ارسال سریع</span>
                <span  class = "text-[#64748B] lg:text-nowrap max-lg:text-[15px]">به سراسر کشور</span>
            </div>
        </div>
        <div class="w-[1px] h-[70px] bg-[#496174] max-lg:hidden"></div>
        <div class="w-[25%] max-lg:w-full max-lg:flex-col flex items-center gap-4 ">
            <svg class = "fill-[#031522] size-11 max-lg:order-first" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M243.5 37.3c8-3.4 17-3.4 25 0l176.7 75c11.3 4.8 18.9 15.5 18.8 27.6c-.5 94-39.4 259.8-195.5 334.5c-7.9 3.8-17.2 3.8-25.1 0C87.3 399.6 48.5 233.8 48 139.8c-.1-12.1 7.5-22.8 18.8-27.6l176.7-75zM281 7.8c-16-6.8-34-6.8-50 0L54.3 82.8c-22 9.3-38.4 31-38.3 57.2c.5 99.2 41.3 280.7 213.6 363.2c16.7 8 36.1 8 52.8 0C454.7 420.7 495.5 239.2 496 140c.1-26.2-16.3-47.9-38.3-57.2L281 7.8zm82.3 195.5c6.2-6.2 6.2-16.4 0-22.6s-16.4-6.2-22.6 0L224 297.4l-52.7-52.7c-6.2-6.2-16.4-6.2-22.6 0s-6.2 16.4 0 22.6l64 64c6.2 6.2 16.4 6.2 22.6 0l128-128z"/></svg>
            <div class="flex flex-col gap-1  items-end justify-center">
                <span class = "text-[#031522] text-[20px] lg:text-nowrap max-lg:text-[17px]">7روز ضمانت بازگشت</span>
                <span class = "text-[#64748B] lg:text-nowrap max-lg:text-[15px]">در صورت وجود مشکل</span>
            </div>
        </div>
    </div>
</section>
<section class="w-11/12 max-w-[1800px] mx-auto mt-10" id="productTabs">
 <div class="ds-in bg-white border border-[#E2E8F0] shadow-sm rounded-[10px] p-8 max-lg:p-3 flex gap-8 max-lg:flex-col">
  <div class="w-[60%] max-lg:w-full min-w-0">
   <div class="flex gap-6 text-[20px] max-lg:text-[15px] max-lg:justify-between border-b border-[#E2E8F0] overflow-x-auto"><button type="button" class="product-tab-btn py-3 px-4 whitespace-nowrap border-b-4 transition-all cursor-pointer border-[#FBC830] text-[#0E2E48] font-bold" data-tab="specifications">مشخصات فنی</button><button type="button" class="product-tab-btn py-3 px-4 whitespace-nowrap border-b-4 transition-all cursor-pointer border-transparent text-[#64748B] font-medium" data-tab="reviews">نظرات کاربران</button></div>
<!-- Specifications: ویژگی‌های محصول -->
        <div class="product-tab-content py-5" id="specifications">
            @if ($groupedAttributes->isNotEmpty())
                <div class="w-full ">
                    @foreach ($groupedAttributes as $attrKey => $attrValues)
                        <div class="flex flex-row items-center border-b border-[#E2E8F0] last:border-0">

                            <div class="w-1/3 sm:w-1/4 text-[#0E2E48] text-[17px] lg:text-[20px] py-3 leading-[2.17]">
                                {{ $attrKey }}
                            </div>

                            <div class="w-2/3 sm:w-3/4 py-3 pr-3">
                                @if ($attrKey === 'رنگ')
                                    <div class="flex flex-wrap items-center gap-2">
                                        @foreach ($attrValues as $color)
                                            <span class="size-7 rounded-full shadow-sm border border-black/5"
                                                  style="background-color: {{ $color }}"
                                                  title="{{ $color }}"></span>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-xs sm:text-sm leading-[2.17]">
                                        {{ $attrValues->implode(' / ') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-[#64748B]">مشخصاتی برای این محصول ثبت نشده است.</p>
            @endif
        </div>

        <!-- Reviews: نظر کاربران -->
        <div class="product-tab-content hidden py-5" id="reviews">
            <p class="text-sm text-[#64748B]">هنوز نظری برای این محصول ثبت نشده است.</p>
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
                                    <path  d="M12,18.209c-1.354,0.196-3.01,0.559-3.657,1.206c-1.172,1.172-1.172,3.071,0,4.243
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
                            <!-- <span>{{ $product->brand->title ?? '' }}</span> -->
                             @if($product->brand)
                             <img src="{{asset('/storage/' . $product->brand->logo_path ?? '')}}" alt="">
                             @endif
                        </div>
                    </div>
                </div>
  </div>
 </div>
</section>
@if (collect($relatedProducts ?? [])->isNotEmpty())
<div class="w-11/12 max-w-[1800px] mx-auto flex items-center gap-2 my-10"><span class="text-[25px]">محصولات مشابه</span><div class="w-[70px] h-1 bg-[#F2CE56]"></div></div>
<section class="w-11/12 max-w-[1800px] mx-auto flex gap-4 overflow-x-auto snap-x py-2">
 @foreach ($relatedProducts as $related)
 <a href="{{ route('product.show', $related->id) }}" class="ds-card snap-start shrink-0 w-[19%] max-lg:w-full flex flex-col justify-between gap-5 p-7 bg-white border border-[#E2E8F0] shadow-sm rounded-[10px]">
  <img class="w-full h-[250px] object-contain" loading="lazy" src="{{ asset('storage/' . ($related->image ?? 'default.png')) }}" alt="{{ $related->title }}">
  <span class="text-[20px]">{{ $related->title }}</span>
  <span class="h-[40px] flex items-center justify-center rounded-[20px] bg-[#FBC830]">مشاهده و خرید</span>
 </a>
 @endforeach
</section>
@endif
</div>
<script>
document.querySelectorAll('[data-step]').forEach(b=>b.addEventListener('click',()=>{
 const t=[...document.querySelectorAll('.ds-thumb')];if(!t.length)return;
 const i=Math.max(0,t.findIndex(x=>x.classList.contains('ring-2')));
 t[(i+Number(b.dataset.step)+t.length)%t.length].click();}));
document.querySelectorAll('.ds-thumb').forEach(x=>x.addEventListener('click',()=>{
 document.querySelectorAll('.ds-thumb').forEach(y=>y.classList.remove('ring-2','ring-[#FBC830]'));x.classList.add('ring-2','ring-[#FBC830]');}));
</script>
    <script>
        window.productId = @json((string) $product->id);
        window.productFeatureTree = @json($product->product_features ?? []);
        const inquiryPhone = @json($setting['footerPhone'] ?? '');
        window.footerPhone = inquiryPhone;

        // ---------- گالری ----------
        document.querySelectorAll('.gallery').forEach(item => {
            item.addEventListener('click', () => {
                const image = item.querySelector('img');
                const main = document.getElementById('mainImage');

                if (image && main) main.src = image.src;
            });
        });

        (() => {
            const tree = Array.isArray(window.productFeatureTree) ?
                window.productFeatureTree :
                [];

            const levels = document.getElementById('productFeatureLevels');
            const hint = document.getElementById('featureSelectionHint');
            const selectorExists = !!levels;
            const selectedPath = [];
            let selectedLeaf = null;

            const CART_ICON = `افزودن به سبد خرید`;

            const ADD_BTN_CLASS =
                'grid w-full h-full px-3 py-1.5 text-white font-bold text-xs shrink-0 place-items-center rounded-xl border border-[#0E2E48] bg-[#0E2E48] shadow-[0_3px_10px_rgba(76,107,98,0.12)] transition-all duration-200 hover:brightness-110 hover:shadow-[0_5px_14px_rgba(76,107,98,0.18)] active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0E2E48] focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 sm:p-2.5 p-1.5';

            const money = value => Number(value || 0).toLocaleString('fa-IR');
            const getValues = feature => Array.isArray(feature?.values) ? feature.values : [];
            const getChildren = value => Array.isArray(value?.children) ? value.children : [];

            const isDefaultValue = value =>
                value?.is_default === true ||
                value?.is_default === 1 ||
                value?.is_default === '1' ||
                value?.isDefault === true ||
                value?.isDefault === 1 ||
                value?.isDefault === '1';

            const inquiryHtml = () => `
                <a href="tel:${inquiryPhone}" aria-label="استعلام قیمت" title="استعلام قیمت"
                   class="${ADD_BTN_CLASS} cursor-pointer">
                    <span class="text-xs font-bold">استعلام قیمت</span>
                </a>`;

            const outOfStockHtml = () => `
                <button type="button" disabled aria-label="ناموجود" title="ناموجود"
                        class="${ADD_BTN_CLASS} opacity-50 cursor-not-allowed">
                    <span class="text-xs font-bold">ناموجود</span>
                </button>`;

            // ---------- ابزارهای سبد خرید ----------
            function getCartProducts() {
                try {
                    const products = JSON.parse(localStorage.getItem('baskoolderakhtiproducts') || '[]');
                    return Array.isArray(products) ? products : [];
                } catch (error) {
                    return [];
                }
            }

            function getCartItemKey(product) {
                if (typeof getProductCartKey === 'function') {
                    return String(getProductCartKey(product));
                }

                return String(
                    product.cart_key ||
                    (product.feature_value_id ?
                        `${product.id}:${product.feature_value_id}` :
                        `product:${product.id}`)
                );
            }

            function findInCart(cartKey, products = getCartProducts()) {
                if (!cartKey) return null;

                return products.find(product => getCartItemKey(product) === String(cartKey)) || null;
            }

            // همه‌ی کنترل‌ها (دسکتاپ + نوار پایین موبایل) را با سبد همگام می‌کند
            function syncAllControls() {
                if (typeof renderProductQuantityControl !== 'function') return;

                const products = getCartProducts();

                document.querySelectorAll('.addToCartBtns').forEach(control => {
                    const cartKey = String(control.dataset.cartKey || '');
                    if (!cartKey) return;

                    const saved = findInCart(cartKey, products);

                    if (saved) {
                        renderProductQuantityControl(control, saved);
                    }
                });
            }


            // ---------- محصول ساده (بدون ویژگی) ----------
            function applySimpleProductStock() {
                if (tree.length) return; // محصول متغیر کارش با updateCartControls است

                document.querySelectorAll('.addToCartBtns').forEach(control => {
                    const stock = Number(control.dataset.count || 0);
                    const originalPrice = Number(control.dataset.originalPrice || 0);
                    const specialPrice = Number(control.dataset.specialPrice || 0);
                    const hasThird = control.dataset.thirdPrice !== undefined && control.dataset.thirdPrice !== '';
                    const thirdPrice = Number(control.dataset.thirdPrice || 0);
                    const freeByThird = hasThird && thirdPrice === 0;
                    const finalPrice = hasThird ? thirdPrice : (specialPrice > 0 ? specialPrice : originalPrice);

                    // کنترل + / تعداد / − (محصول داخل سبد) نباید پاک شود
                    if (control.querySelector('input[type="number"]')) return;

                    // قیمت معتبر = قیمت سوم (حتی صفر) یا قیمت نهایی بزرگ‌تر از صفر
                    if (stock >= 1 && (hasThird || finalPrice > 0)) return;

                    // بدون قیمت ← استعلام قیمت ، قیمت دارد ولی موجودی ندارد ← ناموجود
                    control.innerHTML = (!hasThird && finalPrice <= 0) ? inquiryHtml() : outOfStockHtml();
                });
            }

            // ---------- پیش‌فرض‌ها ----------
            function resolveDefaultLeaf(value) {
                if (!value) return null;

                let currentValue = value;
                let safety = 0;

                while (getChildren(currentValue).length) {
                    if (++safety > 100) return null;

                    const childFeatures = getChildren(currentValue);

                    if (childFeatures.length !== 1) return null;

                    const childFeature = childFeatures[0];
                    const defaults = getValues(childFeature).filter(isDefaultValue);

                    if (defaults.length !== 1) return null;

                    currentValue = defaults[0];
                }

                return currentValue;
            }

            function markOptionSelected(option) {
                if (!option) return;

                const siblings = option.parentElement?.children || [];

                [...siblings].forEach(element => {
                    element.classList.remove('ring-3', 'ring-[#FBC830]');
                    element.classList.add('ring-1', 'ring-[#D5DFE4]');
                });

                option.classList.remove('ring-1', 'ring-[#D5DFE4]');
                option.classList.add('ring-3', 'ring-[#FBC830]');
            }

            function updatePrice(value) {
                const primary = Number(value?.original_price || 0);
                const special = Number(value?.special_price || 0);
                const hasThird = value?.third_price !== null && value?.third_price !== undefined && value?.third_price !== '';
                const third = Number(value?.third_price || 0);
                const freeByThird = hasThird && third === 0;
                const finalPrice = hasThird ? third : (special > 0 ? special : primary);
                const needsInquiry = !hasThird && finalPrice <= 0;
                // قیمت اصلی هر وقت قیمت ویژه (حتی رایگان) از آن کمتر باشد خط می‌خورد
                const showOldPrice = !needsInquiry && primary > 0 && finalPrice < primary;
                const hasDiscount = showOldPrice;

                const oldWrap = document.getElementById('featureOldPriceWrap');
                const oldPrice = document.getElementById('featureOldPrice');
                const discount = document.getElementById('featureDiscount');
                const main = document.getElementById('featureMainPrice');
                const mobileOld = document.getElementById('mobileOldPrice');
                const mobileMain = document.getElementById('mobileMainPrice');

                // وقتی قیمت ندارد، متن «استعلام قیمت» فقط روی دکمه می‌آید؛ بخش قیمت کامل مخفی می‌شود
                const priceBoxEl = document.getElementById('priceBox');
                const footerPriceEl = document.getElementById('footer-price');
                const mobileControl = document.getElementById('mobileCartControl');
                if (priceBoxEl) priceBoxEl.classList.toggle('hidden', needsInquiry);
                if (footerPriceEl) {
                    footerPriceEl.classList.toggle('hidden', needsInquiry);
                    footerPriceEl.classList.toggle('flex', !needsInquiry);
                }
                if (mobileControl) {
                    mobileControl.classList.toggle('w-full', needsInquiry);
                    mobileControl.classList.toggle('w-1/2', !needsInquiry);
                }

                if (main) main.textContent = freeByThird ? 'رایگان' : (needsInquiry ? '' : money(finalPrice));
                if (mobileMain) mobileMain.textContent = freeByThird ? 'رایگان' : (needsInquiry ? '' : money(finalPrice));
                const unit = document.getElementById('featurePriceUnit');
                const mobileUnit = document.getElementById('mobilePriceUnit');
                if (unit) unit.textContent = (!freeByThird && !needsInquiry) ? 'تومان' : '';
                if (mobileUnit) mobileUnit.textContent = (!freeByThird && !needsInquiry) ? 'تومان' : '';

                if (oldWrap) {
                    oldWrap.classList.toggle('hidden', !showOldPrice);
                    oldWrap.classList.toggle('flex', showOldPrice);
                }

                if (oldPrice) oldPrice.textContent = showOldPrice ? money(primary) : '';

                if (mobileOld) {
                    mobileOld.textContent = showOldPrice ? money(primary) : '';
                    mobileOld.classList.toggle('hidden', !showOldPrice);
                }

                if (discount) {
                    discount.textContent = hasDiscount ?
                        Math.round((1 - finalPrice / primary) * 100).toLocaleString('fa-IR') + '٪' :
                        '';

                    discount.classList.toggle('hidden', !hasDiscount);
                }
            }

            function updateCartControls(value, path = []) {
                selectedLeaf = value;

                const isLeaf = !!value && getChildren(value).length === 0;
                const stock = isLeaf ? Number(value.count || 0) : 0;
                const valueId = isLeaf ? value.id : '';
                const cartKey = isLeaf ? `${window.productId}:${valueId}` : '';
                const selectedFeatures = isLeaf ? path : [];

                const hasThird = isLeaf && value.third_price !== null &&
                    value.third_price !== undefined && value.third_price !== '';
                const thirdPrice = hasThird ? Number(value.third_price) : null;
                const primaryPrice = isLeaf ? Number(value.original_price || 0) : 0;
                const leafPrice = isLeaf
                    ? (hasThird
                        ? thirdPrice
                        : (Number(value.special_price || 0) > 0
                            ? Number(value.special_price)
                            : primaryPrice))
                    : 0;
                const noPrice = isLeaf && leafPrice <= 0 && !hasThird;

                document.querySelectorAll('.addToCartBtns').forEach(control => {
                    // ابتدا مشخصات متغیر انتخاب‌شده را ثبت می‌کنیم تا توابع سبد خرید
                    // هیچ‌وقت با dataset متغیر قبلی اجرا نشوند.
                    control.dataset.productId = String(window.productId);
                    control.dataset.featureValueId = isLeaf ? String(valueId) : '';
                    control.dataset.cartKey = cartKey;
                    control.dataset.count = String(stock);
                    control.dataset.noPrice = noPrice ? '1' : '';
                    control.dataset.originalPrice = isLeaf && value.original_price != null
                        ? String(value.original_price)
                        : '';
                    control.dataset.specialPrice = isLeaf && value.special_price != null
                        ? String(value.special_price)
                        : '';
                    control.dataset.thirdPrice = isLeaf && value.third_price != null
                        ? String(value.third_price)
                        : '';
                    control.dataset.weight = isLeaf && value.weight != null
                        ? String(value.weight)
                        : '';
                    control.dataset.selectedFeatures = JSON.stringify(selectedFeatures);
                    control.dataset.valueIds = JSON.stringify(
                        isLeaf ? path.map(item => Number(item.id)) : []
                    );

                    // اگر همین ترکیب از قبل در سبد است، کنترل تعداد آن حفظ شود.
                    const inCart = isLeaf ? findInCart(cartKey) : null;
                    if (inCart && typeof renderProductQuantityControl === 'function') {
                        renderProductQuantityControl(control, inCart);

                        const quantityInput = control.querySelector('input[type="number"]');
                        const plusButton = control.querySelector('button[data-state="+"]');
                        if (quantityInput && plusButton) {
                            const currentQuantity = Number(quantityInput.value || 0);
                            const reachedStock = stock < 1 || currentQuantity >= stock;
                            plusButton.disabled = reachedStock;
                            plusButton.classList.toggle('cursor-no-drop', reachedStock);
                            plusButton.classList.toggle('opacity-50', reachedStock);
                            plusButton.classList.toggle('cursor-pointer', !reachedStock);
                        }
                        return;
                    }

                    // وضعیت هر انتخاب از نو ساخته می‌شود؛ بنابراین اگر قبلاً استعلام
                    // یا ناموجود بوده، انتخاب بعدی می‌تواند دکمه خرید شود.
                    if (noPrice) {
                        control.innerHTML = inquiryHtml();
                        return;
                    }

                    if (isLeaf && stock < 1) {
                        control.innerHTML = outOfStockHtml();
                        return;
                    }

                    if (!isLeaf) {
                        control.innerHTML = `
                            <button type="button" disabled
                                    aria-label="ابتدا زیرمجموعه را انتخاب کنید"
                                    title="ابتدا زیرمجموعه را انتخاب کنید"
                                    class="${ADD_BTN_CLASS} opacity-50 cursor-not-allowed">
                                <span class="text-xs font-bold">ابتدا زیرمجموعه را انتخاب کنید</span>
                            </button>`;
                        return;
                    }

                    control.innerHTML = `
                        <button type="button"
                                onclick="addToCart(this)"
                                aria-label="افزودن به سبد خرید"
                                title="افزودن به سبد خرید"
                                class="${ADD_BTN_CLASS} cursor-pointer">
                            ${CART_ICON}
                        </button>`;
                });

                document.querySelectorAll('[data-feature-stock-message]').forEach(stockMessage => {
                    stockMessage.textContent = isLeaf
                        ? (stock > 0
                            ? `موجودی: ${stock.toLocaleString('fa-IR')} عدد`
                            : 'این ترکیب در حال حاضر موجود نیست.')
                        : '';
                    stockMessage.classList.toggle('hidden', !isLeaf);
                });

                if (isLeaf) updatePrice(value);
            }

            function renderFeature(feature, depth) {
                if (!feature || !levels) return;

                const values = getValues(feature);
                if (!values.length) return;

                const wrapper = document.createElement('section');
                wrapper.className = 'space-y-2';

                const title = document.createElement('h4');
                title.className = 'text-sm font-bold';
                title.textContent = feature.name || feature.title || 'انتخاب ویژگی';

                wrapper.appendChild(title);

                const options = document.createElement('div');
                options.className = 'flex flex-wrap gap-4';

                values.forEach(value => {
                    const option = document.createElement('button');

                    option.type = 'button';
                    option.dataset.valueId = String(value.id ?? '');
                    option.dataset.featureDepth = String(depth);

                    if (feature.name == 'رنگ') {
                        option.className =
                            `rounded-full border-2 border-white size-7 bg-[${value.name}] text-xs shadow-[0_2px_7px_rgba(76,107,98,0.18)] transition hover:shadow-[0_3px_10px_rgba(76,107,98,0.24)] ring-1 ring-offset-2 ring-[#0E2E48] featureButtons`;
                    } else {
                        option.className =
                            'rounded-xl border border-[#0E2E48] bg-[#0E2E48] text-white in-fa px-4 py-2 text-xs font-semibold shadow-[0_2px_8px_rgba(76,107,98,0.10)] transition-all duration-200 hover:brightness-110 hover:shadow-[0_4px_12px_rgba(76,107,98,0.18)] ring-1 ring-offset-2 ring-[#D5DFE4] featureButtons';

                        option.textContent = value.name || value.title || '—';
                    }

                    option.addEventListener('click', () => {
                        selectedPath.splice(depth);

                        selectedPath.push({
                            feature: feature.name || feature.title || '',
                            value: value.name || value.title || '',
                            id: value.id
                        });

                        markOptionSelected(option);

                        while (levels.children.length > depth + 1) {
                            levels.lastElementChild.remove();
                        }

                        const children = getChildren(value);

                        if (children.length) {
                            children.forEach(childFeature =>
                                renderFeature(childFeature, depth + 1)
                            );

                            const defaultLeaf = resolveDefaultLeaf(value);

                            if (defaultLeaf) {
                                const defaultPath = [...selectedPath];
                                let currentValue = value;
                                let defaultDepth = depth + 1;

                                while (getChildren(currentValue).length) {
                                    const childFeature = getChildren(currentValue)[0];
                                    const defaultValue = getValues(childFeature).find(isDefaultValue);

                                    if (!defaultValue) break;

                                    defaultPath.push({
                                        feature: childFeature.name || childFeature.title || '',
                                        value: defaultValue.name || defaultValue.title || '',
                                        id: defaultValue.id,
                                        is_default: true
                                    });

                                    const defaultOption = [
                                        ...levels.querySelectorAll('[data-feature-depth]')
                                    ].find(element =>
                                        element.dataset.featureDepth === String(defaultDepth) &&
                                        element.dataset.valueId === String(defaultValue.id)
                                    );

                                    if (defaultOption) markOptionSelected(defaultOption);

                                    defaultDepth++;
                                    currentValue = defaultValue;
                                }

                                selectedPath.splice(0, selectedPath.length, ...defaultPath);

                                updateCartControls(defaultLeaf, defaultPath);

                                if (hint) {
                                    hint.textContent =
                                        'قیمت و موجودی بر اساس زیرشاخه پیش‌فرض محاسبه شده است؛ در صورت تمایل می‌توانید گزینه دیگری انتخاب کنید.';
                                }
                            } else {
                                updateCartControls(null);

                                if (hint) {
                                    hint.textContent =
                                        'برای مشاهده قیمت و موجودی، زیرشاخه را انتخاب کنید.';
                                }
                            }
                        } else {
                            updateCartControls(value, [...selectedPath]);

                            if (hint) hint.textContent = 'ترکیب موردنظر انتخاب شد.';
                        }
                    });

                    options.appendChild(option);
                });

                wrapper.appendChild(options);
                levels.appendChild(wrapper);
            }

            // ---------- راه‌اندازی ----------
            if (selectorExists && tree.length) {
                tree.forEach(feature => renderFeature(feature, 0));

                const cartProduct = getCartProducts().find(item =>
                    String(item.id) === String(window.productId) &&
                    Array.isArray(item.selected_features) &&
                    item.selected_features.length
                );

                let restored = false;

                // بازیابی مسیر انتخاب‌شده از سبد خرید
                if (cartProduct) {
                    const savedPath = cartProduct.selected_features;

                    for (let depth = 0; depth < savedPath.length; depth++) {
                        const option = [...levels.querySelectorAll('[data-feature-depth]')]
                            .find(element =>
                                element.dataset.featureDepth === String(depth) &&
                                element.dataset.valueId === String(savedPath[depth].id)
                            );

                        if (!option) break;

                        option.click();
                        restored = true;
                    }
                }

                // اگر چیزی بازیابی نشد، انتخاب پیش‌فرض
                // if (!restored) {
                //     const firstRootValue = getValues(tree[0])[0];
                //
                //     const firstRootOption = firstRootValue ?
                //         [...levels.querySelectorAll('[data-feature-depth="0"]')]
                //         .find(element => element.dataset.valueId === String(firstRootValue.id)) :
                //         null;
                //
                //     if (firstRootOption) {
                //         firstRootOption.click();
                //     } else {
                //         updateCartControls(null);
                //     }
                // }


                // اگر چیزی بازیابی نشد، انتخاب پیش‌فرض
                if (!restored) {
                    const defaultRootValue = getValues(tree[0]).find(isDefaultValue);

                    const firstRootOption = defaultRootValue ?
                        [...levels.querySelectorAll('[data-feature-depth="0"]')]
                            .find(element => element.dataset.valueId === String(defaultRootValue.id)) :
                        null;

                    if (firstRootOption) {
                        firstRootOption.click();
                    } else {
                        updateCartControls(null);
                    }
                }


            } else if (selectorExists) {
                document.getElementById('productFeatureSelector')?.classList.add('hidden');

            } else {
                // محصول ساده: applySimpleProductStock حالت «استعلام قیمت» یا «ناموجود» را اعمال می‌کند
            }
            applySimpleProductStock();
            // ---------- همگام‌سازی نهایی با سبد خرید ----------
            // بعد از کامل شدن همه‌ی اسکریپت‌ها (رفرش، و برگشت از کش موبایل)
            // function runFinalSync() {
            //     requestAnimationFrame(syncAllControls);
            // }
            function runFinalSync() {
                requestAnimationFrame(() => {
                    syncAllControls();
                    applySimpleProductStock();
                });
            }

            if (document.readyState === 'complete') {
                runFinalSync();
            } else {
                window.addEventListener('load', runFinalSync, {
                    once: true
                });
            }

            window.addEventListener('pageshow', event => {
                if (event.persisted) runFinalSync();
            });
        })();
    </script>
    <script>
        // ---------- پسندیده‌ها ----------
        document.addEventListener('click', function (event) {
            const button = event.target.closest('.favorite-btn');

            if (!button || button.disabled) return;

            const isFavorite = button.dataset.favorited === '1';
            const url = isFavorite ? button.dataset.removeUrl : button.dataset.addUrl;
            const icon = button.querySelector('.favorite-icon');

            if (!url || !icon) return;

            const previousIcon = icon.innerHTML;
            button.disabled = true;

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
                        const label = newState ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول';

                        // هر دو دکمه‌ی دسکتاپ و موبایل را هم‌زمان به‌روزرسانی کن
                        document.querySelectorAll('.favorite-btn').forEach(favoriteButton => {
                            favoriteButton.dataset.favorited = newState ? '1' : '0';
                            favoriteButton.setAttribute('aria-pressed', newState ? 'true' : 'false');
                            favoriteButton.setAttribute('aria-label', label);
                            favoriteButton.setAttribute('title', label);

                            const favoriteIcon = favoriteButton.querySelector('.favorite-icon');
                            if (!favoriteIcon) return;

                            favoriteIcon.innerHTML = `
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                            `;

                            favoriteIcon.setAttribute('fill', newState ? 'currentColor' : 'none');
                            favoriteIcon.classList.toggle('text-red-500', newState);
                            favoriteIcon.classList.toggle('text-[#64748B]', !newState);
                        });
                    } else {
                        icon.innerHTML = previousIcon;
                        alert(response.message || 'عملیات انجام نشد.');
                    }
                },

                error: function (xhr) {
                    icon.innerHTML = previousIcon;
                    alert(xhr.responseJSON?.message || 'خطا در ثبت علاقه‌مندی');
                },

                complete: function () {
                    icon.classList.remove('animate-spin');
                    button.disabled = false;
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const tabs = document.querySelectorAll('.product-tab-btn');
            const contents = document.querySelectorAll('.product-tab-content');

            if (!tabs.length) return;

            // لینک‌های «مشاهده همه / مشاهده ویژگی ها» تب مشخصات را باز می‌کنند
            document.querySelectorAll('[data-open-tab]').forEach(link => {
                link.addEventListener('click', function () {
                    const tab = document.querySelector(`.product-tab-btn[data-tab="${this.dataset.openTab}"]`);

                    if (tab) tab.click();
                });
            });

            tabs.forEach(tab => {
                tab.addEventListener('click', function () {

                    const target = this.dataset.tab;

                    tabs.forEach(item => {
                        item.classList.remove('border-[#FBC830]', 'text-[#0E2E48]', 'font-bold');
                        item.classList.add('border-transparent', 'text-[#64748B]', 'font-medium');
                    });

                    this.classList.add('border-[#FBC830]', 'text-[#0E2E48]', 'font-bold');
                    this.classList.remove('border-transparent', 'text-[#64748B]', 'font-medium');

                    contents.forEach(content => {
                        content.classList.toggle('hidden', content.id !== target);
                    });

                });
            });

        });
    </script>
@endsection
