<div class="mx-auto max-w-3xl px-5 md:px-8">
    <div class="text-center">
        <h2 class="font-heading text-3xl font-bold tracking-tight text-(--b-heading) md:text-4xl">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="mt-4 text-lg leading-relaxed">{{ $data['subtitle'] }}</p>
        @endif
    </div>
    <div class="mt-10 space-y-3">
        @foreach ($data['items'] as $item)
            <details class="group pb-card bg-(--b-surface) px-6 py-4">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-(--b-heading)">
                    {{ $item['question'] }}
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5 shrink-0 text-(--b-accent) transition group-open:rotate-180" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
                </summary>
                <p class="mt-3 leading-relaxed whitespace-pre-line">{{ $item['answer'] }}</p>
            </details>
        @endforeach
    </div>
</div>
