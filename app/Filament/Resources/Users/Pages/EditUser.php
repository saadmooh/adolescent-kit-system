<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }

    protected function beforeSave(): void
    {
        // منع المسؤول من تجريد نفسه من صلاحية الإدارة أو تعطيل حسابه
        if ($this->record->id === auth()->id()
            && (($this->data['role'] ?? null) !== 'admin' && $this->record->role === 'admin'
                || empty($this->data['is_active']))) {
            Notification::make()->danger()
                ->title('لا يمكنك تغيير دور حسابك الحالي أو تعطيله.')->send();
            $this->halt();
        }
    }
}
