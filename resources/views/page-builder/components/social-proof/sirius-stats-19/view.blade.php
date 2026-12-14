<div class="overflow-x-clip">
    <div class="pb-container">
        <div class="pb-card border border-(--b-text)/20 p-8">
            <h2 class="pb-title text-(--b-accent) mb-2">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="pb-lead text-(--b-text) mb-4">{{ $data['subtitle'] }}</p>
            @endif
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <div class="flex items-center justify-between flex-wrap gap-4 py-6 border-b border-(--b-text)/20">
                <div class="flex items-center">
                    @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mr-4 w-full aspect-[4/3] max-h-[40rem]'])
                    <p class="pb-heading text-(--b-accent)">{{ $item['title'] }}</p>
                </div>
                <div class="flex items-center">
                    <p class="text-sm text-(--b-accent) mr-2">{{ $item['text'] }}</p>
                    <div class="pb-card relative bg-(--b-accent)/10 h-1 w-16">
                    </div>
                </div>
            </div>
            @endforeach
            @endif
            </div>
    </div>
</div>
