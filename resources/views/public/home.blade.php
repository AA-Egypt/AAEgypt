@extends('layouts.public')

@php
    $locale = app()->getLocale();

    $cityCatalog = [
        'cairo' => [
            'param' => 'Cairo',
            'name_en' => 'Cairo',
            'name_ar' => 'القاهرة',
            'title_en' => 'Cairo Meetings',
            'title_ar' => 'اجتماعات القاهرة',
            'sub_en' => 'Maadi, Zamalek, Downtown',
            'sub_ar' => 'في المعادي والزمالك ووسط البلد',
        ],
        'el gouna' => [
            'param' => 'El Gouna',
            'name_en' => 'El Gouna',
            'name_ar' => 'الجونة',
            'title_en' => 'El Gouna Meetings',
            'title_ar' => 'اجتماعات الجونة',
            'sub_en' => 'El Gouna & Red Sea',
            'sub_ar' => 'الجونة والبحر الأحمر',
        ],
        'gouna' => [
            'param' => 'Gouna',
            'name_en' => 'El Gouna',
            'name_ar' => 'الجونة',
            'title_en' => 'El Gouna Meetings',
            'title_ar' => 'اجتماعات الجونة',
            'sub_en' => 'El Gouna & Red Sea',
            'sub_ar' => 'الجونة والبحر الأحمر',
        ],
        'giza' => [
            'param' => 'Giza',
            'name_en' => 'Giza',
            'name_ar' => 'الجيزة',
            'title_en' => 'Giza Meetings',
            'title_ar' => 'اجتماعات الجيزة',
            'sub_en' => 'Sheikh Zayed & Giza',
            'sub_ar' => 'الشيخ زايد والجيزة',
        ],
        'hurghada' => [
            'param' => 'Hurghada',
            'name_en' => 'Hurghada',
            'name_ar' => 'الغردقة',
            'title_en' => 'Hurghada Meetings',
            'title_ar' => 'اجتماعات الغردقة',
            'sub_en' => 'Hurghada & Red Sea',
            'sub_ar' => 'الغردقة والبحر الأحمر',
        ],
        'alexandria' => [
            'param' => 'Alexandria',
            'name_en' => 'Alexandria',
            'name_ar' => 'الإسكندرية',
            'title_en' => 'Alexandria Meetings',
            'title_ar' => 'اجتماعات الإسكندرية',
            'sub_en' => 'Weekly regular meetings',
            'sub_ar' => 'اجتماعات منتظمة أسبوعياً',
        ],
        'online' => [
            'param' => 'Online',
            'name_en' => 'Online',
            'name_ar' => 'عبر الإنترنت',
            'title_en' => 'Online Meeting',
            'title_ar' => 'اجتماع عبر الإنترنت',
            'sub_en' => 'Via Zoom / Virtual',
            'sub_ar' => 'عبر زووم / عن بعد',
        ],
    ];

    if (! isset($meetings) || $meetings === null) {
        $rawCounts = collect([
            'Cairo' => 7,
            'El Gouna' => 2,
            'Giza' => 1,
            'Online' => 1,
        ]);
    } else {
        $grouped = collect($meetings)->groupBy(function ($meeting) {
            $city = trim((string) ($meeting->city ?? ''));
            if (($meeting->type ?? '') === 'online' || strcasecmp($city, 'Online') === 0) {
                return 'Online';
            }

            return $city !== '' ? $city : 'Other';
        })->map->count();

        $onlineCount = $grouped->pull('Online');
        $sorted = $grouped->sortDesc();
        if ($onlineCount !== null) {
            $sorted->put('Online', $onlineCount);
        }
        $rawCounts = $sorted;
    }

    $totalMeetings = $rawCounts->sum();

    $cityStats = $rawCounts->map(function (int $count, string $cityKey) use ($cityCatalog, $locale) {
        $lookup = mb_strtolower(trim($cityKey));
        $meta = $cityCatalog[$lookup] ?? [
            'param' => $cityKey,
            'name_en' => $cityKey,
            'name_ar' => $cityKey,
            'title_en' => "{$cityKey} Meetings",
            'title_ar' => "اجتماعات {$cityKey}",
            'sub_en' => 'Weekly regular meetings',
            'sub_ar' => 'اجتماعات منتظمة أسبوعياً',
        ];

        if ($lookup === 'online' && $count > 1) {
            $meta['title_en'] = 'Online Meetings';
            $meta['title_ar'] = 'اجتماعات عبر الإنترنت';
        }

        return [
            'count' => $count,
            'param' => $meta['param'],
            'name' => $locale === 'ar' ? $meta['name_ar'] : $meta['name_en'],
            'title' => $locale === 'ar' ? $meta['title_ar'] : $meta['title_en'],
            'subtitle' => $locale === 'ar' ? $meta['sub_ar'] : $meta['sub_en'],
        ];
    })->values();

    $heroWeeklyLabel = $locale === 'ar'
        ? "{$totalMeetings} اجتماعاً أسبوعياً"
        : ($totalMeetings === 1 ? '1 Meeting Per Week' : "{$totalMeetings} Meetings Per Week");

    $heroCitiesList = $cityStats->pluck('name')->implode($locale === 'ar' ? '، ' : ', ');
@endphp

@section('content')
<div class="max-w-6xl mx-auto py-8 text-start space-y-12">
    <!-- Hero Section -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-10 shadow-xs relative overflow-hidden">
        <div class="flex flex-col-reverse lg:flex-row lg:items-center lg:justify-between gap-8">
            <div class="max-w-2xl space-y-5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                    <span>
                        {{ $heroWeeklyLabel }}
                        @if($heroCitiesList !== '')
                            &bull; {{ $heroCitiesList }}
                        @endif
                    </span>
                </div>

                <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    @if($locale === 'ar')
                        زمالة مدمني الخمر المجهولين في مصر
                    @else
                        Alcoholics Anonymous in Egypt
                    @endif
                </h1>

                <p class="text-base sm:text-lg text-slate-600 leading-relaxed">
                    {{ __('AA Declaration') }}
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="{{ url($locale . '/meetings') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-600 text-white rounded-lg font-medium hover:bg-emerald-700 transition shadow-xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>{{ __('Find Meetings') }}</span>
                    </a>

                    {{-- <a href="https://chat.whatsapp.com/GE4olNmiRlIJWRREdybQZ0" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#25D366] text-white rounded-lg font-medium hover:bg-[#20ba5a] transition shadow-xs">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 012.41 5.82c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 01-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24zm4.52 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.07-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.35-.77-1.85-.2-.49-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1s.9 2.44 1.02 2.61c.13.17 1.77 2.7 4.29 3.79.6.26 1.07.41 1.44.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.15-1.18-.06-.11-.23-.18-.48-.3z"/>
                        </svg>
                        <span>{{ __('Join WhatsApp') }}</span>
                    </a> --}}

                    <a href="{{ url($locale . '/who-we-are') }}" class="px-4 py-2.5 bg-gradient-to-r from-emerald-50 to-emerald-100 border border-emerald-200 text-emerald-800 rounded-lg font-medium hover:from-emerald-100 hover:to-emerald-200 hover:border-emerald-300 transition shadow-2xs">
                        {{ __('Who We Are') }}
                    </a>

                    <a href="{{ url($locale . '/reach-out') }}" class="px-4 py-2.5 bg-gradient-to-r from-emerald-50 to-emerald-100 border border-emerald-200 text-emerald-800 rounded-lg font-medium hover:from-emerald-100 hover:to-emerald-200 hover:border-emerald-300 transition shadow-2xs">
                        {{ __('Reach Out') }}
                    </a>
                </div>
            </div>

            <!-- Alcoholics Anonymous® Wordmark Logo -->
            <div class="flex items-center justify-start lg:justify-end shrink-0">
                <a href="{{ url($locale . '/who-we-are') }}" class="inline-block p-3 sm:p-4 rounded-xl bg-white border border-slate-100 shadow-2xs hover:border-slate-200 transition">
                    <img src="{{ asset('images/logo.jpg') }}"
                         alt="Alcoholics Anonymous®"
                         class="h-14 sm:h-16 lg:h-20 w-auto max-w-[200px] sm:max-w-[240px] object-contain" />
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    @if($cityStats->isNotEmpty())
    <div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($cityStats as $stat)
                <a href="{{ url($locale . '/meetings?city=' . urlencode($stat['param'])) }}"
                   class="group bg-white border border-slate-200 hover:border-emerald-500 rounded-xl p-5 shadow-xs hover:shadow-sm transition text-start block">
                    <div class="text-3xl font-extrabold text-emerald-600 group-hover:text-emerald-700 mb-1">
                        {{ $stat['count'] }}
                    </div>
                    <div class="text-sm font-semibold text-slate-800 group-hover:text-emerald-800">
                        {{ $stat['title'] }}
                    </div>
                    <div class="text-xs text-slate-500 mt-1">
                        {{ $stat['subtitle'] }}
                    </div>
                </a>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Fellowship Traditions & Purpose Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Tradition 3 -->
        <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="inline-block px-2.5 py-1 rounded bg-slate-100 text-slate-700 text-xs font-semibold mb-3">
                    {{ __('Tradition Three') }}
                </div>
                <blockquote class="text-slate-800 font-medium text-lg leading-relaxed border-s-4 border-emerald-500 ps-4 my-2">
                    "{{ __('The only requirement for membership is the desire to stop drinking.') }}"
                </blockquote>
            </div>
            <p class="text-xs text-slate-500 mt-4">
                @if($locale === 'ar')
                    لا توجد رسوم أو اشتراكات، والباب مفتوح لكل من يرغب في التوقف عن تعاطي الكحول.
                @else
                    There are no dues or fees for A.A. membership; we are self-supporting through our own contributions.
                @endif
            </p>
        </div>

        <!-- Primary Purpose -->
        <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="inline-block px-2.5 py-1 rounded bg-slate-100 text-slate-700 text-xs font-semibold mb-3">
                    @if($locale === 'ar') الهدف الأساسي @else Primary Purpose @endif
                </div>
                <blockquote class="text-slate-800 font-medium text-lg leading-relaxed border-s-4 border-slate-400 ps-4 my-2">
                    "{{ __('A.A.’s primary purpose is to help alcoholics to achieve sobriety.') }}"
                </blockquote>
            </div>
            <p class="text-xs text-slate-500 mt-4">
                @if($locale === 'ar')
                    نقوم بذلك من خلال مشاركة خبراتنا وقوتنا وأملنا لمساعدة الآخرين في طريق التعافي.
                @else
                    We achieve this by sharing our experience, strength and hope to support others in recovery.
                @endif
            </p>
        </div>
    </div>

    <!-- Contact & Assistance Callout -->
    <div class="bg-gradient-to-r from-emerald-800 to-slate-900 rounded-2xl p-8 text-white shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div class="space-y-2 max-w-2xl text-start">
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight">
                {{ __('Need help or have questions? Reach out to us directly through any of our local contacts.') }}
            </h2>
            <p class="text-emerald-100 text-sm">
                @if($locale === 'ar')
                    متطوعو الزمالة متاحون للرد على استفساراتك بسرية تامة.
                @else
                    Fellowship volunteers are available to answer your questions in complete confidence.
                @endif
            </p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ url($locale . '/reach-out') }}" class="px-5 py-2.5 bg-white text-slate-900 rounded-lg font-semibold hover:bg-slate-100 transition shadow-xs">
                {{ __('Reach Out') }}
            </a>
            <a href="{{ url($locale . '/privacy') }}" class="px-5 py-2.5 bg-emerald-900/60 text-emerald-100 border border-emerald-700 rounded-lg font-medium hover:bg-emerald-900 transition">
                {{ __('Privacy Policy') }}
            </a>
        </div>
    </div>
</div>
@endsection
