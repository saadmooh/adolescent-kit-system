<?php

use App\Models\TrainingSession;
use App\Services\ReportAggregationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// حماية واجهات الـ API: تفعيل جلسة الويب للمستخدمين المسجلين ومنع التسريب غير المصرح به
Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/sessions', function () {
        $user = auth()->user();
        if ($user->hasPermission('sessions.view_all')) {
            return TrainingSession::with(['institution', 'attendances.beneficiary'])->get();
        }

        return TrainingSession::where(function ($query) use ($user) {
                $query->where('lead_facilitator_1_id', $user->id)
                    ->orWhere('lead_facilitator_2_id', $user->id)
                    ->orWhereJsonContains('assistant_facilitators', $user->name)
                    ->orWhereJsonContains('assistant_facilitators', (string) $user->id);
            })
            ->with(['institution', 'attendances.beneficiary'])
            ->get();
    });

    Route::get('/sessions/{session}/stats', function (TrainingSession $session, ReportAggregationService $service) {
        $user = auth()->user();
        $assistants = $session->assistant_facilitators ?? [];
        $isAllowed = $user->hasPermission('sessions.view_all')
            || ($session->lead_facilitator_1_id === $user->id)
            || ($session->lead_facilitator_2_id === $user->id)
            || in_array($user->name, $assistants, true)
            || in_array((string) $user->id, $assistants, true);

        if (!$isAllowed) {
            abort(403, 'غير مصرح لك بالوصول لإحصائيات هذه الجلسة.');
        }

        return response()->json($service->aggregate($session));
    });
});
