<?php

namespace App\Filament\Concerns;

/**
 * ربط صلاحيات Filament بنظام الأدوار والصلاحيات الديناميكي (RBAC) في المشروع.
 * يُعرّف كل Resource مفاتيح الصلاحيات المطلوبة عبر الخصائص أدناه.
 */
trait ChecksPermissions
{
    protected static function userCan(?string $permission): bool
    {
        if ($permission === null) {
            return true;
        }

        return auth()->user()?->hasPermission($permission) ?? false;
    }

    public static function canViewAny(): bool
    {
        return static::userCan(static::$viewPermission ?? null);
    }

    public static function canCreate(): bool
    {
        return static::userCan(static::$managePermission ?? null);
    }

    public static function canEdit($record): bool
    {
        return static::userCan(static::$managePermission ?? null);
    }

    public static function canDelete($record): bool
    {
        return static::userCan(static::$managePermission ?? null);
    }

    public static function canDeleteAny(): bool
    {
        return static::userCan(static::$managePermission ?? null);
    }
}
