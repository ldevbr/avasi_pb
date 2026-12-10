<?php

namespace App\Enums;

/**
 * Kind of node in the context tree. Any type can sit under any other; the
 * usual chain is company → product → offer.
 */
enum ContextType: string
{
    case Company = 'company';
    case Product = 'product';
    case Offer = 'offer';
    case Audience = 'audience';
    case Campaign = 'campaign';

    public function label(): string
    {
        return __('contexts.types.'.$this->value);
    }

    /**
     * Type suggested for a new child of this type.
     */
    public function suggestedChild(): self
    {
        return match ($this) {
            self::Company => self::Product,
            self::Product => self::Offer,
            self::Offer, self::Audience, self::Campaign => self::Campaign,
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $type): array => [$type->value => $type->label()])->all();
    }
}
