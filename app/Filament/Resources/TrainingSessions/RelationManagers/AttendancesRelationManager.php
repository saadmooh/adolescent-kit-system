<?php

namespace App\Filament\Resources\TrainingSessions\RelationManagers;

use App\Models\Attendance;
use App\Models\Beneficiary;
use App\Services\ReportAggregationService;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Validation\Rule;

class AttendancesRelationManager extends RelationManager
{
    protected static string $relationship = 'attendances';

    protected static ?string $title = 'كشف حضور اليافعين (70 مقعداً)';

    protected static ?string $modelLabel = 'يافع';

    protected static ?string $pluralModelLabel = 'اليافعون الحاضرون';

    protected function canManage(): bool
    {
        return auth()->user()?->hasPermission('attendance.manage') ?? false;
    }

    protected function beneficiaryFormSchema(bool $includeSerial = false, ?Attendance $editingAttendance = null): array
    {
        $session = $this->getOwnerRecord();
        $sessionDate = $session->session_date ?? Carbon::now();

        $fields = [
            TextInput::make('full_name')
                ->label('الاسم واللقب')
                ->required()
                ->maxLength(150),
            DatePicker::make('birth_date')
                ->label('تاريخ الميلاد')
                ->required()
                ->maxDate($sessionDate->copy()->min(now()->subDay()))
                ->live()
                ->helperText(function (Get $get) use ($sessionDate) {
                    $birth = $get('birth_date');
                    if (! $birth) {
                        return 'أدخل تاريخ الميلاد لحساب العمر والفئة العمرية آلياً.';
                    }
                    try {
                        $temp = new Beneficiary(['birth_date' => $birth]);
                        $age = $temp->getAgeAtDate($sessionDate);
                        $bracket = $temp->getAgeBracketAtDate($sessionDate);

                        return "العمر: {$age} سنة — الفئة: {$bracket}";
                    } catch (\Throwable) {
                        return null;
                    }
                }),
            Select::make('gender')
                ->label('الجنس')
                ->options(['ذكر' => 'ذكر', 'أنثى' => 'أنثى'])
                ->native(false)
                ->required()
                ->default('ذكر'),
            TextInput::make('municipality')
                ->label('البلدية')
                ->required()
                ->maxLength(100)
                ->default($session->municipality),
            Toggle::make('is_schooled')
                ->label('متمدرس')
                ->default(true)
                ->live()
                ->afterStateUpdated(function (bool $state, Set $set, Get $get) {
                    if (! $state) {
                        $set('education_level', 'غير متمدرس');
                    } elseif ($get('education_level') === 'غير متمدرس') {
                        $set('education_level', 'متوسط');
                    }
                }),
            Select::make('education_level')
                ->label('المستوى الدراسي')
                ->required()
                ->native(false)
                ->default('متوسط')
                ->options(fn (Get $get) => $get('is_schooled')
                    ? [
                        'ابتدائي' => 'ابتدائي',
                        'متوسط' => 'متوسط',
                        'ثانوي' => 'ثانوي',
                        'تكوين مهني' => 'تكوين مهني',
                    ]
                    : ['غير متمدرس' => 'غير متمدرس'])
                ->disabled(fn (Get $get) => ! $get('is_schooled'))
                ->dehydrated(),
        ];

        if ($includeSerial) {
            $fields[] = TextInput::make('serial_number')
                ->label('الرقم التسلسلي (1 - 70)')
                ->numeric()
                ->minValue(1)
                ->maxValue(70)
                ->required()
                ->rule(Rule::unique('attendances', 'serial_number')
                    ->where('training_session_id', $session->id)
                    ->ignore($editingAttendance?->id));
        }

        return [
            Grid::make(2)->schema($fields),
            Section::make('الحالة الصحية وذوو الاحتياجات الخاصة')->schema([
                Toggle::make('has_chronic_disease')
                    ->label('يعاني اليافع من مرض مزمن؟')
                    ->live(),
                TextInput::make('chronic_disease_details')
                    ->label('نوع وتفاصيل المرض المزمن')
                    ->maxLength(255)
                    ->visible(fn (Get $get) => (bool) $get('has_chronic_disease'))
                    ->required(fn (Get $get) => (bool) $get('has_chronic_disease')),
                Toggle::make('has_disability')
                    ->label('من فئة ذوي الاحتياجات الخاصة (الإعاقة)؟')
                    ->live(),
                Grid::make(2)
                    ->visible(fn (Get $get) => (bool) $get('has_disability'))
                    ->schema([
                        Select::make('disability_type')
                            ->label('نوع الإعاقة')
                            ->options([
                                'حركية' => 'إعاقة حركية',
                                'بصرية' => 'إعاقة بصرية',
                                'الصم البكم' => 'الصم البكم',
                                'شيء آخر' => 'شيء آخر',
                            ])
                            ->required(fn (Get $get) => (bool) $get('has_disability')),
                        TextInput::make('disability_details')
                            ->label('تفاصيل إضافية حول الإعاقة')
                            ->maxLength(255),
                    ]),
            ]),
        ];
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components($this->beneficiaryFormSchema());
    }

    public function table(Table $table): Table
    {
        $session = $this->getOwnerRecord();
        $sessionDate = $session->session_date ?? Carbon::now();

        return $table
            ->recordTitleAttribute('serial_number')
            ->emptyStateHeading('لا يوجد يافعون مسجلون بعد')
            ->emptyStateDescription('يمكنك تسجيل اليافعين في هذه الجلسة عبر زر «+ تسجيل يافع جديد» أعلاه.')
            ->modifyQueryUsing(fn ($query) => $query->with('beneficiary')->orderBy('serial_number'))
            ->columns([
                TextColumn::make('serial_number')
                    ->label('الرقم')
                    ->formatStateUsing(fn ($state) => sprintf('%02d', (int) $state))
                    ->sortable()
                    ->alignCenter(),
                TextColumn::make('beneficiary.full_name')
                    ->label('الاسم واللقب')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('beneficiary.birth_date')
                    ->label('تاريخ الميلاد (العمر)')
                    ->formatStateUsing(function ($state, Attendance $record) use ($sessionDate) {
                        $b = $record->beneficiary;
                        if (! $b || ! $b->birth_date) {
                            return '—';
                        }

                        return $b->birth_date->format('Y/m/d') . ' (' . $b->getAgeAtDate($sessionDate) . ' سنة)';
                    }),
                TextColumn::make('beneficiary.municipality')
                    ->label('البلدية')
                    ->searchable(),
                TextColumn::make('beneficiary.education_level')
                    ->label('المستوى الدراسي')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('beneficiary.gender')
                    ->label('الجنس')
                    ->badge()
                    ->color(fn (?string $state) => $state === 'ذكر' ? 'info' : 'warning'),
                TextColumn::make('health')
                    ->label('الصحة / الإعاقة')
                    ->state(function (Attendance $record): string {
                        $b = $record->beneficiary;
                        if (! $b) {
                            return '—';
                        }
                        $parts = [];
                        if ($b->has_chronic_disease) {
                            $parts[] = 'مزمن: ' . ($b->chronic_disease_details ?: 'نعم');
                        }
                        if ($b->has_disability) {
                            $parts[] = 'إعاقة: ' . ($b->disability_type ?: 'نعم');
                        }

                        return $parts ? implode(' | ', $parts) : '—';
                    })
                    ->wrap(),
                ToggleColumn::make('attended')
                    ->label('حاضر')
                    ->disabled(fn () => ! $this->canManage())
                    ->afterStateUpdated(function () use ($session) {
                        app(ReportAggregationService::class)->syncReportCache($session);
                    }),
            ])
            ->filters([
                TernaryFilter::make('attended')
                    ->label('حالة الحضور')
                    ->trueLabel('حاضر فقط')
                    ->falseLabel('غائب فقط'),
                SelectFilter::make('gender')
                    ->label('الجنس')
                    ->options(['ذكر' => 'ذكر', 'أنثى' => 'أنثى'])
                    ->query(fn ($query, array $data) => filled($data['value'])
                        ? $query->whereHas('beneficiary', fn ($q) => $q->where('gender', $data['value']))
                        : $query),
            ])
            ->headerActions([
                Action::make('addBeneficiary')
                    ->label('+ تسجيل يافع جديد')
                    ->icon(Heroicon::OutlinedUserPlus)
                    ->color('primary')
                    ->modalSubmitActionLabel('حفظ وتسجيل اليافع')
                    ->visible(fn () => $this->canManage())
                    ->schema(fn () => $this->beneficiaryFormSchema())
                    ->action(function (array $data) use ($session) {
                        $currentCount = $session->attendances()->count();
                        if ($currentCount >= 70) {
                            Notification::make()->danger()
                                ->title('تم بلوغ الحد الأقصى (70 مقعداً) في كشف الحضور.')
                                ->send();

                            return;
                        }

                        $isSchooled = (bool) ($data['is_schooled'] ?? false);
                        $hasChronic = (bool) ($data['has_chronic_disease'] ?? false);
                        $hasDisability = (bool) ($data['has_disability'] ?? false);

                        $beneficiary = Beneficiary::create([
                            'full_name' => $data['full_name'],
                            'birth_date' => $data['birth_date'],
                            'gender' => $data['gender'],
                            'municipality' => $data['municipality'],
                            'is_schooled' => $isSchooled,
                            'education_level' => $isSchooled ? $data['education_level'] : 'غير متمدرس',
                            'has_chronic_disease' => $hasChronic,
                            'chronic_disease_details' => $hasChronic ? ($data['chronic_disease_details'] ?? null) : null,
                            'has_disability' => $hasDisability,
                            'disability_type' => $hasDisability ? ($data['disability_type'] ?? null) : null,
                            'disability_details' => $hasDisability ? ($data['disability_details'] ?? null) : null,
                        ]);

                        $nextSerial = ($session->attendances()->max('serial_number') ?? 0) + 1;

                        Attendance::create([
                            'training_session_id' => $session->id,
                            'beneficiary_id' => $beneficiary->id,
                            'serial_number' => $nextSerial,
                            'attended' => true,
                        ]);

                        app(ReportAggregationService::class)->syncReportCache($session);

                        Notification::make()->success()
                            ->title("تم إضافة ({$beneficiary->full_name}) برقم تسلسلي {$nextSerial}.")
                            ->send();
                    }),
                Action::make('printAttendance')
                    ->label('طباعة كشف الحضور')
                    ->icon(Heroicon::OutlinedPrinter)
                    ->color('gray')
                    ->visible(fn () => auth()->user()?->hasPermission('exports.print') ?? false)
                    ->url(fn () => route('sessions.print.attendance', $session), shouldOpenInNewTab: true),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('editBeneficiary')
                        ->label('تعديل البيانات')
                        ->icon(Heroicon::OutlinedPencilSquare)
                        ->modalSubmitActionLabel('حفظ التعديلات')
                        ->visible(fn () => $this->canManage())
                        ->fillForm(fn (Attendance $record): array => [
                            'full_name' => $record->beneficiary?->full_name,
                            'birth_date' => $record->beneficiary?->birth_date?->format('Y-m-d'),
                            'gender' => $record->beneficiary?->gender,
                            'municipality' => $record->beneficiary?->municipality,
                            'is_schooled' => (bool) $record->beneficiary?->is_schooled,
                            'education_level' => $record->beneficiary?->education_level,
                            'has_chronic_disease' => (bool) $record->beneficiary?->has_chronic_disease,
                            'chronic_disease_details' => $record->beneficiary?->chronic_disease_details,
                            'has_disability' => (bool) $record->beneficiary?->has_disability,
                            'disability_type' => $record->beneficiary?->disability_type,
                            'disability_details' => $record->beneficiary?->disability_details,
                            'serial_number' => $record->serial_number,
                        ])
                        ->schema(fn (Attendance $record) => $this->beneficiaryFormSchema(includeSerial: true, editingAttendance: $record))
                        ->action(function (Attendance $record, array $data) use ($session) {
                            $beneficiary = $record->beneficiary;
                            if (! $beneficiary) {
                                return;
                            }

                            $isSchooled = (bool) ($data['is_schooled'] ?? false);
                            $hasChronic = (bool) ($data['has_chronic_disease'] ?? false);
                            $hasDisability = (bool) ($data['has_disability'] ?? false);

                            $beneficiary->update([
                                'full_name' => $data['full_name'],
                                'birth_date' => $data['birth_date'],
                                'gender' => $data['gender'],
                                'municipality' => $data['municipality'],
                                'is_schooled' => $isSchooled,
                                'education_level' => $isSchooled ? $data['education_level'] : 'غير متمدرس',
                                'has_chronic_disease' => $hasChronic,
                                'chronic_disease_details' => $hasChronic ? ($data['chronic_disease_details'] ?? null) : null,
                                'has_disability' => $hasDisability,
                                'disability_type' => $hasDisability ? ($data['disability_type'] ?? null) : null,
                                'disability_details' => $hasDisability ? ($data['disability_details'] ?? null) : null,
                            ]);

                            if (isset($data['serial_number'])) {
                                $record->update(['serial_number' => (int) $data['serial_number']]);
                            }

                            app(ReportAggregationService::class)->syncReportCache($session);

                            Notification::make()->success()
                                ->title("تم تحديث بيانات ({$beneficiary->full_name}) بنجاح.")
                                ->send();
                        }),
                    DeleteAction::make()
                        ->visible(fn () => $this->canManage())
                        ->after(function () use ($session) {
                            app(ReportAggregationService::class)->syncReportCache($session);
                        }),
                ])->label('إجراءات')->icon(Heroicon::OutlinedEllipsisVertical)->color('gray'),
            ]);
    }
}
