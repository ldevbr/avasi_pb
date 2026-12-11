<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="rounded-2xl p-8 border border-(--b-text)/20">
            <div class="mb-8">
                <h6 class="mb-4 text-(--b-accent) font-semibold">{{ $data['title'] }}</h6>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="text-(--b-text) text-sm">{{ $data['subtitle'] }}</p>
                @endif
            </div>
            <div class="relative mb-6 bg-(--b-accent) rounded-md overflow-hidden h-6">
            </div>
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <div class="flex items-center justify-between py-4 border-b border-(--b-text)/20">
                <div class="flex items-center">
                    <span class="inline-block mr-3 bg-(--b-accent) w-4 h-4 rounded-xs"></span>
                    <p class="text-(--b-accent) text-sm">{{ $item['title'] }}</p>
                </div>
                <p class="text-(--b-accent) text-sm font-medium">{{ $item['text'] }}</p>
            </div>
            @endforeach
            @endif
            </div>
    </div>
</div>
