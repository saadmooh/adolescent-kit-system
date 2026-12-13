<?php

namespace App\Filament\Widgets;

use App\Models\Beneficiary;
use App\Models\Institution;
use App\Models\TrainingSession;
use App\Models\User;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class KitStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        return auth()->user()?->hasPermission('stats.view') ?? false;
    }

    protected function getStats(): array
    {
        $user = auth()->user();
        $canViewAll = $user->hasPermission('sessions.view_all');

        $sessionsQuery = $canViewAll
            ? TrainingSession::query()
            : TrainingSession::accessibleBy($user);

        $totalSessions = (clone $sessionsQuery)->count();
        $approvedSessions = (clone $sessionsQuery)->where('status', 'approved')->count();
        $completedSessions = (clone $sessionsQuery)->where('status', 'completed')->count();

        if ($canViewAll) {
            $beneficiariesQuery = Beneficiary::query();
            $institutionsCount = Institution::count();
        } else {
            $sessionIds = (clone $sessionsQuery)->pluck('id');
            $beneficiariesQuery = Beneficiary::whereHas('attendances', fn ($q) => $q->whereIn('training_session_id', $sessionIds)->where('attended', true));
            $institutionsCount = (clone $sessionsQuery)->distinct('institution_id')->count('institution_id');
        }

        $totalBeneficiaries = (clone $beneficiariesQuery)->count();
        $maleCount = (clone $beneficiariesQuery)->where('gender', 'ذكر')->count();
        $femaleCount = (clone $beneficiariesQuery)->where('gender', 'أنثى')->count();
        $disabledCount = (clone $beneficiariesQuery)->where('has_disability', true)->count();
        $chronicCount = (clone $beneficiariesQuery)->where('has_chronic_disease', true)->count();
        $facilitatorsCount = User::where('approval_status', 'approved')->where('is_active', true)->count();

        return [
            Stat::make('إجمالي الدورات التدريبية', $totalSessions)
                ->description("معتمدة: {$approvedSessions} • مكتملة: {$completedSessions}")
                ->icon(Heroicon::OutlinedAcademicCap)
                ->color('primary'),

            Stat::make('اليافعون المستفيدون', $totalBeneficiaries)
                ->description("ذكور: {$maleCount} • إناث: {$femaleCount}")
                ->icon(Heroicon::OutlinedUserGroup)
                ->color('success'),

            Stat::make('الفئات ذات الأولوية', $disabledCount + $chronicCount)
                ->description("ذوو إعاقة: {$disabledCount} • أمراض مزمنة: {$chronicCount}")
                ->icon(Heroicon::OutlinedHeart)
                ->color('warning'),

            Stat::make('الميسرون والمؤسسات', $facilitatorsCount)
                ->description("المؤسسات المستقبلة: {$institutionsCount}")
                ->icon(Heroicon::OutlinedBuildingLibrary)
                ->color('info'),
        ];
    }
}
