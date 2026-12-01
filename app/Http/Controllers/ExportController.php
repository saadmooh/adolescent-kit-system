<?php

namespace App\Http\Controllers;

use App\Models\ActivityReport;
use App\Models\KitCatalog;
use App\Models\TrainingSession;
use App\Services\ReportAggregationService;
use App\Traits\AuthorizesSessionAccess;

class ExportController extends Controller
{
    use AuthorizesSessionAccess;

    public function __construct(
        protected ReportAggregationService $aggregationService
    ) {}

    /**
     * عرض وطباعة قائمة حضور اليافعين مطابقة للنموذج الرسمي
     */
    public function printAttendance(TrainingSession $session)
    {
        $this->authorizeSessionAccess($session);

        $session->load(['institution', 'leadFacilitator1', 'leadFacilitator2']);

        $attendances = $session->attendances()
            ->where('attended', true)
            ->with('beneficiary')
            ->orderBy('serial_number')
            ->get();

        return view('exports.attendance_print', compact('session', 'attendances'));
    }

    /**
     * عرض وطباعة تقرير النشاط الشامل مطابق للنموذج الرسمي
     */
    public function printReport(TrainingSession $session)
    {
        $this->authorizeSessionAccess($session);

        $session->load(['institution', 'leadFacilitator1', 'leadFacilitator2', 'activityReport.mediaAttachments']);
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

        $stats = $this->aggregationService->aggregate($session);
        $activitiesCatalog = KitCatalog::activities()->get();
        $competenciesCatalog = KitCatalog::competencies()->get();

        return view('exports.report_print', compact('session', 'report', 'stats', 'activitiesCatalog', 'competenciesCatalog'));
    }
}
