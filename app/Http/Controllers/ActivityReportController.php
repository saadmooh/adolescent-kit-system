<?php

namespace App\Http\Controllers;

use App\Models\ActivityReport;
use App\Models\TrainingSession;
use App\Services\ReportAggregationService;
use App\Traits\AuthorizesSessionAccess;
use Illuminate\Http\Request;

class ActivityReportController extends Controller
{
    use AuthorizesSessionAccess;

    public function __construct(
        protected ReportAggregationService $aggregationService
    ) {}

    public function update(Request $request, TrainingSession $session)
    {
        $this->authorizeSessionAccess($session);

        $report = $session->activityReport ?? ActivityReport::create([
            'training_session_id' => $session->id,
            'host_contact_name' => $session->institution?->contact_person_name,
            'host_contact_title' => $session->institution?->contact_person_title,
            'host_contact_email' => $session->institution?->contact_person_email,
            'host_contact_phone' => $session->institution?->contact_person_phone,
            'host_wilaya' => $session->wilaya,
            'rapporteur_id' => $session->lead_facilitator_1_id,
            'rapporteur_wilaya' => $session->wilaya,
            'rapporteur_date' => $session->session_date,
        ]);

        // المعلومات الأساسية (الميسرون وجهة الاتصال) مشتقة من الجلسة والمؤسسة،
        // بينما تُحفظ بيانات المقرر القابلة للتعديل في النموذج.
        $validated = $request->validate([
            'selected_activities' => 'nullable|array',
            'selected_competencies' => 'nullable|array',
            'facilities' => 'nullable|string',
            'difficulties' => 'nullable|string',
            'strengths' => 'nullable|string',
            'weaknesses' => 'nullable|string',
            'engagement_notes' => 'nullable|string',
            'attendance_notes' => 'nullable|string',
            'general_remarks' => 'nullable|string',
            'recommendations' => 'nullable|string',
            'rapporteur_wilaya' => 'nullable|string|max:100',
            'rapporteur_date' => 'nullable|date',
        ]);

        $validated['selected_activities'] = $validated['selected_activities'] ?? [];
        $validated['selected_competencies'] = $validated['selected_competencies'] ?? [];

        $report->update($validated);

        // تحديث إحصائيات الكاش
        $this->aggregationService->syncReportCache($session);

        return redirect()->route('portal.sessions.report', $session)
            ->with('success', 'تم حفظ وتحديث تقرير النشاط بنجاح.');
    }
}
