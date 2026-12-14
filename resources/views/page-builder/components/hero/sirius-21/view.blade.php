<div class="overflow-x-clip">
    <div class="pb-container">
        <h1 class="pb-display text-(--b-accent) mb-2">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
    </div>
</div>
