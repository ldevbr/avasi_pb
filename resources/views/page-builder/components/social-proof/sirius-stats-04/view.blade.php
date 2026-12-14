<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="pb-card p-8 border border-(--b-text)/20">
            <div class="mb-8">
                <h2 class="pb-title mb-4 text-(--b-accent)">{{ $data['title'] }}</h2>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
                @endif
            </div>
            <div class="pb-card relative mb-6 bg-(--b-accent) overflow-hidden h-6">
            </div>
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <div class="flex items-center justify-between py-4 border-b border-(--b-text)/20">
                <div class="flex items-center">
                    <span class="pb-card inline-block mr-3 bg-(--b-accent) w-4 h-4"></span>
                    <p class="pb-heading text-(--b-accent)">{{ $item['title'] }}</p>
                </div>
                <p class="text-sm text-(--b-accent)">{{ $item['text'] }}</p>
            </div>
            @endforeach
            @endif
            </div>
    </div>
</div>
