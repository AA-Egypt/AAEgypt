@extends('layouts.public')

@php
    $locale = $locale ?? app()->getLocale();
    $page = $page ?? rescue(fn () => \App\Models\Page::where('slug', 'who-we-are')->first(), null, false);
    $title = $locale === 'ar' ? ($page?->title_ar ?? __('Who We Are')) : ($page?->title_en ?? __('Who We Are'));
    $content = $locale === 'ar' ? $page?->body_ar : $page?->body_en;
@endphp

@section('content')
<div class="max-w-4xl mx-auto py-8 text-start space-y-6">
    <div class="border-b border-slate-200 pb-4">
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $title }}</h1>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 sm:p-10 shadow-xs">
        @if($content)
            <div class="prose max-w-none text-slate-700 leading-relaxed space-y-4 [&>blockquote]:border-s-4 [&>blockquote]:border-emerald-500 [&>blockquote]:ps-4 [&>blockquote]:italic [&>blockquote]:text-slate-800 [&>blockquote]:font-medium [&>blockquote]:my-6">
                {!! \Illuminate\Support\Str::markdown($content) !!}
            </div>
        @else
            <div class="prose max-w-none text-slate-700 leading-relaxed space-y-4 [&>blockquote]:border-s-4 [&>blockquote]:border-emerald-500 [&>blockquote]:ps-4 [&>blockquote]:italic [&>blockquote]:text-slate-800 [&>blockquote]:font-medium [&>blockquote]:my-6">
                @if($locale === 'ar')
                    <p>مدمنو الخمر المجهولون هي زمالة من الرجال والنساء الذين يتقاسمون خبراتهم وقوتهم وأملهم مع بعضهم البعض حتى يتمكنوا من حل مشكلتهم المشتركة ومساعدة الآخرين على التعافي من إدمان الخمر.</p>
                    <p>الشرط الوحيد للعضوية هو الرغبة في التوقف عن الشرب. لا توجد رسوم أو مستحقات لعضوية مدمني الخمر المجهولين؛ نحن نعتمد على أنفسنا من خلال مساهماتنا الذاتية.</p>
                    <p>إن زمالة مدمني الخمر المجهولين لا ترتبط بأي طائفة، أو مذهب، أو سياسة، أو منظمة أو مؤسسة؛ ولا ترغب في الخوض في أي جدل؛ ولا تؤيد ولا تعارض أي قضايا. هدفنا الأساسي هو أن نبقى ممتنعين عن الشرب ومساعدة مدمني الخمر الآخرين على تحقيق الامتناع.</p>
                    <blockquote class="wp-block-quote is-style-large"><p>هدف زمالة مدمني الخمر المجهولين الأساسي هو مساعدة مدمني الخمر على تحقيق الامتناع.</p></blockquote>
                @else
                    <p>Alcoholics Anonymous is a fellowship of men and women who share their experience, strength and hope with each other that they may solve their common problem and help others to recover from alcoholism. The only requirement for membership is a desire to stop drinking. There are no dues or fees for AA membership; we are self-supporting through our own contributions. AA is not allied with any sect, denomination, politics, organization or institution; does not wish to engage in any controversy; neither endorses nor opposes any causes. Our primary purpose is to stay sober and help other alcoholics to achieve sobriety.</p>
                    <p>Copyright by the AA Grapevine, Inc.; reprinted with permission.</p>
                    <blockquote class="wp-block-quote is-style-large"><p>A.A.’s primary purpose is to help alcoholics to achieve sobriety.</p></blockquote>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
