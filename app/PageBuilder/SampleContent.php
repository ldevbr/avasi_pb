<?php

namespace App\PageBuilder;

use App\Models\Account;
use App\Models\Form;
use App\Models\Menu;
use App\Models\Site;

/**
 * A block of a component filled the way a customer would fill it: every
 * optional element on, the site's menus and form, and real uploaded images
 * of different shapes (wide, tall, square) in every image field. Used by the
 * local test page of the catalog (ComponentTestPageController), which the
 * component audit opens to catch layouts that break with real content.
 */
final class SampleContent
{
    /**
     * Account of the local audit site (`components:audit-site`).
     */
    public const string ACCOUNT_SLUG = 'auditoria-de-componentes';

    /**
     * Audit images by role: file name => [width, height]. Created by
     * `components:audit-site` in `sites/{id}/images/audit/`.
     *
     * @var array<string, array<string, array{int, int}>>
     */
    public const array IMAGES = [
        'photo' => ['photo-landscape.jpg' => [1600, 1000], 'photo-portrait.jpg' => [900, 1200], 'photo-square.jpg' => [1000, 1000], 'photo-wide.jpg' => [2000, 700]],
        'avatar' => ['avatar-square.jpg' => [400, 400], 'avatar-tall.jpg' => [300, 450]],
        'logo' => ['logo-wide.png' => [480, 120], 'logo-square.png' => [200, 200], 'logo-tall.png' => [160, 240]],
        'background' => ['background.jpg' => [1920, 1080]],
    ];

    private int $turn = 0;

    /**
     * @var list<int>
     */
    private array $menuIds;

    private ?int $formId;

    public function __construct(private readonly Site $site)
    {
        $this->menuIds = Menu::withoutGlobalScope(Menu::ACCOUNT_SCOPE)->where('site_id', $site->id)->orderBy('id')->pluck('id')->all();
        $this->formId = Form::withoutGlobalScope(Form::ACCOUNT_SCOPE)->where('site_id', $site->id)->orderBy('id')->value('id');
    }

    /**
     * The local audit site, or null when `components:audit-site` never ran.
     */
    public static function site(): ?Site
    {
        $accountId = Account::query()->where('slug', self::ACCOUNT_SLUG)->value('id');

        return $accountId === null ? null : Site::withoutGlobalScope(Site::ACCOUNT_SCOPE)->where('account_id', $accountId)->orderBy('id')->first();
    }

    public static function imagePath(Site $site, string $file): string
    {
        return BlockData::imageDirectory($site).'/audit/'.$file;
    }

    /**
     * @return array<string, mixed>
     */
    public function block(ComponentDefinition $component): array
    {
        $block = BlockData::create($component);
        $block['elements'] = array_map(fn (): bool => true, $block['elements']);
        $menus = 0;

        foreach ($component->fields as $name => $field) {
            $block['data'][$name] = match ($field['type']) {
                'image' => $this->image($name),
                'menu' => $this->menuIds[$menus++] ?? null,
                'form' => $this->formId,
                'repeater' => $this->items($field, $block['data'][$name] ?? []),
                default => $block['data'][$name],
            };
        }

        if (array_key_exists('brand', $block['data'])) {
            $block['data']['brand'] = $this->site->name;
        }

        return BlockData::normalize($component, $block);
    }

    /**
     * @param  array<string, mixed>  $field
     * @param  list<array<string, mixed>>  $items
     * @return list<array<string, mixed>>
     */
    private function items(array $field, array $items): array
    {
        $items = $items === [] ? array_fill(0, 3, []) : $items;

        foreach ($items as $index => $item) {
            foreach ($field['fields'] as $name => $subField) {
                if ($subField['type'] === 'image') {
                    $items[$index][$name] = $this->image($name);
                }
            }
        }

        return $items;
    }

    /**
     * @return array{path: string, alt: string}
     */
    private function image(string $field): array
    {
        $role = match (true) {
            str_contains($field, 'logo') => 'logo',
            str_contains($field, 'avatar') => 'avatar',
            str_contains($field, 'background') => 'background',
            default => 'photo',
        };
        $files = array_keys(self::IMAGES[$role]);

        return ['path' => self::imagePath($this->site, $files[$this->turn++ % count($files)]), 'alt' => $this->site->name];
    }
}
