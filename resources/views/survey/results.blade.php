<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>نتائج استبيان حركة البناء الوطني - ولاية أدرار</title>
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
    </style>
</head>
<body class="min-h-screen antialiased">

    <header class="bg-gradient-to-l from-teal-950 via-teal-900 to-teal-800 text-white shadow-md">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-5 sm:px-6">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-amber-300/60 bg-white p-1 shadow">
                    <img src="{{ asset('images/el_binaa_logo.png') }}" alt="شعار حركة البناء الوطني" class="h-full w-full object-contain">
                </div>
                <div>
                    <p class="text-xs font-semibold text-amber-300">لوحة متابعة آراء محبي ومنخرطي حركة البناء الوطني بولاية أدرار في سيرورة العملية الانتخابية ونتائجها</p>
                    <h1 class="text-xl font-black">نتائج استبيان ولاية أدرار</h1>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('survey.index') }}"
                   class="rounded-xl border border-white/25 bg-white/10 px-4 py-2 text-xs font-bold text-white transition hover:bg-white/20">
                    فتح الاستبيان
                </a>
                <a href="{{ route('survey.export', request()->only('commune')) }}"
                   class="rounded-xl bg-amber-500 px-4 py-2 text-xs font-black text-white shadow transition hover:bg-amber-600">
                    تصدير CSV (Excel)
                </a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        <!-- تصفية حسب البلدية -->
        <form method="GET" action="{{ route('survey.results') }}" class="mb-6 flex flex-wrap items-center gap-3 rounded-2xl border border-stone-200 bg-white p-4 shadow-sm">
            <label for="commune-filter" class="text-sm font-bold text-teal-950">تصفية حسب البلدية:</label>
            <select id="commune-filter" name="commune" onchange="this.form.submit()"
                    class="rounded-xl border border-stone-200 bg-stone-50 px-4 py-2 text-sm font-semibold text-teal-950 focus:border-teal-600 focus:outline-none">
                <option value="">جميع بلديات ولاية أدرار (16)</option>
                @foreach ($communes as $c)
                    <option value="{{ $c['code'] }}" @selected($communeFilter === $c['code'])>
                        {{ $c['name'] }} (دائرة {{ $c['daira'] }})
                    </option>
                @endforeach
            </select>
            @if ($communeFilter)
                <a href="{{ route('survey.results') }}" class="text-xs font-bold text-rose-600 underline">إزالة التصفية</a>
            @endif
        </form>

        <!-- بطاقات الإحصائيات السريعة -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold text-stone-500">إجمالي المشاركات</p>
                <p class="mt-2 text-3xl font-black text-teal-900">{{ number_format($totalResponses) }}</p>
            </div>
            <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold text-stone-500">متوسط العمر</p>
                <p class="mt-2 text-3xl font-black text-amber-600">
                    {{ $averageAge > 0 ? $averageAge . ' سنة' : '—' }}
                </p>
            </div>
            <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold text-stone-500">البلديات المشاركة</p>
                <p class="mt-2 text-3xl font-black text-emerald-700">{{ $coveredCommunes }} / 16</p>
            </div>
            <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold text-stone-500">توزيع الجنس</p>
                <div class="mt-2 flex items-center gap-4 text-sm font-black">
                    <span class="text-teal-800">ذكر: {{ number_format($maleCount) }}</span>
                    <span class="text-rose-700">أنثى: {{ number_format($femaleCount) }}</span>
                </div>
            </div>
        </div>

        <!-- التوزيع حسب البلديات -->
        <section class="mt-8 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-black text-teal-950">توزيع المشاركات حسب البلديات</h2>
            @if ($byCommune->isEmpty())
                <p class="mt-4 text-sm text-stone-400">لا توجد بيانات مسجّلة حتى الآن.</p>
            @else
                <div class="mt-4 space-y-3">
                    @foreach ($byCommune as $row)
                        @php $pct = $totalResponses > 0 ? round(($row->total / $totalResponses) * 100, 1) : 0; @endphp
                        <div>
                            <div class="mb-1 flex items-center justify-between text-sm">
                                <span class="font-bold text-teal-950">
                                    {{ $row->commune_name }}
                                    <span class="text-xs font-normal text-stone-400">(دائرة {{ $row->daira_name }})</span>
                                </span>
                                <span class="font-bold text-teal-800">{{ $row->total }} ({{ $pct }}%)</span>
                            </div>
                            <div class="h-2.5 w-full overflow-hidden rounded-full bg-stone-100">
                                <div class="h-full rounded-full bg-gradient-to-l from-teal-700 to-amber-500" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- ملخص الأسئلة مجمعة حسب المحاور -->
        @php
            $groupedStats = collect($questionStats)->groupBy(fn ($s) => $s['question']['section'] ?? 'الأسئلة');
        @endphp
        <section class="mt-8 space-y-6">
            @foreach ($groupedStats as $sectionName => $sectionStats)
                <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
                    <div class="bg-gradient-to-l from-teal-900 to-teal-800 px-5 py-3 text-white">
                        <h2 class="text-base font-black">{{ $sectionName }}</h2>
                    </div>

                    <div class="grid grid-cols-1 gap-4 p-5 md:grid-cols-2">
                        @foreach ($sectionStats as $stat)
                            @php $q = $stat['question']; @endphp
                            <div class="rounded-xl border border-stone-100 bg-stone-50/50 p-4">
                                <h3 class="text-sm font-bold text-teal-950">{{ $q['title'] }}</h3>

                                @if (in_array($q['type'], ['single', 'multiple'], true))
                                    <div class="mt-3 space-y-2">
                                        @foreach ($stat['counts'] as $option => $count)
                                            @php
                                                $pct = $stat['answered_count'] > 0 ? round(($count / $stat['answered_count']) * 100) : 0;
                                                $barColor = match ($option) {
                                                    'ممتاز' => 'bg-emerald-600',
                                                    'جيد' => 'bg-teal-600',
                                                    'متوسط' => 'bg-amber-500',
                                                    'دون المتوسط' => 'bg-orange-500',
                                                    'غير مرض' => 'bg-rose-600',
                                                    default => 'bg-teal-600',
                                                };
                                            @endphp
                                            <div>
                                                <div class="mb-1 flex justify-between text-xs">
                                                    <span class="font-bold text-stone-700">{{ $option }}</span>
                                                    <span class="font-bold text-teal-900">{{ $count }} ({{ $pct }}%)</span>
                                                </div>
                                                <div class="h-2 w-full overflow-hidden rounded-full bg-stone-200/70">
                                                    <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $pct }}%"></div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="mt-3 text-sm text-stone-500">
                                        عدد الإجابات المكتوبة: <strong class="text-teal-900">{{ $stat['answered_count'] }}</strong>
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </section>

        <!-- جدول أحدث المشاركات -->
        <section class="mt-8 overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
            <div class="border-b border-stone-100 px-6 py-4">
                <h2 class="text-lg font-black text-teal-950">أحدث المشاركات المسجّلة</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-right text-sm">
                    <thead class="bg-stone-50 text-xs font-bold text-stone-500">
                        <tr>
                            <th class="px-4 py-3">الرقم المرجعي</th>
                            <th class="px-4 py-3">البلدية</th>
                            <th class="px-4 py-3">الدائرة</th>
                            <th class="px-4 py-3">الجنس</th>
                            <th class="px-4 py-3">العمر</th>
                            <th class="px-4 py-3">مقتطف الإجابات</th>
                            <th class="px-4 py-3">التاريخ</th>
                            <th class="px-4 py-3 text-center">التفاصيل</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($responses as $resp)
                            @php $detailUrl = route('survey.show', $resp); @endphp
                            <tr onclick="window.open('{{ $detailUrl }}', '_blank', 'noopener,noreferrer')"
                                class="cursor-pointer transition hover:bg-teal-50/50">
                                <td class="whitespace-nowrap px-4 py-3 font-mono text-xs font-bold text-teal-800">
                                    <a href="{{ $detailUrl }}" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation()" class="hover:underline">
                                        {{ $resp->reference_code }}
                                    </a>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 font-bold text-teal-950">{{ $resp->commune_name }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-stone-500">{{ $resp->daira_name }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-xs font-bold">
                                    <span class="rounded-full px-2.5 py-0.5 {{ $resp->gender === 'male' ? 'bg-teal-50 text-teal-800' : ($resp->gender === 'female' ? 'bg-rose-50 text-rose-700' : 'bg-stone-100 text-stone-500') }}">
                                        {{ $resp->gender_label }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 font-bold text-amber-700">{{ $resp->age }} سنة</td>
                                <td class="min-w-[220px] max-w-[320px] px-4 py-3 text-xs text-stone-600">
                                    @php
                                        $sat = $resp->answers['poll_satisfaction'] ?? null;
                                        $lesson = trim((string) ($resp->answers['open_lesson_suggestion'] ?? ''));
                                    @endphp
                                    @if ($sat)
                                        <div class="mb-1">
                                            <span class="font-bold text-stone-800">الرضا العام:</span>
                                            <span class="font-black text-teal-800">{{ $sat }}</span>
                                        </div>
                                    @endif
                                    @if ($lesson !== '')
                                        <div class="truncate">
                                            <span class="font-bold text-stone-800">الدرس/الاقتراح:</span>
                                            <span>{{ \Illuminate\Support\Str::limit($lesson, 55) }}</span>
                                        </div>
                                    @endif
                                    @if (!$sat && $lesson === '')
                                        <span class="text-stone-400">اضغط «فتح» لعرض كل الإجابات</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 font-mono text-xs text-stone-500" dir="ltr">
                                    {{ $resp->created_at?->format('Y-m-d H:i') }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-center">
                                    <a href="{{ $detailUrl }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       onclick="event.stopPropagation()"
                                       class="inline-flex items-center gap-1 rounded-xl bg-teal-700 px-3 py-1.5 text-xs font-bold text-white transition hover:bg-teal-800">
                                        فتح
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-10 text-center text-sm text-stone-400">
                                    لا توجد مشاركات مطابقة حالياً.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($responses->hasPages())
                <div class="border-t border-stone-100 px-6 py-4">
                    {{ $responses->links() }}
                </div>
            @endif
        </section>
    </main>
</body>
</html>
