<?php

namespace App\Enums;

/**
 * Publishing state of a page, as shown in the pages table and the editor.
 */
enum PageState: string
{
    case Draft = 'draft';
    case Scheduled = 'scheduled';
    case Published = 'published';
    case UnpublishedChanges = 'unpublished_changes';

    public function label(): string
    {
        return __('pages.states.'.$this->value);
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'gray',
            self::Scheduled => 'info',
            self::Published => 'success',
            self::UnpublishedChanges => 'warning',
        };
    }
}
