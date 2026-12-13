<?php

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use App\Models\Permission;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditRole extends EditRecord
{
    protected static string $resource = RoleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->hidden(fn () => $this->record->is_builtin || $this->record->users()->exists()),
        ];
    }

    /**
     * حماية من القفل الذاتي: منع سحب roles.manage عن دور مُسنَد لمستخدمين حاليين
     */
    protected function beforeSave(): void
    {
        $manageId = Permission::where('key', 'roles.manage')->value('id');
        $granted = array_map('intval', $this->data['permissions'] ?? []);

        if ($manageId
            && $this->record->users()->exists()
            && $this->record->hasPermission('roles.manage')
            && ! in_array((int) $manageId, $granted, true)) {
            Notification::make()
                ->danger()
                ->title('لا يمكن سحب صلاحية إدارة الأدوار عن دور مُسنَد لمستخدمين حاليين (لتجنب قفل النظام).')
                ->send();

            $this->halt();
        }
    }
}
