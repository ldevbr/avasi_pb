<?php

namespace App\Enums;

/**
 * Keyword: the term is searched in the ads. Page: the term is the
 * advertiser's page id (a competitor), taken from its Ad Library link.
 */
enum CreativeSearchType: string
{
    case Keyword = 'keyword';
    case Page = 'page';

    public function label(): string
    {
        return __('creatives.search.types.'.$this->value);
    }
}
