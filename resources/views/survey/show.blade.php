<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>تفاصيل المشاركة {{ $response->reference_code }} | استبيان ولاية أدرار</title>
    <link rel="icon" type="image/png" href="{{ asset('images/el_binaa_logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #faf6f0;
            color: #13312f;
        }
        @media print {
            .no-print { display: none !important; }
            body { background-color: #ffffff; }
        }
    </style>
</head>
<body class="min-h-screen antialiased">

    <header class="bg-gradient-to-l from-teal-950 via-teal-900 to-teal-800 text-white shadow-md no-print">
        <div class="mx-auto flex max-w-4xl flex-wrap items-center justify-between gap-4 px-4 py-5 sm:px-6">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-amber-300/60 bg-white p-1 shadow">
                    <img src="{{ asset('images/el_binaa_logo.png') }}" alt="شعار حركة البناء الوطني" class="h-full w-full object-contain">
                </div>
                <div>
                    <p class="text-xs font-semibold text-amber-300">تفاصيل مشاركة في استبيان ولاية أدرار</p>
                    <h1 class="font-mono text-lg font-black tracking-wide" dir="ltr">{{ $response->reference_code }}</h1>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button"
                        onclick="window.print()"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-amber-500 px-4 py-2 text-xs font-black text-white shadow transition hover:bg-amber-600">
                    طباعة التفاصيل
                </button>
                <a href="{{ route('survey.results') }}"
                   class="rounded-xl border border-white/25 bg-white/10 px-4 py-2 text-xs font-bold text-white transition hover:bg-white/20">
                    العودة للمشاركات
                </a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-4 py-8 sm:px-6">
        <!-- بطاقة بيانات المشارك -->
        <section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2 border-b border-stone-100 pb-3">
                <h2 class="text-lg font-black text-teal-950">البيانات الأساسية للمشارك</h2>
                <span class="rounded-full bg-teal-50 px-3 py-1 font-mono text-xs font-black text-teal-800" dir="ltr">
                    {{ $response->reference_code }}
                </span>
            </div>

            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                <div class="rounded-xl bg-stone-50 p-3.5">
                    <p class="text-xs font-bold text-stone-400">البلدية</p>
                    <p class="mt-1 text-base font-black text-teal-950">{{ $response->commune_name }}</p>
                </div>
                <div class="rounded-xl bg-stone-50 p-3.5">
                    <p class="text-xs font-bold text-stone-400">الدائرة</p>
                    <p class="mt-1 text-base font-bold text-teal-900">{{ $response->daira_name }}</p>
                </div>
                <div class="rounded-xl bg-stone-50 p-3.5">
                    <p class="text-xs font-bold text-stone-400">الجنس</p>
                    <p class="mt-1">
                        <span class="inline-flex rounded-full px-3 py-0.5 text-sm font-black {{ $response->gender === 'male' ? 'bg-teal-100 text-teal-800' : ($response->gender === 'female' ? 'bg-rose-100 text-rose-700' : 'bg-stone-200 text-stone-600') }}">
                            {{ $response->gender_label }}
                        </span>
                    </p>
                </div>
                <div class="rounded-xl bg-stone-50 p-3.5">
                    <p class="text-xs font-bold text-stone-400">العمر</p>
                    <p class="mt-1 text-base font-black text-amber-700">{{ $response->age }} سنة</p>
                </div>
                <div class="rounded-xl bg-stone-50 p-3.5">
                    <p class="text-xs font-bold text-stone-400">الفئة العمرية</p>
                    <p class="mt-1 text-sm font-bold text-teal-900">{{ $response->age_group }}</p>
                </div>
                <div class="rounded-xl bg-stone-50 p-3.5">
                    <p class="text-xs font-bold text-stone-400">تاريخ ووقت الإرسال</p>
                    <p class="mt-1 font-mono text-xs font-bold text-teal-900" dir="ltr">
                        {{ $response->created_at?->format('Y-m-d H:i:s') }}
                    </p>
                </div>
            </div>
        </section>

        <!-- تفاصيل الإجابات مجمعة حسب المحاور -->
        @php
            $groupedQuestions = collect($questions)->groupBy(fn ($q) => $q['section'] ?? 'الأسئلة');
        @endphp

        <section class="mt-6 space-y-5">
            @foreach ($groupedQuestions as $sectionName => $items)
                <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
                    <div class="bg-gradient-to-l from-teal-900 to-teal-800 px-5 py-3 text-white">
                        <h2 class="text-base font-black">{{ $sectionName }}</h2>
                    </div>

                    <div class="divide-y divide-stone-100">
                        @foreach ($items as $q)
                            @php
                                $ans = $response->answers[$q['key']] ?? null;
                                if (is_array($ans)) {
                                    $ans = implode('، ', $ans);
                                }
                                $ansText = trim((string) $ans);
                                $ratingClass = match ($ansText) {
                                    'ممتاز' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                    'جيد' => 'bg-teal-100 text-teal-800 border-teal-200',
                                    'متوسط' => 'bg-amber-100 text-amber-800 border-amber-200',
                                    'دون المتوسط' => 'bg-orange-100 text-orange-800 border-orange-200',
                                    'غير مرض' => 'bg-rose-100 text-rose-800 border-rose-200',
                                    default => 'bg-stone-100 text-stone-500 border-stone-200',
                                };
                            @endphp
                            <div class="p-4 sm:p-5">
                                @if ($q['type'] === 'text')
                                    <h3 class="mb-2 text-sm font-black text-teal-950">{{ $q['title'] }}</h3>
                                    @if ($ansText !== '')
                                        <p class="whitespace-pre-line rounded-xl bg-stone-50 p-4 text-sm leading-8 text-stone-800">{{ $ansText }}</p>
                                    @else
                                        <p class="text-sm italic text-stone-400">— لم يتم إدخال إجابة —</p>
                                    @endif
                                @else
                                    <div class="flex flex-wrap items-center justify-between gap-3">
                                        <span class="text-sm font-bold text-stone-800">{{ $q['title'] }}</span>
                                        <span class="inline-flex shrink-0 rounded-full border px-3.5 py-1 text-xs font-black {{ $ratingClass }}">
                                            {{ $ansText !== '' ? $ansText : '—' }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </section>
    </main>
</body>
</html>
