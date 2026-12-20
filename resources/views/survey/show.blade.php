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

        <!-- تفاصيل الإجابات الكاملة -->
        <section class="mt-6 space-y-4">
            <h2 class="text-lg font-black text-teal-950">نص الإجابات الكامل</h2>

            @foreach ($questions as $idx => $q)
                @php
                    $ans = $response->answers[$q['key']] ?? null;
                    if (is_array($ans)) {
                        $ans = implode('، ', $ans);
                    }
                    $ansText = trim((string) $ans);
                    $accent = match ($q['key']) {
                        'positives' => 'border-r-emerald-600 bg-emerald-50/20',
                        'negatives' => 'border-r-rose-600 bg-rose-50/20',
                        'notes' => 'border-r-teal-700 bg-teal-50/20',
                        default => 'border-r-amber-500 bg-amber-50/20',
                    };
                    $badge = match ($q['key']) {
                        'positives' => 'bg-emerald-100 text-emerald-800',
                        'negatives' => 'bg-rose-100 text-rose-800',
                        'notes' => 'bg-teal-100 text-teal-800',
                        default => 'bg-amber-100 text-amber-800',
                    };
                @endphp
                <div class="rounded-2xl border border-stone-200 border-r-4 bg-white p-6 shadow-sm {{ $accent }}">
                    <div class="mb-3 flex items-center gap-2.5">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-xs font-black {{ $badge }}">{{ $idx + 1 }}</span>
                        <h3 class="text-base font-black text-teal-950">{{ $q['title'] }}</h3>
                    </div>

                    @if ($ansText !== '')
                        <p class="whitespace-pre-line text-sm leading-8 text-stone-800 sm:text-base">{{ $ansText }}</p>
                    @else
                        <p class="text-sm italic text-stone-400">— لم يتم إدخال نص في هذه الخانة —</p>
                    @endif
                </div>
            @endforeach
        </section>
    </main>
</body>
</html>
