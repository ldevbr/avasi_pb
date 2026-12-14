<?php

namespace App\Console\Commands;

use App\Actions\CreateForm;
use App\Actions\CreateMenu;
use App\Actions\CreateSite;
use App\Actions\SaveMenuItems;
use App\Enums\AccountStatus;
use App\Models\Account;
use App\Models\Menu;
use App\Models\Site;
use App\PageBuilder\SampleContent;
use App\Support\CurrentAccount;
use GdImage;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * Local site used by the component audit: six menus (the main one with a
 * submenu and a button item), a form and uploaded images of different
 * shapes, shown by the local test page `/teste/componentes/{keys}`. Prints
 * the site id.
 * Never runs in production.
 */
#[Signature('components:audit-site')]
#[Description('Create or refresh the local site with menus and images used to audit components')]
class AuditComponentsSite extends Command
{
    /**
     * Extra menus after the two every site gets (main and footer).
     *
     * @var list<string>
     */
    private const array EXTRA_MENUS = ['company', 'resources', 'support', 'legal'];

    public function handle(CreateSite $createSite, CreateMenu $createMenu, CreateForm $createForm, SaveMenuItems $saveMenuItems, CurrentAccount $currentAccount): int
    {
        if (app()->isProduction()) {
            $this->error(__('components.commands.audit.production'));

            return self::FAILURE;
        }

        $account = Account::query()->firstOrCreate(
            ['slug' => SampleContent::ACCOUNT_SLUG],
            ['name' => __('components.commands.audit.account'), 'status' => AccountStatus::Active],
        );
        $currentAccount->set($account);

        $site = Site::query()->first() ?? $createSite->handle(__('components.commands.audit.site'));
        $menus = Menu::query()->where('site_id', $site->id)->orderBy('id')->get();

        foreach (array_slice(self::EXTRA_MENUS, max(0, $menus->count() - 2)) as $name) {
            $menus->push($createMenu->handle($site, __('components.commands.audit.menus.'.$name)));
        }

        foreach ($menus->values() as $index => $menu) {
            $saveMenuItems->handle($menu, $index === 0 ? $this->mainItems() : $this->columnItems($index));
        }

        if ($site->forms()->doesntExist()) {
            $createForm->handle($site, __('components.commands.audit.form'));
        }

        $this->uploadImages($site);
        $currentAccount->clear();

        $this->line((string) $site->id);

        return self::SUCCESS;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function mainItems(): array
    {
        $link = fn (string $label, array $extra = []): array => ['label' => $label, 'link_type' => 'anchor', 'anchor' => 'inicio', ...$extra];

        return [
            $link(__('components.samples.menu_1')),
            $link(__('components.samples.menu_2')),
            $link(__('components.samples.menu_3'), ['link_type' => 'none', 'children' => [
                $link(__('components.commands.audit.items.consulting')),
                $link(__('components.commands.audit.items.training')),
            ]]),
            $link(__('components.commands.audit.items.pricing')),
            $link(__('components.samples.menu_4'), ['style' => 'button']),
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function columnItems(int $column): array
    {
        return array_map(
            fn (int $number): array => ['label' => __('components.commands.audit.items.link', ['number' => $column * 10 + $number]), 'link_type' => 'anchor', 'anchor' => 'inicio'],
            range(1, 4),
        );
    }

    private function uploadImages(Site $site): void
    {
        $disk = Storage::disk('s3-public');

        foreach (SampleContent::IMAGES as $role => $files) {
            foreach ($files as $file => [$width, $height]) {
                $disk->put(SampleContent::imagePath($site, $file), $this->picture($role, $width, $height, $file), 'public');
            }
        }
    }

    /**
     * A picture whose shape shows when it is cropped or stretched: a
     * gradient with a circle in the middle and a frame on the edges.
     */
    private function picture(string $role, int $width, int $height, string $file): string
    {
        $image = imagecreatetruecolor($width, $height);
        [$from, $to] = match ($role) {
            'logo' => [[30, 41, 59], [30, 41, 59]],
            'avatar' => [[251, 191, 36], [217, 119, 6]],
            'background' => [[14, 116, 144], [8, 47, 73]],
            default => [[99, 102, 241], [236, 72, 153]],
        };

        for ($y = 0; $y < $height; $y++) {
            $mix = $y / max(1, $height - 1);
            $color = $this->color($image, array_map(fn (int $a, int $b): int => (int) round($a + ($b - $a) * $mix), $from, $to));
            imageline($image, 0, $y, $width, $y, $color);
        }

        $white = $this->color($image, [255, 255, 255]);
        $border = max(4, (int) (min($width, $height) * 0.03));
        imagesetthickness($image, $border);
        imagerectangle($image, (int) ($border / 2), (int) ($border / 2), $width - (int) ($border / 2) - 1, $height - (int) ($border / 2) - 1, $white);
        $diameter = (int) (min($width, $height) * 0.5);
        imagefilledellipse($image, intdiv($width, 2), intdiv($height, 2), $diameter, $diameter, $white);

        ob_start();
        str_ends_with($file, '.png') ? imagepng($image) : imagejpeg($image, null, 82);

        return (string) ob_get_clean();
    }

    /**
     * @param  array{int, int, int}|list<int>  $rgb
     */
    private function color(GdImage $image, array $rgb): int
    {
        return (int) imagecolorallocate($image, $rgb[0], $rgb[1], $rgb[2]);
    }
}
