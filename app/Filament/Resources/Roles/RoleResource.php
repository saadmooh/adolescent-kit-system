<?php

namespace App\Filament\Resources\Roles;

use App\Filament\Concerns\ChecksPermissions;
use App\Filament\Resources\Roles\Pages\CreateRole;
use App\Filament\Resources\Roles\Pages\EditRole;
use App\Filament\Resources\Roles\Pages\ListRoles;
use App\Models\Role;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RoleResource extends Resource
{
    use ChecksPermissions;

    protected static ?string $viewPermission = 'roles.manage';

    protected static ?string $managePermission = 'roles.manage';

    protected static ?string $model = Role::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static string|\UnitEnum|null $navigationGroup = 'الإدارة';

    protected static ?string $modelLabel = 'دور';

    protected static ?string $pluralModelLabel = 'الأدوار والصلاحيات';

    protected static ?int $navigationSort = 2;

    public static function canDelete($record): bool
    {
        return static::userCan('roles.manage')
            && ! $record->is_builtin
            && ! $record->users()->exists();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('بيانات الدور')->columns(2)->schema([
                TextInput::make('name')->label('الاسم (عربي)')->required()->maxLength(100),
                TextInput::make('slug')->label('المعرّف (إنجليزي)')
                    ->required()->maxLength(60)
                    ->regex('/^[a-z0-9_\-]+$/')
                    ->unique(ignoreRecord: true)
                    ->disabled(fn (?Role $record) => $record !== null)
                    ->dehydrated(fn (?Role $record) => $record === null)
                    ->validationMessages(['regex' => 'المعرّف بالإنجليزية فقط (أحرف صغيرة وأرقام وشرطات).']),
                Textarea::make('description')->label('الوصف')->columnSpanFull(),
            ]),
            Section::make('الصلاحيات')->schema([
                CheckboxList::make('permissions')
                    ->label('الصلاحيات الممنوحة')
                    ->relationship('permissions', 'label')
                    ->columns(['default' => 1, 'sm' => 2, 'lg' => 3])
                    ->searchable()
                    ->bulkToggleable(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('الدور')->searchable(),
                TextColumn::make('slug')->label('المعرّف')->badge()->color('gray'),
                IconColumn::make('is_builtin')->label('مدمج')->boolean(),
                TextColumn::make('permissions_count')->counts('permissions')->label('عدد الصلاحيات'),
                TextColumn::make('users_count')->counts('users')->label('المستخدمون'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->hidden(fn (Role $record) => $record->is_builtin || $record->users()->exists()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRoles::route('/'),
            'create' => CreateRole::route('/create'),
            'edit' => EditRole::route('/{record}/edit'),
        ];
    }
}
