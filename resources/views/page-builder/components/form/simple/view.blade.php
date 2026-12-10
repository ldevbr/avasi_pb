@php
    $form = $pb->form($data['form']);
    $inline = $data['layout'] === 'inline';
    $inputClass = 'w-full rounded-[min(var(--pb-radius),0.75rem)] border border-border bg-(--b-surface) px-4 py-3 text-(--b-heading) outline-none focus:border-(--b-accent) focus:ring-2 focus:ring-(--b-accent)/20';
@endphp
<div @class(['mx-auto px-5 md:px-8', 'max-w-5xl' => $inline, 'max-w-xl' => ! $inline])>
    @if (($elements['title'] && filled($data['title'])) || ($elements['subtitle'] && filled($data['subtitle'])))
        <div class="mb-8 text-center">
            @if ($elements['title'] && filled($data['title']))
                <h2 class="font-heading text-3xl font-bold tracking-tight text-(--b-heading)">{{ $data['title'] }}</h2>
            @endif
            @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="mt-3 text-lg leading-relaxed">{{ $data['subtitle'] }}</p>
            @endif
        </div>
    @endif

    @if ($form)
        @php($settings = $form->resolvedSettings())
        <form
            method="post"
            action="/_pb/forms/{{ $form->id }}"
            data-pb-form
            data-pb-rules="{{ json_encode(\App\PageBuilder\FormClientRules::for($form)) }}"
            novalidate
            class="relative"
        >
            <input type="hidden" name="_page" value="{{ $pb->page?->id }}">
            <input type="hidden" name="_variant" value="{{ $pb->variant?->id }}">
            <div class="absolute -left-[9999px] h-px w-px overflow-hidden" aria-hidden="true">
                <input type="text" name="{{ \App\Actions\SubmitLead::HONEYPOT }}" tabindex="-1" autocomplete="off">
            </div>

            <div @class(['grid gap-4', 'md:grid-flow-col md:auto-cols-fr md:items-end' => $inline])>
                @foreach ($form->fieldList() as $field)
                    @continue ($field['type'] === 'hidden')
                    <div data-pb-field="{{ $field['key'] }}">
                        @if ($field['type'] === 'checkbox')
                            <label class="flex items-start gap-3 text-sm">
                                <input type="checkbox" name="{{ $field['key'] }}" value="1" @required($field['required']) class="mt-1 size-4 accent-(--b-accent)">
                                <span>{{ $field['label'] }}</span>
                            </label>
                        @else
                            <label for="pb-{{ $form->id }}-{{ $field['key'] }}" @class(['mb-1.5 block text-sm font-medium text-(--b-heading)', 'sr-only' => $inline])>
                                {{ $field['label'] }}@if ($field['required']) <span aria-hidden="true">*</span>@endif
                            </label>
                            @switch ($field['type'])
                                @case ('textarea')
                                    <textarea id="pb-{{ $form->id }}-{{ $field['key'] }}" name="{{ $field['key'] }}" rows="4" placeholder="{{ $field['placeholder'] ?? ($inline ? $field['label'] : '') }}" @required($field['required']) class="{{ $inputClass }}"></textarea>
                                    @break
                                @case ('select')
                                    <select id="pb-{{ $form->id }}-{{ $field['key'] }}" name="{{ $field['key'] }}" @required($field['required']) class="{{ $inputClass }}">
                                        <option value="">{{ $field['placeholder'] ?? ($inline ? $field['label'] : '') }}</option>
                                        @foreach ($field['options'] as $option)
                                            <option value="{{ $option }}">{{ $option }}</option>
                                        @endforeach
                                    </select>
                                    @break
                                @case ('multiselect')
                                    <div class="space-y-2" id="pb-{{ $form->id }}-{{ $field['key'] }}">
                                        @foreach ($field['options'] as $option)
                                            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="{{ $field['key'] }}[]" value="{{ $option }}" class="size-4 accent-(--b-accent)"> {{ $option }}</label>
                                        @endforeach
                                    </div>
                                    @break
                                @default
                                    <input
                                        id="pb-{{ $form->id }}-{{ $field['key'] }}"
                                        name="{{ $field['key'] }}"
                                        type="{{ match ($field['type']) { 'email' => 'email', 'phone' => 'tel', 'number' => 'number', 'date' => 'date', default => 'text' } }}"
                                        placeholder="{{ $field['placeholder'] ?? ($inline ? $field['label'] : '') }}"
                                        @required($field['required'])
                                        class="{{ $inputClass }}"
                                    >
                            @endswitch
                        @endif
                        <p data-pb-error class="mt-1 hidden text-sm text-red-600"></p>
                    </div>
                @endforeach

                @if ($settings['consent_required'])
                    <div data-pb-field="_consent" @class(['md:col-span-full' => $inline])>
                        <label class="flex items-start gap-3 text-sm">
                            <input type="checkbox" name="_consent" value="1" required class="mt-1 size-4 accent-(--b-accent)">
                            <span>{{ $settings['consent_text'] ?? __('forms.public.consent_default') }}</span>
                        </label>
                        <p data-pb-error class="mt-1 hidden text-sm text-red-600"></p>
                    </div>
                @endif

                <div>
                    <button type="submit" class="pb-btn w-full">{{ $data['submit'] }}</button>
                </div>
            </div>

            <p data-pb-message role="status" class="mt-4 hidden rounded-[min(var(--pb-radius),0.75rem)] px-4 py-3 text-sm"></p>
        </form>
    @elseif ($pb->editor)
        <p class="rounded-lg border-2 border-dashed border-border p-6 text-center text-sm">{{ __('components.form_placeholder') }}</p>
    @endif
</div>
