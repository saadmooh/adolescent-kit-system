<?php

namespace App\Filament\Resources\Users;

use App\Filament\Concerns\ChecksPermissions;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\Role;
use App\Models\User;
use App\Services\ReportAggregationService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class UserResource extends Resource
{
    use ChecksPermissions;

    protected static ?string $viewPermission = 'users.view';

    protected static ?string $managePermission = 'users.manage';

    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|\UnitEnum|null $navigationGroup = 'الإدارة';

    protected static ?string $modelLabel = 'مستخدم';

    protected static ?string $pluralModelLabel = 'الميسرون والمستخدمون';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        if (! static::userCan('users.approve')) {
            return null;
        }

        $pending = User::where('approval_status', 'pending')->count();

        return $pending > 0 ? (string) $pending : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    /** غير المدير لا يعدّل حساب مدير النظام */
    protected static function touchesAdmin(?User $record): bool
    {
        return $record?->role === 'admin' && auth()->user()?->role !== 'admin';
    }

    public static function canEdit($record): bool
    {
        return static::userCan('users.manage') && ! static::touchesAdmin($record);
    }

    public static function canDelete($record): bool
    {
        return static::userCan('users.manage')
            && ! static::touchesAdmin($record)
            && $record->id !== auth()->id();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('بيانات الحساب')->columns(2)->schema([
                TextInput::make('name')->label('الاسم الكامل')->required()->maxLength(150),
                TextInput::make('email')->label('البريد الإلكتروني')->email()->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('phone')->label('الهاتف')->tel()->maxLength(50),
                TextInput::make('password')->label('كلمة المرور')->password()->revealable()
                    ->minLength(8)
                    ->required(fn (?User $record) => $record === null)
                    ->dehydrated(fn (?string $state) => filled($state))
                    ->helperText('اتركها فارغة للإبقاء على كلمة المرور الحالية.'),
                Select::make('wilaya')->label('الولاية')->searchable()->live()
                    ->options(fn () => collect(array_keys(ReportAggregationService::WILAYAS_DATA))->mapWithKeys(fn ($w) => [$w => $w])),
                TextInput::make('municipality')->label('البلدية')->maxLength(100),
                Textarea::make('address')->label('العنوان')->columnSpanFull(),
            ]),
            Section::make('الدور والاعتماد')->columns(2)->schema([
                Select::make('role')->label('الدور')->required()
                    ->options(fn () => Role::query()
                        ->when(auth()->user()?->role !== 'admin', fn ($q) => $q->where('slug', '!=', 'admin'))
                        ->orderBy('name')->pluck('name', 'slug')),
                Select::make('approval_status')->label('حالة الاعتماد')->required()
                    ->options(['pending' => 'قيد المراجعة', 'approved' => 'معتمد', 'rejected' => 'مرفوض'])
                    ->default('approved')
                    ->visible(fn () => static::userCan('users.approve')),
                Toggle::make('is_active')->label('الحساب مفعّل')->default(true),
                Textarea::make('admin_notes')->label('ملاحظات الإدارة')->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('roleModel'))
            ->columns([
                TextColumn::make('name')->label('الاسم')->searchable()->sortable(),
                TextColumn::make('email')->label('البريد')->searchable()->copyable(),
                TextColumn::make('phone')->label('الهاتف')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('roleModel.name')->label('الدور')->badge(),
                TextColumn::make('wilaya')->label('الولاية')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('approval_status')->label('الاعتماد')->badge()
                    ->formatStateUsing(fn (string $state) => ['pending' => 'قيد المراجعة', 'approved' => 'معتمد', 'rejected' => 'مرفوض'][$state] ?? $state)
                    ->color(fn (string $state) => ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger'][$state] ?? 'gray'),
                IconColumn::make('is_active')->label('مفعّل')->boolean(),
                TextColumn::make('lead_sessions_count')->counts('leadSessions')->label('الأنشطة')->alignCenter()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('approval_status')->label('الاعتماد')
                    ->options(['pending' => 'قيد المراجعة', 'approved' => 'معتمد', 'rejected' => 'مرفوض']),
                SelectFilter::make('role')->label('الدور')
                    ->options(fn () => Role::orderBy('name')->pluck('name', 'slug')),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('approve')->label('اعتماد')->icon(Heroicon::OutlinedCheckCircle)->color('success')
                        ->visible(fn (User $record) => static::userCan('users.approve') && $record->approval_status !== 'approved')
                        ->requiresConfirmation()
                        ->action(function (User $record) {
                            $record->update([
                                'approval_status' => 'approved',
                                'is_active' => true,
                                'approved_at' => now(),
                                'admin_notes' => 'تم قبول واعتماد الحساب من طرف الإدارة.',
                            ]);
                            Notification::make()->success()->title("تم اعتماد حساب {$record->name}")->send();
                        }),
                    Action::make('reject')->label('رفض')->icon(Heroicon::OutlinedXCircle)->color('danger')
                        ->visible(fn (User $record) => static::userCan('users.approve') && $record->approval_status === 'pending')
                        ->requiresConfirmation()
                        ->action(function (User $record) {
                            $record->update(['approval_status' => 'rejected', 'is_active' => false]);
                            Notification::make()->warning()->title("تم رفض طلب {$record->name}")->send();
                        }),
                    Action::make('toggle')->label(fn (User $record) => $record->is_active ? 'تعطيل' : 'تفعيل')
                        ->icon(Heroicon::OutlinedPower)->color('gray')
                        ->visible(fn (User $record) => static::canEdit($record) && $record->id !== auth()->id() && $record->approval_status === 'approved')
                        ->requiresConfirmation()
                        ->action(fn (User $record) => $record->update(['is_active' => ! $record->is_active])),
                    EditAction::make(),
                    DeleteAction::make(),
                ])->label('إجراءات')->icon(Heroicon::OutlinedEllipsisVertical)->color('gray'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
