<?php

namespace App\Filament\Widgets;

use App\Models\Beneficiary;
use App\Models\TrainingSession;
use Filament\Widgets\ChartWidget;

class GenderChart extends ChartWidget
{
    protected ?string $heading = 'توزيع اليافعين حسب الجنس والشمول';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '280px';

    public static function canView(): bool
    {
        return auth()->user()?->hasPermission('stats.view') ?? false;
    }

    protected function getData(): array
    {
        $user = auth()->user();
        $canViewAll = $user->hasPermission('sessions.view_all');

        if ($canViewAll) {
            $query = Beneficiary::query();
        } else {
            $sessionIds = TrainingSession::accessibleBy($user)->pluck('id');
            $query = Beneficiary::whereHas('attendances', fn ($q) => $q->whereIn('training_session_id', $sessionIds)->where('attended', true));
        }

        $male = (clone $query)->where('gender', 'ذكر')->count();
        $female = (clone $query)->where('gender', 'أنثى')->count();
        $schooled = (clone $query)->where('is_schooled', true)->count();
        $unschooled = (clone $query)->where('is_schooled', false)->count();
        $disabled = (clone $query)->where('has_disability', true)->count();
        $chronic = (clone $query)->where('has_chronic_disease', true)->count();

        return [
            'datasets' => [
                [
                    'label' => 'عدد اليافعين',
                    'data' => [$male, $female, $schooled, $unschooled, $disabled, $chronic],
                    'backgroundColor' => [
                        '#1CABE2',
                        '#E2231A',
                        '#00B589',
                        '#FFC20E',
                        '#374EA2',
                        '#002F6C',
                    ],
                ],
            ],
            'labels' => ['ذكور', 'إناث', 'متمدرسون', 'غير متمدرسين', 'ذوو إعاقة', 'أمراض مزمنة'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'labels' => [
                        'color' => '#94a3b8',
                    ],
                ],
            ],
            'scales' => [
                'x' => [
                    'ticks' => [
                        'color' => '#cbd5e1',
                    ],
                    'grid' => [
                        'color' => 'rgba(148, 163, 184, 0.15)',
                    ],
                ],
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'color' => '#cbd5e1',
                        'precision' => 0,
                    ],
                    'grid' => [
                        'color' => 'rgba(148, 163, 184, 0.15)',
                    ],
                ],
            ],
        ];
    }
}
