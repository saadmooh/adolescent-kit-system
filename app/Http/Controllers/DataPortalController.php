<?php

namespace App\Http\Controllers;

use App\Models\ActivityReport;
use App\Models\Beneficiary;
use App\Models\Institution;
use App\Models\KitCatalog;
use App\Models\TrainingSession;
use App\Services\ReportAggregationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DataPortalController extends Controller
{
    public function __construct(
        protected ReportAggregationService $aggregationService
    ) {}

    /**
     * بوابة عرض البيانات للميسر والمدير بدون الدخول إلى لوحة التحكم (/admin)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $canViewAll = $user->hasPermission('sessions.view_all');
        $canViewStats = $user->hasPermission('stats.view');

        $search = trim((string) $request->input('search')) ?: null;
        $status = trim((string) $request->input('status')) ?: null;
        $wilaya = trim((string) $request->input('wilaya')) ?: null;

        $sessionsQuery = TrainingSession::accessibleBy($user)
            ->with(['institution', 'leadFacilitator1', 'leadFacilitator2', 'activityReport'])
            ->withCount([
                'attendances as attendees_count' => fn ($q) => $q->where('attended', true),
            ]);

        if ($search) {
            $sessionsQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('wilaya', 'like', "%{$search}%")
                    ->orWhere('municipality', 'like', "%{$search}%")
                    ->orWhereHas('institution', fn ($iq) => $iq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($status) {
            $sessionsQuery->where('status', $status);
        }

        if ($wilaya) {
            $sessionsQuery->where('wilaya', $wilaya);
        }

        $sessions = $sessionsQuery
            ->latest('session_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        // حساب المؤشرات حسب صلاحيات المستخدم ونطاق جلساته
        $stats = null;
        if ($canViewStats) {
            $baseSessions = TrainingSession::accessibleBy($user);
            if ($canViewAll) {
                $beneficiariesQuery = Beneficiary::query();
                $institutionsCount = Institution::count();
            } else {
                $sessionIds = (clone $baseSessions)->pluck('id');
                $beneficiariesQuery = Beneficiary::whereHas('attendances', function ($q) use ($sessionIds) {
                    $q->whereIn('training_session_id', $sessionIds)->where('attended', true);
                });
                $institutionsCount = (clone $baseSessions)->distinct('institution_id')->count('institution_id');
            }

            $stats = [
                'total_sessions' => (clone $baseSessions)->count(),
                'approved_sessions' => (clone $baseSessions)->where('status', 'approved')->count(),
                'completed_sessions' => (clone $baseSessions)->where('status', 'completed')->count(),
                'total_beneficiaries' => (clone $beneficiariesQuery)->count(),
                'male_count' => (clone $beneficiariesQuery)->where('gender', 'ذكر')->count(),
                'female_count' => (clone $beneficiariesQuery)->where('gender', 'أنثى')->count(),
                'schooled_count' => (clone $beneficiariesQuery)->where('is_schooled', true)->count(),
                'disabled_count' => (clone $beneficiariesQuery)->where('has_disability', true)->count(),
                'chronic_count' => (clone $beneficiariesQuery)->where('has_chronic_disease', true)->count(),
                'institutions_count' => $institutionsCount,
            ];
        }

        $wilayas = array_keys(ReportAggregationService::WILAYAS_DATA);

        return view('data.index', compact(
            'user',
            'sessions',
            'stats',
            'search',
            'status',
            'wilaya',
            'wilayas'
        ));
    }

    /**
     * عرض تفاصيل جلسة محددة (التقرير، كشف الحضور، الميديا) دون الدخول إلى لوحة التحكم
     */
    public function show(TrainingSession $session)
    {
        $user = Auth::user();

        if (! $session->isAccessibleBy($user)) {
            abort(403, 'غير مصرح لك بعرض بيانات هذه الجلسة.');
        }

        $session->load([
            'institution',
            'leadFacilitator1',
            'leadFacilitator2',
            'attendances' => fn ($q) => $q->with('beneficiary')->orderBy('serial_number'),
            'activityReport.mediaAttachments',
        ]);

        $report = $session->activityReport ?? ActivityReport::ensureForSession($session);
        $stats = $this->aggregationService->aggregate($session);
        $activitiesCatalog = KitCatalog::activities()->where('is_active', true)->get();
        $competenciesCatalog = KitCatalog::competencies()->where('is_active', true)->get();

        return view('data.show', compact(
            'user',
            'session',
            'report',
            'stats',
            'activitiesCatalog',
            'competenciesCatalog'
        ));
    }
}
