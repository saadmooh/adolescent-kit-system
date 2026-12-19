@extends('layouts.app')

@section('title', 'عرض بيانات النشاط - ' . $session->title)

@section('content')
<div class="space-y-6" x-data="{ tab: 'report', search: '' }">

    <!-- الترويسة -->
    <div class="bg-unicef-dark text-white p-6 border-2 border-unicef-dark flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-[6px_6px_0px_0px_rgba(0,47,108,1)]">
        <div class="space-y-1">
            <div class="text-[10px] text-cyan-200 font-mono">
                بوابة عرض البيانات / تفاصيل النشاط #{{ $session->id }}
            </div>
            <h1 class="text-xl sm:text-2xl font-black">{{ $session->title }}</h1>
            <div class="text-xs text-neutral-300 flex flex-wrap gap-4 pt-1">
                <span>المؤسسة: <strong>{{ $session->institution?->name ?? '—' }}</strong></span>
                <span>الموقع: <strong>{{ $session->municipality }} ({{ $session->wilaya }})</strong></span>
                <span>التاريخ: <strong class="font-mono">{{ $session->session_date?->format('Y/m/d') }}</strong></span>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('data.index') }}" class="px-3.5 py-2 border border-white text-white hover:bg-white hover:text-unicef-dark text-xs font-bold transition">
                &rarr; العودة لقائمة البيانات
            </a>
            @if($user->hasPermission('exports.print'))
                <a href="{{ route('sessions.print.attendance', $session) }}" target="_blank"
                   class="px-3.5 py-2 bg-white text-unicef-dark border border-white hover:bg-neutral-200 text-xs font-bold transition">
                    🖨️ طباعة كشف الحضور
                </a>
                <a href="{{ route('sessions.print.report', $session) }}" target="_blank"
                   class="px-3.5 py-2 bg-unicef-blue text-white border border-unicef-yellow hover:bg-[#0E9BD3] text-xs font-bold transition">
                    🖨️ طباعة التقرير الرسمي
                </a>
            @endif
        </div>
    </div>

    <!-- أزرار التبويبات -->
    <div class="flex flex-wrap gap-2 border-b-2 border-unicef-dark pb-3">
        <button type="button" @click="tab = 'report'"
                :class="tab === 'report' ? 'bg-unicef-dark text-white' : 'bg-white text-unicef-dark hover:bg-neutral-100'"
                class="px-4 py-2 border-2 border-unicef-dark text-xs font-black transition">
            📊 التقرير والإحصائيات
        </button>
        <button type="button" @click="tab = 'attendance'"
                :class="tab === 'attendance' ? 'bg-unicef-dark text-white' : 'bg-white text-unicef-dark hover:bg-neutral-100'"
                class="px-4 py-2 border-2 border-unicef-dark text-xs font-black transition">
            📋 كشف الحضور ({{ $stats['total_attendees'] }} / 70)
        </button>
        <button type="button" @click="tab = 'media'"
                :class="tab === 'media' ? 'bg-unicef-dark text-white' : 'bg-white text-unicef-dark hover:bg-neutral-100'"
                class="px-4 py-2 border-2 border-unicef-dark text-xs font-black transition">
            📷 التوثيق الإعلامي ({{ $report->mediaAttachments->count() }})
        </button>
    </div>

    <!-- تبويب 1: التقرير والإحصائيات -->
    <div x-show="tab === 'report'" class="space-y-6">

        <!-- طاقم الميسرين والانتقال -->
        <div class="bg-white border-2 border-unicef-dark p-6 shadow-[4px_4px_0px_0px_rgba(0,47,108,1)] grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
            <div class="p-4 bg-neutral-50 border border-unicef-dark space-y-1">
                <div class="font-black text-unicef-dark mb-2">طاقم الميسرين الأساسيين</div>
                <div>1: <strong>{{ $session->leadFacilitator1?->name ?? 'غير محدد' }}</strong></div>
                <div>2: <strong>{{ $session->leadFacilitator2?->name ?? 'غير محدد' }}</strong></div>
                <div class="pt-2 border-t border-neutral-300 mt-2">
                    <span class="font-bold">المساعدون:</span>
                    {{ !empty($session->assistant_facilitators) ? implode('، ', $session->assistant_facilitators) : 'لا يوجد' }}
                </div>
            </div>

            <div class="p-4 bg-neutral-50 border border-unicef-dark space-y-1">
                <div class="font-black text-unicef-dark mb-2">المكان ومسار الانتقال</div>
                <div>المكان الدقيق: <strong>{{ $session->venue ?: 'مقر المؤسسة' }}</strong></div>
                <div>من بلدية: <strong>{{ $session->transit_from_municipality ?: $session->municipality }}</strong></div>
                <div>إلى بلدية: <strong>{{ $session->transit_to_municipality ?: $session->municipality }}</strong></div>
            </div>

            <div class="p-4 bg-neutral-50 border border-unicef-dark space-y-1">
                <div class="font-black text-unicef-dark mb-2">جهة الاتصال بالمؤسسة</div>
                <div>الاسم: <strong>{{ $report->host_contact_name ?: '—' }}</strong></div>
                <div>الصفة: <strong>{{ $report->host_contact_title ?: '—' }}</strong></div>
                <div>الهاتف: <strong dir="ltr" class="font-mono">{{ $report->host_contact_phone ?: '—' }}</strong></div>
            </div>
        </div>

        <!-- الإحصائيات المحسوبة آلياً -->
        <div class="bg-white border-2 border-unicef-dark p-6 shadow-[4px_4px_0px_0px_rgba(0,47,108,1)] space-y-4 text-xs">
            <h2 class="font-black text-sm text-unicef-dark border-b-2 border-unicef-dark pb-2">
                الإحصائيات الديموغرافية والصحية (محسوبة آلياً)
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="p-4 border border-unicef-dark bg-neutral-50 space-y-1">
                    <div class="font-bold">إجمالي الحضور: <span class="font-mono text-base">{{ $stats['total_attendees'] }}</span></div>
                    <div>ذكور: <strong class="font-mono">{{ $stats['male_count'] }}</strong> ({{ $stats['male_percentage'] }}%)</div>
                    <div>إناث: <strong class="font-mono">{{ $stats['female_count'] }}</strong> ({{ $stats['female_percentage'] }}%)</div>
                </div>

                <div class="p-4 border border-unicef-dark bg-neutral-50 space-y-1">
                    <div class="font-bold">التمدرس والشمول:</div>
                    <div>متمدرسون: <strong class="font-mono">{{ $stats['schooled_count'] }}</strong></div>
                    <div>غير متمدرسين: <strong class="font-mono">{{ $stats['unschooled_count'] }}</strong></div>
                    <div>ذوو إعاقة: <strong class="font-mono">{{ $stats['disabled_count'] }}</strong> • أمراض مزمنة: <strong class="font-mono">{{ $stats['chronic_diseases_count'] }}</strong></div>
                </div>

                <div class="p-4 border border-unicef-dark bg-neutral-50 space-y-0.5">
                    <div class="font-bold mb-1">المستويات الدراسية:</div>
                    @foreach($stats['education_levels'] as $level => $count)
                        <div class="flex justify-between">
                            <span>{{ $level }}:</span>
                            <strong class="font-mono">{{ $count }}</strong>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="border-2 border-unicef-dark overflow-hidden">
                <div class="bg-neutral-100 p-2 font-bold border-b border-unicef-dark">توزيع الفئات العمرية:</div>
                <div class="grid grid-cols-3 sm:grid-cols-9 divide-x divide-x-reverse divide-y sm:divide-y-0 text-center divide-unicef-dark">
                    @foreach($stats['age_distribution'] as $bracket => $count)
                        @if($bracket !== 'أخرى')
                            <div class="p-2.5 bg-white">
                                <div class="text-[10px] text-neutral-600 font-bold">{{ $bracket }}</div>
                                <div class="text-base font-black text-unicef-dark mt-1 font-mono">{{ $count }}</div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <!-- الأنشطة والكفايات والتقييم النوعي -->
        <div class="bg-white border-2 border-unicef-dark p-6 shadow-[4px_4px_0px_0px_rgba(0,47,108,1)] space-y-5 text-xs">
            <h2 class="font-black text-sm text-unicef-dark border-b-2 border-unicef-dark pb-2">
                محتوى النشاط والتقييم الميداني
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 border border-unicef-dark bg-neutral-50">
                    <div class="font-black mb-2">الأنشطة المنفذة:</div>
                    @if(!empty($report->selected_activities))
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($report->selected_activities as $act)
                                <li>{{ $act }}</li>
                            @endforeach
                        </ul>
                    @else
                        <span class="text-neutral-500">لم تُحدد أنشطة بعد.</span>
                    @endif
                </div>

                <div class="p-4 border border-unicef-dark bg-neutral-50">
                    <div class="font-black mb-2">المهارات والكفايات المحققة:</div>
                    @if(!empty($report->selected_competencies))
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($report->selected_competencies as $comp)
                                <li>{{ $comp }}</li>
                            @endforeach
                        </ul>
                    @else
                        <span class="text-neutral-500">لم تُحدد كفايات بعد.</span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach([
                    'facilities' => 'التسهيلات المقدمة',
                    'difficulties' => 'الصعوبات والعوائق',
                    'strengths' => 'نقاط القوة',
                    'weaknesses' => 'نقاط الضعف',
                    'engagement_notes' => 'تفاعل اليافعين',
                    'attendance_notes' => 'ملاحظات الحضور',
                    'general_remarks' => 'ملاحظات أخرى',
                    'recommendations' => 'التوصيات والمقترحات',
                ] as $field => $title)
                    <div class="p-3 border border-unicef-dark bg-neutral-50">
                        <div class="font-bold text-unicef-dark mb-1">{{ $title }}:</div>
                        <div class="text-neutral-800 whitespace-pre-line">{{ $report->$field ?: '—' }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- تبويب 2: كشف الحضور -->
    <div x-show="tab === 'attendance'" style="display: none;" class="bg-white border-2 border-unicef-dark shadow-[4px_4px_0px_0px_rgba(0,47,108,1)] overflow-hidden">
        <div class="p-4 bg-neutral-100 border-b-2 border-unicef-dark flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
            <span class="font-black text-unicef-dark whitespace-nowrap">قائمة اليافعين المسجلين في الجلسة</span>
            <input type="text" x-model="search" placeholder="بحث بالاسم أو البلدية..." class="p-2 border border-unicef-dark bg-white w-full sm:w-56 text-xs">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-right text-xs">
                <thead class="bg-unicef-dark text-white font-bold">
                    <tr>
                        <th class="py-2.5 px-3 text-center">الرقم</th>
                        <th class="py-2.5 px-3">الاسم واللقب</th>
                        <th class="py-2.5 px-3">تاريخ الميلاد (العمر)</th>
                        <th class="py-2.5 px-3">البلدية</th>
                        <th class="py-2.5 px-3">المستوى الدراسي</th>
                        <th class="py-2.5 px-3 text-center">الجنس</th>
                        <th class="py-2.5 px-3">الحالة الصحية / الإعاقة</th>
                        <th class="py-2.5 px-3 text-center">الحضور</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-unicef-dark/30">
                    @forelse($session->attendances as $att)
                        @php $b = $att->beneficiary; @endphp
                        @if($b)
                            <tr class="hover:bg-neutral-50"
                                x-show="!search || @js($b->full_name . ' ' . $b->municipality).toLowerCase().includes(search.toLowerCase())">
                                <td class="py-2.5 px-3 text-center font-mono font-bold">{{ sprintf('%02d', $att->serial_number) }}</td>
                                <td class="py-2.5 px-3 font-bold">{{ $b->full_name }}</td>
                                <td class="py-2.5 px-3 font-mono whitespace-nowrap">
                                    {{ $b->birth_date?->format('Y/m/d') }} ({{ $b->getAgeAtDate($session->session_date) }} سنة)
                                </td>
                                <td class="py-2.5 px-3">{{ $b->municipality }}</td>
                                <td class="py-2.5 px-3">{{ $b->education_level }}</td>
                                <td class="py-2.5 px-3 text-center font-bold">{{ $b->gender }}</td>
                                <td class="py-2.5 px-3">
                                    @if($b->has_chronic_disease)
                                        <span class="px-1.5 py-0.5 bg-unicef-dark text-white text-[10px] font-bold">مزمن: {{ $b->chronic_disease_details ?: 'نعم' }}</span>
                                    @endif
                                    @if($b->has_disability)
                                        <span class="px-1.5 py-0.5 bg-neutral-200 border border-unicef-dark text-[10px] font-bold">إعاقة: {{ $b->disability_type }}</span>
                                    @endif
                                    @if(!$b->has_chronic_disease && !$b->has_disability)
                                        <span class="text-neutral-400">—</span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-3 text-center font-bold">
                                    <span class="px-2 py-0.5 border border-unicef-dark {{ $att->attended ? 'bg-emerald-100 text-emerald-900' : 'bg-red-100 text-red-900' }}">
                                        {{ $att->attended ? 'حاضر' : 'غائب' }}
                                    </span>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-neutral-500 font-bold">لا يوجد يافعون مسجلون في هذه الجلسة بعد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- تبويب 3: التوثيق الإعلامي -->
    <div x-show="tab === 'media'" style="display: none;" class="bg-white border-2 border-unicef-dark p-6 shadow-[4px_4px_0px_0px_rgba(0,47,108,1)] space-y-4">
        <h2 class="font-black text-sm text-unicef-dark border-b-2 border-unicef-dark pb-2">المرفقات الإعلامية للنشاط</h2>

        @if($report->mediaAttachments->isEmpty())
            <p class="text-xs text-neutral-500 py-6 text-center font-bold">لا توجد مرفقات إعلامية مرفوعة لهذا التقرير بعد.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-xs">
                @php $categories = \App\Models\MediaAttachment::categories(); @endphp
                @foreach($report->mediaAttachments as $media)
                    <div class="border-2 border-unicef-dark p-3 bg-neutral-50 space-y-2">
                        <div class="font-bold text-unicef-dark">{{ $categories[$media->category] ?? $media->category }}</div>
                        @if(str_starts_with((string) $media->mime_type, 'image/'))
                            <a href="{{ asset('storage/' . $media->file_path) }}" target="_blank">
                                <img src="{{ asset('storage/' . $media->file_path) }}" alt="{{ $media->file_name }}" class="w-full h-40 object-cover border border-unicef-dark">
                            </a>
                        @else
                            <a href="{{ asset('storage/' . $media->file_path) }}" target="_blank" class="inline-block px-3 py-2 bg-unicef-dark text-white font-bold">
                                🎬 معاينة / تحميل الملف &larr;
                            </a>
                        @endif
                        <div class="text-[11px] font-mono text-neutral-600 truncate">{{ $media->file_name }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
