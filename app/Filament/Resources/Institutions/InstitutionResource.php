<?php

namespace App\Filament\Resources\Institutions;

use App\Filament\Concerns\ChecksPermissions;
use App\Filament\Resources\Institutions\Pages\ManageInstitutions;
use App\Models\Institution;
use App\Services\ReportAggregationService;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InstitutionResource extends Resource
{
    use ChecksPermissions;

    protected static ?string $viewPermission = 'institutions.manage';

    protected static ?string $managePermission = 'institutions.manage';

    protected static ?string $model = Institution::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingLibrary;

    protected static string|\UnitEnum|null $navigationGroup = 'المرجعيات';

    protected static ?string $modelLabel = 'مؤسسة';

    protected static ?string $pluralModelLabel = 'المؤسسات المستقبلة';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('بيانات المؤسسة')->columns(2)->schema([
                TextInput::make('name')->label('اسم المؤسسة')->required()->maxLength(255)->columnSpanFull(),
                Select::make('wilaya')->label('الولاية')->searchable()
                    ->options(fn () => collect(array_keys(ReportAggregationService::WILAYAS_DATA))->combine(array_keys(ReportAggregationService::WILAYAS_DATA)))
                    ->live(),
                Select::make('municipality')->label('البلدية')->searchable()
                    ->options(fn ($get) => collect(ReportAggregationService::WILAYAS_DATA[$get('wilaya')] ?? [])->mapWithKeys(fn ($m) => [$m => $m])),
                TextInput::make('address')->label('العنوان')->columnSpanFull(),
                TextInput::make('category')->label('الفئة (مدرسة، دار شباب...)'),
            ]),
            Section::make('جهة الاتصال')->columns(2)->schema([
                TextInput::make('contact_person_name')->label('الاسم'),
                TextInput::make('contact_person_title')->label('الصفة'),
                TextInput::make('contact_person_phone')->label('الهاتف')->tel(),
                TextInput::make('contact_person_email')->label('البريد الإلكتروني')->email(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('المؤسسة')->searchable()->sortable(),
                TextColumn::make('wilaya')->label('الولاية')->searchable(),
                TextColumn::make('municipality')->label('البلدية'),
                TextColumn::make('category')->label('الفئة'),
                TextColumn::make('contact_person_name')->label('جهة الاتصال'),
                TextColumn::make('training_sessions_count')->counts('trainingSessions')->label('الأنشطة'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageInstitutions::route('/')];
    }
}
