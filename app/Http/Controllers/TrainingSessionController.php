<?php

namespace App\Http\Controllers;

use App\Models\TrainingSession;
use App\Traits\AuthorizesSessionAccess;

class TrainingSessionController extends Controller
{
    use AuthorizesSessionAccess;

    public function index()
    {
        return redirect()->route('dashboard');
    }

    public function destroy(TrainingSession $session)
    {
        $this->authorizeSessionAccess($session);

        if ($session->status === 'approved' && !auth()->user()->hasPermission('sessions.approve')) {
            return back()->withErrors(['error' => 'لا يمكنك حذف جلسة تم اعتمادها ومصادقتها رسمياً من طرف الإدارة.']);
        }

        $title = $session->title;
        $session->delete();

        return redirect()->route('dashboard')
            ->with('success', "تم حذف النشاط ({$title}) بنجاح.");
    }
}
