<?php

namespace App\Filament\Resources\ActivityReports\RelationManagers;

use App\Models\MediaAttachment;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class MediaAttachmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'mediaAttachments';

    protected static ?string $title = 'التوثيق الإعلامي الإلزامي (4 صور + فيديو)';

    protected static ?string $modelLabel = 'مرفق إعلامي';

    protected static ?string $pluralModelLabel = 'المرفقات الإعلامية';

    protected function canUpload(): bool
    {
        return auth()->user()?->hasPermission('media.upload') ?? false;
    }

    public function form(Schema $schema): Schema
    {
        $report = $this->getOwnerRecord();

        return $schema->components([
            Select::make('category')
                ->label('نوع المرفق')
                ->options(MediaAttachment::categories())
                ->native(false)
                ->required()
                ->live(),
            FileUpload::make('file_path')
                ->label('الملف (صورة أو فيديو)')
                ->disk('public')
                ->directory(fn () => "reports/{$report->id}")
                ->visibility('public')
                ->required()
                ->storeFileNamesIn('file_name')
                ->placeholder('اسحب الملف هنا أو انقر لاختياره')
                ->acceptedFileTypes(fn (Get $get) => $get('category') === 'activity_video'
                    ? ['video/mp4', 'video/quicktime', 'video/webm', 'video/x-msvideo', 'video/x-matroska']
                    : ['image/jpeg', 'image/png', 'image/webp'])
                ->maxSize(fn (Get $get) => $get('category') === 'activity_video' ? 102400 : 15360)
                ->helperText(fn (Get $get) => $get('category') === 'activity_video'
                    ? 'صيغ الفيديو: MP4, MOV, AVI, WEBM, MKV (الحد الأقصى 100 ميغابايت).'
                    : 'صيغ الصور: JPG, PNG, WEBP (الحد الأقصى 15 ميغابايت).'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->emptyStateHeading('لا توجد مرفقات إعلامية بعد')
            ->emptyStateDescription('يمكنك رفع الصور الأربع الإلزامية ومقطع الفيديو عبر زر الرفع أعلاه.')
            ->columns([
                ImageColumn::make('file_path')
                    ->label('المعاينة')
                    ->disk('public')
                    ->square()
                    ->defaultImageUrl(''),
                TextColumn::make('category')
                    ->label('الفئة')
                    ->formatStateUsing(fn (string $state) => MediaAttachment::categories()[$state] ?? $state)
                    ->wrap()
                    ->badge(),
                TextColumn::make('file_name')
                    ->label('اسم الملف')
                    ->searchable()
                    ->limit(35),
                TextColumn::make('file_size')
                    ->label('الحجم')
                    ->formatStateUsing(fn ($state) => $state ? round($state / 1024) . ' KB' : '—'),
                TextColumn::make('created_at')
                    ->label('تاريخ الرفع')
                    ->dateTime('Y/m/d H:i'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('+ رفع مرفق جديد')
                    ->visible(fn () => $this->canUpload())
                    ->mutateDataUsing(function (array $data): array {
                        $report = $this->getOwnerRecord();
                        $category = $data['category'] ?? 'extra';

                        // منع تراكم ملفات يتيمة للفئات الإلزامية أحادية المرفق
                        if ($category !== 'extra') {
                            $existing = $report->mediaAttachments()->where('category', $category)->get();
                            foreach ($existing as $item) {
                                Storage::disk('public')->delete($item->file_path);
                                $item->delete();
                            }
                        }

                        $disk = Storage::disk('public');
                        $path = $data['file_path'];
                        $data['file_name'] = strip_tags($data['file_name'] ?? basename($path));
                        $data['mime_type'] = $disk->exists($path) ? $disk->mimeType($path) : null;
                        $data['file_size'] = $disk->exists($path) ? $disk->size($path) : 0;

                        return $data;
                    }),
            ])
            ->recordActions([
                Action::make('open')
                    ->label('فتح')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn (MediaAttachment $record) => Storage::disk('public')->url($record->file_path), shouldOpenInNewTab: true),
                DeleteAction::make()
                    ->visible(fn () => $this->canUpload())
                    ->after(function (MediaAttachment $record) {
                        if ($record->file_path) {
                            Storage::disk('public')->delete($record->file_path);
                        }
                    }),
            ]);
    }
}
