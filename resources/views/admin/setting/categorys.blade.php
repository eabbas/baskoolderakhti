@extends('admin.app.dashboard')
@section('title', 'باسکول درختی | تنظیمات دسته بندی ')
@section('content')
<div class="max-w-4xl mx-auto">

    <div id="successMessage"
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
                {{ session('success') }}
            </p>
           
        </div>

        <button type="button"
            onclick="this.closest('#successMessage').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-gray-400 hover:bg-gray-100 hover:text-gray-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- عنوان صفحه -->
    <div class="mb-8 mt-14 lg:mt-10">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">تنظیمات دسته بندی ها</h1>
    </div>

    <form class="space-y-6" action="{{ route('setting.sroresettingCategory') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- ==================== تبلیغ بالا (Top Ads) ==================== -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                    </svg>
                     دسته بندی        
                </h2>
            </div>

            <div class="p-6 space-y-5">
                <!-- تصویر تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">تصویر دسته بندی</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="topBannerPreview1" src="{{ $setting['categoryImg1'] ? asset('storage/'.($setting['categoryImg1'] ?? 'default.png')) : '' }}" alt=""
                                class="w-full h-32 object-contain rounded-lg mb-3 {{ isset($setting['categoryImg1']) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[categoryImg1]" class="hidden" accept="image/*" onchange="previewImage(event, 'topBannerPreview1')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">فرمت JPG, PNG, GIF - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">ایکون دسته بندی</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="svg1" src="{{ $setting['svgCategory1'] ? asset('storage/'.($setting['svgCategory1'] ?? 'default.png')) : '' }}" alt=""
                                class="w-full h-32 object-contain rounded-lg mb-3 {{ isset($setting['svgCategory1']) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[svgCategory1]" class="hidden" accept="image/*" onchange="previewImage(event, 'svg1')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">فرمت JPG, PNG, GIF - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>

                <!-- لینک تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categroyTitle1" class="text-sm font-medium text-gray-700">عنوان دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categroyTitle1" name="setting[categroyTitle1]"
                            value="{{ $setting['categroyTitle1'] ?? '' }}"
                            placeholder="کارخانه های تولیدی ها"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="subTitleCategory1" class="text-sm font-medium text-gray-700">زیر دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="subTitleCategory1" name="setting[subTitleCategory1]"
                            value="{{ $setting['subTitleCategory1'] ?? '' }}"
                            placeholder="ترازو های صنعتی و دقیق"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categoryLink1" class="text-sm font-medium text-gray-700">لینک دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categoryLink1" name="setting[categoryLink1]"
                            value="{{ $setting['categoryLink1'] ?? '' }}"
                            placeholder="https://example.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
            </div>




            <div class="p-6 space-y-5">
                <!-- تصویر تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">تصویر دسته بندی</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="topBannerPreview2" src="{{ $setting['categoryImg2'] ? asset('storage/'.($setting['categoryImg2'] ?? 'default.png')) : '' }}" alt=""
                                class="w-full h-32 object-contain rounded-lg mb-3 {{ isset($setting['categoryImg2']) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[categoryImg2]" class="hidden" accept="image/*" onchange="previewImage(event, 'topBannerPreview2')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">فرمت JPG, PNG, GIF - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">ایکون دسته بندی</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="svg2" src="{{ $setting['svgCategory2'] ? asset('storage/'.($setting['svgCategory2'] ?? 'default.png')) : '' }}" alt=""
                                class="w-full h-32 object-contain rounded-lg mb-3 {{ isset($setting['svgCategory2']) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[svgCategory2]" class="hidden" accept="image/*" onchange="previewImage(event, 'svg2')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">فرمت JPG, PNG, GIF - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>

                <!-- لینک تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categroyTitle2" class="text-sm font-medium text-gray-700">عنوان دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categroyTitle2" name="setting[categroyTitle2]"
                            value="{{ $setting['categroyTitle2'] ?? '' }}"
                            placeholder="کارخانه های تولیدی ها"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="subTitleCategory2" class="text-sm font-medium text-gray-700">زیر دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="subTitleCategory2" name="setting[subTitleCategory2]"
                            value="{{ $setting['subTitleCategory2'] ?? '' }}"
                            placeholder="ترازو های صنعتی و دقیق"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categoryLink2" class="text-sm font-medium text-gray-700">لینک دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categoryLink2" name="setting[categoryLink2]"
                            value="{{ $setting['categoryLink2'] ?? '' }}"
                            placeholder="https://example.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
            </div>




            <div class="p-6 space-y-5">
                <!-- تصویر تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">تصویر دسته بندی</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="topBannerPreview3" src="{{ $setting['categoryImg3'] ? asset('storage/'.($setting['categoryImg3'] ?? 'default.png')) : '' }}" alt=""
                                class="w-full h-32 object-contain rounded-lg mb-3 {{ isset($setting['categoryImg3']) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[categoryImg3]" class="hidden" accept="image/*" onchange="previewImage(event, 'topBannerPreview3')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">فرمت JPG, PNG, GIF - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">ایکون دسته بندی</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="svg3" src="{{ $setting['svgCategory3'] ? asset('storage/'.($setting['svgCategory3'] ?? 'default.png')) : '' }}" alt=""
                                class="w-full h-32 object-contain rounded-lg mb-3 {{ isset($setting['svgCategory3']) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[svgCategory3]" class="hidden" accept="image/*" onchange="previewImage(event, 'svg3')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">فرمت JPG, PNG, GIF - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>

                <!-- لینک تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categroyTitle3" class="text-sm font-medium text-gray-700">عنوان دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categroyTitle3" name="setting[categroyTitle3]"
                            value="{{ $setting['categroyTitle3'] ?? '' }}"
                            placeholder="کارخانه های تولیدی ها"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="subTitleCategory3" class="text-sm font-medium text-gray-700">زیر دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="subTitleCategory3" name="setting[subTitleCategory3]"
                            value="{{ $setting['subTitleCategory3'] ?? '' }}"
                            placeholder="ترازو های صنعتی و دقیق"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categoryLink3" class="text-sm font-medium text-gray-700">لینک دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categoryLink3" name="setting[categoryLink3]"
                            value="{{ $setting['categoryLink3'] ?? '' }}"
                            placeholder="https://example.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
            </div>




            <div class="p-6 space-y-5">
                <!-- تصویر تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">تصویر دسته بندی</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="topBannerPreview4" src="{{ $setting['categoryImg4'] ? asset('storage/'.($setting['categoryImg4'] ?? 'default.png')) : '' }}" alt=""
                                class="w-full h-32 object-contain rounded-lg mb-3 {{ isset($setting['categoryImg4']) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[categoryImg4]" class="hidden" accept="image/*" onchange="previewImage(event, 'topBannerPreview4')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">فرمت JPG, PNG, GIF - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">ایکون دسته بندی</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="svg4" src="{{ $setting['svgcategory4'] ? asset('storage/'.($setting['svgcategory4'] ?? 'default.png')) : '' }}" alt=""
                                class="w-full h-32 object-contain rounded-lg mb-3 {{ isset($setting['svgcategory4']) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[svgcategory4]" class="hidden" accept="image/*" onchange="previewImage(event, 'svg4')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">فرمت JPG, PNG, GIF - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>

                <!-- لینک تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categroyTitle4" class="text-sm font-medium text-gray-700">عنوان دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categroyTitle4" name="setting[categroyTitle4]"
                            value="{{ $setting['categroyTitle4'] ?? '' }}"
                            placeholder="کارخانه های تولیدی ها"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="subTitleCategory4" class="text-sm font-medium text-gray-700">زیر دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="subTitleCategory4" name="setting[subTitleCategory4]"
                            value="{{ $setting['subTitleCategory4'] ?? '' }}"
                            placeholder="ترازو های صنعتی و دقیق"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categoryLink4" class="text-sm font-medium text-gray-700">لینک دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categoryLink4" name="setting[categoryLink4]"
                            value="{{ $setting['categoryLink4'] ?? '' }}"
                            placeholder="https://example.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
            </div>



            <div class="p-6 space-y-5">
                <!-- تصویر تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">تصویر دسته بندی</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="topBannerPreview5" src="{{ $setting['categoryImg5'] ? asset('storage/'.($setting['categoryImg5'] ?? 'default.png')) : '' }}" alt=""
                                class="w-full h-32 object-contain rounded-lg mb-3 {{ isset($setting['categoryImg5']) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[categoryImg5]" class="hidden" accept="image/*" onchange="previewImage(event, 'topBannerPreview5')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">فرمت JPG, PNG, GIF - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">ایکون دسته بندی</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="svg5" src="{{ $setting['svgCategory5'] ? asset('storage/'.($setting['svgCategory5'] ?? 'default.png')) : '' }}" alt=""
                                class="w-full h-32 object-contain rounded-lg mb-3 {{ isset($setting['svgCategory5']) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[svgCategory5]" class="hidden" accept="image/*" onchange="previewImage(event, 'svg5')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">فرمت JPG, PNG, GIF - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>

                <!-- لینک تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categroyTitle5" class="text-sm font-medium text-gray-700">عنوان دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categroyTitle5" name="setting[categroyTitle5]"
                            value="{{ $setting['categroyTitle5'] ?? '' }}"
                            placeholder="کارخانه های تولیدی ها"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="subTitleCategory5" class="text-sm font-medium text-gray-700">زیر دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="subTitleCategory5" name="setting[subTitleCategory5]"
                            value="{{ $setting['subTitleCategory5'] ?? '' }}"
                            placeholder="ترازو های صنعتی و دقیق"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categoryLink5" class="text-sm font-medium text-gray-700">لینک دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categoryLink5" name="setting[categoryLink5]"
                            value="{{ $setting['categoryLink5'] ?? '' }}"
                            placeholder="https://example.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
            </div>



            <div class="p-6 space-y-5">
                <!-- تصویر تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">تصویر دسته بندی</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="topBannerPreview6" src="{{ $setting['categoryImg6'] ? asset('storage/'.($setting['categoryImg6'] ?? 'default.png')) : '' }}" alt=""
                                class="w-full h-32 object-contain rounded-lg mb-3 {{ isset($setting['categoryImg6']) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[categoryImg6]" class="hidden" accept="image/*" onchange="previewImage(event, 'topBannerPreview6')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">فرمت JPG, PNG, GIF - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">ایکون دسته بندی</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="svg6" src="{{ $setting['svgCategory6'] ? asset('storage/'.($setting['svgCategory6'] ?? 'default.png')) : '' }}" alt=""
                                class="w-full h-32 object-contain rounded-lg mb-3 {{ isset($setting['svgCategory6']) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[svgCategory6]" class="hidden" accept="image/*" onchange="previewImage(event, 'svg6')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">فرمت JPG, PNG, GIF - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>

                <!-- لینک تبلیغ بالا -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categroyTitle6" class="text-sm font-medium text-gray-700">عنوان دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categroyTitle6" name="setting[categroyTitle6]"
                            value="{{ $setting['categroyTitle6'] ?? '' }}"
                            placeholder="https://example.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="subTitleCategory6" class="text-sm font-medium text-gray-700">زیر دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="subTitleCategory6" name="setting[subTitleCategory6]"
                            value="{{ $setting['subTitleCategory6'] ?? '' }}"
                            placeholder="ترازو های صنعتی و دقیق"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="categoryLink6" class="text-sm font-medium text-gray-700">لینک دسته</label>
                    <div class="md:col-span-2">
                        <input type="text" id="categoryLink6" name="setting[categoryLink6]"
                            value="{{ $setting['categoryLink6'] ?? '' }}"
                            placeholder="https://example.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
            </div>
        </div>
{{--
        <!-- ==================== بنر دوم (Second Ads) ==================== -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />
                    </svg>
                    بنر دوم (Second Ads)
                </h2>
            </div>

            <div class="p-6 space-y-5">
                <!-- تصویر بنر دوم -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">تصویر بنر</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="secondBannerPreview" src="{{ $secondBanner ? asset('storage/'.$secondBanner) : '' }}" alt=""
                                class="w-full h-40 object-cover rounded-lg mb-3 {{ isset($secondBanner) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[secondBanner]" class="hidden" accept="image/*" onchange="previewImage(event, 'secondBannerPreview')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">JPG, PNG - حداکثر ۲ مگابایت</p>
                        </div>
                    </div>
                </div>

                <!-- عنوان بنر دوم -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="secondBannerTitle" class="text-sm font-medium text-gray-700">عنوان</label>
                    <div class="md:col-span-2">
                        <input type="text" id="secondBannerTitle" name="setting[secondBannerTitle]"
                            value="{{ $secondBannerTitle ?? '' }}"
                            placeholder="عنوان بنر دوم"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>
                </div>

                <!-- زیرعنوان بنر دوم -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label for="secondBannerSubtitle" class="text-sm font-medium text-gray-700 md:pt-2.5">زیرعنوان</label>
                    <div class="md:col-span-2">
                        <textarea id="secondBannerSubtitle" name="setting[secondBannerSubtitle]" rows="3"
                            placeholder="توضیح کوتاه..."
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition resize-none">{{ $secondBannerSubtitle ?? '' }}</textarea>
                    </div>
                </div>

                <!-- متن دکمه بنر دوم -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="secondBannerButton" class="text-sm font-medium text-gray-700">متن دکمه</label>
                    <div class="md:col-span-2">
                        <input type="text" id="secondBannerButton" name="setting[secondBannerButton]"
                            value="{{ $secondBannerButton ?? '' }}"
                            placeholder="مثلا: اطلاعات بیشتر"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>
                </div>

                <!-- لینک دکمه بنر دوم -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="secondBannerButtonLink" class="text-sm font-medium text-gray-700">لینک دکمه</label>
                    <div class="md:col-span-2">
                        <input type="text" id="secondBannerButtonLink" name="setting[secondBannerButtonLink]"
                            value="{{ $secondBannerButtonLink ?? '' }}"
                            placeholder="https://example.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== بنر راست (Right Banner) ==================== -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    بنر سمت راست
                </h2>
            </div>

            <div class="p-6 space-y-5">
                <!-- تصویر بنر راست -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">تصویر بنر</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="rightBannerPreview" src="{{ $rightBanner ? asset('storage/'.$rightBanner) : '' }}" alt=""
                                class="w-full h-40 object-cover rounded-lg mb-3 {{ isset($rightBanner) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[rightBanner]" class="hidden" accept="image/*" onchange="previewImage(event, 'rightBannerPreview')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">JPG, PNG - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>

                <!-- لینک بنر راست -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="rightBannerLink" class="text-sm font-medium text-gray-700">لینک بنر</label>
                    <div class="md:col-span-2">
                        <input type="text" id="rightBannerLink" name="setting[rightBannerLink]"
                            value="{{ $rightBannerLink ?? '' }}"
                            placeholder="https://example.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== بنر چپ (Left Banner) ==================== -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    بنر سمت چپ
                </h2>
            </div>

            <div class="p-6 space-y-5">
                <!-- تصویر بنر چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label class="text-sm font-medium text-gray-700 md:pt-2.5">تصویر بنر</label>
                    <div class="md:col-span-2">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-indigo-400 transition">
                            <img id="leftBannerPreview" src="{{ $leftBanner ? asset('storage/'.$leftBanner) : '' }}" alt=""
                                class="w-full h-40 object-cover rounded-lg mb-3 {{ isset($leftBanner) ? '' : 'hidden' }}">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <label class="cursor-pointer inline-block px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition">
                                انتخاب تصویر
                                <input type="file" name="setting[leftBanner]" class="hidden" accept="image/*" onchange="previewImage(event, 'leftBannerPreview')">
                            </label>
                            <p class="text-xs text-gray-500 mt-2">JPG, PNG - حداکثر ۱ مگابایت</p>
                        </div>
                    </div>
                </div>

                <!-- عنوان بنر چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="leftBannerTitle" class="text-sm font-medium text-gray-700">عنوان</label>
                    <div class="md:col-span-2">
                        <input type="text" id="leftBannerTitle" name="setting[leftBannerTitle]"
                            value="{{ $leftBannerTitle ?? '' }}"
                            placeholder="عنوان بنر چپ"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>
                </div>

                <!-- زیرعنوان بنر چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <label for="leftBannerSubtitle" class="text-sm font-medium text-gray-700 md:pt-2.5">زیرعنوان</label>
                    <div class="md:col-span-2">
                        <textarea id="leftBannerSubtitle" name="setting[leftBannerSubtitle]" rows="3"
                            placeholder="توضیح کوتاه..."
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition resize-none">{{ $leftBannerSubtitle ?? '' }}</textarea>
                    </div>
                </div>

                <!-- متن دکمه بنر چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="leftBannerButton" class="text-sm font-medium text-gray-700">متن دکمه</label>
                    <div class="md:col-span-2">
                        <input type="text" id="leftBannerButton" name="setting[leftBannerButton]"
                            value="{{ $leftBannerButton ?? '' }}"
                            placeholder="مثلا: مشاهده"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition">
                    </div>
                </div>

                <!-- لینک دکمه بنر چپ -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <label for="leftBannerButtonLink" class="text-sm font-medium text-gray-700">لینک دکمه</label>
                    <div class="md:col-span-2">
                        <input type="text" id="leftBannerButtonLink" name="setting[leftBannerButtonLink]"
                            value="{{ $leftBannerButtonLink ?? '' }}"
                            placeholder="https://example.com"
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none transition" dir="ltr">
                    </div>
                </div>
            </div>
        </div>
--}}
        <!-- ==================== دکمه‌های عملیات ==================== -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-3 bg-white rounded-xl shadow-sm border border-gray-200 p-4 sticky bottom-4">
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

    const successMessage = document.getElementById('successMessage')
    let timeout

    if (successMessage && !successMessage.classList.contains('invisible')) {
        setTimeout(() => {
            successMessage.classList.add('invisible', 'opacity-0', '-translate-y-4')
        }, 3000)
    }
</script>
@endsection