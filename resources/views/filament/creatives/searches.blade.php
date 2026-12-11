<div class="overflow-x-auto rounded-xl ring-1 ring-gray-950/5 dark:ring-white/10">
    <table class="w-full divide-y divide-gray-200 text-sm dark:divide-white/5">
        <thead class="bg-gray-50 dark:bg-white/5">
            <tr>
                <th class="px-3 py-2 text-start font-semibold text-gray-950 dark:text-white">{{ __('creatives.search.term') }}</th>
                <th class="px-3 py-2 text-start font-semibold text-gray-950 dark:text-white">{{ __('creatives.search.filters') }}</th>
                <th class="px-3 py-2 text-start font-semibold text-gray-950 dark:text-white">{{ __('creatives.search.when') }}</th>
                <th class="px-3 py-2 text-end font-semibold text-gray-950 dark:text-white">{{ __('creatives.search.new') }}</th>
                <th class="px-3 py-2 text-end font-semibold text-gray-950 dark:text-white">{{ __('creatives.search.known') }}</th>
                <th class="px-3 py-2 text-start font-semibold text-gray-950 dark:text-white">{{ __('creatives.fields.status') }}</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-white/5">
            @foreach ($searches as $search)
                <tr>
                    <td class="px-3 py-2 font-medium text-gray-950 dark:text-white">{{ $search->search_type === \App\Enums\CreativeSearchType::Page ? __('creatives.search.page_term', ['id' => $search->term]) : $search->term }}</td>
                    <td class="px-3 py-2 text-gray-600 dark:text-gray-400">
                        {{ collect([$search->country, $search->platform ? __('creatives.platforms.'.$search->platform) : __('creatives.search.all_platforms'), $search->active_only ? __('creatives.search.active_only') : null])->filter()->implode(' · ') }}
                    </td>
                    <td class="px-3 py-2 text-gray-600 dark:text-gray-400">{{ $search->created_at->translatedFormat('d/m/Y H:i') }}@if ($search->user) · {{ $search->user->name }}@endif</td>
                    <td class="px-3 py-2 text-end text-gray-950 dark:text-white">{{ $search->new_count }}</td>
                    <td class="px-3 py-2 text-end text-gray-600 dark:text-gray-400">{{ $search->known_count }}</td>
                    <td class="px-3 py-2">
                        <x-filament::badge size="sm" :color="$search->status->color()">{{ $search->status->label() }}</x-filament::badge>
                        @if ($search->status === \App\Enums\CreativeSearchStatus::Failed && filled($search->error))
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ \Illuminate\Support\Facades\Lang::has('creatives.search.errors.'.$search->error) ? __('creatives.search.errors.'.$search->error) : __('creatives.search.errors.failed') }}</p>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
