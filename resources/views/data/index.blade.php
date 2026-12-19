@extends('layouts.app')

@section('title', 'بوابة عرض البيانات الميدانية')

@section('content')
<div class="space-y-6">

    <!-- ترويسة الصفحة -->
    <div class="bg-unicef-dark text-white p-6 sm:p-8 border-2 border-unicef-dark flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-[6px_6px_0px_0px_rgba(0,47,108,1)]">
        <div class="space-y-1">
            <div class="inline-block border border-white px-2 py-0.5 text-[10px] font-mono font-bold uppercase mb-1">
                بوابة عرض البيانات (للقراءة والمتابعة)
            </div>
            <h1 class="text-2xl sm:text-3xl font-black">مرحباً، {{ $user->name }}</h1>
            <p class="text-xs text-neutral-300">
                استعراض المؤشرات الإحصائية والأنشطة التدريبية وكشوف الحضور والتقارير مباشرة دون الحاجة للدخول إلى لوحة التحكم.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('filament.admin.pages.dashboard') }}"
               class="px-4 py-2.5 bg-unicef-blue text-white border-2 border-unicef-yellow hover:bg-[#0E9BD3] font-bold text-xs transition whitespace-nowrap">
                الدخول إلى لوحة التحكم &larr;
            </a>
        </div>
    </div>

    <!-- بطاقات المؤشرات الإحصائية -->
    @if($stats)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 border-2 border-unicef-dark shadow-[4px_4px_0px_0px_rgba(0,47,108,1)] space-y-2">
            <div class="flex items-center justify-between text-xs font-bold text-neutral-600 border-b border-unicef-dark pb-1">
                <span>إجمالي الأنشطة التدريبية</span>
                <span dir="ltr" class="font-mono text-[10px]">SESSIONS</span>
            </div>
            <div class="text-3xl font-black text-unicef-dark font-mono">{{ $stats['total_sessions'] }}</div>
            <div class="text-[11px] font-bold text-unicef-dark flex items-center justify-between pt-1 border-t border-neutral-200">
                <span>معتمدة: {{ $stats['approved_sessions'] }}</span>
                <span>مكتملة: {{ $stats['completed_sessions'] }}</span>
            </div>
        </div>

        <div class="bg-white p-5 border-2 border-unicef-dark shadow-[4px_4px_0px_0px_rgba(0,47,108,1)] space-y-2">
            <div class="flex items-center justify-between text-xs font-bold text-neutral-600 border-b border-unicef-dark pb-1">
                <span>اليافعون المستفيدون</span>
                <span dir="ltr" class="font-mono text-[10px]">ADOLESCENTS</span>
            </div>
            <div class="text-3xl font-black text-unicef-dark font-mono">{{ $stats['total_beneficiaries'] }}</div>
            <div class="text-[11px] font-bold text-unicef-dark flex items-center justify-between pt-1 border-t border-neutral-200">
                <span>ذكور: {{ $stats['male_count'] }}</span>
                <span>إناث: {{ $stats['female_count'] }}</span>
            </div>
        </div>

        <div class="bg-white p-5 border-2 border-unicef-dark shadow-[4px_4px_0px_0px_rgba(0,47,108,1)] space-y-2">
            <div class="flex items-center justify-between text-xs font-bold text-neutral-600 border-b border-unicef-dark pb-1">
                <span>الفئات ذات الأولوية</span>
                <span dir="ltr" class="font-mono text-[10px]">INCLUSION</span>
            </div>
            <div class="text-3xl font-black text-unicef-dark font-mono">{{ $stats['disabled_count'] + $stats['chronic_count'] }}</div>
            <div class="text-[11px] font-bold text-unicef-dark flex items-center justify-between pt-1 border-t border-neutral-200">
                <span>ذوو إعاقة: {{ $stats['disabled_count'] }}</span>
                <span>أمراض مزمنة: {{ $stats['chronic_count'] }}</span>
            </div>
        </div>

        <div class="bg-white p-5 border-2 border-unicef-dark shadow-[4px_4px_0px_0px_rgba(0,47,108,1)] space-y-2">
            <div class="flex items-center justify-between text-xs font-bold text-neutral-600 border-b border-unicef-dark pb-1">
                <span>التمدرس والمؤسسات</span>
                <span dir="ltr" class="font-mono text-[10px]">NETWORK</span>
            </div>
            <div class="text-3xl font-black text-unicef-dark font-mono">{{ $stats['institutions_count'] }}</div>
            <div class="text-[11px] font-bold text-unicef-dark flex items-center justify-between pt-1 border-t border-neutral-200">
                <span>المؤسسات: {{ $stats['institutions_count'] }}</span>
                <span>متمدرسون: {{ $stats['schooled_count'] }}</span>
            </div>
        </div>
    </div>
    @endif

    <!-- شريط البحث والتصفية -->
    <form method="GET" action="{{ route('data.index') }}" class="bg-white border-2 border-unicef-dark p-4 shadow-[4px_4px_0px_0px_rgba(0,47,108,1)] grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
        <div>
            <label class="block font-bold mb-1">بحث</label>
            <input type="text" name="search" value="{{ $search }}" placeholder="عنوان النشاط، المؤسسة، البلدية..."
                   class="w-full p-2 border-2 border-unicef-dark text-xs">
        </div>

        <div>
            <label class="block font-bold mb-1">الولاية</label>
            <select name="wilaya" class="w-full p-2 border-2 border-unicef-dark text-xs bg-white">
                <option value="">كل الولايات</option>
                @foreach($wilayas as $w)
                    <option value="{{ $w }}" @selected($wilaya === $w)>{{ $w }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-bold mb-1">الحالة</label>
            <select name="status" class="w-full p-2 border-2 border-unicef-dark text-xs bg-white">
                <option value="">كل الحالات</option>
                <option value="draft" @selected($status === 'draft')>مسودة</option>
                <option value="ongoing" @selected($status === 'ongoing')>جارية</option>
                <option value="completed" @selected($status === 'completed')>مكتملة</option>
                <option value="approved" @selected($status === 'approved')>معتمدة رسمياً</option>
            </select>
        </div>

        <div class="flex items-end gap-2">
            <button type="submit" class="flex-1 py-2 px-4 bg-unicef-dark text-white font-bold border-2 border-unicef-dark hover:bg-unicef-darkBlue transition">
                تصفية النتائج
            </button>
            @if($search || $status || $wilaya)
                <a href="{{ route('data.index') }}" class="py-2 px-3 border-2 border-unicef-dark font-bold hover:bg-neutral-100">
                    مسح
                </a>
            @endif
        </div>
    </form>

    <!-- جدول الأنشطة التدريبية -->
    <div class="bg-white border-2 border-unicef-dark shadow-[6px_6px_0px_0px_rgba(0,47,108,1)] overflow-hidden">
        <div class="p-4 bg-neutral-100 border-b-2 border-unicef-dark flex items-center justify-between">
            <h2 class="font-black text-sm text-unicef-dark">قائمة الأنشطة والتقارير المتاحة</h2>
            <span class="text-xs font-mono font-bold">{{ $sessions->total() }} نشاط</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-right text-xs">
                <thead class="bg-unicef-dark text-white font-bold border-b-2 border-unicef-dark">
                    <tr>
                        <th class="py-3 px-3">النشاط</th>
                        <th class="py-3 px-3">التاريخ</th>
                        <th class="py-3 px-3">المؤسسة</th>
                        <th class="py-3 px-3">الولاية / البلدية</th>
                        <th class="py-3 px-3">الميسر الرئيسي</th>
                        <th class="py-3 px-3 text-center">الحضور</th>
                        <th class="py-3 px-3 text-center">الحالة</th>
                        <th class="py-3 px-3 text-center">عرض البيانات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-unicef-dark/30">
                    @php
                        $statusLabels = [
                            'draft' => ['مسودة', 'bg-neutral-200 text-neutral-800'],
                            'ongoing' => ['جارية', 'bg-sky-100 text-sky-900'],
                            'completed' => ['مكتملة', 'bg-amber-100 text-amber-900'],
                            'approved' => ['معتمدة رسمياً', 'bg-emerald-100 text-emerald-900'],
                        ];
                    @endphp
                    @forelse($sessions as $session)
                        @php [$label, $badgeClass] = $statusLabels[$session->status] ?? [$session->status, 'bg-neutral-100']; @endphp
                        <tr class="hover:bg-unicef-light/50 transition">
                            <td class="py-3 px-3 font-bold text-unicef-dark max-w-xs">{{ $session->title }}</td>
                            <td class="py-3 px-3 font-mono whitespace-nowrap">{{ $session->session_date?->format('Y/m/d') }}</td>
                            <td class="py-3 px-3">{{ $session->institution?->name ?? '—' }}</td>
                            <td class="py-3 px-3">{{ $session->municipality }} ({{ $session->wilaya }})</td>
                            <td class="py-3 px-3">{{ $session->leadFacilitator1?->name ?? '—' }}</td>
                            <td class="py-3 px-3 text-center font-mono font-bold whitespace-nowrap">
                                <span dir="ltr" class="whitespace-nowrap">{{ $session->attendees_count }} / 70</span>
                            </td>
                            <td class="py-3 px-3 text-center">
                                <span class="inline-block px-2 py-0.5 text-[11px] font-bold border border-unicef-dark {{ $badgeClass }}">
                                    {{ $label }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-center whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('data.sessions.show', $session) }}"
                                       class="px-3 py-1 bg-unicef-blue text-white font-bold border border-unicef-dark hover:bg-[#0E9BD3] transition">
                                        عرض التفاصيل
                                    </a>
                                    @if($user->hasPermission('exports.print'))
                                        <a href="{{ route('sessions.print.report', $session) }}" target="_blank"
                                           class="px-2.5 py-1 bg-white text-unicef-dark font-bold border border-unicef-dark hover:bg-neutral-100 transition"
                                           title="طباعة التقرير الرسمي">
                                            🖨️
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-neutral-500 font-bold">
                                لا توجد أنشطة متاحة للعرض حالياً.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sessions->hasPages())
            <div class="p-4 border-t-2 border-unicef-dark bg-neutral-50">
                {{ $sessions->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
