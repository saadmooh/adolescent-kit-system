<?php

namespace App\Filament\Resources\Beneficiaries;

use App\Filament\Resources\Beneficiaries\Pages\ManageBeneficiaries;
use App\Models\Beneficiary;
use BackedEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BeneficiaryResource extends Resource
{
    protected static ?string $model = Beneficiary::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|\UnitEnum|null $navigationGroup = 'الميدان';

    protected static ?string $modelLabel = 'يافع مستفيد';

    protected static ?string $pluralModelLabel = 'اليافعون المستفيدون';

    protected static ?int $navigationSort = 3;

    protected static function userHasPermission(string $permission): bool
    {
        return auth()->user()?->hasPermission($permission) ?? false;
    }

    public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();

        return parent::getEloquentQuery()
            ->when(
                $user && ! $user->hasPermission('sessions.view_all'),
                fn (Builder $q) => $q->whereHas('sessions', fn (Builder $s) => $s->accessibleBy($user))
            );
    }

    public static function canViewAny(): bool
    {
        return static::userHasPermission('attendance.view');
    }

    public static function canCreate(): bool
    {
        return static::userHasPermission('attendance.manage');
    }

    public static function canEdit($record): bool
    {
        return static::userHasPermission('attendance.manage');
    }

    public static function canDelete($record): bool
    {
        return static::userHasPermission('attendance.manage') && static::userHasPermission('sessions.view_all');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(2)->schema([
                TextInput::make('full_name')->label('الاسم واللقب')->required()->maxLength(150),
                DatePicker::make('birth_date')->label('تاريخ الميلاد')->required()->maxDate(now()->subDay()),
                Select::make('gender')->label('الجنس')->options(['ذكر' => 'ذكر', 'أنثى' => 'أنثى'])->native(false)->required(),
                TextInput::make('municipality')->label('البلدية')->required()->maxLength(100),
                Toggle::make('is_schooled')->label('متمدرس')->default(true)->live()
                    ->afterStateUpdated(fn (bool $state, Set $set) => ! $state ? $set('education_level', 'غير متمدرس') : null),
                Select::make('education_level')->label('المستوى الدراسي')->required()->native(false)
                    ->options(fn (Get $get) => $get('is_schooled')
                        ? ['ابتدائي' => 'ابتدائي', 'متوسط' => 'متوسط', 'ثانوي' => 'ثانوي', 'تكوين مهني' => 'تكوين مهني']
                        : ['غير متمدرس' => 'غير متمدرس'])
                    ->disabled(fn (Get $get) => ! $get('is_schooled'))
                    ->dehydrated(),
            ]),
            Section::make('الحالة الصحية وذوو الإعاقة')->schema([
                Toggle::make('has_chronic_disease')->label('مرض مزمن')->live(),
                TextInput::make('chronic_disease_details')->label('تفاصيل المرض المزمن')
                    ->visible(fn (Get $get) => (bool) $get('has_chronic_disease'))
                    ->required(fn (Get $get) => (bool) $get('has_chronic_disease')),
                Toggle::make('has_disability')->label('ذوو إعاقة')->live(),
                Grid::make(2)->visible(fn (Get $get) => (bool) $get('has_disability'))->schema([
                    Select::make('disability_type')->label('نوع الإعاقة')
                        ->options(['حركية' => 'حركية', 'بصرية' => 'بصرية', 'الصم البكم' => 'الصم البكم', 'شيء آخر' => 'شيء آخر'])
                        ->required(fn (Get $get) => (bool) $get('has_disability')),
                    TextInput::make('disability_details')->label('تفاصيل الإعاقة'),
                ]),
                Textarea::make('psychosocial_notes')->label('ملاحظات نفسية اجتماعية')->rows(2),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name')->label('الاسم واللقب')->searchable()->sortable(),
                TextColumn::make('birth_date')->label('تاريخ الميلاد')->date('Y/m/d')->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('gender')->label('الجنس')->badge()
                    ->color(fn (?string $state) => $state === 'ذكر' ? 'info' : 'warning'),
                TextColumn::make('municipality')->label('البلدية')->searchable(),
                TextColumn::make('education_level')->label('المستوى')->badge()->color('gray'),
                IconColumn::make('is_schooled')->label('متمدرس')->boolean()->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('has_disability')->label('إعاقة')->boolean(),
                IconColumn::make('has_chronic_disease')->label('مزمن')->boolean(),
                TextColumn::make('attendances_count')->counts('attendances')->label('الجلسات')->alignCenter(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                SelectFilter::make('gender')->label('الجنس')->options(['ذكر' => 'ذكر', 'أنثى' => 'أنثى']),
                SelectFilter::make('education_level')->label('المستوى الدراسي')
                    ->options(['ابتدائي' => 'ابتدائي', 'متوسط' => 'متوسط', 'ثانوي' => 'ثانوي', 'تكوين مهني' => 'تكوين مهني', 'غير متمدرس' => 'غير متمدرس']),
                TernaryFilter::make('has_disability')->label('ذوو إعاقة')->placeholder('الكل')->trueLabel('نعم')->falseLabel('لا'),
                TernaryFilter::make('has_chronic_disease')->label('أمراض مزمنة')->placeholder('الكل')->trueLabel('نعم')->falseLabel('لا'),
            ])
            ->recordActions([
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make(),
                ])->label('إجراءات')->icon(Heroicon::OutlinedEllipsisVertical)->color('gray'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageBeneficiaries::route('/'),
        ];
    }
}
