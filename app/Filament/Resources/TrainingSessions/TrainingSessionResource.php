<?php

namespace App\Filament\Resources\TrainingSessions;

use App\Filament\Resources\ActivityReports\ActivityReportResource;
use App\Filament\Resources\TrainingSessions\Pages\CreateTrainingSession;
use App\Filament\Resources\TrainingSessions\Pages\EditTrainingSession;
use App\Filament\Resources\TrainingSessions\Pages\ListTrainingSessions;
use App\Filament\Resources\TrainingSessions\Pages\ViewTrainingSession;
use App\Filament\Resources\TrainingSessions\RelationManagers\AttendancesRelationManager;
use App\Models\ActivityReport;
use App\Models\TrainingSession;
use App\Models\User;
use App\Services\ReportAggregationService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TrainingSessionResource extends Resource
{
    protected static ?string $model = TrainingSession::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static string|\UnitEnum|null $navigationGroup = 'الميدان';

    protected static ?string $modelLabel = 'نشاط';

    protected static ?string $pluralModelLabel = 'الأنشطة التدريبية';

    protected static ?int $navigationSort = 1;

    public const STATUSES = [
        'draft' => 'مسودة',
        'ongoing' => 'جارية',
        'completed' => 'مكتملة (بانتظار الاعتماد)',
        'approved' => 'معتمدة رسمياً',
    ];

    protected static function allows(string $permission): bool
    {
        return auth()->user()?->hasPermission($permission) ?? false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->accessibleBy(auth()->user());
    }

    public static function canViewAny(): bool
    {
        return static::allows('sessions.view_all') || static::allows('attendance.view') || static::allows('sessions.create');
    }

    public static function canCreate(): bool
    {
        return static::allows('sessions.create');
    }

    public static function canView($record): bool
    {
        return static::canViewAny();
    }

    /** الجلسة المعتمدة مقفلة إلا لمن يملك صلاحية الاعتماد */
    protected static function isLockedFor(TrainingSession $record): bool
    {
        return $record->status === 'approved' && ! static::allows('sessions.approve');
    }

    public static function canEdit($record): bool
    {
        return static::allows('sessions.edit') && ! static::isLockedFor($record);
    }

    public static function canDelete($record): bool
    {
        return static::allows('sessions.delete') && ! static::isLockedFor($record);
    }

    public static function canDeleteAny(): bool
    {
        return static::allows('sessions.delete');
    }

    public static function form(Schema $schema): Schema
    {
        $wilayaOptions = fn () => collect(array_keys(ReportAggregationService::WILAYAS_DATA))->mapWithKeys(fn ($w) => [$w => $w]);
        $facilitators = fn () => User::where('approval_status', 'approved')->where('is_active', true)->orderBy('name')->pluck('name', 'id');

        return $schema->components([
            Section::make('بيانات النشاط والموقع')->columns(2)->schema([
                TextInput::make('title')->label('عنوان التدريب')->required()->maxLength(255)->columnSpanFull()
                    ->default('تدريب حقيبة الابتكار والتعبير لليافعين Kit Adolescent'),
                DatePicker::make('session_date')->label('تاريخ النشاط')->required()->default(now()),
                Select::make('institution_id')->label('المؤسسة المستقبلة')
                    ->relationship('institution', 'name')->searchable()->preload()->required()
                    ->createOptionForm([
                        TextInput::make('name')->label('اسم المؤسسة')->required(),
                        TextInput::make('contact_person_name')->label('جهة الاتصال'),
                        TextInput::make('contact_person_phone')->label('الهاتف'),
                    ])
                    ->afterStateUpdated(function ($state, Set $set) {
                        $institution = \App\Models\Institution::find($state);
                        if ($institution?->wilaya) {
                            $set('wilaya', $institution->wilaya);
                            $set('municipality', $institution->municipality);
                        }
                    })
                    ->live(),
                Select::make('wilaya')->label('الولاية')->options($wilayaOptions)->searchable()->required()
                    ->live()->afterStateUpdated(fn (Set $set) => $set('municipality', null)),
                Select::make('municipality')->label('البلدية')->searchable()->required()
                    ->options(fn (Get $get) => collect(ReportAggregationService::WILAYAS_DATA[$get('wilaya')] ?? [])->mapWithKeys(fn ($m) => [$m => $m])),
                TextInput::make('venue')->label('المكان الدقيق داخل المؤسسة')->columnSpanFull(),
            ]),
            Section::make('طاقم الميسرين')->columns(2)->schema([
                Select::make('lead_facilitator_1_id')->label('الميسر الرئيسي 1')
                    ->options($facilitators)->searchable()->required()->live()
                    ->default(fn () => auth()->id()),
                Select::make('lead_facilitator_2_id')->label('الميسر الرئيسي 2')
                    ->options(fn (Get $get) => $facilitators()->except((int) $get('lead_facilitator_1_id')))
                    ->searchable()->different('lead_facilitator_1_id')->live()
                    ->validationMessages(['different' => 'لا يمكن اختيار نفس الشخص كميسر رئيسي مرتين.']),
                Select::make('assistant_facilitators')->label('الميسرون المساعدون (حتى 6)')
                    ->multiple()->maxItems(6)->searchable()->columnSpanFull()
                    ->options(function (Get $get) use ($facilitators) {
                        $leads = array_filter([(int) $get('lead_facilitator_1_id'), (int) $get('lead_facilitator_2_id')]);

                        return $facilitators()->except($leads)->mapWithKeys(fn ($name) => [$name => $name]);
                    }),
            ]),
            Section::make('مسار الانتقال وحالة النشاط')->columns(3)->schema([
                TextInput::make('transit_from_municipality')->label('الانتقال من بلدية'),
                TextInput::make('transit_to_municipality')->label('إلى بلدية'),
                Select::make('status')->label('الحالة')->required()->default('draft')
                    ->native(false)
                    ->options(fn () => collect(static::STATUSES)
                        ->when(! static::allows('sessions.approve'), fn ($c) => $c->except('approved'))
                        ->all())
                    ->disabled(fn (?TrainingSession $record) => $record && static::isLockedFor($record))
                    ->dehydrated(fn (?TrainingSession $record) => ! ($record && static::isLockedFor($record))),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['institution', 'leadFacilitator1', 'activityReport']))
            ->columns([
                TextColumn::make('title')->label('النشاط')->searchable()->limit(30)->tooltip(fn (TrainingSession $r) => $r->title),
                TextColumn::make('session_date')->label('التاريخ')->date('Y/m/d')->sortable(),
                TextColumn::make('institution.name')->label('المؤسسة')->searchable()->limit(22),
                TextColumn::make('municipality')->label('البلدية')->description(fn (TrainingSession $r) => $r->wilaya)->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('leadFacilitator1.name')->label('الميسر الرئيسي')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('attendees')->label('الحضور')
                    ->state(fn (TrainingSession $r) => $r->attendances()->where('attended', true)->count())
                    ->alignCenter(),
                TextColumn::make('status')->label('الحالة')->badge()
                    ->formatStateUsing(fn (string $state) => static::STATUSES[$state] ?? $state)
                    ->color(fn (string $state) => ['draft' => 'gray', 'ongoing' => 'info', 'completed' => 'warning', 'approved' => 'success'][$state] ?? 'gray'),
            ])
            ->defaultSort('session_date', 'desc')
            ->filters([
                SelectFilter::make('status')->label('الحالة')->options(static::STATUSES),
                SelectFilter::make('institution_id')->label('المؤسسة')->relationship('institution', 'name')->searchable()->preload(),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make()->label('كشف الحضور')->icon(Heroicon::OutlinedClipboardDocumentList),
                    Action::make('report')->label('تقرير النشاط')->icon(Heroicon::OutlinedDocumentText)
                        ->visible(fn () => static::allows('reports.view'))
                        ->action(function (TrainingSession $record) {
                            $report = ActivityReport::ensureForSession($record);

                            return redirect(ActivityReportResource::getUrl('edit', ['record' => $report]));
                        }),
                    Action::make('printAttendance')->label('طباعة الحضور')->icon(Heroicon::OutlinedPrinter)
                        ->visible(fn () => static::allows('exports.print'))
                        ->url(fn (TrainingSession $r) => route('sessions.print.attendance', $r), shouldOpenInNewTab: true),
                    Action::make('printReport')->label('طباعة التقرير')->icon(Heroicon::OutlinedPrinter)
                        ->visible(fn () => static::allows('exports.print'))
                        ->url(fn (TrainingSession $r) => route('sessions.print.report', $r), shouldOpenInNewTab: true),
                    Action::make('approve')->label('اعتماد النشاط')->icon(Heroicon::OutlinedCheckBadge)->color('success')
                        ->visible(fn (TrainingSession $r) => static::allows('sessions.approve') && $r->status !== 'approved')
                        ->requiresConfirmation()
                        ->action(function (TrainingSession $record) {
                            $record->update([
                                'status' => 'approved',
                                'institution_approved' => true,
                                'institution_approved_at' => now(),
                            ]);
                            Notification::make()->success()->title("تم اعتماد النشاط #{$record->id}")->send();
                        }),
                    EditAction::make(),
                    DeleteAction::make(),
                ])->label('إجراءات')->icon(Heroicon::OutlinedEllipsisVertical)->color('gray'),
            ]);
    }

    public static function getRelations(): array
    {
        return [AttendancesRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTrainingSessions::route('/'),
            'create' => CreateTrainingSession::route('/create'),
            'view' => ViewTrainingSession::route('/{record}'),
            'edit' => EditTrainingSession::route('/{record}/edit'),
        ];
    }
}
