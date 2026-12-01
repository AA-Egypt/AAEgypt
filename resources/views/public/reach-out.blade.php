@extends('layouts.public')

@php
    $locale = $locale ?? app()->getLocale();
    $page = $page ?? rescue(fn () => \App\Models\Page::whereIn('slug', ['reach-out', 'contact-us'])->first(), null, false);
    $title = $locale === 'ar' ? ($page?->title_ar ?? __('Reach Out')) : ($page?->title_en ?? __('Reach Out'));
@endphp

@section('content')
<div class="max-w-5xl mx-auto py-8 text-start space-y-10">
    <!-- Header -->
    <div class="border-b border-slate-200 pb-5">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-3">
            {{ $title }}
        </h1>
        <p class="text-slate-600 leading-relaxed max-w-2xl">
            {{ __('Need help or have questions? Reach out to us directly through any of our local contacts.') }}
        </p>
    </div>

    <!-- Contact Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Email Card -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-7 shadow-xs flex flex-col justify-between">
            <div class="space-y-4">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-slate-900 mb-1">{{ __('Email') }}</h2>
                    <p class="text-sm text-slate-500">
                        @if($locale === 'ar') للاستفسارات العامة والتواصل مع الزمالة @else For general inquiries and information @endif
                    </p>
                </div>
                <div class="space-y-2 pt-2">
                    <div>
                        <a href="mailto:info@aaegypt.org" class="inline-flex items-center gap-2 text-emerald-700 font-semibold hover:text-emerald-800 hover:underline transition">
                            <span class="ltr:inline rtl:inline" dir="ltr">info@aaegypt.org</span>
                        </a>
                    </div>
                    <div>
                        <a href="mailto:cairoaajust42day@gmail.com" class="inline-flex items-center gap-2 text-emerald-700 font-semibold hover:text-emerald-800 hover:underline transition">
                            <span class="ltr:inline rtl:inline" dir="ltr">cairoaajust42day@gmail.com</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100">
                <a href="mailto:info@aaegypt.org" class="inline-flex items-center justify-center gap-2 w-full px-4 py-2 bg-emerald-50 text-emerald-700 rounded-lg text-sm font-medium hover:bg-emerald-100 transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span>{{ __('Send Email') }}</span>
                </a>
            </div>
        </div>

        <!-- Cairo Card -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-7 shadow-xs flex flex-col justify-between">
            <div class="space-y-4">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-blue-50 text-blue-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-slate-900 mb-1">{{ __('Cairo') }}</h2>
                    <p class="text-sm text-slate-500">
                        @if($locale === 'ar') خط المساعدة والتنسيق في القاهرة @else Cairo helpline and meeting coordination @endif
                    </p>
                </div>
                <div class="pt-2">
                    <a href="tel:+17815307250" class="inline-flex items-center gap-2 text-2xl font-bold text-slate-800 hover:text-emerald-700 transition" dir="ltr">
                        +17815307250
                    </a>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100 flex gap-3">
                <a href="tel:+17815307250" class="inline-flex items-center justify-center gap-2 flex-1 px-4 py-2 bg-slate-100 text-slate-800 rounded-lg text-sm font-medium hover:bg-slate-200 transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span>{{ __('Call') }}</span>
                </a>
            </div>
        </div>

        <!-- Gouna Card -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-7 shadow-xs flex flex-col justify-between">
            <div class="space-y-4">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-amber-50 text-amber-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-slate-900 mb-1">{{ __('Gouna') }}</h2>
                    <p class="text-sm text-slate-500">
                        @if($locale === 'ar') خط المساعدة في الجونة والبحر الأحمر @else El Gouna & Red Sea contact @endif
                    </p>
                </div>
                <div class="pt-2">
                    <a href="tel:+201282281394" class="inline-flex items-center gap-2 text-2xl font-bold text-slate-800 hover:text-emerald-700 transition" dir="ltr">
                        +201282281394
                    </a>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100 flex gap-3">
                <a href="tel:+201282281394" class="inline-flex items-center justify-center gap-2 flex-1 px-4 py-2 bg-slate-100 text-slate-800 rounded-lg text-sm font-medium hover:bg-slate-200 transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span>{{ __('Call') }}</span>
                </a>
                <a href="https://wa.me/201282281394" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 flex-1 px-4 py-2 bg-[#25D366] text-white rounded-lg text-sm font-medium hover:bg-[#20ba5a] transition">
                    <svg class="w-4 h-4 shrink-0 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 012.41 5.82c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 01-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24zm4.52 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.07-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.35-.77-1.85-.2-.49-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1s.9 2.44 1.02 2.61c.13.17 1.77 2.7 4.29 3.79.6.26 1.07.41 1.44.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.15-1.18-.06-.11-.23-.18-.48-.3z"/>
                    </svg>
                    <span>{{ __('WhatsApp') }}</span>
                </a>
            </div>
        </div>

        <!-- Hurghada Card -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-7 shadow-xs flex flex-col justify-between">
            <div class="space-y-4">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-teal-50 text-teal-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-slate-900 mb-1">{{ __('Hurghada') }}</h2>
                    <p class="text-sm text-slate-500">
                        @if($locale === 'ar') خط المساعدة والتنسيق في الغردقة @else Hurghada helpline and meeting coordination @endif
                    </p>
                </div>
                <div class="pt-2">
                    <a href="tel:+201110972072" class="inline-flex items-center gap-2 text-2xl font-bold text-slate-800 hover:text-emerald-700 transition" dir="ltr">
                        +201110972072
                    </a>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100 flex gap-3">
                <a href="tel:+201110972072" class="inline-flex items-center justify-center gap-2 flex-1 px-4 py-2 bg-slate-100 text-slate-800 rounded-lg text-sm font-medium hover:bg-slate-200 transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span>{{ __('Call') }}</span>
                </a>
                <a href="https://wa.me/201110972072" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 flex-1 px-4 py-2 bg-[#25D366] text-white rounded-lg text-sm font-medium hover:bg-[#20ba5a] transition">
                    <svg class="w-4 h-4 shrink-0 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 012.41 5.82c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 01-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24zm4.52 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.07-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.35-.77-1.85-.2-.49-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1s.9 2.44 1.02 2.61c.13.17 1.77 2.7 4.29 3.79.6.26 1.07.41 1.44.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.15-1.18-.06-.11-.23-.18-.48-.3z"/>
                    </svg>
                    <span>{{ __('WhatsApp') }}</span>
                </a>
            </div>
        </div>
    </div>

    <!-- WhatsApp Community Banner -->
    {{-- <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-8 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
        <div class="space-y-1 text-start">
            <h3 class="text-lg font-bold text-slate-900">
                @if($locale === 'ar') انضم إلى مجتمع الواتساب لزمالة مصر @else Join the Egypt A.A. WhatsApp Group @endif
            </h3>
            <p class="text-sm text-slate-600">
                @if($locale === 'ar')
                    ابقَ على اطلاع بمواعيد وأماكن الاجتماعات ورسائل الدعم والتعافي.
                @else
                    Stay updated with meeting schedules, announcements, and fellowship recovery support.
                @endif
            </p>
        </div>
        <a href="https://chat.whatsapp.com/GE4olNmiRlIJWRREdybQZ0" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-6 py-3 bg-[#25D366] text-white rounded-xl font-semibold hover:bg-[#20ba5a] transition shadow-xs shrink-0">
            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 012.41 5.82c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 01-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24zm4.52 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.07-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.35-.77-1.85-.2-.49-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1s.9 2.44 1.02 2.61c.13.17 1.77 2.7 4.29 3.79.6.26 1.07.41 1.44.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.15-1.18-.06-.11-.23-.18-.48-.3z"/>
            </svg>
            <span>{{ __('Join WhatsApp') }}</span>
        </a>
    </div> --}}

    <!-- Anonymity Notice -->
    <div class="bg-slate-100 border border-slate-200/80 rounded-xl p-5 text-sm text-slate-600 text-start">
        <p class="font-medium text-slate-800 mb-1">
            @if($locale === 'ar') السرية وإغفال الاسم @else Anonymity & Confidentiality @endif
        </p>
        <p>
            @if($locale === 'ar')
                إغفال الاسم هو الأساس الروحي لجميع تقاليدنا. كل الاتصالات والمحادثات تُعامل بأقصى درجات السرية والاحترام.
            @else
                Anonymity is the spiritual foundation of all our traditions. All inquiries and phone calls are treated with the strictest confidentiality.
            @endif
        </p>
    </div>
</div>
@endsection
