<?php

namespace App\Http\Controllers;

use App\Models\TrainingSession;

class AdminDashboardController extends Controller
{
    public function approveSession(TrainingSession $session)
    {
        $session->update([
            'status' => 'approved',
            'institution_approved' => true,
            'institution_approved_at' => now(),
        ]);

        return back()->with('success', "تم اعتماد الجلسة رقم #{$session->id} بنجاح.");
    }
}
