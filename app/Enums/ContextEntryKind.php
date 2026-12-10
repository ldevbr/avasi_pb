<?php

namespace App\Enums;

/**
 * Tabled data of a context. Keyed kinds (product facts, brand voice) hold
 * one value per label: a child with the same label replaces the parent's.
 * The other kinds are lists that accumulate down the tree.
 */
enum ContextEntryKind: string
{
    case Product = 'product';
    case Competitor = 'competitor';
    case Audience = 'audience';
    case BrandVoice = 'brand_voice';
    case Note = 'note';

    public function label(): string
    {
        return __('contexts.kinds.'.$this->value);
    }

    public function singular(): string
    {
        return __('contexts.kind_singular.'.$this->value);
    }

    public function isKeyed(): bool
    {
        return in_array($this, [self::Product, self::BrandVoice], true);
    }

    /**
     * Field of the entry that names it (shown first, key of keyed kinds).
     */
    public function titleField(): string
    {
        return array_key_first($this->fields());
    }

    /**
     * Fields of the entry, in display order. `long` fields are multi-line.
     *
     * @return array<string, array{required: bool, long: bool, max: int}>
     */
    public function fields(): array
    {
        $short = fn (bool $required = false, int $max = 160): array => ['required' => $required, 'long' => false, 'max' => $max];
        $long = fn (bool $required = false): array => ['required' => $required, 'long' => true, 'max' => 2000];

        return match ($this) {
            self::Product => ['label' => $short(true, 80), 'value' => $long(true)],
            self::Competitor => ['name' => $short(true, 120), 'website' => $short(false, 255), 'price' => $short(false, 60), 'promise' => $long(), 'weaknesses' => $long()],
            self::Audience => ['name' => $short(true, 120), 'description' => $long(), 'pains' => $long(), 'desires' => $long(), 'objections' => $long()],
            self::BrandVoice => ['label' => $short(true, 80), 'value' => $long(true)],
            self::Note => ['title' => $short(true, 160), 'body' => $long()],
        };
    }

    public function fieldLabel(string $field): string
    {
        return __("contexts.fields.{$this->value}.{$field}");
    }
}
