<?php

namespace App\Enums;

/**
 * Draft: what the editor changes (at most one per variant). Scheduled: a
 * snapshot waiting for its publishing time. Published: what visitors get (at
 * most one per variant). Archived: former published versions (history).
 */
enum PageVersionStatus: string
{
    case Draft = 'draft';
    case Scheduled = 'scheduled';
    case Published = 'published';
    case Archived = 'archived';

    public function label(): string
    {
        return __('pages.version_statuses.'.$this->value);
    }
}
