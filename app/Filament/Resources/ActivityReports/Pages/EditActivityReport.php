<?php

namespace App\Filament\Resources\ActivityReports\Pages;

use App\Filament\Resources\ActivityReports\ActivityReportResource;
use App\Filament\Resources\TrainingSessions\TrainingSessionResource;
use App\Services\ReportAggregationService;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditActivityReport extends EditRecord
{
    protected static string $resource = ActivityReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('attendance')
                ->label('كشف الحضور')
                ->icon(Heroicon::OutlinedClipboardDocumentList)
                ->color('gray')
                ->url(fn () => TrainingSessionResource::getUrl('view', ['record' => $this->record->training_session_id])),
            Action::make('printReport')
                ->label('طباعة التقرير الرسمي')
                ->icon(Heroicon::OutlinedPrinter)
                ->visible(fn () => auth()->user()?->hasPermission('exports.print') ?? false)
                ->url(fn () => route('sessions.print.report', $this->record->training_session_id), shouldOpenInNewTab: true),
        ];
    }

    protected function afterSave(): void
    {
        if ($this->record->trainingSession) {
            app(ReportAggregationService::class)->syncReportCache($this->record->trainingSession);
        }
    }
}
