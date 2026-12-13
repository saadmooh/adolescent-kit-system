<?php

namespace App\Filament\Resources\TrainingSessions\Pages;

use App\Filament\Resources\TrainingSessions\TrainingSessionResource;
use App\Models\ActivityReport;
use Filament\Resources\Pages\CreateRecord;

class CreateTrainingSession extends CreateRecord
{
    protected static string $resource = TrainingSessionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // منع تصعيد الصلاحيات: الاعتماد لمن يملك الصلاحية فقط
        if (($data['status'] ?? 'draft') === 'approved' && ! auth()->user()->hasPermission('sessions.approve')) {
            $data['status'] = 'draft';
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        // إنشاء مسودة تقرير النشاط تلقائياً
        ActivityReport::ensureForSession($this->record);
    }
}
