<?php

namespace App\Filament\Resources\KitCatalogs;

use App\Filament\Concerns\ChecksPermissions;
use App\Filament\Resources\KitCatalogs\Pages\ManageKitCatalogs;
use App\Models\KitCatalog;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class KitCatalogResource extends Resource
{
    use ChecksPermissions;

    protected static ?string $viewPermission = 'catalog.manage';

    protected static ?string $managePermission = 'catalog.manage';

    protected static ?string $model = KitCatalog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static string|\UnitEnum|null $navigationGroup = 'المرجعيات';

    protected static ?string $modelLabel = 'عنصر';

    protected static ?string $pluralModelLabel = 'بنك الأنشطة والكفايات';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('type')
                ->label('النوع')
                ->options(['activity' => 'نشاط', 'competency' => 'كفاية / مهارة'])
                ->required(),
            TextInput::make('code')->label('الرمز')->maxLength(50),
            TextInput::make('title_ar')->label('العنوان')->required()->maxLength(255)->columnSpanFull(),
            Textarea::make('description')->label('الوصف')->columnSpanFull(),
            TextInput::make('sort_order')->label('الترتيب')->numeric()->default(0),
            Toggle::make('is_active')->label('مفعّل')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('type')->label('النوع')->badge()
                    ->formatStateUsing(fn (string $state) => $state === 'activity' ? 'نشاط' : 'كفاية'),
                TextColumn::make('code')->label('الرمز'),
                TextColumn::make('title_ar')->label('العنوان')->searchable()->wrap(),
                TextColumn::make('sort_order')->label('الترتيب')->sortable(),
                IconColumn::make('is_active')->label('مفعّل')->boolean(),
            ])
            ->defaultSort('sort_order')
            ->filters([
                SelectFilter::make('type')->label('النوع')
                    ->options(['activity' => 'نشاط', 'competency' => 'كفاية']),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageKitCatalogs::route('/'),
        ];
    }
}
