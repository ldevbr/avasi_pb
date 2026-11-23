<?php

namespace App\Actions;

use App\Enums\FileEntryType;
use App\Models\FileEntry;
use App\Models\User;
use App\Support\FileTypeRules;
use App\Support\UniqueFileEntryName;
use Illuminate\Http\UploadedFile;
use InvalidArgumentException;

/**
 * Stores an uploaded file as a file entry with one media on the private disk
 * (log `file`, event `uploaded`).
 */
class UploadFile
{
    public function handle(User $actor, ?FileEntry $folder, UploadedFile $file): FileEntry
    {
        $name = $this->displayName($file->getClientOriginalName());

        if (FileTypeRules::isBlocked($name)) {
            throw new InvalidArgumentException(__('files.errors.blocked_type'));
        }

        if ($file->getSize() > config('files.max_upload_kb') * 1024) {
            throw new InvalidArgumentException(__('files.errors.too_large'));
        }

        $entry = FileEntry::query()->create([
            'parent_id' => $folder?->getKey(),
            'type' => FileEntryType::File,
            'name' => UniqueFileEntryName::resolve($folder?->getKey(), $name, FileEntryType::File),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'created_by' => $actor->getKey(),
        ]);

        $entry->addMedia($file)->usingName((string) $entry->getKey())->usingFileName(bin2hex(random_bytes(8)).'.'.($file->guessExtension() ?: 'bin'))
            ->toMediaCollection('file');

        activity('file')->causedBy($actor)->performedOn($entry)->event('uploaded')
            ->withProperties(['name' => $entry->name, 'size' => $entry->size])->log('uploaded');

        return $entry;
    }

    /**
     * Basename without control characters, trimmed to 255 characters while
     * keeping the extension.
     */
    private function displayName(string $clientName): string
    {
        $name = basename(str_replace('\\', '/', $clientName));
        $name = trim((string) preg_replace('/[\x00-\x1F\x7F]/u', '', $name));

        if ($name === '') {
            $name = 'arquivo';
        }

        if (mb_strlen($name) <= 255) {
            return $name;
        }

        $extension = pathinfo($name, PATHINFO_EXTENSION);
        $suffix = $extension === '' ? '' : '.'.$extension;

        return mb_substr($name, 0, 255 - mb_strlen($suffix)).$suffix;
    }
}
