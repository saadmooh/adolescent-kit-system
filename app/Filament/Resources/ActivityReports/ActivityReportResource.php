<?php

namespace App\Filament\Resources\ActivityReports;

use App\Filament\Resources\ActivityReports\Pages\EditActivityReport;
use App\Filament\Resources\ActivityReports\Pages\ListActivityReports;
use App\Filament\Resources\ActivityReports\RelationManagers\MediaAttachmentsRelationManager;
use App\Models\ActivityReport;
use App\Models\KitCatalog;
use App\Services\ReportAggregationService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;

class ActivityReportResource extends Resource
{
    protected static ?string $model = ActivityReport::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|\UnitEnum|null $navigationGroup = 'الميدان';

    protected static ?string $modelLabel = 'تقرير نشاط';

    protected static ?string $pluralModelLabel = 'تقارير الأنشطة';

    protected static ?int $navigationSort = 2;

    protected static function userHasPermission(string $permission): bool
    {
        return auth()->user()?->hasPermission($permission) ?? false;
    }

    public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();

        return parent::getEloquentQuery()
            ->with(['trainingSession.institution', 'mediaAttachments'])
            ->when(
                $user && ! $user->hasPermission('sessions.view_all'),
                fn (Builder $q) => $q->whereHas('trainingSession', fn (Builder $s) => $s->accessibleBy($user))
            );
    }

    public static function canViewAny(): bool
    {
        return static::userHasPermission('reports.view');
    }

    public static function canCreate(): bool
    {
        // التقارير تُنشأ تلقائياً مع كل جلسة تدريبية
        return false;
    }

    public static function canEdit($record): bool
    {
        return static::userHasPermission('reports.manage') && $record->trainingSession?->isAccessibleBy(auth()->user());
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('إحصائيات الفئة المستهدفة (محسوبة آلياً من كشف الحضور)')
                ->description('تُحدَّث تلقائياً عند تعديل كشف الحضور أو حفظ التقرير.')
                ->schema([
                    Text::make(function (?ActivityReport $record): string {
                        if (! $record || ! $record->trainingSession) {
                            return 'لا توجد بيانات جلسة مرتبطة.';
                        }
                        $stats = app(ReportAggregationService::class)->aggregate($record->trainingSession);
                        $ages = collect($stats['age_distribution'])
                            ->filter(fn ($v, $k) => $k !== 'أخرى' || $v > 0)
                            ->map(fn ($v, $k) => "{$k}: {$v}")
                            ->implode(' | ');

                        return "الإجمالي: {$stats['total_attendees']}  •  "
                            . "ذكور: {$stats['male_count']} ({$stats['male_percentage']}%)  •  "
                            . "إناث: {$stats['female_count']} ({$stats['female_percentage']}%)  •  "
                            . "متمدرسون: {$stats['schooled_count']}  •  "
                            . "غير متمدرسين: {$stats['unschooled_count']}  •  "
                            . "ذوو إعاقة: {$stats['disabled_count']}  •  "
                            . "أمراض مزمنة: {$stats['chronic_diseases_count']}";
                    })->weight('bold'),
                    Text::make(function (?ActivityReport $record): string {
                        if (! $record || ! $record->trainingSession) {
                            return '';
                        }
                        $stats = app(ReportAggregationService::class)->aggregate($record->trainingSession);
                        $ages = collect($stats['age_distribution'])
                            ->filter(fn ($v, $k) => $k !== 'أخرى' || $v > 0)
                            ->map(fn ($v, $k) => "[{$k}: {$v}]")
                            ->implode('  ');

                        return 'الفئات العمرية: ' . $ages;
                    })->color('gray'),
                ]),

            Section::make('الأنشطة والمهارات المحققة (حقيبة الابتكار والتعبير لليافعين)')->columns(2)->schema([
                CheckboxList::make('selected_activities')
                    ->label('الأنشطة المقدمة')
                    ->options(fn () => KitCatalog::activities()->where('is_active', true)->pluck('title_ar', 'title_ar')->all())
                    ->columns(1)
                    ->bulkToggleable(),
                CheckboxList::make('selected_competencies')
                    ->label('المهارات والكفايات المحققة')
                    ->options(fn () => KitCatalog::competencies()->where('is_active', true)->pluck('title_ar', 'title_ar')->all())
                    ->columns(1)
                    ->bulkToggleable(),
            ]),

            Section::make('سير النشاط والتقييم النوعي')->columns(2)->schema([
                Textarea::make('facilities')->label('التسهيلات المقدمة')->rows(3),
                Textarea::make('difficulties')->label('الصعوبات والعوائق')->rows(3),
                Textarea::make('strengths')->label('نقاط القوة')->rows(3),
                Textarea::make('weaknesses')->label('نقاط الضعف')->rows(3),
                Textarea::make('engagement_notes')->label('تفاعل اليافعين')->rows(3),
                Textarea::make('attendance_notes')->label('ملاحظات الحضور')->rows(3),
                Textarea::make('general_remarks')->label('ملاحظات أخرى')->rows(3),
                Textarea::make('recommendations')->label('التوصيات والمقترحات')->rows(3),
            ]),

            Section::make('بيانات المقرر وإشهاد الهيئة المستقبلة')->columns(2)->schema([
                Grid::make(2)->schema([
                    TextInput::make('rapporteur_wilaya')->label('ولاية المقرر')->maxLength(100),
                    DatePicker::make('rapporteur_date')->label('تاريخ توقيع التقرير'),
                ])->columnSpanFull(),
                TextInput::make('host_contact_name')->label('اسم جهة الاتصال بالمؤسسة'),
                TextInput::make('host_contact_title')->label('الصفة'),
                TextInput::make('host_contact_phone')->label('رقم الهاتف')->tel(),
                TextInput::make('host_contact_email')->label('البريد الإلكتروني')->email(),
                TextInput::make('host_wilaya')->label('ولاية الإشهاد'),
                DatePicker::make('host_approval_date')->label('تاريخ إشهاد الهيئة المستقبلة'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('trainingSession.title')->label('النشاط')->searchable()->wrap()->limit(45),
                TextColumn::make('trainingSession.institution.name')->label('المؤسسة')->searchable(),
                TextColumn::make('trainingSession.session_date')->label('التاريخ')->date('Y/m/d')->sortable(),
                TextColumn::make('cached_total_attendees')->label('الحضور')->sortable()->alignCenter(),
                TextColumn::make('cached_male_count')->label('ذكور')->alignCenter()->toggleable(),
                TextColumn::make('cached_female_count')->label('إناث')->alignCenter()->toggleable(),
                TextColumn::make('cached_disabled_count')->label('إعاقة')->alignCenter()->toggleable(),
                TextColumn::make('media_count')
                    ->label('المرفقات')
                    ->state(fn (ActivityReport $r) => new HtmlString('<span dir="ltr">' . $r->mediaAttachments->whereIn('category', ['institution_gate', 'facilitators_team', 'group_photo', 'in_action', 'activity_video'])->unique('category')->count() . ' / 5</span>'))
                    ->badge()
                    ->alignCenter()
                    ->color(fn (ActivityReport $r) => $r->mediaAttachments->whereIn('category', ['institution_gate', 'facilitators_team', 'group_photo', 'in_action', 'activity_video'])->unique('category')->count() >= 5 ? 'success' : 'warning'),
            ])
            ->defaultSort('id', 'desc')
            ->recordActions([
                ActionGroup::make([
                    EditAction::make()->label('تحرير التقرير والميديا'),
                    Action::make('printReport')
                        ->label('طباعة الرسمي')
                        ->icon(Heroicon::OutlinedPrinter)
                        ->visible(fn () => static::userHasPermission('exports.print'))
                        ->url(fn (ActivityReport $r) => route('sessions.print.report', $r->training_session_id), shouldOpenInNewTab: true),
                ])->label('إجراءات')->icon(Heroicon::OutlinedEllipsisVertical)->color('gray'),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            MediaAttachmentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActivityReports::route('/'),
            'edit' => EditActivityReport::route('/{record}/edit'),
        ];
    }
}
