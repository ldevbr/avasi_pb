<div class="mx-auto max-w-6xl px-5 md:px-8">
    <h2 class="mx-auto max-w-2xl text-center font-heading text-3xl font-bold tracking-tight text-(--b-heading) md:text-4xl">{{ $data['title'] }}</h2>
    <div class="mt-12 grid gap-6 md:grid-cols-3">
        @foreach ($data['items'] as $item)
            <figure class="pb-card flex flex-col bg-(--b-surface) p-6">
                <blockquote class="flex-1 leading-relaxed">“{{ $item['quote'] }}”</blockquote>
                <figcaption class="mt-6 flex items-center gap-3">
                    @if ($elements['avatars'])
                        @if ($avatar = $pb->image($item['avatar']))
                            <img src="{{ $avatar }}" alt="{{ $item['name'] }}" class="size-11 rounded-full object-cover" loading="lazy">
                        @else
                            <span class="flex size-11 items-center justify-center rounded-full bg-(--b-accent)/10 font-semibold text-(--b-accent)">{{ mb_substr((string) $item['name'], 0, 1) }}</span>
                        @endif
                    @endif
                    <span>
                        <span class="block font-semibold text-(--b-heading)">{{ $item['name'] }}</span>
                        @if ($elements['roles'] && filled($item['role']))
                            <span class="block text-sm">{{ $item['role'] }}</span>
                        @endif
                    </span>
                </figcaption>
            </figure>
        @endforeach
    </div>
</div>
