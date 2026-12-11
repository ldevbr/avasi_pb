<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <h4 class="text-(--b-accent) text-xl font-semibold mb-2">{{ $data['title'] }}</h4>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-(--b-text) text-sm">{{ $data['subtitle'] }}</p>
        @endif
    </div>
</div>
