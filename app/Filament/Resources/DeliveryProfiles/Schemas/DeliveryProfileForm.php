<?php

namespace App\Filament\Resources\DeliveryProfiles\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use ResourceBundle;

final class DeliveryProfileForm
{
    /** @return list<Section> */
    public static function fields(): array
    {
        return [
            Section::make(fn (): string => __('delivery_profiles.details'))
                ->schema([
                    TextInput::make('name')->label(fn (): string => __('delivery_profiles.name'))
                        ->placeholder(fn (): string => __('delivery_profiles.name_example'))->required()->maxLength(255),
                    Toggle::make('is_active')->label(fn (): string => __('delivery_profiles.active'))->default(true)
                        ->helperText(fn (): string => __('delivery_profiles.active_help')),
                ]),
            Section::make(fn (): string => __('delivery_profiles.audience'))
                ->description(fn (): string => __('delivery_profiles.audience_help'))
                ->columns(2)
                ->schema([
                    Select::make('allowed_countries')->label(fn (): string => __('delivery_profiles.countries'))
                        ->multiple()->searchable()->options(fn (): array => self::countries())->default([]),
                    Select::make('allowed_devices')->label(fn (): string => __('delivery_profiles.devices'))
                        ->multiple()->options(fn (): array => self::devices())->default([]),
                ]),
            Section::make(fn (): string => __('delivery_profiles.protection'))
                ->description(fn (): string => __('delivery_profiles.protection_help'))
                ->collapsible()->collapsed()
                ->columns(2)
                ->schema([
                    Toggle::make('block_datacenter_ips')->label(fn (): string => __('delivery_profiles.datacenters'))
                        ->helperText(fn (): string => __('delivery_profiles.datacenters_help'))->default(false),
                    Toggle::make('block_empty_referer')->label(fn (): string => __('delivery_profiles.referer'))
                        ->helperText(fn (): string => __('delivery_profiles.referer_help'))->default(false),
                    TagsInput::make('blocked_asns')->label(fn (): string => __('delivery_profiles.asns'))
                        ->placeholder('AS16509')->splitKeys([','])
                        ->helperText(fn (): string => __('delivery_profiles.asns_help'))
                        ->nestedRecursiveRules(['regex:/^(?:AS)?[1-9][0-9]{0,9}$/iD']),
                    TagsInput::make('required_query_params')->label(fn (): string => __('delivery_profiles.query'))
                        ->placeholder('utm_source')->splitKeys([','])
                        ->helperText(fn (): string => __('delivery_profiles.query_help'))
                        ->nestedRecursiveRules(['regex:/^[a-zA-Z0-9_-]+$/D', 'max:100']),
                ]),
        ];
    }

    /**
     * Two-letter ICU regions that are not countries a GeoIP lookup returns:
     * groupings (EU, UN...), pseudo-locales and exceptionally reserved codes.
     *
     * @var list<string>
     */
    private const array NOT_COUNTRIES = ['AC', 'CP', 'CQ', 'DG', 'EA', 'EU', 'EZ', 'IC', 'QO', 'TA', 'UN', 'XA', 'XB', 'ZZ'];

    /** @return array<string, string> */
    public static function countries(): array
    {
        $regions = ResourceBundle::create(app()->getLocale(), 'ICUDATA-region')->get('Countries');
        $countries = [];

        foreach ($regions as $code => $label) {
            if (preg_match('/^[A-Z]{2}$/D', $code) && ! in_array($code, self::NOT_COUNTRIES, true)) {
                $countries[$code] = $label;
            }
        }

        $collator = new \Collator(app()->getLocale());
        $collator->asort($countries);

        return $countries;
    }

    /** @return array<string, string> */
    public static function devices(): array
    {
        return ['mobile' => __('editor.device.mobile'), 'desktop' => __('editor.device.desktop')];
    }
}
