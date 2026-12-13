<?php

namespace App\Filament\Resources\TrainingSessions\Pages;

use App\Filament\Resources\TrainingSessions\TrainingSessionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTrainingSession extends EditRecord
{
    protected static string $resource = TrainingSessionResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $canApprove = auth()->user()->hasPermission('sessions.approve');

        if (! $canApprove) {
            // لا يمكن لغير المخوّل اعتماد الجلسة، ولا تغيير حالة جلسة معتمدة
            if ($this->record->status === 'approved') {
                $data['status'] = 'approved';
            } elseif (($data['status'] ?? null) === 'approved') {
                $data['status'] = $this->record->status;
            }
        }

        return $data;
    }

    protected function afterSave(): void
    {
        $session = $this->record;

        $session->activityReport?->update([
            'host_wilaya' => $session->wilaya,
            'rapporteur_id' => $session->lead_facilitator_1_id,
            'rapporteur_wilaya' => $session->wilaya,
            'rapporteur_date' => $session->session_date,
        ]);
    }
}
