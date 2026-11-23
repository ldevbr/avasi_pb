<?php

namespace App\Filament\Forms;

use App\Support\FileTypeRules;
use App\Support\MediaUrl;
use Closure;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Attachments field for any model using `InteractsWithAttachments`: private
 * disk, centralized size limit, blocked executables and downloads served
 * through the signed `media.show` route.
 */
class AttachmentUpload
{
    public static function make(string $name = 'attachments', string $collection = 'attachments'): SpatieMediaLibraryFileUpload
    {
        return SpatieMediaLibraryFileUpload::make($name)
            ->label(fn (): string => __('files.fields.attachments'))
            ->collection($collection)
            ->disk(config('files.disk'))
            ->visibility('private')
            ->multiple()
            ->maxSize(config('files.max_upload_kb'))
            ->downloadable()
            ->rules([
                fn (): Closure => function (string $attribute, mixed $value, Closure $fail): void {
                    if ($value instanceof TemporaryUploadedFile && FileTypeRules::isBlocked($value->getClientOriginalName())) {
                        $fail(__('files.errors.blocked_type'));
                    }
                },
            ])
            ->getUploadedFileUsing(static function (SpatieMediaLibraryFileUpload $component, string $file): ?array {
                /** @var ?Media $media */
                $media = $component->getRecord()?->getRelationValue('media')
                    ->first(fn (Media $media): bool => strtolower($media->uuid) === strtolower($file));

                if ($media === null) {
                    return null;
                }

                return [
                    'name' => $media->name,
                    'size' => $media->size,
                    'type' => $media->mime_type,
                    'url' => Str::sanitizeUrl(MediaUrl::for($media)),
                ];
            });
    }
}
