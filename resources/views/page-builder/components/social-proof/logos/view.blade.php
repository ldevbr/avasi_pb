<div class="mx-auto max-w-6xl px-5 md:px-8">
    @if ($elements['title'] && filled($data['title']))
        <p class="text-center text-sm font-semibold tracking-wide text-(--b-heading) uppercase">{{ $data['title'] }}</p>
    @endif
    <div class="mt-8 flex flex-wrap items-center justify-center gap-x-12 gap-y-6">
        @foreach ($data['logos'] as $logo)
            @if ($url = $pb->image($logo['image']))
                <img src="{{ $url }}" alt="{{ $logo['name'] }}" class="h-9 w-auto opacity-80 grayscale" loading="lazy">
            @else
                <span class="font-heading text-xl font-bold opacity-70">{{ $logo['name'] }}</span>
            @endif
        @endforeach
    </div>
</div>
