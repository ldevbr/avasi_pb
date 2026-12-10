@php
    use App\Filament\Resources\Contexts\Pages\ViewContext;
@endphp

<nav aria-label="{{ __('contexts.tree') }}" class="rounded-xl bg-white p-2 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
    <ul class="space-y-0.5">
        @foreach ($rows as $row)
            @php($isCurrent = $row['context']->id === $current)
            <li>
                <a
                    href="{{ ViewContext::getUrl(['record' => $row['context']]) }}"
                    @class([
                        'flex items-center justify-between gap-2 rounded-lg py-2 pe-2 text-sm transition',
                        'bg-primary-50 font-semibold text-primary-700 dark:bg-primary-500/10 dark:text-primary-400' => $isCurrent,
                        'text-gray-700 hover:bg-gray-50 dark:text-gray-200 dark:hover:bg-white/5' => ! $isCurrent,
                    ])
                    style="padding-inline-start: {{ 0.75 + $row['depth'] * 1 }}rem"
                    @if ($isCurrent) aria-current="page" @endif
                >
                    <span class="truncate">{{ $row['context']->name }}</span>
                    <x-filament::badge size="sm" color="gray">{{ $row['context']->type->label() }}</x-filament::badge>
                </a>
            </li>
        @endforeach
    </ul>
</nav>
