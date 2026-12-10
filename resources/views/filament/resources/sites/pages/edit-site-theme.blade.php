@php($theme = $this->previewTheme())
<x-filament-panels::page>
    {{ $theme->fontTags() }}

    <div class="grid gap-6 lg:grid-cols-5">
        <div class="lg:col-span-3">
            {{ $this->form }}
        </div>

        <div class="space-y-6 lg:col-span-2">
            <x-filament::section :heading="__('themes.sections.preview')">
                <div
                    style="{{ $theme->inlineVariables() }} background: rgb(var(--c-bg)); color: rgb(var(--c-text)); font-family: var(--pb-font-body); font-size: var(--pb-root-size); border: 1px solid rgb(var(--c-border)); border-radius: min(var(--pb-radius), 1.25rem);"
                    class="p-6"
                >
                    <span style="background: color-mix(in srgb, rgb(var(--c-primary)) 12%, transparent); color: rgb(var(--c-primary)); border-radius: 9999px;" class="inline-block px-3 py-1 text-xs font-semibold">
                        {{ __('themes.preview.badge') }}
                    </span>
                    <p style="font-family: var(--pb-font-heading); color: rgb(var(--c-text));" class="mt-3 text-2xl leading-tight font-bold">
                        {{ __('themes.preview.title') }}
                    </p>
                    <p style="color: rgb(var(--c-muted));" class="mt-2 text-sm">
                        {{ __('themes.preview.text') }}
                    </p>
                    <div class="mt-5 flex flex-wrap gap-3">
                        <span
                            @style([
                                'border-radius: var(--pb-radius); border: 2px solid rgb(var(--c-primary))',
                                'background: rgb(var(--c-primary)); color: rgb(var(--c-on-primary))' => $theme->buttons !== 'outline',
                                'background: transparent; color: rgb(var(--c-primary))' => $theme->buttons === 'outline',
                                'box-shadow: 0 12px 24px -10px rgb(var(--c-primary))' => $theme->buttons === 'shadow',
                            ])
                            class="inline-block px-4 py-2 text-sm font-semibold"
                        >{{ __('themes.preview.primary_button') }}</span>
                        <span style="border-radius: var(--pb-radius); border: 2px solid rgb(var(--c-border));" class="inline-block px-4 py-2 text-sm font-semibold">
                            {{ __('themes.preview.secondary_button') }}
                        </span>
                    </div>
                    <div style="background: rgb(var(--c-surface)); border-radius: min(var(--pb-radius), 1.25rem); color: rgb(var(--c-muted));" class="mt-5 p-4 text-sm">
                        {{ __('themes.preview.card') }}
                    </div>
                    <div class="mt-4 flex gap-1.5">
                        <span style="background: rgb(var(--c-secondary));" class="size-5 rounded-full"></span>
                        <span style="background: rgb(var(--c-primary));" class="size-5 rounded-full"></span>
                        <span style="background: rgb(var(--c-text));" class="size-5 rounded-full"></span>
                    </div>
                </div>
            </x-filament::section>

            <x-filament::section :heading="__('themes.sections.css')" :description="__('themes.sections.css_description')" collapsible collapsed>
                <pre class="overflow-x-auto rounded-lg bg-gray-950 p-4 font-mono text-xs leading-relaxed text-gray-100">{{ $theme->cssVariables() }}</pre>
            </x-filament::section>
        </div>
    </div>
</x-filament-panels::page>
